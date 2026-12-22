<?php

/**
 * How a planet is drawn in 3D (texture, ring tilt, seed), chosen from its picture and coordinates
 * the same way as planetLook() in the 3D views, so the login fly-out and the game background
 * show the same globe as the overview.
 */
class PlanetLook
{
    private const VARIANTS = [
        'dschjungel' => [1, 3, 4, 5], 'eis' => [1, 2, 3, 4, 5], 'gas' => [1, 2, 3, 4, 5], 'normaltemp' => [1, 3, 4, 5],
        'trocken' => [1, 2, 3, 4, 5], 'wasser' => [1, 2, 3, 4, 5], 'wuesten' => [1, 2, 3, 4, 5],
    ];

    public static function of(string $src, int $g, int $s, int $p): array
    {
        preg_match('/([a-z]+)planet(\d+)/', $src, $m);
        $num = (int) ($m[2] ?? 1) ?: 1;
        $type = isset($m[1], self::VARIANTS[$m[1]]) ? $m[1] : 'normaltemp';
        $list = self::VARIANTS[$type];

        return [
            'tex'  => 'styles/theme/nextgen/planeten/tex/'.$type.$list[$num % count($list)].'.webp',
            'tri'  => $type !== 'gas',
            'ring' => ($g * 31 + $s * 17 + $p * 7) % 4 === 1 ? ($s * 13 + $p * 29) % 30 - 15 : null,
            'seed' => $g * 131 + $s * 17 + $p * 7 + $num,
        ];
    }

    /** The look of a player's main planet, or null. */
    public static function home(int $user_id): ?array
    {
        $row = Database::get()->selectSingle('SELECT p.image, p.galaxy, p.system, p.planet FROM %%USERS%% u
            JOIN %%PLANETS%% p ON p.id = u.id_planet WHERE u.id = :id;', [':id' => $user_id]);

        return $row && $row['image'] ? self::of((string) $row['image'], (int) $row['galaxy'], (int) $row['system'], (int) $row['planet']) : null;
    }
}
