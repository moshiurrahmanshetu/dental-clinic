<?php
/**
 * Appointment Service
 * 
 * Handles appointment business logic and rules
 */

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Branch;
use App\Models\Patient;
use App\Models\AppointmentStatus;
use App\Helpers\Auth;
use App\Services\AuditService;

class AppointmentService extends Service
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Get all appointments
     *
     * @param array $filters
     * @return array
     */
    public function getAllAppointments(array $filters = []): array
    {
        $conditions = [];
        
        if (isset($filters['branch_id'])) {
            $conditions['branch_id'] = $filters['branch_id'];
        }
        
        if (isset($filters['doctor_id'])) {
            $conditions['doctor_id'] = $filters['doctor_id'];
        }
        
        if (isset($filters['patient_id'])) {
            $conditions['patient_id'] = $filters['patient_id'];
        }
        
        if (isset($filters['status_id'])) {
            $conditions['status_id'] = $filters['status_id'];
        }
        
        return Appointment::all($conditions, 'appointment_date', 'DESC');
    }

    /**
     * Get appointment by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getAppointment(int $id): ?object
    {
        return Appointment::find($id);
    }

    /**
     * Get appointments for calendar view
     *
     * @param string $startDate
     * @param string $endDate
     * @param int|null $doctorId
     * @param int|null $branchId
     * @return array
     */
    public function getAppointmentsForCalendar(string $startDate, string $endDate, ?int $doctorId = null, ?int $branchId = null): array
    {
        return Appointment::getByDateRange($startDate, $endDate, $doctorId, $branchId);
    }

    /**
     * Get available time slots
     *
     * @param int $doctorId
     * @param int $branchId
     * @param string $date
     * @param int $duration
     * @return array
     */
    public function getAvailableSlots(int $doctorId, int $branchId, string $date, int $duration): array
    {
        return Appointment::getAvailableSlots($doctorId, $branchId, $date, $duration);
    }

    /**
     * Create new appointment
     *
     * @param array $data
     * @return object
     * @throws \Exception
     */
    public function createAppointment(array $data): object
    {
        // Validate required fields
        $this->validate($data, [
            'branch_id' => 'required',
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'appointment_date' => 'required',
            'start_time' => 'required',
            'duration' => 'required|numeric',
            'appointment_type' => 'required'
        ]);

        // Get branch and doctor info
        $branch = Branch::find($data['branch_id']);
        $doctor = Doctor::find($data['doctor_id']);

        if (!$branch || !$doctor) {
            throw new \Exception('Invalid branch or doctor');
        }

        // Calculate end time
        $startTime = strtotime($data['start_time']);
        $endTime = strtotime('+' . $data['duration'] . ' minutes', $startTime);
        $data['end_time'] = date('H:i:s', $endTime);

        // Business Rule: Check if doctor is on leave
        if (Appointment::isDoctorOnLeave($data['doctor_id'], $data['appointment_date'])) {
            throw new \Exception('Doctor is on leave on this date');
        }

        // Business Rule: Check if time is within clinic hours
        if (!$this->isWithinClinicHours($branch, $data['start_time'], $data['end_time'])) {
            throw new \Exception('Appointment time is outside clinic hours');
        }

        // Business Rule: Check for double booking
        if (Appointment::hasConflict($data['doctor_id'], $data['appointment_date'], $data['start_time'], $data['end_time'])) {
            throw new \Exception('Time slot is already booked');
        }

        // Get default status (scheduled)
        $status = AppointmentStatus::first(['status_slug' => 'scheduled']);
        $data['status_id'] = $status->status_id;

        // Auto-generate appointment number
        $data['appointment_number'] = Appointment::generateNumber($data['branch_id']);

        // Set created by
        $data['created_by'] = Auth::id();

        // Create appointment
        $appointmentId = Appointment::create($data);
        $appointment = Appointment::find($appointmentId);

        // Audit trail
        $this->auditService->log(
            'create',
            'appointment',
            $appointmentId,
            'Appointment created',
            null,
            $data
        );

        return $appointment;
    }

    /**
     * Update appointment
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function updateAppointment(int $id, array $data): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Get old values for audit
        $oldValues = (array) $appointment;

        // If date/time is changing, validate
        if (isset($data['appointment_date']) || isset($data['start_time']) || isset($data['duration'])) {
            $newDate = $data['appointment_date'] ?? $appointment->appointment_date;
            $newStartTime = $data['start_time'] ?? $appointment->start_time;
            $newDuration = $data['duration'] ?? $appointment->duration;
            
            // Calculate new end time
            if (isset($data['start_time']) || isset($data['duration'])) {
                $startTime = strtotime($newStartTime);
                $endTime = strtotime('+' . $newDuration . ' minutes', $startTime);
                $data['end_time'] = date('H:i:s', $endTime);
            } else {
                $data['end_time'] = $appointment->end_time;
            }

            $branch = Branch::find($appointment->branch_id);

            // Check doctor leave
            if (Appointment::isDoctorOnLeave($appointment->doctor_id, $newDate)) {
                throw new \Exception('Doctor is on leave on this date');
            }

            // Check clinic hours
            if (!$this->isWithinClinicHours($branch, $data['start_time'], $data['end_time'])) {
                throw new \Exception('Appointment time is outside clinic hours');
            }

            // Check for conflicts (exclude current appointment)
            if (Appointment::hasConflict($appointment->doctor_id, $newDate, $data['start_time'], $data['end_time'], $id)) {
                throw new \Exception('Time slot is already booked');
            }
        }

        // Set updated by
        $data['updated_by'] = Auth::id();

        // Update appointment
        $result = Appointment::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'update',
                'appointment',
                $id,
                'Appointment updated',
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Reschedule appointment
     *
     * @param int $id
     * @param string $newDate
     * @param string $newStartTime
     * @param int $newDuration
     * @return bool
     * @throws \Exception
     */
    public function rescheduleAppointment(int $id, string $newDate, string $newStartTime, int $newDuration): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Calculate new end time
        $startTime = strtotime($newStartTime);
        $endTime = strtotime('+' . $newDuration . ' minutes', $startTime);
        $newEndTime = date('H:i:s', $endTime);

        $branch = Branch::find($appointment->branch_id);

        // Validate
        if (Appointment::isDoctorOnLeave($appointment->doctor_id, $newDate)) {
            throw new \Exception('Doctor is on leave on this date');
        }

        if (!$this->isWithinClinicHours($branch, $newStartTime, $newEndTime)) {
            throw new \Exception('Appointment time is outside clinic hours');
        }

        if (Appointment::hasConflict($appointment->doctor_id, $newDate, $newStartTime, $newEndTime, $id)) {
            throw new \Exception('Time slot is already booked');
        }

        // Update
        $data = [
            'appointment_date' => $newDate,
            'start_time' => $newStartTime,
            'end_time' => $newEndTime,
            'duration' => $newDuration,
            'updated_by' => Auth::id()
        ];

        $oldValues = (array) $appointment;
        $result = Appointment::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'reschedule',
                'appointment',
                $id,
                'Appointment rescheduled',
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Cancel appointment
     *
     * @param int $id
     * @param string $reason
     * @return bool
     * @throws \Exception
     */
    public function cancelAppointment(int $id, string $reason = ''): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Check if can be cancelled
        $status = AppointmentStatus::find($appointment->status_id);
        if (!$status->is_cancellable) {
            throw new \Exception('This appointment cannot be cancelled');
        }

        // Get cancelled status
        $cancelledStatus = AppointmentStatus::first(['status_slug' => 'cancelled']);
        
        $data = [
            'status_id' => $cancelledStatus->status_id,
            'cancelled_by' => Auth::id(),
            'cancellation_reason' => $reason,
            'cancelled_at' => date('Y-m-d H:i:s'),
            'updated_by' => Auth::id()
        ];

        $oldValues = (array) $appointment;
        $result = Appointment::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'cancel',
                'appointment',
                $id,
                'Appointment cancelled: ' . $reason,
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Check in patient
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function checkIn(int $id): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Get checked-in status
        $checkedInStatus = AppointmentStatus::first(['status_slug' => 'checked_in']);
        
        $data = [
            'status_id' => $checkedInStatus->status_id,
            'check_in_time' => date('Y-m-d H:i:s'),
            'updated_by' => Auth::id()
        ];

        return Appointment::update($id, $data);
    }

    /**
     * Check out patient
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function checkOut(int $id): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Get completed status
        $completedStatus = AppointmentStatus::first(['status_slug' => 'completed']);
        
        $data = [
            'status_id' => $completedStatus->status_id,
            'check_out_time' => date('Y-m-d H:i:s'),
            'updated_by' => Auth::id()
        ];

        return Appointment::update($id, $data);
    }

    /**
     * Mark as no-show
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function markNoShow(int $id): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        // Get no-show status
        $noShowStatus = AppointmentStatus::first(['status_slug' => 'no_show']);
        
        $data = [
            'status_id' => $noShowStatus->status_id,
            'no_show' => true,
            'updated_by' => Auth::id()
        ];

        return Appointment::update($id, $data);
    }

    /**
     * Create follow-up appointment
     *
     * @param int $originalAppointmentId
     * @param string $followUpDate
     * @param string $startTime
     * @param int $duration
     * @return object
     * @throws \Exception
     */
    public function createFollowUp(int $originalAppointmentId, string $followUpDate, string $startTime, int $duration): object
    {
        $originalAppointment = Appointment::find($originalAppointmentId);
        
        if (!$originalAppointment) {
            throw new \Exception('Original appointment not found');
        }

        $data = [
            'branch_id' => $originalAppointment->branch_id,
            'patient_id' => $originalAppointment->patient_id,
            'doctor_id' => $originalAppointment->doctor_id,
            'assistant_id' => $originalAppointment->assistant_id,
            'appointment_date' => $followUpDate,
            'start_time' => $startTime,
            'duration' => $duration,
            'appointment_type' => 'follow_up',
            'reason' => 'Follow-up for appointment #' . $originalAppointment->appointment_number,
            'notes' => 'Follow-up appointment'
        ];

        return $this->createAppointment($data);
    }

    /**
     * Send appointment reminder
     *
     * @param int $id
     * @return bool
     */
    public function sendReminder(int $id): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            return false;
        }

        // Mark reminder as sent
        $data = [
            'reminder_sent' => true,
            'reminder_sent_at' => date('Y-m-d H:i:s')
        ];

        return Appointment::update($id, $data);
    }

    /**
     * Get appointments that need reminders
     *
     * @param int $hoursBefore
     * @return array
     */
    public function getAppointmentsNeedingReminders(int $hoursBefore = 24): array
    {
        $instance = new Appointment();
        $sql = sprintf(
            'SELECT a.*, p.email, p.phone 
             FROM %s a 
             JOIN patients p ON a.patient_id = p.patient_id 
             WHERE a.appointment_date = DATE_ADD(CURDATE(), INTERVAL ? HOUR)
             AND a.status_id NOT IN (5, 6, 7)
             AND a.reminder_sent = 0',
            $instance->table
        );
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$hoursBefore]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get doctor's daily schedule
     *
     * @param int $doctorId
     * @param string $date
     * @return array
     */
    public function getDoctorDailySchedule(int $doctorId, string $date): array
    {
        $appointments = Appointment::getByDate($date, $doctorId);
        
        $schedule = [
            'date' => $date,
            'total_appointments' => count($appointments),
            'completed' => 0,
            'in_progress' => 0,
            'pending' => 0,
            'cancelled' => 0,
            'no_show' => 0,
            'appointments' => $appointments
        ];

        foreach ($appointments as $appointment) {
            switch ($appointment->status_id) {
                case 4: // completed
                    $schedule['completed']++;
                    break;
                case 3: // in_progress
                    $schedule['in_progress']++;
                    break;
                case 1: // scheduled
                case 2: // confirmed
                    $schedule['pending']++;
                    break;
                case 5: // cancelled
                    $schedule['cancelled']++;
                    break;
                case 6: // no_show
                    $schedule['no_show']++;
                    break;
            }
        }

        return $schedule;
    }

    /**
     * Check if time is within clinic hours
     *
     * @param object $branch
     * @param string $startTime
     * @param string $endTime
     * @return bool
     */
    private function isWithinClinicHours(object $branch, string $startTime, string $endTime): bool
    {
        return $startTime >= $branch->opening_time && $endTime <= $branch->closing_time;
    }

    /**
     * Delete appointment
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function deleteAppointment(int $id): bool
    {
        $appointment = Appointment::find($id);
        
        if (!$appointment) {
            throw new \Exception('Appointment not found');
        }

        $oldValues = (array) $appointment;
        $result = Appointment::delete($id);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'delete',
                'appointment',
                $id,
                'Appointment deleted',
                $oldValues,
                null
            );
        }

        return $result;
    }
}
