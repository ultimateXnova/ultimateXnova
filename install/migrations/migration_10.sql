-- converts an ultimateXnova database (dbVersion 9)
-- to the merged schema (dbVersion 10). Make a full backup first.
-- Statements are separated by ';' + newline (see ShowDoUpgradePage).
RENAME TABLE `%PREFIX%aks` TO `%PREFIX%acs`;
ALTER TABLE `%PREFIX%acs` CHANGE `ankunft` `arrive_time` INT UNSIGNED DEFAULT NULL;
RENAME TABLE `%PREFIX%vars_requriements` TO `%PREFIX%vars_requirements`;
ALTER TABLE `%PREFIX%vars_requirements` CHANGE `elementID` `element_id` INT NOT NULL, CHANGE `requireID` `require_id` INT NOT NULL, CHANGE `requireLevel` `require_level` INT NOT NULL, DROP INDEX `elementID`, ADD KEY `element_id` (`element_id`), DROP INDEX `requireID`, ADD KEY `require_id` (`require_id`);
DROP TABLE IF EXISTS `%PREFIX%users_to_extauth`;

-- 2) negative values cannot be stored in the new UNSIGNED columns
UPDATE `%PREFIX%alliance` SET `ally_register_time` = 0 WHERE `ally_register_time` < 0;
UPDATE `%PREFIX%alliance_request` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%banned` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%banned` SET `longer` = 0 WHERE `longer` < 0;
UPDATE `%PREFIX%cronjobs` SET `nextTime` = 0 WHERE `nextTime` < 0;
UPDATE `%PREFIX%fleet_event` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%fleets` SET `fleet_start_time` = 0 WHERE `fleet_start_time` < 0;
UPDATE `%PREFIX%fleets` SET `fleet_end_time` = 0 WHERE `fleet_end_time` < 0;
UPDATE `%PREFIX%fleets` SET `start_time` = 0 WHERE `start_time` < 0;
UPDATE `%PREFIX%log_fleets` SET `fleet_start_time` = 0 WHERE `fleet_start_time` < 0;
UPDATE `%PREFIX%log_fleets` SET `fleet_end_time` = 0 WHERE `fleet_end_time` < 0;
UPDATE `%PREFIX%log_fleets` SET `fleet_end_stay` = 0 WHERE `fleet_end_stay` < 0;
UPDATE `%PREFIX%log_fleets` SET `start_time` = 0 WHERE `start_time` < 0;
UPDATE `%PREFIX%messages` SET `message_time` = 0 WHERE `message_time` < 0;
UPDATE `%PREFIX%news` SET `date` = 0 WHERE `date` < 0;
UPDATE `%PREFIX%notes` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%raports` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%remember_me` SET `id` = 0 WHERE `id` < 0;
UPDATE `%PREFIX%remember_me` SET `expiration_date` = 0 WHERE `expiration_date` < 0;
UPDATE `%PREFIX%remember_me` SET `user_id` = 0 WHERE `user_id` < 0;
UPDATE `%PREFIX%session` SET `lastonline` = 0 WHERE `lastonline` < 0;
UPDATE `%PREFIX%topkb` SET `time` = 0 WHERE `time` < 0;
UPDATE `%PREFIX%users` SET `urlaubs_until` = 0 WHERE `urlaubs_until` < 0;
UPDATE `%PREFIX%users` SET `register_time` = 0 WHERE `register_time` < 0;
UPDATE `%PREFIX%users` SET `ally_register_time` = 0 WHERE `ally_register_time` < 0;
UPDATE `%PREFIX%users` SET `uctime` = 0 WHERE `uctime` < 0;
UPDATE `%PREFIX%users_to_topkb` SET `uid` = 0 WHERE `uid` < 0;
UPDATE `%PREFIX%users_valid` SET `date` = 0 WHERE `date` < 0;

-- 3) column renames, type changes, new and dropped columns, index names
ALTER TABLE `%PREFIX%alliance`
  MODIFY `ally_register_time` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `%PREFIX%alliance_ranks`
  CHANGE `rankID` `rank_id` INT NOT NULL AUTO_INCREMENT,
  CHANGE `rankName` `rank_name` VARCHAR(32) NOT NULL,
  CHANGE `allianceID` `alliance_id` INT UNSIGNED NOT NULL,
  CHANGE `MEMBERLIST` `member_list` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ONLINESTATE` `online_state` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `TRANSFER` `transfer` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `SEEAPPLY` `see_apply` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `MANAGEAPPLY` `manage_apply` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ROUNDMAIL` `round_mail` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ADMIN` `admin` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `KICK` `kick` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `DIPLOMATIC` `diplomatic` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `RANKS` `ranks` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `MANAGEUSERS` `manage_users` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `EVENTS` `events` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  DROP INDEX `allianceID`,
  ADD KEY `alliance_id` (`alliance_id`,`rank_id`);
ALTER TABLE `%PREFIX%alliance_request`
  CHANGE `applyID` `apply_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CHANGE `userID` `user_id` INT UNSIGNED NOT NULL,
  CHANGE `allianceID` `alliance_id` INT UNSIGNED NOT NULL,
  MODIFY `time` INT UNSIGNED NOT NULL,
  DROP INDEX `allianceID`,
  ADD KEY `alliance_id` (`alliance_id`,`user_id`);
ALTER TABLE `%PREFIX%banned`
  MODIFY `time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `longer` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `%PREFIX%colony_settings`
  CHANGE `deuterium_mine_start` `deuterium_synthesizer_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `nano_factory_start` `nanite_factory_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `hangar_start` `shipyard_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `metal_store_start` `metal_storage_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `crystal_store_start` `crystal_storage_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `deuterium_store_start` `deuterium_tank_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `laboratory_start` `research_lab_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `silo_start` `missile_silo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `small_ship_cargo_start` `small_cargo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `big_ship_cargo_start` `big_cargo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `crusher_start` `cruiser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `colonizer_start` `colony_ship_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `spy_sonde_start` `espionage_probe_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `solar_satelit_start` `solar_satellite_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `destructor_start` `destroyer_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `dearth_star_start` `death_star_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `battleship_start` `battle_cruiser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `giga_recykler_start` `giga_recycler_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `misil_launcher_start` `rocket_launcher_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `small_laser_start` `light_laser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `big_laser_start` `heavy_laser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `gauss_canyon_start` `gauss_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ionic_canyon_start` `ion_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `buster_canyon_start` `plasma_turret_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `graviton_canyon_start` `graviton_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0;
