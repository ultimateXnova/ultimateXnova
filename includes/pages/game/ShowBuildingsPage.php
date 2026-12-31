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

class ShowBuildingsPage extends AbstractGamePage
{
    public const BASE_DEFENSE = [401, 402, 403, 404, 405, 406, 407, 408, 409, 410, 411, 502, 503];

    public static int $require_module = MODULE_BUILDING;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $PRODGRID, $LNG, $RESOURCE, $RESLIST, $PLANET, $USER, $PRICELIST, $config, $REQUIREMENTS;

        $cmd = HTTP::_GP('cmd', '');

        // wellformed buildURLs
        if (!empty($cmd)
            && $_SERVER['REQUEST_METHOD'] === 'POST'
            && $USER['vacation_mode'] == 0)
        {
            $element = HTTP::_GP('building', 0);
            $list_id = HTTP::_GP('listid', 0);
            switch ($cmd)
            {
                case 'cancel':
                    Buildings::CancelBuildingFromQueue($this->eco_obj);
                    break;
                case 'remove':
                    Buildings::RemoveBuildingFromQueue($list_id, $this->eco_obj);
                    break;
                case 'insert':
                    Buildings::AddBuildingToQueue($element, true);
                    break;
                case 'destroy':
                    Buildings::AddBuildingToQueue($element, false);
                    break;
            }

            $this->redirectTo('game.php?page=buildings');
        }

        $queue_data = Buildings::getQueueData();
        $queue = $queue_data['queue'];
        $queue_count = count($queue);

        $queue_destroy = $queue_count;
        foreach ($queue as $queue_info)
        {
            if ($queue_info['destroy'])
            {

                $queue_destroy = $queue_destroy - 2;
            }
            $queue_destroy = max(0, $queue_destroy);
        }

        $can_build_element = inVacationMode($USER)
        || $config->max_elements_build == 0
        || $queue_count < queueLimit((int) $config->max_elements_build, $USER, 'build');
        $current_max_fields = CalculateMaxPlanetFields($PLANET);

        $room_is_ok = $PLANET['field_current'] < ($current_max_fields - $queue_destroy);

        $build_energy = $USER[$RESOURCE[113]];
        $build_level_factor = 10;
        $build_temp = $PLANET['temp_max'];

        $build_info_list = [];
        // buildings and facilities on one page, facilities listed below
        $facilities = Buildings::filterElements($RESLIST['allow'][$PLANET['planet_type']], 2);
        $elements = array_merge(Buildings::filterElements($RESLIST['allow'][$PLANET['planet_type']], 1), $facilities);

