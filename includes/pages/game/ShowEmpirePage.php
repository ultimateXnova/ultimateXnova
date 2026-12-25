<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowEmpirePage extends AbstractGamePage
{
    public static int $require_module = MODULE_IMPERIUM;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER, $RESOURCE, $RESLIST;

        $db = Database::get();

        $order = $USER['planet_sort_order'] == 1 ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM %%PLANETS%% WHERE id_owner = :user_id AND destroyed = '0' ORDER BY ";

        switch ($USER['planet_sort'])
        {
            case 2:
                $sql .= 'name '.$order;
                break;
            case 1:
                $sql .= 'galaxy '.$order.', `system` '.$order.', planet '.$order.', planet_type '.$order;
                break;
            default:
                $sql .= 'id '.$order;
                break;
        }

        $planets_raw = $db->select($sql, [
            ':user_id' => $USER['id'],
        ]);

        $planets = [];

        $planet_ress = new ResourceUpdate();

        foreach ($planets_raw as $c_planet)
        {
            list($USER, $c_planet) = $planet_ress->CalcResource($USER, $c_planet, true);

            $planets[] = $c_planet;
            unset($c_planet);
        }

        $planet_list = [];
        $config = Config::get($USER['universe']);
        foreach ($planets as $c_planet)
        {
            $planet_list['name'][$c_planet['id']] = $c_planet['name'];
            $planet_list['image'][$c_planet['id']] = $c_planet['image'];

            $planet_list['coords'][$c_planet['id']]['galaxy'] = $c_planet['galaxy'];
            $planet_list['coords'][$c_planet['id']]['system'] = $c_planet['system'];
            $planet_list['coords'][$c_planet['id']]['planet'] = $c_planet['planet'];

            $planet_list['field'][$c_planet['id']]['current'] = $c_planet['field_current'];
            $planet_list['field'][$c_planet['id']]['max'] = CalculateMaxPlanetFields($c_planet);

            $planet_list['energy_used'][$c_planet['id']] = $c_planet['energy'] + $c_planet['energy_used'];

            $planet_list['resource'][901][$c_planet['id']] = $c_planet['metal'];
            $planet_list['resource'][902][$c_planet['id']] = $c_planet['crystal'];
            $planet_list['resource'][903][$c_planet['id']] = $c_planet['deuterium'];
            $planet_list['resource'][911][$c_planet['id']] = $c_planet['energy'];

            if ($c_planet['planet_type'] == 1)
            {
                $basic[901][$c_planet['id']] = $config->metal_basic_income * $config->resource_multiplier;
                $basic[902][$c_planet['id']] = $config->crystal_basic_income * $config->resource_multiplier;
                $basic[903][$c_planet['id']] = $config->deuterium_basic_income * $config->resource_multiplier;
            }
            else
            {
                $basic[901][$c_planet['id']] = 0;
                $basic[902][$c_planet['id']] = 0;
                $basic[903][$c_planet['id']] = 0;
            }

            $planet_list['resourcePerHour'][901][$c_planet['id']] = $basic[901][$c_planet['id']] + $c_planet['metal_perhour'];
            $planet_list['resourcePerHour'][902][$c_planet['id']] = $basic[902][$c_planet['id']] + $c_planet['crystal_perhour'];
            $planet_list['resourcePerHour'][903][$c_planet['id']] = $basic[903][$c_planet['id']] + $c_planet['deuterium_perhour'];

            $planet_list['planet_type'][$c_planet['id']] = $c_planet['planet_type'];

            foreach ($RESLIST['build'] as $elementID)
            {
                if (!BuildFunctions::isElementAllowed($USER, $elementID))
                {
                    continue;
                }
                $planet_list['build'][$elementID][$c_planet['id']] = $c_planet[$RESOURCE[$elementID]];
            }

            foreach ($RESLIST['fleet'] as $elementID)
            {
                $planet_list['fleet'][$elementID][$c_planet['id']] = $c_planet[$RESOURCE[$elementID]];
            }

            foreach ($RESLIST['defense'] as $elementID)
            {
                $planet_list['defense'][$elementID][$c_planet['id']] = $c_planet[$RESOURCE[$elementID]];
            }

            $planet_list['missiles'][502][$c_planet['id']] = $c_planet[$RESOURCE[502]];
            $planet_list['missiles'][503][$c_planet['id']] = $c_planet[$RESOURCE[503]];
        }

        foreach (array_keys($RESLIST['copy']) as $elementID)
        {
            if (array_sum($planet_list['fleet'][$elementID] ?? []) <= 0)
            {
                unset($planet_list['fleet'][$elementID]);
            }
        }

        foreach ($RESLIST['tech'] as $elementID)
        {
            $planet_list['tech'][$elementID] = $USER[$RESOURCE[$elementID]];
        }

        // totals for the summary tiles
        $sum = ['perHour' => [901 => 0, 902 => 0, 903 => 0], 'res' => [901 => 0, 902 => 0, 903 => 0], 'fields' => 0, 'fieldsMax' => 0, 'fleet' => 0, 'defense' => 0, 'planets' => 0, 'moons' => 0];
        foreach ($planets as $c_planet)
        {
            $c_planet['planet_type'] == 1 ? $sum['planets']++ : $sum['moons']++;
            $sum['fields'] += $c_planet['field_current'];
            $sum['fieldsMax'] += CalculateMaxPlanetFields($c_planet);
        }
        foreach ([901, 902, 903] as $rid)
        {
            $sum['perHour'][$rid] = array_sum($planet_list['resourcePerHour'][$rid] ?? []);
            $sum['res'][$rid] = array_sum($planet_list['resource'][$rid] ?? []);
        }
        foreach (['fleet', 'defense'] as $kind)
        {
            foreach ($planet_list[$kind] ?? [] as $row)
            {
                $sum[$kind] += array_sum($row);
            }
        }

        // own points and ranks, then the members of the own alliance side by side
        $kinds = ['total', 'build', 'tech', 'fleet', 'defs'];
        $myPoints = $db->selectSingle('SELECT * FROM %%USER_POINTS%% WHERE id_owner = :id AND universe = :uni;', [':id' => $USER['id'], ':uni' => Universe::current()]) ?: [];

        $allyMembers = [];
        $allyRank = [];
        $allyMax = [];
        if (!empty($USER['ally_id']))
        {
            $allyMembers = $db->select('SELECT u.id, u.username, COALESCE(p.total_points, 0) AS total_points, COALESCE(p.build_points, 0) AS build_points,
                COALESCE(p.tech_points, 0) AS tech_points, COALESCE(p.fleet_points, 0) AS fleet_points, COALESCE(p.defs_points, 0) AS defs_points, COALESCE(p.total_rank, 0) AS total_rank
                FROM %%USERS%% u LEFT JOIN %%USER_POINTS%% p ON p.id_owner = u.id AND p.universe = :uni
                WHERE u.ally_id = :ally AND u.universe = :uni ORDER BY total_points DESC;', [':ally' => $USER['ally_id'], ':uni' => Universe::current()]);
            foreach ($kinds as $kind)
            {
                $values = array_map('floatval', array_column($allyMembers, $kind.'_points'));
                $allyMax[$kind] = max(1, ...($values ?: [0]));
                rsort($values);
                $mine = (float) ($myPoints[$kind.'_points'] ?? 0);
                $allyRank[$kind] = 1 + count(array_filter($values, fn ($v) => $v > $mine));
            }
        }

        $this->assign([
            'colspan'     => count($planets) + 2,
            'planet_list' => $planet_list,
            'empireSum'   => $sum,
            'myPoints'    => $myPoints,
            'pointKinds'  => $kinds,
            'allyMembers' => $allyMembers,
            'allyRank'    => $allyRank,
            'allyMax'     => $allyMax,
            'myId'        => $USER['id'],
            'resIco'      => [901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 911 => 'energy'],
            'prodIds'     => [901, 902, 903],
            'splitIcons'  => ['build' => 'building', 'tech' => 'cpu', 'fleet' => 'rocket', 'defs' => 'shield'],
            'matrixSects' => ['build', 'fleet', 'defense', 'missiles'],
        ]);

        $this->display('page.empire.default.tpl');
    }
}
