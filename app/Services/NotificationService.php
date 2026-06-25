<?php
/**
 * Notification Service
 * 
 * Handles notification management and delivery
 */

namespace App\Services;

use App\Models\Notification;
use App\Services\EmailService;
use App\Services\AuditService;

class NotificationService extends Service
{
    private $emailService;
    private $auditService;

    public function __construct()
    {
        $this->emailService = new EmailService();
        $this->auditService = new AuditService();
    }

    /**
     * Create in-app notification
     */
    public function create($userId, $type, $title, $message, $link = null)
    {
        return Notification::createNotification($userId, $type, $title, $message, $link);
    }

    /**
     * Get user notifications
     */
    public function getUserNotifications($userId, $limit = 50)
    {
        return Notification::getUserNotifications($userId, $limit);
    }

    /**
     * Get unread notifications
     */
    public function getUnread($userId)
    {
        return Notification::getUnread($userId);
    }

    /**
     * Get unread count
     */
    public function getUnreadCount($userId)
    {
        return Notification::getUnreadCount($userId);
    }

    /**
     * Mark as read
     */
    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            return $notification->markAsRead();
        }
        return false;
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead($userId)
    {
        return Notification::markAllAsRead($userId);
    }

    /**
     * Send notification (in-app + email)
     */
    public function send($userId, $type, $title, $message, $link = null, $sendEmail = false)
    {
        // Create in-app notification
        $notificationId = $this->create($userId, $type, $title, $message, $link);

        // Send email if requested
        if ($sendEmail) {
            $user = \App\Models\User::find($userId);
            if ($user && $user->email) {
                $this->emailService->sendNotificationEmail($user->email, $title, $message, $link);
            }
        }

        return $notificationId;
    }

    /**
     * Notify appointment created
     */
    public function notifyAppointmentCreated($userId, $appointmentId, $date, $time)
    {
        $title = 'New Appointment Scheduled';
        $message = "Your appointment has been scheduled for {$date} at {$time}.";
        $link = "/appointments/{$appointmentId}";
        
        return $this->send($userId, 'appointment_created', $title, $message, $link, true);
    }

    /**
     * Notify appointment reminder
     */
    public function notifyAppointmentReminder($userId, $appointmentId, $date, $time)
    {
        $title = 'Appointment Reminder';
        $message = "Reminder: You have an appointment tomorrow at {$time}.";
        $link = "/appointments/{$appointmentId}";
        
        return $this->send($userId, 'appointment_reminder', $title, $message, $link, true);
    }

    /**
     * Notify invoice generated
     */
    public function notifyInvoiceGenerated($userId, $invoiceId, $amount)
    {
        $title = 'New Invoice Generated';
        $message = "A new invoice has been generated for {$amount}.";
        $link = "/billing/invoices/{$invoiceId}";
        
        return $this->send($userId, 'invoice_generated', $title, $message, $link, true);
    }

    /**
     * Notify payment received
     */
    public function notifyPaymentReceived($userId, $paymentId, $amount)
    {
        $title = 'Payment Received';
        $message = "Payment of={$amount} has been received.";
        $link = "/billing/payments/{$paymentId}";
        
        return $this->send($userId, 'payment_received', $title, $message, $link, true);
    }

    /**
     * Notify new patient registered
     */
    public function notifyNewPatientRegistered($userId, $patientName)
    {
        $title = 'New Patient Registered';
        $message = "New patient {$patientName} has been registered.";
        $link = "/patients";
        
        return $this->send($userId, 'patient_registered', $title, $message, $link, false);
    }

    /**
     * Notify treatment completed
     */
    public function notifyTreatmentCompleted($userId, $treatmentName)
    {
        $title = 'Treatment Completed';
        $message = "Treatment {$treatmentName} has been completed.";
        $link = "/treatments";
        
        return $this->send($userId, 'treatment_completed', $title, $message, $link, true);
    }

    /**
     * Notify expense approved
     */
    public function notifyExpenseApproved($userId, $expenseId, $amount)
    {
        $title = 'Expense Approved';
        $message = "Your expense of {$amount} has been approved.";
        $link = "/billing/expenses/{$expenseId}";
        
        return $this->send($userId, 'expense_approved', $title, $message, $link, false);
    }

    /**
     * Notify expense rejected
     */
    public function notifyExpenseRejected($userId, $expenseId, $amount)
    {
        $title = 'Expense Rejected';
        $message = "Your expense of {$amount} has been rejected.";
        $link = "/billing/expenses/{$expenseId}";
        
        return $this->send($userId, 'expense_rejected', $title, $message, $link, false);
    }

    /**
     * Bulk notify multiple users
     */
    public function bulkNotify($userIds, $type, $title, $message, $link = null, $sendEmail = false)
    {
        $results = [];
        foreach ($userIds as $userId) {
            $results[] = $this->send($userId, $type, $title, $message, $link, $sendEmail);
        }
        return $results;
    }

    /**
     * Delete old notifications
     */
    public function cleanup($days = 30)
    {
        return Notification::deleteOld($days);
    }
}
