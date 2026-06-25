<?php
/**
 * Dashboard Controller
 * 
 * Handles dashboard functionality for all user roles
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Doctor;
use App\Models\Assistant;
use App\Models\Receptionist;

class DashboardController extends Controller
{
    /**
     * Generic dashboard (fallback)
     */
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: /login');
            return;
        }

        $user = Auth::user();
        $role = \App\Models\Role::find($user->role_id);

        if (!$role) {
            header('Location: /login');
            return;
        }

        // Redirect to role-specific dashboard
        $this->redirectToRoleDashboard($role->role_slug);
    }

    /**
     * Super Admin Dashboard
     */
    public function admin(): void
    {
        $this->requireAuth(['super_admin']);

        $stats = [
            'total_patients' => Patient::count(),
            'total_staff' => Doctor::count() + Assistant::count() + Receptionist::count(),
            'today_appointments' => Appointment::count(['appointment_date' => date('Y-m-d')]),
            'monthly_revenue' => $this->getMonthlyRevenue(),
            'pending_invoices' => Invoice::count(['status' => 'pending'])
        ];

        $pageTitle = 'Super Admin Dashboard';
        $breadcrumbs = ['Dashboard', 'Super Admin'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/admin.php';
    }

    /**
     * Clinic Admin Dashboard
     */
    public function clinic(): void
    {
        $this->requireAuth(['clinic_admin', 'super_admin']);

        $stats = [
            'total_patients' => Patient::count(),
            'total_staff' => Doctor::count() + Assistant::count() + Receptionist::count(),
            'today_appointments' => Appointment::count(['appointment_date' => date('Y-m-d')]),
            'monthly_revenue' => $this->getMonthlyRevenue(),
            'pending_invoices' => Invoice::count(['status' => 'pending'])
        ];

        $pageTitle = 'Clinic Admin Dashboard';
        $breadcrumbs = ['Dashboard', 'Clinic Admin'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/clinic.php';
    }

    /**
     * Doctor Dashboard
     */
    public function doctor(): void
    {
        $this->requireAuth(['doctor']);

        $user = Auth::user();
        $doctor = Doctor::first(['user_id' => $user->user_id]);

        $stats = [
            'today_appointments' => $doctor ? Appointment::count(['doctor_id' => $doctor->doctor_id, 'appointment_date' => date('Y-m-d')]) : 0,
            'active_treatments' => $this->getDoctorActiveTreatments($doctor->doctor_id ?? 0),
            'follow_ups' => $this->getDoctorFollowUps($doctor->doctor_id ?? 0)
        ];

        $pageTitle = 'Doctor Dashboard';
        $breadcrumbs = ['Dashboard', 'Doctor'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/doctor.php';
    }

    /**
     * Assistant Dashboard
     */
    public function assistant(): void
    {
        $this->requireAuth(['assistant']);

        $user = Auth::user();
        $assistant = Assistant::first(['user_id' => $user->user_id]);

        $stats = [
            'today_appointments' => $assistant ? Appointment::count(['appointment_date' => date('Y-m-d')]) : 0,
            'active_treatments' => $this->getActiveTreatments(),
            'follow_ups' => $this->getFollowUps()
        ];

        $pageTitle = 'Assistant Dashboard';
        $breadcrumbs = ['Dashboard', 'Assistant'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/assistant.php';
    }

    /**
     * Receptionist Dashboard
     */
    public function reception(): void
    {
        $this->requireAuth(['receptionist']);

        $stats = [
            'today_appointments' => Appointment::count(['appointment_date' => date('Y-m-d')]),
            'new_registrations' => Patient::count(['DATE(created_at)' => date('Y-m-d')]),
            'today_collections' => $this->getTodayCollections()
        ];

        $pageTitle = 'Receptionist Dashboard';
        $breadcrumbs = ['Dashboard', 'Receptionist'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/reception.php';
    }

    /**
     * Patient Dashboard
     */
    public function patient(): void
    {
        $this->requireAuth(['patient']);

        $user = Auth::user();
        // Find patient by matching email since patients table doesn't have user_id
        $patient = Patient::first(['email' => $user->email]);

        $stats = [
            'upcoming_appointments' => $patient ? $this->getPatientUpcomingAppointments($patient->patient_id) : 0,
            'active_treatments' => $patient ? $this->getPatientActiveTreatments($patient->patient_id) : 0,
            'prescriptions' => $patient ? $this->getPatientPrescriptions($patient->patient_id) : 0,
            'due_amount' => $patient ? $this->getPatientDueAmount($patient->patient_id) : 0
        ];

        $pageTitle = 'Patient Dashboard';
        $breadcrumbs = ['Dashboard', 'Patient'];

        require APP_PATH . '/Views/layouts/app.php';
        require APP_PATH . '/Views/dashboard/patient.php';
    }

    /**
     * Redirect to role-specific dashboard
     */
    private function redirectToRoleDashboard(string $roleSlug): void
    {
        switch ($roleSlug) {
            case 'super_admin':
                header('Location: /admin/dashboard');
                break;
            case 'clinic_admin':
                header('Location: /clinic/dashboard');
                break;
            case 'doctor':
                header('Location: /doctor/dashboard');
                break;
            case 'assistant':
                header('Location: /assistant/dashboard');
                break;
            case 'receptionist':
                header('Location: /reception/dashboard');
                break;
            case 'patient':
                header('Location: /patient/dashboard');
                break;
            default:
                header('Location: /dashboard');
        }
    }

    /**
     * Require authentication with specific roles
     */
    private function requireAuth(array $allowedRoles): void
    {
        if (!Auth::check()) {
            header('Location: /login');
            return;
        }

        $user = Auth::user();
        $role = \App\Models\Role::find($user->role_id);

        if (!$role || !in_array($role->role_slug, $allowedRoles)) {
            $_SESSION['error'] = 'Access denied';
            header('Location: /dashboard');
            return;
        }
    }

    /**
     * Get monthly revenue
     */
    private function getMonthlyRevenue(): float
    {
        $sql = 'SELECT COALESCE(SUM(total_amount), 0) as revenue
                FROM invoices
                WHERE MONTH(invoice_date) = MONTH(CURRENT_DATE)
                AND YEAR(invoice_date) = YEAR(CURRENT_DATE)';

        $result = \App\Models\Model::query($sql);
        return $result[0]->revenue ?? 0;
    }

    /**
     * Get doctor active treatments
     */
    private function getDoctorActiveTreatments(int $doctorId): int
    {
        $sql = 'SELECT COUNT(*) as count
                FROM treatment_sessions
                WHERE doctor_id = ? AND status = "in_progress"';

        $result = \App\Models\Model::query($sql, [$doctorId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Get doctor follow-ups
     */
    private function getDoctorFollowUps(int $doctorId): int
    {
        $sql = 'SELECT COUNT(*) as count
                FROM appointments
                WHERE doctor_id = ? AND appointment_date >= CURRENT_DATE AND appointment_type = "follow_up"';

        $result = \App\Models\Model::query($sql, [$doctorId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Get active treatments
     */
    private function getActiveTreatments(): int
    {
        $sql = 'SELECT COUNT(*) as count FROM treatment_sessions WHERE status = "in_progress"';
        $result = \App\Models\Model::query($sql);
        return $result[0]->count ?? 0;
    }

    /**
     * Get follow-ups
     */
    private function getFollowUps(): int
    {
        $sql = 'SELECT COUNT(*) as count FROM appointments WHERE appointment_date >= CURRENT_DATE AND appointment_type = "follow_up"';
        $result = \App\Models\Model::query($sql);
        return $result[0]->count ?? 0;
    }

    /**
     * Get today's collections
     */
    private function getTodayCollections(): float
    {
        $sql = 'SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE payment_date = CURRENT_DATE';
        $result = \App\Models\Model::query($sql);
        return $result[0]->total ?? 0;
    }

    /**
     * Get patient active treatments
     */
    private function getPatientActiveTreatments(int $patientId): int
    {
        $sql = 'SELECT COUNT(*) as count
                FROM treatment_sessions
                WHERE patient_id = ? AND status = "in_progress"';

        $result = \App\Models\Model::query($sql, [$patientId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Get patient upcoming appointments
     */
    private function getPatientUpcomingAppointments(int $patientId): int
    {
        $sql = 'SELECT COUNT(*) as count
                FROM appointments
                WHERE patient_id = ? AND appointment_date >= CURRENT_DATE AND status_id = (SELECT status_id FROM appointment_status WHERE status_slug = "scheduled" LIMIT 1)';

        $result = \App\Models\Model::query($sql, [$patientId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Get patient prescriptions
     */
    private function getPatientPrescriptions(int $patientId): int
    {
        $sql = 'SELECT COUNT(*) as count FROM prescriptions WHERE patient_id = ?';
        $result = \App\Models\Model::query($sql, [$patientId]);
        return $result[0]->count ?? 0;
    }

    /**
     * Get patient due amount
     */
    private function getPatientDueAmount(int $patientId): float
    {
        $sql = 'SELECT COALESCE(SUM(total_amount - paid_amount), 0) as due
                FROM invoices
                WHERE patient_id = ? AND status = "pending"';

        $result = \App\Models\Model::query($sql, [$patientId]);
        return $result[0]->due ?? 0;
    }
}
