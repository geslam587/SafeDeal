/* SafeDeal - Schema Reconciliation Fixes (Appointments/Categories/Resources)
   Target: production deployment, idempotent
   Engine: InnoDB
*/

SET FOREIGN_KEY_CHECKS = 0;

-- ================
-- 1) appointment_categories
-- ================
CREATE TABLE IF NOT EXISTS `appointment_categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `icon` VARCHAR(50) DEFAULT NULL,
  `duration` INT(11) DEFAULT 30 COMMENT 'Duration in minutes',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_appt_cat_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================
-- 2) resources
--    Branch-scoped physical resources that can be allocated to appointments.
-- ================
CREATE TABLE IF NOT EXISTS `resources` (
  `resource_id` INT(11) NOT NULL AUTO_INCREMENT,
  `branch_id` INT(11) NOT NULL,
  `resource_name` VARCHAR(255) NOT NULL COMMENT 'e.g., Bay 1, Desk A',
  `resource_type` ENUM('automotive_bay', 'examination_desk') NOT NULL COMMENT 'Type required',
  `quantity` INT(11) NOT NULL DEFAULT 1 COMMENT 'How many of this resource exist at branch',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`resource_id`),
  KEY `idx_resources_branch_type` (`branch_id`,`resource_type`),
  KEY `idx_resources_branch` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================
-- 3) appointments: ensure category_id and allocated_resource_id exist
-- ================
ALTER TABLE `appointments`
  ADD COLUMN IF NOT EXISTS `category_id` INT(11) DEFAULT NULL
  AFTER `branch_id`;

ALTER TABLE `appointments`
  ADD COLUMN IF NOT EXISTS `allocated_resource_id` INT(11) DEFAULT NULL
  AFTER `employee_id`;

-- ================
-- 4) Add runtime indexes for appointments
--    Idempotency: guard index creation via information_schema
-- ================
DELIMITER $$

DROP PROCEDURE IF EXISTS `SafeDeal__add_index_if_missing`$$

CREATE PROCEDURE `SafeDeal__add_index_if_missing`(
  IN p_table VARCHAR(64),
  IN p_index VARCHAR(64),
  IN p_index_ddl TEXT
)
BEGIN
  DECLARE v_cnt INT DEFAULT 0;

  SELECT COUNT(*) INTO v_cnt
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = p_table
    AND INDEX_NAME = p_index;

  IF v_cnt = 0 THEN
    SET @ddl = p_index_ddl;
    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$

DELIMITER ;


CALL SafeDeal__add_index_if_missing(
  'appointments',
  'idx_appt_slots_lookup',
  'ALTER TABLE appointments ADD INDEX idx_appt_slots_lookup (branch_id, appointment_date, category_id, status)'
);

CALL SafeDeal__add_index_if_missing(
  'appointments',
  'idx_appt_date_status',
  'ALTER TABLE appointments ADD INDEX idx_appt_date_status (appointment_date, status, appointment_time)'
);

CALL SafeDeal__add_index_if_missing(
  'appointments',
  'idx_client_appointments',
  'ALTER TABLE appointments ADD INDEX idx_client_appointments (client_id, status, appointment_date)'
);

CALL SafeDeal__add_index_if_missing(
  'appointments',
  'idx_branch_appointments',
  'ALTER TABLE appointments ADD INDEX idx_branch_appointments (branch_id, appointment_date, status)'
);

CALL SafeDeal__add_index_if_missing(
  'appointments',
  'idx_appt_resource_lookup',
  'ALTER TABLE appointments ADD INDEX idx_appt_resource_lookup (allocated_resource_id, appointment_date, status)'
);

-- ================
-- 5) Add foreign keys (conditional)
--    MySQL/MariaDB cannot do BEGIN/IF blocks at top-level, so we use
--    a small stored procedure wrapper to keep it idempotent.
-- ================
DELIMITER $$

DROP PROCEDURE IF EXISTS `SafeDeal__add_fk_if_missing`$$

CREATE PROCEDURE `SafeDeal__add_fk_if_missing`(
  IN p_child_table VARCHAR(64),
  IN p_child_column VARCHAR(64),
  IN p_parent_table VARCHAR(64),
  IN p_parent_column VARCHAR(64),
  IN p_fk_name VARCHAR(64),
  IN p_on_delete VARCHAR(40)
)
BEGIN
  DECLARE v_cnt INT DEFAULT 0;

  SELECT COUNT(*) INTO v_cnt
  FROM information_schema.KEY_COLUMN_USAGE k
  WHERE k.TABLE_SCHEMA = DATABASE()
    AND k.TABLE_NAME = p_child_table
    AND k.COLUMN_NAME = p_child_column
    AND k.REFERENCED_TABLE_NAME = p_parent_table;

  IF v_cnt = 0 THEN
    SET @ddl = CONCAT(
      'ALTER TABLE ', p_child_table,
      ' ADD CONSTRAINT ', p_fk_name,
      ' FOREIGN KEY (', p_child_column, ')',
      ' REFERENCES ', p_parent_table, '(', p_parent_column, ')',
      ' ON DELETE ', p_on_delete
    );

    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$

CALL SafeDeal__add_fk_if_missing(
  'appointments','category_id','appointment_categories','id','fk_appointment_category','SET NULL'
);

CALL SafeDeal__add_fk_if_missing(
  'appointments','allocated_resource_id','resources','resource_id','fk_allocated_resource','SET NULL'
);

DELIMITER ;

DROP PROCEDURE IF EXISTS `SafeDeal__add_fk_if_missing`;


DROP PROCEDURE IF EXISTS SafeDeal__add_index_if_missing;

SET FOREIGN_KEY_CHECKS = 1;

