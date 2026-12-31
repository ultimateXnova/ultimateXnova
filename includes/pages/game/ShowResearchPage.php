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

require_once('AbstractGamePage.php');

class ShowResearchPage extends AbstractGamePage
{
    public static int $require_module = MODULE_RESEARCH;

    public function __construct()
    {
        parent::__construct();
    }

    private function CheckLabSettingsInQueue(): bool
    {
        global $USER;
        $db = Database::get();
        $sql = "SELECT * FROM %%PLANETS%% WHERE id_owner = :owner;";
        $planets = $db->select($sql, [
            ':owner' => $USER['id'],
        ]);

        foreach ($planets as $c_planet)
        {
            if ($c_planet['b_building'] == 0)
            {
                continue;
            }

            $current_queue = unserialize($c_planet['b_building_id'] ?? '');
            foreach ($current_queue as $c_id)
            {
                if ($c_id[0] == 6
                    || $c_id[0] == 31)
                {
                    return false;
                }
            }
        }

        return true;
    }

    private function CancelBuildingFromQueue(): bool
    {
        global $PLANET, $USER, $RESOURCE;
        $current_queue = unserialize($USER['b_tech_queue']);

        if (empty($current_queue)
            || empty($USER['b_tech']))
        {
            $USER['b_tech_queue'] = '';
            $USER['b_tech_planet'] = 0;
            $USER['b_tech_id'] = 0;
            $USER['b_tech'] = 0;

            return false;
        }

        $db = Database::get();

        $element_id = $USER['b_tech_id'];

        $cost_resources = BuildFunctions::getElementPrice(
            $USER,
            $PLANET,
            $element_id,
            false,
            $USER[$RESOURCE[$element_id]] + 1
        );

        if ($PLANET['id'] == $USER['b_tech_planet'])
        {
            if (isset($cost_resources[901]))
            {
                $PLANET[$RESOURCE[901]] += $cost_resources[901];
            }
            if (isset($cost_resources[902]))
            {
                $PLANET[$RESOURCE[902]] += $cost_resources[902];
            }
            if (isset($cost_resources[903]))
            {
                $PLANET[$RESOURCE[903]] += $cost_resources[903];
            }
        }
        else
        {
            $params = ['techPlanet' => $USER['b_tech_planet']];
            $sql = "UPDATE %%PLANETS%% SET ";
            if (isset($cost_resources[901]))
            {
                $sql .= $RESOURCE[901]." = ".$RESOURCE[901]." + :".$RESOURCE[901].", ";
                $params[':'.$RESOURCE[901]] = $cost_resources[901];
            }
            if (isset($cost_resources[902]))
            {
                $sql .= $RESOURCE[902]." = ".$RESOURCE[902]." + :".$RESOURCE[902].", ";
                $params[':'.$RESOURCE[902]] = $cost_resources[902];
            }
            if (isset($cost_resources[903]))
            {
                $sql .= $RESOURCE[903]." = ".$RESOURCE[903]." + :".$RESOURCE[903].", ";
                $params[':'.$RESOURCE[903]] = $cost_resources[903];
            }

            $sql = substr($sql, 0, -2);
            $sql .= " WHERE id = :techPlanet;";

            $db->update($sql, $params);
        }

        if (isset($cost_resources[921]))
        {
            $USER[$RESOURCE[921]] += $cost_resources[921];
        }

        $USER['b_tech_id'] = 0;
        $USER['b_tech'] = 0;
        $USER['b_tech_planet'] = 0;

        array_shift($current_queue);

        if (count($current_queue) == 0)
        {
            $USER['b_tech_queue'] = '';
            $USER['b_tech_planet'] = 0;
            $USER['b_tech_id'] = 0;
            $USER['b_tech'] = 0;
        }
        else
        {
            $build_end_time = TIMESTAMP;
            $new_current_queue = [];
            foreach ($current_queue as $c_id)
            {
                if ($element_id == $c_id[0]
                    || empty($c_id[0]))
                {
                    continue;
                }

                if ($c_id[4] != $PLANET['id'])
                {
                    $sql = "SELECT :resource6, :resource31, id FROM %%PLANETS%% WHERE id = :id;";
                    $cplanet = $db->selectSingle($sql, [
                        ':resource6'  => $RESOURCE[6],
                        ':resource31' => $RESOURCE[31],
                        ':id'         => $c_id[4],
                    ]);
                }
                else
                {
                    $cplanet = $PLANET;
                }

                $cplanet[$RESOURCE[31].'_inter'] = $this->eco_obj->getNetworkLevel($USER, $cplanet);
                $build_end_time += BuildFunctions::getBuildingTime(
                    $USER,
                    $cplanet,
                    $c_id[0],
                    null,
                    false,
                    $c_id[1]
                );
                $c_id[3] = $build_end_time;
                $new_current_queue[] = $c_id;
            }

            if (!empty($new_current_queue))
            {
                $USER['b_tech'] = TIMESTAMP;
                $USER['b_tech_queue'] = serialize($new_current_queue);
                $this->eco_obj->setData($USER, $PLANET);
                $this->eco_obj->SetNextQueueTechOnTop();
                list($USER, $PLANET) = $this->eco_obj->getData();
            }
            else
            {
                $USER['b_tech'] = 0;
                $USER['b_tech_queue'] = '';
            }
        }

        return true;
    }

