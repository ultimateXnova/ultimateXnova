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

// errors are shown as a neutral page with a code; the details go to the log and a support ticket
ini_set('display_errors', 0);
// the values of function calls stay out of the log, a password may be among them
ini_set('zend.exception_ignore_args', '1');
header('Content-Type: text/html; charset=UTF-8');
define('TIMESTAMP', time());

require 'includes/constants.php';

ini_set('log_errors', 'On');
ini_set('error_log', __DIR__.'/error.log');

require 'includes/GeneralFunctions.php';
set_exception_handler('exceptionHandler');
set_error_handler('errorHandler');
// work after the page (backup, bot, session) finds its files: some servers change the folder at the end of a script
register_shutdown_function(static function (): void {
    chdir(dirname(__DIR__));
});
register_shutdown_function('fatalErrorHandler');

require 'includes/classes/ArrayUtil.php';
require 'includes/classes/Cache.php';
require 'includes/classes/Database.php';
require 'includes/classes/Config.php';
require 'includes/classes/FleetFunctions.php';
require 'includes/classes/FleetOrder.php';
require 'includes/classes/ResearchInfo.php';
require 'includes/classes/HTTP.php';
require 'includes/classes/Language.php';
require 'includes/classes/PlayerUtil.php';
require 'includes/classes/NameGuard.php';
require 'includes/classes/IpBan.php';
require 'includes/classes/CommandCenter.php';
require 'includes/classes/News.php';
require 'includes/classes/Referral.php';
require 'includes/classes/PlanetLook.php';
require 'includes/classes/Session.php';
require 'includes/classes/Universe.php';

require 'includes/classes/template.php';
require 'includes/classes/BBCode.php';
require 'includes/classes/ThemeColor.php';
require 'includes/classes/Modules.php';
require 'includes/classes/Accounts.php';
require 'includes/classes/AccountRemoval.php';
require 'includes/classes/ReportStore.php';
require 'includes/classes/Rtl.php';
require 'includes/classes/RememberMe.php';
require 'includes/classes/BotShield.php';
require 'includes/classes/Multiverse.php';
require 'includes/classes/Onboarding.php';
require 'includes/classes/FirstSteps.php';
require 'includes/classes/Away.php';
require 'includes/classes/AllianceFinder.php';
require 'includes/classes/Wiki.php';

/* safe cookie support for old browsers like IE 6 - 9
// Say Browsers to Allow ThirdParty Cookies (Thanks to morktadela)
HTTP::sendHeader('P3P', 'CP="IDC DSP COR ADM DEVi TAIi PSA PSD IVAi IVDi CONi HIS OUR IND CNT"');
*/
define('AJAX_REQUEST', HTTP::_GP('ajax', 0));

if (MODE === 'INSTALL')
{
    define('ASSET_REV', ASSET_VERSION);
    return;
}

if (!file_exists('includes/config.php')
    || filesize('includes/config.php') === 0)
{
    HTTP::redirectTo('install/index.php');
}

try
{
    $system_row = Database::get()->selectSingle('SELECT * FROM %%SYSTEM%%;');
    $db_needs_upgrade = ($system_row['dbVersion'] ?? 0) < DB_VERSION_REQUIRED;
    // version of the css, js and picture files in every address (?v=) and of the store in the browser (sw.js)
    define('ASSET_REV', ASSET_VERSION.(empty($system_row['asset_rev']) ? '' : '.'.(int) $system_row['asset_rev']));
}
catch (Exception $e)
{
    $db_needs_upgrade = true;
}

if ($db_needs_upgrade)
{
    HTTP::redirectTo('install/index.php?page=upgrade');
}

// the session of a player who stays signed in is renewed before anything asks who is playing
if (MODE !== 'CRON' || !isset($_GET['key']))
{
    RememberMe::resume();
}

$config = Config::get();
if(isset($config->timezone) && $config->timezone != '') {
	date_default_timezone_set($config->timezone);
}

// premium packages (premium/<name>/) register what they add
Modules::bootPremium();


