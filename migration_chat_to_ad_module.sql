-- SafeDeal Chat-to-Ad Module Migration
-- Registers chat_to_ad module, its actions, and Admin permissions

-- ============================================
-- 1) INSERT MODULE
-- ============================================
-- NOTE: Assumes module_id=5 is available
INSERT INTO `modules` (`module_id`, `name`, `description`, `active`) VALUES
(5, 'Chat to Ad', 'Convert imported chat conversations into advertisements', 'Y')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  description = VALUES(description),
  active = VALUES(active);

-- ============================================
-- 2) INSERT ACTIONS
-- ============================================
-- NOTE: Assumes action_id=28..29 are available
INSERT INTO `actions` (`action_id`, `module_id`, `name`, `description`) VALUES
(28, 5, 'import_sender_as_client', 'Create/ensure a client user from chat sender details'),
(29, 5, 'create_ad_from_chat_selection', 'Create an advertisement from selected chat messages/media')
ON DUPLICATE KEY UPDATE
  module_id = VALUES(module_id),
  name = VALUES(name),
  description = VALUES(description);

-- ============================================
-- 3) INSERT USER PERMISSIONS (Admin role_id=1)
-- ============================================
INSERT INTO `user_permissions` (`role_id`, `action_id`, `status`) VALUES
(1, 28, 'Y'),
(1, 29, 'Y')
ON DUPLICATE KEY UPDATE
  status = VALUES(status);

