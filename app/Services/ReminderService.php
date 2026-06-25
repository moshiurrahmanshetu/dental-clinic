<?php
/**
 * Reminder Service
 * 
 * Handles appointment reminders via email and SMS
 */

namespace App\Services;

use App\Services\EmailService;
use App\Services\SmsService;
use App\Models\Appointment;
use App\Models\Patient;

class ReminderService extends Service
{
    private EmailService $emailService;
    private SmsService $smsService;

    public function __construct()
    {
        $this->emailService = new EmailService();
        $this->smsService = new SmsService();
    }

    /**
     * Send appointment reminder
     *
     * @param int $appointmentId
     * @return bool
     */
    public function sendAppointmentReminder(int $appointmentId): bool
    {
        $appointment = Appointment::find($appointmentId);
        
        if (!$appointment) {
            return false;
        }

        $patient = Patient::find($appointment->patient_id);
        
        if (!$patient) {
            return false;
        }

        $emailSent = $this->sendEmailReminder($appointment, $patient);
        $smsSent = $this->sendSmsReminder($appointment, $patient);

        // Mark reminder as sent
        if ($emailSent || $smsSent) {
            $data = [
                'reminder_sent' => true,
                'reminder_sent_at' => date('Y-m-d H:i:s')
            ];
            Appointment::update($appointmentId, $data);
        }

        return $emailSent || $smsSent;
    }

    /**
     * Send email reminder
     *
     * @param object $appointment
     * @param object $patient
     * @return bool
     */
    private function sendEmailReminder(object $appointment, object $patient): bool
    {
        if (empty($patient->email)) {
            return false;
        }

        $subject = 'Appointment Reminder - ' . ($appointment->appointment_number ?? 'Dental Clinic');
        
        $message = $this->getEmailTemplate($appointment, $patient);
        
        return $this->emailService->send(
            $patient->email,
            $subject,
            $message,
            'appointment_reminder'
        );
    }

    /**
     * Send SMS reminder
     *
     * @param object $appointment
     * @param object $patient
     * @return bool
     */
    private function sendSmsReminder(object $appointment, object $patient): bool
    {
        if (empty($patient->phone)) {
            return false;
        }

        $message = $this->getSmsTemplate($appointment, $patient);
        
        return $this->smsService->send(
            $patient->phone,
            $message,
            'appointment_reminder'
        );
    }

    /**
     * Get email template
     *
     * @param object $appointment
     * @param object $patient
     * @return string
     */
    private function getEmailTemplate(object $appointment, object $patient): string
    {
        $appointmentDate = \App\Helpers\format_date($appointment->appointment_date, 'l, F d, Y');
        $appointmentTime = \App\Helpers\AppointmentHelper::formatTimeRange(
            $appointment->start_time,
            $appointment->end_time
        );

        $template = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #3B82F6; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #3B82F6; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .btn { display: inline-block; padding: 10px 20px; background-color: #3B82F6; color: white; text-decoration: none; border-radius: 4px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Appointment Reminder</h2>
                </div>
                <div class='content'>
                    <p>Dear {$patient->first_name} {$patient->last_name},</p>
                    <p>This is a friendly reminder about your upcoming appointment at Dental Clinic.</p>
                    
                    <div class='details'>
                        <h3>Appointment Details:</h3>
                        <p><strong>Date:</strong> {$appointmentDate}</p>
                        <p><strong>Time:</strong> {$appointmentTime}</p>
                        <p><strong>Type:</strong> " . \App\Helpers\AppointmentHelper::getTypeLabel($appointment->appointment_type) . "</p>
                        <p><strong>Appointment #:</strong> {$appointment->appointment_number}</p>
                    </div>
                    
                    <p>Please arrive 15 minutes before your scheduled time.</p>
                    <p>If you need to reschedule or cancel, please contact us as soon as possible.</p>
                    
                    <p style='text-align: center; margin: 20px 0;'>
                        <a href='" . url('/appointments/' . $appointment->appointment_id) . "' class='btn'>View Appointment</a>
                    </p>
                    
                    <p>We look forward to seeing you!</p>
                </div>
                <div class='footer'>
                    <p>Dental Clinic Management System</p>
                    <p>If you have any questions, please contact us.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $template;
    }

    /**
     * Get SMS template
     *
     * @param object $appointment
     * @param object $patient
     * @return string
     */
    private function getSmsTemplate(object $appointment, object $patient): string
    {
        $appointmentDate = \App\Helpers\format_date($appointment->appointment_date, 'M d');
        $appointmentTime = date('h:i A', strtotime($appointment->start_time));

        $message = "Reminder: Your dental appointment is on {$appointmentDate} at {$appointmentTime}. ";
        $message .= "Appointment #{$appointment->appointment_number}. ";
        $message .= "Please arrive 15 minutes early. Reply CANCEL to reschedule.";

        return $message;
    }

    /**
     * Send appointment confirmation
     *
     * @param int $appointmentId
     * @return bool
     */
    public function sendAppointmentConfirmation(int $appointmentId): bool
    {
        $appointment = Appointment::find($appointmentId);
        
        if (!$appointment) {
            return false;
        }

        $patient = Patient::find($appointment->patient_id);
        
        if (!$patient) {
            return false;
        }

        $subject = 'Appointment Confirmation - ' . ($appointment->appointment_number ?? 'Dental Clinic');
        
        $message = $this->getConfirmationTemplate($appointment, $patient);
        
        return $this->emailService->send(
            $patient->email,
            $subject,
            $message,
            'appointment_confirmation'
        );
    }

