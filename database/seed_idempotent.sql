-- ============================================================================
-- Dental Clinic Management System - Idempotent Default Data Seeder
-- ============================================================================
-- This file contains default data required for the system to function
-- Run this after importing schema.sql
-- This seeder is idempotent - can be run multiple times without errors
-- ============================================================================
-- ============================================================================
-- 1. CLINICS
-- ============================================================================

INSERT IGNORE INTO `clinics` (
    `clinic_name`, 
    `clinic_code`, 
    `email`, 
    `phone`, 
    `address`, 
    `city`, 
    `state`, 
    `zip_code`, 
    `country`, 
    `status`, 
    `subscription_plan`, 
    `max_branches`, 
    `max_users`
) VALUES (
    'Dental Care Clinic',
    'DCC001',
    'info@dentalcareclinic.com',
    '+1-555-0100',
    '123 Main Street',
    'New York',
    'NY',
    '10001',
    'USA',
    'active',
    'premium',
    10,
    100
);

-- ============================================================================
-- 2. BRANCHES
-- ============================================================================

INSERT IGNORE INTO `branches` (
    `clinic_id`,
    `branch_name`,
    `branch_code`,
    `email`,
    `phone`,
    `address`,
    `city`,
    `state`,
    `zip_code`,
    `country`,
    `opening_time`,
    `closing_time`,
    `timezone`,
    `status`
) VALUES (
    1,
    'Main Branch',
    'MB001',
    'main@dentalcareclinic.com',
    '+1-555-0101',
    '123 Main Street',
    'New York',
    'NY',
    '10001',
    'USA',
    '09:00:00',
    '18:00:00',
    'America/New_York',
    'active'
);

-- ============================================================================
-- 3. ROLES
-- ============================================================================

INSERT IGNORE INTO `roles` (
    `role_name`,
    `role_slug`,
    `description`,
    `permissions`,
    `is_system`,
    `is_active`
) VALUES
('Super Admin', 'super_admin', 'Full system access', '{"all": true}', true, true),
('Clinic Admin', 'clinic_admin', 'Clinic management access', '{"patients": true, "appointments": true, "billing": true, "staff": true, "reports": true}', true, true),
('Doctor', 'doctor', 'Doctor access', '{"patients": true, "appointments": true, "treatments": true, "prescriptions": true}', true, true),
('Assistant', 'assistant', 'Dental assistant access', '{"patients": true, "appointments": true, "treatments": true}', true, true),
('Receptionist', 'receptionist', 'Reception access', '{"patients": true, "appointments": true, "billing": true}', true, true),
('Patient', 'patient', 'Patient portal access', '{"appointments": true, "prescriptions": true, "invoices": true}', true, true);

-- ============================================================================
-- 4. APPOINTMENT STATUS
-- ============================================================================

INSERT IGNORE INTO `appointment_status` (
    `status_name`,
    `status_slug`,
    `description`,
    `color_code`,
    `is_cancellable`,
    `sort_order`
) VALUES
('Scheduled', 'scheduled', 'Appointment is scheduled', '#3b82f6', true, 1),
('Confirmed', 'confirmed', 'Appointment is confirmed', '#10b981', true, 2),
('In Progress', 'in_progress', 'Appointment is in progress', '#f59e0b', false, 3),
('Completed', 'completed', 'Appointment is completed', '#10b981', false, 4),
('Cancelled', 'cancelled', 'Appointment is cancelled', '#ef4444', false, 5),
('No Show', 'no_show', 'Patient did not show up', '#ef4444', false, 6);

-- ============================================================================
-- 5. PAYMENT METHODS
-- ============================================================================

INSERT IGNORE INTO `payment_methods` (
    `method_name`,
    `method_slug`,
    `description`,
    `is_active`,
    `processing_fee_percentage`,
    `sort_order`
) VALUES
('Cash', 'cash', 'Cash payment', true, 0.00, 1),
('Credit Card', 'credit_card', 'Credit card payment', true, 2.50, 2),
('Debit Card', 'debit_card', 'Debit card payment', true, 1.50, 3),
('Bank Transfer', 'bank_transfer', 'Bank transfer', true, 0.00, 4),
('Insurance', 'insurance', 'Insurance payment', true, 0.00, 5);

-- ============================================================================
-- 6. TREATMENT CATEGORIES
-- ============================================================================

INSERT IGNORE INTO `treatment_categories` (
    `category_name`,
    `category_slug`,
    `description`,
    `icon`,
    `color_code`,
    `sort_order`,
    `is_active`
) VALUES
('General Dentistry', 'general-dentistry', 'General dental procedures', 'tooth', '#3b82f6', 1, true),
('Cosmetic Dentistry', 'cosmetic-dentistry', 'Cosmetic dental procedures', 'sparkle', '#ec4899', 2, true),
('Orthodontics', 'orthodontics', 'Teeth alignment procedures', 'align', '#8b5cf6', 3, true),
('Oral Surgery', 'oral-surgery', 'Surgical dental procedures', 'scissors', '#ef4444', 4, true),
('Pediatric Dentistry', 'pediatric-dentistry', 'Children dental care', 'child', '#f59e0b', 5, true);

-- ============================================================================
-- 7. TREATMENTS
-- ============================================================================

