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

define('MODE', 'LOGIN');
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/pages/login/AbstractLoginPage.php';
require 'includes/pages/login/ShowErrorPage.php';
require 'includes/common.php';
require_once 'includes/classes/LoginService.php';
/** @var Language $LNG */

$page = HTTP::_GP('page', '') ?: 'index';
$mode = HTTP::_GP('mode', 'show');
$page = str_replace(['_', '\\', '/', '.', "\0"], '', $page);
$page_class = 'Show'.ucfirst($page).'Page';

$path = 'includes/pages/login/'.$page_class.'.php';

$path = Modules::pagePath('login', $page_class) ?? $path;
if (!file_exists($path))
{
    ShowErrorPage::printError($LNG['page_doesnt_exist']);
}

// Added Autoload in feature Versions
require_once $path;

Route::moveOn($page);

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

// anonymous visitor count of the public pages (no cookies, no IP stored)
if ($mode === 'show' && in_array($page, ['index', 'register', 'news', 'wiki', 'rules', 'battleHall', 'disclaimer', 'privacy'], true))
{
    require_once 'includes/classes/AnalyticsService.php';
    AnalyticsService::trackVisit($page);
}

$page_obj->{$mode}();
