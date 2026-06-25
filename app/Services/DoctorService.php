<?php
/**
 * Doctor Service
 * 
 * Handles doctor-related business logic
 */

namespace App\Services;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Branch;
use App\Models\Appointment;
use App\Models\TreatmentSession;

class DoctorService extends Service
{
    /**
     * Get all doctors with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllDoctors(array $filters = []): array
    {
        $sql = 'SELECT d.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                       b.branch_name, b.location
                FROM doctors d
                INNER JOIN users u ON d.user_id = u.user_id
                INNER JOIN branches b ON d.branch_id = b.branch_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['branch_id'])) {
            $sql .= ' AND d.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (!empty($filters['specialization'])) {
            $sql .= ' AND d.specialization LIKE ?';
            $params[] = '%' . $filters['specialization'] . '%';
        }
        
        if (!empty($filters['is_available'])) {
            $sql .= ' AND d.is_available = ?';
            $params[] = $filters['is_available'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= ' AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }
        
        $sql .= ' ORDER BY u.first_name, u.last_name';
        
        return Doctor::query($sql, $params);
    }

    /**
     * Get active doctors
     *
     * @return array
     */
    public function getActiveDoctors(): array
    {
        return Doctor::query(
            'SELECT d.*, u.first_name, u.last_name 
             FROM doctors d 
             INNER JOIN users u ON d.user_id = u.user_id 
             WHERE d.is_available = true AND u.status = "active"
             ORDER BY u.first_name, u.last_name'
        );
    }

    /**
     * Get doctors by branch
     *
     * @param int $branchId
     * @return array
     */
    public function getDoctorsByBranch(int $branchId): array
    {
        return Doctor::query(
            'SELECT d.*, u.first_name, u.last_name 
             FROM doctors d 
             INNER JOIN users u ON d.user_id = u.user_id 
             WHERE d.branch_id = ? AND u.status = "active"
             ORDER BY u.first_name, u.last_name',
            [$branchId]
        );
    }

    /**
     * Get doctor by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getDoctor(int $id): ?object
    {
        return Doctor::find($id);
    }

    /**
     * Get doctor with user details
     *
     * @param int $id
     * @return object|null
     */
    public function getDoctorWithUser(int $id): ?object
    {
        $result = Doctor::query(
            'SELECT d.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                    b.branch_name, b.location
             FROM doctors d
             INNER JOIN users u ON d.user_id = u.user_id
             INNER JOIN branches b ON d.branch_id = b.branch_id
             WHERE d.doctor_id = ?',
            [$id]
        );
        
        return $result[0] ?? null;
    }

    /**
     * Create new doctor
     *
     * @param array $data
     * @return int
     */
    public function createDoctor(array $data): int
    {
        $this->validateDoctorData($data);
        
        // Create user first
        $userData = [
            'clinic_id' => $data['clinic_id'] ?? 1,
            'branch_id' => $data['branch_id'],
            'role_id' => $data['role_id'] ?? 3, // Default doctor role
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active'
        ];
        
        $userId = User::create($userData);
        
        // Create doctor profile
        $doctorData = [
            'user_id' => $userId,
            'branch_id' => $data['branch_id'],
            'specialization' => $data['specialization'] ?? null,
            'license_number' => $data['license_number'] ?? null,
            'license_expiry_date' => $data['license_expiry_date'] ?? null,
            'education' => $data['education'] ?? null,
            'years_of_experience' => $data['years_of_experience'] ?? 0,
            'bio' => $data['bio'] ?? null,
            'consultation_fee' => $data['consultation_fee'] ?? 0,
            'commission_rate' => $data['commission_rate'] ?? 0,
            'is_available' => $data['is_available'] ?? true
        ];
        
        return Doctor::create($doctorData);
    }

