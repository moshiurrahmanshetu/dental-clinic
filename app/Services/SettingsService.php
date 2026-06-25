<?php
/**
 * Settings Service
 * 
 * Handles application settings management
 */

namespace App\Services;

use App\Services\AuditService;
use App\Services\FileService;

class SettingsService extends Service
{
    private $fileService;
    private $auditService;

    public function __construct()
    {
        parent::__construct();
        $this->fileService = new FileService();
        $this->auditService = new AuditService();
    }

    /**
     * Get setting value
     */
    public function get($key, $default = null)
    {
        $sql = 'SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1';
        $result = $this->query($sql, [$key]);
        
        if ($result && !empty($result)) {
            return $result[0]->setting_value;
        }
        
        return $default;
    }

    /**
     * Set setting value
     */
    public function set($key, $value, $userId = null)
    {
        $sql = 'INSERT INTO settings (setting_key, setting_value, updated_at, updated_by) 
                VALUES (?, ?, NOW(), ?) 
                ON DUPLICATE KEY UPDATE 
                setting_value = VALUES(setting_value), 
                updated_at = NOW(), 
                updated_by = VALUES(updated_by)';
        
        $result = $this->query($sql, [$key, $value, $userId]);

        // Log audit
        if ($userId) {
            $this->auditService->log(
                $userId,
                'setting_updated',
                'Settings',
                null,
                "Updated setting: {$key}"
            );
        }

        return $result;
    }

    /**
     * Get all settings
     */
    public function getAll()
    {
        $sql = 'SELECT * FROM settings ORDER BY setting_category, setting_key';
        return $this->query($sql);
    }

    /**
     * Get settings by category
     */
    public function getByCategory($category)
    {
        $sql = 'SELECT * FROM settings WHERE setting_category = ? ORDER BY setting_key';
        return $this->query($sql, [$category]);
    }

    /**
     * Update general settings
     */
    public function updateGeneralSettings($data, $userId)
    {
        $settings = [
            'app_name' => $data['app_name'] ?? 'Dental Clinic',
            'app_timezone' => $data['app_timezone'] ?? 'UTC',
            'app_currency' => $data['app_currency'] ?? 'USD',
            'app_locale' => $data['app_locale'] ?? 'en',
            'date_format' => $data['date_format'] ?? 'Y-m-d',
            'time_format' => $data['time_format'] ?? 'H:i:s'
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileService->uploadFile($_FILES['logo'], 'settings');
            if ($uploadResult['success']) {
                $this->set('app_logo', $uploadResult['file_path'], $userId);
            }
        }

        // Handle favicon upload
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileService->uploadFile($_FILES['favicon'], 'settings');
            if ($uploadResult['success']) {
                $this->set('app_favicon', $uploadResult['file_path'], $userId);
            }
        }

