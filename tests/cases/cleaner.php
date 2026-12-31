<?php

// The cleaner removes old things; 0 days means never

[$away, ] = World::player('Away', 1, 20, 4);
[$here, ] = World::player('Here', 1, 21, 4);
World::set('USERS', $away, ['onlinetime' => TIMESTAMP - 100 * 86400]);
World::set('USERS', $here, ['onlinetime' => TIMESTAMP - 86400]);
$there = static fn (int $id): int => World::count('USERS', 'id = :id', [':id' => $id]);

require_once 'includes/classes/cronjob/CleanerCronjob.class.php';
$config = Config::get(ROOT_UNI);
$config->del_user_automatic = 0;
$config->del_oldstuff = 0;
(new CleanerCronjob())->run();
Check::same('with 0 days nobody is removed', [1, 1], [$there($away), $there($here)]);

$config->del_user_automatic = 200;
(new CleanerCronjob())->run();
Check::same('100 days away are fewer than 200', [1, 1], [$there($away), $there($here)]);

$config->del_user_automatic = 50;
World::set('USERS', $away, ['authlevel' => AUTH_ADM]);
(new CleanerCronjob())->run();
Check::same('an admin stays', 1, $there($away));

World::set('USERS', $away, ['authlevel' => AUTH_USR]);
(new CleanerCronjob())->run();
Check::same('after 50 days only the player who was away is removed', [0, 1], [$there($away), $there($here)]);
