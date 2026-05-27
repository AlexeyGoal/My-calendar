
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;


CREATE DATABASE IF NOT EXISTS `calendar_db` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `calendar_db`;

-- Таблица типов задач
CREATE TABLE `task_types` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) DEFAULT NULL,
  `color` VARCHAR(20) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица задач
CREATE TABLE `tasks` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `type_id` INT(10) UNSIGNED NOT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `datetime` DATETIME NOT NULL,
  `duration` INT UNSIGNED DEFAULT NULL COMMENT 'Длительность в минутах',
  `comment` TEXT DEFAULT NULL,
  `status` ENUM('pending', 'completed', 'overdue') NOT NULL DEFAULT 'pending',
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(`id`),
  INDEX `type_id` (`type_id`),
  INDEX `status` (`status`),
  INDEX `datetime` (`datetime`),
  FOREIGN KEY (`type_id`) REFERENCES `task_types`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставка типов задач
INSERT INTO `task_types` (`name`, `icon`, `color`, `sort_order`) VALUES
('Встреча', 'fa-users', '#4CAF50', 1),
('Звонок', 'fa-phone', '#2196F3', 2),
('Совещание', 'fa-building', '#FF9800', 3),
('Дело', 'fa-tasks', '#9C27B0', 4);