if (MODE === 'INGAME'
    || MODE === 'ADMIN'
    || (MODE === 'CRON' && !isset($_GET['key']))) // server cron with a key runs without a player session
{
    $session = Session::load();

    if (!$session->isValidSession())
    {
        $session->delete();
        // the app opened without a sign-in: no error, just the start page
        HTTP::redirectTo(isset($_GET['pwa']) ? 'index.php' : 'index.php?code=3');
    }

    // Staff controlling a bot (admin centre "Bot steuern"): back to their own account
    if (MODE === 'INGAME' && !empty($session->impersonatorId) && HTTP::_GP('bot_control_end', 0) === 1)
    {
        $session->userId = (int) $session->impersonatorId;
        $session->impersonatorId = 0;
        $session->planetId = 0;
        $session->adminAccess = 1;
        $session->save();
        HTTP::redirectTo('admin.php?page=bots');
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
	0 as messages,
	COUNT(message.message_id) as reports_unread,
	COALESCE(SUM(message.message_type = 3 AND message.message_text LIKE :defrole), 0) as attacks_unread
	FROM %%USERS%% as user
	LEFT JOIN %%MESSAGES%% as message ON message.message_owner = user.id AND message.message_unread = :unread
	LEFT JOIN %%USER_POINTS%% as userpoints ON userpoints.id_owner = user.id
	WHERE user.id = :user_id
	GROUP BY message.message_owner;";

    $USER = $db->selectSingle($sql, [
        ':unread'  => 1,
        ':defrole' => '%&quot;role&quot;:&quot;def&quot;%',
        ':user_id' => $session->userId,
    ]);

    if (empty($USER))
    {
        HTTP::redirectTo('index.php?code=3');
    }

    Away::notice($session, (int) $USER['id'], (int) $USER['onlinetime']);

    // old addresses with uniN/ lead to the short one
    if (MODE === 'INGAME' && !UNIS_WILDCAST && !AJAX_REQUEST && $_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('!/uni\d+/$!', HTTP_ROOT))
    {
        HTTP::redirectTo(Multiverse::gameUrl((int) $USER['universe'], (string) ($_SERVER['QUERY_STRING'] ?? '')), true);
    }

    $LNG = new Language($USER['lang']);
    $LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);

    if ($config->game_disable === 1
        && $USER['authlevel'] == AUTH_USR)
    {
        ShowErrorPage::printError($LNG['sys_closed_game'].'<br><br>'.$config->close_reason, false);
    }

    // a ban with an end date is over once that date has passed
    if ($USER['bana'] == 1 && (int) $USER['banaday'] <= TIMESTAMP)
    {
        PlayerUtil::liftBan((int) $USER['id']);
        $USER['bana'] = $USER['banaday'] = 0;
    }

    if ($USER['authlevel'] == AUTH_USR && ($ip_ban = IpBan::current()) !== null)
    {
        ShowErrorPage::printError($LNG['ipb_blocked'].($ip_ban['until'] > 0 ? '<br>'.sprintf($LNG['ipb_until'], _date($LNG['php_tdformat'], $ip_ban['until'], $USER['timezone'])) : ''), false);
    }

    if ($USER['bana'] == 1)
    {
        ShowErrorPage::printError("<font size=\"6px\">".$LNG['css_account_banned_message']."</font><br><br>".sprintf($LNG['css_account_banned_expire'], _date($LNG['php_tdformat'], $USER['banaday'], $USER['timezone']))."<br><br>".$LNG['css_goto_homeside'], false);
    }

    if (MODE === 'INGAME')
    {
        $universeAmount = count(Universe::getAvailableUniverses());
        if (UNIS_WILDCAST && Universe::current() != $USER['universe'] && $universeAmount > 1)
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

        $USER['rights'] = unserialize((string) $USER['rights'], ['allowed_classes' => false]) ?: [];
        $LNG->includeData(['ADMIN', 'CUSTOM']);
    }

}
elseif (MODE === 'CRON')
{
    // server cron with a key (see cronjob.php): game data without a player session
    $LNG = new Language(Config::get(ROOT_UNI)->lang ?: 'de');
    $LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);
    require 'includes/vars.php';
    require 'includes/classes/BuildFunctions.php';
    require 'includes/classes/PlanetRessUpdate.php';
    require 'includes/classes/Buildings.php';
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
