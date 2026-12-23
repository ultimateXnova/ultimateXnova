<?php

/**
 *  ultimateXnova: alliance emblems. A hexagon badge with a space motif in one of a few colours,
 *  drawn as inline SVG (no image files). Stored on the alliance as "motif:colour", e.g. "comet:cyan".
 */
class AllianceEmblem
{
    /** the motifs: SVG drawn with lines (stroke) in a 64 x 64 box, inside the hexagon */
    public const MOTIFS = [
        'planet'   => '<circle cx="32" cy="32" r="9"/><ellipse cx="32" cy="32" rx="19" ry="6" transform="rotate(-22 32 32)"/>',
        'rocket'   => '<path d="M32 14c6 5 8 12 8 20l-3 7h-10l-3-7c0-8 2-15 8-20z"/><circle cx="32" cy="27" r="3"/><path d="M24 35l-5 7 6-1M40 35l5 7-6-1M29 44l3 6 3-6"/>',
        'star'     => '<path d="M32 15l5 11 12 1.5-9 8 2.5 12L32 41.5 21.5 47.5 24 35.5l-9-8 12-1.5z"/>',
        'comet'    => '<circle cx="39" cy="25" r="6"/><path d="M34.5 29.5L18 46M37 31l-12 14M33 27l-14 9"/>',
        'moon'     => '<path d="M38 16a16 16 0 1 0 8 26 13 13 0 1 1-8-26z"/><circle cx="28" cy="38" r="2"/><circle cx="25" cy="29" r="1.5"/>',
        'galaxy'   => '<path d="M32 32c2-2 5 0 4 3-1 4-7 5-10 2-4-4-2-11 4-13 8-3 15 3 15 11 0 9-9 15-18 13"/><path d="M32 32c-2 2-5 0-4-3 1-4 7-5 10-2"/>',
        'sun'      => '<circle cx="32" cy="32" r="7"/><path d="M32 16v5M32 43v5M16 32h5M43 32h5M20.7 20.7l3.5 3.5M39.8 39.8l3.5 3.5M20.7 43.3l3.5-3.5M39.8 24.2l3.5-3.5"/>',
        'satellite'=> '<rect x="28" y="28" width="8" height="8" transform="rotate(45 32 32)"/><path d="M26 26l-8-8 -3 3 8 8zM38 38l8 8 3-3-8-8zM36 28l4-4M40 20a6 6 0 0 1 4 4M40 15a11 11 0 0 1 9 9"/>',
        'ufo'      => '<ellipse cx="32" cy="35" rx="17" ry="5.5"/><path d="M24 33a8 8 0 0 1 16 0"/><path d="M24 44l-3 5M32 41v8M40 44l3 5"/>',
        'alien'    => '<path d="M32 15c9 0 14 6 14 13 0 9-8 19-14 19s-14-10-14-19c0-7 5-13 14-13z"/><path d="M23 29l7 3-1 3-5-2zM41 29l-7 3 1 3 5-2z"/><path d="M29 41h6"/>',
        'blackhole'=> '<ellipse cx="32" cy="32" rx="18" ry="6"/><ellipse cx="32" cy="32" rx="11" ry="3.5"/><circle cx="32" cy="32" r="4.5" fill="currentColor"/>',
        'atom'     => '<ellipse cx="32" cy="32" rx="16" ry="6"/><ellipse cx="32" cy="32" rx="16" ry="6" transform="rotate(60 32 32)"/><ellipse cx="32" cy="32" rx="16" ry="6" transform="rotate(-60 32 32)"/><circle cx="32" cy="32" r="2.5" fill="currentColor"/>',
        'stars'    => '<path d="M20 22l9 6 8-8 7 13-11 6-9 10"/><circle cx="20" cy="22" r="2" fill="currentColor"/><circle cx="29" cy="28" r="2" fill="currentColor"/><circle cx="37" cy="20" r="2.5" fill="currentColor"/><circle cx="44" cy="33" r="2" fill="currentColor"/><circle cx="33" cy="39" r="2" fill="currentColor"/><circle cx="24" cy="49" r="2" fill="currentColor"/>',
        'orbit'    => '<circle cx="32" cy="32" r="5"/><circle cx="32" cy="32" r="15" stroke-dasharray="4 4"/><circle cx="43" cy="21.5" r="3" fill="currentColor"/><circle cx="19" cy="40" r="2" fill="currentColor"/>',
        'helmet'   => '<path d="M18 40c0-10 6-22 14-22s14 12 14 22v4H18z"/><path d="M23 36c0-6 4-11 9-11s9 5 9 11z"/><path d="M22 48h20"/>',
        'station'  => '<circle cx="32" cy="32" r="15"/><circle cx="32" cy="32" r="4"/><path d="M32 17v11M32 36v11M17 32h11M36 32h11"/>',
        'starship' => '<path d="M32 13l12 30-12-6-12 6z"/><path d="M32 37v12M26 45l-4 5M38 45l4 5"/>',
        'lasers'   => '<path d="M23 41L45 19M41 41L19 19" stroke-width="3.4"/><path d="M19 37l8 8M37 45l8-8M23 41l-5 5M41 41l5 5"/>',
        'asteroid' => '<path d="M22 22l9-5 11 3 5 10-2 11-9 6-11-1-6-9 1-9z"/><circle cx="29" cy="28" r="3"/><circle cx="38" cy="37" r="4"/><circle cx="27" cy="40" r="1.5"/>',
        'nebula'   => '<path d="M15 32c5-8 11-12 17-12s12 4 17 12c-5 8-11 12-17 12s-12-4-17-12z"/><circle cx="32" cy="32" r="6"/><circle cx="32" cy="32" r="2" fill="currentColor"/>',
        'crown'    => '<path d="M17 42l-2-17 9 8 8-13 8 13 9-8-2 17z"/><path d="M18 48h28"/><circle cx="32" cy="34" r="2.5" fill="currentColor"/>',
        'wings'    => '<path d="M32 21l5 9-5 16-5-16z"/><path d="M27 29c-6-3-11-2-15 1 4 1 7 2 9 4-3 0-6 1-8 3 4 2 9 1 14-2M37 29c6-3 11-2 15 1-4 1-7 2-9 4 3 0 6 1 8 3-4 2-9 1-14-2"/>',
        'nova'     => '<path d="M32 13l3.5 12.5L48 22l-9 9.5L51 37l-12.5 1L41 51l-9-8-9 8 2.5-13L13 37l12-5.5L16 22l12.5 3.5z"/><circle cx="32" cy="33" r="4"/>',
        'shield'   => '<path d="M32 15l14 5v10c0 9-6 15-14 19-8-4-14-10-14-19V20z"/><path d="M32 23l2.5 5.5 6 .5-4.5 4 1.5 6-5.5-3.2-5.5 3.2 1.5-6-4.5-4 6-.5z"/>',
    ];

