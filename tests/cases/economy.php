<?php

// Prices, building times, production and storage. The numbers are worked out by hand from the rules, not with the code of the game

[$user_id, $planet_id] = World::player('Miner', 1, 10, 4);
$config = Config::get(1);
$user = World::user($user_id);
$planet = World::planet($planet_id);

// price = first price * factor ^ (level - 1)
Check::same('metal mine 1 costs 60 metal and 15 crystal', [901 => 60.0, 902 => 15.0], array_map('floatval', BuildFunctions::getElementPrice($user, $planet, 1, false, 1)));
$price = BuildFunctions::getElementPrice($user, $planet, 1, false, 10);
Check::near('metal mine 10 costs 60 * 1.5^9 metal', 2306.6, $price[901], 0.1);
Check::near('metal mine 10 costs 15 * 1.5^9 crystal', 576.7, $price[902], 0.1);
Check::same('robotics factory 3 costs four times the first one', [901 => 1600.0, 902 => 480.0, 903 => 800.0], array_map('floatval', BuildFunctions::getElementPrice($user, $planet, 14, false, 3)));
Check::same('7 light fighters cost seven times one', [901 => 21000.0, 902 => 7000.0], array_map('floatval', BuildFunctions::getElementPrice($user, $planet, 204, false, 7)));

// hours = (metal + crystal) / (2500 * (1 + robotics factory)) / 2 ^ nanite factory
$config->quick_start = 0;
Check::same('metal mine 1 takes 108 seconds', 108, BuildFunctions::getBuildingTime($user, $planet, 1, null, false, 1));
Check::same('robotics factory 2 makes it three times as fast', 36, BuildFunctions::getBuildingTime($user, ['robot_factory' => 2] + $planet, 1, null, false, 1));
Check::same('and nanite factory 1 twice as fast again', 18, BuildFunctions::getBuildingTime($user, ['robot_factory' => 2, 'nanite_factory' => 1] + $planet, 1, null, false, 1));
$config->quick_start = 1;
Check::same('with the quick start the first mine takes 15 percent', 16, BuildFunctions::getBuildingTime($user, $planet, 1, null, false, 1));
Check::near('the quick start is over at level 6', 60 * 1.25 * 1.5 ** 5 / 2500 * 3600, BuildFunctions::getBuildingTime($user, $planet, 1, null, false, 6));

Check::yes('60 metal and 15 crystal are enough for the first mine', BuildFunctions::isElementBuyable($user, ['metal' => 60, 'crystal' => 15, 'metal_mine' => 1] + $planet, 1, [901 => 60, 902 => 15]));
Check::yes('59 metal are not', !BuildFunctions::isElementBuyable($user, ['metal' => 59, 'crystal' => 15] + $planet, 1, [901 => 60, 902 => 15]));
Check::yes('a new planet cannot build cruisers', !BuildFunctions::isTechnologieAccessible($user, $planet, 206));

// production per hour = 30 * level * 1.1 ^ level, the mines need energy
World::noBasicIncome();
World::set('PLANETS', $planet_id, ['metal_mine' => 5, 'crystal_mine' => 0, 'deuterium_synthesizer' => 0, 'solar_plant' => 10, 'metal' => 100, 'crystal' => 70, 'deuterium' => 0, 'last_update' => TIMESTAMP - 7200]);
$planet = World::visit($user_id, $planet_id);
Check::near('metal mine 5 digs 241.6 metal an hour', 100 + 2 * 241.6, (float) $planet['metal']);
Check::near('nothing digs crystal', 70, (float) $planet['crystal']);
$before = (float) $planet['metal'];
Check::near('a second look at the same moment brings nothing more', $before, (float) World::visit($user_id, $planet_id)['metal'], 0);

// too little energy: metal mine 5 needs 80, solar plant 1 gives 22
World::set('PLANETS', $planet_id, ['solar_plant' => 1, 'metal' => 0, 'last_update' => TIMESTAMP - 3600]);
Check::near('without enough energy the mine works more slowly', 241.6 * 22 / 81, (float) World::visit($user_id, $planet_id)['metal'], 3);

// the storage without a building holds 10,000
World::set('PLANETS', $planet_id, ['solar_plant' => 10, 'metal_storage' => 0, 'metal' => 9900, 'last_update' => TIMESTAMP - 86400]);
$planet = World::visit($user_id, $planet_id);
Check::near('a full storage takes no more', 10000, (float) $planet['metal'], 0);
World::set('PLANETS', $planet_id, ['metal' => 25000, 'last_update' => TIMESTAMP - 3600]);
Check::near('what a transport brought on top stays', 25000, (float) World::visit($user_id, $planet_id)['metal'], 0);

World::set('PLANETS', $planet_id, ['metal' => 0, 'last_update' => TIMESTAMP - 3600]);
World::set('USERS', $user_id, ['vacation_mode' => 1]);
Check::near('nothing is produced on vacation', 0, (float) World::visit($user_id, $planet_id)['metal'], 0);
