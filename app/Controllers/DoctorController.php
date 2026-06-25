<?php
/**
 * Doctor Controller
 * 
 * Handles doctor-related HTTP requests
 */

namespace App\Controllers;

use App\Services\DoctorService;
use App\Services\AuditService;
use App\Helpers\Auth;

class DoctorController extends Controller
{
    private DoctorService $doctorService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->doctorService = new DoctorService();
        $this->auditService = new AuditService();
    }

    /**
     * Display doctors list
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => $_GET['branch_id'] ?? null,
            'specialization' => $_GET['specialization'] ?? null,
            'is_available' => $_GET['is_available'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $doctors = $this->doctorService->getAllDoctors($filters);
        $branches = $this->doctorService->getBranches();

        require APP_PATH . '/Views/staff/doctors/index.php';
    }

    /**
     * Display create doctor form
     */
    public function create(): void
    {
        $branches = $this->doctorService->getBranches();

        require APP_PATH . '/Views/staff/doctors/create.php';
    }

    /**
     * Store new doctor
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $doctorId = $this->doctorService->createDoctor($data);
            
            $this->auditService->log('create', 'doctor', $doctorId, 'Doctor created');
            
            $_SESSION['success'] = 'Doctor created successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/doctors');
    }

    /**
     * Display doctor details
     */
    public function show(int $id): void
    {
        $doctor = $this->doctorService->getDoctorWithUser($id);
        
        if (!$doctor) {
            $_SESSION['error'] = 'Doctor not found';
            header('Location: /staff/doctors');
            return;
        }

        require APP_PATH . '/Views/staff/doctors/show.php';
    }

    /**
     * Display edit doctor form
     */
    public function edit(int $id): void
    {
        $doctor = $this->doctorService->getDoctorWithUser($id);
        
        if (!$doctor) {
            $_SESSION['error'] = 'Doctor not found';
            header('Location: /staff/doctors');
            return;
        }

        $branches = $this->doctorService->getBranches();

        require APP_PATH . '/Views/staff/doctors/edit.php';
    }

    /**
     * Update doctor
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->doctorService->updateDoctor($id, $data);
            
            $this->auditService->log('update', 'doctor', $id, 'Doctor updated');
            
            $_SESSION['success'] = 'Doctor updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/doctors/' . $id);
    }

    /**
     * Delete doctor
     */
    public function delete(int $id): void
    {
        try {
            $this->doctorService->deleteDoctor($id);
            
            $this->auditService->log('delete', 'doctor', $id, 'Doctor deleted');
            
            $_SESSION['success'] = 'Doctor deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/doctors');
    }

    /**
     * Update doctor availability
     */
    public function updateAvailability(int $id): void
    {
        $isAvailable = isset($_POST['is_available']) ? (bool)$_POST['is_available'] : false;
        
        try {
            $this->doctorService->updateAvailability($id, $isAvailable);
            
            $this->auditService->log('update', 'doctor', $id, 'Doctor availability updated');
            
            $_SESSION['success'] = 'Doctor availability updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/doctors');
    }

    /**
     * Get doctor statistics
     */
    public function getStatistics(int $id): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        
        try {
            $statistics = $this->doctorService->getDoctorStatistics($id, $fromDate, $toDate);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'statistics' => $statistics]);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
