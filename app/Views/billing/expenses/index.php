<?php
$pageTitle = 'Expenses';
$breadcrumbs = ['Billing', 'Expenses'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Expenses</h3>
                    <a href="/billing/expenses/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Expense
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/billing/expenses" method="GET" class="row g-3 mb-3">
                        <div class="col-md-2">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category->category_id ?>" <?= isset($_GET['category_id']) && $_GET['category_id'] == $category->category_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category->category_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" <?= isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= isset($_GET['status']) && $_GET['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= isset($_GET['status']) && $_GET['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?= $_GET['start_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?= $_GET['end_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="/billing/expenses" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>

                    <!-- Expenses Table -->
                    <div class="table-responsive mt-3">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Recurring</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($expenses)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No expenses found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($expenses as $expense): ?>
                                        <tr>
                                            <td><?= date('Y-m-d', strtotime($expense->expense_date)) ?></td>
                                            <td><?= htmlspecialchars($expense->category->category_name ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($expense->description) ?></td>
                                            <td><?= number_format($expense->amount, 2) ?></td>
                                            <td>
                                                <?php if ($expense->status == 'approved'): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                <?php elseif ($expense->status == 'rejected'): ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($expense->is_recurring): ?>
                                                    <span class="badge bg-info">Yes (<?= htmlspecialchars($expense->recurring_period) ?>)</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">No</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="/billing/expenses/<?= $expense->expense_id ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/billing/expenses/<?= $expense->expense_id ?>/edit" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if ($expense->status == 'pending'): ?>
                                                    <a href="/billing/expenses/<?= $expense->expense_id ?>/approve" class="btn btn-sm btn-success" onclick="return confirm('Approve this expense?')">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <a href="/billing/expenses/<?= $expense->expense_id ?>/reject" class="btn btn-sm btn-danger" onclick="return confirm('Reject this expense?')">
                                                        <i class="fas fa-times"></i>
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
