<?php
/**
 * Invoice Controller
 * 
 * Handles invoice management operations
 */

namespace App\Controllers;

use App\Services\InvoiceService;
use App\Services\LedgerService;
use App\Helpers\Request;
use App\Helpers\Response;
use App\Helpers\Auth;

class InvoiceController extends Controller
{
    private InvoiceService $invoiceService;
    private LedgerService $ledgerService;

    public function __construct()
    {
        $this->invoiceService = new InvoiceService();
        $this->ledgerService = new LedgerService();
    }

    /**
     * Display invoices list
     *
     * @return void
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => Auth::user()->branch_id,
            'patient_id' => $this->input('patient_id'),
            'status' => $this->input('status'),
            'from_date' => $this->input('from_date'),
            'to_date' => $this->input('to_date')
        ];

        $invoices = $this->invoiceService->getAllInvoices($filters);

        $this->view('billing.invoices.index', [
            'invoices' => $invoices,
            'filters' => $filters
        ]);
    }

    /**
     * Display create form
     *
     * @return void
     */
    public function create(): void
    {
        $patientId = $this->input('patient_id');
        
        $this->view('billing.invoices.create', [
            'patient_id' => $patientId
        ]);
    }

    /**
     * Store new invoice
     *
     * @return void
     */
    public function store(): void
    {
        if (!$this->isPost()) {
            Response::redirect('/billing/invoices');
        }

        try {
            $data = [
                'branch_id' => Auth::user()->branch_id,
                'patient_id' => $this->input('patient_id'),
                'appointment_id' => $this->input('appointment_id'),
                'treatment_plan_id' => $this->input('treatment_plan_id'),
                'invoice_date' => $this->input('invoice_date', date('Y-m-d')),
                'due_date' => $this->input('due_date'),
                'items' => $this->input('items', []),
                'tax_percentage' => $this->input('tax_percentage', 0),
                'discount_percentage' => $this->input('discount_percentage', 0),
                'discount_reason' => $this->input('discount_reason'),
                'notes' => $this->input('notes'),
                'created_by' => Auth::id()
            ];

            $invoice = $this->invoiceService->createInvoice($data);

            // Create ledger entry
            $this->ledgerService->createEntry([
                'invoice_id' => $invoice->invoice_id,
                'entry_type' => 'invoice',
                'debit_amount' => $invoice->total_amount,
                'credit_amount' => 0,
                'description' => 'Invoice created: ' . $invoice->invoice_number,
                'created_by' => Auth::id()
            ]);

            $this->setFlash('success', 'Invoice created successfully');
            Response::redirect('/billing/invoices/' . $invoice->invoice_id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display invoice details
     *
     * @param int $id
     * @return void
     */
    public function show(int $id): void
    {
        $invoice = $this->invoiceService->getInvoice($id);
        
        if (!$invoice) {
            $this->abort(404, 'Invoice not found');
        }

        $items = $this->invoiceService->getInvoiceItems($id);
        $payments = $this->invoiceService->getInvoicePayments($id);
        $ledgerEntries = $this->ledgerService->getInvoiceEntries($id);

        $this->view('billing.invoices.show', [
            'invoice' => $invoice,
            'items' => $items,
            'payments' => $payments,
            'ledger_entries' => $ledgerEntries
        ]);
    }

    /**
     * Display edit form
     *
     * @param int $id
     * @return void
     */
    public function edit(int $id): void
    {
        $invoice = $this->invoiceService->getInvoice($id);
        
        if (!$invoice) {
            $this->abort(404, 'Invoice not found');
        }

        if ($invoice->status === 'paid') {
            $this->setFlash('error', 'Cannot edit paid invoices');
            Response::redirect('/billing/invoices/' . $id);
        }

        $items = $this->invoiceService->getInvoiceItems($id);

        $this->view('billing.invoices.edit', [
            'invoice' => $invoice,
            'items' => $items
        ]);
    }

    /**
     * Update invoice
     *
     * @param int $id
     * @return void
     */
    public function update(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/billing/invoices/' . $id);
        }

        try {
            $data = [
                'due_date' => $this->input('due_date'),
                'items' => $this->input('items', []),
                'tax_percentage' => $this->input('tax_percentage'),
                'discount_percentage' => $this->input('discount_percentage'),
                'discount_reason' => $this->input('discount_reason'),
                'notes' => $this->input('notes'),
                'updated_by' => Auth::id()
            ];

            $this->invoiceService->updateInvoice($id, $data);

            $this->setFlash('success', 'Invoice updated successfully');
            Response::redirect('/billing/invoices/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Delete invoice
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        try {
            $invoice = $this->invoiceService->getInvoice($id);
            
            if ($invoice->status === 'paid') {
                throw new \Exception('Cannot delete paid invoices');
            }

            $this->invoiceService->deleteInvoice($id);

            $this->setFlash('success', 'Invoice deleted successfully');
            Response::redirect('/billing/invoices');

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Print invoice
     *
     * @param int $id
     * @return void
     */
    public function print(int $id): void
    {
        $invoice = $this->invoiceService->getInvoice($id);
        
        if (!$invoice) {
            $this->abort(404, 'Invoice not found');
        }

        $items = $this->invoiceService->getInvoiceItems($id);
        $payments = $this->invoiceService->getInvoicePayments($id);

        $this->view('billing.invoices.print', [
            'invoice' => $invoice,
            'items' => $items,
            'payments' => $payments
        ]);
    }

    /**
     * Apply discount
     *
     * @param int $id
     * @return void
     */
    public function applyDiscount(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/billing/invoices/' . $id);
        }

        try {
            $data = [
                'discount_percentage' => $this->input('discount_percentage'),
                'discount_amount' => $this->input('discount_amount'),
                'discount_reason' => $this->input('discount_reason'),
                'updated_by' => Auth::id()
            ];

            $this->invoiceService->applyDiscount($id, $data);

            // Create ledger entry for discount
            $invoice = $this->invoiceService->getInvoice($id);
            $this->ledgerService->createEntry([
                'invoice_id' => $id,
                'entry_type' => 'discount',
                'debit_amount' => 0,
                'credit_amount' => $data['discount_amount'],
                'description' => 'Discount applied: ' . $data['discount_reason'],
                'created_by' => Auth::id()
            ]);

            $this->setFlash('success', 'Discount applied successfully');
            Response::redirect('/billing/invoices/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Process refund
     *
     * @param int $id
     * @return void
     */
    public function refund(int $id): void
    {
        if (!$this->isPost()) {
            Response::redirect('/billing/invoices/' . $id);
        }

        try {
            $data = [
                'refund_amount' => $this->input('refund_amount'),
                'refund_reason' => $this->input('refund_reason'),
                'refund_method_id' => $this->input('refund_method_id'),
                'updated_by' => Auth::id()
            ];

            $this->invoiceService->processRefund($id, $data);

            // Create ledger entry for refund
            $this->ledgerService->createEntry([
                'invoice_id' => $id,
                'entry_type' => 'refund',
                'debit_amount' => 0,
                'credit_amount' => $data['refund_amount'],
                'description' => 'Refund processed: ' . $data['refund_reason'],
                'created_by' => Auth::id()
            ]);

            $this->setFlash('success', 'Refund processed successfully');
            Response::redirect('/billing/invoices/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Mark as overdue
     *
     * @param int $id
     * @return void
     */
    public function markOverdue(int $id): void
    {
        try {
            $this->invoiceService->markAsOverdue($id);
            $this->setFlash('success', 'Invoice marked as overdue');
            Response::redirect('/billing/invoices/' . $id);
        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Send invoice reminder
     *
     * @param int $id
     * @return void
     */
    public function sendReminder(int $id): void
    {
        try {
            $this->invoiceService->sendReminder($id);
            $this->setFlash('success', 'Reminder sent successfully');
            Response::redirect('/billing/invoices/' . $id);
        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }
}
