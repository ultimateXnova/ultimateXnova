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

define('MODE', 'INGAME');
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH.'includes/libs/BBCodeParser2/'.':'.ROOT_PATH.':'.get_include_path());
require_once('includes/libs/BBCodeParser2/HTML/BBCodeParser2.php');

require 'includes/pages/game/AbstractGamePage.php';
require 'includes/pages/game/ShowErrorPage.php';
require 'includes/common.php';

$page = HTTP::_GP('page', 'overview');
$mode = HTTP::_GP('mode', 'show');
$page = str_replace(['_', '\\', '/', '.', "\0"], '', $page);
$page_class = 'Show'.ucwords($page).'Page';

// sending takes place on one page now: old bookmarks and pages still open lead there
if (in_array(strtolower($page), ['fleetdispatch', 'fleetstep1', 'fleetstep2', 'fleetstep3'], true))
{
    HTTP::redirectTo('game.php?page=fleetTable');
}

// a new player first picks universe, view and colour
if (!AJAX_REQUEST && $_SERVER['REQUEST_METHOD'] === 'GET' && Onboarding::state($USER) === Onboarding::CHOOSE
    && !in_array(strtolower($page), ['onboarding', 'logout'], true))
{
    HTTP::redirectTo('game.php?page=onboarding');
}

// a package may need an answer first (the choice of a people)
if (!AJAX_REQUEST && $_SERVER['REQUEST_METHOD'] === 'GET' && Onboarding::state($USER) !== Onboarding::CHOOSE
    && !in_array(strtolower($page), ['onboarding', 'logout', 'multiverse'], true))
{
    foreach (Modules::fire('game.gate', $USER, strtolower($page)) as $gate)
    {
        if (is_string($gate) && $gate !== '')
        {
            HTTP::redirectTo($gate);
        }
    }
}

$path = Modules::pagePath('game', $page_class) ?? 'includes/pages/game/'.$page_class.'.php';

if (!file_exists($path))
{
    ShowErrorPage::printError($LNG['page_doesnt_exist']);
}

// Added Autoload in feature Versions
require_once $path;

$page_obj = new $page_class();
// PHP 5.2 FIX
// can't use $pageObj::$require_module
$page_props = get_class_vars(get_class($page_obj));

if (isset($page_props['require_module'])
    && $page_props['require_module'] !== 0
    && !isModuleAvailable($page_props['require_module']))
{
    ShowErrorPage::printError($LNG['sys_module_inactive']);
}

if (!is_callable([$page_obj, $mode]))
{
    if (!isset($page_props['default_controller'])
        || !is_callable([$page_obj, $page_props['default_controller']]))
    {
        ShowErrorPage::printError($LNG['page_doesnt_exist']);
    }
    $mode = $page_props['default_controller'];
}

// Bots play on ordinary page views too (no cronjob needed); runs after the page is sent
register_shutdown_function(function () {
    if (!AJAX_REQUEST)
    {
        // player activity for the admin statistics (bots are left out)
        global $USER;
        if (!empty($USER['id']) && empty($USER['is_bot']))
        {
            require_once 'includes/classes/AnalyticsService.php';
            AnalyticsService::trackActive((int) $USER['id'], (int) $USER['universe']);
        }
        // scheduled database backup, if due (no cronjob needed)
        require_once 'includes/classes/BackupService.php';
        BackupService::maybeRun();
        // push notifications (attacks, messages, finished jobs), at most once a minute
        require_once 'includes/classes/PushService.php';
        PushService::maybeScan();
        // background work of premium packages (bots, newsletter, …)
        Modules::fire('tick');
    }
});

$page_obj->{$mode}();
