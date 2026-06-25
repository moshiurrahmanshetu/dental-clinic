<?php
/**
 * Treatment Service
 * 
 * Handles treatment-related business logic
 */

namespace App\Services;

use App\Models\Treatment;
use App\Models\TreatmentCategory;
use App\Models\TreatmentPlan;
use App\Models\TreatmentSession;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Assistant;
use App\Models\Appointment;

class TreatmentService extends Service
{
    // ==================== TREATMENT CATEGORIES ====================

    /**
     * Get all treatment categories
     *
     * @return array
     */
    public function getAllCategories(): array
    {
        return TreatmentCategory::all([], 'sort_order', 'ASC');
    }

    /**
     * Get active categories
     *
     * @return array
     */
    public function getActiveCategories(): array
    {
        return TreatmentCategory::all(['is_active' => true], 'sort_order', 'ASC');
    }

    /**
     * Get parent categories (for dropdown)
     *
     * @return array
     */
    public function getParentCategories(): array
    {
        return TreatmentCategory::all(['parent_category_id' => null], 'category_name', 'ASC');
    }

    /**
     * Get category by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getCategory(int $id): ?object
    {
        return TreatmentCategory::find($id);
    }

    /**
     * Create new category
     *
     * @param array $data
     * @return int
     */
    public function createCategory(array $data): int
    {
        $this->validateCategoryData($data);
        
        // Generate slug
        if (empty($data['category_slug'])) {
            $data['category_slug'] = $this->generateSlug($data['category_name']);
        }

        return TreatmentCategory::create($data);
    }

    /**
     * Update category
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateCategory(int $id, array $data): bool
    {
        // Update slug if name changed
        if (!empty($data['category_name'])) {
            $data['category_slug'] = $this->generateSlug($data['category_name']);
        }

        return TreatmentCategory::update($id, $data);
    }

    /**
     * Delete category
     *
     * @param int $id
     * @return bool
     */
    public function deleteCategory(int $id): bool
    {
        // Check if category has treatments
        $treatments = Treatment::all(['category_id' => $id]);
        if (!empty($treatments)) {
            throw new \Exception('Cannot delete category with treatments');
        }

        // Check if category has subcategories
        $subcategories = TreatmentCategory::all(['parent_category_id' => $id]);
        if (!empty($subcategories)) {
            throw new \Exception('Cannot delete category with subcategories');
        }

        return TreatmentCategory::delete($id);
    }

    // ==================== TREATMENTS ====================

    /**
     * Get all treatments with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllTreatments(array $filters = []): array
    {
        $conditions = [];
        
        if (!empty($filters['category_id'])) {
            $conditions['category_id'] = $filters['category_id'];
        }
        
        if (!empty($filters['is_active'])) {
            $conditions['is_active'] = $filters['is_active'];
        }
        
        if (!empty($filters['search'])) {
            // Custom search would need to be implemented
        }

        return Treatment::all($conditions, 'treatment_name', 'ASC');
    }

    /**
     * Get active treatments
     *
     * @return array
     */
    public function getActiveTreatments(): array
    {
        return Treatment::all(['is_active' => true], 'treatment_name', 'ASC');
    }

    /**
     * Get treatments by category
     *
     * @param int $categoryId
     * @return array
     */
    public function getTreatmentsByCategory(int $categoryId): array
    {
        return Treatment::all(['category_id' => $categoryId, 'is_active' => true], 'treatment_name', 'ASC');
    }

    /**
     * Get treatment by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getTreatment(int $id): ?object
    {
        return Treatment::find($id);
    }

    /**
     * Create new treatment
     *
     * @param array $data
     * @return int
     */
    public function createTreatment(array $data): int
    {
        $this->validateTreatmentData($data);
        
        // Generate treatment code if not provided
        if (empty($data['treatment_code'])) {
            $data['treatment_code'] = $this->generateTreatmentCode();
        }

        return Treatment::create($data);
    }

