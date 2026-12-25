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

/**
 *
 */
class ShowInfosPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $LNG, $USER, $config;

        // @ for open_basedir
        if (@file_exists(ini_get('error_log')))
        {
            $lines = count(file(ini_get('error_log')));
        }
        else
        {
            $lines = 0;
        }

        try
        {
            $date_time_zone_server = new DateTimeZone($config->timezone);
        }
        catch (Exception $e)
        {
            $date_time_zone_server = new DateTimeZone(date_default_timezone_get());
        }

        try
        {
            $date_time_zone_user = new DateTimeZone($USER['timezone']);
        }
        catch (Exception $e)
        {
            $date_time_zone_user = new DateTimeZone(date_default_timezone_get());
        }

        try
        {
            $date_time_zone_php = new DateTimeZone(ini_get('date.timezone'));
        }
        catch (Exception $e)
        {
            $date_time_zone_php = new DateTimeZone(date_default_timezone_get());
        }

        $date_time_server = new DateTime("now", $date_time_zone_server);
        $date_time_user = new DateTime("now", $date_time_zone_user);
        $date_time_php = new DateTime("now", $date_time_zone_php);

        $sql = "SELECT dbVersion FROM %%SYSTEM%%;";

        $db_version = Database::get()->selectSingle($sql, [], 'dbVersion');

        $this->assign([
            'info_information'     => sprintf($LNG['info_information'], 'https://github.com/ultimateXnova/ultimateXnova/issues'),
            'info'                 => $_SERVER['SERVER_SOFTWARE'],
            'php_version'          => PHP_VERSION,
            'php_api_version'      => PHP_SAPI,
            'game_version'         => $config->version.(file_exists(ROOT_PATH.'/.git/ORIG_HEAD') ? ' ('.trim(file_get_contents(ROOT_PATH.'/.git/ORIG_HEAD')).')' : ''),
            'mysql_client_version' => Database::get()->getMySQLClientVersion(),
            'mysql_server_version' => Database::get()->getMySQLServerVersion(),
            'root'                 => $_SERVER['SERVER_NAME'],
            'gameroot'             => $_SERVER['SERVER_NAME'].str_replace('/admin.php', '', $_SERVER['PHP_SELF']),
            'json'                 => function_exists('json_encode') ? $LNG['ad_infos_yes'] : $LNG['ad_infos_no'],
            'bcmath'               => extension_loaded('bcmath') ? $LNG['ad_infos_yes'] : $LNG['ad_infos_no'],
            'curl'                 => extension_loaded('curl') ? $LNG['ad_infos_yes'] : $LNG['ad_infos_no'],
            'browser'              => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'safemode'             => ini_get('safe_mode') ? $LNG['ad_infos_yes'] : $LNG['ad_infos_no'],
            'memory'               => ini_get('memory_limit'),
            'suhosin'              => ini_get('suhosin.request.max_value_length') ? $LNG['ad_infos_yes'] : $LNG['ad_infos_no'],
            'log_errors'           => ini_get('log_errors') ? $LNG['ad_infos_active'] : $LNG['ad_infos_inactive'],
            'errorlog'             => ini_get('error_log'),
            'errorloglines'        => $lines,
            'db_version'           => $db_version,
            // name => [present, wanted]: an extension should be there, safe mode and Suhosin should not
            'info_flags'           => [
                'JSON'                     => [function_exists('json_encode'), true],
                'BCMath'                   => [extension_loaded('bcmath'), true],
                'cURL'                     => [extension_loaded('curl'), true],
                $LNG['ad_infos_safe_mode'] => [(bool) ini_get('safe_mode'), false],
                'Suhosin'                  => [(bool) ini_get('suhosin.request.max_value_length'), false],
            ],
            'php_tz'               => $date_time_php->getOffset() / 3600,
            'conf_tz'              => $date_time_server->getOffset() / 3600,
            'user_tz'              => $date_time_user->getOffset() / 3600,
        ]);

        $this->display('page.information.default.tpl');

    }

    public function clearCache(): void
    {
        global $LNG;
        self::requirePost();
        ClearCache();
        // and the files kept by the browsers and apps of all players
        Database::get()->update('UPDATE %%SYSTEM%% SET asset_rev = asset_rev + 1;');
        $this->done($LNG['cc_cache_clear'], 'admin.php?page=infos');
    }

    public function updateStats(): void
    {
        global $LNG;
        self::requirePost();
        require_once 'includes/classes/statbuilder.php';
        $result = (new statbuilder())->makeStats();
        $this->done($LNG['sb_stats_updated'].' '.trim(strip_tags(sprintf($LNG['sb_stats_update'], $result['total_time']))), 'admin.php?page=infos');
    }
}
