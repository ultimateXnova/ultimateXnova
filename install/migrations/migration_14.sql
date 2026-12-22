-- Design of the statistics banner each player picks ('' = the default one).
ALTER TABLE `%PREFIX%users` ADD COLUMN `banner_style` VARCHAR(16) NOT NULL DEFAULT '';
