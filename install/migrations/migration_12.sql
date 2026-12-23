-- Daily login bonus: dark matter once per day, growing with a login streak.
ALTER TABLE `%PREFIX%config` ADD COLUMN `daily_bonus_dm` INT UNSIGNED NOT NULL DEFAULT 500;
ALTER TABLE `%PREFIX%config` ADD COLUMN `daily_bonus_streak_dm` INT UNSIGNED NOT NULL DEFAULT 100;
ALTER TABLE `%PREFIX%config` ADD COLUMN `daily_bonus_streak_max` TINYINT UNSIGNED NOT NULL DEFAULT 7;
ALTER TABLE `%PREFIX%users` ADD COLUMN `daily_bonus_day` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `%PREFIX%users` ADD COLUMN `daily_bonus_streak` TINYINT UNSIGNED NOT NULL DEFAULT 0;
UPDATE `%PREFIX%config` SET `darkmatter_start` = 5000 WHERE `darkmatter_start` = 0;
