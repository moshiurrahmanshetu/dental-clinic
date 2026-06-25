<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Expense Report</h3>
                    <div class="card-tools">
                        <a href="/reports" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/reports/expenses" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? date('Y-m-01')) ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? date('Y-m-t')) ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="branch_id" class="form-control">
                                    <option value="">All Branches</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>" 
                                                <?= (($_GET['branch_id'] ?? '') == $branch->branch_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($branch->branch_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">Generate</button>
                                <button type="button" onclick="exportReport('expenses')" class="btn btn-success">
                                    <i class="fas fa-file-csv"></i> Export
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Card -->
                    <?php 
                    $totalExpenses = 0;
                    foreach ($data as $row) {
                        $totalExpenses += $row->amount;
                    }
                    ?>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6>Total Expenses</h6>
                                    <h3><?= format_currency($totalExpenses) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6>Total Transactions</h6>
                                    <h3><?= count($data) ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expense Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Branch</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No expenses found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td><?= format_date($row->expense_date) ?></td>
                                        <td><?= ucfirst($row->expense_type) ?></td>
                                        <td><?= htmlspecialchars($row->description) ?></td>
                                        <td><?= htmlspecialchars($row->branch_name) ?></td>
                                        <td class="text-danger font-weight-bold"><?= format_currency($row->amount) ?></td>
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

<script>
function exportReport(reportType) {
    const fromDate = document.querySelector('input[name="from_date"]').value;
    const toDate = document.querySelector('input[name="to_date"]').value;
    const branchId = document.querySelector('select[name="branch_id"]').value;
    
    window.location.href = `/reports/export-csv?report_type=${reportType}&from_date=${fromDate}&to_date=${toDate}&branch_id=${branchId}`;
}
</script>
<?php endSection(); ?>
