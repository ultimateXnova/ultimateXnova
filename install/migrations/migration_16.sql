-- News categories (general, update, event, maintenance, community).
ALTER TABLE `%PREFIX%news` ADD COLUMN `category` VARCHAR(16) NOT NULL DEFAULT 'general';
