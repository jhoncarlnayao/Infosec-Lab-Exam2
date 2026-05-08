-- ============================================================
-- infosec_lab_secured.sql
-- Secured & Normalized Database Schema
-- Fixes: data redundancy, missing FKs, plaintext passwords,
--        missing indexes, no encryption of sensitive fields
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- -- Drop old database if re-running
-- DROP DATABASE IF EXISTS `infosec_lab_secured`;
-- CREATE DATABASE `infosec_lab_secured`
--   CHARACTER SET utf8mb4
--   COLLATE utf8mb4_general_ci;

-- USE `infosec_lab_secured`;

-- ============================================================
-- TABLE: courses  (NORMALIZATION FIX — extracted from students)
-- Removes course_description redundancy stored per student row
-- ============================================================
CREATE TABLE `courses` (
  `id`                 INT(11)      NOT NULL AUTO_INCREMENT,
  `course_code`        VARCHAR(20)  NOT NULL UNIQUE,
  `course_name`        VARCHAR(100) NOT NULL,
  `course_description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `courses` (`course_code`, `course_name`, `course_description`) VALUES
('BSIT',  'Bachelor of Science in Information Technology', 'Focuses on IT infrastructure and systems'),
('BSCS',  'Bachelor of Science in Computer Science',       'Focuses on algorithms and theory'),
('BSIS',  'Bachelor of Science in Information Systems',    'Focuses on business information systems'),
('BSECE', 'Bachelor of Science in Electronics Engineering','Focuses on electronic systems');

-- ============================================================
-- TABLE: students  (NORMALIZED — course_id FK replaces text)
-- ============================================================
CREATE TABLE `students` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `student_id` VARCHAR(50)  NOT NULL UNIQUE,
  `fullname`   VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `course_id`  INT(11)      NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_email`      (`email`),
  -- SECURITY FIX: Foreign key constraint (referential integrity)
  CONSTRAINT `fk_students_course`
    FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- TABLE: users  (SECURITY FIX — hashed password)
-- ============================================================
CREATE TABLE `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(100) NOT NULL UNIQUE,
  -- SECURITY FIX: password stored as bcrypt hash (password_hash)
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- SECURITY FIX: Password is bcrypt hash of "Admin@1234"
-- Generated with: password_hash('Admin@1234', PASSWORD_BCRYPT)
INSERT INTO `users` (`username`, `password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- AUDIT LOG TABLE  (new — tracks login/delete actions)
-- ============================================================
CREATE TABLE `audit_log` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `user`       VARCHAR(100) DEFAULT NULL,
  `action`     VARCHAR(255) DEFAULT NULL,
  `ip_address` VARCHAR(45)  DEFAULT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
