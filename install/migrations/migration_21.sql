-- Raised by "clear cache" in the admin centre: browsers and the installed app load all files of the game anew
ALTER TABLE `%PREFIX%system` ADD `asset_rev` INT UNSIGNED NOT NULL DEFAULT 0;
