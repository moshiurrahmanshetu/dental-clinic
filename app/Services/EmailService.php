<?php
/**
 * Email Service
 * 
 * Handles email sending functionality
 */

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService extends Service
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    /**
     * Configure mailer
     *
     * @return void
     */
    private function configure(): void
    {
        $this->mailer->isSMTP();
        $this->mailer->Host = env('MAIL_HOST', 'smtp.example.com');
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = env('MAIL_USERNAME', '');
        $this->mailer->Password = env('MAIL_PASSWORD', '');
        $this->mailer->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
        $this->mailer->Port = env('MAIL_PORT', 587);
        
        $this->mailer->setFrom(
            env('MAIL_FROM_ADDRESS', 'noreply@dentalclinic.com'),
            env('MAIL_FROM_NAME', 'Dental Clinic')
        );
        
        $this->mailer->isHTML(true);
        $this->mailer->CharSet = 'UTF-8';
    }

    /**
     * Send email
     *
     * @param string $to
     * @param string $subject
     * @param string $body
     * @param string $type
     * @return bool
     */
    public function send(string $to, string $subject, string $body, string $type = 'general'): bool
    {
        try {
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;

            $result = $this->mailer->send();

            // Log email
            $this->logEmail($to, $subject, $type, $result, null, $body);

            // Clear recipients for next email
            $this->mailer->clearAddresses();

            return $result;

        } catch (Exception $e) {
            $this->logEmail($to, $subject, $type, false, $e->getMessage(), $body);
            return false;
        }
    }

    /**
     * Send email to multiple recipients
     *
     * @param array $recipients
     * @param string $subject
     * @param string $body
     * @param string $type
     * @return int
     */
    public function sendBulk(array $recipients, string $subject, string $body, string $type = 'general'): int
    {
        $sentCount = 0;
        
        foreach ($recipients as $recipient) {
            if ($this->send($recipient, $subject, $body, $type)) {
                $sentCount++;
            }
        }
        
        return $sentCount;
    }

    /**
     * Log email
     *
     * @param string $to
     * @param string $subject
     * @param string $type
     * @param bool $sent
     * @param string|null $error
     * @param string|null $body
     * @return void
     */
    private function logEmail(string $to, string $subject, string $type, bool $sent, ?string $error = null, ?string $body = null): void
    {
        $data = [
            'recipient_email' => $to,
            'recipient_type' => 'patient',
            'subject' => $subject,
            'body' => $body ? substr($body, 0, 1000) : '', // Truncate for storage
            'email_type' => $type,
            'status' => $sent ? 'sent' : 'failed',
            'sent_at' => $sent ? date('Y-m-d H:i:s') : null,
            'error_message' => $error
        ];

        // Use direct query since we don't have EmailLog model yet
        $sql = "INSERT INTO email_logs (recipient_email, subject, body, email_type, status, sent_at, error_message, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        try {
            $db = $this->getDbConnection();
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $to,
                $subject,
                $data['body'],
                $type,
                $data['status'],
                $data['sent_at'],
                $error
            ]);
        } catch (\Exception $e) {
            error_log('Failed to log email: ' . $e->getMessage());
        }
    }

    /**
     * Get database connection
     *
     * @return \PDO
     */
    private function getDbConnection(): \PDO
    {
        static $connection = null;
        if ($connection === null) {
            $connection = new \PDO(
                'mysql:host=' . env('DB_HOST', 'localhost') . ';dbname=' . env('DB_NAME', 'dental_clinic') . ';charset=utf8mb4',
                env('DB_USER', 'root'),
                env('DB_PASS', ''),
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        }
        return $connection;
    }

    /**
     * Send welcome email
     *
     * @param string $to
     * @param string $name
     * @return bool
     */
    public function sendWelcomeEmail(string $to, string $name): bool
    {
        $subject = 'Welcome to Dental Clinic Management System';
        $body = $this->getWelcomeTemplate($name);
        return $this->send($to, $subject, $body, 'welcome');
    }

    /**
     * Send password reset email
     *
     * @param string $to
     * @param string $name
     * @param string $resetLink
     * @return bool
     */
    public function sendPasswordResetEmail(string $to, string $name, string $resetLink): bool
    {
        $subject = 'Password Reset Request';
        $body = $this->getPasswordResetTemplate($name, $resetLink);
        return $this->send($to, $subject, $body, 'password_reset');
    }

    /**
     * Send account created email
     *
     * @param string $to
     * @param string $name
     * @param string $username
     * @return bool
     */
    public function sendAccountCreatedEmail(string $to, string $name, string $username): bool
    {
        $subject = 'Your Account Has Been Created';
        $body = $this->getAccountCreatedTemplate($name, $username);
        return $this->send($to, $subject, $body, 'account_created');
    }

    /**
     * Get welcome email template
     *
     * @param string $name
     * @return string
     */
    private function getWelcomeTemplate(string $name): string
    {
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;'>
                <h1 style='color: white; margin: 0;'>Welcome to Dental Clinic</h1>
            </div>
            <div style='padding: 30px; background: #f9f9f9;'>
                <p>Dear {$name},</p>
                <p>Welcome to the Dental Clinic Management System! We're excited to have you on board.</p>
                <p>Your account has been successfully created. You can now access our patient portal to:</p>
                <ul>
                    <li>View your appointment history</li>
                    <li>Book new appointments</li>
                    <li>View your treatment plans</li>
                    <li>Access your medical records</li>
                </ul>
                <p>To get started, please login to your account using the credentials you created during registration.</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='" . url('/login') . "' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>Login to Your Account</a>
                </p>
                <p>If you have any questions, please don't hesitate to contact our support team.</p>
                <p>Best regards,<br>Dental Clinic Team</p>
            </div>
            <div style='background: #333; color: white; padding: 20px; text-align: center;'>
                <p style='margin: 0;'>&copy; " . date('Y') . " Dental Clinic Management System. All rights reserved.</p>
            </div>
        </div>";
    }

    /**
     * Get password reset template
     *
     * @param string $name
     * @param string $resetLink
     * @return string
     */
    private function getPasswordResetTemplate(string $name, string $resetLink): string
    {
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;'>
                <h1 style='color: white; margin: 0;'>Password Reset</h1>
            </div>
            <div style='padding: 30px; background: #f9f9f9;'>
                <p>Dear {$name},</p>
                <p>We received a request to reset your password for your Dental Clinic Management System account.</p>
                <p>Click the button below to reset your password:</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='{$resetLink}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>Reset Password</a>
                </p>
                <p>This link will expire in 1 hour for security reasons.</p>
                <p>If you didn't request this password reset, please ignore this email or contact our support team immediately.</p>
                <p>Best regards,<br>Dental Clinic Team</p>
            </div>
            <div style='background: #333; color: white; padding: 20px; text-align: center;'>
                <p style='margin: 0;'>&copy; " . date('Y') . " Dental Clinic Management System. All rights reserved.</p>
            </div>
        </div>";
    }

    /**
     * Get account created template
     *
     * @param string $name
     * @param string $username
     * @return string
     */
    private function getAccountCreatedTemplate(string $name, string $username): string
    {
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;'>
                <h1 style='color: white; margin: 0;'>Account Created</h1>
            </div>
            <div style='padding: 30px; background: #f9f9f9;'>
                <p>Dear {$name},</p>
                <p>Your account has been successfully created in the Dental Clinic Management System.</p>
                <p><strong>Your Username:</strong> {$username}</p>
                <p>You can now login to your account using your username and the password provided by the administrator.</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='" . url('/login') . "' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>Login to Your Account</a>
                </p>
                <p>For security reasons, we recommend changing your password after your first login.</p>
                <p>If you have any questions, please don't hesitate to contact our support team.</p>
                <p>Best regards,<br>Dental Clinic Team</p>
            </div>
            <div style='background: #333; color: white; padding: 20px; text-align: center;'>
                <p style='margin: 0;'>&copy; " . date('Y') . " Dental Clinic Management System. All rights reserved.</p>
            </div>
        </div>";
    }
}
