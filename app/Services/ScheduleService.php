<?php
/**
 * Schedule Service
 * 
 * Handles schedule-related business logic
 */

namespace App\Services;

use App\Models\Schedule;
use App\Models\Doctor;
use App\Models\Branch;

class ScheduleService extends Service
{
    /**
     * Get all schedules with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllSchedules(array $filters = []): array
    {
        $sql = 'SELECT s.*, d.first_name, d.last_name, b.branch_name
                FROM schedules s
                INNER JOIN doctors d ON s.doctor_id = d.doctor_id
                INNER JOIN users u ON d.user_id = u.user_id
                INNER JOIN branches b ON s.branch_id = b.branch_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['doctor_id'])) {
            $sql .= ' AND s.doctor_id = ?';
            $params[] = $filters['doctor_id'];
        }
        
        if (!empty($filters['branch_id'])) {
            $sql .= ' AND s.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (!empty($filters['day_of_week'])) {
            $sql .= ' AND s.day_of_week = ?';
            $params[] = $filters['day_of_week'];
        }
        
        $sql .= ' ORDER BY s.day_of_week, s.start_time';
        
        return Schedule::query($sql, $params);
    }

    /**
     * Get schedule by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getSchedule(int $id): ?object
    {
        return Schedule::find($id);
    }

    /**
     * Get schedule with details
     *
     * @param int $id
     * @return object|null
     */
    public function getScheduleWithDetails(int $id): ?object
    {
        $result = Schedule::query(
            'SELECT s.*, d.first_name, d.last_name, b.branch_name
             FROM schedules s
             INNER JOIN doctors d ON s.doctor_id = d.doctor_id
             INNER JOIN users u ON d.user_id = u.user_id
             INNER JOIN branches b ON s.branch_id = b.branch_id
             WHERE s.schedule_id = ?',
            [$id]
        );
        
        return $result[0] ?? null;
    }

    /**
     * Create new schedule
     *
     * @param array $data
     * @return int
     */
    public function createSchedule(array $data): int
    {
        $this->validateScheduleData($data);
        
        return Schedule::create($data);
    }

    /**
     * Update schedule
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateSchedule(int $id, array $data): bool
    {
        $this->validateScheduleData($data);
        
        return Schedule::update($id, $data);
    }

    /**
     * Delete schedule
     *
     * @param int $id
     * @return bool
     */
    public function deleteSchedule(int $id): bool
    {
        return Schedule::delete($id);
    }

    /**
     * Get active doctors
     *
     * @return array
     */
    public function getDoctors(): array
    {
        return Doctor::query(
            'SELECT d.doctor_id, d.first_name, d.last_name 
             FROM doctors d 
             INNER JOIN users u ON d.user_id = u.user_id 
             WHERE d.is_available = true AND u.status = "active"
             ORDER BY d.first_name, d.last_name'
        );
    }

    /**
     * Get available branches
     *
     * @return array
     */
    public function getBranches(): array
    {
        return Branch::all(['status' => 'active'], 'branch_name', 'ASC');
    }

    // ==================== VALIDATION METHODS ====================

    /**
     * Validate schedule data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateScheduleData(array $data): void
    {
        if (empty($data['doctor_id'])) {
            throw new \Exception('Doctor is required');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }

        if (empty($data['branch_id'])) {
            throw new \Exception('Branch is required');
        }

        $branch = Branch::find($data['branch_id']);
        if (!$branch) {
            throw new \Exception('Branch not found');
        }

        if (empty($data['day_of_week'])) {
            throw new \Exception('Day of week is required');
        }

        if (empty($data['start_time'])) {
            throw new \Exception('Start time is required');
        }

        if (empty($data['end_time'])) {
            throw new \Exception('End time is required');
        }

        if (isset($data['max_appointments']) && $data['max_appointments'] < 1) {
            throw new \Exception('Max appointments must be at least 1');
        }
    }
}
