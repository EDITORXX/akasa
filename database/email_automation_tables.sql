-- Email Automation Module Tables
-- Run this SQL directly in your MySQL database if migrations fail

-- 1. Create email_templates table
CREATE TABLE IF NOT EXISTS `email_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `template_key` varchar(255) NOT NULL,
  `template_name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `header_image` varchar(255) DEFAULT NULL,
  `footer_image` varchar(255) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `variables` json DEFAULT NULL,
  `is_system_template` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_templates_template_key_unique` (`template_key`),
  KEY `email_templates_template_key_index` (`template_key`),
  KEY `email_templates_is_system_template_index` (`is_system_template`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Create email_automations table
CREATE TABLE IF NOT EXISTS `email_automations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `automation_key` varchar(255) NOT NULL,
  `automation_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `trigger_type` enum('broker_registered','broker_verified','broker_rejected','site_visit_created','customer_lock_in_reminder','customer_won','customer_lost','rate_revision_broker','rate_revision_customer_alert','custom') NOT NULL,
  `trigger_conditions` json DEFAULT NULL,
  `email_template_id` bigint(20) unsigned NOT NULL,
  `recipients` json DEFAULT NULL,
  `recipient_roles` json DEFAULT NULL,
  `custom_recipients` json DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `is_system_automation` tinyint(1) NOT NULL DEFAULT '0',
  `priority` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_automations_automation_key_unique` (`automation_key`),
  KEY `email_automations_email_template_id_foreign` (`email_template_id`),
  KEY `email_automations_trigger_type_index` (`trigger_type`),
  KEY `email_automations_is_enabled_index` (`is_enabled`),
  KEY `email_automations_is_system_automation_index` (`is_system_automation`),
  CONSTRAINT `email_automations_email_template_id_foreign` FOREIGN KEY (`email_template_id`) REFERENCES `email_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Create email_logs table
CREATE TABLE IF NOT EXISTS `email_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `automation_id` bigint(20) unsigned DEFAULT NULL,
  `template_id` bigint(20) unsigned NOT NULL,
  `trigger_type` varchar(255) DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `variables_used` json DEFAULT NULL,
  `status` enum('pending','sent','failed','bounced') NOT NULL DEFAULT 'pending',
  `error_message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `retry_count` int(11) NOT NULL DEFAULT '0',
  `last_retry_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_automation_id_foreign` (`automation_id`),
  KEY `email_logs_template_id_foreign` (`template_id`),
  KEY `email_logs_status_index` (`status`),
  KEY `email_logs_trigger_type_index` (`trigger_type`),
  KEY `email_logs_sent_at_index` (`sent_at`),
  KEY `email_logs_created_at_index` (`created_at`),
  CONSTRAINT `email_logs_automation_id_foreign` FOREIGN KEY (`automation_id`) REFERENCES `email_automations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `email_logs_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `email_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




