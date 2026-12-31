<?php

/**
 *  ultimateXnova
 *
 * Starts the installed copy like the cron job of the server does and runs one file of tests/cases/. Called by one.php
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

if (PHP_SAPI !== 'cli' || !str_contains(getcwd(), 'uxn_test_'))
{
    exit(1);
}

define('MODE', 'CRON');
define('ROOT_PATH', str_replace('\\', '/', getcwd()).'/');
set_include_path(ROOT_PATH);
$_GET['key'] = '';
$_SERVER = ['HTTP_HOST' => 'localhost', 'SCRIPT_NAME' => '/cronjob.php', 'SCRIPT_FILENAME' => ROOT_PATH.'cronjob.php', 'PHP_SELF' => '/cronjob.php', 'REQUEST_URI' => '/cronjob.php', 'REQUEST_METHOD' => 'GET', 'REMOTE_ADDR' => '127.0.0.1'] + $_SERVER;

$case = basename($argv[1]);
// a redirect at the start would end everything without a word
$started = false;
register_shutdown_function(static function () use (&$started): void {
    echo $started ? '' : "The game did not start.\n".mb_substr((string) @file_get_contents('includes/error.log'), 0, 1500)."\n";
});
ob_start();
require 'includes/common.php';
ob_end_clean();
$started = true;
ini_set('display_errors', 'stderr');
set_exception_handler(static function (Throwable $e): void {
    echo get_class($e), ': ', $e->getMessage(), "\n", $e->getFile(), ':', $e->getLine(), "\n", $e->getTraceAsString(), "\n";
    exit(1);
});

require __DIR__.'/Check.php';
require __DIR__.'/World.php';
require dirname(__DIR__).'/cases/'.$case.'.php';

// what the game only wrote to its log is a mistake too
$log = (string) @file_get_contents('includes/error.log');
Check::same('nothing in the error log', '', mb_substr(trim($log), 0, 1500));
Check::finish();
