<?php

/**
 *  ultimateXnova
 *
 * Data for the home screen widgets of the apps (AppWidgets). The device shows its key in the header X-Widget-Key;
 * without a good one the answer is 401 and the widget asks the player to open the game. ?end=1: signing out.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

// game data without a player session, like the server cron with a key
define('MODE', 'CRON');
$_GET['key'] = '';
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/common.php';
require_once 'includes/classes/AppWidgets.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$key = (string) ($_SERVER['HTTP_X_WIDGET_KEY'] ?? '');
$user = AppWidgets::player($key);
if ($user === null)
{
    http_response_code(401);
    exit('{}');
}
if (HTTP::_GP('end', 0) === 1)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        AppWidgets::end($key);
    }
    exit('{}');
}

$LNG = new Language((string) $user['lang']);
$LNG->includeData(['L18N', 'INGAME', 'TECH', 'CUSTOM']);
echo json_encode(AppWidgets::data($user), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
