<?php

/**
 *  ultimateXnova
 *
 * Brings the database of an existing game to the version of the files.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowUpgradePage extends AbstractInstallPage
{
    public function show(): void
    {
        global $LNG;
        // without a working connection there is nothing to update
        if ($this->state() === 'new')
        {
            $this->go('');
        }
        $from = $this->version();
        $files = $this->pending($from);
        $data = ['from' => $from, 'to' => DB_VERSION_REQUIRED, 'pending' => count($files), 'done' => false, 'skipped' => 0, 'error' => '', 'detail' => ''];

        $data['name'] = $this->post('name');
        $allowed = $files !== [] && $_SERVER['REQUEST_METHOD'] === 'POST' && $this->isAdmin($data['name'], (string) ($_POST['password'] ?? ''));
        if ($files !== [] && $_SERVER['REQUEST_METHOD'] === 'POST' && !$allowed)
        {
            sleep(2); // guessing takes time
            $data['error'] = $LNG['ins_err_login'];
        }
        if ($allowed)
        {
            @set_time_limit(600);
            try
            {
                $this->backup();
                $data['skipped'] = $this->run($files);
                $data['done'] = true;
                @unlink(self::KEY_FILE);
            }
            catch (Throwable $e)
            {
                error_log('Database update: '.$e->getMessage());
                $data['error'] = $LNG['ins_update_failed'];
                $data['detail'] = $e->getMessage();
            }
        }
        $data['key_left'] = is_file(self::KEY_FILE);
        $this->display('upgrade.tpl', $data);
    }

    /** Only an administrator of the game may change its database. Reads columns that every version has */
    private function isAdmin(string $name, string $password): bool
    {
        $database = $this->config();
        $stmt = $this->connect($database)->prepare('SELECT password FROM `'.$database['tableprefix'].'users` WHERE (username = :n OR email = :m) AND authlevel = '.AUTH_ADM.';');
        $stmt->execute([':n' => $name, ':m' => $name]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $hash)
        {
            if (password_verify($password, (string) $hash))
            {
                return true;
            }
        }

        return false;
    }

    private function version(): int
    {
        try
        {
            return (int) Database::get()->selectSingle('SELECT dbVersion FROM %%SYSTEM%%;', [], 'dbVersion');
        }
        catch (Throwable)
        {
            return 0;
        }
    }

    /** version => file of the migrations that are still missing, oldest first */
    private function pending(int $from): array
    {
        $files = [];
        foreach (glob('install/migrations/migration_*.sql') ?: [] as $file)
        {
            $version = (int) substr(basename($file), 10, -4);
            if ($version > $from && $version <= DB_VERSION_REQUIRED)
            {
                $files[$version] = $file;
            }
        }
        ksort($files);

        return $files;
    }

    private function backup(): void
    {
        $database = $this->config();
        $tables = $this->tables($this->connect($database), $database['tableprefix']);
        if ($tables === [])
        {
            throw new Exception('No tables found for the backup.');
        }
        require_once 'includes/classes/SQLDumper.php';
        (new SQLDumper())->dumpTablesToFile($tables, 'includes/backups/ultimateXnovaBackup_'.date('Y_m_d_H_i_s', TIMESTAMP).'.sql');
    }

    /** @return int statements that failed and were skipped; they are in the error log */
    private function run(array $files): int
    {
        $db = Database::get();
        $skipped = 0;
        foreach ($files as $file)
        {
            $sql = str_replace(['%PREFIX%', "\r\n"], [DB_PREFIX, "\n"], (string) file_get_contents($file));
            foreach (array_filter(array_map('trim', explode(";\n", $sql."\n"))) as $query)
            {
                try
                {
                    $db->nativeQuery($query);
                }
                catch (Exception $e)
                {
                    $skipped++;
                    error_log('Query: ['.$query.'] failed. Error: '.$e->getMessage().'. Skipped');
                }
            }
        }
        $db->update('UPDATE %%SYSTEM%% SET dbVersion = '.DB_VERSION_REQUIRED.';');
        ClearCache();

        return $skipped;
    }
}