        foreach ($elements as $c_element)
        {
            if (!BuildFunctions::isElementAllowed($USER, $c_element))
            {
                continue;
            }

            if (!BuildFunctions::isTechnologieAccessible($USER, $PLANET, $c_element)
                && !$config->show_unlearned_buildings)
            {
                continue;
            }

            $info_energy = "";
            $require_energy = 0;

            if (isset($queue_data['quickinfo'][$c_element]))
            {
                $level_to_build = $queue_data['quickinfo'][$c_element];
            }
            else
            {
                $level_to_build = $PLANET[$RESOURCE[$c_element]];
            }

            if (in_array($c_element, $RESLIST['prod']))
            {
                $build_level = $PLANET[$RESOURCE[$c_element]];
                $need = eval(ResourceUpdate::getProd($PRODGRID[$c_element]['production'][911], $c_element));

                $build_level = $level_to_build + 1;
                $prod = eval(ResourceUpdate::getProd($PRODGRID[$c_element]['production'][911], $c_element));

                $require_energy = $prod - $need;
                $require_energy = round($require_energy * $config->energySpeed);

                if ($require_energy < 0)
                {
                    $info_energy = sprintf($LNG['bd_need_engine'], pretty_number(abs($require_energy)), $LNG['tech'][911]);
                }
                elseif ($require_energy > 0)
                {
                    $info_energy = sprintf($LNG['bd_more_engine'], pretty_number(abs($require_energy)), $LNG['tech'][911]);
                }
            }

            $cost_resources = BuildFunctions::getElementPrice($USER, $PLANET, $c_element, false, $level_to_build + 1);
            $cost_overflow = BuildFunctions::getRestPrice($USER, $PLANET, $c_element, $cost_resources);
            $element_time = BuildFunctions::getBuildingTime($USER, $PLANET, $c_element, $cost_resources);
            $destroy_resources = BuildFunctions::getElementPrice($USER, $PLANET, $c_element, true);
            $destroy_time = BuildFunctions::getBuildingTime($USER, $PLANET, $c_element, $destroy_resources, true);
            $destroy_overflow = BuildFunctions::getRestPrice($USER, $PLANET, $c_element, $destroy_resources);
            // only what can be paid now, also when the list already holds something
            $buyable = BuildFunctions::isElementBuyable($USER, $PLANET, $c_element, $cost_resources);

            $require_array = [];

            if (isset($REQUIREMENTS[$c_element]))
            {
                foreach ($REQUIREMENTS[$c_element] as $require_id => $require_level)
                {
                    $require_array[] = [
                        'current_level' => ($require_id < 100) ? $PLANET[$RESOURCE[$require_id]] : $USER[$RESOURCE[$require_id]],
                        'needed_level'  => $require_level,
                        'require_id'    => $require_id,
                    ];
                }

            }

            $technology_satisfied = BuildFunctions::isTechnologieAccessible($USER, $PLANET, $c_element);
            $build_info_list[$c_element] = [
                'group'                => !empty($PRICELIST[$c_element]['premium']) ? 4 : (in_array($c_element, $facilities) ? 2 : (in_array($c_element, $RESLIST['storage'] ?? []) ? 3 : 1)),
                'level'                => $PLANET[$RESOURCE[$c_element]],
                'max_level'            => $PRICELIST[$c_element]['max'],
                'info_energy_short'    => pretty_number($require_energy),
                'info_energy_long'     => $info_energy,
                'load'                 => ResourceUpdate::loadOf($c_element, $USER, $PLANET),
                'cost_resources'       => $cost_resources,
                'cost_overflow'        => $cost_overflow,
                'cost_overflow_total'  => array_sum($cost_overflow),
                'cost_eta'             => !$buyable && $technology_satisfied && $level_to_build < $PRICELIST[$c_element]['max']
                    ? Modules::html('build.cost_hint', $cost_resources, $USER, $PLANET)
                    : '',
                'element_time'         => $element_time,
                'destroy_resources'    => $destroy_resources,
                'destroy_time'         => $destroy_time,
                'destroy_overflow'     => $destroy_overflow,
                'buyable'              => $buyable,
                'level_to_build'       => $level_to_build,
                'technology_satisfied' => $technology_satisfied,
                'requirements'         => $require_array,
            ];
        }

        if ($queue_count != 0)
        {
            $this->tpl_obj->loadscript('buildlist.js');
        }

        $base_construction = null;
        if (!empty($queue))
        {
            $first = reset($queue);
            $base_construction = [
                'id'       => (int) $first['element'],
                'time'     => (int) $first['time'],
                'resttime' => (int) $first['resttime'],
                'destroy'  => (bool) $first['destroy'],
            ];
            // cancelling the running job gives its full price back
            $cancel_cost = BuildFunctions::getElementPrice($USER, $PLANET, (int) $first['element'], (bool) $first['destroy'], (int) $first['level']);
            $cancel_refund = [];
            foreach ([901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 921 => 'darkmatter'] as $res_id => $res_ico)
            {
                if (!empty($cancel_cost[$res_id]))
                {
                    $cancel_refund[] = ['ico' => $res_ico, 'name' => $LNG['tech'][$res_id], 'amount' => pretty_number($cancel_cost[$res_id])];
                }
            }
            $this->assign(['cancelRefund' => $cancel_refund]);
        }
        $base_view = self::baseView($base_construction);

        $this->assign([
            'ngResIco' => [901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 911 => 'energy', 921 => 'darkmatter'],
            'build_info_list'   => $build_info_list,
            'can_build_element' => $can_build_element,
            'room_is_ok'        => $room_is_ok,
            'queue'             => $queue,
            'is_busy'           => ['shipyard' => !empty($PLANET['b_shipyard_id']), 'research' => $USER['b_tech_planet'] != 0],
            'have_missiles'     => (bool) $PLANET[$RESOURCE[503]] + $PLANET[$RESOURCE[502]],
            'used_field'        => $PLANET['field_current'],
            'max_field'         => CalculateMaxPlanetFields($PLANET),
            'user_build_points' => pretty_number($USER['build_points']),
            'base_view'         => $base_view,
            'build_groups'      => [1, 4, 3, 2],
            'own_group'         => (string) Modules::filter('build.group', '', $USER),
            'jump_gate_level'   => $PLANET['planet_type'] == 3 ? (int) $PLANET[$RESOURCE[43]] : 0,
        ]);

