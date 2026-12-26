/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.0
 * @link https://github.com/ultimateXnova/ultimateXnova
 */


SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;


CREATE TABLE `%PREFIX%acs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) DEFAULT NULL,
  `target` INT UNSIGNED NOT NULL,
  `arrive_time` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%alliance` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ally_name` VARCHAR(50) DEFAULT '',
  `ally_tag` VARCHAR(20) DEFAULT '',
  `ally_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `ally_register_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `ally_description` TEXT,
  `ally_web` VARCHAR(255) DEFAULT '',
  `ally_text` TEXT,
  `ally_image` VARCHAR(255) DEFAULT '',
  `ally_emblem` VARCHAR(32) NOT NULL DEFAULT '',
  `ally_request` VARCHAR(1000) DEFAULT NULL,
  `ally_request_notallow` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_request_min_points` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_owner_range` VARCHAR(32) DEFAULT '',
  `ally_members` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_stats` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `ally_diplo` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `ally_universe` TINYINT UNSIGNED NOT NULL,
  `ally_max_members` INT UNSIGNED NOT NULL DEFAULT 20,
  `ally_events` VARCHAR(55) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `ally_tag` (`ally_tag`),
  KEY `ally_name` (`ally_name`),
  KEY `ally_universe` (`ally_universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%alliance_ranks` (
  `rank_id` INT NOT NULL AUTO_INCREMENT,
  `rank_name` VARCHAR(32) NOT NULL,
  `alliance_id` INT UNSIGNED NOT NULL,
  `member_list` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `online_state` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `transfer` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `see_apply` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `manage_apply` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `round_mail` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `admin` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `kick` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `diplomatic` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ranks` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `manage_users` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `events` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`rank_id`),
  KEY `alliance_id` (`alliance_id`,`rank_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `%PREFIX%alliance_request` (
  `apply_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `text` TEXT NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `alliance_id` INT UNSIGNED NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`apply_id`),
  KEY `alliance_id` (`alliance_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%banned` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `who` VARCHAR(64) NOT NULL DEFAULT '',
  `theme` VARCHAR(500) NOT NULL,
  `time` INT UNSIGNED NOT NULL DEFAULT 0,
  `longer` INT UNSIGNED NOT NULL DEFAULT 0,
  `author` VARCHAR(64) NOT NULL DEFAULT '',
  `email` VARCHAR(64) NOT NULL DEFAULT '',
  `universe` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY `ID` (`id`),
  KEY `universe` (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%buddy` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender` INT UNSIGNED NOT NULL DEFAULT 0,
  `owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `universe` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `universe` (`universe`),
  KEY `sender` (`sender`,`owner`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%buddy_request` (
  `id` INT UNSIGNED NOT NULL,
  `text` TEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_bans` (
  `userID` INT NOT NULL,
  `userName` VARCHAR(64) NOT NULL,
  `dateTime` DATETIME NOT NULL,
  `ip` VARBINARY(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_invitations` (
  `userID` INT NOT NULL,
  `channel` INT NOT NULL,
  `dateTime` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `userID` INT NOT NULL,
  `userName` VARCHAR(64) NOT NULL,
  `userRole` INT NOT NULL,
  `channel` INT NOT NULL,
  `dateTime` DATETIME NOT NULL,
  `ip` VARBINARY(16) NOT NULL,
  `text` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_online` (
  `userID` INT NOT NULL,
  `userName` VARCHAR(64) NOT NULL,
  `userRole` INT NOT NULL,
  `channel` INT NOT NULL,
  `dateTime` DATETIME NOT NULL,
  `ip` VARBINARY(16) NOT NULL,
  KEY `dateTime` (`dateTime`,`channel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%colony_settings` (
  `metal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  `crystal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  `deuterium_start` INT UNSIGNED NOT NULL DEFAULT 0,
  `metal_mine_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `crystal_mine_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `deuterium_synthesizer_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `solar_plant_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fusion_plant_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `robot_factory_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `nanite_factory_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `shipyard_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `metal_storage_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `crystal_storage_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `deuterium_tank_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `research_lab_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `terraformer_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `university_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_deposit_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `missile_silo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `small_cargo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `big_cargo_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `light_hunter_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `heavy_hunter_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `cruiser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `battle_ship_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `colony_ship_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `recycler_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `espionage_probe_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `bomber_ship_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `solar_satellite_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `destroyer_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `death_star_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `battle_cruiser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ev_transporter_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `star_crasher_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `giga_recycler_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `dm_ship_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `orbital_station_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `rocket_launcher_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `light_laser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `heavy_laser_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `gauss_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ion_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `plasma_turret_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `small_protection_shield_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `planet_protector_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `big_protection_shield_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `graviton_cannon_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `interceptor_misil_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `interplanetary_misil_start` SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%config` (
  `uni` INT NOT NULL AUTO_INCREMENT,                                --  0
  `version` VARCHAR(32) NOT NULL DEFAULT '2.0.2',                       --  1
  `sql_revision` INT NOT NULL DEFAULT 0,                            --  2
  `users_amount` INT UNSIGNED NOT NULL DEFAULT 1,                   --  3
  `game_speed` BIGINT UNSIGNED NOT NULL DEFAULT 2500,               --  4
  `fleet_speed` BIGINT UNSIGNED NOT NULL DEFAULT 2500,              --  5
  `resource_multiplier` SMALLINT UNSIGNED NOT NULL DEFAULT 1,       --  6
  `storage_multiplier` SMALLINT UNSIGNED NOT NULL DEFAULT 1,        --  7
  `message_delete_behavior` TINYINT UNSIGNED NOT NULL DEFAULT 0,    --  8
  `message_delete_days` TINYINT UNSIGNED NOT NULL DEFAULT 7,        --  9
  `expedition_speed` SMALLINT UNSIGNED NOT NULL DEFAULT 1,          --  10
  `debris_percentage_fleet` TINYINT UNSIGNED NOT NULL DEFAULT 30,   --  11
  `debris_percentage_defense` TINYINT UNSIGNED NOT NULL DEFAULT 0,  --  12
  `initial_fields` SMALLINT UNSIGNED NOT NULL DEFAULT 163,          --  13
  `uni_name` VARCHAR(30) NOT NULL DEFAULT 'uni_unnamed',            --  14
  `game_name` VARCHAR(30) NOT NULL DEFAULT 'game_unnamed',          --  15
  `game_disable` TINYINT UNSIGNED NOT NULL DEFAULT 0,               --  16
  `close_reason` VARCHAR(255) NOT NULL DEFAULT '',                  --  17
  `metal_basic_income` INT NOT NULL DEFAULT 20,                     --  18
  `crystal_basic_income` INT NOT NULL DEFAULT 10,                   --  19
  `deuterium_basic_income` INT NOT NULL DEFAULT 0,                  --  20
  `energy_basic_income` INT NOT NULL DEFAULT 0,                     --  21
  `last_settled_galaxy_pos` TINYINT UNSIGNED NOT NULL DEFAULT 1,    --  22
  `last_settled_system_pos` SMALLINT UNSIGNED NOT NULL DEFAULT 1,   --  23
  `last_settled_planet_pos` TINYINT UNSIGNED NOT NULL DEFAULT 1,    --  24
  `noob_protection` INT NOT NULL DEFAULT 1,                         --  25
  `noob_protection_max_points` INT NOT NULL DEFAULT 5000,           --  26
  `noob_protection_multiplier` INT NOT NULL DEFAULT 5,              --  27
  `forum_url` VARCHAR(128) NOT NULL DEFAULT 'https://ultimatexnova.de',    --  28
  `adm_attack` TINYINT UNSIGNED NOT NULL DEFAULT 0,                 --  29
  `debug` TINYINT UNSIGNED NOT NULL DEFAULT 0,                      --  30
  `lang` VARCHAR(5) NOT NULL DEFAULT '',                            --  31
  `stat` TINYINT UNSIGNED NOT NULL DEFAULT 0,                       --  32
  `stat_level` TINYINT UNSIGNED NOT NULL DEFAULT 2,                 --  33
  `stat_last_update` INT NOT NULL DEFAULT 0,                        --  34
  `stat_settings` INT UNSIGNED NOT NULL DEFAULT 1000,               --  35
  `stat_update_time` TINYINT UNSIGNED NOT NULL DEFAULT 25,          --  36
  `stat_last_db_update` INT NOT NULL DEFAULT 0,                     --  37
  `stats_fly_lock` INT NOT NULL DEFAULT 0,                          --  38
  `cron_lock` INT NOT NULL DEFAULT 0,                               --  39
  `reg_closed` TINYINT NOT NULL DEFAULT 0,                          --  40
  `display_announcement_frame` TINYINT NOT NULL DEFAULT 1,          --  41
  `announcement_text` VARCHAR(255) NOT NULL DEFAULT '',             --  42
  `google_recaptcha_active` TINYINT NOT NULL DEFAULT 0,             --  43
  `google_recaptcha_public_key` VARCHAR(42) NOT NULL DEFAULT '',    --  44
  `google_recaptcha_private_key` VARCHAR(42) NOT NULL DEFAULT '',   --  45
  `use_recaptcha_on_login` BOOLEAN NOT NULL DEFAULT 0,              --  46
  `use_recaptcha_on_register` BOOLEAN NOT NULL DEFAULT 0,           --  47
  `use_recaptcha_on_admin_login` BOOLEAN NOT NULL DEFAULT 0,        --  48
  `min_build_time` TINYINT NOT NULL DEFAULT 1,                      --  49
  `mail_active` TINYINT NOT NULL DEFAULT 0,                         --  50
  `mail_use` TINYINT NOT NULL DEFAULT 0,                            --  51
  `smtp_host` VARCHAR(64) NOT NULL DEFAULT '',                      --  52
  `smtp_port` SMALLINT NOT NULL DEFAULT 0,                          --  53
  `smtp_user` VARCHAR(64) NOT NULL DEFAULT '',                      --  54
  `smtp_pass` VARCHAR(32) NOT NULL DEFAULT '',                      --  55
  `smtp_ssl` ENUM('','ssl','tls') NOT NULL DEFAULT '',              --  56
  `smtp_sendmail` VARCHAR(64) NOT NULL DEFAULT '',                  --  57
  `smail_path` VARCHAR(30) NOT NULL DEFAULT '/usr/sbin/sendmail',   --  58
  `user_valid` TINYINT NOT NULL DEFAULT 0,                          --  59
  `ga_active` VARCHAR(42) NOT NULL DEFAULT 0,                       --  60
  `ga_key` VARCHAR(42) NOT NULL DEFAULT '',
  `moduls` VARCHAR(1000) NOT NULL DEFAULT '',
  `theme_color` VARCHAR(7) NOT NULL DEFAULT '#ff8000',
  `theme_user_choice` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `login_theme_color` VARCHAR(7) NOT NULL DEFAULT '',
  `theme_background` VARCHAR(255) NOT NULL DEFAULT 'space3d',
  `trade_allowed_ships` VARCHAR(255) NOT NULL DEFAULT '202,203,204,205,206,207,208,209,210,211,212,213,214,215',
  `trade_charge` VARCHAR(5) NOT NULL DEFAULT 30,
  `chat_closed` TINYINT NOT NULL DEFAULT 0,
  `chat_allowchan` TINYINT NOT NULL DEFAULT 1,
  `chat_allowmes` TINYINT NOT NULL DEFAULT 1,
  `chat_allowdelmes` TINYINT NOT NULL DEFAULT 1,
  `chat_logmessage` TINYINT NOT NULL DEFAULT 1,
  `chat_nickchange` TINYINT NOT NULL DEFAULT 1,
  `chat_botname` VARCHAR(15) NOT NULL DEFAULT 'ultimateXnova',
  `chat_channelname` VARCHAR(15) NOT NULL DEFAULT 'ultimateXnova',
  `chat_socket_active` TINYINT NOT NULL DEFAULT 0,
  `chat_socket_host` VARCHAR(64) NOT NULL DEFAULT '',
  `chat_socket_ip` VARCHAR(40) NOT NULL DEFAULT '',
  `chat_socket_port` SMALLINT NOT NULL DEFAULT 0,
  `chat_socket_chatid` TINYINT NOT NULL DEFAULT 1,
  `max_galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 9,
  `max_system` SMALLINT UNSIGNED NOT NULL DEFAULT 400,
  `max_planets` TINYINT UNSIGNED NOT NULL DEFAULT 15,
  `planet_factor` FLOAT NOT NULL DEFAULT 1.0,
  `max_elements_build` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `max_elements_tech` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `max_elements_ships` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `min_player_planets` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `planets_tech` TINYINT NOT NULL DEFAULT 11,
  `planets_officers` TINYINT NOT NULL DEFAULT 5,
  `planets_per_tech` FLOAT NOT NULL DEFAULT 0.5,
  `max_fleet_per_build` BIGINT UNSIGNED NOT NULL DEFAULT 1000000,
  `deuterium_cost_galaxy` INT UNSIGNED NOT NULL DEFAULT 10,
  `max_dm_missions` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `max_overflow` FLOAT NOT NULL DEFAULT 1.0,
  `moon_factor` FLOAT NOT NULL DEFAULT 1.0,
  `moon_chance` TINYINT UNSIGNED NOT NULL DEFAULT 20,
  `darkmatter_cost_trader` INT UNSIGNED NOT NULL DEFAULT 750,
  `simulator_cost` INT UNSIGNED NOT NULL DEFAULT 50,
  `factor_university` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `max_fleets_per_acs` TINYINT UNSIGNED NOT NULL DEFAULT 16,
  `debris_moon` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `vmode_min_time` INT NOT NULL DEFAULT 259200,
  `gate_wait_time` INT NOT NULL DEFAULT 3600,
  `ttf_file` VARCHAR(128) NOT NULL DEFAULT 'styles/resource/fonts/DroidSansMono.ttf',
  `ref_active` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ref_bonus` INT UNSIGNED NOT NULL DEFAULT 1000,
  `ref_minpoints` BIGINT UNSIGNED NOT NULL DEFAULT 2000,
  `ref_max_referals` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `del_oldstuff` TINYINT UNSIGNED NOT NULL DEFAULT 30,
  `del_user_manually` TINYINT UNSIGNED NOT NULL DEFAULT 30,
  `del_user_automatic` TINYINT UNSIGNED NOT NULL DEFAULT 90,
  `del_user_sendmail` TINYINT UNSIGNED NOT NULL DEFAULT 21,
  `sendmail_inactive` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `silo_factor` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `timezone` VARCHAR(32) NOT NULL DEFAULT 'Europe/London',
  `dst` ENUM('0','1','2') NOT NULL DEFAULT '2',
  `energySpeed` SMALLINT NOT NULL DEFAULT 1,
  `disclaimer_name` VARCHAR(255) NOT NULL DEFAULT '',
  `disclaimer_address` VARCHAR(512) NOT NULL DEFAULT '',
  `disclaimer_phone` VARCHAR(255) NOT NULL DEFAULT '',
  `disclaimer_mail` VARCHAR(255) NOT NULL DEFAULT '',
  `disclaimer_notice` TEXT NOT NULL,
  `disclaimer_responsible` VARCHAR(512) NOT NULL DEFAULT '',
  `disclaimer_register` VARCHAR(255) NOT NULL DEFAULT '',
  `disclaimer_vat` VARCHAR(64) NOT NULL DEFAULT '',
  `daily_bonus_dm` INT UNSIGNED NOT NULL DEFAULT 500,
  `daily_bonus_streak_dm` INT UNSIGNED NOT NULL DEFAULT 100,
  `daily_bonus_streak_max` TINYINT UNSIGNED NOT NULL DEFAULT 7,
  `alliance_create_min_points` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `show_unlearned_ships` BOOLEAN NOT NULL DEFAULT 1,
  `show_unlearned_buildings` BOOLEAN NOT NULL DEFAULT 1,
  `show_unlearned_technology` BOOLEAN NOT NULL DEFAULT 1,
  `user_max_notes` SMALLINT UNSIGNED NOT NULL DEFAULT 40,
  `recover_password_with_secret_question` BOOLEAN NOT NULL DEFAULT 1,
  `password_recover_type` ENUM('1','2') NOT NULL DEFAULT '2',
  `show_ships_no_shipyard` BOOLEAN NOT NULL DEFAULT 0,
  `show_tech_no_research` BOOLEAN NOT NULL DEFAULT 0,
  `planet_1_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 95,
  `planet_1_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 108,
  `planet_2_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 97,
  `planet_2_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 110,
  `planet_3_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 98,
  `planet_3_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 137,
  `planet_4_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 123,
  `planet_4_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 203,
  `planet_5_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 148,
  `planet_5_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 210,
  `planet_6_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 148,
  `planet_6_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 226,
  `planet_7_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 141,
  `planet_7_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 273,
  `planet_8_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 169,
  `planet_8_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 246,
  `planet_9_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 161,
  `planet_9_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 238,
  `planet_10_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 154,
  `planet_10_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 224,
  `planet_11_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 148,
  `planet_11_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 204,
  `planet_12_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 136,
  `planet_12_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 171,
  `planet_13_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 109,
  `planet_13_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 121,
  `planet_14_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 81,
  `planet_14_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 93,
  `planet_15_field_min` SMALLINT UNSIGNED NOT NULL DEFAULT 65,
  `planet_15_field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 74,
  `expedition_allow_fleet_loss` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_fleet_delay` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_fleet_speedup` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_expedition_war` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_ships_find` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_darkmatter_find` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_allow_resources_find` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_factor_resources` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 1,
  `expedition_factor_ships` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 1,
  `expedition_chances_percent_resources` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 32.5,
  `expedition_chances_percent_darkmatter` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 9,
  `expedition_chances_percent_ships` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 22,
  `expedition_chances_percent_pirates` DECIMAL(4,1) UNSIGNED NOT NULL DEFAULT 8.4,
  `expedition_min_darkmatter_small_min` INT UNSIGNED NOT NULL DEFAULT 100,
  `expedition_min_darkmatter_small_max` INT UNSIGNED NOT NULL DEFAULT 300,
  `expedition_min_darkmatter_large_min` INT UNSIGNED NOT NULL DEFAULT 301,
  `expedition_min_darkmatter_large_max` INT UNSIGNED NOT NULL DEFAULT 600,
  `expedition_min_darkmatter_vlarge_min` INT UNSIGNED NOT NULL DEFAULT 601,
  `expedition_min_darkmatter_vlarge_max` INT UNSIGNED NOT NULL DEFAULT 3000,
  `expedition_consider_holdtime` BOOLEAN NOT NULL DEFAULT 1,
  `expedition_consider_same_coordinate` BOOLEAN NOT NULL DEFAULT 1,
  `darkmatter_start` INT UNSIGNED NOT NULL DEFAULT 0,
  `metal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  `crystal_start` INT UNSIGNED NOT NULL DEFAULT 500,
  `deuterium_start` INT UNSIGNED NOT NULL DEFAULT 0,
  `relocate_price` INT UNSIGNED NOT NULL DEFAULT 50000,
  `relocate_next_time` SMALLINT UNSIGNED NOT NULL DEFAULT 24,
  `relocate_move_fleet_directly` BOOLEAN NOT NULL DEFAULT 0,
  `relocate_jump_gate_active` SMALLINT UNSIGNED NOT NULL DEFAULT 24,
  `collect_mines_under_attack` BOOLEAN NOT NULL DEFAULT 0,
  `collect_mine_time_minutes` INT UNSIGNED NOT NULL DEFAULT 30,
  `user_max_shortcuts` TINYINT UNSIGNED NOT NULL DEFAULT 20,
  `first_steps` TINYINT(1) NOT NULL DEFAULT 1,
  `quick_start` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`uni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%google_auth` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  `callback_url` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
)ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%bots` (
  `user_id` INT UNSIGNED NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  `offset` DECIMAL(4,3) NOT NULL DEFAULT 0,
  `persona` VARCHAR(16) NOT NULL DEFAULT 'balanced',
  `stance` VARCHAR(12) NOT NULL DEFAULT 'neutral',
  `tz_shift` TINYINT NOT NULL DEFAULT 0,
  `day_start` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `day_end` TINYINT UNSIGNED NOT NULL DEFAULT 23,
  `loner` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `last_action` INT UNSIGNED NOT NULL DEFAULT 0,
  `lang` VARCHAR(5) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`),
  KEY `universe` (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%bot_settings` (
  `universe` TINYINT UNSIGNED NOT NULL,
  `active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `factor` DECIMAL(4,2) NOT NULL DEFAULT 1.00,
  `spread` DECIMAL(4,2) NOT NULL DEFAULT 0.20,
  `radius` SMALLINT UNSIGNED NOT NULL DEFAULT 15,
  `pace` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `alliances` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `alliance_size` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `lang_shares` VARCHAR(255) NOT NULL DEFAULT '{"de":85,"en":15}',
  `last_tick` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_msg` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel` VARCHAR(8) NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `sender_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `sender_name` VARCHAR(64) NOT NULL DEFAULT '',
  `recipient_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `text` VARCHAR(2000) NOT NULL DEFAULT '',
  `quote_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `thread_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `source` VARCHAR(8) NOT NULL DEFAULT 'game',
  `discord_id` VARCHAR(32) NOT NULL DEFAULT '',
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  `deleted` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `room` (`channel`, `universe`, `ally_id`, `id`),
  KEY `dm` (`recipient_id`, `sender_id`, `id`),
  KEY `sender` (`sender_id`, `created`),
  KEY `thread` (`thread_id`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%chat_mute` (
  `user_id` INT UNSIGNED NOT NULL,
  `until` INT UNSIGNED NOT NULL DEFAULT 0,
  `reason` VARCHAR(255) NOT NULL DEFAULT '',
  `muted_by` INT UNSIGNED NOT NULL DEFAULT 0,
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%chat_reaction` (
  `message_id` BIGINT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `kind` VARCHAR(8) NOT NULL,
  PRIMARY KEY (`message_id`, `user_id`, `kind`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%chat_report` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `message_id` BIGINT UNSIGNED NOT NULL,
  `reporter_id` INT UNSIGNED NOT NULL,
  `reason` VARCHAR(255) NOT NULL DEFAULT '',
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` VARCHAR(10) NOT NULL DEFAULT 'open',
  `handled_by` VARCHAR(64) NOT NULL DEFAULT '',
  `discord_msg_id` VARCHAR(32) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `once` (`message_id`, `reporter_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%chat_read` (
  `user_id` INT UNSIGNED NOT NULL,
  `peer_id` INT UNSIGNED NOT NULL,
  `last_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `peer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%chat_group` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `name` VARCHAR(40) NOT NULL DEFAULT '',
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_group_member` (
  `group_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `joined` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `by_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `since` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`group_id`, `user_id`),
  KEY `user` (`user_id`, `joined`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%chat_settings` (
  `id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `enabled` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `swear_words` TEXT,
  `link_whitelist` TEXT,
  `bot_chat_recent` TEXT NULL,
  `max_len` SMALLINT UNSIGNED NOT NULL DEFAULT 400,
  `rate_count` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `rate_window` SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  `rate_gap` SMALLINT UNSIGNED NOT NULL DEFAULT 2,
  `rate_repeat` SMALLINT UNSIGNED NOT NULL DEFAULT 120,
  `threads` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `discord_token` VARCHAR(128) NOT NULL DEFAULT '',
  `discord_global_channel` VARCHAR(32) NOT NULL DEFAULT '',
  `discord_uni_channels` TEXT,
  `discord_admin_channel` VARCHAR(32) NOT NULL DEFAULT '',
  `discord_setup` TEXT,
  `discord_cursor` TEXT,
  `discord_last_sync` INT UNSIGNED NOT NULL DEFAULT 0,
  `bot_chat_idle` SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  `bot_chat_last` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%oauth_providers` (
  `provider` VARCHAR(16) NOT NULL,
  `enabled` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%login_tokens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `purpose` VARCHAR(16) NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires` INT UNSIGNED NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `data` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `user_purpose` (`user_id`, `purpose`),
  KEY `token_hash` (`token_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%security_settings` (
  `id` TINYINT UNSIGNED NOT NULL,
  `pw_min_len` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `pw_mixed` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `pw_common` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `max_failures` TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `lock_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 5,
  `twofa_players` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `twofa_staff` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `%PREFIX%security_settings` (`id`) VALUES (1);

CREATE TABLE `%PREFIX%backup_settings` (
  `id` TINYINT UNSIGNED NOT NULL,
  `interval_hours` SMALLINT UNSIGNED NOT NULL DEFAULT 24,
  `keep_local` SMALLINT UNSIGNED NOT NULL DEFAULT 7,
  `last_run` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_result` TEXT,
  `sftp_active` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `sftp_protocol` VARCHAR(5) NOT NULL DEFAULT 'sftp',
  `sftp_host` VARCHAR(255) NOT NULL DEFAULT '',
  `sftp_port` SMALLINT UNSIGNED NOT NULL DEFAULT 22,
  `sftp_user` VARCHAR(255) NOT NULL DEFAULT '',
  `sftp_pass` VARCHAR(255) NOT NULL DEFAULT '',
  `sftp_path` VARCHAR(255) NOT NULL DEFAULT '/backups',
  `sftp_hostkey` VARCHAR(64) NOT NULL DEFAULT '',
  `s3_active` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `s3_endpoint` VARCHAR(255) NOT NULL DEFAULT '',
  `s3_region` VARCHAR(64) NOT NULL DEFAULT '',
  `s3_bucket` VARCHAR(255) NOT NULL DEFAULT '',
  `s3_prefix` VARCHAR(255) NOT NULL DEFAULT 'ultimatexnova',
  `s3_key` VARCHAR(255) NOT NULL DEFAULT '',
  `s3_secret` VARCHAR(255) NOT NULL DEFAULT '',
  `dav_active` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `dav_url` VARCHAR(255) NOT NULL DEFAULT '',
  `dav_user` VARCHAR(255) NOT NULL DEFAULT '',
  `dav_pass` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `%PREFIX%backup_settings` (`id`) VALUES (1);

CREATE TABLE `%PREFIX%chat_bot_queue` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel` VARCHAR(8) NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `bot_id` INT UNSIGNED NOT NULL,
  `text` VARCHAR(400) NOT NULL,
  `due` INT UNSIGNED NOT NULL,
  `started` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `due` (`due`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%discord_auth` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  `redirect_url` VARCHAR(255) NOT NULL DEFAULT '',
  `callback_url` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%cronjobs` (
  `cronjobID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(32) NOT NULL,
  `isActive` TINYINT NOT NULL DEFAULT 1,
  `min` VARCHAR(32) NOT NULL,
  `hours` VARCHAR(32) NOT NULL,
  `dom` VARCHAR(32) NOT NULL,
  `month` VARCHAR(32) NOT NULL,
  `dow` VARCHAR(32) NOT NULL,
  `class` VARCHAR(32) NOT NULL,
  `nextTime` INT UNSIGNED DEFAULT NULL,
  `lock` VARCHAR(32) DEFAULT NULL,
  UNIQUE KEY `cronjobID` (`cronjobID`),
  KEY `isActive` (`isActive`,`nextTime`,`lock`,`cronjobID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%cronjobs_log` (
 `cronjobId` INT UNSIGNED NOT NULL,
 `executionTime` DATETIME NOT NULL,
 `lockToken` VARCHAR(32) NOT NULL,
 KEY `cronjobId` (`cronjobId`,`executionTime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `%PREFIX%diplo` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_1` INT UNSIGNED NOT NULL,
  `owner_2` INT UNSIGNED NOT NULL,
  `level` TINYINT UNSIGNED NOT NULL,
  `accept` TINYINT UNSIGNED NOT NULL,
  `accept_text` VARCHAR(255) NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `universe` (`universe`),
  KEY `owner_1` (`owner_1`,`owner_2`,`accept`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%fleets` (
  `fleet_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fleet_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_mission` TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `fleet_amount` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_array` TEXT,
  `fleet_universe` TINYINT UNSIGNED NOT NULL,
  `fleet_start_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_id` INT UNSIGNED NOT NULL,
  `fleet_start_galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_system` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_planet` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_type` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fleet_end_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_stay` INT NOT NULL DEFAULT 0,
  `fleet_end_id` INT UNSIGNED NOT NULL,
  `fleet_end_galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_system` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_planet` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_type` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fleet_target_obj` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_metal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_crystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_deuterium` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_darkmatter` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_wanted_resource` TINYINT UNSIGNED NOT NULL DEFAULT 0,
	`fleet_wanted_resource_amount` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_no_m_return` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_target_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_group` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_mess` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `start_time` INT UNSIGNED DEFAULT NULL,
  `fleet_busy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `hasCanceled` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`fleet_id`),
  KEY `fleet_target_owner` (`fleet_target_owner`,`fleet_mission`),
  KEY `fleet_owner` (`fleet_owner`,`fleet_mission`),
  KEY `fleet_group` (`fleet_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%trades` (
  `seller_fleet_id`  BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `buyer_fleet_id`  BIGINT UNSIGNED DEFAULT NULL,
	`buy_time` DATETIME,
	`transaction_type` TINYINT UNSIGNED NOT NULL DEFAULT 0,
	`filter_visibility` TINYINT UNSIGNED NOT NULL DEFAULT 0,
	`filter_flighttime` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0,
	`ex_resource_type` TINYINT UNSIGNED NOT NULL DEFAULT 0,
	`ex_resource_amount` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
	PRIMARY KEY (`seller_fleet_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%fleet_event` (
  `fleetID` INT NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `lock` VARCHAR(32) DEFAULT NULL,
  PRIMARY KEY (`fleetID`),
  KEY `lock` (`lock`,`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mode` TINYINT UNSIGNED NOT NULL,
  `admin` INT UNSIGNED NOT NULL,
  `target` INT NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `data` TEXT NOT NULL,
  `universe` TINYINT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `mode` (`mode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%log_fleets` (
  `fleet_id` BIGINT UNSIGNED NOT NULL,
  `fleet_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_mission` TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `fleet_amount` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_array` TEXT,
  `fleet_universe` TINYINT UNSIGNED NOT NULL,
  `fleet_start_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_id` INT UNSIGNED NOT NULL,
  `fleet_start_galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_system` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_planet` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_start_type` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fleet_end_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_stay` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_id` INT UNSIGNED NOT NULL,
  `fleet_end_galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_system` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_planet` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_end_type` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `fleet_target_obj` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_metal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_crystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_deuterium` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_resource_darkmatter` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
	`fleet_wanted_resource` TINYINT UNSIGNED NOT NULL DEFAULT 0,
	`fleet_wanted_resource_amount` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
	`fleet_no_m_return` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_target_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_group` VARCHAR(15) NOT NULL DEFAULT '0',
  `fleet_mess` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `start_time` INT UNSIGNED DEFAULT NULL,
  `fleet_busy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_state` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`fleet_id`),
  KEY `BashRule` (`fleet_owner`,`fleet_end_id`,`fleet_start_time`,`fleet_mission`,`fleet_state`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%lostpassword` (
  `user_id` INT UNSIGNED NOT NULL,
  `key` VARCHAR(32) NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `has_changed` TINYINT NOT NULL DEFAULT 0,
  `from_ip` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`key`),
  UNIQUE KEY `user_id` (`user_id`,`key`,`time`,`has_changed`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%messages` (
  `message_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `message_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_sender` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_time` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_type` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `message_from` VARCHAR(128) DEFAULT NULL,
  `message_subject` VARCHAR(255) DEFAULT NULL,
  `message_text` MEDIUMTEXT CHARACTER SET utf8mb4,
  `message_unread` TINYINT(4) NOT NULL DEFAULT 1,
  `message_universe` TINYINT UNSIGNED NOT NULL,
  `message_deleted` INT UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`message_id`),
  KEY `message_sender` (`message_sender`),
  KEY `message_deleted` (`message_deleted`),
  KEY `message_owner` (`message_owner`,`message_type`,`message_unread`,`message_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%multi` (
  `multi_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  PRIMARY KEY (`multi_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user` VARCHAR(64) NOT NULL,
  `date` INT UNSIGNED NOT NULL,
  `title` VARCHAR(64) NOT NULL,
  `text` TEXT NOT NULL,
  `scope` VARCHAR(8) NOT NULL DEFAULT 'both',
  `style` VARCHAR(8) NOT NULL DEFAULT 'default',
  `on_login` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `category` VARCHAR(16) NOT NULL DEFAULT 'general',
  `lang` VARCHAR(4) NOT NULL DEFAULT 'de',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%news_lang` (
  `news_id` INT UNSIGNED NOT NULL,
  `lang` VARCHAR(4) NOT NULL,
  `title` VARCHAR(64) NOT NULL,
  `text` TEXT NOT NULL,
  PRIMARY KEY (`news_id`, `lang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%news_closed` (
  `account_id` INT UNSIGNED NOT NULL,
  `news_key` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`account_id`, `news_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%notes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `owner` INT UNSIGNED DEFAULT NULL,
  `time` INT UNSIGNED DEFAULT NULL,
  `priority` TINYINT UNSIGNED DEFAULT 1,
  `title` VARCHAR(32) DEFAULT NULL,
  `text` TEXT,
  `universe` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `universe` (`universe`),
  KEY `owner` (`owner`,`time`,`priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%planets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) DEFAULT 'Hauptplanet',
  `id_owner` INT UNSIGNED DEFAULT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  `galaxy` TINYINT NOT NULL DEFAULT 0,
  `system` SMALLINT NOT NULL DEFAULT 0,
  `planet` TINYINT NOT NULL DEFAULT 0,
  `last_update` INT DEFAULT NULL,
  `planet_type` ENUM('1','3') NOT NULL DEFAULT '1',
  `destroyed` INT NOT NULL DEFAULT 0,
  `b_building` INT NOT NULL DEFAULT 0,
  `b_building_id` TEXT,
  `b_shipyard` INT NOT NULL DEFAULT 0,
  `b_shipyard_id` TEXT,
  `b_shipyard_plus` INT NOT NULL DEFAULT 0,
  `image` VARCHAR(32) NOT NULL DEFAULT 'normaltempplanet01',
  `diameter` INT UNSIGNED NOT NULL DEFAULT 12800,
  `field_current` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `field_max` SMALLINT UNSIGNED NOT NULL DEFAULT 163,
  `temp_min` INT NOT NULL DEFAULT -17,
  `temp_max` INT NOT NULL DEFAULT 23,
  `eco_hash` VARCHAR(32) NOT NULL DEFAULT '',
  `metal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `metal_perhour` DOUBLE NOT NULL DEFAULT 0,
  `metal_max` DOUBLE UNSIGNED DEFAULT 100000,
  `crystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `crystal_perhour` DOUBLE NOT NULL DEFAULT 0,
  `crystal_max` DOUBLE UNSIGNED DEFAULT 100000,
  `deuterium` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `deuterium_perhour` DOUBLE NOT NULL DEFAULT 0,
  `deuterium_max` DOUBLE UNSIGNED DEFAULT 100000,
  `energy_used` DOUBLE NOT NULL DEFAULT 0,
  `energy` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `metal_mine` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `crystal_mine` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `deuterium_synthesizer` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `solar_plant` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `fusion_plant` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `robot_factory` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `nanite_factory` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `shipyard` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `metal_storage` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `crystal_storage` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `deuterium_tank` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `research_lab` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `terraformer` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `university` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_deposit` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `missile_silo` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `lunar_base` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `phalanx` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `jump_gate` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `small_cargo` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `big_cargo` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `light_hunter` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `heavy_hunter` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `cruiser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `battle_ship` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `colony_ship` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `recycler` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `espionage_probe` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `bomber_ship` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `solar_satellite` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `destroyer` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `death_star` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `battle_cruiser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `black_moon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `ev_transporter` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `star_crasher` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `giga_recycler` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `dm_ship` BIGINT NOT NULL DEFAULT 0,
  `orbital_station` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `rocket_launcher` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `light_laser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `heavy_laser` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `gauss_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `ion_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `plasma_turret` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `small_protection_shield` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `planet_protector` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `big_protection_shield` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `graviton_cannon` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `interceptor_misil` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `interplanetary_misil` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `metal_mine_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `crystal_mine_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `deuterium_synthesizer_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `solar_plant_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `fusion_plant_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `solar_satellite_percent` ENUM('0','1','2','3','4','5','6','7','8','9','10') NOT NULL DEFAULT '10',
  `last_jump_time` INT NOT NULL DEFAULT 0,
  `debris_metal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `debris_crystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `id_moon` INT NOT NULL DEFAULT 0,
  `is_bot` BOOLEAN NOT NULL DEFAULT 0,
  `last_relocate` INT NOT NULL DEFAULT 0,
  `version` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `id_moon` (`id_moon`),
  KEY `id_owner` (`id_owner`),
  KEY `destroyed` (`destroyed`),
  KEY `universe` (`universe`,`galaxy`,`system`,`planet`,`planet_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%raports` (
  `rid` VARCHAR(32) NOT NULL,
  `raport` longtext NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `attacker` VARCHAR(255) NOT NULL DEFAULT '',
  `defender` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`rid`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%records` (
  `user_id` INT UNSIGNED NOT NULL,
  `element_id` SMALLINT UNSIGNED NOT NULL,
  `level` BIGINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%session` (
  `sessionID` VARCHAR(32) NOT NULL,
  `userID` INT UNSIGNED NOT NULL,
  `userIP` VARCHAR(40) NOT NULL,
  `lastonline` INT UNSIGNED NOT NULL,
  `created` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`sessionID`)
) ENGINE=MEMORY DEFAULT CHARSET=utf8;

CREATE TABLE `%PREFIX%shortcuts` (
  `shortcut_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(32) NOT NULL,
  `galaxy` TINYINT UNSIGNED NOT NULL,
  `system` SMALLINT UNSIGNED NOT NULL,
  `planet` TINYINT UNSIGNED NOT NULL,
  `type` TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (`shortcut_id`),
  KEY `owner_id` (`owner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%user_points` (
  `id_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `id_ally` INT UNSIGNED NOT NULL DEFAULT 0,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `tech_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `tech_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `tech_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `tech_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `build_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `build_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `build_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `build_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `defs_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `defs_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `defs_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `defs_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `total_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `total_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY `id_owner` (`id_owner`),
  KEY `universe` (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%alliance_points` (
  `id_ally` INT UNSIGNED NOT NULL DEFAULT 0,
  `id_owner` INT UNSIGNED NOT NULL DEFAULT 0,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `tech_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `tech_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `tech_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `tech_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `build_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `build_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `build_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `build_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `defs_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `defs_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `defs_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `defs_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `fleet_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `fleet_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `total_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_old_rank` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_points` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `total_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY `id_ally` (`id_ally`),
  KEY `universe` (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%system` (
  `dbVersion` INT NOT NULL,
  `asset_rev` INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%ticket` (
  `ticket_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `universe` TINYINT UNSIGNED NOT NULL,
  `owner_id` INT UNSIGNED NOT NULL,
  `category_id` TINYINT UNSIGNED NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `status` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `time` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`ticket_id`),
  KEY `owner_id` (`owner_id`),
  KEY `universe` (`universe`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%ticket_answer` (
  `answer_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_id` INT UNSIGNED NOT NULL,
  `owner_name` VARCHAR(32) NOT NULL,
  `ticket_id` INT UNSIGNED NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` mediumtext NOT NULL,
  PRIMARY KEY (`answer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%ticket_category` (
  `category_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%topkb` (
  `rid` VARCHAR(32) NOT NULL,
  `units` DOUBLE UNSIGNED NOT NULL,
  `result` VARCHAR(1) NOT NULL,
  `time` INT UNSIGNED NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  KEY `time` (`universe`,`rid`,`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `%PREFIX%accounts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(64) DEFAULT NULL,
  `username` VARCHAR(32) NOT NULL DEFAULT '',
  `password` VARCHAR(255) NOT NULL DEFAULT '',
  `auto_password` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `guest` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `lang` VARCHAR(5) NOT NULL DEFAULT 'de',
  `theme_color` VARCHAR(7) NOT NULL DEFAULT '',
  `bg_img` VARCHAR(55) NOT NULL DEFAULT '',
  `newsletter` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `newsletter_token` CHAR(32) NOT NULL DEFAULT '',
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_login` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,                    -- 0
  `username` VARCHAR(32) NOT NULL DEFAULT '',                   -- 1
  `password` VARCHAR(60) NOT NULL DEFAULT '',                   -- 2
  `email` VARCHAR(64) NOT NULL DEFAULT '',                      -- 3
  `email_2` VARCHAR(64) NOT NULL DEFAULT '',                    -- 4
  `child_of` INT NOT NULL DEFAULT 0,
  `lang` VARCHAR(5) NOT NULL DEFAULT 'de',                      -- 5
  `authattack` TINYINT NOT NULL DEFAULT 0,                      -- 6
  `authlevel` TINYINT NOT NULL DEFAULT 0,                       -- 7
  `rights` TEXT,                                                -- 8
  `id_planet` INT UNSIGNED NOT NULL DEFAULT 0,                  -- 9
  `universe` TINYINT UNSIGNED NOT NULL,                         -- 10
  `galaxy` TINYINT UNSIGNED NOT NULL DEFAULT 0,                 -- 11
  `system` SMALLINT UNSIGNED NOT NULL DEFAULT 0,                -- 12
  `planet` TINYINT UNSIGNED NOT NULL DEFAULT 0,                 -- 13
  `darkmatter` DOUBLE NOT NULL DEFAULT 0,                       -- 14
  `user_lastip` VARCHAR(40) NOT NULL DEFAULT '',                -- 15
  `ip_at_reg` VARCHAR(40) NOT NULL DEFAULT '',                  -- 16
  `register_time` INT UNSIGNED NOT NULL DEFAULT 0,                       -- 17
  `onlinetime` INT NOT NULL DEFAULT 0,                          -- 18
  `daily_bonus_day` INT UNSIGNED NOT NULL DEFAULT 0,
  `daily_bonus_streak` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `bg_img` VARCHAR(55) NOT NULL DEFAULT '',
  `banner_style` VARCHAR(16) NOT NULL DEFAULT '',
  `timezone` VARCHAR(32) NOT NULL DEFAULT 'Europe/London',      -- 19
  `planet_sort` TINYINT NOT NULL DEFAULT 0,                     -- 20
  `planet_sort_order` TINYINT NOT NULL DEFAULT 0,               -- 21
  `spio_anz` INT UNSIGNED NOT NULL DEFAULT 1,                   -- 22
  `settings_fleetactions` TINYINT UNSIGNED NOT NULL DEFAULT 3,  -- 23
  `settings_esp` TINYINT NOT NULL DEFAULT 1,                    -- 24
  `settings_wri` TINYINT NOT NULL DEFAULT 1,                    -- 25
  `settings_bud` TINYINT NOT NULL DEFAULT 1,                    -- 26
  `settings_mis` TINYINT NOT NULL DEFAULT 1,                    -- 27
  `settings_blockPM` TINYINT NOT NULL DEFAULT 0,                -- 28
  `vacation_mode` TINYINT NOT NULL DEFAULT 0,                   -- 29
  `vacation_until` INT UNSIGNED NOT NULL DEFAULT 0,                      -- 30
  `delete_mode` INT NOT NULL DEFAULT 0,                         -- 31
  `b_tech_planet` INT UNSIGNED NOT NULL DEFAULT 0,              -- 32
  `b_tech` INT UNSIGNED NOT NULL DEFAULT 0,                     -- 33
  `b_tech_id` SMALLINT UNSIGNED NOT NULL DEFAULT 0,             -- 34
  `b_tech_queue` TEXT,                                          -- 35
  `spy_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,               -- 36
  `computer_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,          -- 37
  `military_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,          -- 38
  `armor_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,             -- 39
  `shield_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,            -- 40
  `energy_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,            -- 41
  `hyperspace_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,        -- 42
  `combustion_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,        -- 43
  `impulse_motor_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,     -- 44
  `hyperspace_motor_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,  -- 45
  `laser_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,             -- 46
  `ion_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,               -- 47
  `plasma_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,            -- 48
  `intergalactic_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,     -- 49
  `expedition_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,        -- 50
  `metal_proc_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,        -- 51
  `crystal_proc_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,      -- 52
  `deuterium_proc_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,    -- 53
  `graviton_tech` TINYINT UNSIGNED NOT NULL DEFAULT 0,          -- 54
  `ally_id` INT UNSIGNED NOT NULL DEFAULT 0,                    -- 55
  `ally_register_time` INT UNSIGNED NOT NULL DEFAULT 0,                  -- 56
  `ally_rank_id` INT UNSIGNED NOT NULL DEFAULT 0,               -- 57
  `rpg_geologist` TINYINT UNSIGNED NOT NULL DEFAULT 0,          -- 58
  `rpg_admiral` TINYINT NOT NULL DEFAULT 0,                     -- 59
  `rpg_engineer` TINYINT NOT NULL DEFAULT 0,                    -- 60
  `rpg_technocrat` TINYINT NOT NULL DEFAULT 0,                  -- 61
  `rpg_espion` TINYINT NOT NULL DEFAULT 0,                      -- 62
  `rpg_constructor` TINYINT NOT NULL DEFAULT 0,                 -- 63
  `rpg_scientist` TINYINT NOT NULL DEFAULT 0,                   -- 64
  `rpg_commander` TINYINT NOT NULL DEFAULT 0,                   -- 65
  `rpg_stocker` TINYINT NOT NULL DEFAULT 0,                     -- 66
  `rpg_defender` TINYINT NOT NULL DEFAULT 0,                    -- 67
  `rpg_destructor` TINYINT NOT NULL DEFAULT 0,                  -- 68
  `rpg_general` TINYINT NOT NULL DEFAULT 0,                     -- 69
  `rpg_bunker` TINYINT NOT NULL DEFAULT 0,                      -- 70
  `rpg_raider` TINYINT NOT NULL DEFAULT 0,                      -- 71
  `rpg_emperor` TINYINT NOT NULL DEFAULT 0,                     -- 72
  `bana` TINYINT NOT NULL DEFAULT 0,                            -- 73
  `banaday` INT NOT NULL DEFAULT 0,                             -- 74
  `hof` TINYINT NOT NULL DEFAULT 1,
  `spy_message_mode` TINYINT NOT NULL DEFAULT 0,
  `wons` INT UNSIGNED NOT NULL DEFAULT 0,
  `loos` INT UNSIGNED NOT NULL DEFAULT 0,
  `draws` INT UNSIGNED NOT NULL DEFAULT 0,
  `kbmetal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `kbcrystal` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `lostunits` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `desunits` DOUBLE UNSIGNED NOT NULL DEFAULT 0,
  `uctime` INT UNSIGNED NOT NULL DEFAULT 0,
  `setmail` INT NOT NULL DEFAULT 0,
  `dm_attack` INT NOT NULL DEFAULT 0,
  `dm_defensive` INT NOT NULL DEFAULT 0,
  `dm_buildtime` INT NOT NULL DEFAULT 0,
  `dm_researchtime` INT NOT NULL DEFAULT 0,
  `dm_resource` INT NOT NULL DEFAULT 0,
  `dm_energie` INT NOT NULL DEFAULT 0,
  `dm_fleettime` INT NOT NULL DEFAULT 0,
  `ref_id` INT NOT NULL DEFAULT 0,
  `ref_bonus` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `inactive_mail` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `user_secret_question_id` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `user_secret_question_answer` VARCHAR(255) NOT NULL DEFAULT '',
  `show_fleets_active` BOOLEAN NOT NULL DEFAULT 1,
  `show_news_active` BOOLEAN NOT NULL DEFAULT 1,
  `last_collect_mine_time` INT NOT NULL DEFAULT 0,
  `email_verified` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `twofa_mail` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `theme_color` VARCHAR(7) NOT NULL DEFAULT '',
  `email_verify_key` VARCHAR(32) NOT NULL DEFAULT '',
  `is_bot` BOOLEAN NOT NULL DEFAULT 0,
  `account_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `onboarding` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `first_steps` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `areas_seen` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`),
  KEY `authlevel` (`authlevel`),
  KEY `ref_bonus` (`ref_bonus`),
  KEY `universe` (`universe`,`username`,`password`,`onlinetime`,`authlevel`),
  KEY `ally_id` (`ally_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%remember_me`(
    `id`               INT UNSIGNED AUTO_INCREMENT,
    `selector`         VARCHAR(255) NOT NULL,
    `hashed_validator` VARCHAR(255) NOT NULL,
    `expiration_date`  INT UNSIGNED NOT NULL,
    `user_id`          INT UNSIGNED NOT NULL,
    `universe`         INT NOT NULL,
     PRIMARY KEY(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%users_to_acs` (
  `user_id` INT UNSIGNED NOT NULL,
  `acs_id` INT UNSIGNED NOT NULL,
  KEY `user_id` (`user_id`),
  KEY `acs_id` (`acs_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%users_to_topkb` (
  `rid` VARCHAR(32) NOT NULL,
  `uid` INT UNSIGNED NOT NULL,
  `username` VARCHAR(128) NOT NULL,
  `role` TINYINT NOT NULL,
  KEY `rid` (`rid`,`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%users_valid` (
 `validation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
 `username` VARCHAR(64) NOT NULL,
 `validation_key` VARCHAR(32) NOT NULL,
 `password` VARCHAR(60) NOT NULL,
 `email` VARCHAR(64) NOT NULL,
 `date` INT UNSIGNED NOT NULL,
 `ip` VARCHAR(40) NOT NULL,
 `language` VARCHAR(3) NOT NULL,
 `universe` TINYINT UNSIGNED NOT NULL,
 `referral_id` INT DEFAULT NULL,
 `external_auth_uid` VARCHAR(128) DEFAULT NULL,
 `external_auth_method` VARCHAR(32) DEFAULT NULL,
 `user_secret_question_id` TINYINT UNSIGNED NOT NULL DEFAULT 0,
 `user_secret_question_answer` VARCHAR(255) NOT NULL DEFAULT '',
 PRIMARY KEY (`validation_id`,`validation_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%vars` (
  `element_id` SMALLINT UNSIGNED NOT NULL,                    --  0
  `name` VARCHAR(32) NOT NULL,                                --  1
  `class` INT NOT NULL,                                       --  2
  `on_planet_type` set('1','3') NOT NULL,                     --  3
  `one_per_planet` TINYINT NOT NULL,                          --  4
  `factor` FLOAT NOT NULL,                                    --  5
  `max_level` INT DEFAULT NULL,                               --  6
  `cost901` BIGINT UNSIGNED NOT NULL DEFAULT 0,               --  7
  `cost902` BIGINT UNSIGNED NOT NULL DEFAULT 0,               --  8
  `cost903` BIGINT UNSIGNED NOT NULL DEFAULT 0,               --  9
  `cost911` BIGINT UNSIGNED NOT NULL DEFAULT 0,               --  10
  `cost921` BIGINT UNSIGNED NOT NULL DEFAULT 0,               --  11
  `consumption1` INT UNSIGNED DEFAULT NULL,                   --  12
  `consumption2` INT UNSIGNED DEFAULT NULL,                   --  13
  `speed_tech` INT UNSIGNED DEFAULT NULL,                     --  14
  `speed1` INT UNSIGNED DEFAULT NULL,                         --  15
  `speed2` INT UNSIGNED DEFAULT NULL,                         --  16
  `speed2_tech` INT UNSIGNED DEFAULT NULL,                    --  17
  `speed2_on_level` INT UNSIGNED DEFAULT NULL,                --  18
  `speed3_tech` INT UNSIGNED DEFAULT NULL,                    --  19
  `speed3_on_level` INT UNSIGNED DEFAULT NULL,                --  20
  `capacity` INT UNSIGNED DEFAULT NULL,                       --  21
  `attack` INT UNSIGNED DEFAULT NULL,                         --  22
  `defend` INT UNSIGNED DEFAULT NULL,                         --  23
  `time_bonus` INT UNSIGNED DEFAULT NULL,                     --  24
  `bonus_attack` FLOAT NOT NULL DEFAULT 0.00,                 --  25
  `bonus_defensive` FLOAT NOT NULL DEFAULT 0.00,              --  26
  `bonus_shield` FLOAT NOT NULL DEFAULT 0.00,                 --  27
  `bonus_build_time` FLOAT NOT NULL DEFAULT 0.00,             --  28
  `bonus_research_time` FLOAT NOT NULL DEFAULT 0.00,          --  29
  `bonus_ship_time` FLOAT NOT NULL DEFAULT 0.00,              --  30
  `bonus_defensive_time` FLOAT NOT NULL DEFAULT 0.00,         --  31
  `bonus_resource` FLOAT NOT NULL DEFAULT 0.00,               --  32
  `bonus_energy` FLOAT NOT NULL DEFAULT 0.00,                 --  33
  `bonus_resource_storage` FLOAT NOT NULL DEFAULT 0.00,       --  34
  `bonus_ship_storage` FLOAT NOT NULL DEFAULT 0.00,           --  35
  `bonus_fly_time` FLOAT NOT NULL DEFAULT 0.00,               --  36
  `bonus_fleet_slots` FLOAT NOT NULL DEFAULT 0.00,            --  37
  `bonus_planets` FLOAT NOT NULL DEFAULT 0.00,                --  38
  `bonus_spy_power` FLOAT NOT NULL DEFAULT 0.00,              --  39
  `bonus_expedition` FLOAT NOT NULL DEFAULT 0.00,             --  40
  `bonus_gate_cool_time` FLOAT NOT NULL DEFAULT 0.00,         --  41
  `bonus_more_found` FLOAT NOT NULL DEFAULT 0.00,             --  42
  `bonus_attack_unit` SMALLINT NOT NULL DEFAULT 0,            --  43
  `bonus_defensive_unit` SMALLINT NOT NULL DEFAULT 0,         --  44
  `bonus_shield_unit` SMALLINT NOT NULL DEFAULT 0,            --  45
  `bonus_build_time_unit` SMALLINT NOT NULL DEFAULT 0,        --  46
  `bonus_research_time_unit` SMALLINT NOT NULL DEFAULT 0,     --  47
  `bonus_ship_time_unit` SMALLINT NOT NULL DEFAULT 0,         --  48
  `bonus_defensive_time_unit` SMALLINT NOT NULL DEFAULT 0,    --  49
  `bonus_resource_unit` SMALLINT NOT NULL DEFAULT 0,          --  50
  `bonus_energy_unit` SMALLINT NOT NULL DEFAULT 0,            --  51
  `bonus_resource_storage_unit` SMALLINT NOT NULL DEFAULT 0,  --  52
  `bonus_ship_storage_unit` SMALLINT NOT NULL DEFAULT 0,      --  53
  `bonus_fly_time_unit` SMALLINT NOT NULL DEFAULT 0,          --  54
  `bonus_fleet_slots_unit` SMALLINT NOT NULL DEFAULT 0,       --  55
  `bonus_planets_unit` SMALLINT NOT NULL DEFAULT 0,           --  56
  `bonus_spy_power_unit` SMALLINT NOT NULL DEFAULT 0,         --  57
  `bonus_expedition_unit` SMALLINT NOT NULL DEFAULT 0,        --  58
  `bonus_gate_cool_time_unit` SMALLINT NOT NULL DEFAULT 0,    --  59
  `bonus_more_found_unit` SMALLINT NOT NULL DEFAULT 0,        --  60
  `speed_fleet_factor` FLOAT DEFAULT NULL,                    --  61
  `production901` VARCHAR(255) DEFAULT NULL,                  --  62
  `production902` VARCHAR(255) DEFAULT NULL,                  --  63
  `production903` VARCHAR(255) DEFAULT NULL,                  --  64
  `production911` VARCHAR(255) DEFAULT NULL,                  --  65
  `production921` VARCHAR(255) DEFAULT NULL,                  --  66
  `storage901` VARCHAR(255) DEFAULT NULL,                     --  67
  `storage902` VARCHAR(255) DEFAULT NULL,                     --  68
  `storage903` VARCHAR(255) DEFAULT NULL,                     --  69
  PRIMARY KEY (`element_id`),
  KEY `class` (`class`)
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

CREATE TABLE `%PREFIX%vars_rapidfire` (
  `element_id` INT NOT NULL,
  `rapidfire_id` INT NOT NULL,
  `shoots` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `rapidfire_id` (`rapidfire_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%vars_rapidfire_default` (
  `element_id` INT NOT NULL,
  `rapidfire_id` INT NOT NULL,
  `shoots` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `rapidfire_id` (`rapidfire_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%vars_requirements` (
  `element_id` INT NOT NULL,
  `require_id` INT NOT NULL,
  `require_level` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `require_id` (`require_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `%PREFIX%vars_requirements_default` (
  `element_id` INT NOT NULL,
  `require_id` INT NOT NULL,
  `require_level` INT NOT NULL,
  KEY `element_id` (`element_id`),
  KEY `require_id` (`require_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `%PREFIX%config` (`uni`, `version`, `uni_name`, `game_name`) VALUES
(1, '%VERSION%', '', 'ultimateXnova');

INSERT INTO `%PREFIX%google_auth` (`callback_url`) VALUES
('http://localhost/index.php?page=googleAuth&mode=callBack');

INSERT INTO `%PREFIX%discord_auth` (`callback_url`) VALUES
('');

INSERT INTO `%PREFIX%colony_settings` (`metal_start`) VALUES (500);

INSERT INTO `%PREFIX%cronjobs` (`cronjobID`, `name`, `isActive`, `min`, `hours`, `dom`, `month`, `dow`, `class`, `nextTime`, `lock`) VALUES
(NULL, 'referral', 1, '0,30', '*', '*', '*', '*', 'ReferralCronjob', 0, NULL),
(NULL, 'statistic', 1, '*/3', '*', '*', '*', '*', 'StatisticCronjob', 0, NULL),
(NULL, 'daily', 1, '25', '2', '*', '*', '*', 'DailyCronjob', 0, NULL),
(NULL, 'cleaner', 1, '45', '2', '*', '*', '6', 'CleanerCronjob', 0, NULL),
(NULL, 'inactive', 1, '30', '1', '*', '*', '0,3,6', 'InactiveMailCronjob', 0, NULL),
(NULL, 'databasedump', 1, '30', '1', '*', '*', '1', 'DumpCronjob', 0, NULL),
(NULL, 'bots', 1, '*/5', '*', '*', '*', '*', 'BotCronjob', 0, NULL),
(NULL, 'backup', 1, '7', '*', '*', '*', '*', 'BackupCronjob', 0, NULL);

INSERT INTO `%PREFIX%chat_settings` (`id`) VALUES (1);

CREATE TABLE `%PREFIX%stats_visits` (
  `day` DATE NOT NULL,
  `page` VARCHAR(24) NOT NULL,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `uniques` INT UNSIGNED NOT NULL DEFAULT 0,
  `mobile` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`day`, `page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%stats_seen` (
  `day` DATE NOT NULL,
  `hash` BINARY(16) NOT NULL,
  PRIMARY KEY (`day`, `hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%stats_salt` (
  `day` DATE NOT NULL,
  `salt` BINARY(16) NOT NULL,
  PRIMARY KEY (`day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%stats_referrers` (
  `day` DATE NOT NULL,
  `host` VARCHAR(100) NOT NULL,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`day`, `host`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE `%PREFIX%stats_active` (
  `day` DATE NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `hits` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`day`, `universe`, `user_id`),
  KEY `user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `%PREFIX%system` (`dbVersion`) VALUES
(%DB_VERSION%);

INSERT INTO `%PREFIX%ticket_category` (`category_id`, `name`) VALUES
(1, 'Support'),
(99, 'Fehlerbericht');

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

INSERT INTO `%PREFIX%vars_default`
SELECT * FROM `%PREFIX%vars`;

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

INSERT INTO `%PREFIX%vars_rapidfire_default`
SELECT * FROM `%PREFIX%vars_rapidfire`;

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

INSERT INTO `%PREFIX%vars_requirements_default`
SELECT * FROM `%PREFIX%vars_requirements`;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
