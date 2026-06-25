<?php
/**
 * Appointment Helper Functions
 * 
 * Utility functions for appointment management
 */

namespace App\Helpers;

class AppointmentHelper
{
    /**
     * Get appointment status color
     *
     * @param int $statusId
     * @return string
     */
    public static function getStatusColor(int $statusId): string
    {
        $colors = [
            1 => '#3B82F6', // scheduled - blue
            2 => '#10B981', // confirmed - green
            3 => '#8B5CF6', // in_progress - purple
            4 => '#10B981', // completed - green
            5 => '#EF4444', // cancelled - red
            6 => '#EF4444', // no_show - red
            7 => '#F59E0B'  // checked_in - orange
        ];
        
        return $colors[$statusId] ?? '#3B82F6';
    }

    /**
     * Get appointment status color class
     *
     * @param int $statusId
     * @return string
     */
    public static function getStatusColorClass(int $statusId): string
    {
        $classes = [
            1 => 'info',
            2 => 'success',
            3 => 'purple',
            4 => 'success',
            5 => 'danger',
            6 => 'danger',
            7 => 'warning'
        ];
        
        return $classes[$statusId] ?? 'info';
    }

    /**
     * Get appointment status label
     *
     * @param int $statusId
     * @return string
     */
    public static function getStatusLabel(int $statusId): string
    {
        $labels = [
            1 => 'Scheduled',
            2 => 'Confirmed',
            3 => 'In Progress',
            4 => 'Completed',
            5 => 'Cancelled',
            6 => 'No Show',
            7 => 'Checked In'
        ];
        
        return $labels[$statusId] ?? 'Unknown';
    }

    /**
     * Get appointment type label
     *
     * @param string $type
     * @return string
     */
    public static function getTypeLabel(string $type): string
    {
        $labels = [
            'consultation' => 'Consultation',
            'treatment' => 'Treatment',
            'follow_up' => 'Follow Up',
            'emergency' => 'Emergency',
            'checkup' => 'Checkup',
            'surgery' => 'Surgery'
        ];
        
        return $labels[$type] ?? ucfirst($type);
    }

    /**
     * Get appointment type icon
     *
     * @param string $type
     * @return string
     */
    public static function getTypeIcon(string $type): string
    {
        $icons = [
            'consultation' => 'fa-comments',
            'treatment' => 'fa-tooth',
            'follow_up' => 'fa-redo',
            'emergency' => 'fa-ambulance',
            'checkup' => 'fa-stethoscope',
            'surgery' => 'fa-procedures'
        ];
        
        return $icons[$type] ?? 'fa-calendar';
    }

    /**
     * Check if appointment can be cancelled
     *
     * @param int $statusId
     * @return bool
     */
    public static function canCancel(int $statusId): bool
    {
        $cancellableStatuses = [1, 2, 3]; // scheduled, confirmed, in_progress
        return in_array($statusId, $cancellableStatuses);
    }

    /**
     * Check if appointment can be rescheduled
     *
     * @param int $statusId
     * @return bool
     */
    public static function canReschedule(int $statusId): bool
    {
        $reschedulableStatuses = [1, 2]; // scheduled, confirmed
        return in_array($statusId, $reschedulableStatuses);
    }

    /**
     * Check if appointment can be checked in
     *
     * @param int $statusId
     * @return bool
     */
    public static function canCheckIn(int $statusId): bool
    {
        $checkInStatuses = [1, 2]; // scheduled, confirmed
        return in_array($statusId, $checkInStatuses);
    }

    /**
     * Check if appointment can be checked out
     *
     * @param int $statusId
     * @return bool
     */
    public static function canCheckOut(int $statusId): bool
    {
        return $statusId === 3; // in_progress
    }

    /**
     * Check if appointment can have follow-up
     *
     * @param int $statusId
     * @return bool
     */
    public static function canCreateFollowUp(int $statusId): bool
    {
        return $statusId === 4; // completed
    }

    /**
     * Calculate appointment end time
     *
     * @param string $startTime
     * @param int $duration
     * @return string
     */
    public static function calculateEndTime(string $startTime, int $duration): string
    {
        $timestamp = strtotime($startTime);
        $endTime = strtotime('+' . $duration . ' minutes', $timestamp);
        return date('H:i:s', $endTime);
    }