    public const COLORS = [
        'violet' => '#a35cff', 'blue' => '#3fa9ff', 'cyan' => '#29e0d0', 'green' => '#46d36b', 'gold' => '#f2b632',
        'orange' => '#ff7a2f', 'red' => '#ff3d4f', 'pink' => '#ff4fb3', 'silver' => '#c3cbe0',
    ];

    /** adds the column to older installations */
    public static function ensureColumn(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $db = Database::get();
        if ((int) $db->selectSingle("SELECT COUNT(*) AS c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = 'ally_emblem';", [':t' => DB_PREFIX.'alliance'], 'c') === 0) {
            $db->nativeQuery('ALTER TABLE '.DB_PREFIX."alliance ADD `ally_emblem` VARCHAR(32) NOT NULL DEFAULT '' AFTER `ally_image`;");
        }
    }

    /** the stored code checked: [motif, colour], or null for no emblem */
    public static function parse(?string $code): ?array
    {
        [$motif, $color] = array_pad(explode(':', (string) $code, 2), 2, '');
        if (!isset(self::MOTIFS[$motif])) {
            return null;
        }

        return [$motif, isset(self::COLORS[$color]) ? $color : 'violet'];
    }

    /** a code from the form, or '' for no emblem */
    public static function clean(string $motif, string $color): string
    {
        return isset(self::MOTIFS[$motif]) ? $motif.':'.(isset(self::COLORS[$color]) ? $color : 'violet') : '';
    }

    /** the badge as inline SVG; '' when the alliance has none */
    public static function svg(?string $code, int $size = 48, string $title = ''): string
    {
        $e = self::parse($code);
        if ($e === null) {
            return '';
        }

        return self::draw($e[0], $e[1], $size, $title);
    }

    public static function draw(string $motif, string $color, int $size = 48, string $title = ''): string
    {
        $hex = '32,3 57,17.5 57,46.5 32,61 7,46.5 7,17.5';
        $label = $title !== '' ? ' role="img" aria-label="'.htmlspecialchars($title, ENT_QUOTES).'"' : ' aria-hidden="true"';

        return '<svg class="ng-emblem" viewBox="0 0 64 64" width="'.$size.'" height="'.$size.'" style="color:'.self::COLORS[$color].'"'.$label.'>'
            .'<polygon points="'.$hex.'" fill="#0a0c14"/>'
            .'<polygon points="'.$hex.'" fill="currentColor" fill-opacity=".16" stroke="currentColor" stroke-width="2"/>'
            .'<polygon points="32,8 52.5,20 52.5,44 32,56 11.5,44 11.5,20" fill="none" stroke="currentColor" stroke-opacity=".35" stroke-width="1"/>'
            .'<g fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">'.self::MOTIFS[$motif].'</g></svg>';
    }

    /** the emblems of several alliances at once: [id => code] */
    public static function codes(array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (empty($ids)) {
            return [];
        }
        self::ensureColumn();
        $out = [];
        foreach (Database::get()->select('SELECT id, ally_emblem FROM %%ALLIANCE%% WHERE id IN ('.implode(',', $ids).');') as $row) {
            $out[(int) $row['id']] = (string) $row['ally_emblem'];
        }

        return $out;
    }
}