    private function RemoveBuildingFromQueue(int $queue_id): bool
    {
        global $USER, $PLANET, $RESOURCE;

        $current_queue = unserialize($USER['b_tech_queue']);
        if ($queue_id <= 1
            || empty($current_queue))
        {
            return false;
        }

        $actual_count = count($current_queue);
        if ($actual_count <= 1)
        {
            return $this->CancelBuildingFromQueue();
        }

        if (!isset($current_queue[$queue_id - 2]))
        {
            return false;
        }

        $element_id = $current_queue[$queue_id - 2][0];
        $build_end_time = $current_queue[$queue_id - 2][3];
        unset($current_queue[$queue_id - 1]);
        $new_current_queue = [];
        foreach ($current_queue as $ID => $c_list_id_array)
        {
            if ($ID < $queue_id - 1)
            {
                $new_current_queue[] = $c_list_id_array;
            }
            else
            {
                if ($element_id == $c_list_id_array[0])
                {
                    continue;
                }

                if ($c_list_id_array[4] != $PLANET['id'])
                {
                    $db = Database::get();

                    $sql = "SELECT :resource6, :resource31, id FROM %%PLANETS%% WHERE id = :id;";
                    $cplanet = $db->selectSingle($sql, [
                        ':resource6'  => $RESOURCE[6],
                        ':resource31' => $RESOURCE[31],
                        ':id'         => $c_list_id_array[4],
                    ]);
                }
                else
                {
                    $cplanet = $PLANET;
                }

                $cplanet[$RESOURCE[31].'_inter'] = $this->eco_obj->getNetworkLevel($USER, $cplanet);

                $build_end_time += BuildFunctions::getBuildingTime(
                    $USER,
                    $cplanet,
                    null,
                    $c_list_id_array[0]
                );

                $c_list_id_array[3] = $build_end_time;
                $new_current_queue[] = $c_list_id_array;
            }
        }

        if (!empty($new_current_queue))
        {
            $USER['b_tech_queue'] = serialize($new_current_queue);
        }
        else
        {
            $USER['b_tech_queue'] = "";
        }

        return true;
    }

    private function AddBuildingToQueue(int $elementId, bool $AddMode = true): bool
    {
        global $PLANET, $USER, $RESOURCE, $RESLIST, $PRICELIST;
        $config = Config::get();

        if (!in_array($elementId, $RESLIST['tech'])
            || !BuildFunctions::isTechnologieAccessible($USER, $PLANET, $elementId)
            || !$this->CheckLabSettingsInQueue($PLANET))
        {
            return false;
        }

        $CurrentQueue = unserialize($USER['b_tech_queue'] ?? '');

        if (!empty($CurrentQueue))
        {
            $ActualCount = count($CurrentQueue);
        }
        else
        {
            $CurrentQueue = [];
            $ActualCount = 0;
        }

        if ($config->max_elements_tech != 0
            && queueLimit((int) $config->max_elements_tech, $USER, 'tech') <= $ActualCount)
        {
            return false;
        }

        $build_level = $USER[$RESOURCE[$elementId]] + 1;
        if ($ActualCount == 0)
        {
            if ($PRICELIST[$elementId]['max'] < $build_level)
            {
                return false;
            }

            $costResources = BuildFunctions::getElementPrice($USER, $PLANET, $elementId, !$AddMode, $build_level);

            if (!BuildFunctions::isElementBuyable($USER, $PLANET, $elementId, $costResources))
            {
                return false;
            }

            if (isset($costResources[901]))
            {
                $PLANET[$RESOURCE[901]] -= $costResources[901];
            }
            if (isset($costResources[902]))
            {
                $PLANET[$RESOURCE[902]] -= $costResources[902];
            }
            if (isset($costResources[903]))
            {
                $PLANET[$RESOURCE[903]] -= $costResources[903];
            }
            if (isset($costResources[921]))
            {
                $USER[$RESOURCE[921]] -= $costResources[921];
            }

            $elementTime = BuildFunctions::getBuildingTime($USER, $PLANET, $elementId, $costResources);
            $BuildEndTime = TIMESTAMP + $elementTime;

            $USER['b_tech_queue'] = serialize([[$elementId, $build_level, $elementTime, $BuildEndTime, $PLANET['id']]]);
            $USER['b_tech'] = $BuildEndTime;
            $USER['b_tech_id'] = $elementId;
            $USER['b_tech_planet'] = $PLANET['id'];
        }
        else
        {
            $addLevel = 0;
            foreach ($CurrentQueue as $QueueSubArray)
            {
                if ($QueueSubArray[0] != $elementId)
                {
                    continue;
                }

                $addLevel++;
            }

            $build_level += $addLevel;

            if ($PRICELIST[$elementId]['max'] < $build_level)
            {
                return false;
            }

            // a queued level is paid when it starts, but only what could be paid now may be added
            if (!BuildFunctions::isElementBuyable($USER, $PLANET, $elementId, BuildFunctions::getElementPrice($USER, $PLANET, $elementId, false, $build_level)))
            {
                return false;
            }

            $elementTime = BuildFunctions::getBuildingTime($USER, $PLANET, $elementId, null, !$AddMode, $build_level);

            $BuildEndTime = $CurrentQueue[$ActualCount - 1][3] + $elementTime;
            $CurrentQueue[] = [$elementId, $build_level, $elementTime, $BuildEndTime, $PLANET['id']];
            $USER['b_tech_queue'] = serialize($CurrentQueue);
        }
        return true;
    }

