<?php
/**
 * Auth Controller
 * 
 * Handles login and logout functionality
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Auth;
use App\Services\AuditService;

class AuthController extends Controller
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Display login page
     */
    public function login(): void
    {
        // Redirect if already logged in
        if (Auth::check()) {
            $this->redirectToDashboard();
            return;
        }

        require APP_PATH . '/Views/auth/login.php';
    }

    /**
     * Handle login attempt
     */
    public function authenticate(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        // Validate input
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Please enter username and password';
            header('Location: /login');
            return;
        }

        // Attempt login
        $result = Auth::attempt($username, $password);

        if ($result['success']) {
            // Update last login information
            $user = Auth::user();
            User::update($user->user_id, [
                'last_login_at' => date('Y-m-d H:i:s'),
                'last_login_ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'failed_login_attempts' => 0
            ]);

            // Set remember me cookie if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                // In production, store this token in database for validation
            }

            // Redirect to appropriate dashboard
            $this->redirectToDashboard();
        } else {
            $_SESSION['error'] = $result['message'];
            $_SESSION['username'] = $username;
            header('Location: /login');
        }
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        Auth::logout();
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        $_SESSION['success'] = 'You have been logged out successfully';
        header('Location: /login');
    }

    /**
     * Redirect user to appropriate dashboard based on role
     */
    private function redirectToDashboard(): void
    {
        $user = Auth::user();
        
        if (!$user) {
            header('Location: /login');
            return;
        }

        $role = \App\Models\Role::find($user->role_id);
        
        if (!$role) {
            header('Location: /login');
            return;
        }

        switch ($role->role_slug) {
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
}
