-- Long reports in languages with two bytes per letter (Russian, Arabic) did not fit any more
ALTER TABLE `%PREFIX%messages` MODIFY `message_text` MEDIUMTEXT CHARACTER SET utf8mb4;