    /**
     * Get confirmation template
     *
     * @param object $appointment
     * @param object $patient
     * @return string
     */
    private function getConfirmationTemplate(object $appointment, object $patient): string
    {
        $appointmentDate = \App\Helpers\format_date($appointment->appointment_date, 'l, F d, Y');
        $appointmentTime = \App\Helpers\AppointmentHelper::formatTimeRange(
            $appointment->start_time,
            $appointment->end_time
        );

        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #10B981; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #10B981; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Appointment Confirmed ✓</h2>
                </div>
                <div class='content'>
                    <p>Dear {$patient->first_name} {$patient->last_name},</p>
                    <p>Your appointment has been successfully scheduled.</p>
                    
                    <div class='details'>
                        <h3>Appointment Details:</h3>
                        <p><strong>Date:</strong> {$appointmentDate}</p>
                        <p><strong>Time:</strong> {$appointmentTime}</p>
                        <p><strong>Type:</strong> " . \App\Helpers\AppointmentHelper::getTypeLabel($appointment->appointment_type) . "</p>
                        <p><strong>Appointment #:</strong> {$appointment->appointment_number}</p>
                    </div>
                    
                    <p>You will receive a reminder 24 hours before your appointment.</p>
                    <p>If you need to make any changes, please contact us.</p>
                </div>
                <div class='footer'>
                    <p>Dental Clinic Management System</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Send cancellation notification
     *
     * @param int $appointmentId
     * @param string $reason
     * @return bool
     */
    public function sendCancellationNotification(int $appointmentId, string $reason): bool
    {
        $appointment = Appointment::find($appointmentId);
        
        if (!$appointment) {
            return false;
        }

        $patient = Patient::find($appointment->patient_id);
        
        if (!$patient) {
            return false;
        }

        $subject = 'Appointment Cancelled - ' . ($appointment->appointment_number ?? 'Dental Clinic');
        
        $message = $this->getCancellationTemplate($appointment, $patient, $reason);
        
        return $this->emailService->send(
            $patient->email,
            $subject,
            $message,
            'appointment_cancellation'
        );
    }

    /**
     * Get cancellation template
     *
     * @param object $appointment
     * @param object $patient
     * @param string $reason
     * @return string
     */
    private function getCancellationTemplate(object $appointment, object $patient, string $reason): string
    {
        $appointmentDate = \App\Helpers\format_date($appointment->appointment_date, 'l, F d, Y');

        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #EF4444; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #EF4444; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Appointment Cancelled</h2>
                </div>
                <div class='content'>
                    <p>Dear {$patient->first_name} {$patient->last_name},</p>
                    <p>Your appointment has been cancelled.</p>
                    
                    <div class='details'>
                        <h3>Cancelled Appointment:</h3>
                        <p><strong>Date:</strong> {$appointmentDate}</p>
                        <p><strong>Appointment #:</strong> {$appointment->appointment_number}</p>
                        <p><strong>Reason:</strong> {$reason}</p>
                    </div>
                    
                    <p>If you would like to reschedule, please contact us to book a new appointment.</p>
                </div>
                <div class='footer'>
                    <p>Dental Clinic Management System</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Process pending reminders (cron job)
     *
     * @param int $hoursBefore
     * @return int
     */
    public function processPendingReminders(int $hoursBefore = 24): int
    {
        $appointments = Appointment::getAppointmentsNeedingReminders($hoursBefore);
        $sentCount = 0;

        foreach ($appointments as $appointment) {
            if ($this->sendAppointmentReminder($appointment->appointment_id)) {
                $sentCount++;
            }
        }

        return $sentCount;
    }

    /**
     * Send reschedule notification
     *
     * @param int $appointmentId
     * @param string $oldDate
     * @param string $oldTime
     * @return bool
     */
    public function sendRescheduleNotification(int $appointmentId, string $oldDate, string $oldTime): bool
    {
        $appointment = Appointment::find($appointmentId);
        
        if (!$appointment) {
            return false;
        }

        $patient = Patient::find($appointment->patient_id);
        
        if (!$patient) {
            return false;
        }

        $subject = 'Appointment Rescheduled - ' . ($appointment->appointment_number ?? 'Dental Clinic');
        
        $message = $this->getRescheduleTemplate($appointment, $patient, $oldDate, $oldTime);
        
        return $this->emailService->send(
            $patient->email,
            $subject,
            $message,
            'appointment_reschedule'
        );
    }

    /**
     * Get reschedule template
     *
     * @param object $appointment
     * @param object $patient
     * @param string $oldDate
     * @param string $oldTime
     * @return string
     */
    private function getRescheduleTemplate(object $appointment, object $patient, string $oldDate, string $oldTime): string
    {
        $newDate = \App\Helpers\format_date($appointment->appointment_date, 'l, F d, Y');
        $newTime = \App\Helpers\AppointmentHelper::formatTimeRange(
            $appointment->start_time,
            $appointment->end_time
        );

        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #F59E0B; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #F59E0B; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Appointment Rescheduled</h2>
                </div>
                <div class='content'>
                    <p>Dear {$patient->first_name} {$patient->last_name},</p>
                    <p>Your appointment has been rescheduled.</p>
                    
                    <div class='details'>
                        <h3>New Appointment Details:</h3>
                        <p><strong>Date:</strong> {$newDate}</p>
                        <p><strong>Time:</strong> {$newTime}</p>
                        <p><strong>Appointment #:</strong> {$appointment->appointment_number}</p>
                    </div>
                    
                    <p>If you have any questions, please contact us.</p>
                </div>
                <div class='footer'>
                    <p>Dental Clinic Management System</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
