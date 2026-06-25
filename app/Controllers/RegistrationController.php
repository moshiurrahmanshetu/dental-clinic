<?php
/**
 * Registration Controller
 * 
 * Handles user registration functionality
 */

namespace App\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Patient;
use App\Models\Clinic;
use App\Models\Branch;
use App\Helpers\Auth;
use App\Services\AuditService;
use App\Services\EmailService;

class RegistrationController extends Controller
{
    private AuditService $auditService;
    private EmailService $emailService;

    public function __construct()
    {
        $this->auditService = new AuditService();
        $this->emailService = new EmailService();
    }

    /**
     * Display registration page
     */
    public function register(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            redirect('/dashboard');
            return;
        }

        require APP_PATH . '/Views/auth/register.php';
    }

    /**
     * Handle registration
     */
    public function store(): void
    {
        $data = $_POST;

        try {
            // Validate required fields
            $this->validateRegistrationData($data);

            // Check if username already exists
            if (User::first(['username' => $data['username']])) {
                throw new \Exception('Username already exists');
            }

            // Check if email already exists
            if (User::first(['email' => $data['email']])) {
                throw new \Exception('Email already exists');
            }

            // Check if phone already exists
            if (User::first(['phone' => $data['phone']])) {
                throw new \Exception('Phone number already exists');
            }

            // Validate password confirmation
            if ($data['password'] !== $data['confirm_password']) {
                throw new \Exception('Passwords do not match');
            }

            // Get patient role
            $patientRole = Role::first(['role_slug' => 'patient']);
            if (!$patientRole) {
                throw new \Exception('Patient role not found');
            }
            // Get default clinic and branch
            $clinicList = Clinic::all([], 'clinic_id', 'ASC', 1);
            $clinic = $clinicList[0] ?? null;

            if (!$clinic) {
                throw new \Exception('No clinic found. Please contact administrator.');
            }

            $branchList = Branch::all(
                ['clinic_id' => $clinic->clinic_id],
                'branch_id',
                'ASC',
                1
            );

            $branch = $branchList[0] ?? null;

            if (!$branch) {
                throw new \Exception('No branch found. Please contact administrator.');
            }
            // Hash password
            $passwordHash = Auth::hashPassword($data['password']);

           $userId = User::create([
                'clinic_id' => $clinic->clinic_id,
                'branch_id' => $branch->branch_id,

                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => $passwordHash,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'],

                'role_id' => $patientRole->role_id,

                'status' => 'active',
                'email_verified' => false,
                'phone_verified' => false
            ]);

         Patient::create([
    'branch_id' => $branch->branch_id,
    'patient_number' => 'PAT-' . time(),

    'first_name' => $data['first_name'],
    'last_name'  => $data['last_name'],

    'date_of_birth' => $data['date_of_birth'],
    'gender' => $data['gender'],

    'email' => $data['email'],
    'phone' => $data['phone'],

    'emergency_contact_name' => null,
    'emergency_contact_phone' => null,

    'blood_type' => null,
    'allergies' => null,
    'medical_conditions' => null,

    'insurance_provider' => null,
    'insurance_policy_number' => null,

    'photo_path' => null,

    'status' => 'active',

    'registration_date' => date('Y-m-d'),

    'last_visit_date' => null,

    'notes' => null
]);

            // Log registration
            $this->auditService->log('create', 'user', $userId, 'User registered via public registration');

            // Send welcome email (don't fail registration if email fails)
            try {
                $user = User::find($userId);
                if ($user) {
                    $this->emailService->sendWelcomeEmail($user->email, $user->first_name);
                }
            } catch (\Exception $e) {
                // Log error but don't fail registration
                error_log('Failed to send welcome email: ' . $e->getMessage());
            }

            $_SESSION['success'] = 'Registration successful! Please login with your credentials.';
            redirect('/login');
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $_SESSION['old'] = $data;
            redirect('/register');
        }
    }

    /**
     * Validate registration data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateRegistrationData(array $data): void
    {
        if (empty($data['first_name'])) {
            throw new \Exception('First name is required');
        }

        if (empty($data['last_name'])) {
            throw new \Exception('Last name is required');
        }

        if (empty($data['username'])) {
            throw new \Exception('Username is required');
        }

        if (strlen($data['username']) < 3) {
            throw new \Exception('Username must be at least 3 characters');
        }

        if (empty($data['email'])) {
            throw new \Exception('Email is required');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        if (empty($data['phone'])) {
            throw new \Exception('Phone number is required');
        }

        if (empty($data['password'])) {
            throw new \Exception('Password is required');
        }

        if (strlen($data['password']) < 8) {
            throw new \Exception('Password must be at least 8 characters');
        }

        if (empty($data['confirm_password'])) {
            throw new \Exception('Please confirm your password');
        }

        if (empty($data['date_of_birth'])) {
            throw new \Exception('Date of birth is required');
        }

        if (empty($data['gender'])) {
            throw new \Exception('Gender is required');
        }

        if (empty($data['address'])) {
            throw new \Exception('Address is required');
        }

        // Check terms and conditions
        if (!isset($data['terms'])) {
            throw new \Exception('You must agree to the Terms & Conditions');
        }

        // Check privacy policy
        if (!isset($data['privacy'])) {
            throw new \Exception('You must agree to the Privacy Policy');
        }
    }
}
