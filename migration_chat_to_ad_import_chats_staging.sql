-- SafeDeal Chat-to-Ad: import_chats_staging table migration
-- Creates a staging table for imported chat messages.

CREATE TABLE IF NOT EXISTS `import_chats_staging` (
  `chat_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `conversation_id` VARCHAR(64) NOT NULL,

  -- Track which file/source the row came from (bulk import support)
  `source_filename` VARCHAR(255) DEFAULT NULL,

  `sender_name` VARCHAR(255) DEFAULT NULL,
  `sender_phone` VARCHAR(64) DEFAULT NULL,

  `message_text` TEXT DEFAULT NULL,
  `message_body` TEXT DEFAULT NULL,

  -- JSON array of media paths/filenames as string (legacy)
  `media_paths` TEXT DEFAULT NULL,

  -- Richer metadata for images/videos beyond just paths
  `media_details` JSON DEFAULT NULL,

  -- Admin workflow fields
  `is_approved` TINYINT(1) DEFAULT 0,
  `admin_notes` TEXT DEFAULT NULL,

  -- Optional: keep created_at as actual time
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`chat_id`),
  KEY `idx_import_chats_staging_conversation_id` (`conversation_id`),
  KEY `idx_import_chats_staging_source_filename` (`source_filename`),
  KEY `idx_import_chats_staging_is_approved` (`is_approved`),

  -- Fast retrieval by conversation + time (useful for building ad text)
  KEY `idx_import_chats_staging_conversation_id_created_at` (`conversation_id`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


