<?php
/**
 * Ledger Service
 * 
 * Handles ledger entry management
 */

namespace App\Services;

use App\Models\LedgerEntry;
use App\Helpers\Auth;
use App\Services\AuditService;

class LedgerService extends Service
{
    private AuditService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Create ledger entry
     *
     * @param array $data
     * @return bool
     * @throws \Exception
     */
    public function createEntry(array $data): bool
    {
        // Validate required fields
        $this->validate($data, [
            'entry_type' => 'required',
            'description' => 'required'
        ]);

        $data['entry_date'] = date('Y-m-d');
        $data['entry_time'] = date('H:i:s');
        $data['created_by'] = $data['created_by'] ?? Auth::id();

        $entryId = LedgerEntry::create($data);

        // Audit trail
        $this->auditService->log(
            'create',
            'ledger_entry',
            $entryId,
            'Ledger entry created: ' . $data['entry_type'],
            null,
            $data
        );

        return $entryId > 0;
    }

    /**
     * Get invoice entries
     *
     * @param int $invoiceId
     * @return array
     */
    public function getInvoiceEntries(int $invoiceId): array
    {
        $sql = 'SELECT le.*, u.first_name, u.last_name 
                FROM ledger_entries le 
                LEFT JOIN users u ON le.created_by = u.user_id 
                WHERE le.invoice_id = ? 
                ORDER BY le.entry_date DESC, le.entry_time DESC';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$invoiceId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get payment entries
     *
     * @param int $paymentId
     * @return array
     */
    public function getPaymentEntries(int $paymentId): array
    {
        $sql = 'SELECT le.*, u.first_name, u.last_name 
                FROM ledger_entries le 
                LEFT JOIN users u ON le.created_by = u.user_id 
                WHERE le.payment_id = ? 
                ORDER BY le.entry_date DESC, le.entry_time DESC';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$paymentId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get ledger entries by date range
     *
     * @param int $branchId
     * @param string $fromDate
     * @param string $toDate
     * @return array
     */
    public function getEntriesByDateRange(int $branchId, string $fromDate, string $toDate): array
    {
        $sql = 'SELECT le.*, i.invoice_number, p.payment_number,
                       u.first_name, u.last_name
                FROM ledger_entries le
                LEFT JOIN invoices i ON le.invoice_id = i.invoice_id
                LEFT JOIN payments p ON le.payment_id = p.payment_id
                LEFT JOIN users u ON le.created_by = u.user_id
                LEFT JOIN branches b ON i.branch_id = b.branch_id
                WHERE b.branch_id = ? 
                AND le.entry_date BETWEEN ? AND ?
                ORDER BY le.entry_date DESC, le.entry_time DESC';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$branchId, $fromDate, $toDate]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get ledger balance
     *
     * @param int $branchId
     * @param string $date
     * @return array
     */
    public function getLedgerBalance(int $branchId, string $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        
        $sql = 'SELECT 
                    SUM(CASE WHEN entry_type IN ("invoice", "service_charge") THEN debit_amount ELSE 0 END) as total_debit,
                    SUM(CASE WHEN entry_type IN ("payment", "discount") THEN credit_amount ELSE 0 END) as total_credit,
                    SUM(debit_amount) - SUM(credit_amount) as balance
                FROM ledger_entries le
                LEFT JOIN invoices i ON le.invoice_id = i.invoice_id
                WHERE i.branch_id = ? 
                AND le.entry_date <= ?';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$branchId, $date]);
        
        return $stmt->fetch();
    }

    /**
     * Get daily summary
     *
     * @param int $branchId
     * @param string $date
     * @return array
     */
    public function getDailySummary(int $branchId, string $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        
        $sql = 'SELECT 
                    entry_type,
                    COUNT(*) as entry_count,
                    SUM(debit_amount) as total_debit,
                    SUM(credit_amount) as total_credit
                FROM ledger_entries le
                LEFT JOIN invoices i ON le.invoice_id = i.invoice_id
                WHERE i.branch_id = ? 
                AND le.entry_date = ?
                GROUP BY entry_type';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$branchId, $date]);
        
        return $stmt->fetchAll();
    }

    /**
     * Get payment history for invoice
     *
     * @param int $invoiceId
     * @return array
     */
    public function getPaymentHistory(int $invoiceId): array
    {
        $sql = 'SELECT le.*, p.payment_number, p.payment_date, p.payment_time,
                       pm.method_name, u.first_name, u.last_name
                FROM ledger_entries le
                LEFT JOIN payments p ON le.payment_id = p.payment_id
                LEFT JOIN payment_methods pm ON p.payment_method_id = pm.method_id
                LEFT JOIN users u ON le.created_by = u.user_id
                WHERE le.invoice_id = ? 
                AND le.entry_type = "payment"
                ORDER BY le.entry_date DESC, le.entry_time DESC';
        
        $stmt = LedgerEntry::db()->prepare($sql);
        $stmt->execute([$invoiceId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Add service charge
     *
     * @param int $invoiceId
     * @param float $amount
     * @param string $description
     * @return bool
     */
    public function addServiceCharge(int $invoiceId, float $amount, string $description): bool
    {
        return $this->createEntry([
            'invoice_id' => $invoiceId,
            'entry_type' => 'service_charge',
            'debit_amount' => $amount,
            'credit_amount' => 0,
            'description' => $description
        ]);
    }

    /**
     * Reverse entry
     *
     * @param int $entryId
     * @param string $reason
     * @return bool
     * @throws \Exception
     */
    public function reverseEntry(int $entryId, string $reason): bool
    {
        $entry = LedgerEntry::find($entryId);
        
        if (!$entry) {
            throw new \Exception('Ledger entry not found');
        }

        // Create reversal entry
        return $this->createEntry([
            'invoice_id' => $entry->invoice_id,
            'payment_id' => $entry->payment_id,
            'entry_type' => 'reversal',
            'debit_amount' => $entry->credit_amount,
            'credit_amount' => $entry->debit_amount,
            'description' => 'Reversal of entry #' . $entryId . ': ' . $reason,
            'reference_entry_id' => $entryId
        ]);
    }
}
