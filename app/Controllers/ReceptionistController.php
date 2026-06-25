<?php
/**
 * Receptionist Controller
 * 
 * Handles receptionist-related HTTP requests
 */

namespace App\Controllers;

use App\Services\ReceptionistService;
use App\Services\AuditService;

class ReceptionistController extends Controller
{
    private ReceptionistService $receptionistService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->receptionistService = new ReceptionistService();
        $this->auditService = new AuditService();
    }

    /**
     * Display receptionists list
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => $_GET['branch_id'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $receptionists = $this->receptionistService->getAllReceptionists($filters);
        $branches = $this->receptionistService->getBranches();

        require APP_PATH . '/Views/staff/receptionists/index.php';
    }

    /**
     * Display create receptionist form
     */
    public function create(): void
    {
        $branches = $this->receptionistService->getBranches();

        require APP_PATH . '/Views/staff/receptionists/create.php';
    }

    /**
     * Store new receptionist
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $receptionistId = $this->receptionistService->createReceptionist($data);
            
            $this->auditService->log('create', 'receptionist', $receptionistId, 'Receptionist created');
            
            $_SESSION['success'] = 'Receptionist created successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/receptionists');
    }

    /**
     * Display receptionist details
     */
    public function show(int $id): void
    {
        $receptionist = $this->receptionistService->getReceptionistWithUser($id);
        
        if (!$receptionist) {
            $_SESSION['error'] = 'Receptionist not found';
            header('Location: /staff/receptionists');
            return;
        }

        require APP_PATH . '/Views/staff/receptionists/show.php';
    }

    /**
     * Display edit receptionist form
     */
    public function edit(int $id): void
    {
        $receptionist = $this->receptionistService->getReceptionistWithUser($id);
        
        if (!$receptionist) {
            $_SESSION['error'] = 'Receptionist not found';
            header('Location: /staff/receptionists');
            return;
        }

        $branches = $this->receptionistService->getBranches();

        require APP_PATH . '/Views/staff/receptionists/edit.php';
    }

    /**
     * Update receptionist
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->receptionistService->updateReceptionist($id, $data);
            
            $this->auditService->log('update', 'receptionist', $id, 'Receptionist updated');
            
            $_SESSION['success'] = 'Receptionist updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/receptionists/' . $id);
    }

    /**
     * Delete receptionist
     */
    public function delete(int $id): void
    {
        try {
            $this->receptionistService->deleteReceptionist($id);
            
            $this->auditService->log('delete', 'receptionist', $id, 'Receptionist deleted');
            
            $_SESSION['success'] = 'Receptionist deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/receptionists');
    }
}
