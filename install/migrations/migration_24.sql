-- Chat: quotes, threads in the alliance room, more limits, group chats
ALTER TABLE `%PREFIX%chat_msg` MODIFY `text` VARCHAR(2000) NOT NULL DEFAULT '', ADD `quote_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `text`, ADD `thread_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `quote_id`, ADD KEY `thread` (`thread_id`, `id`);
ALTER TABLE `%PREFIX%chat_settings` ADD `rate_gap` SMALLINT UNSIGNED NOT NULL DEFAULT 2 AFTER `rate_window`, ADD `rate_repeat` SMALLINT UNSIGNED NOT NULL DEFAULT 120 AFTER `rate_gap`, ADD `threads` TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER `rate_repeat`, ADD `discord_setup` TEXT AFTER `discord_admin_channel`;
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

-- Requested deletions: 30 days after the last visit the personal data goes, the planets stay
ALTER TABLE `%PREFIX%config` MODIFY `del_user_manually` TINYINT UNSIGNED NOT NULL DEFAULT 30;
UPDATE `%PREFIX%config` SET `del_user_manually` = 30 WHERE `del_user_manually` = 7;
