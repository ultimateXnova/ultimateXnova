<?php

// Construction, shipyard and research go on while nobody looks

[$user_id, $planet_id] = World::player('Builder', 1, 10, 4);
World::noBasicIncome();
$rich = ['metal' => 1000000, 'crystal' => 1000000, 'deuterium' => 1000000, 'metal_storage' => 15, 'crystal_storage' => 15, 'deuterium_tank' => 15];

// two buildings, one after the other: metal mine for 600 s, then solar plant
World::set('PLANETS', $planet_id, $rich + ['metal_mine' => 1, 'solar_plant' => 1, 'field_current' => 2,
    'b_building' => TIMESTAMP + 600, 'b_building_id' => serialize([[1, 2, 600, TIMESTAMP + 600, 'build'], [4, 2, 300, TIMESTAMP + 900, 'build']])]);
World::wait(599);
$planet = World::visit($user_id, $planet_id);
Check::same('one second before the end the mine is still level 1', 1, (int) $planet['metal_mine']);
World::wait(2);
$planet = World::visit($user_id, $planet_id);
Check::same('afterwards it is level 2', 2, (int) $planet['metal_mine']);
Check::same('and uses one more field', 3, (int) $planet['field_current']);
Check::same('the solar plant is next', 4, (int) unserialize($planet['b_building_id'])[0][0]);
Check::same('and not done yet', 1, (int) $planet['solar_plant']);
Check::near('it costs 75 * 1.5 metal when it begins', 1000000 - 112.5, (float) $planet['metal'], 40);
World::wait(86400);
$planet = World::visit($user_id, $planet_id);
Check::same('a day later the solar plant is level 2', 2, (int) $planet['solar_plant']);
Check::same('nothing is left in the queue', ['0', ''], [(string) $planet['b_building'], $planet['b_building_id']]);
World::visit($user_id, $planet_id);
Check::same('and it is not built twice', 2, (int) World::planet($planet_id)['solar_plant']);

// tearing down
World::set('PLANETS', $planet_id, ['b_building' => TIMESTAMP - 1, 'b_building_id' => serialize([[1, 1, 60, TIMESTAMP - 1, 'destroy']])]);
$planet = World::visit($user_id, $planet_id);
Check::same('tearing down takes one level away', 1, (int) $planet['metal_mine']);

// shipyard: 10 light fighters and then 3 rocket launchers
World::set('PLANETS', $planet_id, ['shipyard' => 2, 'light_hunter' => 0, 'rocket_launcher' => 0, 'b_shipyard' => 0, 'last_update' => TIMESTAMP]);
$planet = World::planet($planet_id);
if (array_key_exists('b_shipyard_id', $planet))
{
    $one = BuildFunctions::getBuildingTime(World::user($user_id), $planet, 204, null, false, 1);
    World::set('PLANETS', $planet_id, ['b_shipyard' => 0, 'b_shipyard_id' => serialize([[204, 10], [401, 3]])]);
    World::wait($one * 4 + 1);
    Check::same('after the time for four there are four light fighters', 4, (int) World::visit($user_id, $planet_id)['light_hunter']);
    World::wait(86400);
    $planet = World::visit($user_id, $planet_id);
    Check::same('in the end there are all ten', 10, (int) $planet['light_hunter']);
    Check::same('and three rocket launchers', 3, (int) $planet['rocket_launcher']);
    World::wait(86400);
    Check::same('and no more than ordered', 10, (int) World::visit($user_id, $planet_id)['light_hunter']);
}

// research
World::set('USERS', $user_id, ['laser_tech' => 2, 'b_tech' => TIMESTAMP + 1000, 'b_tech_id' => 120, 'b_tech_planet' => $planet_id, 'b_tech_queue' => serialize([[120, 3, 1000, TIMESTAMP + 1000, $planet_id]])]);
World::wait(500);
World::visit($user_id, $planet_id);
Check::same('research takes its time', 2, (int) World::user($user_id)['laser_tech']);
World::wait(501);
World::visit($user_id, $planet_id);
Check::same('then it is one level higher', 3, (int) World::user($user_id)['laser_tech']);
Check::same('and the laboratory is free', 0, (int) World::user($user_id)['b_tech_id']);
