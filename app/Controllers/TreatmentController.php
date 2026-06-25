<?php
/**
 * Treatment Controller
 * 
 * Handles treatment-related HTTP requests
 */

namespace App\Controllers;

use App\Services\TreatmentService;
use App\Services\AuditService;
use App\Helpers\Auth;

class TreatmentController extends Controller
{
    private TreatmentService $treatmentService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->treatmentService = new TreatmentService();
        $this->auditService = new AuditService();
    }

    /**
     * Display treatment categories list
     */
    public function categories(): void
    {
        $categories = $this->treatmentService->getAllCategories();
        require APP_PATH . '/Views/treatments/categories/index.php';
    }

    /**
     * Display create category form
     */
    public function createCategory(): void
    {
        $parentCategories = $this->treatmentService->getParentCategories();
        require APP_PATH . '/Views/treatments/categories/create.php';
    }

    /**
     * Store new category
     */
    public function storeCategory(): void
    {
        $data = $_POST;
        
        try {
            $categoryId = $this->treatmentService->createCategory($data);
            
            $this->auditService->log('create', 'treatment_category', $categoryId, 'Treatment category created');
            
            $_SESSION['success'] = 'Treatment category created successfully';
            header('Location: /treatments/categories');
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/categories/create');
        }
    }

    /**
     * Display category details
     */
    public function showCategory(int $id): void
    {
        $category = $this->treatmentService->getCategory($id);
        $treatments = $this->treatmentService->getTreatmentsByCategory($id);
        require APP_PATH . '/Views/treatments/categories/show.php';
    }

    /**
     * Display edit category form
     */
    public function editCategory(int $id): void
    {
        $category = $this->treatmentService->getCategory($id);
        $parentCategories = $this->treatmentService->getParentCategories();
        require APP_PATH . '/Views/treatments/categories/edit.php';
    }

    /**
     * Update category
     */
    public function updateCategory(int $id): void
    {
        $data = $_POST;
        
        try {
            $oldCategory = $this->treatmentService->getCategory($id);
            $this->treatmentService->updateCategory($id, $data);
            
            $this->auditService->log('update', 'treatment_category', $id, 'Treatment category updated', 
                (array)$oldCategory, $data);
            
            $_SESSION['success'] = 'Treatment category updated successfully';
            header('Location: /treatments/categories/' . $id);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/categories/' . $id . '/edit');
        }
    }

    /**
     * Delete category
     */
    public function deleteCategory(int $id): void
    {
        try {
            $this->treatmentService->deleteCategory($id);
            
            $this->auditService->log('delete', 'treatment_category', $id, 'Treatment category deleted');
            
            $_SESSION['success'] = 'Treatment category deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/categories');
    }

    /**
     * Display treatments list
     */
    public function index(): void
    {
        $filters = [
            'category_id' => $_GET['category_id'] ?? null,
            'search' => $_GET['search'] ?? null,
            'is_active' => $_GET['is_active'] ?? null
        ];
        
        $treatments = $this->treatmentService->getAllTreatments($filters);
        $categories = $this->treatmentService->getAllCategories();
        require APP_PATH . '/Views/treatments/index.php';
    }

    /**
     * Display create treatment form
     */
    public function create(): void
    {
        $categories = $this->treatmentService->getActiveCategories();
        require APP_PATH . '/Views/treatments/create.php';
    }

    /**
     * Store new treatment
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $treatmentId = $this->treatmentService->createTreatment($data);
            
            $this->auditService->log('create', 'treatment', $treatmentId, 'Treatment created');
            
            $_SESSION['success'] = 'Treatment created successfully';
            header('Location: /treatments');
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/create');
        }
    }

    /**
     * Display treatment details
     */
    public function show(int $id): void
    {
        $treatment = $this->treatmentService->getTreatment($id);
        require APP_PATH . '/Views/treatments/show.php';
    }

    /**
     * Display edit treatment form
     */
    public function edit(int $id): void
    {
        $treatment = $this->treatmentService->getTreatment($id);
        $categories = $this->treatmentService->getActiveCategories();
        require APP_PATH . '/Views/treatments/edit.php';
    }

    /**
     * Update treatment
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $oldTreatment = $this->treatmentService->getTreatment($id);
            $this->treatmentService->updateTreatment($id, $data);
            
            $this->auditService->log('update', 'treatment', $id, 'Treatment updated',
                (array)$oldTreatment, $data);
            
            $_SESSION['success'] = 'Treatment updated successfully';
            header('Location: /treatments/' . $id);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/' . $id . '/edit');
        }
    }

    /**
     * Delete treatment
     */
    public function delete(int $id): void
    {
        try {
            $this->treatmentService->deleteTreatment($id);
            
            $this->auditService->log('delete', 'treatment', $id, 'Treatment deleted');
            
            $_SESSION['success'] = 'Treatment deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments');
    }

    /**
     * Display treatment plans list
     */
    public function plans(): void
    {
        $filters = [
            'patient_id' => $_GET['patient_id'] ?? null,
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'status' => $_GET['status'] ?? null
        ];
        
        $plans = $this->treatmentService->getAllPlans($filters);
        require APP_PATH . '/Views/treatments/plans/index.php';
    }

    /**
     * Display create plan form
     */
    public function createPlan(): void
    {
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        $treatments = $this->treatmentService->getActiveTreatments();
        require APP_PATH . '/Views/treatments/plans/create.php';
    }

    /**
     * Store new treatment plan
     */
    public function storePlan(): void
    {
        $data = $_POST;
        
        try {
            $planId = $this->treatmentService->createPlan($data);
            
            $this->auditService->log('create', 'treatment_plan', $planId, 'Treatment plan created');
            
            $_SESSION['success'] = 'Treatment plan created successfully';
            header('Location: /treatments/plans/' . $planId);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/plans/create');
        }
    }

    /**
     * Display plan details
     */
    public function showPlan(int $id): void
    {
        $plan = $this->treatmentService->getPlan($id);
        $sessions = $this->treatmentService->getPlanSessions($id);
        require APP_PATH . '/Views/treatments/plans/show.php';
    }

    /**
     * Display edit plan form
     */
    public function editPlan(int $id): void
    {
        $plan = $this->treatmentService->getPlan($id);
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        require APP_PATH . '/Views/treatments/plans/edit.php';
    }

    /**
     * Update treatment plan
     */
    public function updatePlan(int $id): void
    {
        $data = $_POST;
        
        try {
            $oldPlan = $this->treatmentService->getPlan($id);
            $this->treatmentService->updatePlan($id, $data);
            
            $this->auditService->log('update', 'treatment_plan', $id, 'Treatment plan updated',
                (array)$oldPlan, $data);
            
            $_SESSION['success'] = 'Treatment plan updated successfully';
            header('Location: /treatments/plans/' . $id);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/plans/' . $id . '/edit');
        }
    }

    /**
     * Delete treatment plan
     */
    public function deletePlan(int $id): void
    {
        try {
            $this->treatmentService->deletePlan($id);
            
            $this->auditService->log('delete', 'treatment_plan', $id, 'Treatment plan deleted');
            
            $_SESSION['success'] = 'Treatment plan deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/plans');
    }

    /**
     * Approve treatment plan
     */
    public function approvePlan(int $id): void
    {
        try {
            $this->treatmentService->approvePlan($id);
            
            $this->auditService->log('approve', 'treatment_plan', $id, 'Treatment plan approved by patient');
            
            $_SESSION['success'] = 'Treatment plan approved successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/plans/' . $id);
    }

    /**
     * Display treatment sessions list
     */
    public function sessions(): void
    {
        $filters = [
            'plan_id' => $_GET['plan_id'] ?? null,
            'patient_id' => $_GET['patient_id'] ?? null,
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'from_date' => $_GET['from_date'] ?? null,
            'to_date' => $_GET['to_date'] ?? null
        ];
        
        $sessions = $this->treatmentService->getAllSessions($filters);
        require APP_PATH . '/Views/treatments/sessions/index.php';
    }

    /**
     * Display create session form
     */
    public function createSession(): void
    {
        $plans = $this->treatmentService->getActivePlans();
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        $assistants = $this->treatmentService->getActiveAssistants();
        $appointments = $this->treatmentService->getAvailableAppointments();
        $treatments = $this->treatmentService->getActiveTreatments();
        require APP_PATH . '/Views/treatments/sessions/create.php';
    }

    /**
     * Store new treatment session
     */
    public function storeSession(): void
    {
        $data = $_POST;
        
        try {
            $sessionId = $this->treatmentService->createSession($data);
            
            $this->auditService->log('create', 'treatment_session', $sessionId, 'Treatment session created');
            
            $_SESSION['success'] = 'Treatment session created successfully';
            header('Location: /treatments/sessions/' . $sessionId);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/sessions/create');
        }
    }

    /**
     * Display session details
     */
    public function showSession(int $id): void
    {
        $session = $this->treatmentService->getSession($id);
        require APP_PATH . '/Views/treatments/sessions/show.php';
    }

    /**
     * Display edit session form
     */
    public function editSession(int $id): void
    {
        $session = $this->treatmentService->getSession($id);
        $plans = $this->treatmentService->getActivePlans();
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        $assistants = $this->treatmentService->getActiveAssistants();
        $appointments = $this->treatmentService->getAvailableAppointments();
        $treatments = $this->treatmentService->getActiveTreatments();
        require APP_PATH . '/Views/treatments/sessions/edit.php';
    }

    /**
     * Update treatment session
     */
    public function updateSession(int $id): void
    {
        $data = $_POST;
        
        try {
            $oldSession = $this->treatmentService->getSession($id);
            $this->treatmentService->updateSession($id, $data);
            
            $this->auditService->log('update', 'treatment_session', $id, 'Treatment session updated',
                (array)$oldSession, $data);
            
            $_SESSION['success'] = 'Treatment session updated successfully';
            header('Location: /treatments/sessions/' . $id);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/sessions/' . $id . '/edit');
        }
    }

    /**
     * Delete treatment session
     */
    public function deleteSession(int $id): void
    {
        try {
            $this->treatmentService->deleteSession($id);
            
            $this->auditService->log('delete', 'treatment_session', $id, 'Treatment session deleted');
            
            $_SESSION['success'] = 'Treatment session deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/sessions');
    }

    /**
     * Complete treatment session
     */
    public function completeSession(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->treatmentService->completeSession($id, $data);
            
            $this->auditService->log('complete', 'treatment_session', $id, 'Treatment session completed');
            
            $_SESSION['success'] = 'Treatment session completed successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/sessions/' . $id);
    }

    /**
     * Display prescriptions list
     */
    public function prescriptions(): void
    {
        $filters = [
            'patient_id' => $_GET['patient_id'] ?? null,
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'appointment_id' => $_GET['appointment_id'] ?? null,
            'is_active' => $_GET['is_active'] ?? null
        ];
        
        $prescriptions = $this->treatmentService->getAllPrescriptions($filters);
        require APP_PATH . '/Views/treatments/prescriptions/index.php';
    }

    /**
     * Display create prescription form
     */
    public function createPrescription(): void
    {
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        $appointments = $this->treatmentService->getAvailableAppointments();
        require APP_PATH . '/Views/treatments/prescriptions/create.php';
    }

    /**
     * Store new prescription
     */
    public function storePrescription(): void
    {
        $data = $_POST;
        
        try {
            $prescriptionId = $this->treatmentService->createPrescription($data);
            
            $this->auditService->log('create', 'prescription', $prescriptionId, 'Prescription created');
            
            $_SESSION['success'] = 'Prescription created successfully';
            header('Location: /treatments/prescriptions/' . $prescriptionId);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/prescriptions/create');
        }
    }

    /**
     * Display prescription details
     */
    public function showPrescription(int $id): void
    {
        $prescription = $this->treatmentService->getPrescription($id);
        require APP_PATH . '/Views/treatments/prescriptions/show.php';
    }

    /**
     * Display edit prescription form
     */
    public function editPrescription(int $id): void
    {
        $prescription = $this->treatmentService->getPrescription($id);
        $patients = $this->treatmentService->getActivePatients();
        $doctors = $this->treatmentService->getActiveDoctors();
        $appointments = $this->treatmentService->getAvailableAppointments();
        require APP_PATH . '/Views/treatments/prescriptions/edit.php';
    }

    /**
     * Update prescription
     */
    public function updatePrescription(int $id): void
    {
        $data = $_POST;
        
        try {
            $oldPrescription = $this->treatmentService->getPrescription($id);
            $this->treatmentService->updatePrescription($id, $data);
            
            $this->auditService->log('update', 'prescription', $id, 'Prescription updated',
                (array)$oldPrescription, $data);
            
            $_SESSION['success'] = 'Prescription updated successfully';
            header('Location: /treatments/prescriptions/' . $id);
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /treatments/prescriptions/' . $id . '/edit');
        }
    }

    /**
     * Delete prescription
     */
    public function deletePrescription(int $id): void
    {
        try {
            $this->treatmentService->deletePrescription($id);
            
            $this->auditService->log('delete', 'prescription', $id, 'Prescription deleted');
            
            $_SESSION['success'] = 'Prescription deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /treatments/prescriptions');
    }

    /**
     * Get treatments by category (AJAX)
     */
    public function getTreatmentsByCategory(): void
    {
        $categoryId = $_GET['category_id'] ?? 0;
        $treatments = $this->treatmentService->getTreatmentsByCategory($categoryId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'treatments' => $treatments]);
    }

    /**
     * Get plan progress (AJAX)
     */
    public function getPlanProgress(int $planId): void
    {
        $progress = $this->treatmentService->getPlanProgress($planId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'progress' => $progress]);
    }
}
