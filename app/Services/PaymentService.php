<?php
/**
 * Payment Service
 * 
 * Handles payment business logic
 */

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Helpers\Auth;
use App\Services\AuditService;

class PaymentService extends Service
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Get all payments
     *
     * @param array $filters
     * @return array
     */
    public function getAllPayments(array $filters = []): array
    {
        $sql = 'SELECT p.*, i.invoice_number, i.invoice_date, 
                       pt.first_name, pt.last_name, pm.method_name
                FROM payments p 
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id 
                LEFT JOIN patients pt ON i.patient_id = pt.patient_id 
                LEFT JOIN payment_methods pm ON p.payment_method_id = pm.method_id 
                WHERE 1=1';
        
        $params = [];
        
        if (isset($filters['branch_id'])) {
            $sql .= ' AND p.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (isset($filters['invoice_id'])) {
            $sql .= ' AND p.invoice_id = ?';
            $params[] = $filters['invoice_id'];
        }
        
        if (isset($filters['payment_method_id'])) {
            $sql .= ' AND p.payment_method_id = ?';
            $params[] = $filters['payment_method_id'];
        }
        
        if (isset($filters['from_date'])) {
            $sql .= ' AND p.payment_date >= ?';
            $params[] = $filters['from_date'];
        }
        
        if (isset($filters['to_date'])) {
            $sql .= ' AND p.payment_date <= ?';
            $params[] = $filters['to_date'];
        }
        
        $sql .= ' ORDER BY p.payment_date DESC, p.payment_id DESC';
        
        $stmt = Payment::db()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    /**
     * Get payment by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getPayment(int $id): ?object
    {
        $sql = 'SELECT p.*, i.invoice_number, i.total_amount, i.balance_amount,
                       pt.first_name, pt.last_name, pt.patient_number,
                       pm.method_name, pm.method_slug
                FROM payments p 
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id 
                LEFT JOIN patients pt ON i.patient_id = pt.patient_id 
                LEFT JOIN payment_methods pm ON p.payment_method_id = pm.method_id 
                WHERE p.payment_id = ?';
        
        $stmt = Payment::db()->prepare($sql);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }

    /**
     * Create payment
     *
     * @param array $data
     * @return object
     * @throws \Exception
     */
    public function createPayment(array $data): object
    {
        // Validate required fields
        $this->validate($data, [
            'invoice_id' => 'required',
            'payment_method_id' => 'required',
            'amount' => 'required|numeric|min:0.01'
        ]);

        // Generate payment number
        $data['payment_number'] = $this->generatePaymentNumber();
        $data['transaction_id'] = $this->generateTransactionId();
        
        // Create payment
        $paymentId = Payment::create($data);
        $payment = Payment::find($paymentId);

        // Audit trail
        $this->auditService->log(
            'create',
            'payment',
            $paymentId,
            'Payment received: ' . $payment->payment_number,
            null,
            $data
        );

        return $payment;
    }

    /**
     * Update payment
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function updatePayment(int $id, array $data): bool
    {
        $payment = Payment::find($id);
        
        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        $oldValues = (array) $payment;
        $result = Payment::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'update',
                'payment',
                $id,
                'Payment updated',
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Delete payment
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function deletePayment(int $id): bool
    {
        $payment = Payment::find($id);
        
        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        $oldValues = (array) $payment;
        $result = Payment::delete($id);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'delete',
                'payment',
                $id,
                'Payment deleted',
                $oldValues,
                null
            );
        }

        return $result;
    }

    /**
     * Generate payment number
     *
     * @return string
     */
    private function generatePaymentNumber(): string
    {
        $date = date('Ymd');
        $prefix = 'PAY-' . $date . '-';
        
        $sql = 'SELECT COUNT(*) as count FROM payments 
                WHERE payment_number LIKE ?';
        
        $stmt = Payment::db()->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $result = $stmt->fetch();
        
        $sequence = str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $sequence;
    }

    /**
     * Generate transaction ID
     *
     * @return string
     */
    private function generateTransactionId(): string
    {
        return 'TXN-' . strtoupper(uniqid());
    }

    /**
     * Process payment refund
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function processPaymentRefund(int $id, array $data): bool
    {
        $payment = Payment::find($id);
        
        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        if ($payment->amount < $data['refund_amount']) {
            throw new \Exception('Refund amount cannot exceed payment amount');
        }

        if ($payment->status === 'refunded') {
            throw new \Exception('Payment already refunded');
        }

        $oldValues = (array) $payment;
        
        $updateData = [
            'status' => 'refunded',
            'refund_amount' => $data['refund_amount'],
            'refund_reason' => $data['refund_reason']
        ];

        $result = Payment::update($id, $updateData);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'refund',
                'payment',
                $id,
                'Payment refund: ' . $data['refund_reason'],
                $oldValues,
                $updateData
            );
        }

        return $result;
    }

    /**
     * Get payment methods
     *
     * @return array
     */
    public function getPaymentMethods(): array
    {
        return PaymentMethod::all(['is_active' => true], 'sort_order', 'ASC');
    }

    /**
     * Get payment statistics
     *
     * @param int $branchId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getPaymentStatistics(int $branchId, string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    COUNT(*) as total_payments,
                    SUM(amount) as total_amount,
                    SUM(CASE WHEN status = "completed" THEN amount ELSE 0 END) as completed_amount,
                    SUM(CASE WHEN status = "refunded" THEN amount ELSE 0 END) as refunded_amount,
                    COUNT(CASE WHEN status = "completed" THEN 1 END) as completed_payments,
                    COUNT(CASE WHEN status = "refunded" THEN 1 END) as refunded_payments
                FROM payments p
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                WHERE i.branch_id = ? 
                AND p.payment_date BETWEEN ? AND ?';
        
        $stmt = Payment::db()->prepare($sql);
        $stmt->execute([$branchId, $fromDate, $toDate]);
        
        return $stmt->fetch();
    }

    /**
     * Get payments by method
     *
     * @param int $branchId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getPaymentsByMethod(int $branchId, string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    pm.method_name,
                    pm.method_slug,
                    COUNT(p.payment_id) as payment_count,
                    SUM(p.amount) as total_amount
                FROM payments p
                LEFT JOIN payment_methods pm ON p.payment_method_id = pm.method_id
                LEFT JOIN invoices i ON p.invoice_id = i.invoice_id
                WHERE i.branch_id = ? 
                AND p.payment_date BETWEEN ? AND ?
                AND p.status = "completed"
                GROUP BY pm.method_id, pm.method_name, pm.method_slug
                ORDER BY total_amount DESC';
        
        $stmt = Payment::db()->prepare($sql);
        $stmt->execute([$branchId, $fromDate, $toDate]);
        
        return $stmt->fetchAll();
    }
}
