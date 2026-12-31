<?php

/**
 *  ultimateXnova
 *
 * Installs the game in the current folder with the code of the real setup page. Called by one.php
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

if (PHP_SAPI !== 'cli' || !str_contains(getcwd(), 'uxn_test_'))
{
    exit(1);
}

define('MODE', 'INSTALL');
define('ROOT_PATH', str_replace('\\', '/', getcwd()).'/');
set_include_path(ROOT_PATH);
$_SERVER += ['HTTP_HOST' => 'localhost', 'SCRIPT_NAME' => '/install/index.php', 'REQUEST_URI' => '/install/index.php', 'REQUEST_METHOD' => 'GET', 'REMOTE_ADDR' => '127.0.0.1'];

ob_start();
require 'includes/common.php';
restore_exception_handler();
require 'includes/pages/install/AbstractInstallPage.php';
require 'includes/pages/install/ShowInstallPage.php';
$LNG = new Language('en');
$LNG->includeData(['L18N', 'INGAME', 'INSTALL', 'CUSTOM']);

$d = json_decode($argv[1], true);
$page = new ShowInstallPage();
$error = (new ReflectionMethod($page, 'install'))->invoke($page, ['host' => $d['host'], 'port' => $d['port'], 'user' => $d['user'], 'userpw' => $d['userpw'], 'databasename' => $d['databasename'], 'tableprefix' => $d['tableprefix']]);
if ($error === '')
{
    (new ReflectionMethod($page, 'createAdmin'))->invoke($page, 'Admin', 'Tests-Only-'.bin2hex(random_bytes(6)), 'admin@example.com');
}
ob_end_clean();
if ($error !== '')
{
    echo 'The setup did not work: ', implode(' ', (array) $error), "\n";
    exit(1);
}
