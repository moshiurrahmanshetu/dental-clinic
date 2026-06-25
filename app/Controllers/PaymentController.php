<?php
/**
 * Payment Controller
 * 
 * Handles payment operations
 */

namespace App\Controllers;

use App\Services\PaymentService;
use App\Services\InvoiceService;
use App\Services\LedgerService;
use App\Helpers\Request;
use App\Helpers\Response;
use App\Helpers\Auth;

class PaymentController extends Controller
{
    private PaymentService $paymentService;
    private InvoiceService $invoiceService;
    private LedgerService $ledgerService;

    public function __construct()
    {
        $this->paymentService = new PaymentService();
        $this->invoiceService = new InvoiceService();
        $this->ledgerService = new LedgerService();
    }

    /**
     * Display payments list
     *
     * @return void
     */
    public function index(): void
    {
        $filters = [
            'branch_id' => Auth::user()->branch_id,
            'invoice_id' => $this->input('invoice_id'),
            'payment_method_id' => $this->input('payment_method_id'),
            'from_date' => $this->input('from_date'),
            'to_date' => $this->input('to_date')
        ];

        $payments = $this->paymentService->getAllPayments($filters);

        $this->view('billing.payments.index', [
            'payments' => $payments,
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
        $invoiceId = $this->input('invoice_id');
        $invoice = null;
        
        if ($invoiceId) {
            $invoice = $this->invoiceService->getInvoice($invoiceId);
        }

        $this->view('billing.payments.create', [
            'invoice' => $invoice,
            'invoice_id' => $invoiceId
        ]);
    }

    /**
     * Store new payment
     *
     * @return void
     */
    public function store(): void
    {
        if (!$this->isPost()) {
            Response::redirect('/billing/payments');
        }

        try {
            $data = [
                'invoice_id' => $this->input('invoice_id'),
                'payment_method_id' => $this->input('payment_method_id'),
                'amount' => $this->input('amount'),
                'payment_date' => $this->input('payment_date', date('Y-m-d')),
                'payment_time' => $this->input('payment_time', date('H:i:s')),
                'reference_number' => $this->input('reference_number'),
                'notes' => $this->input('notes'),
                'status' => 'completed',
                'received_by' => Auth::id()
            ];

            $payment = $this->paymentService->createPayment($data);

            // Create ledger entry
            $this->ledgerService->createEntry([
                'invoice_id' => $data['invoice_id'],
                'payment_id' => $payment->payment_id,
                'entry_type' => 'payment',
                'debit_amount' => 0,
                'credit_amount' => $data['amount'],
                'description' => 'Payment received: ' . $payment->payment_number,
                'created_by' => Auth::id()
            ]);

            // Update invoice status if fully paid
            $invoice = $this->invoiceService->getInvoice($data['invoice_id']);
            if ($invoice->balance_amount <= 0) {
                $this->invoiceService->markAsPaid($data['invoice_id']);
            }

            $this->setFlash('success', 'Payment recorded successfully');
            Response::redirect('/billing/payments/' . $payment->payment_id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Display payment details
     *
     * @param int $id
     * @return void
     */
    public function show(int $id): void
    {
        $payment = $this->paymentService->getPayment($id);
        
        if (!$payment) {
            $this->abort(404, 'Payment not found');
        }

        $invoice = $this->invoiceService->getInvoice($payment->invoice_id);
        $ledgerEntries = $this->ledgerService->getPaymentEntries($id);

        $this->view('billing.payments.show', [
            'payment' => $payment,
            'invoice' => $invoice,
            'ledger_entries' => $ledgerEntries
        ]);
    }

    /**
     * Print receipt
     *
     * @param int $id
     * @return void
     */
    public function printReceipt(int $id): void
    {
        $payment = $this->paymentService->getPayment($id);
        
        if (!$payment) {
            $this->abort(404, 'Payment not found');
        }

        $invoice = $this->invoiceService->getInvoice($payment->invoice_id);

        $this->view('billing.payments.receipt', [
            'payment' => $payment,
            'invoice' => $invoice
        ]);
    }

    /**
     * Delete payment
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        try {
            $payment = $this->paymentService->getPayment($id);
            
            if (!$payment) {
                throw new \Exception('Payment not found');
            }

            $invoiceId = $payment->invoice_id;
            
            $this->paymentService->deletePayment($id);

            // Update invoice balance
            $this->invoiceService->recalculateInvoiceBalance($invoiceId);

            $this->setFlash('success', 'Payment deleted successfully');
            Response::redirect('/billing/payments');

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
            Response::redirect('/billing/payments/' . $id);
        }

        try {
            $data = [
                'refund_amount' => $this->input('refund_amount'),
                'refund_reason' => $this->input('refund_reason'),
                'refund_method_id' => $this->input('refund_method_id'),
                'updated_by' => Auth::id()
            ];

            $payment = $this->paymentService->getPayment($id);
            
            $this->paymentService->processPaymentRefund($id, $data);

            // Create ledger entry for refund
            $this->ledgerService->createEntry([
                'invoice_id' => $payment->invoice_id,
                'payment_id' => $id,
                'entry_type' => 'payment_refund',
                'debit_amount' => 0,
                'credit_amount' => $data['refund_amount'],
                'description' => 'Payment refund: ' . $data['refund_reason'],
                'created_by' => Auth::id()
            ]);

            // Update invoice balance
            $this->invoiceService->recalculateInvoiceBalance($payment->invoice_id);

            $this->setFlash('success', 'Refund processed successfully');
            Response::redirect('/billing/payments/' . $id);

        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->back();
        }
    }

    /**
     * Get invoice balance
     *
     * @param int $invoiceId
     * @return void
     */
    public function getInvoiceBalance(int $invoiceId): void
    {
        if (!$this->isAjax()) {
            $this->abort(403);
        }

        try {
            $invoice = $this->invoiceService->getInvoice($invoiceId);
            
            $this->json([
                'success' => true,
                'balance' => $invoice->balance_amount,
                'total' => $invoice->total_amount,
                'paid' => $invoice->paid_amount
            ]);

        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
