-- ============================================================================
-- Student Academic Review System
-- Hosting-Compatible Database Schema & Seed Data
--
-- Use this file when importing into a hosting provider's phpMyAdmin where
-- the database has already been created for you (no CREATE DATABASE / USE).
-- For local Laragon setup, use database/student_academic_review.sql.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- Table: users
-- Stores both students and faculty administrators
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  `account_status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Approved',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: review_requests
-- Stores academic review requests submitted by students
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `review_requests` (
  `request_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_code` VARCHAR(25) NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `reference_code` VARCHAR(50) NOT NULL,
  `review_category` VARCHAR(100) NOT NULL,
  `justification` TEXT NOT NULL,
  `status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`),
  UNIQUE KEY `uq_review_requests_code` (`request_code`),
  KEY `idx_review_requests_student` (`student_id`),
  KEY `idx_review_requests_status` (`status`),
  CONSTRAINT `fk_review_requests_student`
    FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table: review_decisions
-- Stores administrator decisions and remarks for review requests
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `review_decisions` (
  `decision_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id` INT UNSIGNED NOT NULL,
  `admin_id` INT UNSIGNED NOT NULL,
  `decision` ENUM('Approved', 'Rejected') NOT NULL,
  `remarks` TEXT NOT NULL,
  `decision_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`decision_id`),
  UNIQUE KEY `uq_review_decisions_request` (`request_id`),
  KEY `idx_review_decisions_admin` (`admin_id`),
  CONSTRAINT `fk_review_decisions_request`
    FOREIGN KEY (`request_id`) REFERENCES `review_requests` (`request_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_review_decisions_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Seed Users (for initial testing — change passwords after going live!)
-- Admin:   admin@university.edu   / Admin@123
-- Student: student@university.edu / Student@123
-- ----------------------------------------------------------------------------
INSERT INTO `users` (`full_name`, `email`, `password`, `role`) VALUES
  ('Dr. Sarah Jenkins (Faculty Admin)', 'admin@university.edu', '$2y$12$i75KMWdY.R4ep/yFXdn4kOhqiACTYmqECWe9Ne2932f0bZ9DTaebq', 'admin'),
  ('Alex Morgan', 'student@university.edu', '$2y$12$nx2CKFXx.eNP.j9Dw56byu/Tvm8pqRMBJcflPkCw7vhoP1PhVyrJ2', 'student')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);
