-- One account for every universe. Rank, rights, settings, e-mail and password of the oldest player of an account (highest rank first) count everywhere
UPDATE `%PREFIX%users` t
  INNER JOIN (SELECT account_id, CAST(SUBSTRING_INDEX(GROUP_CONCAT(id ORDER BY authlevel DESC, id), ',', 1) AS UNSIGNED) AS src, MAX(email_verified) AS verified
    FROM `%PREFIX%users` WHERE account_id > 0 GROUP BY account_id HAVING COUNT(*) > 1) x ON x.account_id = t.account_id
  INNER JOIN `%PREFIX%users` s ON s.id = x.src
  SET t.`authlevel` = s.`authlevel`, t.`rights` = s.`rights`, t.`password` = s.`password`, t.`email` = s.`email`, t.`email_2` = s.`email_2`, t.`email_verified` = x.verified, t.`email_verify_key` = s.`email_verify_key`, t.`setmail` = s.`setmail`, t.`twofa_mail` = s.`twofa_mail`, t.`user_secret_question_id` = s.`user_secret_question_id`, t.`user_secret_question_answer` = s.`user_secret_question_answer`, t.`uctime` = s.`uctime`, t.`delete_mode` = s.`delete_mode`, t.`lang` = s.`lang`, t.`timezone` = s.`timezone`, t.`theme_color` = s.`theme_color`, t.`bg_img` = s.`bg_img`, t.`banner_style` = s.`banner_style`, t.`planet_sort` = s.`planet_sort`, t.`planet_sort_order` = s.`planet_sort_order`, t.`spio_anz` = s.`spio_anz`, t.`settings_fleetactions` = s.`settings_fleetactions`, t.`settings_esp` = s.`settings_esp`, t.`settings_wri` = s.`settings_wri`, t.`settings_bud` = s.`settings_bud`, t.`settings_mis` = s.`settings_mis`, t.`settings_blockPM` = s.`settings_blockPM`, t.`hof` = s.`hof`, t.`spy_message_mode` = s.`spy_message_mode`, t.`show_fleets_active` = s.`show_fleets_active`, t.`show_news_active` = s.`show_news_active`;
UPDATE `%PREFIX%users` t
  INNER JOIN `%PREFIX%accounts` a ON a.id = t.account_id
  LEFT JOIN (SELECT universe, username, account_id FROM `%PREFIX%users`) o ON o.universe = t.universe AND o.username = a.username AND o.account_id <> t.account_id
  SET t.username = a.username WHERE a.username <> '' AND t.username <> a.username AND o.username IS NULL;
-- News a player has closed, kept with the account instead of the browser
CREATE TABLE IF NOT EXISTS `%PREFIX%news_closed` (
  `account_id` INT UNSIGNED NOT NULL,
  `news_key` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`account_id`, `news_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Reactions to chat messages, one row per account and kind
CREATE TABLE IF NOT EXISTS `%PREFIX%chat_reaction` (
  `message_id` BIGINT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `kind` VARCHAR(8) NOT NULL,
  PRIMARY KEY (`message_id`, `user_id`, `kind`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
