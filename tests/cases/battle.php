<?php

// Attacks: who wins, what is taken, what is left

[$ann, $home] = World::player('Ann', 1, 10, 4);
[$bob, $target] = World::player('Bob', 1, 20, 4);
World::noBasicIncome();
$none = ['metal_mine' => 0, 'crystal_mine' => 0, 'deuterium_synthesizer' => 0];
$debris = static fn (): array => [(float) World::planet($target)['debris_metal'], (float) World::planet($target)['debris_crystal']];

// a strong attacker against ten light fighters
World::set('PLANETS', $home, $none + ['cruiser' => 100, 'metal' => 0, 'crystal' => 0, 'deuterium' => 0]);
World::set('PLANETS', $target, $none + ['light_hunter' => 10, 'metal' => 10000, 'crystal' => 6000, 'deuterium' => 2000]);
[$id, $time] = World::send($ann, $home, $target, 1, [206 => 100]);
World::wait($time);
$fleet = World::fleet($id);
$planet = World::planet($target);
Check::same('the cruisers win and lose nothing', 100, (int) $fleet['fleet_amount']);
Check::same('the light fighters are gone', 0, (int) $planet['light_hunter']);
Check::near('30 percent of their metal floats as debris', 10 * 3000 * 0.3, $debris()[0], 0);
Check::near('and 30 percent of their crystal', 10 * 1000 * 0.3, $debris()[1], 0);
foreach (['metal' => 10000, 'crystal' => 6000, 'deuterium' => 2000] as $what => $amount)
{
    Check::near('half of the '.$what.' is taken', $amount / 2, (float) $fleet['fleet_resource_'.$what], 1);
    Check::near('no '.$what.' is lost or made', $amount, $fleet['fleet_resource_'.$what] + $planet[$what], 0.01);
}
World::arrivals();
Check::near('the same attack does not take twice', (float) $planet['metal'], (float) World::planet($target)['metal'], 0);
World::wait($time);
Check::same('all cruisers come home', 100, (int) World::planet($home)['cruiser']);
Check::near('with what they took', 5000, (float) World::planet($home)['metal'], 1);

// five small cargo ships can carry 25,000 of 1,000,000
World::set('PLANETS', $home, ['cruiser' => 0, 'small_cargo' => 5, 'metal' => 0, 'crystal' => 0, 'deuterium' => 0]);
World::set('PLANETS', $target, ['metal' => 1000000, 'crystal' => 1000000, 'deuterium' => 1000000, 'debris_metal' => 0, 'debris_crystal' => 0]);
[$id, $time] = World::send($ann, $home, $target, 1, [202 => 5]);
World::wait($time);
$fleet = World::fleet($id);
Check::near('the hold is full and not fuller', 25000, $fleet['fleet_resource_metal'] + $fleet['fleet_resource_crystal'] + $fleet['fleet_resource_deuterium'], 3);
World::wait($time);

// one light fighter against a wall
World::set('PLANETS', $home, ['light_hunter' => 1]);
World::set('PLANETS', $target, ['rocket_launcher' => 500, 'metal' => 5000, 'crystal' => 5000, 'deuterium' => 5000, 'debris_metal' => 0, 'debris_crystal' => 0]);
[$id, $time] = World::send($ann, $home, $target, 1, [204 => 1]);
World::wait($time);
Check::same('the attacker is destroyed', [], World::fleet($id));
Check::same('and leaves no event behind', 0, World::count('FLEETS_EVENT'));
Check::near('the defender keeps everything', 5000, (float) World::planet($target)['metal'], 0);
Check::same('all rocket launchers still stand', 500, (int) World::planet($target)['rocket_launcher']);
Check::near('the wreck is debris', 900, $debris()[0], 0);

Check::same('every battle has one report', 3, World::count('RW'));
Check::yes('the defender was told', World::count('MESSAGES', 'message_owner = :u AND message_type = 3', [':u' => $bob]) >= 3);

// technology decides between equals
$fight = static function (int $attack, int $defend) use ($ann, $bob): array {
    require_once 'includes/classes/missions/functions/calculateAttack.php';
    $side = static fn (int $user, int $tech): array => [['player' => ['military_tech' => $tech, 'defence_tech' => $tech, 'shield_tech' => $tech] + World::user($user), 'fleetDetail' => ['fleet_start_galaxy' => 1, 'fleet_start_system' => 1, 'fleet_start_planet' => 1, 'fleet_start_type' => 1], 'unit' => [204 => 200]]];
    $a = $side($ann, $attack);
    $d = $side($bob, $defend);
    $result = calculateAttack($a, $d, 30, 0);

    return [$result['won'], array_sum($a[0]['unit']), array_sum($d[0]['unit'])];
};
[$won, $left, $gone] = $fight(10, 0);
Check::same('with better weapons the attacker wins', ['a', 0], [$won, (int) $gone]);
Check::yes('and keeps ships', $left > 0);
Check::same('with better weapons the defender wins', 'r', $fight(0, 10)[0]);