        $this->display('page.buildings.default.tpl');
    }

    /** the running job of the current planet for its 3D base */
    public static function baseConstruction(): ?array
    {
        global $PLANET;

        $queue = empty($PLANET['b_building_id']) ? [] : @unserialize((string) $PLANET['b_building_id'], ['allowed_classes' => false]);
        if (empty($queue) || $PLANET['b_building'] <= TIMESTAMP)
        {
            return null;
        }
        $first = reset($queue);

        return [
            'id'       => (int) $first[0],
            'time'     => (int) $first[2],
            'resttime' => (int) ($first[3] - TIMESTAMP),
            'destroy'  => $first[4] == 'destroy',
        ];
    }

    /** data for the 3D base of the current planet; also used by the immersive mode */
    public static function baseView(?array $base_construction = null): array
    {
        global $USER, $PLANET, $RESOURCE, $LNG;

        $base_levels = [];
        foreach ([1, 2, 3, 4, 6, 12, 14, 15, 21, 22, 23, 24, 31, 33, 34, 41, 42, 43, 44] as $base_element)
        {
            $base_levels[$base_element] = isset($RESOURCE[$base_element], $PLANET[$RESOURCE[$base_element]]) ? (int) $PLANET[$RESOURCE[$base_element]] : 0;
        }
        $base_type = $PLANET['planet_type'] == 3 ? 'mond' : preg_replace('/planet.*$/', '', (string) $PLANET['image']);
        $base_known = ['trocken', 'wuesten', 'dschjungel', 'eis', 'wasser', 'normaltemp', 'gas', 'mond'];

        return Modules::filter('base.view', [
            'type'         => in_array($base_type, $base_known, true) ? $base_type : 'trocken',
            'site'         => PlayerUtil::landscape((int) $PLANET['galaxy'], (int) $PLANET['system'], (int) $PLANET['planet'], (int) $PLANET['planet_type']),
            'levels'       => $base_levels,
            'construction' => $base_construction,
            'ships'        => array_map(fn ($ship_id) => isset($RESOURCE[$ship_id], $PLANET[$RESOURCE[$ship_id]]) ? (int) $PLANET[$RESOURCE[$ship_id]] : 0, [202 => 202, 203 => 203, 204 => 204, 205 => 205, 209 => 209, 210 => 210]),
            // the defence stands as a belt around the buildings
            'defense'      => array_map(fn ($def_id) => isset($RESOURCE[$def_id], $PLANET[$RESOURCE[$def_id]]) ? (float) $PLANET[$RESOURCE[$def_id]] : 0, array_combine(self::BASE_DEFENSE, self::BASE_DEFENSE)),
            'names'        => array_combine(self::BASE_DEFENSE, array_map(fn ($def_id) => $LNG['tech'][$def_id] ?? (string) $def_id, self::BASE_DEFENSE)),
            // a debris field above the planet means a battle took place here; base_attack=1 previews the damage
            'attack'       => [
                'debris' => (float) ($PLANET['debris_metal'] ?? 0) + (float) ($PLANET['debris_crystal'] ?? 0),
                'force'  => HTTP::_GP('base_attack', 0) == 1,
            ],
            // hostile fleets on their way here: some buildings flash red (base_incoming=1 previews it)
            'incoming'     => HTTP::_GP('base_incoming', 0) == 1 ? 1 : (int) Database::get()->selectSingle('SELECT COUNT(*) AS n FROM %%FLEETS%% WHERE fleet_end_id = :pid AND fleet_owner != :u AND fleet_mess = 0 AND fleet_mission IN (1, 2, 9, 10) AND fleet_start_time > :now'.Modules::fleetFilter('fleet_id').';', [':pid' => $PLANET['id'], ':u' => $USER['id'], ':now' => TIMESTAMP], 'n'),
            // a click on a flag leads there
            'center'       => ['name' => $LNG['cc_title'], 'url' => 'game.php?page=command'],
            // a full storage stops the mine: no flowing pipes or glowing crystals then
            'production'   => [
                'metal'     => $PLANET['metal'] < $PLANET['metal_max'] ? max(0, (float) $PLANET['metal_perhour']) : 0.0,
                'crystal'   => $PLANET['crystal'] < $PLANET['crystal_max'] ? max(0, (float) $PLANET['crystal_perhour']) : 0.0,
                'deuterium' => $PLANET['deuterium'] < $PLANET['deuterium_max'] ? max(0, (float) $PLANET['deuterium_perhour']) : 0.0,
            ],
        ], $USER, $PLANET);
    }
}
