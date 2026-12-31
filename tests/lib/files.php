<?php

/**
 *  ultimateXnova
 *
 * Copies and removes the folders the tests work in
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

function copyFolder(string $from, string $to, callable $keep): void
{
    @mkdir($to, 0777, true);
    foreach (scandir($from) as $file)
    {
        if ($file === '.' || $file === '..' || !$keep($from.'/'.$file))
        {
            continue;
        }
        is_dir($from.'/'.$file) ? copyFolder($from.'/'.$file, $to.'/'.$file, $keep) : copy($from.'/'.$file, $to.'/'.$file);
    }
}

function removeFolder(string $folder): void
{
    foreach (array_diff(scandir($folder), ['.', '..']) as $file)
    {
        is_dir($folder.'/'.$file) && !is_link($folder.'/'.$file) ? removeFolder($folder.'/'.$file) : unlink($folder.'/'.$file);
    }
    rmdir($folder);
}

/** The files of the game without pictures (except those of the elements) and without what belongs to this installation: access data, log, cache, backups, bought packages */
function copyGame(string $root, string $to): void
{
    $own = array_map(static fn (string $path): string => $root.'/'.$path, ['includes/config.php', 'includes/error.log', 'includes/cache', 'includes/backups', 'includes/FIRST_INSTALL', 'premium', 'tests', 'screenshots']);
    copyFolder($root, $to, static fn (string $path): bool => !in_array($path, $own, true) && basename($path)[0] !== '.'
        && (is_dir($path) || preg_match('/\.(php|tpl|sql|xml|js|css|json|ini|cfg|conf|txt|html|ttf|md)$|\/VERSION$|\/gebaeude3d\/\d+\.webp$/', $path)));
}
