-- Accounts without an address: started at once as a guest or through a service like Steam.
-- auto_password: the player never chose a password; guest: there is no way back in from another device yet
ALTER TABLE `%PREFIX%accounts` MODIFY `email` VARCHAR(64) DEFAULT NULL,
  ADD `auto_password` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `password`,
  ADD `guest` TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER `auto_password`;
-- the check against bots (module 74) starts switched on, also where the list of switches is longer because of premium modules
UPDATE `%PREFIX%config` SET `moduls` = CONCAT(SUBSTRING_INDEX(`moduls`, CHAR(59 USING utf8mb4), 74), CHAR(59 USING utf8mb4), '1', SUBSTRING(`moduls`, CHAR_LENGTH(SUBSTRING_INDEX(`moduls`, CHAR(59 USING utf8mb4), 75)) + 1))
  WHERE CHAR_LENGTH(`moduls`) - CHAR_LENGTH(REPLACE(`moduls`, CHAR(59 USING utf8mb4), '')) >= 74;