    /**
     * Update treatment
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateTreatment(int $id, array $data): bool
    {
        return Treatment::update($id, $data);
    }

    /**
     * Delete treatment
     *
     * @param int $id
     * @return bool
     */
    public function deleteTreatment(int $id): bool
    {
        // Check if treatment is used in sessions
        $sessions = TreatmentSession::all(['treatment_id' => $id]);
        if (!empty($sessions)) {
            throw new \Exception('Cannot delete treatment used in sessions');
        }

        return Treatment::delete($id);
    }

    /**
     * Generate treatment code
     *
     * @return string
     */
    private function generateTreatmentCode(): string
    {
        $prefix = 'TRT';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 4));
        return $prefix . $date . $random;
    }

    // ==================== TREATMENT PLANS ====================

    /**
     * Get all treatment plans with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllPlans(array $filters = []): array
    {
        $conditions = [];
        
        if (!empty($filters['patient_id'])) {
            $conditions['patient_id'] = $filters['patient_id'];
        }
        
        if (!empty($filters['doctor_id'])) {
            $conditions['doctor_id'] = $filters['doctor_id'];
        }
        
        if (!empty($filters['status'])) {
            $conditions['status'] = $filters['status'];
        }

        return TreatmentPlan::all($conditions, 'created_at', 'DESC');
    }

    /**
     * Get active plans
     *
     * @return array
     */
    public function getActivePlans(): array
    {
        $statuses = ['draft', 'proposed', 'approved', 'in_progress'];
        return TreatmentPlan::query(
            'SELECT * FROM treatment_plans WHERE status IN (' . implode(',', array_fill(0, count($statuses), '?')) . ') ORDER BY created_at DESC',
            $statuses
        );
    }

    /**
     * Get plan by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getPlan(int $id): ?object
    {
        return TreatmentPlan::find($id);
    }

    /**
     * Create new treatment plan
     *
     * @param array $data
     * @return int
     */
    public function createPlan(array $data): int
    {
        $this->validatePlanData($data);
        
        $data['created_by'] = Auth::id();
        
        return TreatmentPlan::create($data);
    }

    /**
     * Update treatment plan
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updatePlan(int $id, array $data): bool
    {
        $data['updated_by'] = Auth::id();
        
        return TreatmentPlan::update($id, $data);
    }

    /**
     * Delete treatment plan
     *
     * @param int $id
     * @return bool
     */
    public function deletePlan(int $id): bool
    {
        $plan = $this->getPlan($id);
        
        // Cannot delete approved or in-progress plans
        if (in_array($plan->status, ['approved', 'in_progress'])) {
            throw new \Exception('Cannot delete approved or in-progress treatment plan');
        }

        // Delete associated sessions
        $sessions = TreatmentSession::all(['plan_id' => $id]);
        foreach ($sessions as $session) {
            TreatmentSession::delete($session->session_id);
        }

        return TreatmentPlan::delete($id);
    }

    /**
     * Approve treatment plan
     *
     * @param int $id
     * @return bool
     */
    public function approvePlan(int $id): bool
    {
        return TreatmentPlan::update($id, [
            'patient_approval' => true,
            'patient_approved_at' => date('Y-m-d H:i:s'),
            'status' => 'approved'
        ]);
    }

    /**
     * Get plan sessions
     *
     * @param int $planId
     * @return array
     */
    public function getPlanSessions(int $planId): array
    {
        return TreatmentSession::all(['plan_id' => $planId], 'session_date', 'ASC');
    }

    /**
     * Get plan progress
     *
     * @param int $planId
     * @return array
     */
    public function getPlanProgress(int $planId): array
    {
        $sessions = $this->getPlanSessions($planId);
        $total = count($sessions);
        $completed = 0;
        $inProgress = 0;
        $scheduled = 0;

        foreach ($sessions as $session) {
            switch ($session->status) {
                case 'completed':
                    $completed++;
                    break;
                case 'in_progress':
                    $inProgress++;
                    break;
                case 'scheduled':
                    $scheduled++;
                    break;
            }
        }

        $percentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0;

        return [
            'total' => $total,
            'completed' => $completed,
            'in_progress' => $inProgress,
            'scheduled' => $scheduled,
            'percentage' => $percentage
        ];
    }

    // ==================== TREATMENT SESSIONS ====================

    /**
     * Get all treatment sessions with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllSessions(array $filters = []): array
    {
        $sql = 'SELECT ts.*, p.first_name, p.last_name, d.first_name as doctor_first_name, 
                       d.last_name as doctor_last_name, t.treatment_name
                FROM treatment_sessions ts
                LEFT JOIN patients p ON ts.patient_id = p.patient_id
                LEFT JOIN doctors doc ON ts.doctor_id = doc.doctor_id
                LEFT JOIN users d ON doc.user_id = d.user_id
                LEFT JOIN treatments t ON ts.treatment_id = t.treatment_id
                WHERE 1=1';
        
        $params = [];
        
        if (!empty($filters['plan_id'])) {
            $sql .= ' AND ts.plan_id = ?';
            $params[] = $filters['plan_id'];
        }
        
        if (!empty($filters['patient_id'])) {
            $sql .= ' AND ts.patient_id = ?';
            $params[] = $filters['patient_id'];
        }
        
        if (!empty($filters['doctor_id'])) {
            $sql .= ' AND ts.doctor_id = ?';
            $params[] = $filters['doctor_id'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= ' AND ts.status = ?';
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['from_date'])) {
            $sql .= ' AND ts.session_date >= ?';
            $params[] = $filters['from_date'];
        }
        
        if (!empty($filters['to_date'])) {
            $sql .= ' AND ts.session_date <= ?';
            $params[] = $filters['to_date'];
        }
        
        $sql .= ' ORDER BY ts.session_date DESC, ts.session_time DESC';
        
        return TreatmentSession::query($sql, $params);
    }

    /**
     * Get session by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getSession(int $id): ?object
    {
        return TreatmentSession::find($id);
    }

    /**
     * Create new treatment session
     *
     * @param array $data
     * @return int
     */
    public function createSession(array $data): int
    {
        $this->validateSessionData($data);
        
        return TreatmentSession::create($data);
    }

    /**
     * Update treatment session
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateSession(int $id, array $data): bool
    {
        return TreatmentSession::update($id, $data);
    }

    /**
     * Delete treatment session
     *
     * @param int $id
     * @return bool
     */
    public function deleteSession(int $id): bool
    {
        $session = $this->getSession($id);
        
        // Cannot delete completed or in-progress sessions
        if (in_array($session->status, ['in_progress', 'completed'])) {
            throw new \Exception('Cannot delete completed or in-progress session');
        }

        return TreatmentSession::delete($id);
    }

    /**
     * Complete treatment session
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function completeSession(int $id, array $data): bool
    {
        $data['status'] = 'completed';
        
        // Update plan status if all sessions completed
        $session = $this->getSession($id);
        if ($session->plan_id) {
            $progress = $this->getPlanProgress($session->plan_id);
            if ($progress['completed'] === $progress['total']) {
                TreatmentPlan::update($session->plan_id, [
                    'status' => 'completed',
                    'actual_completion_date' => date('Y-m-d')
                ]);
            }
        }
        
        return TreatmentSession::update($id, $data);
    }

    // ==================== PRESCRIPTIONS ====================

    /**
     * Get all prescriptions with filters
     *
     * @param array $filters
     * @return array
     */
    public function getAllPrescriptions(array $filters = []): array
    {
        $conditions = [];
        
        if (!empty($filters['patient_id'])) {
            $conditions['patient_id'] = $filters['patient_id'];
        }
        
        if (!empty($filters['doctor_id'])) {
            $conditions['doctor_id'] = $filters['doctor_id'];
        }
        
        if (!empty($filters['appointment_id'])) {
            $conditions['appointment_id'] = $filters['appointment_id'];
        }
        
        if (!empty($filters['is_active'])) {
            $conditions['is_active'] = $filters['is_active'];
        }

        return Prescription::all($conditions, 'created_at', 'DESC');
    }

    /**
     * Get prescription by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getPrescription(int $id): ?object
    {
        return Prescription::find($id);
    }

    /**
     * Create new prescription
     *
     * @param array $data
     * @return int
     */
    public function createPrescription(array $data): int
    {
        $this->validatePrescriptionData($data);
        
        return Prescription::create($data);
    }

    /**
     * Update prescription
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updatePrescription(int $id, array $data): bool
    {
        return Prescription::update($id, $data);
    }

    /**
     * Delete prescription
     *
     * @param int $id
     * @return bool
     */
    public function deletePrescription(int $id): bool
    {
        return Prescription::delete($id);
    }

    // ==================== HELPER METHODS ====================

    /**
     * Get active patients
     *
     * @return array
     */
    public function getActivePatients(): array
    {
        return Patient::all(['status' => 'active'], 'first_name', 'ASC');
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
     * Get available appointments
     *
     * @return array
     */
    public function getAvailableAppointments(): array
    {
        return Appointment::query(
            'SELECT a.*, p.first_name, p.last_name 
             FROM appointments a 
             INNER JOIN patients p ON a.patient_id = p.patient_id 
             WHERE a.status_id IN (SELECT status_id FROM appointment_status WHERE status_slug IN ("scheduled", "confirmed"))
             ORDER BY a.appointment_date, a.start_time'
        );
    }

    /**
     * Generate slug from name
     *
     * @param string $name
     * @return string
     */
    private function generateSlug(string $name): string
    {
        $slug = strtolower($name);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }

    // ==================== VALIDATION METHODS ====================

    /**
     * Validate category data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateCategoryData(array $data): void
    {
        if (empty($data['category_name'])) {
            throw new \Exception('Category name is required');
        }

        if (strlen($data['category_name']) > 255) {
            throw new \Exception('Category name must not exceed 255 characters');
        }

        if (!empty($data['parent_category_id'])) {
            $parent = TreatmentCategory::find($data['parent_category_id']);
            if (!$parent) {
                throw new \Exception('Parent category not found');
            }
        }
    }

    /**
     * Validate treatment data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateTreatmentData(array $data): void
    {
        if (empty($data['category_id'])) {
            throw new \Exception('Category is required');
        }

        $category = TreatmentCategory::find($data['category_id']);
        if (!$category) {
            throw new \Exception('Category not found');
        }

        if (empty($data['treatment_name'])) {
            throw new \Exception('Treatment name is required');
        }

        if (strlen($data['treatment_name']) > 255) {
            throw new \Exception('Treatment name must not exceed 255 characters');
        }

        if (empty($data['default_price']) || $data['default_price'] < 0) {
            throw new \Exception('Default price is required and must be positive');
        }

        if (empty($data['default_duration']) || $data['default_duration'] < 1) {
            throw new \Exception('Default duration is required and must be at least 1 minute');
        }
    }

    /**
     * Validate plan data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validatePlanData(array $data): void
    {
        if (empty($data['patient_id'])) {
            throw new \Exception('Patient is required');
        }

        $patient = Patient::find($data['patient_id']);
        if (!$patient) {
            throw new \Exception('Patient not found');
        }

        if (empty($data['doctor_id'])) {
            throw new \Exception('Doctor is required');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }

        if (empty($data['plan_name'])) {
            throw new \Exception('Plan name is required');
        }

        if (empty($data['total_estimated_cost']) || $data['total_estimated_cost'] < 0) {
            throw new \Exception('Total estimated cost is required and must be positive');
        }
    }

    /**
     * Validate session data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validateSessionData(array $data): void
    {
        if (empty($data['patient_id'])) {
            throw new \Exception('Patient is required');
        }

        $patient = Patient::find($data['patient_id']);
        if (!$patient) {
            throw new \Exception('Patient not found');
        }

        if (empty($data['doctor_id'])) {
            throw new \Exception('Doctor is required');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }

        if (empty($data['treatment_id'])) {
            throw new \Exception('Treatment is required');
        }

        $treatment = Treatment::find($data['treatment_id']);
        if (!$treatment) {
            throw new \Exception('Treatment not found');
        }

        if (empty($data['session_date'])) {
            throw new \Exception('Session date is required');
        }

        if (empty($data['session_time'])) {
            throw new \Exception('Session time is required');
        }

        if (empty($data['duration']) || $data['duration'] < 1) {
            throw new \Exception('Duration is required and must be at least 1 minute');
        }

        if (!empty($data['assistant_id'])) {
            $assistant = Assistant::find($data['assistant_id']);
            if (!$assistant) {
                throw new \Exception('Assistant not found');
            }
        }

        if (!empty($data['appointment_id'])) {
            $appointment = Appointment::find($data['appointment_id']);
            if (!$appointment) {
                throw new \Exception('Appointment not found');
            }
        }
    }

    /**
     * Validate prescription data
     *
     * @param array $data
     * @return void
     * @throws \Exception
     */
    private function validatePrescriptionData(array $data): void
    {
        if (empty($data['patient_id'])) {
            throw new \Exception('Patient is required');
        }

        $patient = Patient::find($data['patient_id']);
        if (!$patient) {
            throw new \Exception('Patient not found');
        }

        if (empty($data['doctor_id'])) {
            throw new \Exception('Doctor is required');
        }

        $doctor = Doctor::find($data['doctor_id']);
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }

        if (empty($data['notes']) && empty($data['diagnosis'])) {
            throw new \Exception('Either notes or diagnosis is required');
        }

        if (!empty($data['appointment_id'])) {
            $appointment = Appointment::find($data['appointment_id']);
            if (!$appointment) {
                throw new \Exception('Appointment not found');
            }
        }
    }

    /**
     * Get treatment statistics
     *
     * @param int $branchId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getTreatmentStatistics(int $branchId, string $fromDate, string $toDate): array
    {
        $stats = [
            'total_plans' => 0,
            'completed_plans' => 0,
            'in_progress_plans' => 0,
            'total_sessions' => 0,
            'completed_sessions' => 0,
            'total_prescriptions' => 0
        ];

        // Get plan statistics
        $plans = TreatmentPlan::query(
            'SELECT status, COUNT(*) as count 
             FROM treatment_plans 
             WHERE created_at BETWEEN ? AND ?
             GROUP BY status',
            [$fromDate, $toDate]
        );

        foreach ($plans as $plan) {
            $stats['total_plans'] += $plan->count;
            if ($plan->status === 'completed') {
                $stats['completed_plans'] = $plan->count;
            } elseif ($plan->status === 'in_progress') {
                $stats['in_progress_plans'] = $plan->count;
            }
        }

        // Get session statistics
        $sessions = TreatmentSession::query(
            'SELECT status, COUNT(*) as count 
             FROM treatment_sessions 
             WHERE session_date BETWEEN ? AND ?
             GROUP BY status',
            [$fromDate, $toDate]
        );

        foreach ($sessions as $session) {
            $stats['total_sessions'] += $session->count;
            if ($session->status === 'completed') {
                $stats['completed_sessions'] = $session->count;
            }
        }

        // Get prescription statistics
        $prescriptions = Prescription::query(
            'SELECT COUNT(*) as count 
             FROM prescriptions 
             WHERE created_at BETWEEN ? AND ?',
            [$fromDate, $toDate]
        );

        if (!empty($prescriptions)) {
            $stats['total_prescriptions'] = $prescriptions[0]->count;
        }

        return $stats;
    }
}
