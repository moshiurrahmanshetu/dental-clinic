<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Appointment Report</h3>
                    <div class="card-tools">
                        <a href="/reports" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/reports/appointments" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? date('Y-m-01')) ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? date('Y-m-t')) ?>">
                            </div>
                            <div class="col-md-2">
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
                            <div class="col-md-2">
                                <select name="doctor_id" class="form-control">
                                    <option value="">All Doctors</option>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <option value="<?= $doctor->doctor_id ?>" 
                                                <?= (($_GET['doctor_id'] ?? '') == $doctor->doctor_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Generate</button>
                                <button type="button" onclick="exportReport('appointments')" class="btn btn-success">
                                    <i class="fas fa-file-csv"></i> Export
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6>Total Appointments</h6>
                                    <h3><?= $data[0]->total_appointments ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6>Completed</h6>
                                    <h3><?= $data[0]->completed ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h6>Cancelled</h6>
                                    <h3><?= $data[0]->cancelled ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6>No Show</h6>
                                    <h3><?= $data[0]->no_show ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Scheduled</th>
                                <td><?= $data[0]->scheduled ?? 0 ?></td>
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
    const fromDate = document.querySelector('input[name="from_date"]').value;
    const toDate = document.querySelector('input[name="to_date"]').value;
    const branchId = document.querySelector('select[name="branch_id"]').value;
    const doctorId = document.querySelector('select[name="doctor_id"]').value;
    
    window.location.href = `/reports/export-csv?report_type=${reportType}&from_date=${fromDate}&to_date=${toDate}&branch_id=${branchId}&doctor_id=${doctorId}`;
}
</script>
<?php endSection(); ?>