-- older versions stored game_disable = 1 for an open game; from here on 1 means closed
UPDATE `%PREFIX%config` SET `game_disable` = IF(`game_disable` = 1, 0, 1);

ALTER TABLE `%PREFIX%config`
  CHANGE `VERSION` `version` VARCHAR(8) NOT NULL DEFAULT '1.8.git',
  CHANGE `halt_speed` `expedition_speed` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  CHANGE `Fleet_Cdr` `debris_percentage_fleet` TINYINT UNSIGNED NOT NULL DEFAULT 30,
  CHANGE `Defs_Cdr` `debris_percentage_defense` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `LastSettedGalaxyPos` `last_settled_galaxy_pos` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  CHANGE `LastSettedSystemPos` `last_settled_system_pos` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  CHANGE `LastSettedPlanetPos` `last_settled_planet_pos` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  CHANGE `noobprotection` `noob_protection` INT NOT NULL DEFAULT 1,
  CHANGE `noobprotectiontime` `noob_protection_max_points` INT NOT NULL DEFAULT 5000,
  CHANGE `noobprotectionmulti` `noob_protection_multiplier` INT NOT NULL DEFAULT 5,
  CHANGE `OverviewNewsFrame` `display_announcement_frame` TINYINT NOT NULL DEFAULT 1,
  CHANGE `OverviewNewsText` `announcement_text` TEXT NOT NULL,
  CHANGE `capaktiv` `google_recaptcha_active` TINYINT NOT NULL DEFAULT 0,
  CHANGE `cappublic` `google_recaptcha_public_key` VARCHAR(42) NOT NULL DEFAULT '',
  CHANGE `capprivate` `google_recaptcha_private_key` VARCHAR(42) NOT NULL DEFAULT '',
  CHANGE `planets_officier` `planets_officers` TINYINT NOT NULL DEFAULT 5,
  CHANGE `disclamerAddress` `disclaimer_address` TEXT NOT NULL,
  CHANGE `disclamerPhone` `disclaimer_phone` TEXT NOT NULL,
  CHANGE `disclamerMail` `disclaimer_mail` TEXT NOT NULL,
  CHANGE `disclamerNotice` `disclaimer_notice` TEXT NOT NULL,
  MODIFY `sql_revision` INT NOT NULL DEFAULT 0,
  MODIFY `uni_name` VARCHAR(30) NOT NULL DEFAULT 'uni_unnamed',
  MODIFY `game_name` VARCHAR(30) NOT NULL DEFAULT 'game_unnamed',
  MODIFY `game_disable` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `moduls` VARCHAR(1000) NOT NULL DEFAULT '',
  MODIFY `planets_tech` TINYINT NOT NULL DEFAULT 11,
  MODIFY `planets_per_tech` FLOAT NOT NULL DEFAULT 0.5,
  DROP `ts_modon`,
  DROP `ts_server`,
  DROP `ts_tcpport`,
  DROP `ts_udpport`,
  DROP `ts_timeout`,
  DROP `ts_version`,
  DROP `ts_cron_last`,
  DROP `ts_cron_interval`,
  DROP `ts_login`,
  DROP `ts_password`,
  DROP `fb_on`,
  DROP `fb_apikey`,
  DROP `fb_skey`,
  DROP `server_default_theme`,
  DROP `let_users_change_theme`,
  ADD `metal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  ADD `crystal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  ADD `deuterium_start` INT UNSIGNED NOT NULL DEFAULT 0,
  ADD `collect_mines_under_attack` BOOLEAN NOT NULL DEFAULT 0,
  ADD `collect_mine_time_minutes` INT UNSIGNED NOT NULL DEFAULT 30,
  ADD `user_max_shortcuts` TINYINT UNSIGNED NOT NULL DEFAULT 20;
ALTER TABLE `%PREFIX%cronjobs`
  MODIFY `nextTime` INT UNSIGNED DEFAULT NULL;
ALTER TABLE `%PREFIX%fleet_event`
  MODIFY `time` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%fleets`
  MODIFY `fleet_start_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `fleet_end_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `start_time` INT UNSIGNED DEFAULT NULL;
ALTER TABLE `%PREFIX%log_fleets`
  MODIFY `fleet_start_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `fleet_end_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `fleet_end_stay` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `start_time` INT UNSIGNED DEFAULT NULL;
ALTER TABLE `%PREFIX%lostpassword`
  CHANGE `userID` `user_id` INT UNSIGNED NOT NULL,
  CHANGE `hasChanged` `has_changed` TINYINT NOT NULL DEFAULT 0,
  CHANGE `fromIP` `from_ip` VARCHAR(40) NOT NULL,
  DROP INDEX `userID`,
  ADD UNIQUE KEY `user_id` (`user_id`,`key`,`time`,`has_changed`);
ALTER TABLE `%PREFIX%messages`
  MODIFY `message_time` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `%PREFIX%multi`
  CHANGE `multiID` `multi_id` INT NOT NULL AUTO_INCREMENT,
  CHANGE `userID` `user_id` INT NOT NULL,
  DROP INDEX `userID`,
  ADD KEY `user_id` (`user_id`);
ALTER TABLE `%PREFIX%news`
  MODIFY `date` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%notes`
  MODIFY `time` INT UNSIGNED DEFAULT NULL;
