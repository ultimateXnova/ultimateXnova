-- What one run of the battle simulator costs in dark matter
ALTER TABLE `%PREFIX%config` ADD `simulator_cost` INT UNSIGNED NOT NULL DEFAULT 50 AFTER `darkmatter_cost_trader`;
