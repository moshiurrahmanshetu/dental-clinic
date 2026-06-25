<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Treatment History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($treatment_history)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No treatment history recorded for this patient.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Plan Name</th>
                                        <th>Treatment</th>
                                        <th>Doctor</th>
                                        <th>Start Date</th>
                                        <th>Estimated Cost</th>
                                        <th>Actual Cost</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($treatment_history as $treatment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($treatment->plan_name ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($treatment->treatment_name ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($treatment->doctor_first_name . ' ' . $treatment->doctor_last_name) ?></td>
                                        <td><?= $treatment->start_date ? format_date($treatment->start_date) : 'N/A' ?></td>
                                        <td><?= $treatment->total_estimated_cost ? format_currency($treatment->total_estimated_cost) : 'N/A' ?></td>
                                        <td><?= $treatment->total_actual_cost ? format_currency($treatment->total_actual_cost) : 'N/A' ?></td>
                                        <td>
                                            <span class="badge badge-<?= $treatment->status === 'completed' ? 'success' : 'warning' ?>">
                                                <?= ucfirst($treatment->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/treatments/plans/<?= $treatment->plan_id ?>" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
