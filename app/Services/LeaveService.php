<?php
/**
 * Leave Service
 * 
 * Handles leave-related business logic
 */

namespace App\Services;

use App\Models\DoctorLeave;
use App\Models\Doctor;
use App\Models\User;

class LeaveService extends Service
{
    /**
     * Get all leaves with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllLeaves(array $filters = []): array
    {
        $sql = 'SELECT dl.*, d.first_name, d.last_name, u.first_name as approver_name
                FROM doctor_leaves dl
                INNER JOIN doctors d ON dl.doctor_id = d.doctor_id
                INNER JOIN users u ON d.user_id = u.user_id
                LEFT JOIN users au ON dl.approved_by = au.user_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['doctor_id'])) {
            $sql .= ' AND dl.doctor_id = ?';
            $params[] = $filters['doctor_id'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= ' AND dl.status = ?';
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['leave_type'])) {
            $sql .= ' AND dl.leave_type = ?';
            $params[] = $filters['leave_type'];
        }
        
        $sql .= ' ORDER BY dl.created_at DESC';
        
        return DoctorLeave::query($sql, $params);
    }

    /**
     * Get leave by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getLeave(int $id): ?object
    {
        return DoctorLeave::find($id);
    }

    /**
     * Get leave with details
     *
     * @param int $id
     * @return object|null
     */
    public function getLeaveWithDetails(int $id): ?object
    {
        $result = DoctorLeave::query(
            'SELECT dl.*, d.first_name, d.last_name, u.first_name as approver_name
             FROM doctor_leaves dl
             INNER JOIN doctors d ON dl.doctor_id = d.doctor_id
             INNER JOIN users u ON d.user_id = u.user_id
             LEFT JOIN users au ON dl.approved_by = au.user_id
             WHERE dl.leave_id = ?',
            [$id]
        );
        
        return $result[0] ?? null;
    }

    /**
     * Create new leave
     *
     * @param array $data
     * @return int
     */
    public function createLeave(array $data): int
    {
        $this->validateLeaveData($data);
        
        // Calculate total days
        $startDate = new \DateTime($data['start_date']);
        $endDate = new \DateTime($data['end_date']);
        $interval = $startDate->diff($endDate);
        $data['total_days'] = $interval->days + 1;
        
        $data['status'] = 'pending';
        
        return DoctorLeave::create($data);
    }

    /**
     * Update leave
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateLeave(int $id, array $data): bool
    {
        $leave = $this->getLeave($id);
        
        if ($leave->status !== 'pending') {
            throw new \Exception('Cannot update non-pending leave');
        }
        
        $this->validateLeaveData($data);
        
        // Recalculate total days if dates changed
        if (isset($data['start_date']) || isset($data['end_date'])) {
            $startDate = new \DateTime($data['start_date'] ?? $leave->start_date);
            $endDate = new \DateTime($data['end_date'] ?? $leave->end_date);
            $interval = $startDate->diff($endDate);
            $data['total_days'] = $interval->days + 1;
        }
        
        return DoctorLeave::update($id, $data);
    }

    /**
     * Delete leave
     *
     * @param int $id
     * @return bool
     */
    public function deleteLeave(int $id): bool
    {
        $leave = $this->getLeave($id);
        
        if ($leave->status !== 'pending') {
            throw new \Exception('Cannot delete non-pending leave');
        }
        
        return DoctorLeave::delete($id);
    }

    /**
     * Approve leave
     *
     * @param int $id
     * @param int $approvedBy
     * @return bool
     */
    public function approveLeave(int $id, int $approvedBy): bool
    {
        $leave = $this->getLeave($id);
        
        if ($leave->status !== 'pending') {
            throw new \Exception('Cannot approve non-pending leave');
        }
        
        return DoctorLeave::update($id, [
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Reject leave
     *
     * @param int $id
     * @param int $approvedBy
     * @param string $reason
     * @return bool
     */
    public function rejectLeave(int $id, int $approvedBy, string $reason): bool
    {
        $leave = $this->getLeave($id);
        
        if ($leave->status !== 'pending') {
            throw new \Exception('Cannot reject non-pending leave');
        }
        
        return DoctorLeave::update($id, [
            'status' => 'rejected',
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $reason
        ]);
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

    // ==================== VALIDATION METHODS ====================

    /**
     * Validate leave data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateLeaveData(array $data): void
    {
        if (empty($data['doctor_id'])) {
            throw new \Exception('Doctor is required');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }

        if (empty($data['leave_type'])) {
            throw new \Exception('Leave type is required');
        }

        if (empty($data['start_date'])) {
            throw new \Exception('Start date is required');
        }

        if (empty($data['end_date'])) {
            throw new \Exception('End date is required');
        }

        $startDate = new \DateTime($data['start_date']);
        $endDate = new \DateTime($data['end_date']);

        if ($endDate < $startDate) {
            throw new \Exception('End date must be after start date');
        }

        if (empty($data['reason'])) {
            throw new \Exception('Reason is required');
        }
    }
}
