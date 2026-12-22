-- Bots: per-bot personality and per-universe settings, plus the cronjob that
-- lets them play. Statements are separated by ';' + newline.
CREATE TABLE IF NOT EXISTS `%PREFIX%bots` (
  `user_id` INT UNSIGNED NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL,
  `offset` DECIMAL(4,3) NOT NULL DEFAULT 0,
  `persona` VARCHAR(16) NOT NULL DEFAULT 'balanced',
  `tz_shift` TINYINT NOT NULL DEFAULT 0,
  `day_start` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `day_end` TINYINT UNSIGNED NOT NULL DEFAULT 23,
  `loner` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `last_action` INT UNSIGNED NOT NULL DEFAULT 0,
  `lang` VARCHAR(5) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`),
  KEY `universe` (`universe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%bot_settings` (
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
INSERT INTO `%PREFIX%cronjobs` (`cronjobID`, `name`, `isActive`, `min`, `hours`, `dom`, `month`, `dow`, `class`, `nextTime`, `lock`) VALUES (NULL, 'bots', 1, '*/5', '*', '*', '*', '*', 'BotCronjob', 0, NULL),
(NULL, 'backup', 1, '7', '*', '*', '*', '*', 'BackupCronjob', 0, NULL);
-- New chat (global / universe / alliance / direct messages), filters, mutes, reports, Discord bridge
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_msg` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `channel` VARCHAR(8) NOT NULL,
  `universe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ally_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `sender_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `sender_name` VARCHAR(64) NOT NULL DEFAULT '',
  `recipient_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `text` VARCHAR(1000) NOT NULL DEFAULT '',
  `source` VARCHAR(8) NOT NULL DEFAULT 'game',
  `discord_id` VARCHAR(32) NOT NULL DEFAULT '',
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  `deleted` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `room` (`channel`, `universe`, `ally_id`, `id`),
  KEY `dm` (`recipient_id`, `sender_id`, `id`),
  KEY `sender` (`sender_id`, `created`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_mute` (
  `user_id` INT UNSIGNED NOT NULL,
  `until` INT UNSIGNED NOT NULL DEFAULT 0,
  `reason` VARCHAR(255) NOT NULL DEFAULT '',
  `muted_by` INT UNSIGNED NOT NULL DEFAULT 0,
  `created` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_report` (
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
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_read` (
  `user_id` INT UNSIGNED NOT NULL,
  `peer_id` INT UNSIGNED NOT NULL,
  `last_id` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `peer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_settings` (
  `id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `enabled` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `swear_words` TEXT,
  `link_whitelist` TEXT,
  `max_len` SMALLINT UNSIGNED NOT NULL DEFAULT 400,
  `rate_count` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `rate_window` SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  `discord_token` VARCHAR(128) NOT NULL DEFAULT '',
  `discord_global_channel` VARCHAR(32) NOT NULL DEFAULT '',
  `discord_uni_channels` TEXT,
  `discord_admin_channel` VARCHAR(32) NOT NULL DEFAULT '',
  `discord_cursor` TEXT,
  `discord_last_sync` INT UNSIGNED NOT NULL DEFAULT 0,
  `bot_chat_idle` SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  `bot_chat_last` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS `%PREFIX%oauth_providers` (
  `provider` VARCHAR(16) NOT NULL,
  `enabled` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `client_id` VARCHAR(255) NOT NULL DEFAULT '',
  `client_secret` VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `%PREFIX%login_tokens` (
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

CREATE TABLE IF NOT EXISTS `%PREFIX%security_settings` (
  `id` TINYINT UNSIGNED NOT NULL,
  `pw_min_len` TINYINT UNSIGNED NOT NULL DEFAULT 8,
  `pw_mixed` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `pw_common` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `max_failures` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `lock_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 15,
  `twofa_players` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `twofa_staff` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `%PREFIX%security_settings` (`id`) VALUES (1);

CREATE TABLE IF NOT EXISTS `%PREFIX%backup_settings` (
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

CREATE TABLE IF NOT EXISTS `%PREFIX%chat_bot_queue` (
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
INSERT IGNORE INTO `%PREFIX%chat_settings` (`id`) VALUES (1);
ALTER TABLE `%PREFIX%users` ADD `email_verified` TINYINT UNSIGNED NOT NULL DEFAULT 0, ADD `email_verify_key` VARCHAR(32) NOT NULL DEFAULT '', ADD `twofa_mail` TINYINT UNSIGNED NOT NULL DEFAULT 0;
UPDATE `%PREFIX%users` SET `email_verified` = 1;

-- team-only category for automatic error reports
INSERT IGNORE INTO `%PREFIX%ticket_category` (`category_id`, `name`) VALUES (99, 'Fehlerbericht');
-- earlier error reports were filed under the player's account and were visible to the player
UPDATE `%PREFIX%ticket` SET `category_id` = 99 WHERE `subject` IN ('ERROR', 'WARNING', 'PARSING ERROR', 'NOTICE', 'CORE ERROR', 'CORE WARNING', 'COMPILE ERROR', 'COMPILE WARNING', 'USER ERROR', 'USER WARNING', 'USER NOTICE', 'RECOVERABLE ERROR', 'DEPRECATED ERROR');

-- key colour of the interface per universe, optionally chosen by the player
ALTER TABLE `%PREFIX%config` ADD `theme_color` VARCHAR(7) NOT NULL DEFAULT '#ff8000', ADD `theme_user_choice` TINYINT UNSIGNED NOT NULL DEFAULT 1;
ALTER TABLE `%PREFIX%users` ADD `theme_color` VARCHAR(7) NOT NULL DEFAULT '';

-- background per universe ('' = by key colour, an image name or custom:<file>); players: '' = like the universe
ALTER TABLE `%PREFIX%config` ADD `theme_background` VARCHAR(255) NOT NULL DEFAULT '';
UPDATE `%PREFIX%users` SET `bg_img` = '' WHERE `bg_img` IS NULL OR CHAR_LENGTH(`bg_img`) > 55;
ALTER TABLE `%PREFIX%users` MODIFY `bg_img` VARCHAR(55) NOT NULL DEFAULT '';
UPDATE `%PREFIX%users` SET `bg_img` = '' WHERE `bg_img` = 'mars';

-- conversations the bots used lately (no early repeats)
ALTER TABLE `%PREFIX%chat_settings` ADD `bot_chat_recent` TEXT NULL;

-- one account for every universe: login data lives here, players per universe point to it
CREATE TABLE IF NOT EXISTS `%PREFIX%accounts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(64) NOT NULL,
  `username` VARCHAR(32) NOT NULL DEFAULT '',
  `password` VARCHAR(255) NOT NULL DEFAULT '',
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
ALTER TABLE `%PREFIX%users` ADD `account_id` INT UNSIGNED NOT NULL DEFAULT 0, ADD KEY `account_id` (`account_id`);
INSERT IGNORE INTO `%PREFIX%accounts` (email, username, password, lang, theme_color, bg_img, created, last_login)
  SELECT LOWER(u.email), u.username, u.password, u.lang, u.theme_color, u.bg_img, u.register_time, u.onlinetime FROM `%PREFIX%users` u
  WHERE u.is_bot = 0 AND u.email <> '' AND u.email NOT LIKE '%@bots.invalid' ORDER BY u.onlinetime DESC;
UPDATE `%PREFIX%users` u INNER JOIN `%PREFIX%accounts` a ON a.email = LOWER(u.email) SET u.account_id = a.id WHERE u.is_bot = 0;

-- battle and flight simulator are off by default (module 39 and 52; each state is one character)
UPDATE `%PREFIX%config` SET `moduls` = INSERT(INSERT(`moduls`, 79, 1, '0'), 105, 1, '0') WHERE LENGTH(`moduls`) >= 105;
-- notes (17) and pillory (21) are off by default
UPDATE `%PREFIX%config` SET `moduls` = INSERT(INSERT(`moduls`, 35, 1, '0'), 43, 1, '0') WHERE LENGTH(`moduls`) >= 105;
