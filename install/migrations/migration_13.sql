-- Room for a version such as "2.0.0 Beta".
ALTER TABLE `%PREFIX%config` MODIFY `version` VARCHAR(32) NOT NULL DEFAULT '2.0.0 Beta';
UPDATE `%PREFIX%config` SET `version` = '2.0.0 Beta';
-- Imprint (Impressum): operator name, person responsible for content, register entry and VAT id; longer address and notice.
ALTER TABLE `%PREFIX%config` ADD COLUMN `disclaimer_name` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%config` ADD COLUMN `disclaimer_responsible` VARCHAR(512) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%config` ADD COLUMN `disclaimer_register` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%config` ADD COLUMN `disclaimer_vat` VARCHAR(64) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%config` MODIFY `disclaimer_address` VARCHAR(512) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%config` MODIFY `disclaimer_notice` TEXT NOT NULL;
-- Self-hosted statistics without cookies: page views and daily unique visitors (salted hash, salt dropped after a day), referrers, daily active players.
CREATE TABLE IF NOT EXISTS `%PREFIX%stats_visits` (`day` DATE NOT NULL, `page` VARCHAR(24) NOT NULL, `views` INT UNSIGNED NOT NULL DEFAULT 0, `uniques` INT UNSIGNED NOT NULL DEFAULT 0, `mobile` INT UNSIGNED NOT NULL DEFAULT 0, PRIMARY KEY (`day`, `page`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%stats_seen` (`day` DATE NOT NULL, `hash` BINARY(16) NOT NULL, PRIMARY KEY (`day`, `hash`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%stats_salt` (`day` DATE NOT NULL, `salt` BINARY(16) NOT NULL, PRIMARY KEY (`day`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%stats_referrers` (`day` DATE NOT NULL, `host` VARCHAR(100) NOT NULL, `views` INT UNSIGNED NOT NULL DEFAULT 0, PRIMARY KEY (`day`, `host`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%stats_active` (`day` DATE NOT NULL, `universe` TINYINT UNSIGNED NOT NULL, `user_id` INT UNSIGNED NOT NULL, `hits` SMALLINT UNSIGNED NOT NULL DEFAULT 0, PRIMARY KEY (`day`, `universe`, `user_id`), KEY `user` (`user_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Key colour of the login and start pages ('' = the one of the universe).
ALTER TABLE `%PREFIX%config` ADD COLUMN `login_theme_color` VARCHAR(7) NOT NULL DEFAULT '';
-- Live 3D space with the main planet becomes the default background.
ALTER TABLE `%PREFIX%config` MODIFY `theme_background` VARCHAR(255) NOT NULL DEFAULT 'space3d';
UPDATE `%PREFIX%config` SET `theme_background` = 'space3d' WHERE `theme_background` = '';
-- Planet relocation: time of the last move (in the install, missing in old databases).
ALTER TABLE `%PREFIX%planets` ADD COLUMN `last_relocate` int(11) NOT NULL DEFAULT '0';