    /**
     * Update doctor
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateDoctor(int $id, array $data): bool
    {
        $doctor = $this->getDoctor($id);
        
        // Update user if user data provided
        if (isset($data['first_name']) || isset($data['last_name']) || isset($data['email']) || isset($data['phone'])) {
            $userData = [];
            if (isset($data['first_name'])) $userData['first_name'] = $data['first_name'];
            if (isset($data['last_name'])) $userData['last_name'] = $data['last_name'];
            if (isset($data['email'])) $userData['email'] = $data['email'];
            if (isset($data['phone'])) $userData['phone'] = $data['phone'];
            if (isset($data['status'])) $userData['status'] = $data['status'];
            if (isset($data['password'])) $userData['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            User::update($doctor->user_id, $userData);
        }
        
        // Update doctor profile
        $doctorData = [];
        if (isset($data['branch_id'])) $doctorData['branch_id'] = $data['branch_id'];
        if (isset($data['specialization'])) $doctorData['specialization'] = $data['specialization'];
        if (isset($data['license_number'])) $doctorData['license_number'] = $data['license_number'];
        if (isset($data['license_expiry_date'])) $doctorData['license_expiry_date'] = $data['license_expiry_date'];
        if (isset($data['education'])) $doctorData['education'] = $data['education'];
        if (isset($data['years_of_experience'])) $doctorData['years_of_experience'] = $data['years_of_experience'];
        if (isset($data['bio'])) $doctorData['bio'] = $data['bio'];
        if (isset($data['consultation_fee'])) $doctorData['consultation_fee'] = $data['consultation_fee'];
        if (isset($data['commission_rate'])) $doctorData['commission_rate'] = $data['commission_rate'];
        if (isset($data['is_available'])) $doctorData['is_available'] = $data['is_available'];
        
        return Doctor::update($id, $doctorData);
    }

    /**
     * Delete doctor
     *
     * @param int $id
     * @return bool
     */
    public function deleteDoctor(int $id): bool
    {
        $doctor = $this->getDoctor($id);
        
        // Check if doctor has appointments
        $appointments = Appointment::all(['doctor_id' => $id]);
        if (!empty($appointments)) {
            throw new \Exception('Cannot delete doctor with appointments');
        }
        
        // Check if doctor has treatment sessions
        $sessions = TreatmentSession::all(['doctor_id' => $id]);
        if (!empty($sessions)) {
            throw new \Exception('Cannot delete doctor with treatment sessions');
        }
        
        // Delete user
        User::delete($doctor->user_id);
        
        // Delete doctor profile
        return Doctor::delete($id);
    }

    /**
     * Update doctor availability
     *
     * @param int $id
     * @param bool $isAvailable
     * @return bool
     */
    public function updateAvailability(int $id, bool $isAvailable): bool
    {
        return Doctor::update($id, ['is_available' => $isAvailable]);
    }

    /**
     * Get doctor statistics
     *
     * @param int $doctorId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getDoctorStatistics(int $doctorId, string $fromDate, string $toDate): array
    {
        $stats = [
            'total_appointments' => 0,
            'completed_appointments' => 0,
            'cancelled_appointments' => 0,
            'total_sessions' => 0,
            'completed_sessions' => 0,
            'total_revenue' => 0,
            'average_rating' => 0,
            'total_reviews' => 0
        ];

        // Get appointment statistics
        $appointments = Appointment::query(
            'SELECT status, COUNT(*) as count 
             FROM appointments 
             WHERE doctor_id = ? AND appointment_date BETWEEN ? AND ?
             GROUP BY status',
            [$doctorId, $fromDate, $toDate]
        );

        foreach ($appointments as $appointment) {
            $stats['total_appointments'] += $appointment->count;
            if ($appointment->status === 'completed') {
                $stats['completed_appointments'] = $appointment->count;
            } elseif ($appointment->status === 'cancelled') {
                $stats['cancelled_appointments'] = $appointment->count;
            }
        }

        // Get session statistics
        $sessions = TreatmentSession::query(
            'SELECT status, COUNT(*) as count, SUM(actual_cost) as total_cost
             FROM treatment_sessions 
             WHERE doctor_id = ? AND session_date BETWEEN ? AND ?
             GROUP BY status',
            [$doctorId, $fromDate, $toDate]
        );

        foreach ($sessions as $session) {
            $stats['total_sessions'] += $session->count;
            if ($session->status === 'completed') {
                $stats['completed_sessions'] = $session->count;
                $stats['total_revenue'] += $session->total_cost ?? 0;
            }
        }

        // Get doctor rating
        $doctor = $this->getDoctor($doctorId);
        $stats['average_rating'] = $doctor->rating ?? 0;
        $stats['total_reviews'] = $doctor->total_reviews ?? 0;

        return $stats;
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
     * Validate doctor data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateDoctorData(array $data): void
    {
        if (empty($data['branch_id'])) {
            throw new \Exception('Branch is required');
        }

        $branch = Branch::find($data['branch_id']);
        if (!$branch) {
            throw new \Exception('Branch not found');
        }

        if (empty($data['username'])) {
            throw new \Exception('Username is required');
        }

        if (empty($data['email'])) {
            throw new \Exception('Email is required');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        if (empty($data['first_name'])) {
            throw new \Exception('First name is required');
        }

        if (empty($data['last_name'])) {
            throw new \Exception('Last name is required');
        }

        if (isset($data['password']) && strlen($data['password']) < 8) {
            throw new \Exception('Password must be at least 8 characters');
        }

        // Check if username already exists
        $existingUser = User::query('SELECT * FROM users WHERE username = ?', [$data['username']]);
        if (!empty($existingUser)) {
            throw new \Exception('Username already exists');
        }

        // Check if email already exists
        $existingEmail = User::query('SELECT * FROM users WHERE email = ?', [$data['email']]);
        if (!empty($existingEmail)) {
            throw new \Exception('Email already exists');
        }
    }
}
