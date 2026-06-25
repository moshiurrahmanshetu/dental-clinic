<?php
/**
 * Report Model
 * 
 * Handles report data aggregation and generation
 */

namespace App\Models;

class Report extends Model
{
    protected string $table = 'reports';
    protected string $primaryKey = 'report_id';
    protected array $fillable = [
        'report_type',
        'report_name',
        'generated_by',
        'parameters',
        'file_path',
        'status'
    ];

    /**
     * Get user who generated the report
     *
     * @return User|null
     */
    public function user(): ?User
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Get daily revenue report data
     *
     * @param string $date
     * @param int|null $branchId
     * @return array
     */
    public static function getDailyRevenue(string $date, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    COUNT(DISTINCT i.invoice_id) as total_invoices,
                    COALESCE(SUM(i.total_amount), 0) as total_revenue,
                    COALESCE(SUM(i.paid_amount), 0) as collected_amount,
                    COALESCE(SUM(i.total_amount - i.paid_amount), 0) as due_amount,
                    COUNT(DISTINCT CASE WHEN i.status = "paid" THEN i.invoice_id END) as paid_invoices,
                    COUNT(DISTINCT CASE WHEN i.status = "pending" THEN i.invoice_id END) as pending_invoices
                FROM invoices i
                WHERE i.invoice_date = ?';
        
        $params = [$date];
        
        if ($branchId) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $branchId;
        }
        
