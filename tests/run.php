<?php

/**
 *  ultimateXnova
 *
 * Tests of the game. Every file in tests/cases/ gets its own copy of the game and its own new database,
 * so nothing here can touch a real game. The database user needs the right to create databases.
 *
 * All tests:   php tests/run.php
 * Some tests:  php tests/run.php battle fleets
 * With docker: docker compose exec web php tests/run.php
 *
 * The database is the one of docker-compose.yml; TEST_DB_HOST, TEST_DB_PORT, TEST_DB_USER and TEST_DB_PASSWORD change it.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

if (PHP_SAPI !== 'cli')
{
    exit(1);
}

const TOGETHER = 4; // so many tests run at the same time
const LIMIT = 300; // seconds for one test

$all = array_map(static fn (string $file): string => basename($file, '.php'), glob(__DIR__.'/cases/*.php'));
$wanted = array_slice($argv, 1);
if (($unknown = array_diff($wanted, $all)) !== [])
{
    fwrite(STDERR, 'No such test: '.implode(', ', $unknown).'. There are: '.implode(', ', $all)."\n");
    exit(1);
}

// one copy of the files for all, every test then makes its own from it
require __DIR__.'/lib/files.php';
$start = microtime(true);
$files = str_replace('\\', '/', realpath(sys_get_temp_dir())).'/uxn_test_files_'.bin2hex(random_bytes(4));
register_shutdown_function(static function () use ($files): void {
    is_dir($files) && removeFolder($files);
});
copyGame(str_replace('\\', '/', dirname(__DIR__)), $files);

$waiting = $wanted ?: $all;
$running = [];
$failed = [];
$checks = 0;
while ($waiting !== [] || $running !== [])
{
    while ($waiting !== [] && count($running) < TOGETHER)
    {
        $case = array_shift($waiting);
        $out = tmpfile();
        $running[$case] = [proc_open([PHP_BINARY, '-d', 'memory_limit=512M', __DIR__.'/lib/one.php', $case, $files], [['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'r'], $out, $out], $pipes), $out, microtime(true)];
    }
    usleep(50000);
    foreach ($running as $case => [$process, $out, $since])
    {
        $status = proc_get_status($process);
        $late = $status['running'] && microtime(true) - $since > LIMIT;
        if ($status['running'] && !$late)
        {
            continue;
        }
        if ($late)
        {
            proc_terminate($process);
        }
        rewind($out);
        $text = trim((string) stream_get_contents($out));
        // a test that breaks off half way has not passed, so only the last line counts
        $good = !$late && $status['exitcode'] === 0 && preg_match('/^(\d+) checks$/m', $text, $m) === 1;
        $checks += $good ? (int) $m[1] : 0;
        if ($good)
        {
            printf("ok      %-12s %4d checks  %5.1f s\n", $case, $m[1], microtime(true) - $since);
        }
        else
        {
            $failed[] = $case;
            printf("FAILED  %s%s\n        %s\n", $case, $late ? ' (took too long)' : '', str_replace("\n", "\n        ", $text));
        }
        unset($running[$case]);
    }
}

printf("\n%s, %d checks in %.0f s\n", $failed === [] ? 'All tests passed' : 'Failed: '.implode(', ', $failed), $checks, microtime(true) - $start);
exit($failed === [] ? 0 : 1);
