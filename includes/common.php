<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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

if (isset($_POST['GLOBALS'])
    || isset($_GET['GLOBALS']))
{
    exit('You cannot set the GLOBALS-array from outside the script.');
}

$composer_auto_loader = __DIR__.'/../vendor/autoload.php';

if (file_exists($composer_auto_loader))
{
    require $composer_auto_loader;
}

if (function_exists('mb_internal_encoding'))
{
    mb_internal_encoding("UTF-8");
}

ignore_user_abort(true);
error_reporting(E_ALL);

// If date.timezone is invalid
date_default_timezone_set(@date_default_timezone_get());

ini_set('display_errors', 1);
header('Content-Type: text/html; charset=UTF-8');
define('TIMESTAMP', time());

require 'includes/constants.php';

ini_set('log_errors', 'On');
ini_set('error_log', 'includes/error.log');

require 'includes/GeneralFunctions.php';
set_exception_handler('exceptionHandler');
set_error_handler('errorHandler');

require 'includes/classes/ArrayUtil.php';
require 'includes/classes/Cache.php';
require 'includes/classes/Database.php';
require 'includes/classes/Config.php';
require 'includes/classes/FleetFunctions.php';
require 'includes/classes/HTTP.php';
require 'includes/classes/Language.php';
require 'includes/classes/PlayerUtil.php';
require 'includes/classes/Session.php';
require 'includes/classes/Universe.php';

require 'includes/classes/template.php';
require 'includes/classes/BBCode.php';

/* safe cookie support for old browsers like IE 6 - 9
// Say Browsers to Allow ThirdParty Cookies (Thanks to morktadela)
HTTP::sendHeader('P3P', 'CP="IDC DSP COR ADM DEVi TAIi PSA PSD IVAi IVDi CONi HIS OUR IND CNT"');
*/
define('AJAX_REQUEST', HTTP::_GP('ajax', 0));

if (MODE === 'INSTALL')
{
    return;
}

if (!file_exists('includes/config.php')
    || filesize('includes/config.php') === 0)
{
    HTTP::redirectTo('install/index.php');
}

try
{
    $sql = "SELECT dbVersion FROM %%SYSTEM%%;";
    $db_version = Database::get()->selectSingle($sql, [], 'dbVersion');
    $db_needs_upgrade = $db_version < DB_VERSION_REQUIRED;
}
catch (Exception $e)
{
    $db_needs_upgrade = true;
}

if ($db_needs_upgrade)
{
    HTTP::redirectTo('install/index.php?page=upgrade');
}

if (defined('DATABASE_VERSION')
    && DATABASE_VERSION === 'OLD')
{
    /* For our old Admin panel */
    require 'includes/classes/Database_BC.php';
    $DATABASE = new Database_BC();

    $db_table_names = Database::get()->getDbTableNames();
    $db_table_names = array_combine($db_table_names['keys'], $db_table_names['names']);

    foreach ($db_table_names as $db_alias => $db_name)
    {
        define(substr($db_alias, 2, -2), $db_name);
    }
}

$config = Config::get();
if(isset($config->timezone) && $config->timezone != '') {
	date_default_timezone_set($config->timezone);
}


if (MODE === 'INGAME'
    || MODE === 'ADMIN'
    || MODE === 'CRON')
{
    $session = Session::load();

    if (!$session->isValidSession())
    {
        $session->delete();
        HTTP::redirectTo('index.php?code=3');
    }

    require 'includes/vars.php';
    require 'includes/classes/BuildFunctions.php';
    require 'includes/classes/PlanetRessUpdate.php';
    require 'includes/classes/Buildings.php';

    if (!AJAX_REQUEST
        && MODE === 'INGAME'
        && isModuleAvailable(MODULE_FLEET_EVENTS))
    {
        require('includes/FleetHandler.php');
    }

    $db = Database::get();

    $sql = "SELECT
	userpoints.*, user.*, 
	COUNT(message.message_id) as messages
	FROM %%USERS%% as user
	LEFT JOIN %%MESSAGES%% as message ON message.message_owner = user.id AND message.message_unread = :unread
	LEFT JOIN %%USER_POINTS%% as userpoints ON userpoints.id_owner = user.id
	WHERE user.id = :user_id
	GROUP BY message.message_owner;";

    $USER = $db->selectSingle($sql, [
        ':unread'  => 1,
        ':user_id' => $session->userId,
    ]);

    if (empty($USER))
    {
        HTTP::redirectTo('index.php?code=3');
    }

    $LNG = new Language($USER['lang']);
    $LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);

    if ($config->game_disable === 1
        && $USER['authlevel'] == AUTH_USR)
    {
        ShowErrorPage::printError($LNG['sys_closed_game'].'<br><br>'.$config->close_reason, false);
    }

    if ($USER['bana'] == 1)
    {
        ShowErrorPage::printError("<font size=\"6px\">".$LNG['css_account_banned_message']."</font><br><br>".sprintf($LNG['css_account_banned_expire'], _date($LNG['php_tdformat'], $USER['banaday'], $USER['timezone']))."<br><br>".$LNG['css_goto_homeside'], false);
    }

    if (MODE === 'INGAME')
    {
        $universeAmount = count(Universe::getAvailableUniverses());
        if (Universe::current() != $USER['universe'] && $universeAmount > 1)
        {
            HTTP::redirectToUniverse($USER['universe']);
        }

        $session->selectActivePlanet();

        $sql = "SELECT * FROM %%PLANETS%% WHERE id = :planet_id;";
        $PLANET = $db->selectSingle($sql, [
            ':planet_id' => $session->planetId,
        ]);

        if (empty($PLANET))
        {
            $sql = "SELECT * FROM %%PLANETS%% WHERE id = :planet_id;";
            $PLANET = $db->selectSingle($sql, [
                ':planet_id' => $USER['id_planet'],
            ]);

            if (empty($PLANET))
            {
                throw new Exception("Main Planet does not exist!");
            }
            else
            {
                $session->planetId = $USER['id_planet'];
            }
        }

        $USER['factor'] = getFactors($USER);
        $USER['PLANETS'] = getPlanets($USER);
    }
    elseif (MODE === 'ADMIN')
    {
        error_reporting(E_ERROR | E_WARNING | E_PARSE);

        $USER['rights'] = unserialize($USER['rights']);
        $LNG->includeData(['ADMIN', 'CUSTOM']);
    }

}
elseif (MODE === 'LOGIN')
{
    $LNG = new Language();
    $LNG->getUserAgentLanguage();
    $LNG->includeData(['L18N', 'INGAME', 'PUBLIC', 'CUSTOM']);
}
elseif (MODE === 'CHAT')
{
    $session = Session::load();

    if (!$session->isValidSession())
    {
        HTTP::redirectTo('index.php?code=3');
    }
}
elseif (MODE === 'REPORT')
{
    $session = Session::load();
    $LNG = new Language();
    $lang = '';
    if ($session->isValidSession())
    {
        $sql = "SELECT `lang` FROM %%USERS%% WHERE `id` = :user_id";

        $USER = Database::get()->selectSingle($sql, [
            ':user_id' => $session->userId,
        ]);

        if (!$USER)
        {
            HTTP::redirectTo('index.php?code=3');
        }

        $lang = $USER['lang'];
    }
    else
    {
        $session->delete();
        $lang = $LNG->getUserAgentLanguage();
        if (!in_array($lang, Language::getAllowedLangs(true)))
        {
            $lang = 'en';
        }
    }

    $LNG->setLanguage($lang);
    $LNG->includeData(['FLEET']);
    $LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);

    require 'includes/vars.php';
}
