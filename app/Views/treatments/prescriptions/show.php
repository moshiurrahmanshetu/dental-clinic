<?php
$pageTitle = 'Prescription Details';
$breadcrumbs = ['Treatments', 'Prescriptions', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Prescription Details</h3>
                    <div>
                        <a href="/treatments/prescriptions" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="window.print()" class="btn btn-info">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Prescription #<?= $prescription->prescription_id ?></h4>
                            <p class="text-muted">Date: <?= format_datetime($prescription->created_at) ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= $prescription->is_active ? 'success' : 'secondary' ?> fs-6">
                                <?= $prescription->is_active ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Patient</th>
                                    <td><?= isset($prescription->patient_name) ? htmlspecialchars($prescription->patient_name) : 'N/A' ?></td>
                                    <th>Doctor</th>
                                    <td><?= isset($prescription->doctor_name) ? htmlspecialchars($prescription->doctor_name) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Appointment</th>
                                    <td><?= $prescription->appointment_id ? '# ' . $prescription->appointment_id : 'N/A' ?></td>
                                    <th>Status</th>
                                    <td><?= $prescription->is_active ? 'Active' : 'Inactive' ?></td>
                                </tr>
                                <tr>
                                    <th>Diagnosis</th>
                                    <td colspan="3"><?= htmlspecialchars($prescription->diagnosis ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Prescription Notes</h5>
                                </div>
                                <div class="card-body">
                                    <div style="white-space: pre-wrap; font-family: monospace; font-size: 14px; line-height: 1.6;">
                                        <?= htmlspecialchars($prescription->notes ?? 'No prescription notes') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
