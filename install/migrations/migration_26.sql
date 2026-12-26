-- First steps: a chain of goals with rewards for new players, and faster first levels of buildings and research
ALTER TABLE `%PREFIX%users` ADD `first_steps` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `onboarding`;
UPDATE `%PREFIX%users` SET `first_steps` = 255 WHERE `is_bot` = 1 OR `register_time` < UNIX_TIMESTAMP() - 14 * 86400;
ALTER TABLE `%PREFIX%config` ADD `first_steps` TINYINT(1) NOT NULL DEFAULT 1, ADD `quick_start` TINYINT(1) NOT NULL DEFAULT 1;
