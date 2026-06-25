<?php
/**
 * Forgot Password Controller
 * 
 * Handles password reset request functionality
 */

namespace App\Controllers;

use App\Models\User;
use App\Services\AuditService;
use App\Services\EmailService;

class ForgotPasswordController extends Controller
{
    private AuditService $auditService;
    private EmailService $emailService;

    public function __construct()
    {
        $this->auditService = new AuditService();
        $this->emailService = new EmailService();
    }

    /**
     * Display forgot password page
     */
    public function show(): void
    {
        // Redirect if already logged in
        if (\App\Helpers\Auth::check()) {
            header('Location: /dashboard');
            return;
        }

        require APP_PATH . '/Views/auth/forgot-password.php';
    }

    /**
     * Handle password reset request
     */
    public function sendResetLink(): void
    {
        $email = $_POST['email'] ?? '';

        try {
            if (empty($email)) {
                throw new \Exception('Email is required');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Invalid email format');
            }

            // Find user by email
            $user = User::first(['email' => $email]);

            if (!$user) {
                // Don't reveal if email exists for security
                $_SESSION['success'] = 'If an account exists with this email, a password reset link has been sent.';
                header('Location: /forgot-password');
                return;
            }

            // Generate secure reset token
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Store token in user record (in production, use separate password_resets table)
            User::update($user->user_id, [
                'reset_token' => $token,
                'reset_token_expires' => $expiresAt
            ]);

            // Send password reset email
            $resetLink = url('/reset-password?token=' . $token);
            $this->emailService->sendPasswordResetEmail($user->email, $user->first_name, $resetLink);

            // Log password reset request
            $this->auditService->log('password_reset_request', 'user', $user->user_id, 'Password reset requested');

            $_SESSION['success'] = 'If an account exists with this email, a password reset link has been sent.';
            header('Location: /forgot-password');
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /forgot-password');
        }
    }
}
