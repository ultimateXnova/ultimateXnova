<?php

// The wiki of the admin centre: every field of every page has an entry, and every entry a text in every language

require_once 'includes/classes/AdminWiki.php';
require_once 'includes/pages/adm/AbstractAdminPage.php';
global $USER, $LNG;
$USER = Database::get()->selectSingle('SELECT * FROM %%USERS%% WHERE authlevel = '.AUTH_ADM.';');
$USER['rights'] = [];
$languages = array_map('basename', glob('language/*', GLOB_ONLYDIR));
foreach ($languages as $language)
{
    $LNG = new Language($language);
    $LNG->includeData(['L18N', 'INGAME', 'TECH', 'PUBLIC', 'ADMIN', 'CUSTOM']);
    $GLOBALS['LNG'] = $LNG;
    $pages = AdminWiki::pages();
    $empty = $ids = $keys = [];
    foreach ($pages as $name => $page)
    {
        $page['text'] === '' && $empty[] = $name;
        str_contains($page['title'], '_') && $keys[] = $page['title'];
        foreach ($page['sections'] as $section)
        {
            preg_match('/^[a-z]+_[a-z_]+$/', $section['title']) && $keys[] = $section['title'];
            foreach ($section['entries'] as $entry)
            {
                $entry['text'] === '' && $empty[] = $entry['id'];
                ($entry['label'] === '' || preg_match('/^[a-z]+_[a-z_]+$/', $entry['label'])) && $keys[] = $entry['id'].': '.$entry['label'];
                $ids[] = $entry['id'];
            }
        }
    }
    Check::yes($language.': the wiki has its pages', count($pages) >= 20);
    Check::same($language.': no entry without a text', [], $empty);
    Check::same($language.': every entry has a name', [], $keys);
    Check::same($language.': no two entries with the same address', [], array_keys(array_filter(array_count_values($ids), static fn (int $n): bool => $n > 1)));
}

// the texts themselves: the same keys everywhere, and none that belongs to nothing
$read = static function (string $file): array {
    $LNG = [];
    $more = require $file;

    return is_array($more) ? $more : array_filter($LNG, is_array(...));
};
$english = $read('language/en/ADMINWIKI.php');
$known = [];
foreach ($pages as $name => $page)
{
    $known[$name] = array_merge(...array_map(static fn (array $s): array => array_column($s['entries'], 'id'), $page['sections']) ?: [[]]);
}
foreach ($english as $list => $texts)
{
    $page = substr($list, 3);
    $spare = array_filter(array_keys($texts), static fn (int|string $key): bool => $key !== '' && !in_array(AdminWiki::anchor($page, (string) $key), $known[$page] ?? [], true));
    Check::same('texts of '.$page.' that no field asks for', [], array_values($spare));
}
foreach (glob('premium/*/lang/wiki/en.php') as $file)
{
    foreach ($languages as $language)
    {
        $there = is_file(dirname($file).'/'.$language.'.php') ? $read(dirname($file).'/'.$language.'.php') : [];
        foreach ($read($file) as $page => $texts)
        {
            Check::same($language.': '.$file.' '.$page, [], array_keys(array_diff_key($texts, $there[$page] ?? [])));
        }
    }
}

// everything that can be built has a picture
$bare = [];
foreach (Database::get()->select('SELECT element_id FROM %%VARS%% WHERE element_id NOT IN (0, 40, 100, 200, 400, 500, 600, 700, 900);') as $row)
{
    if (!is_file('styles/theme/nextgen/'.strtok(template::elementImage((int) $row['element_id']), '?')))
    {
        $bare[] = (int) $row['element_id'];
    }
}
Check::same('elements without a picture', [], $bare);
