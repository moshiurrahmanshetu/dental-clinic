<?php
$pageTitle = 'Create Expense';
$breadcrumbs = ['Billing', 'Expenses', 'Create'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Create Expense</h3>
                    <a href="/billing/expenses" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/billing/expenses/store" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch *</label>
                                <select name="branch_id" class="form-select" required>
                                    <option value="">Select Branch</option>
                                    <option value="1">Main Branch</option>
                                    <option value="2">Branch 2</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>"><?= htmlspecialchars($category->category_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expense Date *</label>
                                <input type="date" name="expense_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Amount *</label>
                                <input type="number" step="0.01" name="amount" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Receipt</label>
                                <input type="file" name="receipt" class="form-control" accept="image/*,.pdf">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_recurring" id="is_recurring">
                                    <label class="form-check-label" for="is_recurring">Recurring Expense</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3" id="recurring_period_div" style="display: none;">
                                <label class="form-label">Recurring Period</label>
                                <select name="recurring_period" class="form-select">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Expense
                                </button>
                                <a href="/billing/expenses" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
document.getElementById('is_recurring').addEventListener('change', function() {
    document.getElementById('recurring_period_div').style.display = this.checked ? 'block' : 'none';
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
