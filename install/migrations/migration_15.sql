-- News: where they appear (public pages, in the game or both), their design and an optional notice on the login page.
ALTER TABLE `%PREFIX%news` ADD COLUMN `scope` VARCHAR(8) NOT NULL DEFAULT 'both', ADD COLUMN `style` VARCHAR(8) NOT NULL DEFAULT 'default', ADD COLUMN `on_login` TINYINT UNSIGNED NOT NULL DEFAULT 0;
