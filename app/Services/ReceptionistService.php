<?php
/**
 * Receptionist Service
 * 
 * Handles receptionist-related business logic
 */

namespace App\Services;

use App\Models\Receptionist;
use App\Models\User;
use App\Models\Branch;

class ReceptionistService extends Service
{
    /**
     * Get all receptionists with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllReceptionists(array $filters = []): array
    {
        $sql = 'SELECT r.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                       b.branch_name, b.location
                FROM receptionists r
                INNER JOIN users u ON r.user_id = u.user_id
                INNER JOIN branches b ON r.branch_id = b.branch_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['branch_id'])) {
            $sql .= ' AND r.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= ' AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }
        
        $sql .= ' ORDER BY u.first_name, u.last_name';
        
        return Receptionist::query($sql, $params);
    }

    /**
     * Get active receptionists
     *
     * @return array
     */
    public function getActiveReceptionists(): array
    {
        return Receptionist::query(
            'SELECT r.*, u.first_name, u.last_name 
             FROM receptionists r 
             INNER JOIN users u ON r.user_id = u.user_id 
             WHERE u.status = "active"
             ORDER BY u.first_name, u.last_name'
        );
    }

    /**
     * Get receptionists by branch
     *
     * @param int $branchId
     * @return array
     */
    public function getReceptionistsByBranch(int $branchId): array
    {
        return Receptionist::query(
            'SELECT r.*, u.first_name, u.last_name 
             FROM receptionists r 
             INNER JOIN users u ON r.user_id = u.user_id 
             WHERE r.branch_id = ? AND u.status = "active"
             ORDER BY u.first_name, u.last_name',
            [$branchId]
        );
    }

    /**
     * Get receptionist by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getReceptionist(int $id): ?object
    {
        return Receptionist::find($id);
    }

    /**
     * Get receptionist with user details
     *
     * @param int $id
     * @return object|null
     */
    public function getReceptionistWithUser(int $id): ?object
    {
        $result = Receptionist::query(
            'SELECT r.*, u.first_name, u.last_name, u.email, u.phone, u.status as user_status,
                    b.branch_name, b.location
             FROM receptionists r
             INNER JOIN users u ON r.user_id = u.user_id
             INNER JOIN branches b ON r.branch_id = b.branch_id
             WHERE r.receptionist_id = ?',
            [$id]
        );
        
        return $result[0] ?? null;
    }

    /**
     * Create new receptionist
     *
     * @param array $data
     * @return int
     */
    public function createReceptionist(array $data): int
    {
        $this->validateReceptionistData($data);
        
        // Create user first
        $userData = [
            'clinic_id' => $data['clinic_id'] ?? 1,
            'branch_id' => $data['branch_id'],
            'role_id' => $data['role_id'] ?? 5, // Default receptionist role
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active'
        ];
        
        $userId = User::create($userData);
        
        // Create receptionist profile
        $receptionistData = [
            'user_id' => $userId,
            'branch_id' => $data['branch_id']
        ];
        
        return Receptionist::create($receptionistData);
    }

    /**
     * Update receptionist
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateReceptionist(int $id, array $data): bool
    {
        $receptionist = $this->getReceptionist($id);
        
        // Update user if user data provided
        if (isset($data['first_name']) || isset($data['last_name']) || isset($data['email']) || isset($data['phone'])) {
            $userData = [];
            if (isset($data['first_name'])) $userData['first_name'] = $data['first_name'];
            if (isset($data['last_name'])) $userData['last_name'] = $data['last_name'];
            if (isset($data['email'])) $userData['email'] = $data['email'];
            if (isset($data['phone'])) $userData['phone'] = $data['phone'];
            if (isset($data['status'])) $userData['status'] = $data['status'];
            if (isset($data['password'])) $userData['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            User::update($receptionist->user_id, $userData);
        }
        
        // Update receptionist profile
        $receptionistData = [];
        if (isset($data['branch_id'])) $receptionistData['branch_id'] = $data['branch_id'];
        
        return Receptionist::update($id, $receptionistData);
    }

    /**
     * Delete receptionist
     *
     * @param int $id
     * @return bool
     */
    public function deleteReceptionist(int $id): bool
    {
        $receptionist = $this->getReceptionist($id);
        
        // Delete user
        User::delete($receptionist->user_id);
        
        // Delete receptionist profile
        return Receptionist::delete($id);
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
     * Validate receptionist data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateReceptionistData(array $data): void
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
