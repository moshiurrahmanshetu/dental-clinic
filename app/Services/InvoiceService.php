<?php
/**
 * Invoice Service
 * 
 * Handles invoice business logic
 */

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Helpers\Auth;
use App\Services\AuditService;

class InvoiceService extends Service
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Get all invoices
     *
     * @param array $filters
     * @return array
     */
    public function getAllInvoices(array $filters = []): array
    {
        $conditions = [];
        
        if (isset($filters['branch_id'])) {
            $conditions['branch_id'] = $filters['branch_id'];
        }
        
        if (isset($filters['patient_id'])) {
            $conditions['patient_id'] = $filters['patient_id'];
        }
        
        if (isset($filters['status'])) {
            $conditions['status'] = $filters['status'];
        }

        $sql = 'SELECT i.*, p.first_name, p.last_name 
                FROM invoices i 
                LEFT JOIN patients p ON i.patient_id = p.patient_id 
                WHERE 1=1';
        
        $params = [];
        
        if (isset($filters['branch_id'])) {
            $sql .= ' AND i.branch_id = ?';
            $params[] = $filters['branch_id'];
        }
        
        if (isset($filters['patient_id'])) {
            $sql .= ' AND i.patient_id = ?';
            $params[] = $filters['patient_id'];
        }
        
        if (isset($filters['status'])) {
            $sql .= ' AND i.status = ?';
            $params[] = $filters['status'];
        }
        
        if (isset($filters['from_date'])) {
            $sql .= ' AND i.invoice_date >= ?';
            $params[] = $filters['from_date'];
        }
        
        if (isset($filters['to_date'])) {
            $sql .= ' AND i.invoice_date <= ?';
            $params[] = $filters['to_date'];
        }
        
        $sql .= ' ORDER BY i.invoice_date DESC, i.invoice_id DESC';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }

    /**
     * Get invoice by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getInvoice(int $id): ?object
    {
        $sql = 'SELECT i.*, p.first_name, p.last_name, p.patient_number, 
                       p.email, p.phone, p.address
                FROM invoices i 
                LEFT JOIN patients p ON i.patient_id = p.patient_id 
                WHERE i.invoice_id = ?';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute([$id]);
        
        $result = $stmt->fetch();
        
        if ($result) {
            // Calculate paid amount
            $paidSql = 'SELECT COALESCE(SUM(amount), 0) as paid 
                       FROM payments 
                       WHERE invoice_id = ? AND status = "completed"';
            $paidStmt = Invoice::db()->prepare($paidSql);
            $paidStmt->execute([$id]);
            $paidResult = $paidStmt->fetch();
            
            $result->paid_amount = $paidResult->paid;
            $result->balance_amount = $result->total_amount - $paidResult->paid;
        }
        
        return $result;
    }

    /**
     * Create invoice
     *
     * @param array $data
     * @return object
     * @throws \Exception
     */
    public function createInvoice(array $data): object
    {
        // Validate required fields
        $this->validate($data, [
            'patient_id' => 'required',
            'items' => 'required|array'
        ]);

        // Generate invoice number
        $data['invoice_number'] = $this->generateInvoiceNumber();
        
        // Calculate totals
        $totals = $this->calculateInvoiceTotals($data['items'], $data['tax_percentage'] ?? 0, $data['discount_percentage'] ?? 0);
        
        $data['subtotal'] = $totals['subtotal'];
        $data['tax_amount'] = $totals['tax_amount'];
        $data['discount_amount'] = $totals['discount_amount'];
        $data['total_amount'] = $totals['total'];
        $data['balance_amount'] = $totals['total'];
        $data['paid_amount'] = 0;
        $data['status'] = 'pending';
        
        // Set due date if not provided
        if (empty($data['due_date'])) {
            $data['due_date'] = date('Y-m-d', strtotime('+30 days'));
        }

        // Create invoice
        $invoiceId = Invoice::create($data);
        $invoice = Invoice::find($invoiceId);

        // Create invoice items
        foreach ($data['items'] as $item) {
            $itemData = [
                'invoice_id' => $invoiceId,
                'treatment_id' => $item['treatment_id'] ?? null,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_amount' => $item['discount_amount'] ?? 0,
                'subtotal' => ($item['quantity'] * $item['unit_price']) - ($item['discount_amount'] ?? 0)
            ];
            InvoiceItem::create($itemData);
        }

        // Audit trail
        $this->auditService->log(
            'create',
            'invoice',
            $invoiceId,
            'Invoice created: ' . $invoice->invoice_number,
            null,
            $data
        );

        return $invoice;
    }

    /**
     * Update invoice
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function updateInvoice(int $id, array $data): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            throw new \Exception('Invoice not found');
        }

        if ($invoice->status === 'paid') {
            throw new \Exception('Cannot update paid invoices');
        }

        $oldValues = (array) $invoice;

        // Recalculate totals if items provided
        if (isset($data['items'])) {
            // Delete existing items
            InvoiceItem::deleteWhere(['invoice_id' => $id]);
            
            // Create new items
            foreach ($data['items'] as $item) {
                $itemData = [
                    'invoice_id' => $id,
                    'treatment_id' => $item['treatment_id'] ?? null,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => $item['discount_amount'] ?? 0,
                    'subtotal' => ($item['quantity'] * $item['unit_price']) - ($item['discount_amount'] ?? 0)
                ];
                InvoiceItem::create($itemData);
            }

            $totals = $this->calculateInvoiceTotals($data['items'], $data['tax_percentage'] ?? $invoice->tax_percentage, $data['discount_percentage'] ?? $invoice->discount_percentage);
            
            $data['subtotal'] = $totals['subtotal'];
            $data['tax_amount'] = $totals['tax_amount'];
            $data['discount_amount'] = $totals['discount_amount'];
            $data['total_amount'] = $totals['total'];
            
            // Recalculate balance
            $paidAmount = $this->getPaidAmount($id);
            $data['balance_amount'] = $totals['total'] - $paidAmount;
        }

        $result = Invoice::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'update',
                'invoice',
                $id,
                'Invoice updated',
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Delete invoice
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function deleteInvoice(int $id): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            throw new \Exception('Invoice not found');
        }

        if ($invoice->status === 'paid') {
            throw new \Exception('Cannot delete paid invoices');
        }

        // Delete invoice items
        InvoiceItem::deleteWhere(['invoice_id' => $id]);

        $oldValues = (array) $invoice;
        $result = Invoice::delete($id);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'delete',
                'invoice',
                $id,
                'Invoice deleted',
                $oldValues,
                null
            );
        }

        return $result;
    }

    /**
     * Generate invoice number
     *
     * @return string
     */
    private function generateInvoiceNumber(): string
    {
        $date = date('Ymd');
        $prefix = 'INV-' . $date . '-';
        
        $sql = 'SELECT COUNT(*) as count FROM invoices 
                WHERE invoice_number LIKE ?';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute([$prefix . '%']);
        $result = $stmt->fetch();
        
        $sequence = str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $sequence;
    }

    /**
     * Calculate invoice totals
     *
     * @param array $items
     * @param float $taxPercentage
     * @param float $discountPercentage
     * @return array
     */
    private function calculateInvoiceTotals(array $items, float $taxPercentage, float $discountPercentage): array
    {
        $subtotal = 0;
        
        foreach ($items as $item) {
            $subtotal += ($item['quantity'] * $item['unit_price']) - ($item['discount_amount'] ?? 0);
        }
        
        $taxAmount = $subtotal * ($taxPercentage / 100);
        $discountAmount = $subtotal * ($discountPercentage / 100);
        $total = $subtotal + $taxAmount - $discountAmount;
        
        return [
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total
        ];
    }

    /**
     * Get invoice items
     *
     * @param int $invoiceId
     * @return array
     */
    public function getInvoiceItems(int $invoiceId): array
    {
        return InvoiceItem::all(['invoice_id' => $invoiceId]);
    }

    /**
     * Get invoice payments
     *
     * @param int $invoiceId
     * @return array
     */
    public function getInvoicePayments(int $invoiceId): array
    {
        return Payment::all(['invoice_id' => $invoiceId, 'status' => 'completed'], 'payment_date', 'DESC');
    }

    /**
     * Get paid amount
     *
     * @param int $invoiceId
     * @return float
     */
    public function getPaidAmount(int $invoiceId): float
    {
        $sql = 'SELECT COALESCE(SUM(amount), 0) as paid 
                FROM payments 
                WHERE invoice_id = ? AND status = "completed"';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute([$invoiceId]);
        $result = $stmt->fetch();
        
        return $result->paid;
    }

    /**
     * Apply discount
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function applyDiscount(int $id, array $data): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            throw new \Exception('Invoice not found');
        }

        if ($invoice->status === 'paid') {
            throw new \Exception('Cannot apply discount to paid invoices');
        }

        $oldValues = (array) $invoice;
        
        $data['discount_amount'] = $invoice->subtotal * ($data['discount_percentage'] / 100);
        $data['total_amount'] = $invoice->subtotal + $invoice->tax_amount - $data['discount_amount'];
        $data['balance_amount'] = $data['total_amount'] - $invoice->paid_amount;
        
        $result = Invoice::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'discount',
                'invoice',
                $id,
                'Discount applied: ' . $data['discount_reason'],
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Process refund
     *
     * @param int $id
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function processRefund(int $id, array $data): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            throw new \Exception('Invoice not found');
        }

        if ($invoice->paid_amount < $data['refund_amount']) {
            throw new \Exception('Refund amount cannot exceed paid amount');
        }

        $oldValues = (array) $invoice;
        
        $data['paid_amount'] = $invoice->paid_amount - $data['refund_amount'];
        $data['balance_amount'] = $invoice->total_amount - $data['paid_amount'];
        $data['status'] = 'partial_refund';
        
        $result = Invoice::update($id, $data);

        // Audit trail
        if ($result) {
            $this->auditService->log(
                'refund',
                'invoice',
                $id,
                'Refund processed: ' . $data['refund_reason'],
                $oldValues,
                $data
            );
        }

        return $result;
    }

    /**
     * Mark as paid
     *
     * @param int $id
     * @return bool
     */
    public function markAsPaid(int $id): bool
    {
        return Invoice::update($id, ['status' => 'paid']);
    }

    /**
     * Mark as overdue
     *
     * @param int $id
     * @return bool
     */
    public function markAsOverdue(int $id): bool
    {
        return Invoice::update($id, ['status' => 'overdue']);
    }

    /**
     * Recalculate invoice balance
     *
     * @param int $id
     * @return bool
     */
    public function recalculateInvoiceBalance(int $id): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            return false;
        }

        $paidAmount = $this->getPaidAmount($id);
        $balanceAmount = $invoice->total_amount - $paidAmount;
        
        $status = 'pending';
        if ($balanceAmount <= 0) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'partial';
        }

        return Invoice::update($id, [
            'paid_amount' => $paidAmount,
            'balance_amount' => $balanceAmount,
            'status' => $status
        ]);
    }

    /**
     * Send reminder
     *
     * @param int $id
     * @return bool
     */
    public function sendReminder(int $id): bool
    {
        $invoice = Invoice::find($id);
        
        if (!$invoice) {
            return false;
        }

        // TODO: Implement email sending
        // For now, just log the action
        $this->auditService->log(
            'reminder',
            'invoice',
            $id,
            'Invoice reminder sent: ' . $invoice->invoice_number,
            null,
            null
        );

        return true;
    }

    /**
     * Get overdue invoices
     *
     * @param int $branchId
     * @return array
     */
    public function getOverdueInvoices(int $branchId): array
    {
        $sql = 'SELECT i.*, p.first_name, p.last_name, p.phone, p.email 
                FROM invoices i 
                LEFT JOIN patients p ON i.patient_id = p.patient_id 
                WHERE i.branch_id = ? 
                AND i.due_date < CURDATE() 
                AND i.status != "paid"
                ORDER BY i.due_date ASC';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute([$branchId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get invoice statistics
     *
     * @param int $branchId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getInvoiceStatistics(int $branchId, string $fromDate, string $toDate): array
    {
        $sql = 'SELECT 
                    COUNT(*) as total_invoices,
                    SUM(total_amount) as total_amount,
                    SUM(paid_amount) as total_paid,
                    SUM(balance_amount) as total_balance,
                    SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as paid_invoices,
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_invoices,
                    SUM(CASE WHEN status = "overdue" THEN 1 ELSE 0 END) as overdue_invoices
                FROM invoices 
                WHERE branch_id = ? 
                AND invoice_date BETWEEN ? AND ?';
        
        $stmt = Invoice::db()->prepare($sql);
        $stmt->execute([$branchId, $fromDate, $toDate]);
        
        return $stmt->fetch();
    }
}
