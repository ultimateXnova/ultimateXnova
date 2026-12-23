-- News in several languages: the base language of a news and one row per translation.
ALTER TABLE `%PREFIX%news` ADD COLUMN `lang` VARCHAR(4) NOT NULL DEFAULT 'de';
CREATE TABLE IF NOT EXISTS `%PREFIX%news_lang` (
  `news_id` INT UNSIGNED NOT NULL,
  `lang` VARCHAR(4) NOT NULL,
  `title` VARCHAR(64) NOT NULL,
  `text` TEXT NOT NULL,
  PRIMARY KEY (`news_id`, `lang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO `%PREFIX%news_lang` (`news_id`, `lang`, `title`, `text`) SELECT `id`, `lang`, `title`, `text` FROM `%PREFIX%news`;
