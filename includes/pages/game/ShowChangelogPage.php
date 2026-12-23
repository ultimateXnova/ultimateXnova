<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowChangelogPage extends AbstractGamePage
{
    public static int $require_module = MODULE_CHANGELOG;

    public function __construct()
    {
        parent::__construct();
    }

    /** Section title => icon; unknown titles get a generic one */
    private const ICONS = [
        'oberfläche' => 'bi-display', 'interface' => 'bi-display',
        'planet' => 'bi-building', 'gebäude' => 'bi-building', 'buildings' => 'bi-building',
        'imperium' => 'bi-collection', 'empire' => 'bi-collection',
        'galaxie' => 'bi-grid-3x3-gap', 'galaxy' => 'bi-grid-3x3-gap',
        'kommunikation' => 'bi-chat-dots', 'communication' => 'bi-chat-dots',
        'konten' => 'bi-shield-lock', 'accounts' => 'bi-shield-lock', 'sicherheit' => 'bi-shield-lock',
        'administration' => 'bi-gear-wide-connected',
        'immersive' => 'bi-badge-3d', '3d-' => 'bi-box', 'anmeldung' => 'bi-person-check', 'freunde' => 'bi-person-plus',
        'sprachen' => 'bi-translate', 'kampf' => 'bi-crosshair', 'flotten' => 'bi-rocket-takeoff', 'allianz' => 'bi-people',
        'chat' => 'bi-chat-dots', 'installation' => 'bi-hdd-stack', 'behoben' => 'bi-bug', 'fixed' => 'bi-bug',
    ];

    public function show(): void
    {
        require_once ROOT_PATH.'includes/libs/Parsedown/Parsedown.php';

        $str = is_file(ROOT_PATH.'CHANGES.md') ? (string) file_get_contents(ROOT_PATH.'CHANGES.md') : '';
        $parse_down = new Parsedown();
        $parse_down->setMarkupEscaped(true);

        // "## version – name (status)" > "### section" > "- item"
        $versions = [];
        $v = $sec = null;
        foreach (preg_split('/\R/', $str) as $line)
        {
            $line = trim($line);
            if (preg_match('/^##\s+(.+)$/u', $line, $m) && !str_starts_with($line, '###'))
            {
                $title = $m[1];
                $status = '';
                if (preg_match('/\(([^)]+)\)\s*$/u', $title, $sm))
                {
                    $status = $sm[1];
                    $title = trim(substr($title, 0, -strlen($sm[0])));
                }
                $parts = preg_split('/\s+[–-]\s+/u', $title, 2);
                $versions[] = ['version' => $parts[0], 'name' => $parts[1] ?? '', 'status' => $status, 'sections' => [], 'count' => 0];
                $v = count($versions) - 1;
                $sec = null;
            }
            elseif ($v !== null && preg_match('/^###\s+(.+)$/u', $line, $m))
            {
                $icon = 'bi-stars';
                foreach (self::ICONS as $key => $ico)
                {
                    if (mb_stripos($m[1], $key) !== false) { $icon = $ico; break; }
                }
                $versions[$v]['sections'][] = ['title' => $m[1], 'icon' => $icon, 'fix' => $icon === 'bi-bug', 'items' => []];
                $sec = count($versions[$v]['sections']) - 1;
            }
            elseif ($v !== null && $sec !== null && preg_match('/^[-*]\s+(.+)$/u', $line, $m))
            {
                $versions[$v]['sections'][$sec]['items'][] = $parse_down->line($m[1]);
                $versions[$v]['count']++;
            }
        }

        $this->assign([
            'changelog_versions' => $versions,
        ]);

        $this->display('page.changelog.default.tpl');
    }
}
