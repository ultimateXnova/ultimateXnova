<?php

// Every language has the same texts as English, and none of them can stop a page

$read = static function (string $file): array {
    $LNG = [];
    require $file;

    return $LNG;
};
$flat = static function (array $texts, string $before = '') use (&$flat): array {
    $all = [];
    foreach ($texts as $key => $text)
    {
        $all += is_array($text) ? $flat($text, $before.$key.' > ') : [$before.$key => (string) $text];
    }

    return $all;
};
// how many values a text needs: sprintf() stops the page when a translation wants more than English does
$needs = static function (string $text): int {
    preg_match_all('/%(?:(\d+)\$)?[+0-9.\'-]*[sdfu](?![a-z])/', str_replace('%%', '', $text), $m);
    $numbers = array_filter($m[1], static fn (string $n): bool => $n !== '');

    return max([0, count($m[0]) - count($numbers), ...array_map('intval', $numbers)]);
};
$code = '';
foreach (['includes', 'styles/templates', 'scripts'] as $folder)
{
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS)) as $path)
    {
        in_array($path->getExtension(), ['php', 'tpl', 'js'], true) && !str_contains(strtr($path->getPathname(), '\\', '/'), '/libs/') && $code .= file_get_contents($path->getPathname());
    }
}
// texts the game asks for; the legal texts exist in English and German only
$used = static fn (string $key): bool => !str_starts_with($key, 'privacy_sections') && preg_match('/\b'.preg_quote(explode(' > ', $key)[0], '/').'\b/', $code) === 1;

$languages = array_map('basename', glob('language/*', GLOB_ONLYDIR));
Check::yes('there are languages', count($languages) >= 2 && in_array('en', $languages, true));
foreach (glob('language/en/*.php') as $path)
{
    $file = basename($path);
    if ($file === 'CUSTOM.php')
    {
        continue;
    }
    $english = $flat($read($path));
    foreach (array_diff($languages, ['en']) as $language)
    {
        $there = is_file('language/'.$language.'/'.$file);
        Check::yes($language.' has the file '.$file, $there);
        if (!$there)
        {
            continue;
        }
        $texts = $flat($read('language/'.$language.'/'.$file));
        Check::same($language.'/'.$file.': no text is missing', [], array_slice(array_values(array_filter(array_keys(array_diff_key($english, $texts)), $used)), 0, 10));
        $wrong = array_filter(array_keys(array_intersect_key($english, $texts)), static fn (string $key): bool => $needs($texts[$key]) > $needs($english[$key]));
        Check::same($language.'/'.$file.': no text wants more values than there are', [], array_slice(array_values($wrong), 0, 10));
    }
}
