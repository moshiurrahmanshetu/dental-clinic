<?php
/**
 * Appointment Model
 * 
 * Handles appointment data and business rules
 */

namespace App\Models;

class Appointment extends Model
{
    protected string $table = 'appointments';
    protected string $primaryKey = 'appointment_id';
    protected array $fillable = [
        'branch_id',
        'patient_id',
        'doctor_id',
        'assistant_id',
        'appointment_date',
        'start_time',
        'end_time',
        'duration',
        'appointment_type',
        'status_id',
        'reason',
        'notes',
        'reminder_sent',
        'check_in_time',
        'check_out_time',
        'cancelled_by',
        'cancellation_reason',
        'no_show',
        'created_by',
        'updated_by'
    ];

    /**
     * Get patient relationship
     *
     * @return Patient|null
     */
    public function patient(): ?Patient
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * Get doctor relationship
     *
     * @return Doctor|null
     */
    public function doctor(): ?Doctor
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Get assistant relationship
     *
     * @return Assistant|null
     */
    public function assistant(): ?Assistant
    {
        return $this->belongsTo(Assistant::class, 'assistant_id');
    }

    /**
     * Get branch relationship
     *
     * @return Branch|null
     */
    public function branch(): ?Branch
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get status relationship
     *
     * @return AppointmentStatus|null
     */
    public function status(): ?AppointmentStatus
    {
        return $this->belongsTo(AppointmentStatus::class, 'status_id');
    }

    /**
     * Get treatment sessions
     *
     * @return array
     */
    public function treatmentSessions(): array
    {
        return $this->hasMany(TreatmentSession::class, 'appointment_id');
    }

    /**
     * Get medical records
     *
     * @return array
     */
    public function medicalRecords(): array
    {
        return $this->hasMany(MedicalRecord::class, 'appointment_id');
    }

