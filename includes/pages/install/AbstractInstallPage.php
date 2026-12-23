<?php

/**
 *  ultimateXnova
 *
 * Shared by all pages of the setup: templates, steps and the state of the installation.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

abstract class AbstractInstallPage
{
    /** the setup only opens while this file exists */
    public const KEY_FILE = 'includes/ENABLE_INSTALL_TOOL';

    protected const CONFIG = 'includes/config.php';

    /** cookie of the browser the installation belongs to */
    private const OWNER = 'uxn_setup';

    /** steps of an installation, in order */
    protected const STEPS = ['start', 'server', 'database', 'features', 'admin', 'done'];

    /** names of the languages in their own language, in the order of the selection */
    private const LANGS = ['de' => 'Deutsch', 'bar' => 'Boarisch', 'en' => 'English', 'es' => 'Español', 'fr' => 'Français', 'it' => 'Italiano',
        'pl' => 'Polski', 'pt' => 'Português', 'tr' => 'Türkçe', 'ru' => 'Русский', 'ar' => 'العربية', 'zh' => '中文'];

    abstract public function show(): void;

    /** @param string $step one of STEPS, empty outside of the installation */
    protected function display(string $file, array $data = [], string $step = ''): never
    {
        global $LNG;

        $allowed = Language::getAllowedLangs(false);
        $steps = [];
        $at = (int) array_search($step, self::STEPS, true);
        foreach ($step === '' ? [] : self::STEPS as $i => $key)
        {
            $steps[] = ['name' => $LNG['ins_step_'.$key], 'state' => $i < $at ? 'done' : ($i === $at ? 'now' : 'open')];
        }

        HTTP::sendHeader('Cache-Control', 'no-store');
        HTTP::sendHeader('X-Frame-Options', 'DENY');
        HTTP::sendHeader('X-Content-Type-Options', 'nosniff');
        HTTP::sendHeader('Referrer-Policy', 'same-origin');
        HTTP::sendHeader('Content-Security-Policy', "default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; connect-src 'self' data: blob:; "
            ."worker-src 'self' blob:; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");

        $tpl = new template();
        $tpl->setCaching(Smarty::CACHING_OFF);
        $tpl->setTemplateDir(ROOT_PATH.'styles/templates/install/');
        $tpl->assign($data + [
            'LNG'     => $LNG,
            'lang'    => $LNG->getLanguage(),
            'langs'   => array_intersect_key(self::LANGS, $allowed) + $allowed,
            'steps'   => $steps,
            'step_nr' => $at + 1,
            'step_all' => count(self::STEPS),
            'left'    => count(self::STEPS) - $at - 1,
            'version' => trim((string) file_get_contents('install/VERSION')),
            'asset'   => (int) @filemtime('styles/theme/nextgen/css/install.css'),
        ]);
        $tpl->display('extends:layout.tpl|'.$file);
        exit;
    }

    /**
     * The installation belongs to the browser that started it: a random token in a cookie, its hash in the key file.
     * Everyone else sees the locked page. The cookie is strict, so forms of other websites do not work either.
     */
    protected function owned(): bool
    {
        $content = (string) file_get_contents(self::KEY_FILE);
        $token = $_COOKIE[self::OWNER] ?? '';
        if (preg_match('/^owner:([0-9a-f]{64})$/m', $content, $match))
        {
            return is_string($token) && hash_equals($match[1], hash('sha256', $token));
        }

        $token = bin2hex(random_bytes(32));
        $content = ltrim(trim($content)."\nowner:".hash('sha256', $token)."\n");
        if (@file_put_contents(self::KEY_FILE, $content, LOCK_EX) === false)
        {
            // uploaded by another system user: replace it, the folder is writable
            @unlink(self::KEY_FILE);
            if (@file_put_contents(self::KEY_FILE, $content, LOCK_EX) === false)
            {
                return false;
            }
        }
        setcookie(self::OWNER, $token, ['path' => dirname($_SERVER['SCRIPT_NAME']), 'secure' => HTTPS, 'httponly' => true, 'samesite' => 'Strict']);

        return true;
    }

    protected function go(string $query): never
    {
        HTTP::redirectTo('index.php'.$query);
        exit;
    }

    /** a field of the form as it was typed */
    protected function post(string $name, string $default = ''): string
    {
        return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : $default;
    }

    /** access data of includes/config.php, null when there is none */
    protected function config(): ?array
    {
        $database = [];
        if (is_file(self::CONFIG) && filesize(self::CONFIG) > 0)
        {
            require self::CONFIG;
        }

        return empty($database['databasename']) ? null : $database;
    }

    protected function connect(array $database): PDO
    {
        return new PDO('mysql:host='.$database['host'].';port='.(int) $database['port'].';dbname='.$database['databasename'].';charset=utf8mb4', $database['user'], $database['userpw'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 8,
        ]);
    }

    /** tables of the database that start with the prefix */
    protected function tables(PDO $pdo, string $prefix): array
    {
        return array_values(array_filter($pdo->query('SHOW TABLES;')->fetchAll(PDO::FETCH_COLUMN), static fn (string $t): bool => str_starts_with($t, $prefix)));
    }

    /** new = nothing there yet, tables = the administrator is missing, ready = installed */
    protected function state(): string
    {
        $database = $this->config();
        if ($database === null)
        {
            return 'new';
        }
        try
        {
            $pdo = $this->connect($database);
            if (!in_array($database['tableprefix'].'users', $this->tables($pdo, $database['tableprefix']), true))
            {
                return 'new';
            }

            return (int) $pdo->query('SELECT COUNT(*) FROM `'.$database['tableprefix'].'users`;')->fetchColumn() > 0 ? 'ready' : 'tables';
        }
        catch (PDOException)
        {
            return 'new';
        }
    }
}