    private function getQueueData(): array
    {
        global $LNG, $PLANET, $USER;

        $script_data = [];
        $quick_info = [];

        if ($USER['b_tech'] == 0)
        {
            return ['queue' => $script_data, 'quickinfo' => $quick_info];
        }

        $current_queue = unserialize($USER['b_tech_queue']);

        foreach ($current_queue as $build_array)
        {
            if ($build_array[3] < TIMESTAMP)
            {
                continue;
            }

            $planet_name = '';

            $quick_info[$build_array[0]] = $build_array[1];

            if ($build_array[4] != $PLANET['id'])
            {
                $planet_name = $USER['PLANETS'][$build_array[4]]['name'];
            }

            $script_data[] = [
                'element'  => $build_array[0],
                'level'    => $build_array[1],
                'time'     => $build_array[2],
                'resttime' => ($build_array[3] - TIMESTAMP),
                'destroy'  => ($build_array[4] == 'destroy'),
                'endtime'  => _date('U', $build_array[3], $USER['timezone']),
                'display'  => _date($LNG['php_tdformat'], $build_array[3], $USER['timezone']),
                'planet'   => $planet_name,
            ];
        }

        return ['queue' => $script_data, 'quickinfo' => $quick_info];
    }

    /** the tab a technology belongs to; anything unknown counts as a fundamental */
    private static function category(int $id): string
    {
        return match (true)
        {
            in_array($id, [115, 117, 118], true)                          => 'drive',
            in_array($id, [109, 110, 111, 120, 121, 122, 199], true)      => 'combat',
            in_array($id, [106, 124], true)                               => 'explore',
            in_array($id, [131, 132, 133], true)                          => 'prod',
            default                                                       => 'base',
        };
    }

