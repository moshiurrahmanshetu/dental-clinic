<?php
/**
 * Settings Controller
 * 
 * Handles application settings management
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Services\SettingsService;

class SettingsController extends Controller
{
    private $settingsService;

    public function __construct()
    {
        $this->settingsService = new SettingsService();
    }

    /**
     * Display general settings
     */
    public function general(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $settings = $this->settingsService->getGeneralSettings();

        $pageTitle = 'General Settings';
        $breadcrumbs = ['Settings', 'General'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/general.php';
    }

    /**
     * Update general settings
     */
    public function updateGeneral(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateGeneralSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'General settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update general settings';
        }

        header('Location: /settings/general');
    }

    /**
     * Display clinic settings
     */
    public function clinic(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $settings = $this->settingsService->getClinicSettings();

        $pageTitle = 'Clinic Settings';
        $breadcrumbs = ['Settings', 'Clinic'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/clinic.php';
    }

    /**
     * Update clinic settings
     */
    public function updateClinic(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateClinicSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Clinic settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update clinic settings';
        }

        header('Location: /settings/clinic');
    }

    /**
     * Display SMTP settings
     */
    public function smtp(): void
    {
        $this->requireAuth(['super_admin']);

        $settings = $this->settingsService->getSmtpSettings();

        $pageTitle = 'SMTP Settings';
        $breadcrumbs = ['Settings', 'SMTP'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/smtp.php';
    }

    /**
     * Update SMTP settings
     */
    public function updateSmtp(): void
    {
        $this->requireAuth(['super_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateSmtpSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'SMTP settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update SMTP settings';
        }

        header('Location: /settings/smtp');
    }

    /**
     * Test SMTP connection
     */
    public function testSmtp(): void
    {
        $this->requireAuth(['super_admin']);

        $result = $this->settingsService->testSmtp();

        if ($result) {
            $_SESSION['success'] = 'SMTP connection successful';
        } else {
            $_SESSION['error'] = 'SMTP connection failed';
        }

        header('Location: /settings/smtp');
    }

    /**
     * Display invoice settings
     */
    public function invoice(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $settings = $this->settingsService->getInvoiceSettings();

        $pageTitle = 'Invoice Settings';
        $breadcrumbs = ['Settings', 'Invoice'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/invoice.php';
    }

    /**
     * Update invoice settings
     */
    public function updateInvoice(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateInvoiceSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Invoice settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update invoice settings';
        }

        header('Location: /settings/invoice');
    }

    /**
     * Display appointment settings
     */
    public function appointments(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $settings = $this->settingsService->getAppointmentSettings();

        $pageTitle = 'Appointment Settings';
        $breadcrumbs = ['Settings', 'Appointments'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/appointments.php';
    }

    /**
     * Update appointment settings
     */
    public function updateAppointments(): void
    {
        $this->requireAuth(['super_admin', 'clinic_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateAppointmentSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'Appointment settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update appointment settings';
        }

        header('Location: /settings/appointments');
    }

    /**
     * Display system settings
     */
    public function system(): void
    {
        $this->requireAuth(['super_admin']);

        $settings = $this->settingsService->getSystemSettings();

        $pageTitle = 'System Settings';
        $breadcrumbs = ['Settings', 'System'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/system.php';
    }

    /**
     * Update system settings
     */
    public function updateSystem(): void
    {
        $this->requireAuth(['super_admin']);

        $user = Auth::user();

        $result = $this->settingsService->updateSystemSettings($_POST, $user->user_id);

        if ($result) {
            $_SESSION['success'] = 'System settings updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update system settings';
        }

        header('Location: /settings/system');
    }

    /**
     * Display users management (placeholder for now)
     */
    public function users(): void
    {
        $this->requireAuth(['super_admin']);

        $pageTitle = 'Users';
        $breadcrumbs = ['Settings', 'Users'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/users.php';
    }

    /**
     * Display roles management (placeholder for now)
     */
    public function roles(): void
    {
        $this->requireAuth(['super_admin']);

        $pageTitle = 'Roles';
        $breadcrumbs = ['Settings', 'Roles'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/roles.php';
    }

    /**
     * Create user (placeholder for now)
     */
    public function createUser(): void
    {
        $this->requireAuth(['super_admin']);

        $pageTitle = 'Create User';
        $breadcrumbs = ['Settings', 'Users', 'Create'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/settings/create-user.php';
    }
}
