<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Due Collection Report</h3>
                    <div class="card-tools">
                        <a href="/reports" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/reports/due-collection" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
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
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">Generate</button>
                                <button type="button" onclick="exportReport('due_collection')" class="btn btn-success">
                                    <i class="fas fa-file-csv"></i> Export
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Card -->
                    <?php 
                    $totalDue = 0;
                    foreach ($data as $row) {
                        $totalDue += $row->due_amount;
                    }
                    ?>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h6>Total Due Amount</h6>
                                    <h3><?= format_currency($totalDue) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6>Pending Invoices</h6>
                                    <h3><?= count($data) ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Due Collection Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Total Amount</th>
                                    <th>Paid</th>
                                    <th>Due</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No pending dues found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->invoice_number) ?></td>
                                        <td><?= format_date($row->invoice_date) ?></td>
                                        <td><?= htmlspecialchars($row->first_name . ' ' . $row->last_name) ?></td>
                                        <td><?= format_currency($row->total_amount) ?></td>
                                        <td><?= format_currency($row->paid_amount) ?></td>
                                        <td class="text-danger font-weight-bold"><?= format_currency($row->due_amount) ?></td>
                                        <td>
                                            <span class="badge badge-warning"><?= ucfirst($row->status) ?></span>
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

<script>
function exportReport(reportType) {
    const branchId = document.querySelector('select[name="branch_id"]').value;
    
    window.location.href = `/reports/export-csv?report_type=${reportType}&branch_id=${branchId}`;
}
</script>
<?php endSection(); ?>
