<?php

/**
 *  ultimateXnova
 *
 * One test: makes the copy of the game and its database, installs the game there, runs the file and cleans up. Called by run.php
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

if (PHP_SAPI !== 'cli' || !preg_match('/^[a-z]{2,20}$/', $argv[1] ?? '') || !is_dir($argv[2] ?? ''))
{
    exit(1);
}

$name = 'uxn_test_'.$argv[1].'_'.bin2hex(random_bytes(4));
$copy = str_replace('\\', '/', realpath(sys_get_temp_dir())).'/'.$name;
$db = [
    'host' => getenv('TEST_DB_HOST') ?: 'db',
    'port' => (int) (getenv('TEST_DB_PORT') ?: 3306),
    'user' => getenv('TEST_DB_USER') ?: 'root',
    'userpw' => getenv('TEST_DB_PASSWORD') !== false ? getenv('TEST_DB_PASSWORD') : 'uxn_root_password',
];

require __DIR__.'/files.php';

$pdo = new PDO('mysql:host='.$db['host'].';port='.$db['port'], $db['user'], $db['userpw'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE `'.$name.'` CHARACTER SET utf8mb4;');
register_shutdown_function(static function () use ($pdo, $name, $copy): void {
    $pdo->exec('DROP DATABASE IF EXISTS `'.$name.'`;');
    is_dir($copy) && removeFolder($copy);
});

copyFolder($argv[2], $copy, static fn (): bool => true);
@mkdir($copy.'/includes/cache/sessions', 0777, true);

$run = static function (string $file, string ...$values) use ($copy): int {
    $process = proc_open([PHP_BINARY, '-d', 'memory_limit=512M', $file, ...$values], [STDIN, STDOUT, STDERR], $pipes, $copy);

    return proc_close($process);
};
$error = $run(__DIR__.'/install.php', json_encode($db + ['databasename' => $name, 'tableprefix' => 'uxn_']));
exit($error !== 0 ? $error : $run(__DIR__.'/play.php', $argv[1]));