    /**
     * Get appointments by date range
     *
     * @param string $startDate
     * @param string $endDate
     * @param int|null $doctorId
     * @param int|null $branchId
     * @return array
     */
    public static function getByDateRange(string $startDate, string $endDate, ?int $doctorId = null, ?int $branchId = null): array
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT * FROM %s WHERE appointment_date BETWEEN ? AND ?',
            $instance->table
        );
        
        $params = [$startDate, $endDate];
        
        if ($doctorId) {
            $sql .= ' AND doctor_id = ?';
            $params[] = $doctorId;
        }
        
        if ($branchId) {
            $sql .= ' AND branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' ORDER BY appointment_date, start_time';
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    /**
     * Get appointments for a specific date
     *
     * @param string $date
     * @param int|null $doctorId
     * @return array
     */
    public static function getByDate(string $date, ?int $doctorId = null): array
    {
        return self::getByDateRange($date, $date, $doctorId);
    }

    /**
     * Check for time slot conflict
     *
     * @param int $doctorId
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeAppointmentId
     * @return bool
     */
    public static function hasConflict(int $doctorId, string $date, string $startTime, string $endTime, ?int $excludeAppointmentId = null): bool
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT COUNT(*) as count FROM %s 
             WHERE doctor_id = ? 
             AND appointment_date = ? 
             AND status_id NOT IN (5, 6, 7) -- Exclude cancelled, no-show
             AND (
                 (start_time < ? AND end_time > ?) OR
                 (start_time < ? AND end_time > ?) OR
                 (start_time >= ? AND end_time <= ?)
             )',
            $instance->table
        );
        
        $params = [$doctorId, $date, $endTime, $startTime, $startTime, $endTime, $startTime, $endTime];
        
        if ($excludeAppointmentId) {
            $sql .= ' AND appointment_id != ?';
            $params[] = $excludeAppointmentId;
        }
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result->count > 0;
    }

    /**
     * Check if doctor is on leave
     *
     * @param int $doctorId
     * @param string $date
     * @return bool
     */
    public static function isDoctorOnLeave(int $doctorId, string $date): bool
    {
        $sql = 'SELECT COUNT(*) as count FROM doctor_leaves 
                WHERE doctor_id = ? 
                AND status = "approved"
                AND ? BETWEEN start_date AND end_date';
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$doctorId, $date]);
        $result = $stmt->fetch();
        
        return $result->count > 0;
    }

    /**
     * Get available time slots for a doctor on a specific date
     *
     * @param int $doctorId
     * @param int $branchId
     * @param string $date
     * @param int $duration
     * @return array
     */
    public static function getAvailableSlots(int $doctorId, int $branchId, string $date, int $duration): array
    {
        // Get doctor's schedule for the day
        $dayOfWeek = strtolower(date('l', strtotime($date)));
        
        $sql = 'SELECT start_time, end_time, max_appointments 
                FROM schedules 
                WHERE doctor_id = ? 
                AND branch_id = ? 
                AND day_of_week = ? 
                AND is_available = 1';
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$doctorId, $branchId, $dayOfWeek]);
        $schedule = $stmt->fetch();
        
        if (!$schedule) {
            return [];
        }
        
        // Check if doctor is on leave
        if (self::isDoctorOnLeave($doctorId, $date)) {
            return [];
        }
        
        // Get existing appointments
        $existingAppointments = self::getByDate($date, $doctorId);
        
        // Generate time slots
        $slots = [];
        $currentTime = strtotime($schedule->start_time);
        $endTime = strtotime($schedule->end_time);
        $slotDuration = $duration * 60; // Convert to seconds
        
        while ($currentTime + $slotDuration <= $endTime) {
            $slotStart = date('H:i:s', $currentTime);
            $slotEnd = date('H:i:s', $currentTime + $slotDuration);
            
            // Check for conflicts
            $hasConflict = false;
            foreach ($existingAppointments as $appointment) {
                if ($appointment->status_id == 5 || $appointment->status_id == 6) {
                    continue; // Skip cancelled/no-show
                }
                
                if (($slotStart < $appointment->end_time && $slotEnd > $appointment->start_time)) {
                    $hasConflict = true;
                    break;
                }
            }
            
            if (!$hasConflict) {
                $slots[] = [
                    'start_time' => $slotStart,
                    'end_time' => $slotEnd,
                    'available' => true
                ];
            }
            
            $currentTime += $slotDuration;
        }
        
        return $slots;
    }

    /**
     * Generate appointment number
     *
     * @param int $branchId
     * @return string
     */
    public static function generateNumber(int $branchId): string
    {
        $date = date('Ymd');
        $prefix = 'APT-' . $branchId . '-' . $date . '-';
        
        $sql = 'SELECT COUNT(*) as count FROM appointments 
                WHERE appointment_number LIKE ?';
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $result = $stmt->fetch();
        
        $sequence = str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $sequence;
    }

    /**
     * Get upcoming appointments for a patient
     *
     * @param int $patientId
     * @param int $limit
     * @return array
     */
    public static function getUpcomingForPatient(int $patientId, int $limit = 5): array
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT * FROM %s 
             WHERE patient_id = ? 
             AND appointment_date >= CURDATE() 
             AND status_id NOT IN (5, 6, 7)
             ORDER BY appointment_date ASC, start_time ASC 
             LIMIT ?',
            $instance->table
        );
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$patientId, $limit]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get today's appointments for a doctor
     *
     * @param int $doctorId
     * @return array
     */
    public static function getTodayForDoctor(int $doctorId): array
    {
        return self::getByDate(date('Y-m-d'), $doctorId);
    }

    /**
     * Get appointment statistics
     *
     * @param string $startDate
     * @param string $endDate
     * @param int|null $branchId
     * @return array
     */
    public static function getStatistics(string $startDate, string $endDate, ?int $branchId = null): array
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status_id = 5 THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status_id = 6 THEN 1 ELSE 0 END) as no_show,
                SUM(CASE WHEN status_id = 4 THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as in_progress
             FROM %s 
             WHERE appointment_date BETWEEN ? AND ?',
            $instance->table
        );
        
        $params = [$startDate, $endDate];
        
        if ($branchId) {
            $sql .= ' AND branch_id = ?';
            $params[] = $branchId;
        }
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetch();
    }
}
