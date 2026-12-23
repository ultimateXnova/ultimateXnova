<?php

/**
 *  ultimateXnova
 *
 * Admin centre: database backups (schedule, targets, local copies).
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/BackupService.php';

class ShowBackupPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        $settings = BackupService::settings();
        $secrets = [];
        foreach (BackupService::SECRET_FIELDS as $field)
        {
            $secrets[$field] = $settings[$field] !== '';
            unset($settings[$field]);
        }
        $protocols = curl_version()['protocols'];
        $this->assign([
            'bk'          => $settings,
            'bk_secret'   => $secrets,
            'bk_last'     => json_decode((string) $settings['last_result'], true) ?: null,
            'bk_files'    => BackupService::localFiles(),
            'bk_next'     => (int) $settings['interval_hours'] > 0 ? (int) $settings['last_run'] + (int) $settings['interval_hours'] * 3600 : 0,
            'bk_support'  => ['sftp' => in_array('sftp', $protocols, true), 'ftp' => in_array('ftp', $protocols, true), 'ftps' => in_array('ftps', $protocols, true)],
            'bk_msg'      => HTTP::_GP('msg', ''),
        ]);
        $this->display('page.backup.default.tpl');
    }

    private function text(string $name): string
    {
        return trim(html_entity_decode(HTTP::_GP($name, '', true), ENT_QUOTES, 'UTF-8'));
    }

    public function save(): void
    {
        $params = [
            ':interval'  => max(0, min(720, HTTP::_GP('interval_hours', 24))),
            ':keep'      => max(1, min(365, HTTP::_GP('keep_local', 7))),
            ':sftp_a'    => HTTP::_GP('sftp_active', 'off') === 'on' ? 1 : 0,
            ':sftp_p'    => in_array(HTTP::_GP('sftp_protocol', 'sftp'), ['sftp', 'ftp', 'ftps'], true) ? HTTP::_GP('sftp_protocol', 'sftp') : 'sftp',
            ':sftp_h'    => preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $this->text('sftp_host')),
            ':sftp_port' => max(1, min(65535, HTTP::_GP('sftp_port', 22))),
            ':sftp_u'    => $this->text('sftp_user'),
            ':sftp_path' => '/'.trim(str_replace(['..', '\\'], '', $this->text('sftp_path')), '/'),
            ':sftp_k'    => preg_replace('/[^a-fA-F0-9:]/', '', $this->text('sftp_hostkey')),
            ':s3_a'      => HTTP::_GP('s3_active', 'off') === 'on' ? 1 : 0,
            ':s3_e'      => filter_var($this->text('s3_endpoint'), FILTER_VALIDATE_URL) ? $this->text('s3_endpoint') : '',
            ':s3_r'      => preg_replace('/[^a-z0-9\-]/', '', strtolower($this->text('s3_region'))),
            ':s3_b'      => preg_replace('/[^a-z0-9.\-]/', '', strtolower($this->text('s3_bucket'))),
            ':s3_pre'    => trim(str_replace(['..', '\\'], '', $this->text('s3_prefix')), '/'),
            ':s3_k'      => $this->text('s3_key'),
            ':dav_a'     => HTTP::_GP('dav_active', 'off') === 'on' ? 1 : 0,
            ':dav_url'   => preg_match('#^https?://#i', $this->text('dav_url')) ? $this->text('dav_url') : '',
            ':dav_u'     => $this->text('dav_user'),
        ];
        $sql = 'UPDATE %%BACKUP_SETTINGS%% SET interval_hours = :interval, keep_local = :keep, sftp_active = :sftp_a,
            sftp_protocol = :sftp_p, sftp_host = :sftp_h, sftp_port = :sftp_port, sftp_user = :sftp_u, sftp_path = :sftp_path,
            sftp_hostkey = :sftp_k, s3_active = :s3_a, s3_endpoint = :s3_e, s3_region = :s3_r, s3_bucket = :s3_b,
            s3_prefix = :s3_pre, s3_key = :s3_k, dav_active = :dav_a, dav_url = :dav_url, dav_user = :dav_u';
        // passwords and keys: only a new entry replaces the stored one
        foreach (BackupService::SECRET_FIELDS as $field)
        {
            $value = html_entity_decode(HTTP::_GP($field, '', true), ENT_QUOTES, 'UTF-8');
            if ($value !== '')
            {
                $sql .= ', '.$field.' = :'.$field;
                $params[':'.$field] = $value;
            }
        }
        Database::get()->update($sql.' WHERE id = 1;', $params);
        HTTP::redirectTo('admin.php?page=backup&msg=saved');
    }

    public function run(): void
    {
        try
        {
            $result = (new BackupService())->run();
            $failed = array_filter($result['targets'], fn ($r) => $r !== 'ok');
            HTTP::redirectTo('admin.php?page=backup&msg='.(empty($failed) ? 'done' : 'partial'));
        }
        catch (Throwable $e)
        {
            error_log('Backup: '.$e->getMessage());
            HTTP::redirectTo('admin.php?page=backup&msg=failed');
        }
    }

    public function download(): void
    {
        $name = HTTP::_GP('file', '');
        if (!BackupService::validName($name))
        {
            HTTP::redirectTo('admin.php?page=backup');
        }
        while (ob_get_level() > 0)
        {
            ob_end_clean();
        }
        header('Content-Type: application/gzip');
        header('Content-Disposition: attachment; filename="'.$name.'"');
        header('Content-Length: '.filesize(BackupService::DIR.$name));
        header('X-Content-Type-Options: nosniff');
        readfile(BackupService::DIR.$name);
        exit;
    }

    public function delete(): void
    {
        $name = HTTP::_GP('file', '');
        if (BackupService::validName($name))
        {
            unlink(BackupService::DIR.$name);
        }
        HTTP::redirectTo('admin.php?page=backup&msg=deleted');
    }
}