    /**
     * Format appointment time range
     *
     * @param string $startTime
     * @param string $endTime
     * @return string
     */
    public static function formatTimeRange(string $startTime, string $endTime): string
    {
        $start = date('h:i A', strtotime($startTime));
        $end = date('h:i A', strtotime($endTime));
        return $start . ' - ' . $end;
    }

    /**
     * Get appointment duration in hours
     *
     * @param int $minutes
     * @return string
     */
    public static function formatDuration(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . $mins . 'm';
        }
        
        return $mins . 'm';
    }

    /**
     * Check if appointment is today
     *
     * @param string $appointmentDate
     * @return bool
     */
    public static function isToday(string $appointmentDate): bool
    {
        return date('Y-m-d') === $appointmentDate;
    }

    /**
     * Check if appointment is in the past
     *
     * @param string $appointmentDate
     * @param string $appointmentTime
     * @return bool
     */
    public static function isPast(string $appointmentDate, string $appointmentTime): bool
    {
        $appointmentDateTime = $appointmentDate . ' ' . $appointmentTime;
        return strtotime($appointmentDateTime) < time();
    }

    /**
     * Check if appointment is in the future
     *
     * @param string $appointmentDate
     * @param string $appointmentTime
     * @return bool
     */
    public static function isFuture(string $appointmentDate, string $appointmentTime): bool
    {
        $appointmentDateTime = $appointmentDate . ' ' . $appointmentTime;
        return strtotime($appointmentDateTime) > time();
    }

    /**
     * Get time until appointment
     *
     * @param string $appointmentDate
     * @param string $appointmentTime
     * @return string
     */
    public static function getTimeUntil(string $appointmentDate, string $appointmentTime): string
    {
        $appointmentDateTime = $appointmentDate . ' ' . $appointmentTime;
        $diff = strtotime($appointmentDateTime) - time();
        
        if ($diff < 0) {
            return 'Past';
        }
        
        $hours = floor($diff / 3600);
        $minutes = floor(($diff % 3600) / 60);
        
        if ($hours > 24) {
            $days = floor($hours / 24);
            return $days . ' days';
        }
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }
        
        return $minutes . 'm';
    }

    /**
     * Generate appointment summary
     *
     * @param object $appointment
     * @return string
     */
    public static function getSummary(object $appointment): string
    {
        $type = self::getTypeLabel($appointment->appointment_type);
        $date = format_date($appointment->appointment_date);
        $time = self::formatTimeRange($appointment->start_time, $appointment->end_time);
        
        return "{$type} on {$date} at {$time}";
    }

    /**
     * Get default duration for appointment type
     *
     * @param string $type
     * @return int
     */
    public static function getDefaultDuration(string $type): int
    {
        $durations = [
            'consultation' => 30,
            'treatment' => 60,
            'follow_up' => 30,
            'emergency' => 45,
            'checkup' => 30,
            'surgery' => 120
        ];
        
        return $durations[$type] ?? 30;
    }

    /**
     * Validate appointment time slot
     *
     * @param string $startTime
     * @param string $endTime
     * @param string $openingTime
     * @param string $closingTime
     * @return bool
     */
    public static function isValidTimeSlot(string $startTime, string $endTime, string $openingTime, string $closingTime): bool
    {
        return $startTime >= $openingTime && $endTime <= $closingTime;
    }

    /**
     * Get business days for a week
     *
     * @param string $startDate
     * @return array
     */
    public static function getBusinessDays(string $startDate): array
    {
        $days = [];
        $current = strtotime($startDate);
        
        for ($i = 0; $i < 7; $i++) {
            $dayOfWeek = date('N', $current);
            if ($dayOfWeek < 6) { // Monday to Friday
                $days[] = date('Y-m-d', $current);
            }
            $current = strtotime('+1 day', $current);
        }
        
        return $days;
    }

    /**
     * Check if date is weekend
     *
     * @param string $date
     * @return bool
     */
    public static function isWeekend(string $date): bool
    {
        $dayOfWeek = date('N', strtotime($date));
        return $dayOfWeek >= 6; // Saturday or Sunday
    }

    /**
     * Get next available business day
     *
     * @param string $date
     * @return string
     */
    public static function getNextBusinessDay(string $date): string
    {
        $current = strtotime($date);
        
        do {
            $current = strtotime('+1 day', $current);
        } while (self::isWeekend(date('Y-m-d', $current)));
        
        return date('Y-m-d', $current);
    }
}
