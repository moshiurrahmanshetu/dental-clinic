<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Doctor Performance Report</h3>
                    <div class="card-tools">
                        <a href="/reports" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/reports/doctor-performance" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? date('Y-m-01')) ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? date('Y-m-t')) ?>">
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">Generate</button>
                                <button type="button" onclick="exportReport('doctor_performance')" class="btn btn-success">
                                    <i class="fas fa-file-csv"></i> Export
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Doctor Performance Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Total Appointments</th>
                                    <th>Completed</th>
                                    <th>Total Sessions</th>
                                    <th>Total Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No data found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->first_name . ' ' . $row->last_name) ?></td>
                                        <td><?= $row->total_appointments ?? 0 ?></td>
                                        <td><?= $row->completed_appointments ?? 0 ?></td>
                                        <td><?= $row->total_sessions ?? 0 ?></td>
                                        <td><?= format_currency($row->total_revenue ?? 0) ?></td>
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
    const doctorId = document.querySelector('select[name="doctor_id"]').value;
    
    window.location.href = `/reports/export-csv?report_type=${reportType}&from_date=${fromDate}&to_date=${toDate}&doctor_id=${doctorId}`;
}
</script>
<?php endSection(); ?>
