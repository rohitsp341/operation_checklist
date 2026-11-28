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