    public function show(): void
    {
        global $PLANET, $USER, $LNG, $RESOURCE, $RESLIST, $PRICELIST, $config, $REQUIREMENTS;

        if ($PLANET[$RESOURCE[31]] == 0
            && !$config->show_tech_no_research)
        {
            $this->printMessage($LNG['bd_lab_required']);
        }

        $cmd = HTTP::_GP('cmd', '');

        $element_id = HTTP::_GP('tech', 0);
        $list_id = HTTP::_GP('listid', 0);

        $PLANET[$RESOURCE[31].'_inter'] = ResourceUpdate::getNetworkLevel($USER, $PLANET);

        if (!empty($cmd)
            && $_SERVER['REQUEST_METHOD'] === 'POST'
            && $USER['vacation_mode'] == 0)
        {
            switch ($cmd)
            {
                case 'cancel':
                    $this->CancelBuildingFromQueue();
                    break;
                case 'remove':
                    $this->RemoveBuildingFromQueue($list_id);
                    break;
                case 'insert':
                    $this->AddBuildingToQueue($element_id, true);
                    break;
                case 'destroy':
                    $this->AddBuildingToQueue($element_id, false);
                    break;
            }

            $this->redirectTo('game.php?page=research');
        }

        $continue = $this->CheckLabSettingsInQueue($PLANET);

        $queue_data = $this->getQueueData();
        $tech_queue = $queue_data['queue'];
        $queue_count = count($tech_queue);

        if ($queue_count != 0)
        {
            $this->tpl_obj->loadscript('research.js');
        }

        $research_list = [];

        foreach ($RESLIST['tech'] as $c_element_id)
        {
            if (!BuildFunctions::isTechnologieAccessible($USER, $PLANET, $c_element_id)
                && !$config->show_unlearned_ships)
            {
                continue;
            }

            if (isset($queue_data['quickinfo'][$c_element_id]))
            {
                $level_to_build = $queue_data['quickinfo'][$c_element_id];
            }
            else
            {
                $level_to_build = $USER[$RESOURCE[$c_element_id]];
            }

            $cost_resources = BuildFunctions::getElementPrice(
                $USER,
                $PLANET,
                $c_element_id,
                false,
                $level_to_build + 1
            );

            $cost_overflow = BuildFunctions::getRestPrice($USER, $PLANET, $c_element_id, $cost_resources);
            $element_time = BuildFunctions::getBuildingTime($USER, $PLANET, $c_element_id, $cost_resources);
            // only what can be paid now, also when the list already holds something
            $buyable = BuildFunctions::isElementBuyable(
                $USER,
                $PLANET,
                $c_element_id,
                $cost_resources
            );

            $requireArray = [];

            if (isset($REQUIREMENTS[$c_element_id]))
            {
                foreach ($REQUIREMENTS[$c_element_id] as $require_id => $require_level)
                {
                    $requireArray[] = [
                        'currentLevel' => ($require_id < 100) ?
                                        $PLANET[$RESOURCE[$require_id]] :
                                        $USER[$RESOURCE[$require_id]],
                        'neededLevel' => $require_level,
                        'requireID'   => $require_id,
                    ];
                }

            }

            $technology_satisfied = BuildFunctions::isTechnologieAccessible($USER, $PLANET, $c_element_id);
            $research_list[$c_element_id] = [
                'id'                  => $c_element_id,
                'level'               => $USER[$RESOURCE[$c_element_id]],
                'maxLevel'            => $PRICELIST[$c_element_id]['max'],
                'costResources'       => $cost_resources,
                'costOverflow'        => $cost_overflow,
                'costOverflowTotal'   => array_sum($cost_overflow),
                'cost_eta'            => !$buyable && $technology_satisfied && $level_to_build < $PRICELIST[$c_element_id]['max']
                    ? Modules::html('build.cost_hint', $cost_resources, $USER, $PLANET)
                    : '',
                'elementTime'         => $element_time,
                'buyable'             => $buyable,
                'cat'                 => self::category((int) $c_element_id),
                'levelToBuild'        => $level_to_build,
                'technologySatisfied' => $technology_satisfied,
                'requirements'        => $requireArray,
                'effects'             => ResearchInfo::effects((int) $c_element_id, (int) $USER[$RESOURCE[$c_element_id]], min((int) $level_to_build + 1, (int) $PRICELIST[$c_element_id]['max']), $USER, $PLANET),
                'unlocks'             => ResearchInfo::unlocks((int) $c_element_id, (int) $USER[$RESOURCE[$c_element_id]], in_array((int) $c_element_id, [114, 120, 121, 122, 199], true)),
            ];
        }

        // 3D lab: every technology with its level, the running research with its remaining time
        $lab_view = ['levels' => [], 'queue' => null, 'race' => Modules::filter('base.view', [], $USER, $PLANET)['race'] ?? ''];
        foreach ($RESLIST['tech'] as $lab_id)
        {
            $lab_view['levels'][$lab_id] = (int) $USER[$RESOURCE[$lab_id]];
        }
        if (!empty($tech_queue))
        {
            $lab_view['queue'] = ['id' => (int) $tech_queue[0]['element'], 'rest' => (int) $tech_queue[0]['resttime'], 'total' => (int) $tech_queue[0]['time']];
        }

        $counts = array_count_values(array_column($research_list, 'cat'));
        $cats = [];
        foreach (['base' => ['bi-cpu', 'rs_cat_base'], 'drive' => ['bi-rocket-takeoff', 'rs_cat_drive'], 'combat' => ['bi-bullseye', 'rs_cat_combat'],
            'explore' => ['bi-compass', 'rs_cat_explore'], 'prod' => ['bi-gem', 'bd_tab_production']] as $cat => [$icon, $name])
        {
            if (!empty($counts[$cat]))
            {
                $cats[$cat] = ['icon' => $icon, 'name' => $LNG[$name], 'count' => $counts[$cat]];
            }
        }

        $this->assign([
            'lab_view'       => $lab_view,
            'ngResIco'       => [901 => 'metal', 902 => 'crystal', 903 => 'deuterium', 911 => 'energy', 921 => 'darkmatter'],
            'ResearchList'   => $research_list,
            'rs_cats'        => $cats,
            'rsTotal'        => array_sum(array_column($research_list, 'level')),
            'IsLabinBuild'   => !$continue,
            'IsFullQueue'    => $config->max_elements_tech == 0 || queueLimit((int) $config->max_elements_tech, $USER, 'tech') <= count($tech_queue),
            'Queue'          => $tech_queue,
            'userTechPoints' => pretty_number($USER['tech_points']),
        ]);

        $this->display('page.research.default.tpl');
    }
}
