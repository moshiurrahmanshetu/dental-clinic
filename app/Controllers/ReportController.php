<?php
/**
 * Report Controller
 * 
 * Handles report-related HTTP requests
 */

namespace App\Controllers;

use App\Services\ReportService;
use App\Services\AuditService;
use App\Helpers\Auth;

class ReportController extends Controller
{
    private ReportService $reportService;
    private AuditService $auditService;

    public function __construct()
    {
        $this->reportService = new ReportService();
        $this->auditService = new AuditService();
    }

    /**
     * Display reports index
     */
    public function index(): void
    {
        $branches = $this->reportService->getBranches();
        $doctors = $this->reportService->getDoctors();

        require APP_PATH . '/Views/reports/index.php';
    }

    /**
     * Generate daily revenue report
     */
    public function dailyRevenue(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getDailyRevenue($date, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/daily-revenue.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate monthly revenue report
     */
    public function monthlyRevenue(): void
    {
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getMonthlyRevenue($month, $year, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/monthly-revenue.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate yearly revenue report
     */
    public function yearlyRevenue(): void
    {
        $year = $_GET['year'] ?? date('Y');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getYearlyRevenue($year, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/yearly-revenue.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate appointment report
     */
    public function appointments(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $branchId = $_GET['branch_id'] ?? null;
        $doctorId = $_GET['doctor_id'] ?? null;

        try {
            $data = $this->reportService->getAppointmentReport($fromDate, $toDate, $branchId, $doctorId);
            $branches = $this->reportService->getBranches();
            $doctors = $this->reportService->getDoctors();

            require APP_PATH . '/Views/reports/appointments.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate patient report
     */
    public function patients(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getPatientReport($fromDate, $toDate, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/patients.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate doctor performance report
     */
    public function doctorPerformance(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $doctorId = $_GET['doctor_id'] ?? null;

        try {
            $data = $this->reportService->getDoctorPerformance($fromDate, $toDate, $doctorId);
            $doctors = $this->reportService->getDoctors();

            require APP_PATH . '/Views/reports/doctor-performance.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate treatment report
     */
    public function treatments(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getTreatmentReport($fromDate, $toDate, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/treatments.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate due collection report
     */
    public function dueCollection(): void
    {
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getDueCollectionReport($branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/due-collection.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Generate expense report
     */
    public function expenses(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getExpenseReport($fromDate, $toDate, $branchId);
            $branches = $this->reportService->getBranches();

            require APP_PATH . '/Views/reports/expenses.php';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Export report to CSV
     */
    public function exportCSV(): void
    {
        $reportType = $_GET['report_type'] ?? '';
        $filename = $reportType . '_' . date('Y-m-d_H-i-s') . '.csv';

        try {
            $data = $this->getReportData($reportType);
            $filepath = $this->reportService->exportToCSV($data, $filename);

            $this->auditService->log('export', 'report', 0, "Exported $reportType to CSV");

            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Export report to Excel
     */
    public function exportExcel(): void
    {
        $reportType = $_GET['report_type'] ?? '';
        $filename = $reportType . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        try {
            $data = $this->getReportData($reportType);
            $filepath = $this->reportService->exportToExcel($data, $filename);

            $this->auditService->log('export', 'report', 0, "Exported $reportType to Excel");

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /reports');
        }
    }

    /**
     * Get chart data for revenue by month
     */
    public function revenueByMonth(): void
    {
        $year = $_GET['year'] ?? date('Y');
        $branchId = $_GET['branch_id'] ?? null;

        try {
            $data = $this->reportService->getRevenueByMonth($year, $branchId);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get chart data for revenue by branch
     */
    public function revenueByBranch(): void
    {
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');

        try {
            $data = $this->reportService->getRevenueByBranch($fromDate, $toDate);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Get report data based on type
     *
     * @param string $reportType
     * @return array
     * @throws \Exception
     */
    private function getReportData(string $reportType): array
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $fromDate = $_GET['from_date'] ?? date('Y-m-01');
        $toDate = $_GET['to_date'] ?? date('Y-m-t');
        $branchId = $_GET['branch_id'] ?? null;
        $doctorId = $_GET['doctor_id'] ?? null;

        switch ($reportType) {
            case 'daily_revenue':
                return $this->reportService->getDailyRevenue($date, $branchId);
            case 'monthly_revenue':
                return $this->reportService->getMonthlyRevenue($month, $year, $branchId);
            case 'yearly_revenue':
                return $this->reportService->getYearlyRevenue($year, $branchId);
            case 'appointments':
                return $this->reportService->getAppointmentReport($fromDate, $toDate, $branchId, $doctorId);
            case 'patients':
                return $this->reportService->getPatientReport($fromDate, $toDate, $branchId);
            case 'doctor_performance':
                return $this->reportService->getDoctorPerformance($fromDate, $toDate, $doctorId);
            case 'treatments':
                return $this->reportService->getTreatmentReport($fromDate, $toDate, $branchId);
            case 'due_collection':
                return $this->reportService->getDueCollectionReport($branchId);
            case 'expenses':
                return $this->reportService->getExpenseReport($fromDate, $toDate, $branchId);
            default:
                throw new \Exception('Invalid report type');
        }
    }
}
