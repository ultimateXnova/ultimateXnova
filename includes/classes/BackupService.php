<?php

/**
 *  ultimateXnova
 *
 * Database backups: a gzip'ed SQL dump of all game tables, kept locally
 * (includes/backups, not reachable from the web) and optionally copied to
 *  - SFTP / FTP / FTPS   (through curl, no PHP extension needed)
 *  - S3 and S3-compatible storage (AWS, Backblaze B2, Wasabi, Hetzner,
 *    MinIO, ...; request signing with AWS Signature V4)
 *  - WebDAV (Nextcloud, ownCloud, many NAS)
 * Runs on schedule without a cronjob (maybeRun() on page views, like the
 * bots), from the cronjob, or by hand in the admin centre.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class BackupService
{
    public const DIR = 'includes/backups/';

    public const SECRET_FIELDS = ['sftp_pass', 's3_secret', 'dav_pass'];

    public static function settings(): array
    {
        $row = Database::get()->selectSingle('SELECT * FROM %%BACKUP_SETTINGS%% WHERE id = 1;');
        if (empty($row))
        {
            Database::get()->insert('INSERT IGNORE INTO %%BACKUP_SETTINGS%% SET id = 1;');
            $row = Database::get()->selectSingle('SELECT * FROM %%BACKUP_SETTINGS%% WHERE id = 1;');
        }
        return $row;
    }

    /** Claims the run atomically when a backup is due; called after page views */
    public static function maybeRun(): void
    {
        if (!isModuleAvailable(MODULE_BACKUP, ROOT_UNI))
        {
            return;
        }
        $db = Database::get();
        $db->update('UPDATE %%BACKUP_SETTINGS%% SET last_run = :now WHERE id = 1 AND interval_hours > 0
            AND last_run < :now2 - interval_hours * 3600;', [':now' => TIMESTAMP, ':now2' => TIMESTAMP]);
        if ($db->rowCount() !== 1)
        {
            return;
        }
        if (function_exists('fastcgi_finish_request'))
        {
            fastcgi_finish_request();
        }
        try
        {
            (new self())->run();
        }
        catch (Throwable $e)
        {
            reportError($e, 'Backup', true);
        }
    }

    /**
     * Makes a backup and sends it to every active target.
     *
     * @return array{file: string, size: int, targets: array<string, string>}
     */
    public function run(): array
    {
        @set_time_limit(600);
        $settings = self::settings();
        self::ensureDir();

        $name = 'backup_'.date('Y-m-d_H-i-s', TIMESTAMP).'_'.bin2hex(random_bytes(3)).'.sql.gz';
        $sql = self::DIR.'tmp_'.bin2hex(random_bytes(6)).'.sql';
        require_once 'includes/classes/SQLDumper.php';
        // every table of this installation (prefix), as it exists in the database
        $tables = [];
        foreach (Database::get()->nativeQuery('SHOW TABLES;') as $row)
        {
            $table = (string) reset($row);
            if (str_starts_with($table, DB_PREFIX))
            {
                $tables[] = $table;
            }
        }
        (new SQLDumper())->dumpTablesToFile($tables, $sql);
        $this->gzip($sql, self::DIR.$name);
        @unlink($sql);

        $path = self::DIR.$name;
        $results = ['local' => 'ok'];
        foreach (['sftp', 's3', 'dav'] as $target)
        {
            if ((int) $settings[$target.'_active'] !== 1)
            {
                continue;
            }
            try
            {
                $this->{'upload'.ucfirst($target)}($path, $name, $settings);
                $results[$target] = 'ok';
            }
            catch (Throwable $e)
            {
                $results[$target] = $e->getMessage();
            }
        }

        $this->prune((int) $settings['keep_local']);
        Database::get()->update('UPDATE %%BACKUP_SETTINGS%% SET last_run = :t, last_result = :r WHERE id = 1;', [
            ':t' => TIMESTAMP, ':r' => mb_substr(json_encode(['file' => $name, 'size' => filesize($path), 'targets' => $results]), 0, 2000),
        ]);
        return ['file' => $name, 'size' => (int) filesize($path), 'targets' => $results];
    }

    private static function ensureDir(): void
    {
        if (!is_dir(self::DIR))
        {
            mkdir(self::DIR, 0750, true);
        }
        // never served by the web server
        $htaccess = "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order deny,allow\n    Deny from all\n</IfModule>\n";
        if (@file_get_contents(self::DIR.'.htaccess') !== $htaccess)
        {
            file_put_contents(self::DIR.'.htaccess', $htaccess);
        }
        if (!file_exists(self::DIR.'index.html'))
        {
            file_put_contents(self::DIR.'index.html', '');
        }
    }

    private function gzip(string $from, string $to): void
    {
        $in = fopen($from, 'rb');
        $out = gzopen($to, 'wb6');
        if ($in === false || $out === false)
        {
            throw new RuntimeException('Cannot write the backup file.');
        }
        while (!feof($in))
        {
            gzwrite($out, fread($in, 1 << 20));
        }
        fclose($in);
        gzclose($out);
    }

    /** @return array<int, array{name: string, size: int, time: int}> newest first */
    public static function localFiles(): array
    {
        $files = [];
        foreach (glob(self::DIR.'backup_*.sql.gz') ?: [] as $file)
        {
            $files[] = ['name' => basename($file), 'size' => (int) filesize($file), 'time' => (int) filemtime($file)];
        }
        usort($files, fn ($a, $b) => $b['time'] <=> $a['time']);
        return $files;
    }

    /** Only names this class produced; no paths */
    public static function validName(string $name): bool
    {
        return (bool) preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}_[a-f0-9]{6}\.sql\.gz$/', $name)
            && is_file(self::DIR.$name);
    }

    private function prune(int $keep): void
    {
        foreach (array_slice(self::localFiles(), max(1, $keep)) as $file)
        {
            @unlink(self::DIR.$file['name']);
        }
    }

    /* ---------- targets ---------- */

    private function curlUpload(string $url, string $path, array $options = []): void
    {
        $fh = fopen($path, 'rb');
        $ch = curl_init($url);
        curl_setopt_array($ch, $options + [
            CURLOPT_UPLOAD         => true,
            CURLOPT_INFILE         => $fh,
            CURLOPT_INFILESIZE     => filesize($path),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT        => 600,
        ]);
        $body = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        fclose($fh);
        if ($body === false || $error !== '')
        {
            throw new RuntimeException($error !== '' ? $error : 'upload failed');
        }
        if ($status >= 400)
        {
            throw new RuntimeException('HTTP '.$status.' '.mb_substr(strip_tags((string) $body), 0, 200));
        }
    }

    /** SFTP, FTP or FTPS, depending on the protocol setting */
    private function uploadSftp(string $path, string $name, array $s): void
    {
        $protocol = in_array($s['sftp_protocol'], ['sftp', 'ftp', 'ftps'], true) ? $s['sftp_protocol'] : 'sftp';
        if (!in_array($protocol, curl_version()['protocols'], true))
        {
            throw new RuntimeException(strtoupper($protocol).' is not supported by this server\'s curl.');
        }
        $dir = '/'.trim((string) $s['sftp_path'], '/');
        $url = $protocol.'://'.$s['sftp_host'].':'.(int) $s['sftp_port'].($dir === '/' ? '' : $dir).'/'.$name;
        $options = [
            CURLOPT_USERPWD             => $s['sftp_user'].':'.$s['sftp_pass'],
            CURLOPT_FTP_CREATE_MISSING_DIRS => CURLFTP_CREATE_DIR,
        ];
        if ($protocol === 'ftps')
        {
            $options[CURLOPT_USE_SSL] = CURLUSESSL_ALL;
        }
        if ($protocol === 'sftp' && trim((string) $s['sftp_hostkey']) !== '' && defined('CURLOPT_SSH_HOST_PUBLIC_KEY_MD5'))
        {
            // pin the server's key against man-in-the-middle
            $options[CURLOPT_SSH_HOST_PUBLIC_KEY_MD5] = strtolower(str_replace(':', '', trim($s['sftp_hostkey'])));
        }
        $this->curlUpload($url, $path, $options);
    }

    /** S3 PUT with AWS Signature Version 4 */
    private function uploadS3(string $path, string $name, array $s): void
    {
        $region = trim((string) $s['s3_region']) ?: 'us-east-1';
        $bucket = trim((string) $s['s3_bucket']);
        $endpoint = rtrim(trim((string) $s['s3_endpoint']), '/') ?: 'https://s3.'.$region.'.amazonaws.com';
        $prefix = trim((string) $s['s3_prefix'], '/');
        $key = ($prefix !== '' ? $prefix.'/' : '').$name;
        $parts = parse_url($endpoint);
        $host = $parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
        // path-style addressing works with AWS and all compatible services
        $uri = '/'.rawurlencode($bucket).'/'.implode('/', array_map('rawurlencode', explode('/', $key)));
        $url = ($parts['scheme'] ?? 'https').'://'.$host.$uri;

        $hash = hash_file('sha256', $path);
        $amz_date = gmdate('Ymd\THis\Z', TIMESTAMP);
        $date = substr($amz_date, 0, 8);
        $headers = ['host' => $host, 'x-amz-content-sha256' => $hash, 'x-amz-date' => $amz_date];
        ksort($headers);
        $canonical_headers = '';
        foreach ($headers as $k => $v)
        {
            $canonical_headers .= $k.':'.$v."\n";
        }
        $signed = implode(';', array_keys($headers));
        $canonical = "PUT\n".$uri."\n\n".$canonical_headers."\n".$signed."\n".$hash;
        $scope = $date.'/'.$region.'/s3/aws4_request';
        $to_sign = "AWS4-HMAC-SHA256\n".$amz_date."\n".$scope."\n".hash('sha256', $canonical);
        $k = hash_hmac('sha256', $date, 'AWS4'.$s['s3_secret'], true);
        $k = hash_hmac('sha256', $region, $k, true);
        $k = hash_hmac('sha256', 's3', $k, true);
        $k = hash_hmac('sha256', 'aws4_request', $k, true);
        $signature = hash_hmac('sha256', $to_sign, $k);

        $this->curlUpload($url, $path, [
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_HTTPHEADER    => [
                'x-amz-content-sha256: '.$hash,
                'x-amz-date: '.$amz_date,
                'Content-Type: application/gzip',
                'Authorization: AWS4-HMAC-SHA256 Credential='.$s['s3_key'].'/'.$scope.', SignedHeaders='.$signed.', Signature='.$signature,
            ],
        ]);
    }

    private function uploadDav(string $path, string $name, array $s): void
    {
        $url = rtrim(trim((string) $s['dav_url']), '/').'/'.rawurlencode($name);
        if (!preg_match('#^https?://#i', $url))
        {
            throw new RuntimeException('WebDAV URL must start with https://');
        }
        $this->curlUpload($url, $path, [
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_USERPWD       => $s['dav_user'].':'.$s['dav_pass'],
            CURLOPT_HTTPHEADER    => ['Content-Type: application/gzip'],
        ]);
    }
}