ALTER TABLE `%PREFIX%planets`
  CHANGE `destruyed` `destroyed` INT NOT NULL DEFAULT 0,
  CHANGE `b_hangar` `b_shipyard` INT NOT NULL DEFAULT 0,
  CHANGE `b_hangar_id` `b_shipyard_id` TEXT,
  CHANGE `b_hangar_plus` `b_shipyard_plus` INT NOT NULL DEFAULT 0,
  CHANGE `deuterium_sintetizer` `deuterium_synthesizer` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `nano_factory` `nanite_factory` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `hangar` `shipyard` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `metal_store` `metal_storage` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `crystal_store` `crystal_storage` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `deuterium_store` `deuterium_tank` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `laboratory` `research_lab` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `silo` `missile_silo` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `mondbasis` `lunar_base` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `sprungtor` `jump_gate` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `small_ship_cargo` `small_cargo` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `big_ship_cargo` `big_cargo` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `crusher` `cruiser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `colonizer` `colony_ship` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `spy_sonde` `espionage_probe` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `solar_satelit` `solar_satellite` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `destructor` `destroyer` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `dearth_star` `death_star` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `battleship` `battle_cruiser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `lune_noir` `black_moon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `giga_recykler` `giga_recycler` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `misil_launcher` `rocket_launcher` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `small_laser` `light_laser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `big_laser` `heavy_laser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `gauss_canyon` `gauss_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ionic_canyon` `ion_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `buster_canyon` `plasma_turret` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `graviton_canyon` `graviton_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `metal_mine_porcent` `metal_mine_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `crystal_mine_porcent` `crystal_mine_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `deuterium_sintetizer_porcent` `deuterium_synthesizer_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `solar_plant_porcent` `solar_plant_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `fusion_plant_porcent` `fusion_plant_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `solar_satelit_porcent` `solar_satellite_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  CHANGE `der_metal` `debris_metal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `der_crystal` `debris_crystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `id_luna` `id_moon` INT NOT NULL DEFAULT 0,
  ADD `version` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  DROP INDEX `id_luna`,
  DROP INDEX `destruyed`,
  ADD KEY `id_moon` (`id_moon`),
  ADD KEY `destroyed` (`destroyed`);
ALTER TABLE `%PREFIX%raports`
  MODIFY `time` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%records`
  CHANGE `userID` `user_id` INT UNSIGNED NOT NULL,
  CHANGE `elementID` `element_id` SMALLINT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%remember_me`
  MODIFY `id` INT UNSIGNED AUTO_INCREMENT,
  MODIFY `expiration_date` INT UNSIGNED NOT NULL,
  MODIFY `user_id` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%session`
  MODIFY `lastonline` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%shortcuts`
  CHANGE `shortcutID` `shortcut_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CHANGE `ownerID` `owner_id` INT UNSIGNED NOT NULL,
  DROP INDEX `ownerID`,
  ADD KEY `owner_id` (`owner_id`);
