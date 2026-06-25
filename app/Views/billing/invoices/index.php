<?php
$pageTitle = 'Invoices';
$breadcrumbs = ['Billing', 'Invoices'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Invoices</h3>
                    <a href="/billing/invoices/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Invoice
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/billing/invoices" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="patient_id" class="form-control" 
                                       placeholder="Patient ID" value="<?= htmlspecialchars($filters['patient_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="partial" <?= ($filters['status'] ?? '') === 'partial' ? 'selected' : '' ?>>Partial</option>
                                    <option value="paid" <?= ($filters['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="overdue" <?= ($filters['status'] ?? '') === 'overdue' ? 'selected' : '' ?>>Overdue</option>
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
                                <a href="/billing/invoices" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Invoices Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Balance</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($invoices)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No invoices found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($invoices as $invoice): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($invoice->invoice_number ?? 'N/A') ?></td>
                                        <td><?= format_date($invoice->invoice_date) ?></td>
                                        <td><?= htmlspecialchars($invoice->first_name . ' ' . $invoice->last_name) ?></td>
                                        <td><?= format_currency($invoice->total_amount) ?></td>
                                        <td><?= format_currency($invoice->paid_amount ?? 0) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $invoice->balance_amount > 0 ? 'warning' : 'success' ?>">
                                                <?= format_currency($invoice->balance_amount ?? $invoice->total_amount) ?>
                                            </span>
                                        </td>
                                        <td><?= format_date($invoice->due_date) ?></td>
                                        <td>
                                            <span class="badge badge-<?= getInvoiceStatusClass($invoice->status) ?>">
                                                <?= ucfirst($invoice->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/billing/invoices/<?= $invoice->invoice_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/billing/invoices/<?= $invoice->invoice_id ?>/print" class="btn btn-sm btn-secondary" title="Print">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <?php if ($invoice->status !== 'paid'): ?>
                                                <a href="/billing/payments/create?invoice_id=<?= $invoice->invoice_id ?>" class="btn btn-sm btn-success" title="Add Payment">
                                                    <i class="fas fa-dollar-sign"></i>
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
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