        return true;
    }

    /**
     * Update clinic settings
     */
    public function updateClinicSettings($data, $userId)
    {
        $settings = [
            'clinic_name' => $data['clinic_name'] ?? '',
            'clinic_address' => $data['clinic_address'] ?? '',
            'clinic_phone' => $data['clinic_phone'] ?? '',
            'clinic_email' => $data['clinic_email'] ?? '',
            'clinic_website' => $data['clinic_website'] ?? '',
            'clinic_license' => $data['clinic_license'] ?? ''
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        return true;
    }

    /**
     * Update SMTP settings
     */
    public function updateSmtpSettings($data, $userId)
    {
        $settings = [
            'smtp_host' => $data['smtp_host'] ?? '',
            'smtp_port' => $data['smtp_port'] ?? '587',
            'smtp_username' => $data['smtp_username'] ?? '',
            'smtp_password' => $data['smtp_password'] ?? '',
            'smtp_encryption' => $data['smtp_encryption'] ?? 'tls',
            'smtp_from_email' => $data['smtp_from_email'] ?? '',
            'smtp_from_name' => $data['smtp_from_name'] ?? ''
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        return true;
    }

    /**
     * Update invoice settings
     */
    public function updateInvoiceSettings($data, $userId)
    {
        $settings = [
            'invoice_prefix' => $data['invoice_prefix'] ?? 'INV',
            'invoice_start_number' => $data['invoice_start_number'] ?? '1000',
            'invoice_terms' => $data['invoice_terms'] ?? '',
            'payment_terms' => $data['payment_terms'] ?? '30',
            'tax_rate' => $data['tax_rate'] ?? '0'
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        return true;
    }

    /**
     * Update appointment settings
     */
    public function updateAppointmentSettings($data, $userId)
    {
        $settings = [
            'appointment_duration' => $data['appointment_duration'] ?? '30',
            'appointment_buffer' => $data['appointment_buffer'] ?? '15',
            'max_appointments_per_day' => $data['max_appointments_per_day'] ?? '50',
            'allow_weekend_appointments' => isset($data['allow_weekend_appointments']) ? '1' : '0',
            'auto_reminder_hours' => $data['auto_reminder_hours'] ?? '24'
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        return true;
    }

    /**
     * Update system settings
     */
    public function updateSystemSettings($data, $userId)
    {
        $settings = [
            'maintenance_mode' => isset($data['maintenance_mode']) ? '1' : '0',
            'backup_enabled' => isset($data['backup_enabled']) ? '1' : '0',
            'backup_frequency' => $data['backup_frequency'] ?? 'daily',
            'session_timeout' => $data['session_timeout'] ?? '30',
            'max_login_attempts' => $data['max_login_attempts'] ?? '5',
            'lockout_duration' => $data['lockout_duration'] ?? '15'
        ];

        foreach ($settings as $key => $value) {
            $this->set($key, $value, $userId);
        }

        return true;
    }

    /**
     * Test SMTP connection
     */
    public function testSmtp()
    {
        $emailService = new EmailService();
        return $emailService->testConnection();
    }

    /**
     * Get general settings
     */
    public function getGeneralSettings()
    {
        return [
            'app_name' => $this->get('app_name', 'Dental Clinic'),
            'app_timezone' => $this->get('app_timezone', 'UTC'),
            'app_currency' => $this->get('app_currency', 'USD'),
            'app_locale' => $this->get('app_locale', 'en'),
            'date_format' => $this->get('date_format', 'Y-m-d'),
            'time_format' => $this->get('time_format', 'H:i:s'),
            'app_logo' => $this->get('app_logo', ''),
            'app_favicon' => $this->get('app_favicon', '')
        ];
    }

    /**
     * Get clinic settings
     */
    public function getClinicSettings()
    {
        return [
            'clinic_name' => $this->get('clinic_name', ''),
            'clinic_address' => $this->get('clinic_address', ''),
            'clinic_phone' => $this->get('clinic_phone', ''),
            'clinic_email' => $this->get('clinic_email', ''),
            'clinic_website' => $this->get('clinic_website', ''),
            'clinic_license' => $this->get('clinic_license', '')
        ];
    }

    /**
     * Get SMTP settings
     */
    public function getSmtpSettings()
    {
        return [
            'smtp_host' => $this->get('smtp_host', ''),
            'smtp_port' => $this->get('smtp_port', '587'),
            'smtp_username' => $this->get('smtp_username', ''),
            'smtp_password' => $this->get('smtp_password', ''),
            'smtp_encryption' => $this->get('smtp_encryption', 'tls'),
            'smtp_from_email' => $this->get('smtp_from_email', ''),
            'smtp_from_name' => $this->get('smtp_from_name', '')
        ];
    }

    /**
     * Get invoice settings
     */
    public function getInvoiceSettings()
    {
        return [
            'invoice_prefix' => $this->get('invoice_prefix', 'INV'),
            'invoice_start_number' => $this->get('invoice_start_number', '1000'),
            'invoice_terms' => $this->get('invoice_terms', ''),
            'payment_terms' => $this->get('payment_terms', '30'),
            'tax_rate' => $this->get('tax_rate', '0')
        ];
    }

    /**
     * Get appointment settings
     */
    public function getAppointmentSettings()
    {
        return [
            'appointment_duration' => $this->get('appointment_duration', '30'),
            'appointment_buffer' => $this->get('appointment_buffer', '15'),
            'max_appointments_per_day' => $this->get('max_appointments_per_day', '50'),
            'allow_weekend_appointments' => $this->get('allow_weekend_appointments', '0'),
            'auto_reminder_hours' => $this->get('auto_reminder_hours', '24')
        ];
    }

    /**
     * Get system settings
     */
    public function getSystemSettings()
    {
        return [
            'maintenance_mode' => $this->get('maintenance_mode', '0'),
            'backup_enabled' => $this->get('backup_enabled', '0'),
            'backup_frequency' => $this->get('backup_frequency', 'daily'),
            'session_timeout' => $this->get('session_timeout', '30'),
            'max_login_attempts' => $this->get('max_login_attempts', '5'),
            'lockout_duration' => $this->get('lockout_duration', '15')
        ];
    }
}
