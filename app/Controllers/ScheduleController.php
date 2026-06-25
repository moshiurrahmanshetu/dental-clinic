<?php
/**
 * Schedule Controller
 * 
 * Handles schedule-related HTTP requests
 */

namespace App\Controllers;

use App\Services\ScheduleService;
use App\Services\AuditService;

class ScheduleController extends Controller
{
    private ScheduleService $scheduleService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->scheduleService = new ScheduleService();
        $this->auditService = new AuditService();
    }

    /**
     * Display schedules list
     */
    public function index(): void
    {
        $filters = [
            'doctor_id' => $_GET['doctor_id'] ?? null,
            'branch_id' => $_GET['branch_id'] ?? null,
            'day_of_week' => $_GET['day_of_week'] ?? null
        ];

        $schedules = $this->scheduleService->getAllSchedules($filters);
        $doctors = $this->scheduleService->getDoctors();
        $branches = $this->scheduleService->getBranches();

        require APP_PATH . '/Views/staff/schedules/index.php';
    }

    /**
     * Display create schedule form
     */
    public function create(): void
    {
        $doctors = $this->scheduleService->getDoctors();
        $branches = $this->scheduleService->getBranches();

        require APP_PATH . '/Views/staff/schedules/create.php';
    }

    /**
     * Store new schedule
     */
    public function store(): void
    {
        $data = $_POST;
        
        try {
            $scheduleId = $this->scheduleService->createSchedule($data);
            
            $this->auditService->log('create', 'schedule', $scheduleId, 'Schedule created');
            
            $_SESSION['success'] = 'Schedule created successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/schedules');
    }

    /**
     * Display schedule details
     */
    public function show(int $id): void
    {
        $schedule = $this->scheduleService->getScheduleWithDetails($id);
        
        if (!$schedule) {
            $_SESSION['error'] = 'Schedule not found';
            header('Location: /staff/schedules');
            return;
        }

        require APP_PATH . '/Views/staff/schedules/show.php';
    }

    /**
     * Display edit schedule form
     */
    public function edit(int $id): void
    {
        $schedule = $this->scheduleService->getScheduleWithDetails($id);
        
        if (!$schedule) {
            $_SESSION['error'] = 'Schedule not found';
            header('Location: /staff/schedules');
            return;
        }

        $doctors = $this->scheduleService->getDoctors();
        $branches = $this->scheduleService->getBranches();

        require APP_PATH . '/Views/staff/schedules/edit.php';
    }

    /**
     * Update schedule
     */
    public function update(int $id): void
    {
        $data = $_POST;
        
        try {
            $this->scheduleService->updateSchedule($id, $data);
            
            $this->auditService->log('update', 'schedule', $id, 'Schedule updated');
            
            $_SESSION['success'] = 'Schedule updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/schedules/' . $id);
    }

    /**
     * Delete schedule
     */
    public function delete(int $id): void
    {
        try {
            $this->scheduleService->deleteSchedule($id);
            
            $this->auditService->log('delete', 'schedule', $id, 'Schedule deleted');
            
            $_SESSION['success'] = 'Schedule deleted successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: /staff/schedules');
    }
}
