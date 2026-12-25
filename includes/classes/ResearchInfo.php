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

/** What a technology does: values at the current and at the next level, faster ships, and what later levels unlock */
class ResearchInfo
{
    /**
     * @return array{stats: list<array{icon: string, label: string, now: string, next: string}>, ships: list<array{id: int, now: string, next: string}>}
     */
    public static function effects(int $id, int $now, int $next, array $user, array $planet): array
    {
        global $LNG, $RESOURCE;

        $before = [$RESOURCE[$id] => $now] + $user;
        $after = [$RESOURCE[$id] => $next] + $user;
        $stats = $ships = [];
        $add = static function (string $icon, string $label, string $a, string $b) use (&$stats): void {
            // one percent sign is enough: "+100 → +120 %"
            $stats[] = ['icon' => $icon, 'label' => $label, 'now' => $a === $b ? $a : str_replace("\u{a0}%", '', $a), 'next' => $b];
        };
        $percent = static fn (int $step, int $level): string => '+'.pretty_number($step * $level)."\u{a0}%";

        switch ($id)
        {
            case 106:
                $foreign = static fn (int $level): string => $LNG[$level >= 8 ? 'rs_see_types' : ($level >= 4 ? 'rs_see_count' : 'rs_see_none')];
                $add('bi-binoculars', $LNG['rs_spy'], (string) $now, (string) $next);
                $add('bi-eye', $LNG['rs_foreign'], $foreign($now), $foreign($next));
                break;
            case 108:
                $add('bi-send', $LNG['rs_fleets'], pretty_number(FleetFunctions::GetMaxFleetSlots($before)), pretty_number(FleetFunctions::GetMaxFleetSlots($after)));
                break;
            case 109:
                $add('bi-bullseye', $LNG['rs_attack'], $percent(10, $now), $percent(10, $next));
                break;
            case 110:
                $add('bi-shield-shaded', $LNG['rs_shield'], $percent(10, $now), $percent(10, $next));
                break;
            case 111:
                $add('bi-bricks', $LNG['rs_hull'], $percent(10, $now), $percent(10, $next));
                break;
            case 113:
                // small reactors gain less than one unit per level, so they show the value for level 10
                $level = max(10, (int) $planet[$RESOURCE[12]]);
                $add('bi-lightning-charge', $LNG['tech'][12].' ('.$LNG['bd_lvl'].' '.$level.')', self::fusion($level, $now, $planet), self::fusion($level, $next, $planet));
                break;
            case 115:
                $add('bi-speedometer2', $LNG['rs_speed'], $percent(10, $now), $percent(10, $next));
                break;
            case 117:
                $add('bi-speedometer2', $LNG['rs_speed'], $percent(20, $now), $percent(20, $next));
                $add('bi-rocket-takeoff', $LNG['rs_missile'], (string) FleetFunctions::getMissileRange($now), (string) FleetFunctions::getMissileRange($next));
                break;
            case 118:
                $add('bi-speedometer2', $LNG['rs_speed'], $percent(30, $now), $percent(30, $next));
                break;
            case 123:
                $add('bi-diagram-3', $LNG['rs_labs'], (string) ($now + 1), (string) ($next + 1));
                break;
            case 124:
                $add('bi-globe2', $LNG['rs_planets'], (string) PlayerUtil::maxPlanetCount($before), (string) PlayerUtil::maxPlanetCount($after));
                $add('bi-compass', $LNG['rs_expeditions'], (string) FleetFunctions::getExpeditionLimit($before), (string) FleetFunctions::getExpeditionLimit($after));
                $add('bi-geo-alt', $LNG['rs_positions'], self::positions($before), self::positions($after));
                break;
            case 131:
            case 132:
            case 133:
                $add('bi-graph-up-arrow', sprintf($LNG['rs_production'], $LNG['tech'][$id + 770]), $percent(2, $now), $percent(2, $next));
                break;
        }
        // research of a premium package: [[icon, label, now, next], ...]
        foreach (Modules::fire('research.effects', $id, $now, $next) as $rows)
        {
            foreach (is_array($rows) ? $rows : [] as [$icon, $label, $a, $b])
            {
                $add($icon, $label, $a, $b);
            }
        }

        if (in_array($id, [115, 117, 118], true))
        {
            foreach (FleetFunctions::withoutCopies($GLOBALS['RESLIST']['fleet']) as $ship)
            {
                $a = FleetFunctions::GetFleetMaxSpeedByID((int) $ship, $before);
                $b = FleetFunctions::GetFleetMaxSpeedByID((int) $ship, $after);
                if ($a !== $b)
                {
                    $ships[] = ['id' => (int) $ship, 'now' => pretty_number($a), 'next' => pretty_number($b)];
                }
            }
        }

        return ['stats' => $stats, 'ships' => $ships];
    }

    /** element => level of this technology it needs, nearest first; without $all only what is still locked */
    public static function unlocks(int $id, int $now, bool $all): array
    {
        global $REQUIREMENTS, $RESLIST;

        $known = array_flip(array_merge($RESLIST['build'], $RESLIST['tech'], $RESLIST['fleet'], $RESLIST['defense'], $RESLIST['missile']));
        $list = [];
        foreach ($REQUIREMENTS as $element => $needs)
        {
            if (isset($known[$element], $needs[$id]) && ($all || $needs[$id] > $now))
            {
                $list[(int) $element] = (int) $needs[$id];
            }
        }
        asort($list);

        return $list;
    }

    /** energy of the fusion reactor, by the same formula as in the game */
    private static function fusion(int $build_level, int $build_energy, array $planet): string
    {
        global $PRODGRID;

        $build_level_factor = 10;
        $build_temp = $planet['temp_max'];
        $energy = eval(ResourceUpdate::getProd($PRODGRID[12]['production'][911], 12));

        return pretty_number(round($energy * Config::get()->energySpeed));
    }

    /** the planet positions that can be colonised, "3–13" */
    private static function positions(array $user): string
    {
        $free = array_filter(range(1, (int) Config::get($user['universe'])->max_planets), static fn (int $p): bool => PlayerUtil::allowPlanetPosition($p, $user));

        return $free === [] ? '–' : min($free).'–'.max($free);
    }
}
