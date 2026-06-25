<?php
/**
 * SMS Service
 * 
 * Handles SMS sending functionality
 */

namespace App\Services;

class SmsService extends Service
{
    /**
     * Send SMS
     *
     * @param string $to
     * @param string $message
     * @param string $type
     * @return bool
     */
    public function send(string $to, string $message, string $type = 'general'): bool
    {
        // Check if Twilio is configured
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $from = env('TWILIO_FROM');

        if (!$sid || !$token || !$from) {
            // Log as failed if not configured
            $this->logSms($to, $message, $type, false, 'Twilio not configured');
            return false;
        }

        try {
            // Use Twilio SDK if available
            if (class_exists('Twilio\Rest\Client')) {
                return $this->sendViaTwilio($to, $message, $type, $sid, $token, $from);
            }
            
            // Fallback to simple implementation
            return $this->sendViaGateway($to, $message, $type);
            
        } catch (\Exception $e) {
            $this->logSms($to, $message, $type, false, $e->getMessage());
            return false;
        }
    }

    /**
     * Send via Twilio
     *
     * @param string $to
     * @param string $message
     * @param string $type
     * @param string $sid
     * @param string $token
     * @param string $from
     * @return bool
     */
    private function sendViaTwilio(string $to, string $message, string $type, string $sid, string $token, string $from): bool
    {
        $client = new \Twilio\Rest\Client($sid, $token);
        
        try {
            $message = $client->messages->create(
                $to,
                ['from' => $from, 'body' => $message]
            );
            
            $this->logSms($to, $message, $type, true);
            return true;
            
        } catch (\Exception $e) {
            $this->logSms($to, $message, $type, false, $e->getMessage());
            return false;
        }
    }

    /**
     * Send via gateway (fallback)
     *
     * @param string $to
     * @param string $message
     * @param string $type
     * @return bool
     */
    private function sendViaGateway(string $to, string $message, string $type): bool
    {
        // This is a placeholder for custom SMS gateway integration
        // Implement your specific SMS gateway API here
        
        // For now, just log and return false
        $this->logSms($to, $message, $type, false, 'SMS gateway not implemented');
        return false;
    }

    /**
     * Send bulk SMS
     *
     * @param array $recipients
     * @param string $message
     * @param string $type
     * @return int
     */
    public function sendBulk(array $recipients, string $message, string $type = 'general'): int
    {
        $sentCount = 0;
        
        foreach ($recipients as $recipient) {
            if ($this->send($recipient, $message, $type)) {
                $sentCount++;
            }
        }
        
        return $sentCount;
    }

    /**
     * Log SMS
     *
     * @param string $to
     * @param string $message
     * @param string $type
     * @param bool $sent
     * @param string|null $error
     * @return void
     */
    private function logSms(string $to, string $message, string $type, bool $sent, ?string $error = null): void
    {
        $data = [
            'recipient_phone' => $to,
            'recipient_type' => 'patient',
            'message' => $message,
            'sms_type' => $type,
            'status' => $sent ? 'sent' : 'failed',
            'sent_at' => $sent ? date('Y-m-d H:i:s') : null,
            'gateway_response' => $error
        ];

        // Use direct query since we don't have SmsLog model yet
        $sql = "INSERT INTO sms_logs (recipient_phone, message, sms_type, status, sent_at, gateway_response, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        try {
            $stmt = \App\Models\Model::db()->prepare($sql);
            $stmt->execute([
                $to,
                $message,
                $type,
                $data['status'],
                $data['sent_at'],
                $error
            ]);
        } catch (\Exception $e) {
            error_log('Failed to log SMS: ' . $e->getMessage());
        }
    }

    /**
     * Validate phone number
     *
     * @param string $phone
     * @return bool
     */
    public static function validatePhone(string $phone): bool
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Check if it's a valid phone number (10-15 digits)
        return strlen($phone) >= 10 && strlen($phone) <= 15;
    }

    /**
     * Format phone number for SMS
     *
     * @param string $phone
     * @return string
     */
    public static function formatPhone(string $phone): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if needed (assuming US for now)
        if (strlen($phone) === 10) {
            $phone = '+1' . $phone;
        }
        
        return $phone;
    }
}
