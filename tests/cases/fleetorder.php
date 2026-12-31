<?php

// The order to send ships: what is allowed, what is refused and why

[$ann, $home] = World::player('Ann', 1, 10, 4);
[$bob, $target] = World::player('Bob', 1, 20, 4);
World::noBasicIncome();
$config = Config::get(1);
$config->noob_protection = 0;
$config->save();
$db = Database::get();
$R = $GLOBALS['RESOURCE'];
$stock = ['metal' => 9000, 'crystal' => 8000, 'deuterium' => 70000, 'metal_mine' => 0, 'crystal_mine' => 0, 'deuterium_synthesizer' => 0];
World::set('PLANETS', $home, $stock + ['small_cargo' => 50, 'light_hunter' => 40, 'colony_ship' => 1, 'recycler' => 2, 'espionage_probe' => 9, 'solar_satellite' => 7]);
World::set('USERS', $ann, [$R[108] => 10, $R[124] => 9]);

// a second planet of the same player
$copy = World::planet($home);
unset($copy['id']);
$copy = ['name' => 'Colony', 'system' => 11] + $copy;
$fields = array_keys($copy);
$db->insert('INSERT INTO %%PLANETS%% (`'.implode('`,`', $fields).'`) VALUES ('.implode(',', array_map(static fn (int $i): string => ':v'.$i.'v', array_keys($fields))).');',
    array_combine(array_map(static fn (int $i): string => ':v'.$i.'v', array_keys($fields)), array_values($copy)));
$colony = (int) $db->selectSingle("SELECT id FROM %%PLANETS%% WHERE name = 'Colony';", [], 'id');

$texts = static fn (string $key): string => $GLOBALS['LNG'][$key];
$order = static function (array $order) use ($ann, $home): FleetOrder {
    World::visit($ann, $home);

    return new FleetOrder($order + ['galaxy' => 1, 'system' => 20, 'planet' => 4, 'type' => 1, 'ships' => []]);
};
$why = static function (array $values) use ($order): string {
    try
    {
        $order($values)->check();
    }
    catch (FleetOrderError $e)
    {
        return $e->getMessage();
    }

    return '';
};
$own = ['system' => 11];

Check::same('attack another player', '', $why(['mission' => 1, 'ships' => [204 => 5]]));
Check::same('the target alone can be looked at', '', $why(['mission' => 1]));
Check::same('not the own planet', $texts('fg_own'), $why($own + ['mission' => 1, 'ships' => [204 => 5]]));
Check::same('not the planet the ships stand on', $texts('fl_error_same_planet'), $why(['system' => 10, 'mission' => 4]));
Check::same('nobody lives there', $texts('fl_no_target'), $why(['planet' => 9, 'mission' => 1]));
Check::same('there is no such galaxy', $texts('fl_invalid_target'), $why(['galaxy' => 99, 'mission' => 1]));
Check::same('there is no moon', $texts('fl_error_no_moon'), $why(['type' => 3, 'mission' => 1]));
Check::same('there is no debris', $texts('fl_error_empty_derbis'), $why(['mission' => 8, 'ships' => [209 => 1]]));
Check::same('no more ships than there are', $texts('fl_not_all_ship_avalible'), $why(['mission' => 1, 'ships' => [204 => 41]]));
Check::same('satellites do not fly', $texts('fg_pick'), $why(['mission' => 1, 'ships' => [212 => 5]]));
Check::same('station only at own planets', $texts('fl_deploy_only_your_planets'), $why(['mission' => 4, 'ships' => [202 => 5]]));
Check::same('hold only at friends', $texts('fl_no_same_alliance'), $why(['mission' => 5, 'ships' => [204 => 5]]));
Check::same('spying needs a probe', sprintf($texts('fg_need'), $GLOBALS['LNG']['tech'][210]), $why(['mission' => 6, 'ships' => [202 => 5]]));
Check::same('and nothing else beside it', sprintf($texts('fg_only'), $GLOBALS['LNG']['tech'][210]), $why(['mission' => 6, 'ships' => [202 => 5, 210 => 1]]));
Check::same('probes can spy', '', $why(['mission' => 6, 'ships' => [210 => 2]]));
Check::same('an empty transport stays at home', $texts('fl_no_noresource'), $why($own + ['mission' => 3, 'ships' => [202 => 5]]));
Check::same('the load has to fit in', $texts('fl_not_enough_space'), $why($own + ['mission' => 3, 'ships' => [202 => 1], 'cargo' => [901 => 9000]]));
Check::same('a colony needs a free place', $texts('fl_target_exists'), $why(['mission' => 7, 'ships' => [208 => 1]]));
Check::same('a free place can be settled', '', $why(['planet' => 6, 'mission' => 7, 'ships' => [208 => 1]]));

