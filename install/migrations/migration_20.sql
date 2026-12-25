-- Areas of the game a player was shown when they opened (NULL = not looked at yet)
ALTER TABLE `%PREFIX%users` ADD `areas_seen` VARCHAR(255) NULL DEFAULT NULL AFTER `onboarding`;
