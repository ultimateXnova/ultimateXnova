<?php

/**
 *  ultimateXnova
 *
 * /.well-known/apple-app-site-association (see .htaccess): tells iPhones which app belongs to this game, so links to the
 * game open in the app and saved passwords are offered there. Entered in the admin centre: Server > iPhone app.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

define('MODE', 'BANNER');
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)).'/');
set_include_path(ROOT_PATH);

require 'includes/common.php';
require_once 'includes/classes/ServerStore.php';

$app = ServerStore::get('ios.team').'.'.ServerStore::get('ios.bundle');
$links = strlen($app) > 12 && $app[0] !== '.' ? [
    'applinks'       => ['details' => [['appIDs' => [$app], 'components' => [
        ['/' => '/admin.php*', 'exclude' => true], ['/' => '/'], ['/' => '/game*'], ['/' => '/index.php*'], ['/' => '/register*'],
    ]]]],
    'webcredentials' => ['apps' => [$app]],
] : (object) [];

header('Content-Type: application/json');
header('Cache-Control: public, max-age=300');
echo json_encode($links, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
