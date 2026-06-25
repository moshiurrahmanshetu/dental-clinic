<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Monthly Revenue Report</h3>
                    <div class="card-tools">
                        <a href="/reports" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/reports/monthly-revenue" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="month" class="form-control">
                                    <?php for ($m = 1; $m <= 12; $m++): ?>
                                        <option value="<?= $m ?>" <?= (($_GET['month'] ?? date('m')) == $m) ? 'selected' : '' ?>>
                                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="year" class="form-control" value="<?= htmlspecialchars($_GET['year'] ?? date('Y')) ?>" placeholder="Year">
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
                                <button type="button" onclick="exportReport('monthly_revenue')" class="btn btn-success">
                                    <i class="fas fa-file-csv"></i> Export CSV
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6>Total Invoices</h6>
                                    <h3><?= $data[0]->total_invoices ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6>Total Revenue</h6>
                                    <h3><?= format_currency($data[0]->total_revenue ?? 0) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6>Collected</h6>
                                    <h3><?= format_currency($data[0]->collected_amount ?? 0) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h6>Due Amount</h6>
                                    <h3><?= format_currency($data[0]->due_amount ?? 0) ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Paid Invoices</th>
                                <td><?= $data[0]->paid_invoices ?? 0 ?></td>
                                <th>Pending Invoices</th>
                                <td><?= $data[0]->pending_invoices ?? 0 ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport(reportType) {
    const month = document.querySelector('select[name="month"]').value;
    const year = document.querySelector('input[name="year"]').value;
    const branchId = document.querySelector('select[name="branch_id"]').value;
    
    window.location.href = `/reports/export-csv?report_type=${reportType}&month=${month}&year=${year}&branch_id=${branchId}`;
}
</script>
<?php endSection(); ?>
