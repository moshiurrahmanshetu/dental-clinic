-- ============================================================================
-- DENTAL CLINIC MANAGEMENT SYSTEM
-- Database Schema
-- MySQL 8.0 | InnoDB | UTF8MB4
-- Version: 1.0
-- Date: June 24, 2026
-- ============================================================================

-- Set character set and collation
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- CREATE DATABASE
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `dental_clinic` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `dental_clinic`;

-- ============================================================================
-- 1. CLINICS AND BRANCHES
-- ============================================================================

-- Table: clinics
-- Root entity for multi-tenant support
CREATE TABLE `clinics` (
    `clinic_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `clinic_name` VARCHAR(255) NOT NULL,
    `clinic_code` VARCHAR(50) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `address` TEXT,
    `city` VARCHAR(100),
    `state` VARCHAR(100),
    `zip_code` VARCHAR(20),
    `country` VARCHAR(100) DEFAULT 'USA',
    `logo_path` VARCHAR(255),
    `tax_id` VARCHAR(50),
    `license_number` VARCHAR(100),
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    `subscription_plan` ENUM('basic', 'standard', 'premium') DEFAULT 'standard',
    `max_branches` INT UNSIGNED DEFAULT 1,
    `max_users` INT UNSIGNED DEFAULT 10,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`clinic_id`),
    UNIQUE KEY `uk_clinic_code` (`clinic_code`),
    UNIQUE KEY `uk_email` (`email`),
    KEY `idx_status` (`status`),
    KEY `idx_subscription_plan` (`subscription_plan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: branches
-- Physical locations of clinics
CREATE TABLE `branches` (
    `branch_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `clinic_id` INT UNSIGNED NOT NULL,
    `branch_name` VARCHAR(255) NOT NULL,
    `branch_code` VARCHAR(50) NOT NULL,
    `email` VARCHAR(255),
    `phone` VARCHAR(50) NOT NULL,
    `address` TEXT NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100),
    `zip_code` VARCHAR(20),
    `country` VARCHAR(100) DEFAULT 'USA',
    `latitude` DECIMAL(10, 8),
    `longitude` DECIMAL(11, 8),
    `opening_time` TIME DEFAULT '09:00:00',
    `closing_time` TIME DEFAULT '17:00:00',
    `timezone` VARCHAR(50) DEFAULT 'America/New_York',
    `status` ENUM('active', 'inactive', 'closed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`branch_id`),
    UNIQUE KEY `uk_branch_code` (`branch_code`),
    KEY `idx_clinic_id` (`clinic_id`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_branches_clinic` FOREIGN KEY (`clinic_id`) 
        REFERENCES `clinics` (`clinic_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. USERS AND ROLES
-- ============================================================================

-- Table: roles
-- Role definitions with permissions
CREATE TABLE `roles` (
    `role_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_name` VARCHAR(100) NOT NULL,
    `role_slug` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `permissions` JSON,
    `is_system` BOOLEAN DEFAULT FALSE,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`role_id`),
    UNIQUE KEY `uk_role_slug` (`role_slug`),
    KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: users
-- Central user authentication table
CREATE TABLE `users` (
    `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `clinic_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED,
    `role_id` INT UNSIGNED NOT NULL,
    `username` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(50),
    `profile_image` VARCHAR(255),
    `status` ENUM('active', 'inactive', 'locked', 'pending') DEFAULT 'active',
    `email_verified` BOOLEAN DEFAULT FALSE,
    `phone_verified` BOOLEAN DEFAULT FALSE,
    `two_factor_enabled` BOOLEAN DEFAULT FALSE,
    `two_factor_secret` VARCHAR(255),
    `last_login_at` TIMESTAMP NULL,
    `last_login_ip` VARCHAR(45),
    `failed_login_attempts` INT UNSIGNED DEFAULT 0,
    `locked_until` TIMESTAMP NULL,
    `password_changed_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email` (`email`),
    KEY `idx_clinic_id` (`clinic_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_role_id` (`role_id`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_users_clinic` FOREIGN KEY (`clinic_id`) 
        REFERENCES `clinics` (`clinic_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_users_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) 
        REFERENCES `roles` (`role_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. STAFF TABLES
-- ============================================================================

-- Table: doctors
-- Dentist profiles
CREATE TABLE `doctors` (
    `doctor_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NOT NULL,
    `specialization` VARCHAR(255),
    `license_number` VARCHAR(100),
    `license_expiry_date` DATE,
    `education` TEXT,
    `years_of_experience` INT UNSIGNED DEFAULT 0,
    `bio` TEXT,
    `consultation_fee` DECIMAL(10, 2) DEFAULT 0.00,
    `commission_rate` DECIMAL(5, 2) DEFAULT 0.00,
    `is_available` BOOLEAN DEFAULT TRUE,
    `rating` DECIMAL(3, 2) DEFAULT 0.00,
    `total_reviews` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`doctor_id`),
    UNIQUE KEY `uk_user_id` (`user_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_specialization` (`specialization`),
    KEY `idx_is_available` (`is_available`),
    CONSTRAINT `fk_doctors_user` FOREIGN KEY (`user_id`) 
        REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_doctors_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: assistants
-- Dental assistants/nurses
CREATE TABLE `assistants` (
    `assistant_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NOT NULL,
    `license_number` VARCHAR(100),
    `certification` VARCHAR(255),
    `specialization` VARCHAR(255),
    `years_of_experience` INT UNSIGNED DEFAULT 0,
    `is_available` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`assistant_id`),
    UNIQUE KEY `uk_user_id` (`user_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_is_available` (`is_available`),
    CONSTRAINT `fk_assistants_user` FOREIGN KEY (`user_id`) 
        REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_assistants_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: receptionists
-- Front desk staff
CREATE TABLE `receptionists` (
    `receptionist_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`receptionist_id`),
    UNIQUE KEY `uk_user_id` (`user_id`),
    KEY `idx_branch_id` (`branch_id`),
    CONSTRAINT `fk_receptionists_user` FOREIGN KEY (`user_id`) 
        REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_receptionists_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. PATIENT TABLES
-- ============================================================================

-- Table: patients
-- Patient master data
CREATE TABLE `patients` (
    `patient_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` INT UNSIGNED NOT NULL,
    `patient_number` VARCHAR(50) NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `date_of_birth` DATE NOT NULL,
    `gender` ENUM('male', 'female', 'other') NOT NULL,
    `email` VARCHAR(255),
    `phone` VARCHAR(50) NOT NULL,
    `emergency_contact_name` VARCHAR(255),
    `emergency_contact_phone` VARCHAR(50),
    `blood_type` VARCHAR(10),
    `allergies` JSON,
    `medical_conditions` JSON,
    `insurance_provider` VARCHAR(255),
    `insurance_policy_number` VARCHAR(100),
    `insurance_group_number` VARCHAR(100),
    `photo_path` VARCHAR(255),
    `status` ENUM('active', 'inactive', 'deceased') DEFAULT 'active',
    `registration_date` DATE NOT NULL,
    `last_visit_date` DATE,
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`patient_id`),
    UNIQUE KEY `uk_patient_number` (`patient_number`),
    UNIQUE KEY `uk_email_phone` (`email`, `phone`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_first_name` (`first_name`),
    KEY `idx_last_name` (`last_name`),
    KEY `idx_phone` (`phone`),
    KEY `idx_status` (`status`),
    KEY `idx_registration_date` (`registration_date`),
    CONSTRAINT `fk_patients_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: patient_addresses
-- Patient address history
CREATE TABLE `patient_addresses` (
    `address_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` INT UNSIGNED NOT NULL,
    `address_type` ENUM('primary', 'secondary', 'billing') DEFAULT 'primary',
    `address_line1` VARCHAR(255) NOT NULL,
    `address_line2` VARCHAR(255),
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100),
    `zip_code` VARCHAR(20) NOT NULL,
    `country` VARCHAR(100) DEFAULT 'USA',
    `is_default` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`address_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_address_type` (`address_type`),
    CONSTRAINT `fk_patient_addresses_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. APPOINTMENT TABLES
-- ============================================================================

-- Table: appointment_status
-- Appointment status lookup
CREATE TABLE `appointment_status` (
    `status_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `status_name` VARCHAR(50) NOT NULL,
    `status_slug` VARCHAR(50) NOT NULL,
    `description` TEXT,
    `color_code` VARCHAR(7) DEFAULT '#000000',
    `is_cancellable` BOOLEAN DEFAULT TRUE,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`status_id`),
    UNIQUE KEY `uk_status_slug` (`status_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: appointments
-- Appointment scheduling
CREATE TABLE `appointments` (
    `appointment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` INT UNSIGNED NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `assistant_id` INT UNSIGNED,
    `appointment_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `duration` INT UNSIGNED NOT NULL COMMENT 'Duration in minutes',
    `appointment_type` ENUM('consultation', 'treatment', 'follow_up', 'emergency', 'checkup', 'surgery') NOT NULL,
    `status_id` INT UNSIGNED NOT NULL,
    `reason` TEXT,
    `notes` TEXT,
    `reminder_sent` BOOLEAN DEFAULT FALSE,
    `reminder_sent_at` TIMESTAMP NULL,
    `check_in_time` TIMESTAMP NULL,
    `check_out_time` TIMESTAMP NULL,
    `cancelled_by` INT UNSIGNED,
    `cancellation_reason` TEXT,
    `cancelled_at` TIMESTAMP NULL,
    `no_show` BOOLEAN DEFAULT FALSE,
    `created_by` INT UNSIGNED NOT NULL,
    `updated_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`appointment_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_assistant_id` (`assistant_id`),
    KEY `idx_appointment_date` (`appointment_date`),
    KEY `idx_start_time` (`start_time`),
    KEY `idx_status_id` (`status_id`),
    KEY `idx_appointment_type` (`appointment_type`),
    KEY `idx_created_by` (`created_by`),
    KEY `idx_doctor_date` (`doctor_id`, `appointment_date`),
    KEY `idx_patient_date` (`patient_id`, `appointment_date`),
    CONSTRAINT `fk_appointments_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_assistant` FOREIGN KEY (`assistant_id`) 
        REFERENCES `assistants` (`assistant_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_status` FOREIGN KEY (`status_id`) 
        REFERENCES `appointment_status` (`status_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_created_by` FOREIGN KEY (`created_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_updated_by` FOREIGN KEY (`updated_by`) 
        REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- Table: medical_records
-- Clinical documentation
CREATE TABLE `medical_records` (
    `record_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `appointment_id` INT UNSIGNED,
    `record_type` ENUM('examination', 'diagnosis', 'treatment', 'prescription', 'lab_result', 'imaging', 'notes') NOT NULL,
    `chief_complaint` TEXT,
    `diagnosis` TEXT,
    `findings` TEXT,
    `notes` TEXT,
    `attachments` JSON,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`record_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_appointment_id` (`appointment_id`),
    KEY `idx_record_type` (`record_type`),
    KEY `idx_created_at` (`created_at`),
    CONSTRAINT `fk_medical_records_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_medical_records_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_medical_records_appointment` FOREIGN KEY (`appointment_id`) 
        REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- 6. TREATMENT TABLES
-- ============================================================================

-- Table: treatment_categories
-- Treatment categorization
CREATE TABLE `treatment_categories` (
    `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_name` VARCHAR(255) NOT NULL,
    `category_slug` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `parent_category_id` INT UNSIGNED,
    `icon` VARCHAR(50),
    `color_code` VARCHAR(7) DEFAULT '#000000',
    `sort_order` INT UNSIGNED DEFAULT 0,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`category_id`),
    UNIQUE KEY `uk_category_slug` (`category_slug`),
    KEY `idx_parent_category_id` (`parent_category_id`),
    KEY `idx_is_active` (`is_active`),
    CONSTRAINT `fk_treatment_categories_parent` FOREIGN KEY (`parent_category_id`) 
        REFERENCES `treatment_categories` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: treatments
-- Treatment catalog
CREATE TABLE `treatments` (
    `treatment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `treatment_code` VARCHAR(50) NOT NULL,
    `treatment_name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `default_price` DECIMAL(10, 2) NOT NULL,
    `default_duration` INT UNSIGNED NOT NULL COMMENT 'Duration in minutes',
    `is_active` BOOLEAN DEFAULT TRUE,
    `requires_doctor` BOOLEAN DEFAULT TRUE,
    `requires_assistant` BOOLEAN DEFAULT FALSE,
    `requires_anesthesia` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`treatment_id`),
    UNIQUE KEY `uk_treatment_code` (`treatment_code`),
    KEY `idx_category_id` (`category_id`),
    KEY `idx_treatment_name` (`treatment_name`),
    KEY `idx_is_active` (`is_active`),
    CONSTRAINT `fk_treatments_category` FOREIGN KEY (`category_id`) 
        REFERENCES `treatment_categories` (`category_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: treatment_plans
-- Patient treatment plans
CREATE TABLE `treatment_plans` (
    `plan_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `plan_name` VARCHAR(255) NOT NULL,
    `diagnosis` TEXT,
    `total_estimated_cost` DECIMAL(10, 2) NOT NULL,
    `total_actual_cost` DECIMAL(10, 2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10, 2) DEFAULT 0.00,
    `discount_percentage` DECIMAL(5, 2) DEFAULT 0.00,
    `status` ENUM('draft', 'proposed', 'approved', 'in_progress', 'completed', 'cancelled') DEFAULT 'draft',
    `start_date` DATE,
    `estimated_completion_date` DATE,
    `actual_completion_date` DATE,
    `notes` TEXT,
    `patient_approval` BOOLEAN DEFAULT FALSE,
    `patient_approved_at` TIMESTAMP NULL,
    `created_by` INT UNSIGNED NOT NULL,
    `updated_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`plan_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_status` (`status`),
    KEY `idx_created_by` (`created_by`),
    CONSTRAINT `fk_treatment_plans_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_plans_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_plans_created_by` FOREIGN KEY (`created_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_plans_updated_by` FOREIGN KEY (`updated_by`) 
        REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: treatment_sessions
-- Individual treatment executions
CREATE TABLE `treatment_sessions` (
    `session_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `plan_id` INT UNSIGNED NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `assistant_id` INT UNSIGNED,
    `appointment_id` INT UNSIGNED,
    `treatment_id` INT UNSIGNED NOT NULL,
    `session_date` DATE NOT NULL,
    `session_time` TIME NOT NULL,
    `duration` INT UNSIGNED NOT NULL COMMENT 'Duration in minutes',
    `tooth_number` VARCHAR(50),
    `tooth_position` ENUM('upper_right', 'upper_left', 'lower_right', 'lower_left', 'front'),
    `before_photo` VARCHAR(255),
    `after_photo` VARCHAR(255),
    `notes` TEXT,
    `clinical_notes` TEXT,
    `status` ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
    `actual_cost` DECIMAL(10, 2),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`session_id`),
    KEY `idx_plan_id` (`plan_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_assistant_id` (`assistant_id`),
    KEY `idx_appointment_id` (`appointment_id`),
    KEY `idx_treatment_id` (`treatment_id`),
    KEY `idx_session_date` (`session_date`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_treatment_sessions_plan` FOREIGN KEY (`plan_id`) 
        REFERENCES `treatment_plans` (`plan_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_sessions_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_sessions_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_sessions_assistant` FOREIGN KEY (`assistant_id`) 
        REFERENCES `assistants` (`assistant_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_sessions_appointment` FOREIGN KEY (`appointment_id`) 
        REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_treatment_sessions_treatment` FOREIGN KEY (`treatment_id`) 
        REFERENCES `treatments` (`treatment_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. PRESCRIPTIONS
-- ============================================================================

-- Table: prescriptions
-- Medication prescriptions
CREATE TABLE `prescriptions` (
    `prescription_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `appointment_id` INT UNSIGNED,
    `diagnosis` TEXT,
    `notes` TEXT,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`prescription_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_appointment_id` (`appointment_id`),
    KEY `idx_is_active` (`is_active`),
    CONSTRAINT `fk_prescriptions_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_prescriptions_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_prescriptions_appointment` FOREIGN KEY (`appointment_id`) 
        REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. BILLING TABLES
-- ============================================================================

-- Table: payment_methods
-- Payment method configurations
CREATE TABLE `payment_methods` (
    `method_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `method_name` VARCHAR(100) NOT NULL,
    `method_slug` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `is_active` BOOLEAN DEFAULT TRUE,
    `processing_fee_percentage` DECIMAL(5, 2) DEFAULT 0.00,
    `sort_order` INT UNSIGNED DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`method_id`),
    UNIQUE KEY `uk_method_slug` (`method_slug`),
    KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: invoices
-- Invoice master records
CREATE TABLE `invoices` (
    `invoice_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` INT UNSIGNED NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `appointment_id` INT UNSIGNED,
    `treatment_plan_id` INT UNSIGNED,
    `invoice_number` VARCHAR(50) NOT NULL,
    `invoice_date` DATE NOT NULL,
    `due_date` DATE NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `tax_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `tax_percentage` DECIMAL(5, 2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `discount_percentage` DECIMAL(5, 2) DEFAULT 0.00,
    `discount_reason` TEXT,
    `total_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `paid_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `balance_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `status` ENUM('draft', 'sent', 'viewed', 'partial', 'paid', 'overdue', 'cancelled', 'refunded') DEFAULT 'draft',
    `notes` TEXT,
    `created_by` INT UNSIGNED NOT NULL,
    `updated_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`invoice_id`),
    UNIQUE KEY `uk_invoice_number` (`invoice_number`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_appointment_id` (`appointment_id`),
    KEY `idx_treatment_plan_id` (`treatment_plan_id`),
    KEY `idx_invoice_date` (`invoice_date`),
    KEY `idx_due_date` (`due_date`),
    KEY `idx_status` (`status`),
    KEY `idx_created_by` (`created_by`),
    CONSTRAINT `fk_invoices_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_invoices_patient` FOREIGN KEY (`patient_id`) 
        REFERENCES `patients` (`patient_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_invoices_appointment` FOREIGN KEY (`appointment_id`) 
        REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_invoices_treatment_plan` FOREIGN KEY (`treatment_plan_id`) 
        REFERENCES `treatment_plans` (`plan_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_invoices_created_by` FOREIGN KEY (`created_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_invoices_updated_by` FOREIGN KEY (`updated_by`) 
        REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: invoice_items
-- Invoice line items
CREATE TABLE `invoice_items` (
    `item_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `invoice_id` INT UNSIGNED NOT NULL,
    `treatment_id` INT UNSIGNED,
    `description` VARCHAR(500) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10, 2) NOT NULL,
    `discount_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`item_id`),
    KEY `idx_invoice_id` (`invoice_id`),
    KEY `idx_treatment_id` (`treatment_id`),
    CONSTRAINT `fk_invoice_items_invoice` FOREIGN KEY (`invoice_id`) 
        REFERENCES `invoices` (`invoice_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_invoice_items_treatment` FOREIGN KEY (`treatment_id`) 
        REFERENCES `treatments` (`treatment_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: payments
-- Payment transactions
CREATE TABLE `payments` (
    `payment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `invoice_id` INT UNSIGNED NOT NULL,
    `payment_method_id` INT UNSIGNED NOT NULL,
    `transaction_id` VARCHAR(255),
    `amount` DECIMAL(10, 2) NOT NULL,
    `payment_date` DATE NOT NULL,
    `payment_time` TIME NOT NULL,
    `reference_number` VARCHAR(255),
    `notes` TEXT,
    `status` ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'completed',
    `received_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`payment_id`),
    KEY `idx_invoice_id` (`invoice_id`),
    KEY `idx_payment_method_id` (`payment_method_id`),
    KEY `idx_payment_date` (`payment_date`),
    KEY `idx_status` (`status`),
    KEY `idx_transaction_id` (`transaction_id`),
    KEY `idx_received_by` (`received_by`),
    CONSTRAINT `fk_payments_invoice` FOREIGN KEY (`invoice_id`) 
        REFERENCES `invoices` (`invoice_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_payments_payment_method` FOREIGN KEY (`payment_method_id`) 
        REFERENCES `payment_methods` (`method_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_payments_received_by` FOREIGN KEY (`received_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: expenses
-- Clinic expenses
CREATE TABLE `expenses` (
    `expense_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` INT UNSIGNED NOT NULL,
    `expense_category` ENUM('rent', 'utilities', 'supplies', 'equipment', 'salaries', 'marketing', 'insurance', 'maintenance', 'other') NOT NULL,
    `expense_date` DATE NOT NULL,
    `description` VARCHAR(500) NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `payment_method` VARCHAR(100),
    `reference_number` VARCHAR(255),
    `vendor` VARCHAR(255),
    `receipt_path` VARCHAR(255),
    `notes` TEXT,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`expense_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_expense_category` (`expense_category`),
    KEY `idx_expense_date` (`expense_date`),
    KEY `idx_created_by` (`created_by`),
    CONSTRAINT `fk_expenses_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_expenses_created_by` FOREIGN KEY (`created_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. REPORTS
-- ============================================================================

-- Table: reports
-- Report configurations
CREATE TABLE `reports` (
    `report_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `report_name` VARCHAR(255) NOT NULL,
    `report_slug` VARCHAR(255) NOT NULL,
    `report_type` ENUM('financial', 'operational', 'clinical', 'inventory', 'staff', 'patient', 'custom') NOT NULL,
    `description` TEXT,
    `query_template` TEXT,
    `parameters` JSON,
    `is_scheduled` BOOLEAN DEFAULT FALSE,
    `schedule_frequency` ENUM('daily', 'weekly', 'monthly', 'quarterly', 'yearly'),
    `schedule_day` INT UNSIGNED,
    `schedule_time` TIME,
    `recipients` JSON,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`report_id`),
    UNIQUE KEY `uk_report_slug` (`report_slug`),
    KEY `idx_report_type` (`report_type`),
    KEY `idx_is_active` (`is_active`),
    KEY `idx_created_by` (`created_by`),
    CONSTRAINT `fk_reports_created_by` FOREIGN KEY (`created_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. FILE UPLOADS
-- ============================================================================

-- Table: uploaded_files
-- File storage metadata
CREATE TABLE `uploaded_files` (
    `file_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `entity_type` ENUM('patient', 'appointment', 'treatment', 'prescription', 'invoice', 'expense', 'general') NOT NULL,
    `entity_id` INT UNSIGNED NOT NULL,
    `file_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(500) NOT NULL,
    `file_size` BIGINT UNSIGNED NOT NULL,
    `file_type` VARCHAR(100) NOT NULL,
    `mime_type` VARCHAR(100),
    `file_category` ENUM('photo', 'document', 'xray', 'receipt', 'other') NOT NULL,
    `uploaded_by` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`file_id`),
    KEY `idx_entity` (`entity_type`, `entity_id`),
    KEY `idx_file_category` (`file_category`),
    KEY `idx_uploaded_by` (`uploaded_by`),
    KEY `idx_created_at` (`created_at`),
    CONSTRAINT `fk_uploaded_files_uploaded_by` FOREIGN KEY (`uploaded_by`) 
        REFERENCES `users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. NOTIFICATIONS
-- ============================================================================

-- Table: notifications
-- System notifications
CREATE TABLE `notifications` (
    `notification_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `notification_type` ENUM('appointment', 'payment', 'system', 'reminder', 'alert', 'message') NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `link` VARCHAR(500),
    `is_read` BOOLEAN DEFAULT FALSE,
    `read_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`notification_id`),
    KEY `idx_user_id` (`user_id`),
    KEY `idx_notification_type` (`notification_type`),
    KEY `idx_is_read` (`is_read`),
    KEY `idx_created_at` (`created_at`),
    CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) 
        REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. SCHEDULES AND LEAVES
-- ============================================================================

-- Table: schedules
-- Doctor work schedules
CREATE TABLE `schedules` (
    `schedule_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `doctor_id` INT UNSIGNED NOT NULL,
    `branch_id` INT UNSIGNED NOT NULL,
    `day_of_week` ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `break_start_time` TIME,
    `break_end_time` TIME,
    `is_available` BOOLEAN DEFAULT TRUE,
    `max_appointments` INT UNSIGNED DEFAULT 10,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`schedule_id`),
    UNIQUE KEY `uk_doctor_branch_day` (`doctor_id`, `branch_id`, `day_of_week`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_branch_id` (`branch_id`),
    KEY `idx_day_of_week` (`day_of_week`),
    KEY `idx_is_available` (`is_available`),
    CONSTRAINT `fk_schedules_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_schedules_branch` FOREIGN KEY (`branch_id`) 
        REFERENCES `branches` (`branch_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: doctor_leaves
-- Doctor leave management
CREATE TABLE `doctor_leaves` (
    `leave_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `doctor_id` INT UNSIGNED NOT NULL,
    `leave_type` ENUM('sick', 'vacation', 'personal', 'emergency', 'conference', 'other') NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `total_days` INT UNSIGNED NOT NULL,
    `reason` TEXT,
    `status` ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    `approved_by` INT UNSIGNED,
    `approved_at` TIMESTAMP NULL,
    `rejection_reason` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`leave_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_leave_type` (`leave_type`),
    KEY `idx_start_date` (`start_date`),
    KEY `idx_end_date` (`end_date`),
    KEY `idx_status` (`status`),
    KEY `idx_approved_by` (`approved_by`),
    CONSTRAINT `fk_doctor_leaves_doctor` FOREIGN KEY (`doctor_id`) 
        REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_doctor_leaves_approved_by` FOREIGN KEY (`approved_by`) 
        REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 13. COMMUNICATION LOGS
-- ============================================================================

-- Table: sms_logs
-- SMS communication logs
CREATE TABLE `sms_logs` (
    `sms_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipient_phone` VARCHAR(50) NOT NULL,
    `recipient_type` ENUM('patient', 'doctor', 'assistant', 'receptionist', 'other') NOT NULL,
    `recipient_id` INT UNSIGNED,
    `message` TEXT NOT NULL,
    `sms_type` ENUM('appointment_reminder', 'appointment_confirmation', 'payment_reminder', 'marketing', 'alert', 'other') NOT NULL,
    `status` ENUM('pending', 'sent', 'delivered', 'failed') DEFAULT 'pending',
    `gateway_response` TEXT,
    `sent_at` TIMESTAMP NULL,
    `delivered_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`sms_id`),
    KEY `idx_recipient_phone` (`recipient_phone`),
    KEY `idx_recipient` (`recipient_type`, `recipient_id`),
    KEY `idx_sms_type` (`sms_type`),
    KEY `idx_status` (`status`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: email_logs
-- Email communication logs
CREATE TABLE `email_logs` (
    `email_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipient_email` VARCHAR(255) NOT NULL,
    `recipient_type` ENUM('patient', 'doctor', 'assistant', 'receptionist', 'other') NOT NULL,
    `recipient_id` INT UNSIGNED,
    `subject` VARCHAR(500) NOT NULL,
    `body` TEXT NOT NULL,
    `email_type` ENUM('appointment_reminder', 'appointment_confirmation', 'invoice', 'payment_receipt', 'marketing', 'alert', 'other') NOT NULL,
    `status` ENUM('pending', 'sent', 'delivered', 'opened', 'clicked', 'failed', 'bounced') DEFAULT 'pending',
    `sent_at` TIMESTAMP NULL,
    `opened_at` TIMESTAMP NULL,
    `clicked_at` TIMESTAMP NULL,
    `error_message` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`email_id`),
    KEY `idx_recipient_email` (`recipient_email`),
    KEY `idx_recipient` (`recipient_type`, `recipient_id`),
    KEY `idx_email_type` (`email_type`),
    KEY `idx_status` (`status`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 14. ACTIVITY LOGS
-- ============================================================================

-- Table: activity_logs
-- User activity audit trail
CREATE TABLE `activity_logs` (
    `log_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED,
    `user_type` ENUM('user', 'patient', 'system') DEFAULT 'user',
    `action` VARCHAR(100) NOT NULL,
    `entity_type` VARCHAR(100) NOT NULL,
    `entity_id` INT UNSIGNED,
    `description` TEXT,
    `old_values` JSON,
    `new_values` JSON,
    `ip_address` VARCHAR(45),
    `user_agent` VARCHAR(500),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`log_id`),
    KEY `idx_user_id` (`user_id`),
    KEY `idx_action` (`action`),
    KEY `idx_entity` (`entity_type`, `entity_id`),
    KEY `idx_created_at` (`created_at`),
    KEY `idx_user_type` (`user_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 15. SYSTEM SETTINGS
-- ============================================================================

-- Table: system_settings
-- System configuration
CREATE TABLE `system_settings` (
    `setting_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(255) NOT NULL,
    `setting_value` TEXT,
    `setting_type` ENUM('string', 'integer', 'boolean', 'json', 'array') DEFAULT 'string',
    `category` VARCHAR(100),
    `description` TEXT,
    `is_public` BOOLEAN DEFAULT FALSE,
    `is_encrypted` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_id`),
    UNIQUE KEY `uk_setting_key` (`setting_key`),
    KEY `idx_category` (`category`),
    KEY `idx_is_public` (`is_public`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INITIAL DATA - ROLES
-- ============================================================================

INSERT INTO `roles` (`role_name`, `role_slug`, `description`, `permissions`, `is_system`) VALUES
('Super Admin', 'super_admin', 'Full system access with all permissions', '{"all": true}', TRUE),
('Clinic Admin', 'clinic_admin', 'Clinic management and configuration', '{"clinics": true, "users": true, "reports": true, "settings": true}', FALSE),
('Doctor', 'doctor', 'Dentist with clinical access', '{"patients": true, "appointments": true, "treatments": true, "prescriptions": true}', FALSE),
('Assistant', 'assistant', 'Dental assistant with clinical support access', '{"patients": true, "appointments": true, "treatments": true, "inventory": true}', FALSE),
('Receptionist', 'receptionist', 'Front desk staff with patient and billing access', '{"patients": true, "appointments": true, "invoices": true, "payments": true}', FALSE),
('Accountant', 'accountant', 'Financial and billing access', '{"invoices": true, "payments": true, "expenses": true, "reports": true}', FALSE),
('Patient', 'patient', 'Patient portal access', '{"own_appointments": true, "own_treatments": true, "own_invoices": true}', FALSE);

-- ============================================================================
-- INITIAL DATA - APPOINTMENT STATUS
-- ============================================================================

INSERT INTO `appointment_status` (`status_name`, `status_slug`, `description`, `color_code`, `is_cancellable`, `sort_order`) VALUES
('Scheduled', 'scheduled', 'Appointment is scheduled', '#3B82F6', TRUE, 1),
('Confirmed', 'confirmed', 'Appointment has been confirmed', '#10B981', TRUE, 2),
('Checked In', 'checked_in', 'Patient has checked in', '#F59E0B', FALSE, 3),
('In Progress', 'in_progress', 'Appointment is in progress', '#8B5CF6', FALSE, 4),
('Completed', 'completed', 'Appointment has been completed', '#10B981', FALSE, 5),
('Cancelled', 'cancelled', 'Appointment has been cancelled', '#EF4444', FALSE, 6),
('No Show', 'no_show', 'Patient did not show up', '#EF4444', FALSE, 7);

-- ============================================================================
-- INITIAL DATA - PAYMENT METHODS
-- ============================================================================

INSERT INTO `payment_methods` (`method_name`, `method_slug`, `description`, `is_active`, `processing_fee_percentage`, `sort_order`) VALUES
('Cash', 'cash', 'Cash payment', TRUE, 0.00, 1),
('Credit Card', 'credit_card', 'Credit card payment', TRUE, 2.50, 2),
('Debit Card', 'debit_card', 'Debit card payment', TRUE, 1.50, 3),
('Bank Transfer', 'bank_transfer', 'Bank transfer', TRUE, 0.00, 4),
('Insurance', 'insurance', 'Insurance payment', TRUE, 0.00, 5),
('Check', 'check', 'Check payment', TRUE, 0.00, 6);

-- ============================================================================
-- INITIAL DATA - SYSTEM SETTINGS
-- ============================================================================

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `category`, `description`, `is_public`) VALUES
('clinic_name', 'Dental Clinic', 'string', 'general', 'Clinic name', TRUE),
('clinic_phone', '+1-555-0123', 'string', 'general', 'Clinic phone number', TRUE),
('clinic_email', 'info@dentalclinic.com', 'string', 'general', 'Clinic email address', TRUE),
('appointment_reminder_hours', '24', 'integer', 'appointments', 'Hours before appointment to send reminder', FALSE),
('payment_due_days', '15', 'integer', 'billing', 'Number of days for payment due', FALSE),
('late_fee_percentage', '1.5', 'string', 'billing', 'Late fee percentage per month', FALSE),
('max_appointments_per_day', '20', 'integer', 'appointments', 'Maximum appointments per doctor per day', FALSE),
('currency', 'USD', 'string', 'general', 'Default currency', TRUE),
('date_format', 'Y-m-d', 'string', 'general', 'Date format', FALSE),
('time_format', 'H:i', 'string', 'general', 'Time format', FALSE);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- END OF SCHEMA
-- ============================================================================
