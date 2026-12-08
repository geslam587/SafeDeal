-- Migration: Add Appointment Categories Support
-- Description: Fixes fatal error when appointment categories are missing.

-- 1. Create the categories table for appointments
CREATE TABLE IF NOT EXISTS `appointment_categories` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `icon` VARCHAR(50) DEFAULT NULL,
    `duration` INT(11) DEFAULT 30 COMMENT 'Duration in minutes',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Add some initial category data
INSERT INTO `appointment_categories` (`name`, `description`, `duration`) VALUES 
('Technical Inspection', 'Physical verification of the asset condition', 60),
('Financial Settlement', 'Escrow and payment processing', 30),
('Contract Signing', 'Legal documentation and transfer of ownership', 45);

-- 3. Ensure the columns exist even if the table was created previously
ALTER TABLE `appointment_categories` 
ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) DEFAULT 1 AFTER `duration`;

-- 4. Ensure the appointments table has the linking column
-- This adds category_id after branch_id if it doesn't exist
ALTER TABLE `appointments` 
ADD COLUMN IF NOT EXISTS `category_id` INT(11) DEFAULT NULL AFTER `branch_id`;