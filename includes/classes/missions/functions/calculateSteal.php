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

function calculateSteal(
    array $attack_fleets,
    array $defender_planet,
    bool $simulate = false
): array {
    // See: http://www.owiki.de/Beute
    global $PRICELIST, $RESOURCE;

    $metal = 901;
    $crystal = 902;
    $deu = 903;

    $sort_fleets = [];
    $capacity = 0;

    $steal_res = [
        $metal   => 0,
        $crystal => 0,
        $deu     => 0,
    ];

    foreach ($attack_fleets as $fleet_id => $attacker)
    {
        $sort_fleets[$fleet_id] = 0;

        foreach ($attacker['unit'] as $element => $amount)
        {
            $sort_fleets[$fleet_id] += $PRICELIST[$element]['capacity'] * $amount;
        }

        $sort_fleets[$fleet_id] *= (1 + $attacker['player']['factor']['ShipStorage']);

        $sort_fleets[$fleet_id] -= $attacker['fleetDetail']['fleet_resource_metal'];
        $sort_fleets[$fleet_id] -= $attacker['fleetDetail']['fleet_resource_crystal'];
        $sort_fleets[$fleet_id] -= $attacker['fleetDetail']['fleet_resource_deuterium'];
        $capacity += $sort_fleets[$fleet_id];
    }

    $all_capacity = $capacity;
    if ($all_capacity <= 0)
    {
        return $steal_res;
    }

    // half of everything, less where the defender protects it (deep bunker), more where nothing is protected
    $share = 0.5;
    foreach (Modules::fire('loot.share', $defender_planet, $attack_fleets) as $factor)
    {
        $share *= max(0, (float) $factor);
    }
    $share = min(1, $share);

    // Step 1
    $steal_res[$metal] = min($capacity / 3, $defender_planet[$RESOURCE[$metal]] * $share);
    $capacity -= $steal_res[$metal];

    // Step 2
    $steal_res[$crystal] = min($capacity / 2, $defender_planet[$RESOURCE[$crystal]] * $share);
    $capacity -= $steal_res[$crystal];

    // Step 3
    $steal_res[$deu] = min($capacity, $defender_planet[$RESOURCE[$deu]] * $share);
    $capacity -= $steal_res[$deu];

    // Step 4
    $old_metal_booty = $steal_res[$metal];
    $steal_res[$metal] += min($capacity / 2, $defender_planet[$RESOURCE[$metal]] * $share - $steal_res[$metal]);
    $capacity -= $steal_res[$metal] - $old_metal_booty;

    // Step 5
    $steal_res[$crystal] += min($capacity, $defender_planet[$RESOURCE[$crystal]] * $share - $steal_res[$crystal]);

    if ($simulate)
    {
        return $steal_res;
    }

    $db = Database::get();

    foreach ($sort_fleets as $fleet_id => $fleet_capacity)
    {
        $slot_factor = $fleet_capacity / $all_capacity;

        $sql = "UPDATE %%FLEETS%% SET
		`fleet_resource_metal` = `fleet_resource_metal` + '".($steal_res[$metal] * $slot_factor)."',
		`fleet_resource_crystal` = `fleet_resource_crystal` + '".($steal_res[$crystal] * $slot_factor)."',
		`fleet_resource_deuterium` = `fleet_resource_deuterium` + '".($steal_res[$deu] * $slot_factor)."'
		WHERE fleet_id = :fleet_id;";

        $db->update($sql, [
            ':fleet_id' => $fleet_id,
        ]);
    }

    return $steal_res;
}