ALTER TABLE `%PREFIX%ticket`
  CHANGE `ticketID` `ticket_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CHANGE `ownerID` `owner_id` INT UNSIGNED NOT NULL,
  CHANGE `categoryID` `category_id` TINYINT UNSIGNED NOT NULL,
  DROP INDEX `ownerID`,
  ADD KEY `owner_id` (`owner_id`);
ALTER TABLE `%PREFIX%ticket_answer`
  CHANGE `answerID` `answer_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CHANGE `ownerID` `owner_id` INT UNSIGNED NOT NULL,
  CHANGE `ownerName` `owner_name` VARCHAR(32) NOT NULL,
  CHANGE `ticketID` `ticket_id` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%ticket_category`
  CHANGE `categoryID` `category_id` INT NOT NULL AUTO_INCREMENT;
ALTER TABLE `%PREFIX%topkb`
  MODIFY `time` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%users`
  CHANGE `urlaubs_modus` `vacation_mode` TINYINT NOT NULL DEFAULT 0,
  CHANGE `urlaubs_until` `vacation_until` INT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `db_deaktjava` `delete_mode` INT NOT NULL DEFAULT 0,
  CHANGE `defence_tech` `armor_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `ionic_tech` `ion_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `buster_tech` `plasma_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `rpg_geologue` `rpg_geologist` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CHANGE `rpg_amiral` `rpg_admiral` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_ingenieur` `rpg_engineer` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_technocrate` `rpg_technocrat` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_constructeur` `rpg_constructor` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_scientifique` `rpg_scientist` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_commandant` `rpg_commander` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_stockeur` `rpg_stocker` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_defenseur` `rpg_defender` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_destructeur` `rpg_destructor` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_raideur` `rpg_raider` TINYINT NOT NULL DEFAULT 0,
  CHANGE `rpg_empereur` `rpg_emperor` TINYINT NOT NULL DEFAULT 0,
  CHANGE `spyMessagesMode` `spy_message_mode` TINYINT NOT NULL DEFAULT 0,
  MODIFY `register_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `ally_register_time` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `uctime` INT UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `user_secret_question_answer` VARCHAR(255) NOT NULL DEFAULT '',
  DROP `dpath`,
  ADD `last_collect_mine_time` INT NOT NULL DEFAULT 0;
ALTER TABLE `%PREFIX%users_to_acs`
  CHANGE `userID` `user_id` INT UNSIGNED NOT NULL,
  CHANGE `acsID` `acs_id` INT UNSIGNED NOT NULL,
  DROP INDEX `userID`,
  DROP INDEX `acsID`,
  ADD KEY `user_id` (`user_id`),
  ADD KEY `acs_id` (`acs_id`);
ALTER TABLE `%PREFIX%users_to_topkb`
  MODIFY `uid` INT UNSIGNED NOT NULL;
ALTER TABLE `%PREFIX%users_valid`
  CHANGE `validationID` `validation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  CHANGE `userName` `username` VARCHAR(64) NOT NULL,
  CHANGE `validationKey` `validation_key` VARCHAR(32) NOT NULL,
  CHANGE `referralID` `referral_id` INT DEFAULT NULL,
  CHANGE `externalAuthUID` `external_auth_uid` VARCHAR(128) DEFAULT NULL,
  CHANGE `externalAuthMethod` `external_auth_method` VARCHAR(32) DEFAULT NULL,
  MODIFY `date` INT UNSIGNED NOT NULL,
  MODIFY `user_secret_question_answer` VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE `%PREFIX%vars`
  CHANGE `elementID` `element_id` SMALLINT UNSIGNED NOT NULL,
  CHANGE `onPlanetType` `on_planet_type` set('1','3') NOT NULL,
  CHANGE `onePerPlanet` `one_per_planet` TINYINT NOT NULL,
  CHANGE `maxLevel` `max_level` INT DEFAULT NULL,
  CHANGE `speedTech` `speed_tech` INT UNSIGNED DEFAULT NULL,
  CHANGE `speed2Tech` `speed2_tech` INT UNSIGNED DEFAULT NULL,
  CHANGE `speed2onLevel` `speed2_on_level` INT UNSIGNED DEFAULT NULL,
  CHANGE `speed3Tech` `speed3_tech` INT UNSIGNED DEFAULT NULL,
  CHANGE `speed3onLevel` `speed3_on_level` INT UNSIGNED DEFAULT NULL,
  CHANGE `timeBonus` `time_bonus` INT UNSIGNED DEFAULT NULL,
  CHANGE `bonusAttack` `bonus_attack` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusDefensive` `bonus_defensive` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusShield` `bonus_shield` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusBuildTime` `bonus_build_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusResearchTime` `bonus_research_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusShipTime` `bonus_ship_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusDefensiveTime` `bonus_defensive_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusResource` `bonus_resource` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusEnergy` `bonus_energy` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusResourceStorage` `bonus_resource_storage` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusShipStorage` `bonus_ship_storage` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusFlyTime` `bonus_fly_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusFleetSlots` `bonus_fleet_slots` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusPlanets` `bonus_planets` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusSpyPower` `bonus_spy_power` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusExpedition` `bonus_expedition` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusGateCoolTime` `bonus_gate_cool_time` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusMoreFound` `bonus_more_found` FLOAT NOT NULL DEFAULT 0.00,
  CHANGE `bonusAttackUnit` `bonus_attack_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusDefensiveUnit` `bonus_defensive_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusShieldUnit` `bonus_shield_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusBuildTimeUnit` `bonus_build_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusResearchTimeUnit` `bonus_research_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusShipTimeUnit` `bonus_ship_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusDefensiveTimeUnit` `bonus_defensive_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusResourceUnit` `bonus_resource_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusEnergyUnit` `bonus_energy_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusResourceStorageUnit` `bonus_resource_storage_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusShipStorageUnit` `bonus_ship_storage_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusFlyTimeUnit` `bonus_fly_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusFleetSlotsUnit` `bonus_fleet_slots_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusPlanetsUnit` `bonus_planets_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusSpyPowerUnit` `bonus_spy_power_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusExpeditionUnit` `bonus_expedition_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusGateCoolTimeUnit` `bonus_gate_cool_time_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `bonusMoreFoundUnit` `bonus_more_found_unit` SMALLINT NOT NULL DEFAULT 0,
  CHANGE `speedFleetFactor` `speed_fleet_factor` FLOAT DEFAULT NULL;
ALTER TABLE `%PREFIX%vars_rapidfire`
  CHANGE `elementID` `element_id` INT NOT NULL,
  CHANGE `rapidfireID` `rapidfire_id` INT NOT NULL,
  DROP INDEX `elementID`,
  DROP INDEX `rapidfireID`,
  ADD KEY `element_id` (`element_id`),
  ADD KEY `rapidfire_id` (`rapidfire_id`);

-- 4) new tables
CREATE TABLE `%PREFIX%google_auth` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  `callback_url` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
)ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%discord_auth` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  `redirect_url` VARCHAR(255) NOT NULL DEFAULT '',
  `callback_url` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%vars_default` (
  `element_id` SMALLINT UNSIGNED NOT NULL,
  `name` VARCHAR(32) NOT NULL,
  `class` INT NOT NULL,
  `on_planet_type` set('1','3') NOT NULL,
  `one_per_planet` TINYINT NOT NULL,
  `factor` FLOAT NOT NULL,
  `max_level` INT DEFAULT NULL,
  `cost901` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `cost902` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `cost903` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `cost911` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `cost921` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `consumption1` INT UNSIGNED DEFAULT NULL,
  `consumption2` INT UNSIGNED DEFAULT NULL,
  `speed_tech` INT UNSIGNED DEFAULT NULL,
  `speed1` INT UNSIGNED DEFAULT NULL,
  `speed2` INT UNSIGNED DEFAULT NULL,
  `speed2_tech` INT UNSIGNED DEFAULT NULL,
  `speed2_on_level` INT UNSIGNED DEFAULT NULL,
  `speed3_tech` INT UNSIGNED DEFAULT NULL,
  `speed3_on_level` INT UNSIGNED DEFAULT NULL,
  `capacity` INT UNSIGNED DEFAULT NULL,
  `attack` INT UNSIGNED DEFAULT NULL,
  `defend` INT UNSIGNED DEFAULT NULL,
  `time_bonus` INT UNSIGNED DEFAULT NULL,
  `bonus_attack` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_defensive` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_shield` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_build_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_research_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_ship_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_defensive_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_resource` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_energy` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_resource_storage` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_ship_storage` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_fly_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_fleet_slots` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_planets` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_spy_power` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_expedition` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_gate_cool_time` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_more_found` FLOAT NOT NULL DEFAULT 0.00,
  `bonus_attack_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_defensive_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_shield_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_build_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_research_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_ship_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_defensive_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_resource_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_energy_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_resource_storage_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_ship_storage_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_fly_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_fleet_slots_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_planets_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_spy_power_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_expedition_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_gate_cool_time_unit` SMALLINT NOT NULL DEFAULT 0,
  `bonus_more_found_unit` SMALLINT NOT NULL DEFAULT 0,
  `speed_fleet_factor` FLOAT DEFAULT NULL,
  `production901` VARCHAR(255) DEFAULT NULL,
  `production902` VARCHAR(255) DEFAULT NULL,
  `production903` VARCHAR(255) DEFAULT NULL,
  `production911` VARCHAR(255) DEFAULT NULL,
  `production921` VARCHAR(255) DEFAULT NULL,
  `storage901` VARCHAR(255) DEFAULT NULL,
  `storage902` VARCHAR(255) DEFAULT NULL,
  `storage903` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`element_id`),
  KEY `class` (`class`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%vars_rapidfire_default` (
  `element_id` INT NOT NULL,
  `rapidfire_id` INT NOT NULL,
  `shoots` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `rapidfire_id` (`rapidfire_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%vars_requirements_default` (
  `element_id` INT NOT NULL,
  `require_id` INT NOT NULL,
  `require_level` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `require_id` (`require_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5) InnoDB + utf8mb4 for all tables
ALTER TABLE `%PREFIX%acs` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%acs` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%alliance` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%alliance` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%alliance_ranks` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%alliance_ranks` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%alliance_request` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%alliance_request` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%banned` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%banned` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%buddy` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%buddy` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%buddy_request` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%buddy_request` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%chat_bans` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%chat_bans` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%chat_invitations` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%chat_invitations` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%chat_messages` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%chat_messages` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%chat_online` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%chat_online` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%colony_settings` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%colony_settings` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%config` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%config` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%google_auth` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%google_auth` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%discord_auth` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%discord_auth` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%cronjobs` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%cronjobs` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%cronjobs_log` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%cronjobs_log` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%diplo` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%diplo` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%fleets` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%fleets` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%trades` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%trades` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%fleet_event` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%fleet_event` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%log` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%log` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%log_fleets` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%log_fleets` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%lostpassword` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%lostpassword` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%messages` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%messages` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%multi` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%multi` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%news` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%news` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%notes` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%notes` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%planets` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%planets` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%raports` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%raports` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%records` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%records` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%session` ENGINE=MEMORY;
ALTER TABLE `%PREFIX%session` CONVERT TO CHARACTER SET utf8;
ALTER TABLE `%PREFIX%shortcuts` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%shortcuts` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%user_points` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%user_points` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%alliance_points` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%alliance_points` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%system` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%system` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%ticket` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%ticket` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%ticket_answer` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%ticket_answer` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%ticket_category` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%ticket_category` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%topkb` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%topkb` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%users` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%users` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%remember_me` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%remember_me` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%users_to_acs` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%users_to_acs` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%users_to_topkb` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%users_to_topkb` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%users_valid` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%users_valid` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars_default` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars_default` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars_rapidfire` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars_rapidfire` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars_rapidfire_default` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars_rapidfire_default` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars_requirements` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars_requirements` CONVERT TO CHARACTER SET utf8mb4;
ALTER TABLE `%PREFIX%vars_requirements_default` ENGINE=InnoDB;
ALTER TABLE `%PREFIX%vars_requirements_default` CONVERT TO CHARACTER SET utf8mb4;

-- 6) game data: element names and formulas now use the new column/variable names
TRUNCATE TABLE `%PREFIX%vars`;
TRUNCATE TABLE `%PREFIX%vars_rapidfire`;
TRUNCATE TABLE `%PREFIX%vars_requirements`;
INSERT INTO `%PREFIX%vars` (`element_id`, `name`, `class`, `on_planet_type`, `one_per_planet`, `factor`, `max_level`, `cost901`, `cost902`, `cost903`, `cost911`, `cost921`, `consumption1`, `consumption2`, `speed_tech`, `speed1`, `speed2`, `speed2_tech`, `speed2_on_level`, `speed3_tech`, `speed3_on_level`, `capacity`, `attack`, `defend`, `time_bonus`, `bonus_attack`, `bonus_defensive`, `bonus_shield`, `bonus_build_time`, `bonus_research_time`, `bonus_ship_time`, `bonus_defensive_time`, `bonus_resource`, `bonus_energy`, `bonus_resource_storage`, `bonus_ship_storage`, `bonus_fly_time`, `bonus_fleet_slots`, `bonus_planets`, `bonus_spy_power`, `bonus_expedition`, `bonus_gate_cool_time`, `bonus_more_found`, `bonus_attack_unit`, `bonus_defensive_unit`, `bonus_shield_unit`, `bonus_build_time_unit`, `bonus_research_time_unit`, `bonus_ship_time_unit`, `bonus_defensive_time_unit`, `bonus_resource_unit`, `bonus_energy_unit`, `bonus_resource_storage_unit`, `bonus_ship_storage_unit`, `bonus_fly_time_unit`, `bonus_fleet_slots_unit`, `bonus_planets_unit`, `bonus_spy_power_unit`, `bonus_expedition_unit`, `bonus_gate_cool_time_unit`, `bonus_more_found_unit`, `speed_fleet_factor`, `production901`, `production902`, `production903`, `production911`, `production921`, `storage901`, `storage902`, `storage903`) VALUES
(1, 'metal_mine', 0, '1', 0, 1.50, 255, 60, 15, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '(30 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor)', NULL, NULL, '-(10 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor)', NULL, NULL, NULL, NULL),
(2, 'crystal_mine', 0, '1', 0, 1.60, 255, 48, 24, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, '(20 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor)', NULL, '-(10 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor);', NULL, NULL, NULL, NULL),
(3, 'deuterium_synthesizer', 0, '1', 0, 1.50, 255, 225, 75, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, '(10 * $build_level * pow((1.1), $build_level) * (-0.002 * $build_temp + 1.28) * (0.1 * $build_level_factor))', '- (30 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor)', NULL, NULL, NULL, NULL),
(4, 'solar_plant', 0, '1', 0, 1.50, 255, 75, 30, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, '(20 * $build_level * pow((1.1), $build_level)) * (0.1 * $build_level_factor)', NULL, NULL, NULL, NULL),
(6, 'university', 0, '1', 0, 2.00, 255, 100000000, 50000000, 25000000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'fusion_plant', 0, '1', 0, 1.80, 255, 900, 360, 180, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, '- (10 * $build_level * pow(1.1,$build_level) * (0.1 * $build_level_factor))', '30 * $build_level * pow(1.05 + ($build_energy * 0.01), $build_level) * (0.1 * $build_level_factor)', NULL, NULL, NULL, NULL),
(14, 'robot_factory', 0, '1,3', 0, 2.00, 255, 400, 120, 200, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'nanite_factory', 0, '1', 0, 2.00, 255, 1000000, 500000, 100000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 'shipyard', 0, '1,3', 0, 2.00, 255, 400, 200, 100, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'metal_storage', 0, '1,3', 0, 2.00, 255, 2000, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'floor(2.5 * pow(1.8331954764, $build_level)) * 5000', NULL, NULL),
(23, 'crystal_storage', 0, '1,3', 0, 2.00, 255, 2000, 1000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'floor(2.5 * pow(1.8331954764, $build_level)) * 5000', NULL),
(24, 'deuterium_tank', 0, '1,3', 0, 2.00, 255, 2000, 2000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'floor(2.5 * pow(1.8331954764, $build_level)) * 5000'),
(31, 'research_lab', 0, '1', 0, 2.00, 255, 200, 400, 200, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 'terraformer', 0, '1', 0, 2.00, 255, 0, 50000, 100000, 1000, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 'ally_deposit', 0, '1', 0, 2.00, 255, 20000, 40000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 'lunar_base', 0, '3', 0, 2.00, 255, 20000, 40000, 20000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 'phalanx', 0, '3', 0, 2.00, 255, 20000, 40000, 20000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 'jump_gate', 0, '3', 0, 2.00, 255, 2000000, 4000000, 2000000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 'missile_silo', 0, '1', 0, 2.00, 255, 20000, 20000, 1000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(106, 'spy_tech', 100, '1,3', 0, 2.00, 255, 200, 1000, 200, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(108, 'computer_tech', 100, '1,3', 0, 2.00, 255, 0, 400, 600, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(109, 'military_tech', 100, '1,3', 0, 2.00, 255, 800, 200, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(110, 'armor_tech', 100, '1,3', 0, 2.00, 255, 200, 600, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(111, 'shield_tech', 100, '1,3', 0, 2.00, 255, 1000, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(113, 'energy_tech', 100, '1,3', 0, 2.00, 255, 0, 800, 400, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(114, 'hyperspace_tech', 100, '1,3', 0, 2.00, 255, 0, 4000, 2000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(115, 'combustion_tech', 100, '1,3', 0, 2.00, 255, 400, 0, 600, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(117, 'impulse_motor_tech', 100, '1,3', 0, 2.00, 255, 2000, 4000, 600, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(118, 'hyperspace_motor_tech', 100, '1,3', 0, 2.00, 255, 10000, 20000, 6000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(120, 'laser_tech', 100, '1,3', 0, 2.00, 255, 200, 100, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(121, 'ion_tech', 100, '1,3', 0, 2.00, 255, 1000, 300, 100, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(122, 'plasma_tech', 100, '1,3', 0, 2.00, 255, 2000, 4000, 1000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(123, 'intergalactic_tech', 100, '1,3', 0, 2.00, 255, 240000, 400000, 160000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(124, 'expedition_tech', 100, '1,3', 0, 1.75, 255, 4000, 8000, 4000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(131, 'metal_proc_tech', 100, '1,3', 0, 2.00, 255, 750, 500, 250, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(132, 'crystal_proc_tech', 100, '1,3', 0, 2.00, 255, 1000, 750, 500, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(133, 'deuterium_proc_tech', 100, '1,3', 0, 2.00, 255, 1250, 1000, 750, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(199, 'graviton_tech', 100, '1,3', 0, 3.00, 255, 0, 0, 0, 300000, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(202, 'small_cargo', 200, '1,3', 0, 1.00, NULL, 2000, 2000, 0, 0, 0, 10, 20, 4, 5000, 10000, NULL, NULL, NULL, NULL, 5000, 5, 10, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(203, 'big_cargo', 200, '1,3', 0, 1.00, NULL, 6000, 6000, 0, 0, 0, 50, 50, 1, 7500, 7500, NULL, NULL, NULL, NULL, 25000, 5, 25, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(204, 'light_hunter', 200, '1,3', 0, 1.00, NULL, 3000, 1000, 0, 0, 0, 20, 20, 1, 12500, 12500, NULL, NULL, NULL, NULL, 50, 50, 10, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(205, 'heavy_hunter', 200, '1,3', 0, 1.00, NULL, 6000, 4000, 0, 0, 0, 75, 75, 2, 10000, 10000, NULL, NULL, NULL, NULL, 100, 150, 25, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(206, 'cruiser', 200, '1,3', 0, 1.00, NULL, 20000, 7000, 2000, 0, 0, 300, 300, 2, 15000, 15000, NULL, NULL, NULL, NULL, 800, 400, 50, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(207, 'battle_ship', 200, '1,3', 0, 1.00, NULL, 45000, 15000, 0, 0, 0, 250, 250, 3, 10000, 10000, NULL, NULL, NULL, NULL, 1500, 1000, 200, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(208, 'colony_ship', 200, '1,3', 0, 1.00, NULL, 10000, 20000, 10000, 0, 0, 1000, 1000, 2, 2500, 2500, NULL, NULL, NULL, NULL, 7500, 50, 100, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(209, 'recycler', 200, '1,3', 0, 1.00, NULL, 10000, 6000, 2000, 0, 0, 300, 300, 1, 2000, 4000, NULL, NULL, NULL, NULL, 20000, 1, 10, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(210, 'espionage_probe', 200, '1,3', 0, 1.00, NULL, 0, 1000, 0, 0, 0, 1, 1, 1, 100000000, 100000000, NULL, NULL, NULL, NULL, 5, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(211, 'bomber_ship', 200, '1,3', 0, 1.00, NULL, 50000, 25000, 15000, 0, 0, 1000, 1000, 5, 4000, 5000, NULL, NULL, NULL, NULL, 500, 1000, 500, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(212, 'solar_satellite', 200, '1,3', 0, 1.00, NULL, 0, 2000, 500, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, '((($build_temp + 160) / 6) * (0.1 * $build_level_factor) * $build_level)', NULL, NULL, NULL, NULL),
(213, 'destroyer', 200, '1,3', 0, 1.00, NULL, 60000, 50000, 15000, 0, 0, 1000, 1000, 3, 5000, 5000, NULL, NULL, NULL, NULL, 2000, 2000, 500, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(214, 'death_star', 200, '1,3', 0, 1.00, NULL, 5000000, 4000000, 1000000, 0, 0, 1, 1, 3, 200, 200, NULL, NULL, NULL, NULL, 1000000, 200000, 50000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(215, 'battle_cruiser', 200, '1,3', 0, 1.00, NULL, 30000, 40000, 15000, 0, 0, 250, 250, 3, 10000, 10000, NULL, NULL, NULL, NULL, 750, 700, 400, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(216, 'black_moon', 200, '1,3', 0, 1.00, NULL, 8000000, 2000000, 1500000, 0, 0, 250, 250, 3, 900, 900, NULL, NULL, NULL, NULL, 15000000, 150000, 70000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(217, 'ev_transporter', 200, '1,3', 0, 1.00, NULL, 35000, 20000, 1500, 0, 0, 90, 90, 3, 6000, 6000, NULL, NULL, NULL, NULL, 400000000, 50, 120, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(218, 'star_crasher', 200, '1,3', 0, 1.00, NULL, 275000000, 130000000, 60000000, 0, 0, 10000, 10000, 3, 10, 10, NULL, NULL, NULL, NULL, 50000000, 35000000, 2000000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(219, 'giga_recycler', 200, '1,3', 0, 1.00, NULL, 1000000, 600000, 200000, 0, 0, 300, 300, 3, 7500, 7500, NULL, NULL, NULL, NULL, 200000000, 1, 1000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(220, 'dm_ship', 200, '1,3', 0, 1.00, NULL, 6000000, 7000000, 3000000, 0, 0, 100000, 100000, 3, 100, 100, NULL, NULL, NULL, NULL, 6000000, 5, 50000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(401, 'rocket_launcher', 400, '1,3', 0, 1.00, NULL, 2000, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 80, 20, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(402, 'light_laser', 400, '1,3', 0, 1.00, NULL, 1500, 500, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 100, 25, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(403, 'heavy_laser', 400, '1,3', 0, 1.00, NULL, 6000, 2000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 250, 100, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(404, 'gauss_cannon', 400, '1,3', 0, 1.00, NULL, 20000, 15000, 2000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1100, 200, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(405, 'ion_cannon', 400, '1,3', 0, 1.00, NULL, 2000, 6000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 150, 500, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(406, 'plasma_turret', 400, '1,3', 0, 1.00, NULL, 50000, 50000, 30000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 3000, 300, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(407, 'small_protection_shield', 400, '1,3', 1, 1.00, NULL, 10000, 10000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 2000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(408, 'big_protection_shield', 400, '1,3', 1, 1.00, NULL, 50000, 50000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 10000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(409, 'planet_protector', 401, '1,3', 1, 1.00, NULL, 10000000, 5000000, 2500000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 1000000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(410, 'graviton_cannon', 401, '1,3', 0, 1.00, NULL, 15000000, 15000000, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 500000, 80000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(411, 'orbital_station', 401, '1,3', 1, 1.00, NULL, 5000000000, 2000000000, 500000000, 1000000, 10000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 400000000, 2000000000, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(502, 'interceptor_misil', 500, '1,3', 0, 1.00, NULL, 8000, 0, 2000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(503, 'interplanetary_misil', 500, '1,3', 0, 1.00, NULL, 12500, 2500, 10000, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 12000, 1, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(601, 'rpg_geologist', 600, '1,3', 0, 1.00, 20, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.05, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(602, 'rpg_admiral', 600, '1,3', 0, 1.00, 20, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.05, 0.05, 0.05, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(603, 'rpg_engineer', 600, '1,3', 0, 1.00, 10, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.05, 0.05, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.05, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(604, 'rpg_technocrat', 600, '1,3', 0, 1.00, 10, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, -0.05, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(605, 'rpg_constructor', 600, '1,3', 0, 1.00, 3, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(606, 'rpg_scientist', 600, '1,3', 0, 1.00, 3, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(607, 'rpg_stocker', 600, '1,3', 0, 1.00, 2, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.50, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(608, 'rpg_defender', 600, '1,3', 0, 1.00, 2, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -0.25, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(609, 'rpg_bunker', 600, '1,3', 0, 1.00, 1, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(610, 'rpg_espion', 600, '1,3', 0, 1.00, 2, 0, 0, 0, 0, 5000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.35, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(611, 'rpg_commander', 600, '1,3', 0, 1.00, 3, 0, 0, 0, 0, 15000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 3.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(612, 'rpg_destructor', 600, '1,3', 0, 1.00, 1, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(613, 'rpg_general', 600, '1,3', 0, 1.00, 3, 0, 0, 0, 0, 5000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(614, 'rpg_raider', 600, '1,3', 0, 1.00, 1, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(615, 'rpg_emperor', 600, '1,3', 0, 1.00, 1, 0, 0, 0, 0, 15000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 2.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(701, 'dm_attack', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 1500, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.10, 0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(702, 'dm_defensive', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 1500, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(703, 'dm_buildtime', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 750, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(704, 'dm_resource', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 2500, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(705, 'dm_energie', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 2000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(706, 'dm_researchtime', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 1250, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(707, 'dm_fleettime', 700, '1,3', 0, 1.00, NULL, 0, 0, 0, 0, 3000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 86400, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -0.10, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `%PREFIX%vars_rapidfire` (`element_id`, `rapidfire_id`, `shoots`) VALUES
(202, 210, 5),
(202, 212, 5),
(203, 210, 5),
(203, 212, 5),
(204, 210, 5),
(204, 212, 5),
(205, 202, 3),
(205, 210, 5),
(205, 212, 5),
(206, 204, 6),
(206, 401, 10),
(206, 210, 5),
(206, 212, 5),
(207, 210, 5),
(207, 212, 5),
(208, 210, 5),
(208, 212, 5),
(209, 210, 5),
(209, 212, 5),
(211, 210, 5),
(211, 212, 5),
(211, 401, 20),
(211, 402, 20),
(211, 403, 10),
(211, 405, 10),
(213, 210, 5),
(213, 212, 5),
(213, 215, 2),
(213, 402, 10),
(214, 210, 1250),
(214, 212, 1250),
(214, 202, 250),
(214, 203, 250),
(214, 208, 250),
(214, 209, 250),
(214, 204, 200),
(214, 205, 100),
(214, 206, 33),
(214, 207, 30),
(214, 211, 25),
(214, 215, 15),
(214, 213, 5),
(214, 401, 200),
(214, 402, 200),
(214, 403, 100),
(214, 404, 50),
(214, 405, 100),
(215, 202, 3),
(215, 203, 3),
(215, 205, 4),
(215, 206, 4),
(215, 207, 10),
(215, 210, 5),
(215, 212, 5),
(216, 210, 1250),
(216, 212, 1250),
(216, 202, 250),
(216, 203, 250),
(216, 204, 200),
(216, 205, 100),
(216, 206, 33),
(216, 207, 30),
(216, 208, 250),
(216, 209, 250),
(216, 211, 25),
(216, 213, 5),
(216, 214, 1),
(216, 215, 15),
(216, 401, 400),
(216, 402, 200),
(216, 403, 100),
(216, 404, 50),
(216, 405, 100),
(217, 210, 5),
(217, 212, 5),
(218, 210, 1250),
(218, 212, 1250),
(218, 202, 250),
(218, 203, 250),
(218, 204, 200),
(218, 205, 100),
(218, 206, 33),
(218, 207, 30),
(218, 208, 250),
(218, 209, 250),
(218, 211, 25),
(218, 213, 5),
(218, 215, 15),
(218, 401, 400),
(218, 402, 200),
(218, 403, 100),
(218, 404, 50),
(218, 405, 100),
(219, 210, 5),
(219, 212, 5),
(220, 210, 5),
(220, 212, 5);
INSERT INTO `%PREFIX%vars_requirements` (`element_id`, `require_id`, `require_level`) VALUES
(6, 14, 20),
(6, 31, 22),
(6, 15, 4),
(6, 108, 12),
(6, 123, 3),
(12, 3, 5),
(12, 113, 3),
(15, 14, 10),
(15, 108, 10),
(21, 14, 2),
(33, 15, 1),
(33, 113, 12),
(42, 41, 1),
(43, 41, 1),
(43, 114, 7),
(44, 21, 1),
(106, 31, 3),
(108, 31, 1),
(109, 31, 4),
(110, 113, 3),
(110, 31, 6),
(111, 31, 2),
(113, 31, 1),
(114, 113, 5),
(114, 110, 5),
(114, 31, 7),
(115, 113, 1),
(115, 31, 1),
(117, 113, 1),
(117, 31, 2),
(118, 114, 3),
(118, 31, 7),
(120, 31, 1),
(120, 113, 2),
(121, 31, 4),
(121, 120, 5),
(121, 113, 4),
(122, 31, 5),
(122, 113, 8),
(122, 120, 10),
(122, 121, 5),
(123, 31, 10),
(123, 108, 8),
(123, 114, 8),
(124, 106, 3),
(124, 117, 3),
(124, 31, 3),
(131, 31, 8),
(131, 113, 5),
(132, 31, 8),
(132, 113, 5),
(133, 31, 8),
(133, 113, 5),
(199, 31, 12),
(202, 21, 2),
(202, 115, 2),
(203, 21, 4),
(203, 115, 6),
(204, 21, 1),
(204, 115, 1),
(205, 21, 3),
(205, 111, 2),
(205, 117, 2),
(206, 21, 5),
(206, 117, 4),
(206, 121, 2),
(207, 21, 7),
(207, 118, 4),
(208, 21, 4),
(208, 117, 3),
(209, 21, 4),
(209, 115, 6),
(209, 110, 2),
(210, 21, 3),
(210, 115, 3),
(210, 106, 2),
(211, 117, 6),
(211, 21, 8),
(211, 122, 5),
(212, 21, 1),
(213, 21, 9),
(213, 118, 6),
(213, 114, 5),
(214, 21, 12),
(214, 118, 7),
(214, 114, 6),
(214, 199, 1),
(215, 114, 5),
(215, 120, 12),
(215, 118, 5),
(215, 21, 8),
(216, 106, 12),
(216, 21, 15),
(216, 109, 14),
(216, 110, 14),
(216, 111, 15),
(216, 114, 10),
(216, 120, 20),
(216, 199, 3),
(217, 111, 10),
(217, 21, 14),
(217, 114, 10),
(217, 110, 14),
(217, 117, 15),
(218, 21, 18),
(218, 109, 20),
(218, 110, 20),
(218, 111, 20),
(218, 114, 15),
(218, 118, 20),
(218, 120, 25),
(218, 199, 8),
(219, 21, 15),
(219, 109, 15),
(219, 110, 15),
(219, 111, 15),
(219, 118, 8),
(220, 21, 9),
(220, 114, 5),
(220, 118, 6),
(401, 21, 1),
(402, 113, 1),
(402, 21, 2),
(402, 120, 3),
(403, 113, 3),
(403, 21, 4),
(403, 120, 6),
(404, 21, 6),
(404, 113, 6),
(404, 109, 3),
(404, 110, 1),
(405, 21, 4),
(405, 121, 4),
(406, 21, 8),
(406, 122, 7),
(407, 110, 2),
(407, 21, 1),
(408, 110, 6),
(408, 21, 6),
(409, 609, 1),
(410, 199, 7),
(410, 21, 18),
(410, 109, 20),
(411, 199, 10),
(411, 110, 22),
(411, 122, 20),
(411, 108, 15),
(411, 111, 25),
(411, 113, 20),
(411, 608, 2),
(411, 21, 20),
(502, 44, 2),
(502, 21, 1),
(503, 44, 4),
(503, 21, 1),
(503, 117, 1),
(603, 601, 5),
(604, 602, 5),
(605, 601, 10),
(605, 603, 2),
(606, 601, 10),
(606, 603, 2),
(607, 605, 1),
(608, 606, 1),
(609, 601, 20),
(609, 603, 10),
(609, 605, 3),
(609, 606, 3),
(609, 607, 2),
(609, 608, 2),
(610, 602, 10),
(610, 604, 5),
(611, 602, 10),
(611, 604, 5),
(612, 610, 1),
(613, 611, 1),
(614, 602, 20),
(614, 604, 10),
(614, 610, 2),
(614, 611, 2),
(614, 612, 1),
(614, 613, 3),
(615, 614, 1),
(615, 609, 1);
INSERT INTO `%PREFIX%google_auth` (`callback_url`) VALUES
('http://localhost/index.php?page=googleAuth&mode=callBack');
INSERT INTO `%PREFIX%discord_auth` (`callback_url`) VALUES
('');
INSERT INTO `%PREFIX%vars_default` SELECT * FROM `%PREFIX%vars`;
INSERT INTO `%PREFIX%vars_rapidfire_default` SELECT * FROM `%PREFIX%vars_rapidfire`;
INSERT INTO `%PREFIX%vars_requirements_default` SELECT * FROM `%PREFIX%vars_requirements`;

-- 7) module switches: ultimateXnova used 44 twice (forum/trade) and 45 twice (transfer/server info),
--    the merged code numbers them 44..49. New modules (50+) start enabled, Google/Discord login disabled.
UPDATE `%PREFIX%config` SET `moduls` = CONCAT_WS(';', IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 0, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 1), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 1, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 2), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 2, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 3), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 3, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 4), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 4, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 5), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 5, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 6), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 6, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 7), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 7, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 8), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 8, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 9), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 9, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 10), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 10, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 11), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 11, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 12), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 12, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 13), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 13, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 14), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 14, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 15), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 15, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 16), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 16, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 17), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 17, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 18), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 18, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 19), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 19, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 20), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 20, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 21), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 21, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 22), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 22, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 23), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 23, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 24), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 24, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 25), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 25, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 26), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 26, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 27), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 27, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 28), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 28, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 29), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 29, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 30), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 30, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 31), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 31, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 32), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 32, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 33), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 33, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 34), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 34, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 35), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 35, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 36), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 36, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 37), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 37, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 38), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 38, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 39), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 39, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 40), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 40, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 41), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 41, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 42), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 42, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 43), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 43, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 44), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 44, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 45), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 44, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 45), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 45, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 46), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 45, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 46), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 46, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 47), ';', -1), '1'), IF((LENGTH(`moduls`) - LENGTH(REPLACE(`moduls`, ';', '')) + 1) > 47, SUBSTRING_INDEX(SUBSTRING_INDEX(`moduls`, ';', 48), ';', -1), '1'), '1', '1', '1', '1', '1', '1', '1', '1', '1', '0', '0', '1', '1', '1', '1') WHERE `moduls` <> '';
UPDATE `%PREFIX%config` SET `moduls` = CONCAT_WS(';', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '0', '0', '1', '1', '1', '1') WHERE `moduls` = '';

-- 8) TeamSpeak was removed
DELETE FROM `%PREFIX%cronjobs` WHERE `class` = 'TeamSpeakCronjob';

-- 9) version of this release
UPDATE `%PREFIX%config` SET `version` = '1.8.2';
