<?php
/**
 * Appointment Controller
 * 
 * Handles appointment management operations
 */

namespace App\Controllers;

use App\Services\AppointmentService;
use App\Helpers\Request;
use App\Helpers\Response;
use App\Helpers\Auth;

class AppointmentController extends Controller
{
    private AppointmentService $appointmentService;

    public function __construct()
    {
        $this->appointmentService = new AppointmentService();
    }

    /**
     * Display appointments list
     *
     * @return void
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => Auth::user()->branch_id,
            'doctor_id' => $this->input('doctor_id'),
            'patient_id' => $this->input('patient_id'),
            'status_id' => $this->input('status_id')
        ];

        $appointments = $this->appointmentService->getAllAppointments($filters);

        $this->view('appointments.index', [
            'appointments' => $appointments,
            'filters' => $filters
        ]);
    }

    /**
     * Display calendar view
     *
     * @return void
     */
    public function calendar(): void
    {
        $startDate = $this->input('start_date', date('Y-m-01'));
        $endDate = $this->input('end_date', date('Y-m-t'));
        $doctorId = $this->input('doctor_id');

        $appointments = $this->appointmentService->getAppointmentsForCalendar(
            $startDate,
            $endDate,
            $doctorId,
            Auth::user()->branch_id
        );

        $this->view('appointments.calendar', [
            'appointments' => $appointments,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'doctor_id' => $doctorId
        ]);
    }

    /**
     * Display day view
     *
     * @return void
     */
    public function dayView(): void
    {
        $date = $this->input('date', date('Y-m-d'));
        $doctorId = $this->input('doctor_id');

        $appointments = $this->appointmentService->getAppointmentsForCalendar(
            $date,
            $date,
            $doctorId,
            Auth::user()->branch_id
        );

        $this->view('appointments.day', [
            'appointments' => $appointments,
            'date' => $date,
            'doctor_id' => $doctorId
        ]);
    }

    /**
     * Display week view
     *
     * @return void
     */
    public function weekView(): void
    {
        $date = $this->input('date', date('Y-m-d'));
        $doctorId = $this->input('doctor_id');

        // Calculate week start and end
        $weekStart = date('Y-m-d', strtotime('monday this week', strtotime($date)));
        $weekEnd = date('Y-m-d', strtotime('sunday this week', strtotime($date)));

        $appointments = $this->appointmentService->getAppointmentsForCalendar(
            $weekStart,
            $weekEnd,
            $doctorId,
            Auth::user()->branch_id
        );

        $this->view('appointments.week', [
            'appointments' => $appointments,
            'week_start' => $weekStart,
            'week_end' => $weekEnd,
            'doctor_id' => $doctorId
        ]);
    }

    /**
     * Display create appointment form
     *
     * @return void
     */
    public function create(): void
    {
        $this->view('appointments.create');
    }

