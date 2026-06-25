<?php
/**
 * Reset Password Controller
 * 
 * Handles password reset functionality
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Auth;
use App\Services\AuditService;

class ResetPasswordController extends Controller
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Display reset password page
     */
    public function show(): void
    {
        $token = $_GET['token'] ?? '';

        // Redirect if already logged in
        if (Auth::check()) {
            header('Location: /dashboard');
            return;
        }

        if (empty($token)) {
            $_SESSION['error'] = 'Invalid reset token';
            header('Location: /forgot-password');
            return;
        }

        // Validate token
        $user = User::first(['reset_token' => $token]);

        if (!$user) {
            $_SESSION['error'] = 'Invalid reset token';
            header('Location: /forgot-password');
            return;
        }

        // Check if token is expired
        if (strtotime($user->reset_token_expires) < time()) {
            $_SESSION['error'] = 'Reset token has expired. Please request a new one.';
            header('Location: /forgot-password');
            return;
        }

        require APP_PATH . '/Views/auth/reset-password.php';
    }

    /**
     * Handle password reset
     */
    public function reset(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        try {
            if (empty($token)) {
                throw new \Exception('Invalid reset token');
            }

            if (empty($password)) {
                throw new \Exception('Password is required');
            }

            if (strlen($password) < 8) {
                throw new \Exception('Password must be at least 8 characters');
            }

            if ($password !== $confirmPassword) {
                throw new \Exception('Passwords do not match');
            }

            // Find user by token
            $user = User::first(['reset_token' => $token]);

            if (!$user) {
                throw new \Exception('Invalid reset token');
            }

            // Check if token is expired
            if (strtotime($user->reset_token_expires) < time()) {
                throw new \Exception('Reset token has expired. Please request a new one.');
            }

            // Hash new password
            $passwordHash = Auth::hashPassword($password);

            // Update password and clear token
            User::update($user->user_id, [
                'password_hash' => $passwordHash,
                'reset_token' => null,
                'reset_token_expires' => null,
                'password_changed_at' => date('Y-m-d H:i:s'),
                'failed_login_attempts' => 0
            ]);

            // Log password reset
            $this->auditService->log('password_reset', 'user', $user->user_id, 'Password reset successfully');

            $_SESSION['success'] = 'Password has been reset successfully. Please login with your new password.';
            header('Location: /login');
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reset-password?token=' . $token);
        }
    }
}
