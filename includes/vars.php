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

// VARS DB -> SCRIPT WRAPPER

$cache = Cache::get();
$cache->add('vars', 'VarsBuildCache');
extract($cache->getData('vars'));

$RESOURCE[901] = 'metal';
$RESOURCE[902] = 'crystal';
$RESOURCE[903] = 'deuterium';
$RESOURCE[911] = 'energy';
$RESOURCE[921] = 'darkmatter';

$RESLIST['resources'] = [901, 902, 903, 911, 921];
$RESLIST['resstype'][1] = [901, 902, 903];
$RESLIST['resstype'][2] = [911];
$RESLIST['resstype'][3] = [921];
$RESLIST['npc'] = [];
$RESLIST['copy'] = []; // ships that are the same as another one, only from somebody else: id => the ship they equal

// elements that premium packages bring along: buildings [id => [name, cost, factor, max, on, require, production]],
// 'class' => 'tech' research, 'class' => 'npc' ships nobody can build (attack, shield, speed, capacity, sd = rapid fire, sd_by = rapid fire against it),
// 'class' => 'copy' the same ship as 'like', built by others: it flies and fights like it, but nobody can build it;
// 'npc' => true only the game itself flies it, 'mod' => [attack, shield, speed, capacity => factor] what they have changed
foreach (Modules::fire('vars.elements') as $ng_list)
{
    foreach ($ng_list as $ng_id => $ng_new)
    {
        $RESOURCE[$ng_id] = $ng_new['name'];
        if (($ng_new['class'] ?? '') === 'copy')
        {
            $RESLIST['copy'][$ng_id] = $ng_new['like'];
            $ng_copies[$ng_id] = $ng_new;
            continue;
        }
        $COMBATCAPS[$ng_id] = ['attack' => null, 'shield' => null];
        $PRICELIST[$ng_id] = ['premium' => true, 'cost' => $ng_new['cost'] + [901 => 0, 902 => 0, 903 => 0, 911 => 0, 921 => 0],
            'factor' => $ng_new['factor'], 'max' => $ng_new['max'], 'consumption' => null, 'consumption2' => null, 'speed' => null,
            'speed2' => null, 'capacity' => null, 'tech' => null, 'time' => null,
            'bonus' => $PRICELIST[1]['bonus']];
        $PRODGRID[$ng_id] = ['production' => ($ng_new['production'] ?? []) + [901 => null, 902 => null, 903 => null, 911 => null],
            'storage' => [901 => null, 902 => null, 903 => null]];
        if (($ng_new['class'] ?? '') === 'npc')
        {
            $PRICELIST[$ng_id] = ['consumption' => 1, 'consumption2' => 1, 'speed' => $ng_new['speed'], 'speed2' => $ng_new['speed'],
                'capacity' => $ng_new['capacity'], 'tech' => 1] + $PRICELIST[$ng_id];
            $COMBATCAPS[$ng_id] = ['attack' => $ng_new['attack'], 'shield' => $ng_new['shield'], 'sd' => $ng_new['sd'] ?? []];
            foreach ($ng_new['sd_by'] ?? [] as $ng_type => $ng_shots)
            {
                $COMBATCAPS[$ng_type]['sd'][$ng_id] = $ng_shots;
            }
            $RESLIST['npc'][] = $ng_id;
            continue;
        }
        $RESLIST[($ng_new['class'] ?? '') === 'tech' ? 'tech' : 'build'][] = $ng_id;
        foreach ($ng_new['on'] ?? [] as $ng_type)
        {
            $RESLIST['allow'][$ng_type][] = $ng_id;
        }
        if (!empty($ng_new['production']))
        {
            $RESLIST['prod'][] = $ng_id;
        }
        if (!empty($ng_new['require']))
        {
            $REQUIREMENTS[$ng_id] = $ng_new['require'];
        }
    }
}
// after all others, so that a copy knows every rapid fire
foreach ($RESLIST['copy'] as $ng_id => $ng_type)
{
    $PRICELIST[$ng_id] = ['premium' => true] + $PRICELIST[$ng_type];
    $PRODGRID[$ng_id] = $PRODGRID[$ng_type];
    $COMBATCAPS[$ng_id] = $COMBATCAPS[$ng_type];
    foreach ($ng_copies[$ng_id]['mod'] ?? [] as $ng_new => $ng_shots)
    {
        foreach (in_array($ng_new, ['attack', 'shield'], true) ? [$ng_new] : [$ng_new, $ng_new.'2'] as $ng_new)
        {
            if (isset($COMBATCAPS[$ng_id][$ng_new]))
            {
                $COMBATCAPS[$ng_id][$ng_new] = round($COMBATCAPS[$ng_id][$ng_new] * $ng_shots);
            }
            elseif (isset($PRICELIST[$ng_id][$ng_new]))
            {
                $PRICELIST[$ng_id][$ng_new] = round($PRICELIST[$ng_id][$ng_new] * $ng_shots);
            }
        }
    }
    $RESLIST[empty($ng_copies[$ng_id]['npc']) ? 'fleet' : 'npc'][] = $ng_id;
}
if ($RESLIST['copy'] !== [])
{
    foreach ($COMBATCAPS as $ng_id => $ng_new)
    {
        foreach ($RESLIST['copy'] as $ng_shots => $ng_type)
        {
            if (!empty($ng_new['sd'][$ng_type]))
            {
                $COMBATCAPS[$ng_id]['sd'][$ng_shots] = $ng_new['sd'][$ng_type];
            }
        }
    }
}
unset($ng_list, $ng_id, $ng_new, $ng_type, $ng_shots, $ng_copies);