        return self::query($sql, $params);
    }

    /**
     * Get monthly revenue report data
     *
     * @param string $month
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public static function getMonthlyRevenue(string $month, string $year, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    COUNT(DISTINCT i.invoice_id) as total_invoices,
                    COALESCE(SUM(i.total_amount), 0) as total_revenue,
                    COALESCE(SUM(i.paid_amount), 0) as collected_amount,
                    COALESCE(SUM(i.total_amount - i.paid_amount), 0) as due_amount,
                    COUNT(DISTINCT CASE WHEN i.status = "paid" THEN i.invoice_id END) as paid_invoices,
                    COUNT(DISTINCT CASE WHEN i.status = "pending" THEN i.invoice_id END) as pending_invoices
                FROM invoices i
                WHERE MONTH(i.invoice_date) = ? AND YEAR(i.invoice_date) = ?';
        
        $params = [$month, $year];
        
        if ($branchId) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $branchId;
        }
        
        return self::query($sql, $params);
    }

    /**
     * Get yearly revenue report data
     *
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public static function getYearlyRevenue(string $year, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    COUNT(DISTINCT i.invoice_id) as total_invoices,
                    COALESCE(SUM(i.total_amount), 0) as total_revenue,
                    COALESCE(SUM(i.paid_amount), 0) as collected_amount,
                    COALESCE(SUM(i.total_amount - i.paid_amount), 0) as due_amount,
                    COUNT(DISTINCT CASE WHEN i.status = "paid" THEN i.invoice_id END) as paid_invoices,
                    COUNT(DISTINCT CASE WHEN i.status = "pending" THEN i.invoice_id END) as pending_invoices
                FROM invoices i
                WHERE YEAR(i.invoice_date) = ?';
        
        $params = [$year];
        
        if ($branchId) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $branchId;
        }
        
        return self::query($sql, $params);
    }

    /**
     * Get appointment report data
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @param int|null $doctorId
     * @return array
     */
    public static function getAppointmentReport(string $fromDate, string $toDate, ?int $branchId = null, ?int $doctorId = null): array
    {
        $sql = 'SELECT 
                    COUNT(*) as total_appointments,
                    COUNT(DISTINCT CASE WHEN a.status = "completed" THEN a.appointment_id END) as completed,
                    COUNT(DISTINCT CASE WHEN a.status = "cancelled" THEN a.appointment_id END) as cancelled,
                    COUNT(DISTINCT CASE WHEN a.status = "no_show" THEN a.appointment_id END) as no_show,
                    COUNT(DISTINCT CASE WHEN a.status = "scheduled" THEN a.appointment_id END) as scheduled
                FROM appointments a
                WHERE a.appointment_date BETWEEN ? AND ?';
        
        $params = [$fromDate, $toDate];
        
        if ($branchId) {
            $sql .= ' AND a.branch_id = ?';
            $params[] = $branchId;
        }
        
        if ($doctorId) {
            $sql .= ' AND a.doctor_id = ?';
            $params[] = $doctorId;
        }
        
        return self::query($sql, $params);
    }

    /**
     * Get patient report data
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public static function getPatientReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    COUNT(DISTINCT p.patient_id) as new_patients,
                    COUNT(DISTINCT a.patient_id) as total_visits,
                    COUNT(DISTINCT CASE WHEN a.status = "completed" THEN a.patient_id END) as returning_patients
                FROM patients p
                LEFT JOIN appointments a ON p.patient_id = a.patient_id 
                    AND a.appointment_date BETWEEN ? AND ?
                WHERE p.created_at BETWEEN ? AND ?';
        
        $params = [$fromDate, $toDate, $fromDate, $toDate];
        
        if ($branchId) {
            $sql .= ' AND p.branch_id = ?';
            $params[] = $branchId;
        }
        
        return self::query($sql, $params);
    }

    /**
     * Get doctor performance report data
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $doctorId
     * @return array
     */
    public static function getDoctorPerformance(string $fromDate, string $toDate, ?int $doctorId = null): array
    {
        $sql = 'SELECT 
                    d.doctor_id,
                    u.first_name,
                    u.last_name,
                    COUNT(DISTINCT a.appointment_id) as total_appointments,
                    COUNT(DISTINCT CASE WHEN a.status = "completed" THEN a.appointment_id END) as completed_appointments,
                    COUNT(DISTINCT ts.session_id) as total_sessions,
                    COALESCE(SUM(ts.actual_cost), 0) as total_revenue
                FROM doctors d
                INNER JOIN users u ON d.user_id = u.user_id
                LEFT JOIN appointments a ON d.doctor_id = a.doctor_id AND a.appointment_date BETWEEN ? AND ?
                LEFT JOIN treatment_sessions ts ON d.doctor_id = ts.doctor_id AND ts.session_date BETWEEN ? AND ?
                WHERE 1=1';
        
        $params = [$fromDate, $toDate, $fromDate, $toDate];
        
        if ($doctorId) {
            $sql .= ' AND d.doctor_id = ?';
            $params[] = $doctorId;
        }
        
        $sql .= ' GROUP BY d.doctor_id, u.first_name, u.last_name';
        
        return self::query($sql, $params);
    }

    /**
     * Get treatment report data
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public static function getTreatmentReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    t.treatment_id,
                    t.treatment_name,
                    t.default_price,
                    COUNT(DISTINCT ts.session_id) as total_sessions,
                    COALESCE(SUM(ts.actual_cost), 0) as total_revenue,
                    COUNT(DISTINCT ts.patient_id) as unique_patients
                FROM treatments t
                LEFT JOIN treatment_sessions ts ON t.treatment_id = ts.treatment_id AND ts.session_date BETWEEN ? AND ?
                WHERE 1=1';
        
        $params = [$fromDate, $toDate];
        
        if ($branchId) {
            $sql .= ' AND ts.branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' GROUP BY t.treatment_id, t.treatment_name, t.default_price';
        
        return self::query($sql, $params);
    }

    /**
     * Get due collection report data
     *
     * @param int|null $branchId
     * @return array
     */
    public static function getDueCollectionReport(?int $branchId = null): array
    {
        $sql = 'SELECT 
                    i.invoice_id,
                    i.invoice_number,
                    i.invoice_date,
                    i.total_amount,
                    i.paid_amount,
                    (i.total_amount - i.paid_amount) as due_amount,
                    p.first_name,
                    p.last_name,
                    i.status
                FROM invoices i
                INNER JOIN patients p ON i.patient_id = p.patient_id
                WHERE i.status = "pending" AND (i.total_amount - i.paid_amount) > 0';
        
        $params = [];
        
        if ($branchId) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' ORDER BY i.invoice_date ASC';
        
        return self::query($sql, $params);
    }

    /**
     * Get expense report data
     *
     * @param string $fromDate
     * @param string $toDate
     * @param int|null $branchId
     * @return array
     */
    public static function getExpenseReport(string $fromDate, string $toDate, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    e.expense_id,
                    e.expense_date,
                    e.expense_type,
                    e.description,
                    e.amount,
                    b.branch_name
                FROM expenses e
                INNER JOIN branches b ON e.branch_id = b.branch_id
                WHERE e.expense_date BETWEEN ? AND ?';
        
        $params = [$fromDate, $toDate];
        
        if ($branchId) {
            $sql .= ' AND e.branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' ORDER BY e.expense_date DESC';
        
        return self::query($sql, $params);
    }

    /**
     * Get revenue by month for chart data
     *
     * @param string $year
     * @param int|null $branchId
     * @return array
     */
    public static function getRevenueByMonth(string $year, ?int $branchId = null): array
    {
        $sql = 'SELECT 
                    MONTH(i.invoice_date) as month,
                    COALESCE(SUM(i.total_amount), 0) as revenue
                FROM invoices i
                WHERE YEAR(i.invoice_date) = ?';
        
        $params = [$year];
        
        if ($branchId) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $branchId;
        }
        
        $sql .= ' GROUP BY MONTH(i.invoice_date) ORDER BY month';
        
        return self::query($sql, $params);
    }

    /**
     * Get revenue by branch for chart data
     *
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public static function getRevenueByBranch(string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    b.branch_name,
                    COALESCE(SUM(i.total_amount), 0) as revenue
                FROM branches b
                LEFT JOIN invoices i ON b.branch_id = i.branch_id 
                    AND i.invoice_date BETWEEN ? AND ?
                GROUP BY b.branch_id, b.branch_name
                ORDER BY revenue DESC';
        
        return self::query($sql, [$fromDate, $toDate]);
    }
}
