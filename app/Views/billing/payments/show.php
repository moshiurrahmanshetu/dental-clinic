<?php
$pageTitle = 'Payment Details';
$breadcrumbs = ['Billing', 'Payments', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Payment Details</h3>
                    <div>
                        <a href="/billing/payments" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/billing/payments/<?= $payment->payment_id ?>/print" class="btn btn-info">
                            <i class="fas fa-print"></i> Print Receipt
                        </a>
                        <?php if ($payment->status === 'completed'): ?>
                            <a href="/billing/payments/<?= $payment->payment_id ?>/refund" class="btn btn-danger">
                                <i class="fas fa-undo"></i> Refund
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Payment Header -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></h4>
                            <p class="text-muted">Transaction ID: <?= htmlspecialchars($payment->transaction_id ?? 'N/A') ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= $payment->status === 'completed' ? 'success' : 'warning' ?> fs-6">
                                <?= ucfirst($payment->status) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Payment Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Amount</th>
                                    <td class="text-success"><?= format_currency($payment->amount) ?></td>
                                    <th>Payment Date</th>
                                    <td><?= format_date($payment->payment_date) ?></td>
                                </tr>
                                <tr>
                                    <th>Payment Time</th>
                                    <td><?= date('h:i A', strtotime($payment->payment_time)) ?></td>
                                    <th>Payment Method</th>
                                    <td><?= htmlspecialchars($payment->method_name ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Reference Number</th>
                                    <td><?= htmlspecialchars($payment->reference_number ?? 'N/A') ?></td>
                                    <th>Notes</th>
                                    <td><?= htmlspecialchars($payment->notes ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <?php if ($invoice): ?>
                    <!-- Invoice Info -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Invoice Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Invoice #</th>
                                    <td><?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></td>
                                    <th>Invoice Date</th>
                                    <td><?= format_date($invoice->invoice_date) ?></td>
                                </tr>
                                <tr>
                                    <th>Total Amount</th>
                                    <td><?= format_currency($invoice->total_amount) ?></td>
                                    <th>Paid Amount</th>
                                    <td><?= format_currency($invoice->paid_amount ?? 0) ?></td>
                                </tr>
                                <tr>
                                    <th>Balance Due</th>
                                    <td class="<?= $invoice->balance_amount > 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= format_currency($invoice->balance_amount ?? $invoice->total_amount) ?>
                                    </td>
                                    <th>Invoice Status</th>
                                    <td><?= ucfirst($invoice->status) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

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
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
