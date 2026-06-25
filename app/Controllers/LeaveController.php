<?php
/**
 * Leave Controller
 * 
 * Handles leave-related HTTP requests
 */

namespace App\Controllers;

use App\Services\LeaveService;
use App\Services\AuditService;
use App\Helpers\Auth;

class LeaveController extends Controller
{
    private LeaveService $leaveService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->leaveService = new LeaveService();
        $this->auditService = new AuditService();
    }

    /**
     * Display leaves list
     */
    public function index(): void
    {
        $filters = [
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'leave_type' => $_GET['leave_type'] ?? null
        ];

        $leaves = $this->leaveService->getAllLeaves($filters);
        $doctors = $this->leaveService->getDoctors();

        require APP_PATH . '/Views/staff/leaves/index.php';
    }

    /**
     * Display create leave form
     */
    public function create(): void
    {
        $doctors = $this->leaveService->getDoctors();

        require APP_PATH . '/Views/staff/leaves/create.php';
    }

    /**
     * Store new leave
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $leaveId = $this->leaveService->createLeave($data);
            
            $this->auditService->log('create', 'leave', $leaveId, 'Leave request created');
            
            $_SESSION['success'] = 'Leave request created successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/leaves');
    }

    /**
     * Display leave details
     */
    public function show(int $id): void
    {
        $leave = $this->leaveService->getLeaveWithDetails($id);
        
        if (!$leave) {
            $_SESSION['error'] = 'Leave not found';
            header('Location: /staff/leaves');
            return;
        }

        require APP_PATH . '/Views/staff/leaves/show.php';
    }

    /**
     * Display edit leave form
     */
    public function edit(int $id): void
    {
        $leave = $this->leaveService->getLeaveWithDetails($id);
        
        if (!$leave) {
            $_SESSION['error'] = 'Leave not found';
            header('Location: /staff/leaves');
            return;
        }

        $doctors = $this->leaveService->getDoctors();

        require APP_PATH . '/Views/staff/leaves/edit.php';
    }

    /**
     * Update leave
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->leaveService->updateLeave($id, $data);
            
            $this->auditService->log('update', 'leave', $id, 'Leave request updated');
            
            $_SESSION['success'] = 'Leave request updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/leaves/' . $id);
    }

    /**
     * Delete leave
     */
    public function delete(int $id): void
    {
        try {
            $this->leaveService->deleteLeave($id);
            
            $this->auditService->log('delete', 'leave', $id, 'Leave request deleted');
            
            $_SESSION['success'] = 'Leave request deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/leaves');
    }

    /**
     * Approve leave
     */
    public function approve(int $id): void
    {
        try {
            $approvedBy = Auth::id();
            $this->leaveService->approveLeave($id, $approvedBy);
            
            $this->auditService->log('approve', 'leave', $id, 'Leave approved');
            
            $_SESSION['success'] = 'Leave approved successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/leaves');
    }

    /**
     * Reject leave
     */
    public function reject(int $id): void
    {
        $reason = $_POST['rejection_reason'] ?? 'No reason provided';
        
        try {
            $approvedBy = Auth::id();
            $this->leaveService->rejectLeave($id, $approvedBy, $reason);
            
            $this->auditService->log('reject', 'leave', $id, 'Leave rejected');
            
            $_SESSION['success'] = 'Leave rejected successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/leaves');
    }
}
