<?php
/**
 * Assistant Controller
 * 
 * Handles assistant-related HTTP requests
 */

namespace App\Controllers;

use App\Services\AssistantService;
use App\Services\AuditService;

class AssistantController extends Controller
{
    private AssistantService $assistantService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->assistantService = new AssistantService();
        $this->auditService = new AuditService();
    }

    /**
     * Display assistants list
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => $_GET['branch_id'] ?? null,
            'specialization' => $_GET['specialization'] ?? null,
            'is_available' => $_GET['is_available'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $assistants = $this->assistantService->getAllAssistants($filters);
        $branches = $this->assistantService->getBranches();

        require APP_PATH . '/Views/staff/assistants/index.php';
    }

    /**
     * Display create assistant form
     */
    public function create(): void
    {
        $branches = $this->assistantService->getBranches();

        require APP_PATH . '/Views/staff/assistants/create.php';
    }

    /**
     * Store new assistant
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $assistantId = $this->assistantService->createAssistant($data);
            
            $this->auditService->log('create', 'assistant', $assistantId, 'Assistant created');
            
            $_SESSION['success'] = 'Assistant created successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/assistants');
    }

    /**
     * Display assistant details
     */
    public function show(int $id): void
    {
        $assistant = $this->assistantService->getAssistantWithUser($id);
        
        if (!$assistant) {
            $_SESSION['error'] = 'Assistant not found';
            header('Location: /staff/assistants');
            return;
        }

        require APP_PATH . '/Views/staff/assistants/show.php';
    }

    /**
     * Display edit assistant form
     */
    public function edit(int $id): void
    {
        $assistant = $this->assistantService->getAssistantWithUser($id);
        
        if (!$assistant) {
            $_SESSION['error'] = 'Assistant not found';
            header('Location: /staff/assistants');
            return;
        }

        $branches = $this->assistantService->getBranches();

        require APP_PATH . '/Views/staff/assistants/edit.php';
    }

    /**
     * Update assistant
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->assistantService->updateAssistant($id, $data);
            
            $this->auditService->log('update', 'assistant', $id, 'Assistant updated');
            
            $_SESSION['success'] = 'Assistant updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/assistants/' . $id);
    }

    /**
     * Delete assistant
     */
    public function delete(int $id): void
    {
        try {
            $this->assistantService->deleteAssistant($id);
            
            $this->auditService->log('delete', 'assistant', $id, 'Assistant deleted');
            
            $_SESSION['success'] = 'Assistant deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/assistants');
    }

    /**
     * Update assistant availability
     */
    public function updateAvailability(int $id): void
    {
        $isAvailable = isset($_POST['is_available']) ? (bool)$_POST['is_available'] : false;
        
        try {
            $this->assistantService->updateAvailability($id, $isAvailable);
            
            $this->auditService->log('update', 'assistant', $id, 'Assistant availability updated');
            
            $_SESSION['success'] = 'Assistant availability updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/assistants');
    }
}