INSERT IGNORE INTO `treatments` (
    `category_id`,
    `treatment_code`,
    `treatment_name`,
    `description`,
    `default_price`,
    `default_duration`,
    `is_active`,
    `requires_doctor`,
    `requires_assistant`,
    `requires_anesthesia`
) VALUES
-- General Dentistry
(1, 'GD001', 'Dental Checkup', 'Routine dental examination and cleaning', 75.00, 30, true, true, false, false),
(1, 'GD002', 'Dental Cleaning', 'Professional teeth cleaning', 50.00, 30, true, false, false, false),
(1, 'GD003', 'Tooth Extraction', 'Simple tooth extraction', 150.00, 45, true, true, true, true),
(1, 'GD004', 'Root Canal', 'Root canal treatment', 500.00, 90, true, true, true, true),
(1, 'GD005', 'Dental Filling', 'Composite tooth filling', 120.00, 45, true, true, false, true),
-- Cosmetic Dentistry
(2, 'CD001', 'Teeth Whitening', 'Professional teeth whitening', 300.00, 60, true, true, false, false),
(2, 'CD002', 'Veneers', 'Porcelain veneers per tooth', 800.00, 90, true, true, true, true),
(2, 'CD003', 'Dental Bonding', 'Tooth bonding procedure', 200.00, 45, true, true, false, true),
-- Orthodontics
(3, 'OD001', 'Braces Consultation', 'Initial braces consultation', 100.00, 30, true, true, false, false),
(3, 'OD002', 'Invisalign', 'Clear aligners per month', 400.00, 30, true, true, false, false),
-- Oral Surgery
(4, 'OS001', 'Wisdom Tooth Extraction', 'Surgical wisdom tooth removal', 350.00, 60, true, true, true, true),
(4, 'OS002', 'Dental Implant', 'Single tooth implant', 2000.00, 120, true, true, true, true),
-- Pediatric Dentistry
(5, 'PD001', 'Child Checkup', 'Pediatric dental examination', 50.00, 30, true, true, false, false),
(5, 'PD002', 'Fluoride Treatment', 'Fluoride application', 30.00, 15, true, false, false, false);

-- ============================================================================
-- 8. ADMIN USER
-- ============================================================================

-- Note: Password hash is for 'password' using bcrypt
-- Only insert if username and email don't exist
INSERT IGNORE INTO `users` (
    `clinic_id`,
    `branch_id`,
    `role_id`,
    `username`,
    `email`,
    `password_hash`,
    `first_name`,
    `last_name`,
    `phone`,
    `status`,
    `email_verified`,
    `phone_verified`
) VALUES (
    1,
    1,
    1,
    'admin',
    'admin@dentalcareclinic.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'System',
    'Administrator',
    '+1-555-0100',
    'active',
    true,
    true
);

-- ============================================================================
-- 9. SYSTEM SETTINGS
-- ============================================================================

INSERT IGNORE INTO `system_settings` (
    `setting_key`,
    `setting_value`,
    `setting_type`,
    `description`,
    `category`
) VALUES
-- General Settings
('clinic_name', 'Dental Care Clinic', 'string', 'Clinic name', 'general'),
('clinic_phone', '+1-555-0100', 'string', 'Clinic phone number', 'general'),
('clinic_email', 'info@dentalcareclinic.com', 'string', 'Clinic email address', 'general'),
('currency', 'USD', 'string', 'Default currency', 'general'),
('timezone', 'America/New_York', 'string', 'System timezone', 'general'),
('date_format', 'M d, Y', 'string', 'Default date format', 'general'),
('time_format', 'h:i A', 'string', 'Default time format', 'general'),

-- Appointment Settings
('appointment_duration', '30', 'integer', 'Default appointment duration in minutes', 'appointments'),
('appointment_buffer', '15', 'integer', 'Buffer time between appointments in minutes', 'appointments'),
('advance_booking_days', '90', 'integer', 'Maximum days in advance for booking', 'appointments'),
('cancellation_hours', '24', 'integer', 'Minimum hours before cancellation', 'appointments'),
('auto_reminder', 'true', 'boolean', 'Send automatic appointment reminders', 'appointments'),
('reminder_hours', '24', 'integer', 'Hours before appointment to send reminder', 'appointments'),

-- Invoice Settings
('invoice_prefix', 'INV-', 'string', 'Invoice number prefix', 'invoice'),
('invoice_start_number', '1001', 'integer', 'Starting invoice number', 'invoice'),
('tax_rate', '0.00', 'decimal', 'Default tax rate percentage', 'invoice'),
('payment_terms', '30', 'integer', 'Default payment terms in days', 'invoice'),
('late_fee_percentage', '5.00', 'decimal', 'Late fee percentage', 'invoice'),
('late_fee_days', '7', 'integer', 'Days after due to apply late fee', 'invoice'),

-- Notification Settings
('email_notifications', 'true', 'boolean', 'Enable email notifications', 'notifications'),
('sms_notifications', 'false', 'boolean', 'Enable SMS notifications', 'notifications'),
('appointment_confirmation', 'true', 'boolean', 'Send appointment confirmation', 'notifications'),
('appointment_reminder', 'true', 'boolean', 'Send appointment reminders', 'notifications'),
('payment_confirmation', 'true', 'boolean', 'Send payment confirmation', 'notifications');

-- ============================================================================
-- END OF IDEMPOTENT SEEDER
-- ============================================================================
