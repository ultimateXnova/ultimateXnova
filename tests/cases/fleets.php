<?php

// Flights: how long they take, what they carry, and that nothing gets lost or appears twice on the way

[$ann, $home] = World::player('Ann', 1, 10, 4);
[$bob, $target] = World::player('Bob', 1, 20, 4);
World::noBasicIncome();
$stock = ['metal' => 9000, 'crystal' => 8000, 'deuterium' => 7000, 'metal_mine' => 0, 'crystal_mine' => 0, 'deuterium_synthesizer' => 0];
World::set('PLANETS', $home, $stock + ['small_cargo' => 5, 'colony_ship' => 1, 'recycler' => 2, 'espionage_probe' => 3]);
World::set('PLANETS', $target, $stock);
$sum = static fn (): float => World::planet($home)['metal'] + World::planet($target)['metal'] + (float) Database::get()->selectSingle('SELECT COALESCE(SUM(fleet_resource_metal), 0) AS m FROM %%FLEETS%%;', [], 'm');

Check::same('10 systems apart: 2700 + 10 * 95', 3650, FleetFunctions::GetTargetDistance([1, 10, 4], [1, 20, 4]));
Check::same('3 planets apart: 1000 + 3 * 5', 1015, FleetFunctions::GetTargetDistance([1, 10, 4], [1, 10, 7]));
Check::same('2 galaxies apart: 2 * 20000', 40000, FleetFunctions::GetTargetDistance([1, 10, 4], [3, 10, 4]));
Check::same('the slowest ship sets the speed', 2000, FleetFunctions::GetFleetMaxSpeed([204 => 5, 209 => 1], World::user($ann)));
$fast = World::user($ann);
$fast['combustion_tech'] = 5;
Check::same('combustion drive 5 makes light fighters 50 percent faster', 18750, FleetFunctions::GetFleetMaxSpeed([204 => 1], $fast));

// transport
[$id, $time] = World::send($ann, $home, $target, 3, [202 => 3], [901 => 4000, 902 => 500]);
Check::near('light cargo ships need 10 + 3500 * sqrt(36500 / 5000) seconds', 9466, $time);
Check::same('the ships have left the planet', 2, (int) World::planet($home)['small_cargo']);
Check::near('the metal is on board', 5000, (float) World::planet($home)['metal'], 0);
World::wait($time - 1);
Check::near('one second before the arrival nothing has come', 9000, (float) World::planet($target)['metal'], 0);
World::wait(1);
Check::near('then the target has the metal', 13000, (float) World::planet($target)['metal'], 0);
Check::near('and the crystal', 8500, (float) World::planet($target)['crystal'], 0);
Check::same('the ships are on their way back', 1, (int) World::fleet($id)['fleet_mess']);
World::arrivals();
Check::near('a second page view unloads nothing more', 13000, (float) World::planet($target)['metal'], 0);
World::wait($time);
Check::same('all ships are home again', 5, (int) World::planet($home)['small_cargo']);
Check::same('the flight is over', [], World::fleet($id));
Check::same('and has no event left', 0, World::count('FLEETS_EVENT'));
Check::near('no metal was lost or made', 18000, $sum(), 0);
Check::yes('both got a message', World::count('MESSAGES', 'message_owner = :u', [':u' => $ann]) > 0 && World::count('MESSAGES', 'message_owner = :u', [':u' => $bob]) > 0);

// calling back
[$id, $time] = World::send($ann, $home, $target, 3, [202 => 1], [901 => 1000]);
World::wait(100);
Check::yes('others cannot call the fleet back', !FleetFunctions::SendFleetBack(World::user($bob), $id));
Check::yes('its owner can', FleetFunctions::SendFleetBack(World::user($ann), $id));
require_once 'includes/classes/FlyingFleetsTable.php';
$shown = static function (int $id) use ($ann, $home): array {
    $table = new FlyingFleetsTable();
    $table->setUser($ann);
    $table->setPlanet($home);

    return array_values(array_filter($table->renderTable(), static fn (array $e): bool => $e['id'] === $id));
};
$fleet = World::fleet($id);
Check::same('a fleet called back is shown once, on its way home', [1, true], [$shown($id)[0]['state'] ?? null, $shown($id)[0]['turned'] ?? null]);
Check::same('until the time it is really back', (int) $fleet['fleet_end_time'] - TIMESTAMP, (int) ($shown($id)[0]['resttime'] ?? 0));
Check::same('it needs as long as it has flown', 100, (int) World::fleet($id)['fleet_end_time'] - TIMESTAMP);
World::wait(100);
Check::same('the ship is back', 5, (int) World::planet($home)['small_cargo']);
Check::near('with its metal', 18000, $sum(), 0);
Check::near('and the target got nothing', 13000, (float) World::planet($target)['metal'], 0);

// spying
[, $time] = World::send($ann, $home, $target, 6, [210 => 3]);
$messages = World::count('MESSAGES', 'message_owner = :u', [':u' => $ann]);
World::wait($time);
Check::yes('espionage probes send a report', World::count('MESSAGES', 'message_owner = :u', [':u' => $ann]) > $messages);

// recycling
World::set('PLANETS', $target, ['debris_metal' => 30000, 'debris_crystal' => 5000]);
[, $time] = World::send($ann, $home, $target, 8, [209 => 1]);
World::wait($time);
$left = World::planet($target);
Check::near('one recycler takes 20,000 of the debris', 15000, $left['debris_metal'] + $left['debris_crystal']);
$before = (float) World::planet($home)['metal'] + (float) World::planet($home)['crystal'];
World::wait($time);
Check::near('and brings it home', $before + 20000, World::planet($home)['metal'] + World::planet($home)['crystal']);

// a new colony
World::set('USERS', $ann, ['expedition_tech' => 3]);
[, $time] = World::send($ann, $home, 0, 7, [208 => 1], [901 => 100], ['galaxy' => 1, 'system' => 12, 'planet' => 8]);
World::wait($time);
$colony = Database::get()->selectSingle('SELECT * FROM %%PLANETS%% WHERE galaxy = 1 AND `system` = 12 AND planet = 8;');
Check::same('the colony belongs to its founder', $ann, (int) ($colony['id_owner'] ?? 0));
Check::same('the colony ship is used up', 0, (int) World::planet($home)['colony_ship']);
