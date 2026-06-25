<?php
$pageTitle = 'Payments';
$breadcrumbs = ['Billing', 'Payments'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Payments</h3>
                    <a href="/billing/payments/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Record Payment
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/billing/payments" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="invoice_id" class="form-control" 
                                       placeholder="Invoice ID" value="<?= htmlspecialchars($filters['invoice_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="payment_method_id" class="form-select">
                                    <option value="">All Methods</option>
                                    <option value="1" <?= ($filters['payment_method_id'] ?? '') === '1' ? 'selected' : '' ?>>Cash</option>
                                    <option value="2" <?= ($filters['payment_method_id'] ?? '') === '2' ? 'selected' : '' ?>>Credit Card</option>
                                    <option value="3" <?= ($filters['payment_method_id'] ?? '') === '3' ? 'selected' : '' ?>>Debit Card</option>
                                    <option value="4" <?= ($filters['payment_method_id'] ?? '') === '4' ? 'selected' : '' ?>>Bank Transfer</option>
                                    <option value="5" <?= ($filters['payment_method_id'] ?? '') === '5' ? 'selected' : '' ?>>Check</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="from_date" class="form-control" 
                                       value="<?= htmlspecialchars($filters['from_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="to_date" class="form-control" 
                                       value="<?= htmlspecialchars($filters['to_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/billing/payments" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Payments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Payment #</th>
                                    <th>Date</th>
                                    <th>Invoice #</th>
                                    <th>Patient</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($payments)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No payments found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($payment->payment_number ?? 'N/A') ?></td>
                                        <td><?= format_date($payment->payment_date) ?></td>
                                        <td><?= htmlspecialchars($payment->invoice_number ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($payment->first_name . ' ' . $payment->last_name) ?></td>
                                        <td><?= htmlspecialchars($payment->method_name ?? 'N/A') ?></td>
                                        <td><?= format_currency($payment->amount) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $payment->status === 'completed' ? 'success' : 'warning' ?>">
                                                <?= ucfirst($payment->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/billing/payments/<?= $payment->payment_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/billing/payments/<?= $payment->payment_id ?>/print" class="btn btn-sm btn-secondary" title="Print Receipt">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <?php if ($payment->status === 'completed'): ?>
                                                <a href="/billing/payments/<?= $payment->payment_id ?>/refund" class="btn btn-sm btn-danger" title="Refund">
                                                    <i class="fas fa-undo"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