// only the missions that fit the coordinates are offered
$fit = static function (array $at, array $locks = []) use ($ann, $home): array {
    World::visit($ann, $home);
    $found = FleetOrder::fitting($at, $locks + array_fill_keys(array_keys(FleetOrder::GOALS), ''));
    sort($found['goals']);

    return $found;
};
Check::same('own planet: transport and station', [3, 4], $fit([1, 11, 4, 1])['goals']);
Check::same('another player who is no friend: attack, transport, spy, transfer', [1, 3, 6, 17], $fit([1, 20, 4, 1])['goals']);
Check::same('a free place: settle', [7], $fit([1, 20, 6, 1])['goals']);
Check::same('behind the last planet: expedition', [15], $fit([1, 10, (int) $config->max_planets + 1, 1])['goals']);
Check::same('and trading', [16], $fit([1, 10, (int) $config->max_planets + 2, 1])['goals']);
Check::same('the planet the ships stand on: nothing', [], $fit([1, 10, 4, 1])['goals']);
Check::same('no such place: nothing', [], $fit([1, 9999, 4, 1])['goals']);
$found = $fit([1, 20, 6, 1], [7 => 'no colony ship']);
Check::same('without a colony ship nothing is left, but the reason', [[], 'no colony ship'], [$found['goals'], $found['no'][7]]);
World::set('PLANETS', $target, ['debris_metal' => 500]);
Check::same('debris can be collected there too', [1, 3, 6, 8, 17], $fit([1, 20, 4, 1])['goals']);
World::set('PLANETS', $home, ['debris_metal' => 500]);
Check::same('also above the own planet', [8], $fit([1, 10, 4, 1])['goals']);
World::set('PLANETS', $home, ['debris_metal' => 0]);
World::set('PLANETS', $target, ['debris_metal' => 0]);
Check::same('a moon that is not there means the planet', 1, $fit([1, 20, 4, 3])['type']);

// sending: ships, load and fuel leave the planet once
$sent = $order($own + ['mission' => 4, 'ships' => [202 => 5], 'cargo' => [901 => 4000]])->send();
Check::same('one fleet is under way to the own planet', [1, 1, '1:11:4'], [$sent['fleets'], World::count('FLEETS', 'fleet_mission = 4 AND fleet_end_id = :id', [':id' => $colony]), $sent['at']]);
Check::same('five ships fewer', 45, (int) World::planet($home)['small_cargo']);
Check::near('4000 metal fewer', 5000, (float) $GLOBALS['PLANET']['metal'], 0);
Check::yes('and the fuel', $GLOBALS['PLANET']['deuterium'] < 70000);
World::set('PLANETS', $home, ['metal' => $GLOBALS['PLANET']['metal'], 'deuterium' => $GLOBALS['PLANET']['deuterium']]);
World::wait($sent['arrive'] - TIMESTAMP);
Check::near('the metal arrives', 13000, (float) World::planet($colony)['metal'], 0);
Check::same('and the ships stay', 55, (int) World::planet($colony)['small_cargo']);

// expeditions: one, or several ten seconds apart that share the ships
$sent = $order(['mission' => 15, 'ships' => [202 => 45], 'stay' => 1, 'fleets' => 3])->send();
$list = $db->select('SELECT fleet_start_time AS t, fleet_amount AS n, fleet_end_planet AS p FROM %%FLEETS%% WHERE fleet_mission = 15 ORDER BY fleet_id;');
Check::same('three expeditions of 15 ships', [15, 15, 15], array_map(intval(...), array_column($list, 'n')));
Check::same('ten seconds apart', [10, 10], [$list[1]['t'] - $list[0]['t'], $list[2]['t'] - $list[1]['t']]);
Check::same('into the space behind the last planet', (int) $config->max_planets + 1, (int) $list[0]['p']);
Check::same('then all places for expeditions are taken', $texts('fl_no_expedition_slot'), $why(['mission' => 15, 'ships' => [204 => 5]]));

// the search for dark matter has its own ship, its own limit and a time to stay
World::set('PLANETS', $home, [$R[220] => 3]);
Check::same('and a moon', $texts('fl_error_no_moon'), $why($own + ['mission' => 11, 'ships' => [220 => 1]]));
World::set('PLANETS', $colony, ['planet_type' => 3]);
Check::same('the search needs a collector', sprintf($texts('fg_need'), $GLOBALS['LNG']['tech'][220]), $why(['mission' => 11, 'type' => 3, 'ships' => [204 => 5]] + $own));
$sent = $order($own + ['type' => 3, 'mission' => 11, 'ships' => [220 => 1], 'stay' => 1])->send();
Check::same('a collector leaves', 1, World::count('FLEETS', 'fleet_mission = 11'));

// the protection of beginners
$config->noob_protection = 1;
$config->noob_protection_max_points = 5000;
$config->noob_protection_multiplier = 5;
$config->save();
foreach ([$ann => 90000, $bob => 100] as $id => $points)
{
    $db->delete('DELETE FROM %%USER_POINTS%% WHERE id_owner = :id;', [':id' => $id]);
    $db->insert('INSERT INTO %%USER_POINTS%% SET id_owner = :id, universe = 1, total_points = :points;', [':id' => $id, ':points' => $points]);
}
Check::same('a beginner cannot be attacked', $texts('fl_player_is_noob'), $why(['mission' => 1, 'ships' => [204 => 5]]));
Check::same('but can get a transport', '', $why(['mission' => 3, 'ships' => [204 => 40], 'cargo' => [901 => 10]]));
$config->noob_protection = 0;
$config->save();
World::set('USERS', $bob, ['vacation_mode' => 1]);
Check::same('and nobody on holiday', $texts('fl_in_vacation_player'), $why(['mission' => 1, 'ships' => [204 => 5]]));
