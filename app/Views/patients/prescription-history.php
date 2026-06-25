<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Prescription History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($prescription_history)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No prescription history recorded for this patient.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Doctor</th>
                                        <th>Diagnosis</th>
                                        <th>Notes</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($prescription_history as $prescription): ?>
                                    <tr>
                                        <td><?= format_date($prescription->created_at) ?></td>
                                        <td><?= htmlspecialchars($prescription->doctor_first_name . ' ' . $prescription->doctor_last_name) ?></td>
                                        <td><?= htmlspecialchars($prescription->diagnosis ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars(substr($prescription->notes ?? '', 0, 100)) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $prescription->is_active ? 'success' : 'secondary' ?>">
                                                <?= $prescription->is_active ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>" class="btn btn-sm btn-info" title="View Details">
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