    /**
     * Store new appointment
     *
     * @return void
     */
    public function store(): void
    {
        if (!$this->isPost()) {
            Response::redirect('/appointments');
        }

        try {
            $data = [
                'branch_id' => Auth::user()->branch_id,
                'patient_id' => $this->input('patient_id'),
                'doctor_id' => $this->input('doctor_id'),
                'assistant_id' => $this->input('assistant_id'),
                'appointment_date' => $this->input('appointment_date'),
                'start_time' => $this->input('start_time'),
                'duration' => $this->input('duration'),
                'appointment_type' => $this->input('appointment_type'),
                'reason' => $this->input('reason'),
                'notes' => $this->input('notes')
            ];

            $appointment = $this->appointmentService->createAppointment($data);

            $this->setFlash('success', 'Appointment created successfully');
            Response::redirect('/appointments/' . $appointment->appointment_id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display appointment details
     *
     * @param int $id
     * @return void
     */
    public function show(int $id): void
    {
        $appointment = $this->appointmentService->getAppointment($id);

        if (!$appointment) {
            $this->abort(404, 'Appointment not found');
        }

        $this->view('appointments.show', ['appointment' => $appointment]);
    }

    /**
     * Display edit appointment form
     *
     * @param int $id
     * @return void
     */
    public function edit(int $id): void
    {
        $appointment = $this->appointmentService->getAppointment($id);

        if (!$appointment) {
            $this->abort(404, 'Appointment not found');
        }

        $this->view('appointments.edit', ['appointment' => $appointment]);
    }

    /**
     * Update appointment
     *
     * @param int $id
     * @return void
     */
    public function update(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/appointments/' . $id);
        }

        try {
            $data = [
                'doctor_id' => $this->input('doctor_id'),
                'assistant_id' => $this->input('assistant_id'),
                'appointment_date' => $this->input('appointment_date'),
                'start_time' => $this->input('start_time'),
                'duration' => $this->input('duration'),
                'appointment_type' => $this->input('appointment_type'),
                'reason' => $this->input('reason'),
                'notes' => $this->input('notes')
            ];

            $this->appointmentService->updateAppointment($id, $data);

            $this->setFlash('success', 'Appointment updated successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Reschedule appointment
     *
     * @param int $id
     * @return void
     */
    public function reschedule(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/appointments/' . $id);
        }

        try {
            $newDate = $this->input('appointment_date');
            $newStartTime = $this->input('start_time');
            $newDuration = $this->input('duration');

            $this->appointmentService->rescheduleAppointment($id, $newDate, $newStartTime, $newDuration);

            $this->setFlash('success', 'Appointment rescheduled successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Cancel appointment
     *
     * @param int $id
     * @return void
     */
    public function cancel(int $id): void
    {
        try {
            $reason = $this->input('cancellation_reason', '');
            $this->appointmentService->cancelAppointment($id, $reason);

            $this->setFlash('success', 'Appointment cancelled successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Check in patient
     *
     * @param int $id
     * @return void
     */
    public function checkIn(int $id): void
    {
        try {
            $this->appointmentService->checkIn($id);

            $this->setFlash('success', 'Patient checked in successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Check out patient
     *
     * @param int $id
     * @return void
     */
    public function checkOut(int $id): void
    {
        try {
            $this->appointmentService->checkOut($id);

            $this->setFlash('success', 'Patient checked out successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Mark as no-show
     *
     * @param int $id
     * @return void
     */
    public function markNoShow(int $id): void
    {
        try {
            $this->appointmentService->markNoShow($id);

            $this->setFlash('success', 'Appointment marked as no-show');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Create follow-up appointment
     *
     * @param int $id
     * @return void
     */
    public function createFollowUp(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/appointments/' . $id);
        }

        try {
            $followUpDate = $this->input('follow_up_date');
            $startTime = $this->input('start_time');
            $duration = $this->input('duration', 30);

            $appointment = $this->appointmentService->createFollowUp($id, $followUpDate, $startTime, $duration);

            $this->setFlash('success', 'Follow-up appointment created successfully');
            Response::redirect('/appointments/' . $appointment->appointment_id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Get available slots (AJAX)
     *
     * @return void
     */
    public function getAvailableSlots(): void
    {
        if (!$this->isAjax()) {
            $this->abort(403);
        }

        $doctorId = $this->input('doctor_id');
        $branchId = Auth::user()->branch_id;
        $date = $this->input('date');
        $duration = $this->input('duration', 30);

        try {
            $slots = $this->appointmentService->getAvailableSlots($doctorId, $branchId, $date, $duration);

            $this->json([
                'success' => true,
                'slots' => $slots
            ]);

        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Send reminder
     *
     * @param int $id
     * @return void
     */
    public function sendReminder(int $id): void
    {
        try {
            $this->appointmentService->sendReminder($id);

            $this->setFlash('success', 'Reminder sent successfully');
            Response::redirect('/appointments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Delete appointment
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        try {
            $this->appointmentService->deleteAppointment($id);

            $this->setFlash('success', 'Appointment deleted successfully');
            Response::redirect('/appointments');

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }
}
