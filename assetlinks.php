<?php

/**
 *  ultimateXnova
 *
 * /.well-known/assetlinks.json (see .htaccess): tells Android which app belongs to this game, so the app opens
 * without an address bar and shows the push messages. Entered in the admin centre: Server > Android app.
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

$prints = preg_split('/\s+/', ServerStore::get('android.prints'), -1, PREG_SPLIT_NO_EMPTY);
$links = $prints ? [[
    'relation' => ['delegate_permission/common.handle_all_urls'],
    'target'   => ['namespace' => 'android_app', 'package_name' => ServerStore::get('android.package'), 'sha256_cert_fingerprints' => $prints],
]] : [];

header('Content-Type: application/json');
header('Cache-Control: public, max-age=300');
echo json_encode($links, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
