<?php

/**
 *  ultimateXnova
 *
 * Installation step by step: server check, database, features, administrator.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

require_once 'includes/classes/SecureLogin.php';

class ShowInstallPage extends AbstractInstallPage
{
    private const PHP_MIN = '8.2.0';

    /** what the game has without any module: text => icon */
    private const BASE = ['build' => 'base', 'fleet' => 'rocket', 'galaxy' => 'planet', 'alliance' => 'people', 'command' => 'radar', 'simulator' => 'sword',
        'trade' => 'swap', 'multiverse' => 'layers', 'mobile' => 'phone', 'login' => 'shield', 'admin' => 'sliders', 'languages' => 'globe'];

    /** the premium modules of ultimatexnova.de: text => [folder in premium/, icon, has a picture] */
    private const PREMIUM = [
        'views3d'      => ['views3d', 'cube', true],
        'immersive'    => ['immersive', 'expand', true],
        'achievements' => ['achievements', 'star', true],
        'races'        => ['races', 'people', true],
        'pirates'      => ['pirates', 'warn', true],
        'traders'      => ['traders', 'swap', true],
        'events'       => ['events', 'star', true],
        'stealth'      => ['stealth', 'eye', true],
        'chat'         => ['chat', 'chat', true],
        'discord'      => ['discord-bridge', 'link', true],
        'bots'         => ['bots', 'bot', true],
        'items'        => ['items', 'bolt', true],
        'coupons'      => ['coupons', 'ticket', true],
        'newsletter'   => ['newsletter', 'mail', true],
        'oauth'        => ['oauth', 'key', true],
    ];

    public function show(): void
    {
        $state = $this->state();
        if ($state === 'ready')
        {
            $this->go('');
        }
        if (!$this->owned())
        {
            $this->display('locked.tpl', ['key_file' => self::KEY_FILE, 'installed' => false, 'other' => true]);
        }
        $step = HTTP::_GP('step', 'server');
        if (in_array($step, ['features', 'admin'], true))
        {
            // both need the tables
            $state === 'tables' ? $this->$step() : $this->go('?page=install&step=database');
        }
        $step === 'database' && $state === 'tables' && $this->go('?page=install&step=features');
        $step === 'database' ? $this->database() : $this->server();
    }

    private function server(): never
    {
        global $LNG;
        $checks = [];
        $add = static function (string $name, bool $ok, string $value, bool $needed = true) use (&$checks): void
        {
            $checks[] = ['name' => $name, 'value' => $value, 'state' => $ok ? 'ok' : ($needed ? 'bad' : 'warn')];
        };

        $php = version_compare(PHP_VERSION, self::PHP_MIN, '>=');
        $add('PHP', $php, PHP_VERSION.($php ? '' : ' · '.sprintf($LNG['ins_min'], self::PHP_MIN)));
        foreach (['pdo_mysql' => true, 'mbstring' => true, 'gd' => false, 'curl' => false, 'openssl' => false] as $extension => $needed)
        {
            $there = extension_loaded($extension);
            $add($LNG['ins_ext_'.$extension], $there, $there ? $extension : $extension.' · '.$LNG[$needed ? 'ins_missing' : 'ins_missing_optional'], $needed);
        }
        clearstatcache();
        foreach (['cache', 'cache/templates', 'cache/sessions', 'includes', 'includes/backups'] as $dir)
        {
            $ok = (is_dir($dir) || @mkdir($dir)) && is_writable($dir);
            $add($dir.'/', $ok, $LNG[$ok ? 'ins_writable' : 'ins_not_writable']);
        }

        $this->display('server.tpl', ['checks' => $checks, 'ready' => !in_array('bad', array_column($checks, 'state'), true)], 'server');
    }

    private function database(): never
    {
        global $LNG;
        $data = ['error' => '', 'detail' => ''];
        foreach (['host' => 'localhost', 'port' => '3306', 'user' => '', 'name' => '', 'prefix' => 'uxn_'] as $field => $default)
        {
            $data[$field] = $this->post($field, (string) (getenv('DB_'.strtoupper($field)) ?: $default));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $database = ['host' => $data['host'], 'port' => (int) $data['port'], 'user' => $data['user'], 'userpw' => (string) ($_POST['password'] ?? ''),
                'databasename' => $data['name'], 'tableprefix' => $data['prefix']];
            try
            {
                $data['error'] = $this->install($database);
            }
            catch (Throwable $e)
            {
                error_log('Setup: '.$e->getMessage());
                $data['error'] = $LNG['ins_err_tables'];
                $data['detail'] = $e->getMessage();
            }
            if ($data['error'] === '')
            {
                $this->go('?page=install&step=features');
            }
            if (is_array($data['error']))
            {
                [$data['error'], $data['detail']] = $data['error'];
            }
        }
        $this->display('database.tpl', $data, 'database');
    }

    /** writes the configuration and creates the tables. @return string|array empty when all went well, otherwise message or [message, detail] */
    private function install(array $database): string|array
    {
        global $LNG;
        if ($database['host'] === '' || $database['user'] === '' || $database['databasename'] === '' || $database['port'] < 1)
        {
            return $LNG['ins_err_fields'];
        }
        if (!preg_match('/^[a-z][a-z0-9_]{0,35}$/i', $database['tableprefix']))
        {
            return $LNG['ins_err_prefix'];
        }
        try
        {
            $pdo = $this->connect($database);
        }
        catch (PDOException $e)
        {
            return [$LNG['ins_err_connect'], $e->getMessage()];
        }
        if ($this->tables($pdo, $database['tableprefix']) !== [])
        {
            return $LNG['ins_err_used'];
        }

        $salt = substr(strtr(base64_encode(random_bytes(24)), '+=', './'), 0, 22);
        $values = array_map(static fn (string|int $v): string => addcslashes((string) $v, "'\\"), [...array_values($database), $salt, bin2hex(random_bytes(24))]);
        if (@file_put_contents(self::CONFIG, vsprintf((string) file_get_contents('includes/config.sample.php'), $values)) === false)
        {
            return $LNG['ins_err_config'];
        }
        @chmod(self::CONFIG, 0640); // the database password is nobody else's business
        if (function_exists('opcache_invalidate'))
        {
            @opcache_invalidate(ROOT_PATH.self::CONFIG, true);
        }

        try
        {
            @set_time_limit(300);
            $this->createTables();
        }
        catch (Throwable $e)
        {
            // nothing stays behind, so that the step can simply be repeated
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');
            foreach ($this->tables($pdo, $database['tableprefix']) as $table)
            {
                $pdo->exec('DROP TABLE IF EXISTS `'.str_replace('`', '', $table).'`;');
            }
            @unlink(self::CONFIG);
            throw $e;
        }
        @touch('includes/error.log');

        return '';
    }

    private function createTables(): void
    {
        global $LNG;
        $pdo = Database::get()->getHandle(); // reads the new configuration and defines DB_PREFIX
        $version = trim((string) file_get_contents('install/VERSION'));
        $result = $pdo->query(str_replace(
            ['%PREFIX%', '%VERSION%', '%REVISION%', '%DB_VERSION%'],
            [DB_PREFIX, $version, (string) (explode('.', $version)[2] ?? 0), (string) DB_VERSION_REQUIRED],
            (string) file_get_contents('install/install.sql')
        ));
        // an error in one of the later statements only shows up when its result is fetched
        while ($result->nextRowset())
        {
        }
        $result->closeCursor();

        $config = Config::get(ROOT_UNI);
        $config->timezone = @date_default_timezone_get();
        $config->lang = $LNG->getLanguage();
        $config->announcement_text = $LNG['ins_announcement'].$version;
        $config->uni_name = $LNG['fcm_universe'].' '.ROOT_UNI;
        $config->close_reason = $LNG['ins_closed'];
        $config->moduls = implode(';', array_map(Modules::first(...), range(0, MODULE_AMOUNT - 1)));
        $config->save();
    }

    private function features(): never
    {
        global $LNG;
        $base = $premium = [];
        foreach (self::BASE as $key => $icon)
        {
            $base[] = ['name' => $LNG['ins_base_'.$key], 'icon' => $icon];
        }
        foreach (self::PREMIUM as $key => [$folder, $icon, $picture])
        {
            $premium[] = ['name' => $LNG['ins_mod_'.$key], 'icon' => $icon, 'image' => $picture ? $key : '', 'there' => is_file('premium/'.$folder.'/module.php')];
        }
        $lang = $LNG->getLanguage();
        $this->display('features.tpl', ['base' => $base, 'premium' => $premium, 'site' => 'https://ultimatexnova.de/'.($lang === 'de' ? '' : $lang.'/').'#hosting'], 'features');
    }

    private function admin(): never
    {
        global $LNG;
        $data = ['name' => $this->post('name'), 'mail' => $this->post('mail'), 'hint' => SecureLogin::passwordHint(), 'error' => '', 'detail' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $password = (string) ($_POST['password'] ?? '');
            $problem = SecureLogin::passwordProblem($password, $data['name'], $data['mail']);
            if (mb_strlen($data['name']) < 3 || mb_strlen($data['name']) > 20 || !PlayerUtil::isNameValid($data['name']))
            {
                $data['error'] = $LNG['ins_err_name'];
            }
            elseif (!PlayerUtil::isMailValid($data['mail']))
            {
                $data['error'] = $LNG['ins_err_mail'];
            }
            elseif ($problem !== '')
            {
                $data['error'] = $LNG[$problem];
            }
            else
            {
                try
                {
                    $this->createAdmin($data['name'], $password, $data['mail']);
                    @unlink(self::KEY_FILE);
                    clearstatcache();
                    $this->display('done.tpl', ['key_file' => is_file(self::KEY_FILE) ? self::KEY_FILE : ''], 'done');
                }
                catch (Throwable $e)
                {
                    error_log('Setup: '.$e->getMessage());
                    foreach (['USERS', 'ACCOUNTS', 'PLANETS', 'USER_POINTS'] as $table)
                    {
                        Database::get()->delete('DELETE FROM %%'.$table.'%%;'); // half an account would block the next try
                    }
                    $data['error'] = $LNG['ins_err_admin'];
                    $data['detail'] = $e->getMessage();
                }
            }
        }
        $this->display('admin.tpl', $data, 'admin');
    }

    private function createAdmin(string $name, string $password, string $mail): void
    {
        global $LNG, $resource, $reslist, $pricelist, $requeriments, $CombatCaps, $ProdGrid;
        require 'includes/vars.php';
        [$user_id] = PlayerUtil::createPlayer(ROOT_UNI, $name, PlayerUtil::cryptPassword($password), $mail, $LNG->getLanguage(), 1, 1, 2, null, AUTH_ADM);
        Database::get()->update('UPDATE %%USERS%% SET email_verified = 1 WHERE id = :id;', [':id' => $user_id]);

        // signed in right away
        $session = Session::create();
        session_regenerate_id(true);
        $session->userId = $user_id;
        $session->adminAccess = 1;
    }
}
