<?php
$pageTitle = 'Invoice Details';
$breadcrumbs = ['Billing', 'Invoices', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Invoice Details</h3>
                    <div>
                        <a href="/billing/invoices" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/billing/invoices/<?= $invoice->invoice_id ?>/print" class="btn btn-info">
                            <i class="fas fa-print"></i> Print
                        </a>
                        <?php if ($invoice->status !== 'paid'): ?>
                            <a href="/billing/payments/create?invoice_id=<?= $invoice->invoice_id ?>" class="btn btn-success">
                                <i class="fas fa-dollar-sign"></i> Add Payment
                            </a>
                        <?php endif; ?>
                        <?php if ($invoice->status !== 'paid'): ?>
                            <a href="/billing/invoices/<?= $invoice->invoice_id ?>/edit" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Invoice Header -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></h4>
                            <p class="text-muted">Invoice Date: <?= format_date($invoice->invoice_date) ?></p>
                            <p class="text-muted">Due Date: <?= format_date($invoice->due_date) ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= getInvoiceStatusClass($invoice->status) ?> fs-6">
                                <?= ucfirst($invoice->status) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Patient Info -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Patient Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Patient #</th>
                                    <td><?= htmlspecialchars($invoice->patient_number ?? 'N/A') ?></td>
                                    <th>Name</th>
                                    <td><?= htmlspecialchars($invoice->first_name . ' ' . $invoice->last_name) ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($invoice->email ?? 'N/A') ?></td>
                                    <th>Phone</th>
                                    <td><?= htmlspecialchars($invoice->phone ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Invoice Items -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Invoice Items</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Discount</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item->description) ?></td>
                                        <td><?= $item->quantity ?></td>
                                        <td><?= format_currency($item->unit_price) ?></td>
                                        <td><?= format_currency($item->discount_amount) ?></td>
                                        <td><?= format_currency($item->subtotal) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                        <td><?= format_currency($invoice->subtotal) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Tax (<?= $invoice->tax_percentage ?>%):</strong></td>
                                        <td><?= format_currency($invoice->tax_amount) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Discount (<?= $invoice->discount_percentage ?>%):</strong></td>
                                        <td><?= format_currency($invoice->discount_amount) ?></td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                        <td><strong><?= format_currency($invoice->total_amount) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Payment Summary</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Total Amount</th>
                                    <td><?= format_currency($invoice->total_amount) ?></td>
                                </tr>
                                <tr>
                                    <th>Paid Amount</th>
                                    <td class="text-success"><?= format_currency($invoice->paid_amount ?? 0) ?></td>
                                </tr>
                                <tr>
                                    <th>Balance Due</th>
                                    <td class="<?= $invoice->balance_amount > 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= format_currency($invoice->balance_amount ?? $invoice->total_amount) ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Payment History -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Payment History</h5>
                            <?php if (empty($payments)): ?>
                                <p class="text-muted">No payments recorded.</p>
                            <?php else: ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Payment #</th>
                                            <th>Date</th>
                                            <th>Method</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payments as $payment): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></td>
                                            <td><?= format_date($payment->payment_date) ?></td>
                                            <td><?= htmlspecialchars($payment->payment_method_id) ?></td>
                                            <td><?= format_currency($payment->amount) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $payment->status === 'completed' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($payment->status) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Ledger Entries -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Ledger Entries</h5>
                            <?php if (empty($ledger_entries)): ?>
                                <p class="text-muted">No ledger entries recorded.</p>
                            <?php else: ?>
                                <table class="table table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Debit</th>
                                            <th>Credit</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ledger_entries as $entry): ?>
                                        <tr>
                                            <td><?= format_datetime($entry->entry_date . ' ' . $entry->entry_time) ?></td>
                                            <td><?= ucfirst(str_replace('_', ' ', $entry->entry_type)) ?></td>
                                            <td><?= $entry->debit_amount > 0 ? format_currency($entry->debit_amount) : '-' ?></td>
                                            <td><?= $entry->credit_amount > 0 ? format_currency($entry->credit_amount) : '-' ?></td>
                                            <td><?= htmlspecialchars($entry->description) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row">
                        <div class="col-md-12">
                            <?php if ($invoice->status !== 'paid'): ?>
                                <button onclick="showDiscountModal()" class="btn btn-warning">
                                    <i class="fas fa-percent"></i> Apply Discount
                                </button>
                                <button onclick="showRefundModal()" class="btn btn-danger">
                                    <i class="fas fa-undo"></i> Process Refund
                                </button>
                                <button onclick="sendReminder()" class="btn btn-info">
                                    <i class="fas fa-bell"></i> Send Reminder
                                </button>
                            <?php endif; ?>
                            <?php if ($invoice->status === 'pending' && $invoice->due_date < date('Y-m-d')): ?>
                                <a href="/billing/invoices/<?= $invoice->invoice_id ?>/mark-overdue" class="btn btn-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Mark Overdue
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Discount Modal -->
<div class="modal fade" id="discountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Apply Discount</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/billing/invoices/<?= $invoice->invoice_id ?>/discount" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Discount Percentage (%)</label>
                        <input type="number" name="discount_percentage" class="form-control" min="0" max="100" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label>Reason</label>
                        <textarea name="discount_reason" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Apply Discount</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div class="modal fade" id="refundModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Process Refund</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/billing/invoices/<?= $invoice->invoice_id ?>/refund" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Refund Amount</label>
                        <input type="number" name="refund_amount" class="form-control" min="0" step="0.01" 
                               max="<?= $invoice->paid_amount ?? 0 ?>" required>
                        <small class="text-muted">Maximum refundable: <?= format_currency($invoice->paid_amount ?? 0) ?></small>
                    </div>
                    <div class="form-group">
                        <label>Refund Method</label>
                        <select name="refund_method_id" class="form-control" required>
                            <option value="">Select Method</option>
                            <!-- Payment methods will be populated -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Reason</label>
                        <textarea name="refund_reason" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Process Refund</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
function getInvoiceStatusClass(status) {
    const classes = {
        'pending': 'warning',
        'partial': 'info',
        'paid': 'success',
        'overdue': 'danger',
        'cancelled': 'secondary'
    };
    return classes[status] || 'secondary';
}

function showDiscountModal() {
    $('#discountModal').modal('show');
}

function showRefundModal() {
    $('#refundModal').modal('show');
}

function sendReminder() {
    if (confirm('Are you sure you want to send a payment reminder?')) {
        window.location.href = '/billing/invoices/<?= $invoice->invoice_id ?>/send-reminder';
    }
}
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
