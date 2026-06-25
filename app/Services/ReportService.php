<?php
/**
 * Report Service
 * 
 * Handles report generation and business logic
 */

namespace App\Services;

use App\Models\Report;
use App\Models\Branch;
use App\Models\Doctor;

class ReportService extends Service
{
    /**
     * Get daily revenue report
     *
     * @param string $date
     * @param int|null $branchId
     * @return array
     */
    public function getDailyRevenue(string $date, ?int $branchId = null): array
    {
        $this->validateDate($date);
        
        return Report::getDailyRevenue($date, $branchId);
    }

    /**
     * Get monthly revenue report
     *
     * @param string $month
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public function getMonthlyRevenue(string $month, string $year, ?int $branchId = null): array
    {
        $this->validateMonth($month);
        $this->validateYear($year);
        
        return Report::getMonthlyRevenue($month, $year, $branchId);
    }

    /**
     * Get yearly revenue report
     *
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public function getYearlyRevenue(string $year, ?int $branchId = null): array
    {
        $this->validateYear($year);
        
        return Report::getYearlyRevenue($year, $branchId);
    }

    /**
     * Get appointment report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @param int|null $doctorId
     * @return array
     */
    public function getAppointmentReport(string $fromDate, string $toDate, ?int $branchId = null, ?int $doctorId = null): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        if ($doctorId) {
            $this->validateDoctor($doctorId);
        }
        
        return Report::getAppointmentReport($fromDate, $toDate, $branchId, $doctorId);
    }

    /**
     * Get patient report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public function getPatientReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        return Report::getPatientReport($fromDate, $toDate, $branchId);
    }

    /**
     * Get doctor performance report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $doctorId
     * @return array
     */
    public function getDoctorPerformance(string $fromDate, string $toDate, ?int $doctorId = null): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        if ($doctorId) {
            $this->validateDoctor($doctorId);
        }
        
        return Report::getDoctorPerformance($fromDate, $toDate, $doctorId);
    }

    /**
     * Get treatment report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public function getTreatmentReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        return Report::getTreatmentReport($fromDate, $toDate, $branchId);
    }

    /**
     * Get due collection report
     *
     * @param int|null $branchId
     * @return array
     */
    public function getDueCollectionReport(?int $branchId = null): array
    {
        return Report::getDueCollectionReport($branchId);
    }

    /**
     * Get expense report
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public function getExpenseReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        return Report::getExpenseReport($fromDate, $toDate, $branchId);
    }

    /**
     * Get revenue by month for chart
     *
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public function getRevenueByMonth(string $year, ?int $branchId = null): array
    {
        $this->validateYear($year);
        
        return Report::getRevenueByMonth($year, $branchId);
    }

    /**
     * Get revenue by branch for chart
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getRevenueByBranch(string $fromDate, string $toDate): array
    {
        $this->validateDateRange($fromDate, $toDate);
        
        return Report::getRevenueByBranch($fromDate, $toDate);
    }

    /**
     * Get branches for filters
     *
     * @return array
     */
    public function getBranches(): array
    {
        return Branch::all(['status' => 'active'], 'branch_name', 'ASC');
    }

    /**
     * Get doctors for filters
     *
     * @return array
     */
    public function getDoctors(): array
    {
        return Doctor::query(
            'SELECT d.doctor_id, d.first_name, d.last_name 
             FROM doctors d 
             INNER JOIN users u ON d.user_id = u.user_id 
             WHERE d.is_available = true AND u.status = "active"
             ORDER BY d.first_name, d.last_name'
        );
    }

    /**
     * Export report to CSV
     *
     * @param array $data
     * @param string $filename
     * @return string
     */
    public function exportToCSV(array $data, string $filename): string
    {
        $filepath = APP_PATH . '/storage/exports/' . $filename;
        
        $fp = fopen($filepath, 'w');
        
        if (!empty($data)) {
            fputcsv($fp, array_keys((array)$data[0]));
            
            foreach ($data as $row) {
                fputcsv($fp, (array)$row);
            }
        }
        
        fclose($fp);
        
        return $filepath;
    }

    /**
     * Export report to Excel (simplified CSV format)
     *
     * @param array $data
     * @param string $filename
     * @return string
     */
    public function exportToExcel(array $data, string $filename): string
    {
        return $this->exportToCSV($data, $filename);
    }

    /**
     * Save report record
     *
     * @param string $reportType
     * @param string $reportName
     * @param int $generatedBy
     * @param array $parameters
     * @param string $filePath
     * @return int
     */
    public function saveReportRecord(string $reportType, string $reportName, int $generatedBy, array $parameters, string $filePath): int
    {
        return Report::create([
            'report_type' => $reportType,
            'report_name' => $reportName,
            'generated_by' => $generatedBy,
            'parameters' => json_encode($parameters),
            'file_path' => $filePath,
            'status' => 'completed'
        ]);
    }

    // ==================== VALIDATION METHODS ====================

    /**
     * Validate date format
     *
     * @param string $date
     * @return void
     * @throws \Exception
     */
    private function validateDate(string $date): void
    {
        if (empty($date)) {
            throw new \Exception('Date is required');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new \Exception('Invalid date format. Use YYYY-MM-DD');
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            throw new \Exception('Invalid date');
        }
    }

    /**
     * Validate month
     *
     * @param string $month
     * @return void
     * @throws \Exception
     */
    private function validateMonth(string $month): void
    {
        if (empty($month)) {
            throw new \Exception('Month is required');
        }

        $monthNum = intval($month);
        if ($monthNum < 1 || $monthNum > 12) {
            throw new \Exception('Invalid month. Must be between 1 and 12');
        }
    }

    /**
     * Validate year
     *
     * @param string $year
     * @return void
     * @throws \Exception
     */
    private function validateYear(string $year): void
    {
        if (empty($year)) {
            throw new \Exception('Year is required');
        }

        $yearNum = intval($year);
        if ($yearNum < 2000 || $yearNum > 2100) {
            throw new \Exception('Invalid year. Must be between 2000 and 2100');
        }
    }

    /**
     * Validate date range
     *
     * @param string $fromDate
     * @param string $toDate
     * @return void
     * @throws \Exception
     */
    private function validateDateRange(string $fromDate, string $toDate): void
    {
        $this->validateDate($fromDate);
        $this->validateDate($toDate);

        $fromTimestamp = strtotime($fromDate);
        $toTimestamp = strtotime($toDate);

        if ($fromTimestamp > $toTimestamp) {
            throw new \Exception('From date must be before or equal to to date');
        }
    }

    /**
     * Validate doctor exists
     *
     * @param int $doctorId
     * @return void
     * @throws \Exception
     */
    private function validateDoctor(int $doctorId): void
    {
        $doctor = Doctor::find($doctorId);
        
        if (!$doctor) {
            throw new \Exception('Doctor not found');
        }
    }
}
