<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Invoice History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($invoice_history)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No invoice history recorded for this patient.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Subtotal</th>
                                        <th>Tax</th>
                                        <th>Discount</th>
                                        <th>Total</th>
                                        <th>Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($invoice_history as $invoice): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></td>
                                        <td><?= format_date($invoice->invoice_date) ?></td>
                                        <td><?= format_currency($invoice->subtotal) ?></td>
                                        <td><?= format_currency($invoice->tax_amount) ?></td>
                                        <td><?= format_currency($invoice->discount_amount) ?></td>
                                        <td><?= format_currency($invoice->total_amount) ?></td>
                                        <td><?= format_currency($invoice->paid_amount ?? 0) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $invoice->balance_amount > 0 ? 'warning' : 'success' ?>">
                                                <?= format_currency($invoice->balance_amount) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $invoice->status === 'paid' ? 'success' : 'warning' ?>">
                                                <?= ucfirst($invoice->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/billing/invoices/<?= $invoice->invoice_id ?>" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/billing/invoices/<?= $invoice->invoice_id ?>/print" class="btn btn-sm btn-secondary" title="Print">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
