<?php

/**
 *  ultimateXnova
 *
 * Alliances that suit a player without one: open for applications, still played, first those that speak the player's language.
 *
 * @package ultimateXnova
 */

require_once 'includes/classes/AllianceEmblem.php';

class AllianceFinder
{
    /** Nobody of the alliance online for this long: not suggested */
    private const ASLEEP = 14 * 86400;

    /** All alliances of a universe with points, language and the last visit of a member */
    public static function all(int $universe): array
    {
        $db = Database::get();
        AllianceEmblem::ensureColumn();
        $rows = $db->select('SELECT a.id, a.ally_name, a.ally_tag, a.ally_members, a.ally_max_members, a.ally_request_notallow, a.ally_emblem,
            COALESCE(SUM(p.total_points), 0) AS points, COALESCE(AVG(p.total_points), 0) AS avg_points, COALESCE(MAX(u.onlinetime), 0) AS seen
            FROM %%ALLIANCE%% a
            LEFT JOIN %%USERS%% u ON u.ally_id = a.id
            LEFT JOIN %%USER_POINTS%% p ON p.id_owner = u.id
            WHERE a.ally_universe = :universe
            GROUP BY a.id;', [':universe' => $universe]);

        // the language most members use
        $members = [];
        foreach ($db->select('SELECT id, ally_id, lang FROM %%USERS%% WHERE universe = :universe AND ally_id > 0;', [':universe' => $universe]) as $u)
        {
            $members[(int) $u['id']] = [(int) $u['ally_id'], (string) $u['lang']];
        }
        $langs = [];
        foreach (Modules::filter('alliance.members', $members) as [$ally, $lang])
        {
            $langs[$ally][$lang] = ($langs[$ally][$lang] ?? 0) + 1;
        }
        foreach ($rows as &$row)
        {
            $count = $langs[(int) $row['id']] ?? [];
            arsort($count);
            $row['lang'] = (string) (array_key_first($count) ?? '');
        }
        unset($row);

        return $rows;
    }

    /** The open ones, best match first: same language, then members on the player's level */
    public static function suggest(array $rows, string $lang, float $points): array
    {
        $open = array_filter($rows, static fn (array $r): bool => empty($r['ally_request_notallow']) && (int) $r['ally_max_members'] > (int) $r['ally_members']);
        $awake = array_filter($open, static fn (array $r): bool => (int) $r['seen'] > TIMESTAMP - self::ASLEEP);
        $list = $awake ?: $open;
        usort($list, static fn (array $a, array $b): int => [$a['lang'] !== $lang, abs($a['avg_points'] - $points)] <=> [$b['lang'] !== $lang, abs($b['avg_points'] - $points)]);

        return $list;
    }

    /** One alliance for page.alliance.row.tpl */
    public static function view(array $r): array
    {
        static $names = null;
        $names ??= Language::getAllowedLangs(false);

        return [
            'id'      => (int) $r['id'],
            'name'    => $r['ally_name'],
            'tag'     => $r['ally_tag'],
            'members' => (int) $r['ally_members'],
            'points'  => pretty_number((float) $r['points']),
            'avg'     => pretty_number((float) $r['avg_points']),
            'open'    => empty($r['ally_request_notallow']),
            'emblem'  => AllianceEmblem::svg($r['ally_emblem'] ?? '', 30),
            'lang'    => $names[$r['lang']] ?? '',
        ];
    }
}
