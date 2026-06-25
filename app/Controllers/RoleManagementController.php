<?php
/**
 * Role Management Controller
 * 
 * Handles user role assignment and management
 */

namespace App\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Doctor;
use App\Models\Assistant;
use App\Models\Receptionist;
use App\Services\AuditService;

class RoleManagementController extends Controller
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Display role management page
     */
    public function index(): void
    {
        $filters = [
            'search' => $_GET['search'] ?? null,
            'role_id' => $_GET['role_id'] ?? null
        ];

        $users = $this->getUsers($filters);
        $roles = Role::all(['is_active' => true], 'role_name', 'ASC');

        require APP_PATH . '/Views/auth/role-management.php';
    }

    /**
     * Search users
     */
    public function search(): void
    {
        $filters = [
            'search' => $_GET['search'] ?? null,
            'role_id' => $_GET['role_id'] ?? null
        ];

        $users = $this->getUsers($filters);

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'users' => $users]);
    }

    /**
     * Assign role to user
     */
    public function assign(): void
    {
        $userId = $_POST['user_id'] ?? null;
        $newRoleId = $_POST['role_id'] ?? null;
        $keepPatientAccess = isset($_POST['keep_patient_access']);

        try {
            if (empty($userId) || empty($newRoleId)) {
                throw new \Exception('User ID and Role ID are required');
            }

            $user = User::find($userId);
            if (!$user) {
                throw new \Exception('User not found');
            }

            $newRole = Role::find($newRoleId);
            if (!$newRole) {
                throw new \Exception('Role not found');
            }

            $oldRoleId = $user->role_id;
            $oldRole = Role::find($oldRoleId);

            // Handle role conversion based on options
            if ($keepPatientAccess && $oldRole->role_slug !== 'patient') {
                // Keep patient access - create staff profile while maintaining patient role
                $this->createStaffProfile($user, $newRole);
                
                $this->auditService->log('role_assignment', 'user', $userId, 
                    "Staff role assigned to user (keeping patient access): {$newRole->role_name}");
            } else {
                // Convert completely - update role assignment
                User::update($userId, ['role_id' => $newRoleId]);
                
                // Remove old staff profile if exists
                $this->removeStaffProfile($user, $oldRole);
                
                // Create new staff profile
                $this->createStaffProfile($user, $newRole);
                
                $this->auditService->log('role_change', 'user', $userId, 
                    "Role changed from {$oldRole->role_name} to {$newRole->role_name}");
            }

            $_SESSION['success'] = 'Role assigned successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/role-management');
    }

    /**
     * Remove staff role
     */
    public function removeStaffRole(): void
    {
        $userId = $_POST['user_id'] ?? null;

        try {
            if (empty($userId)) {
                throw new \Exception('User ID is required');
            }

            $user = User::find($userId);
            if (!$user) {
                throw new \Exception('User not found');
            }

            $role = Role::find($user->role_id);
            if (!$role) {
                throw new \Exception('Role not found');
            }

            // Remove staff profile
            $this->removeStaffProfile($user, $role);

            // Revert to patient role
            $patientRole = Role::first(['role_slug' => 'patient']);
            if ($patientRole) {
                User::update($userId, ['role_id' => $patientRole->role_id]);
            }

            $this->auditService->log('role_removal', 'user', $userId, 
                "Staff role removed from user: {$role->role_name}");

            $_SESSION['success'] = 'Staff role removed successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/role-management');
    }

    /**
     * Get users with filters
     *
     * @param array $filters
     * @return array
     */
    private function getUsers(array $filters): array
    {
        $sql = 'SELECT u.*, r.role_name, r.role_slug
                FROM users u
                INNER JOIN roles r ON u.role_id = r.role_id
                WHERE 1=1';

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['role_id'])) {
            $sql .= ' AND u.role_id = ?';
            $params[] = $filters['role_id'];
        }

        $sql .= ' ORDER BY u.created_at DESC';

        return User::query($sql, $params);
    }

    /**
     * Create staff profile based on role
     *
     * @param User $user
     * @param Role $role
     * @return void
     * @throws \Exception
     */
    private function createStaffProfile(User $user, Role $role): void
    {
        switch ($role->role_slug) {
            case 'doctor':
                if (!Doctor::first(['user_id' => $user->user_id])) {
                    Doctor::create([
                        'user_id' => $user->user_id,
                        'branch_id' => $user->branch_id,
                        'specialization' => null,
                        'license_number' => null,
                        'education' => null,
                        'years_of_experience' => 0,
                        'consultation_fee' => 0,
                        'commission_rate' => 0,
                        'is_available' => true,
                        'rating' => 0,
                        'total_reviews' => 0
                    ]);
                }
                break;

            case 'assistant':
                if (!Assistant::first(['user_id' => $user->user_id])) {
                    Assistant::create([
                        'user_id' => $user->user_id,
                        'branch_id' => $user->branch_id,
                        'license_number' => null,
                        'certification' => null,
                        'specialization' => null,
                        'years_of_experience' => 0,
                        'is_available' => true
                    ]);
                }
                break;

            case 'receptionist':
                if (!Receptionist::first(['user_id' => $user->user_id])) {
                    Receptionist::create([
                        'user_id' => $user->user_id,
                        'branch_id' => $user->branch_id
                    ]);
                }
                break;

            case 'patient':
                // Patient profile is created during registration
                break;
        }
    }

    /**
     * Remove staff profile based on role
     *
     * @param User $user
     * @param Role $role
     * @return void
     */
    private function removeStaffProfile(User $user, Role $role): void
    {
        switch ($role->role_slug) {
            case 'doctor':
                $doctor = Doctor::first(['user_id' => $user->user_id]);
                if ($doctor) {
                    Doctor::delete($doctor->doctor_id);
                }
                break;

            case 'assistant':
                $assistant = Assistant::first(['user_id' => $user->user_id]);
                if ($assistant) {
                    Assistant::delete($assistant->assistant_id);
                }
                break;

            case 'receptionist':
                $receptionist = Receptionist::first(['user_id' => $user->user_id]);
                if ($receptionist) {
                    Receptionist::delete($receptionist->receptionist_id);
                }
                break;
        }
    }
}
