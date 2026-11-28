-- Operations Checklist Multi-Tenant Database Schema
-- All tables include client_id for multi-client architecture

DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `notification_settings`;
DROP TABLE IF EXISTS `defects`;
DROP TABLE IF EXISTS `review_actions`;
DROP TABLE IF EXISTS `evidence_files`;
DROP TABLE IF EXISTS `point_responses`;
DROP TABLE IF EXISTS `checklist_instances`;
DROP TABLE IF EXISTS `checklist_schedules`;
DROP TABLE IF EXISTS `checklist_points`;
DROP TABLE IF EXISTS `checklist_templates`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `outlets`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `clients`;

CREATE TABLE `clients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL DEFAULT 1,
  `name` VARCHAR(255) NOT NULL,
  `company_code` VARCHAR(50) NOT NULL UNIQUE,
  `logo` VARCHAR(255) NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `outlets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `code` VARCHAR(50) NULL,
  `address` TEXT NULL,
  `city` VARCHAR(100) NULL,
  `timezone` VARCHAR(50) NOT NULL DEFAULT 'Asia/Kolkata',
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_outlets_client` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_departments_client` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `phone` VARCHAR(50) NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin', 'supervisor', 'auditor', 'staff') NOT NULL DEFAULT 'staff',
  `outlet_id` INT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_client` (`client_id`),
  INDEX `idx_users_role` (`role`),
  INDEX `idx_users_outlet` (`outlet_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `checklist_templates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `category` VARCHAR(100) NULL,
  `location_scope` ENUM('all', 'specific') NOT NULL DEFAULT 'all',
  `outlet_id` INT NULL,
  `department_id` INT NULL,
  `applicable_role` VARCHAR(50) NOT NULL DEFAULT 'staff',
  `priority` ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium',
  `version` INT NOT NULL DEFAULT 1,
  `status` ENUM('active', 'inactive', 'archived') NOT NULL DEFAULT 'active',
  `effective_from` DATE NULL,
  `effective_to` DATE NULL,
  `created_by` INT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_templates_client` (`client_id`),
  INDEX `idx_templates_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `checklist_points` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `template_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `instruction` TEXT NULL,
  `sequence` INT NOT NULL DEFAULT 1,
  `response_type` ENUM('yes_no', 'camera', 'text', 'camera_text') NOT NULL DEFAULT 'yes_no',
  `is_mandatory` TINYINT(1) NOT NULL DEFAULT 1,
  `photo_rule` ENUM('none', 'optional', 'mandatory', 'on_no_mandatory') NOT NULL DEFAULT 'none',
  `text_rule` ENUM('none', 'optional', 'mandatory', 'on_no_mandatory') NOT NULL DEFAULT 'none',
  `unit` VARCHAR(50) NULL,
  `defect_severity` ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium',
  `reference_image` VARCHAR(255) NULL,
  `sop_document` VARCHAR(255) NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_points_client` (`client_id`),
  INDEX `idx_points_template` (`template_id`),
  INDEX `idx_points_sequence` (`sequence`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `checklist_schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `template_id` INT NOT NULL,
  `title` VARCHAR(255) NULL,
  `recurrence_type` ENUM('daily', 'weekly', 'monthly', 'custom', 'one_time') NOT NULL DEFAULT 'daily',
  `days_of_week` VARCHAR(100) NULL,
  `scheduled_time` TIME NOT NULL DEFAULT '09:00:00',
  `due_time` TIME NULL,
  `due_offset_minutes` INT NOT NULL DEFAULT 60,
  `grace_period_minutes` INT NOT NULL DEFAULT 30,
  `timezone` VARCHAR(50) NOT NULL DEFAULT 'Asia/Kolkata',
  `reminder_before_minutes` INT NOT NULL DEFAULT 15,
  `overdue_notify_minutes` INT NOT NULL DEFAULT 60,
  `escalation_minutes` INT NOT NULL DEFAULT 120,
  `outlet_id` INT NULL,
  `assigned_role` VARCHAR(50) NOT NULL DEFAULT 'staff',
  `assigned_user_id` INT NULL,
  `reviewer_id` INT NULL,
  `auditor_id` INT NULL,
  `status` ENUM('active', 'paused', 'inactive') NOT NULL DEFAULT 'active',
  `active_from` DATE NULL,
  `active_to` DATE NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_schedules_client` (`client_id`),
  INDEX `idx_schedules_template` (`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `checklist_instances` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `template_id` INT NOT NULL,
  `schedule_id` INT NULL,
  `template_version` INT NOT NULL DEFAULT 1,
  `title` VARCHAR(255) NOT NULL,
  `outlet_id` INT NOT NULL,
  `assignee_id` INT NULL,
  `reviewer_id` INT NULL,
  `scheduled_at` DATETIME NOT NULL,
  `due_at` DATETIME NOT NULL,
  `status` ENUM('scheduled', 'due', 'in_progress', 'pending_review', 'rework_required', 'resubmitted', 'closed', 'overdue', 'cancelled') NOT NULL DEFAULT 'due',
  `current_revision` INT NOT NULL DEFAULT 1,
  `started_at` DATETIME NULL,
  `submitted_at` DATETIME NULL,
  `reviewed_at` DATETIME NULL,
  `closed_at` DATETIME NULL,
  `cancel_reason` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_instances_client` (`client_id`),
  INDEX `idx_instances_template` (`template_id`),
  INDEX `idx_instances_outlet` (`outlet_id`),
  INDEX `idx_instances_status` (`status`),
  INDEX `idx_instances_assignee` (`assignee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `point_responses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `instance_id` INT NOT NULL,
  `point_id` INT NOT NULL,
  `revision_no` INT NOT NULL DEFAULT 1,
  `answer` VARCHAR(50) NULL,
  `text_value` TEXT NULL,
  `is_defect` TINYINT(1) NOT NULL DEFAULT 0,
  `submitted_by` INT NOT NULL,
  `submitted_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_responses_client` (`client_id`),
  INDEX `idx_responses_instance` (`instance_id`),
  INDEX `idx_responses_point` (`point_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `evidence_files` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `response_id` INT NULL,
  `instance_id` INT NOT NULL,
  `point_id` INT NOT NULL,
  `revision_no` INT NOT NULL DEFAULT 1,
  `file_path` VARCHAR(500) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(50) NULL,
  `file_size` INT NULL,
  `captured_at` DATETIME NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_evidence_client` (`client_id`),
  INDEX `idx_evidence_instance` (`instance_id`),
  INDEX `idx_evidence_point` (`point_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `review_actions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `instance_id` INT NOT NULL,
  `revision_no` INT NOT NULL DEFAULT 1,
  `reviewer_id` INT NOT NULL,
  `action` ENUM('approved', 'rework_requested', 'rejected', 'escalated') NOT NULL,
  `comments` TEXT NULL,
  `action_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_reviews_client` (`client_id`),
  INDEX `idx_reviews_instance` (`instance_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `defects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `instance_id` INT NOT NULL,
  `point_id` INT NOT NULL,
  `revision_no` INT NOT NULL DEFAULT 1,
  `finding` TEXT NOT NULL,
  `severity` ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium',
  `corrective_action` TEXT NULL,
  `assigned_to` INT NULL,
  `due_at` DATETIME NULL,
  `status` ENUM('open', 'rework_in_progress', 'resolved', 'closed') NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_defects_client` (`client_id`),
  INDEX `idx_defects_instance` (`instance_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `instance_id` INT NULL,
  `event_type` VARCHAR(100) NOT NULL,
  `recipient_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `channel` VARCHAR(50) NOT NULL DEFAULT 'in_app',
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `delivery_status` ENUM('pending', 'sent', 'failed') NOT NULL DEFAULT 'sent',
  `sent_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_notifications_client` (`client_id`),
  INDEX `idx_notifications_recipient` (`recipient_id`),
  INDEX `idx_notifications_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notification_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `event_trigger` VARCHAR(100) NOT NULL,
  `channel` VARCHAR(50) NOT NULL DEFAULT 'in_app',
  `recipient_role` VARCHAR(50) NOT NULL,
  `reminder_offset_minutes` INT NOT NULL DEFAULT 15,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `message_template` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_notif_settings_client` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_id` INT NOT NULL,
  `entity_type` VARCHAR(100) NOT NULL,
  `entity_id` INT NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `old_values` LONGTEXT NULL,
  `new_values` LONGTEXT NULL,
  `actor_id` INT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_audit_client` (`client_id`),
  INDEX `idx_audit_entity` (`entity_type`, `entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Seed Data for Operations Checklist
-- Default password for all users: password123 (bcrypt hash: $2y$10$wEkgz6JcWkJx6kC7Y8s0cOSaK.fF3u8wD5kYjU1l3BcmJtBvQJtcy)

INSERT INTO `clients` (`id`, `client_id`, `name`, `company_code`, `logo`, `status`) VALUES
(1, 1, 'Azenta Technologies', 'AZENTA-HQ', '/assets/images/logo.png', 'active');

INSERT INTO `outlets` (`id`, `client_id`, `name`, `code`, `address`, `city`, `timezone`, `status`) VALUES
(1, 1, 'MG Road', 'OUT-001', '12 MG Road, Central District', 'Bengaluru', 'Asia/Kolkata', 'active'),
(2, 1, 'Indiranagar', 'OUT-002', '100 Feet Road, Indiranagar', 'Bengaluru', 'Asia/Kolkata', 'active'),
(3, 1, 'Whitefield', 'OUT-003', 'ITPB Main Road, Whitefield', 'Bengaluru', 'Asia/Kolkata', 'active');

INSERT INTO `departments` (`id`, `client_id`, `name`, `status`) VALUES
(1, 1, 'Kitchen & Food Prep', 'active'),
(2, 1, 'Equipment & Maintenance', 'active'),
(3, 1, 'Inventory & Storage', 'active'),
(4, 1, 'Waste & Sanitation', 'active');

-- Password for all accounts: password123
INSERT INTO `users` (`id`, `client_id`, `name`, `email`, `phone`, `password`, `role`, `outlet_id`, `status`) VALUES
(1, 1, 'Super Admin', 'superadmin@azenta.com', '+91 9876543210', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'super_admin', 1, 'active'),
(2, 1, 'Operations Admin', 'admin@azenta.com', '+91 9876543211', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'admin', 1, 'active'),
(3, 1, 'Vikram Sharma (Supervisor)', 'supervisor@azenta.com', '+91 9876543212', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'supervisor', 1, 'active'),
(4, 1, 'Pooja Mehta (Auditor)', 'auditor@azenta.com', '+91 9876543213', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'auditor', 1, 'active'),
(5, 1, 'Ramesh (Staff)', 'ramesh@azenta.com', '+91 9876543214', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'staff', 1, 'active'),
(6, 1, 'Suresh (Staff)', 'suresh@azenta.com', '+91 9876543215', '$2y$10$7ZzWd6c5T7bU.aQ1Qd01Q.c7gV88Tfx2h0GfGcvP7k98y7F0X1mty', 'staff', 2, 'active');

INSERT INTO `checklist_templates` (`id`, `client_id`, `name`, `description`, `category`, `location_scope`, `outlet_id`, `department_id`, `applicable_role`, `priority`, `version`, `status`, `effective_from`, `created_by`) VALUES
(1, 1, 'Operations Checklist', 'Standard operational checklist covering hygiene, equipment, temperature and raw material audits.', 'Operations', 'all', NULL, 1, 'staff', 'high', 1, 'active', '2026-01-01', 2);

INSERT INTO `checklist_points` (`id`, `client_id`, `template_id`, `title`, `instruction`, `sequence`, `response_type`, `is_mandatory`, `photo_rule`, `text_rule`, `unit`, `defect_severity`, `status`) VALUES
(1, 1, 1, 'Kitchen Cleanliness', 'Check kitchen area is clean and dry', 1, 'yes_no', 1, 'on_no_mandatory', 'optional', NULL, 'high', 'active'),
(2, 1, 1, 'Capture Equipment Photo', 'Take photo of main equipment', 2, 'camera', 1, 'mandatory', 'none', NULL, 'critical', 'active'),
(3, 1, 1, 'Temperature Check', 'Enter temperature reading', 3, 'text', 1, 'none', 'mandatory', '°C', 'high', 'active'),
(4, 1, 1, 'Stock Quantity Check', 'Verify raw material stock', 4, 'yes_no', 1, 'optional', 'optional', NULL, 'medium', 'active'),
(5, 1, 1, 'Waste Disposal Area', 'Take photo and add remarks', 5, 'camera_text', 1, 'mandatory', 'mandatory', NULL, 'medium', 'active');

INSERT INTO `checklist_schedules` (`id`, `client_id`, `template_id`, `title`, `recurrence_type`, `days_of_week`, `scheduled_time`, `due_time`, `due_offset_minutes`, `grace_period_minutes`, `timezone`, `reminder_before_minutes`, `overdue_notify_minutes`, `escalation_minutes`, `outlet_id`, `assigned_role`, `assigned_user_id`, `reviewer_id`, `status`) VALUES
(1, 1, 1, 'Daily Morning Operations', 'daily', 'mon,tue,wed,thu,fri,sat,sun', '09:00:00', '10:30:00', 90, 15, 'Asia/Kolkata', 15, 60, 120, 1, 'staff', 5, 3, 'active'),
(2, 1, 1, 'Daily Midday Temperature', 'daily', 'mon,tue,wed,thu,fri,sat,sun', '14:00:00', '15:00:00', 60, 15, 'Asia/Kolkata', 15, 60, 120, 1, 'staff', 5, 3, 'active'),
(3, 1, 1, 'Evening Stock & Waste Closing', 'daily', 'mon,tue,wed,thu,fri,sat,sun', '20:00:00', '21:30:00', 90, 15, 'Asia/Kolkata', 30, 60, 120, 1, 'staff', 5, 3, 'active');

-- Instances:
-- Instance 1: Pending Review (Submitted by Ramesh)
INSERT INTO `checklist_instances` (`id`, `client_id`, `template_id`, `schedule_id`, `template_version`, `title`, `outlet_id`, `assignee_id`, `reviewer_id`, `scheduled_at`, `due_at`, `status`, `current_revision`, `started_at`, `submitted_at`) VALUES
(1, 1, 1, 1, 1, 'Daily Morning Operations Checklist - MG Road', 1, 5, 3, '2026-10-27 09:00:00', '2026-10-27 10:30:00', 'pending_review', 1, '2026-10-27 09:02:00', '2026-10-27 09:15:00');

-- Instance 2: Due Today (For Staff to execute right now)
INSERT INTO `checklist_instances` (`id`, `client_id`, `template_id`, `schedule_id`, `template_version`, `title`, `outlet_id`, `assignee_id`, `reviewer_id`, `scheduled_at`, `due_at`, `status`, `current_revision`, `started_at`) VALUES
(2, 1, 1, 1, 1, 'Kitchen & Food Safety Checklist - Indiranagar', 2, 6, 3, NOW(), DATE_ADD(NOW(), INTERVAL 2 HOUR), 'due', 1, NULL);

-- Instance 3: Rework Required
INSERT INTO `checklist_instances` (`id`, `client_id`, `template_id`, `schedule_id`, `template_version`, `title`, `outlet_id`, `assignee_id`, `reviewer_id`, `scheduled_at`, `due_at`, `status`, `current_revision`, `started_at`, `submitted_at`, `reviewed_at`) VALUES
(3, 1, 1, 1, 1, 'Daily Morning Operations Checklist - MG Road (Prev Day)', 1, 5, 3, '2026-10-26 09:00:00', '2026-10-26 10:30:00', 'rework_required', 1, '2026-10-26 09:04:00', '2026-10-26 09:20:00', '2026-10-26 10:00:00');

-- Instance 4: Closed
INSERT INTO `checklist_instances` (`id`, `client_id`, `template_id`, `schedule_id`, `template_version`, `title`, `outlet_id`, `assignee_id`, `reviewer_id`, `scheduled_at`, `due_at`, `status`, `current_revision`, `started_at`, `submitted_at`, `reviewed_at`, `closed_at`) VALUES
(4, 1, 1, 1, 1, 'Daily Morning Operations Checklist - MG Road (Earlier)', 1, 5, 3, '2026-10-25 09:00:00', '2026-10-25 10:30:00', 'closed', 1, '2026-10-25 09:05:00', '2026-10-25 09:18:00', '2026-10-25 09:30:00', '2026-10-25 09:30:00');

-- Point responses for Instance 1 (Pending Review)
INSERT INTO `point_responses` (`id`, `client_id`, `instance_id`, `point_id`, `revision_no`, `answer`, `text_value`, `is_defect`, `submitted_by`, `submitted_at`) VALUES
(1, 1, 1, 1, 1, 'yes', 'Clean and good', 0, 5, '2026-10-27 09:05:00'),
(2, 1, 1, 2, 1, 'yes', 'Equipment verified in working order', 0, 5, '2026-10-27 09:10:00'),
(3, 1, 1, 3, 1, NULL, '4.5', 0, 5, '2026-10-27 09:12:00'),
(4, 1, 1, 4, 1, 'yes', 'Raw materials inspected and counted', 0, 5, '2026-10-27 09:14:00'),
(5, 1, 1, 5, 1, 'yes', 'Waste bins cleared and disinfected', 0, 5, '2026-10-27 09:15:00');

-- Evidence file for Equipment photo
INSERT INTO `evidence_files` (`id`, `client_id`, `response_id`, `instance_id`, `point_id`, `revision_no`, `file_path`, `file_name`, `file_type`, `file_size`, `captured_at`) VALUES
(1, 1, 2, 1, 2, 1, '/assets/images/sample_equipment.jpg', 'sample_equipment.jpg', 'image/jpeg', 245000, '2026-10-27 09:10:00');

-- Defect for Instance 3
INSERT INTO `defects` (`id`, `client_id`, `instance_id`, `point_id`, `revision_no`, `finding`, `severity`, `corrective_action`, `assigned_to`, `due_at`, `status`) VALUES
(1, 1, 3, 1, 1, 'Area not cleaned properly. Grease stains found near exhaust.', 'high', 'Please deep clean the hood area and upload a fresh photo.', 5, '2026-10-26 12:00:00', 'open');

INSERT INTO `review_actions` (`id`, `client_id`, `instance_id`, `revision_no`, `reviewer_id`, `action`, `comments`, `action_at`) VALUES
(1, 1, 3, 1, 3, 'rework_requested', 'Area not cleaned properly. Please clean and upload a new photo.', '2026-10-26 10:00:00');

-- Notifications
INSERT INTO `notifications` (`id`, `client_id`, `instance_id`, `event_type`, `recipient_id`, `title`, `message`, `channel`, `is_read`, `delivery_status`, `sent_at`) VALUES
(1, 1, 1, 'task_reminder', 5, 'Operations Checklist Reminder', 'You have a checklist task for Kitchen Cleanliness at 09:00 AM. Please complete it.', 'in_app', 1, 'sent', '2026-10-27 08:45:00'),
(2, 1, 3, 'defect_released', 5, 'Checklist Rework Required', 'Your submission for Kitchen Cleanliness has been rejected. Please check the remarks and complete the task again.', 'in_app', 0, 'sent', '2026-10-26 10:01:00'),
(3, 1, 1, 'submission_received', 3, 'Checklist Submitted for Review', 'Ramesh has submitted Morning Operations Checklist for MG Road. Please review.', 'in_app', 0, 'sent', '2026-10-27 09:15:30');

-- Notification Settings
INSERT INTO `notification_settings` (`id`, `client_id`, `event_trigger`, `channel`, `recipient_role`, `reminder_offset_minutes`, `is_enabled`, `message_template`) VALUES
(1, 1, 'task_assigned', 'in_app', 'staff', 0, 1, 'You have a new checklist assigned for {time}.'),
(2, 1, 'upcoming_reminder', 'in_app', 'staff', 15, 1, 'Reminder: Checklist due in 15 minutes.'),
(3, 1, 'overdue_alert', 'in_app', 'supervisor', 60, 1, 'Alert: Checklist for {outlet} is overdue by 1 hour.'),
(4, 1, 'rework_released', 'in_app', 'staff', 0, 1, 'Rework required: Checklist has been returned with defects.');
