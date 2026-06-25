<?php
$pageTitle = 'Treatment Session Details';
$breadcrumbs = ['Treatments', 'Sessions', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Treatment Session Details</h3>
                    <div>
                        <a href="/treatments/sessions" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <?php if ($session->status === 'scheduled'): ?>
                            <a href="/treatments/sessions/<?= $session->session_id ?>/edit" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        <?php endif; ?>
                        <?php if ($session->status === 'in_progress'): ?>
                            <a href="/treatments/sessions/<?= $session->session_id ?>/complete" class="btn btn-success">
                                <i class="fas fa-check"></i> Complete
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= $session->treatment ? htmlspecialchars($session->treatment->treatment_name) : 'N/A' ?></h4>
                            <p class="text-muted">Session ID: <?= $session->session_id ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= $session->status === 'completed' ? 'success' : ($session->status === 'in_progress' ? 'warning' : ($session->status === 'cancelled' ? 'danger' : 'info')) ?> fs-6">
                                <?= ucfirst($session->status) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Patient</th>
                                    <td><?= isset($session->patient_name) ? htmlspecialchars($session->patient_name) : 'N/A' ?></td>
                                    <th>Doctor</th>
                                    <td><?= isset($session->doctor_name) ? htmlspecialchars($session->doctor_name) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Assistant</th>
                                    <td><?= $session->assistant ? htmlspecialchars($session->assistant->first_name . ' ' . $session->assistant->last_name) : 'N/A' ?></td>
                                    <th>Appointment</th>
                                    <td><?= $session->appointment ? '# ' . $session->appointment->appointment_id : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Date & Time</th>
                                    <td><?= format_date($session->session_date) ?> at <?= $session->session_time ?></td>
                                    <th>Duration</th>
                                    <td><?= $session->duration ?> minutes</td>
                                </tr>
                                <tr>
                                    <th>Tooth Number</th>
                                    <td><?= $session->tooth_number ? '#' . htmlspecialchars($session->tooth_number) : 'N/A' ?></td>
                                    <th>Tooth Position</th>
                                    <td><?= $session->tooth_position ? ucfirst(str_replace('_', ' ', $session->tooth_position)) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Actual Cost</th>
                                    <td><?= $session->actual_cost ? format_currency($session->actual_cost) : 'N/A' ?></td>
                                    <th>Treatment Plan</th>
                                    <td><?= $session->plan ? '#' . $session->plan->plan_id . ' - ' . htmlspecialchars($session->plan->plan_name) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Notes</th>
                                    <td colspan="3"><?= htmlspecialchars($session->notes ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Clinical Notes</th>
                                    <td colspan="3"><?= htmlspecialchars($session->clinical_notes ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Before Photo</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($session->before_photo): ?>
                                        <img src="<?= asset($session->before_photo) ?>" class="img-fluid" alt="Before">
                                    <?php else: ?>
                                        <p class="text-muted">No photo uploaded</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">After Photo</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($session->after_photo): ?>
                                        <img src="<?= asset($session->after_photo) ?>" class="img-fluid" alt="After">
                                    <?php else: ?>
                                        <p class="text-muted">No photo uploaded</p>
                                    <?php endif; ?>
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
