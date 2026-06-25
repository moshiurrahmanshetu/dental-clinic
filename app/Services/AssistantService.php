<?php
/**
 * Assistant Service
 * 
 * Handles assistant-related business logic
 */

namespace App\Services;

use App\Models\Assistant;
use App\Models\User;
use App\Models\Branch;
use App\Models\Appointment;
use App\Models\TreatmentSession;

class AssistantService extends Service
{
    /**
     * Get all assistants with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllAssistants(array $filters = []): array
    {
        $sql = 'SELECT a.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                       b.branch_name, b.location
                FROM assistants a
                INNER JOIN users u ON a.user_id = u.user_id
                INNER JOIN branches b ON a.branch_id = b.branch_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['branch_id'])) {
            $sql .= ' AND a.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (!empty($filters['specialization'])) {
            $sql .= ' AND a.specialization LIKE ?';
            $params[] = '%' . $filters['specialization'] . '%';
        }
        
        if (!empty($filters['is_available'])) {
            $sql .= ' AND a.is_available = ?';
            $params[] = $filters['is_available'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= ' AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }
        
        $sql .= ' ORDER BY u.first_name, u.last_name';
        
        return Assistant::query($sql, $params);
    }

    /**
     * Get active assistants
     *
     * @return array
     */
    public function getActiveAssistants(): array
    {
        return Assistant::query(
            'SELECT a.*, u.first_name, u.last_name 
             FROM assistants a 
             INNER JOIN users u ON a.user_id = u.user_id 
             WHERE a.is_available = true AND u.status = "active"
             ORDER BY u.first_name, u.last_name'
        );
    }

    /**
     * Get assistants by branch
     *
     * @param int $branchId
     * @return array
     */
    public function getAssistantsByBranch(int $branchId): array
    {
        return Assistant::query(
            'SELECT a.*, u.first_name, u.last_name 
             FROM assistants a 
             INNER JOIN users u ON a.user_id = u.user_id 
             WHERE a.branch_id = ? AND u.status = "active"
             ORDER BY u.first_name, u.last_name',
            [$branchId]
        );
    }

    /**
     * Get assistant by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getAssistant(int $id): ?object
    {
        return Assistant::find($id);
    }

    /**
     * Get assistant with user details
     *
     * @param int $id
     * @return object|null
     */
    public function getAssistantWithUser(int $id): ?object
    {
        $result = Assistant::query(
            'SELECT a.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                    b.branch_name, b.location
             FROM assistants a
             INNER JOIN users u ON a.user_id = u.user_id
             INNER JOIN branches b ON a.branch_id = b.branch_id
             WHERE a.assistant_id = ?',
            [$id]
        );
        
        return $result[0] ?? null;
    }

    /**
     * Create new assistant
     *
     * @param array $data
     * @return int
     */
    public function createAssistant(array $data): int
    {
        $this->validateAssistantData($data);
        
        // Create user first
        $userData = [
            'clinic_id' => $data['clinic_id'] ?? 1,
            'branch_id' => $data['branch_id'],
            'role_id' => $data['role_id'] ?? 4, // Default assistant role
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active'
        ];
        
        $userId = User::create($userData);
        
        // Create assistant profile
        $assistantData = [
            'user_id' => $userId,
            'branch_id' => $data['branch_id'],
            'license_number' => $data['license_number'] ?? null,
            'certification' => $data['certification'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'years_of_experience' => $data['years_of_experience'] ?? 0,
            'is_available' => $data['is_available'] ?? true
        ];
        
        return Assistant::create($assistantData);
    }

    /**
     * Update assistant
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateAssistant(int $id, array $data): bool
    {
        $assistant = $this->getAssistant($id);
        
        // Update user if user data provided
        if (isset($data['first_name']) || isset($data['last_name']) || isset($data['email']) || isset($data['phone'])) {
            $userData = [];
            if (isset($data['first_name'])) $userData['first_name'] = $data['first_name'];
            if (isset($data['last_name'])) $userData['last_name'] = $data['last_name'];
            if (isset($data['email'])) $userData['email'] = $data['email'];
            if (isset($data['phone'])) $userData['phone'] = $data['phone'];
            if (isset($data['status'])) $userData['status'] = $data['status'];
            if (isset($data['password'])) $userData['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            User::update($assistant->user_id, $userData);
        }
        
        // Update assistant profile
        $assistantData = [];
        if (isset($data['branch_id'])) $assistantData['branch_id'] = $data['branch_id'];
        if (isset($data['license_number'])) $assistantData['license_number'] = $data['license_number'];
        if (isset($data['certification'])) $assistantData['certification'] = $data['certification'];
        if (isset($data['specialization'])) $assistantData['specialization'] = $data['specialization'];
        if (isset($data['years_of_experience'])) $assistantData['years_of_experience'] = $data['years_of_experience'];
        if (isset($data['is_available'])) $assistantData['is_available'] = $data['is_available'];
        
        return Assistant::update($id, $assistantData);
    }

    /**
     * Delete assistant
     *
     * @param int $id
     * @return bool
     */
    public function deleteAssistant(int $id): bool
    {
        $assistant = $this->getAssistant($id);
        
        // Check if assistant has appointments
        $appointments = Appointment::all(['assistant_id' => $id]);
        if (!empty($appointments)) {
            throw new \Exception('Cannot delete assistant with appointments');
        }
        
        // Check if assistant has treatment sessions
        $sessions = TreatmentSession::all(['assistant_id' => $id]);
        if (!empty($sessions)) {
            throw new \Exception('Cannot delete assistant with treatment sessions');
        }
        
        // Delete user
        User::delete($assistant->user_id);
        
        // Delete assistant profile
        return Assistant::delete($id);
    }

    /**
     * Update assistant availability
     *
     * @param int $id
     * @param bool $isAvailable
     * @return bool
     */
    public function updateAvailability(int $id, bool $isAvailable): bool
    {
        return Assistant::update($id, ['is_available' => $isAvailable]);
    }

    /**
     * Get assistant statistics
     *
     * @param int $assistantId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getAssistantStatistics(int $assistantId, string $fromDate, string $toDate): array
    {
        $stats = [
            'total_appointments' => 0,
            'completed_appointments' => 0,
            'total_sessions' => 0,
            'completed_sessions' => 0
        ];

        // Get appointment statistics
        $appointments = Appointment::query(
            'SELECT COUNT(*) as count 
             FROM appointments 
             WHERE assistant_id = ? AND appointment_date BETWEEN ? AND ?',
            [$assistantId, $fromDate, $toDate]
        );

        if (!empty($appointments)) {
            $stats['total_appointments'] = $appointments[0]->count;
        }

        // Get session statistics
        $sessions = TreatmentSession::query(
            'SELECT status, COUNT(*) as count
             FROM treatment_sessions 
             WHERE assistant_id = ? AND session_date BETWEEN ? AND ?
             GROUP BY status',
            [$assistantId, $fromDate, $toDate]
        );

        foreach ($sessions as $session) {
            $stats['total_sessions'] += $session->count;
            if ($session->status === 'completed') {
                $stats['completed_sessions'] = $session->count;
            }
        }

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
     * Validate assistant data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateAssistantData(array $data): void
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
