<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

define('MODE', 'ADMIN');

define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH.'includes/libs/BBCodeParser2/'.':'.ROOT_PATH.':'.get_include_path());
require_once('includes/libs/BBCodeParser2/HTML/BBCodeParser2.php');

require 'includes/pages/adm/AbstractAdminPage.php';
require 'includes/pages/adm/ShowErrorPage.php';
require 'includes/common.php';
require 'includes/classes/Log.php';
require 'includes/classes/AdminWiki.php';

if ($USER['authlevel'] == AUTH_USR)
{
    HTTP::redirectTo('game.php');
}

// actions start from the admin centre itself, never from another website
$from = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$foreign = $from !== '' ? !in_array($from, ['same-origin', 'none'], true)
    : ($origin !== '' && strcasecmp((string) preg_replace('#^https?://#i', '', $origin), $_SERVER['HTTP_HOST'] ?? '') !== 0);
if ($foreign && ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['mode'])))
{
    HTTP::redirectTo('admin.php');
}

// Choice of the universe. Only from the address: in $_REQUEST the "uni" cookie of the start page would win, and forms
// have fields with that name. The address is cleaned right away, so that going back or reloading never switches again.
if (isset($_GET['uni']) && $_SERVER['REQUEST_METHOD'] === 'GET')
{
    if ($USER['authlevel'] == AUTH_ADM && Universe::exists((int) $_GET['uni']))
    {
        Universe::setEmulated((int) $_GET['uni']);
    }
    HTTP::redirectTo('admin.php?'.http_build_query(array_diff_key($_GET, ['uni' => 1])));
}

$page = HTTP::_GP('page', 'overview');
$mode = HTTP::_GP('mode', 'show');

$page = str_replace(['_', '\\', '/', '.', "\0"], '', $page);

// addresses of the pages that were merged into the player, planet and alliance management
$moved = static function (string $page): string {
    $id = max(HTTP::_GP('id_u', 0), HTTP::_GP('id', 0));
    $list = ['online' => 'players&f=online', 'banned' => 'players&f=banned', 'vacation' => 'players&f=vacation', 'inactives' => 'players&f=inactive',
        'admin' => 'players&f=staff', 'planet' => 'planets', 'p_connect' => 'planets', 'moon' => 'planets&t=moon', 'alliance' => 'alliances'];

    return match (strtolower($page)) {
        'search'                  => $list[HTTP::_GP('search', '')] ?? 'players',
        'accountdata', 'accounts' => $id > 0 ? 'players&mode=view&id='.$id : 'players',
        'quickeditor'             => HTTP::_GP('mode', '') === 'planet' ? 'planets&mode=edit&id='.$id : 'players&mode=view&id='.$id,
        'banned'                  => 'players&f=banned',
        'active'                  => 'players&mode=pending',
        'multi'                   => 'players&mode=multi',
        'rights'                  => 'staff',
        'relocate', 'planetfields' => 'universe&t=planets',
        'collectmines'            => 'universe&t=economy',
        'colonysettings'          => 'universe&t=start',
        'expedition'              => 'universe&t=expedition',
        'stats'                   => 'server&t=general',
        'disclaimer'              => 'server&t=imprint',
        'dump'                    => 'backup',
        'index'                   => 'overview',
        'clearcache', 'statsupdate', 'verify' => 'infos',
        'passencripter'           => 'players',
        'sendmessages'            => 'news',
        'googleauth', 'discordauth' => 'oauth',
        'create'                  => 'players&mode=create',
        default                   => '',
    };
};
if ($moved($page) !== '')
{
    HTTP::redirectTo('admin.php?page='.$moved($page));
}
$pageClass = 'Show'.ucwords($page).'Page';

$path = 'includes/pages/adm/'.$pageClass.'.php';

$session = Session::create();

// No second password: a logged-in game user with a staff rank (non-players
// were already sent back to game.php above) gets admin access directly.
if ($session->adminAccess != 1)
{
    $session->adminAccess = 1;
}

if ($pageClass === 'ShowLoginPage' || $pageClass === 'ShowLogoutPage')
{
    HTTP::redirectTo($pageClass === 'ShowLoginPage' ? 'admin.php?page=overview' : 'game.php?page=overview');
}

$path = Modules::pagePath('adm', $pageClass) ?? $path;
if (!file_exists($path))
{
    ShowErrorPage::printError($LNG['page_doesnt_exist']);
}

// Added Autoload in feature Versions
require_once $path;

$pageObj = new $pageClass();
$pageProps = get_class_vars(get_class($pageObj));

if (!is_callable([$pageObj, $mode]))
{
    if (!isset($pageProps['default_controller'])
        || !is_callable([$pageObj, $pageProps['default_controller']]))
    {
        ShowErrorPage::printError($LNG['page_doesnt_exist']);
    }
    $mode = $pageProps['default_controller'];
}

$pageObj->{$mode}();
