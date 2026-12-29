<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */
class Config
{
    protected array $config_data = [];
    protected array $update_records = [];
    protected static $instances = [];

    // Global configkeys
    protected static array $global_config_keys = ['version', 'game_name', 'stat', 'stat_level', 'stat_last_update',
        'stat_settings', 'stat_update_time', 'stat_last_db_update', 'stats_fly_lock',
        'cron_lock', 'google_recaptcha_active', 'google_recaptcha_public_key',
        'google_recaptcha_private_key', 'mail_active', 'mail_use', 'smtp_host',
        'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_ssl', 'smtp_sendmail',
        'smail_path', 'ga_active', 'ga_key', 'login_theme_color',
        'chat_closed', 'chat_allowchan', 'chat_allowmes', 'chat_allowdelmes',
        'chat_logmessage', 'chat_nickchange', 'chat_botname', 'chat_channelname',
        'chat_socket_active', 'chat_socket_host', 'chat_socket_ip', 'chat_socket_port',
        'chat_socket_chatid', 'ttf_file', 'sendmail_inactive', 'del_user_sendmail',
        'del_user_automatic', 'del_oldstuff', 'del_user_manually', 'ref_max_referals',
        'disclaimer_address', 'disclaimer_phone', 'disclaimer_mail', 'disclaimer_notice',
        'disclaimer_name', 'disclaimer_responsible', 'disclaimer_register', 'disclaimer_vat',
        // set on the server page, so they apply to every universe
        'timezone', 'dst', 'password_recover_type', 'message_delete_behavior', 'message_delete_days',
        'use_recaptcha_on_login', 'use_recaptcha_on_register', 'use_recaptcha_on_admin_login'];

    public static function getGlobalConfigKeys(): array
    {
        return self::$global_config_keys;
    }

    /**
     * Return an config object for the requested universe
     *
     * @param int $universe Universe ID
     *
     * @return Config
     */

    public static function get(int $universe = 0): Config
    {
        if (empty(self::$instances))
        {
            self::generateInstances();
        }

        if ($universe === 0)
        {
            $universe = Universe::current();
        }

        if (!isset(self::$instances[$universe]))
        {
            throw new Exception("Unknown universe id: ".$universe);
        }

        return self::$instances[$universe];
    }

    public static function reload(): void
    {
        self::generateInstances();
    }

    private static function generateInstances(): void
    {
        $db = Database::get();
        $configResult = $db->nativeQuery("SELECT * FROM %%CONFIG%%;");
        foreach ($configResult as $configRow)
        {
            self::$instances[$configRow['uni']] = new self($configRow);
            Universe::add($configRow['uni']);
        }
    }

    /**
     * A mail account from $mail in includes/config.php: the admin centre can neither show nor change it.
     * The password is missing here on purpose, only mailPassword() knows it.
     */
    public static function fixedMail(): array
    {
        return array_diff_key(self::mailFile(), ['pass' => 1]);
    }

    public static function mailPassword(): string
    {
        return self::mailFile()['pass'] ?? (string) self::get()->smtp_pass;
    }

    private static function mailFile(): array
    {
        static $fixed = null;
        if ($fixed === null)
        {
            $mail = [];
            if (is_file('includes/config.php'))
            {
                include 'includes/config.php';
            }
            $fixed = empty($mail['host']) ? [] : [
                'mail_use' => '2', 'smtp_host' => (string) $mail['host'], 'smtp_port' => (string) ($mail['port'] ?? 587), 'smtp_ssl' => (string) ($mail['ssl'] ?? 'tls'),
                'smtp_user' => (string) ($mail['user'] ?? ''), 'smtp_sendmail' => (string) ($mail['from'] ?? ''), 'smtp_pass' => '', 'pass' => (string) ($mail['pass'] ?? ''),
            ];
        }

        return $fixed;
    }

    public function __construct(array $data)
    {
        $this->config_data = $data;
    }

    /** The game version comes from includes/version.php, not from the database */
    public static function gameVersion(): ?string
    {
        static $version = false;
        if ($version === false)
        {
            $file = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2).'/').'includes/version.php';
            $version = is_file($file) ? trim((string) (include $file)) : '';
        }

        return $version !== '' ? $version : null;
    }

    public function __get(string $key): string
    {
        if ($key === 'version' && ($file_version = self::gameVersion()) !== null)
        {
            return $file_version;
        }

        if ((str_starts_with($key, 'smtp_') || $key === 'mail_use') && isset(self::fixedMail()[$key]))
        {
            return self::fixedMail()[$key];
        }

        if (!isset($this->config_data[$key]))
        {
            throw new UnexpectedValueException(sprintf("Unknown configuration key %s!", $key));
        }

        return $this->config_data[$key];
    }

    public function __set(string $key, $value): void
    {
        if (!isset($this->config_data[$key]))
        {
            throw new UnexpectedValueException(sprintf("Unknown configuration key %s!", $key));
        }
        $this->update_records[] = $key;
        $this->config_data[$key] = $value;
    }

    public function __isset(string $key): bool
    {
        return isset($this->config_data[$key]);
    }

    public function save($options = null): bool
    {
        if (empty($this->update_records))
        {
            // Do nothing here.
            return true;
        }

        if (is_null($options))
        {
            $options = [];
        }

        $options += [
            'noGlobalSave' => false,
        ];

        $updateData = [];
        $params = [];
        foreach ($this->update_records as $columnName)
        {
            $updateData[] = '`' . $columnName . '` = :' . $columnName;
            $params[':' . $columnName] = $this->config_data[$columnName];

            //TODO: find a better way ...
            if (!$options['noGlobalSave'] && in_array($columnName, self::$global_config_keys))
            {
                foreach (Universe::getAvailableUniverses() as $universeId)
                {
                    if ($universeId != $this->config_data['uni'])
                    {
                        $config = Config::get($universeId);
                        $config->$columnName = $this->config_data[$columnName];
                        $config->save(['noGlobalSave' => true]);
                    }
                }
            }
        }

        $sql = 'UPDATE %%CONFIG%% SET '.implode(', ', $updateData).' WHERE `UNI` = :universe';
        $params[':universe'] = $this->config_data['uni'];
        $db = Database::get();
        $db->update($sql, $params);

        $this->update_records = [];
        return true;
    }
}
