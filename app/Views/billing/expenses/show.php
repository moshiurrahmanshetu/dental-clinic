<?php
$pageTitle = 'Expense Details';
$breadcrumbs = ['Billing', 'Expenses', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Expense Details</h3>
                    <div>
                        <a href="/billing/expenses" class="btn btn-secondary">Back to Expenses</a>
                        <a href="/billing/expenses/<?= $expense->expense_id ?>/edit" class="btn btn-warning">Edit</a>
                        <?php if ($expense->status == 'pending'): ?>
                            <a href="/billing/expenses/<?= $expense->expense_id ?>/approve" class="btn btn-success" onclick="return confirm('Approve this expense?')">Approve</a>
                            <a href="/billing/expenses/<?= $expense->expense_id ?>/reject" class="btn btn-danger" onclick="return confirm('Reject this expense?')">Reject</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date:</strong> <?= date('Y-m-d', strtotime($expense->expense_date)) ?></p>
                            <p><strong>Category:</strong> <?= htmlspecialchars($expense->category->category_name ?? 'N/A') ?></p>
                            <p><strong>Description:</strong> <?= htmlspecialchars($expense->description) ?></p>
                            <p><strong>Amount:</strong> <?= number_format($expense->amount, 2) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong>
                                <?php if ($expense->status == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($expense->status == 'rejected'): ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php endif; ?>
                            </p>
                            <p><strong>Recurring:</strong>
                                <?php if ($expense->is_recurring): ?>
                                    <span class="badge bg-info">Yes (<?= htmlspecialchars($expense->recurring_period) ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">No</span>
                                <?php endif; ?>
                            </p>
                            <?php if ($expense->is_recurring && $expense->next_recurring_date): ?>
                                <p><strong>Next Recurring Date:</strong> <?= date('Y-m-d', strtotime($expense->next_recurring_date)) ?></p>
                            <?php endif; ?>
                            <?php if ($expense->receipt_file): ?>
                                <p><strong>Receipt:</strong> <a href="<?= htmlspecialchars($expense->receipt_file) ?>" target="_blank">View Receipt</a></p>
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
