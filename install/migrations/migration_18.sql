-- First visit of a new player: 1 = choose universe, view and colour, 2 = guided tour, 0 = done.
ALTER TABLE `%PREFIX%users` ADD COLUMN `onboarding` TINYINT UNSIGNED NOT NULL DEFAULT 0;
