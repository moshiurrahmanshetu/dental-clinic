<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Visit History</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                        <a href="/appointments/create?patient_id=<?= $patient->patient_id ?>" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($visit_history)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No visit history recorded for this patient.
                        </div>
                        <a href="/appointments/create?patient_id=<?= $patient->patient_id ?>" class="btn btn-outline-primary">
                            Book First Appointment
                        </a>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Doctor</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($visit_history as $visit): ?>
                                    <tr>
                                        <td><?= format_date($visit->appointment_date) ?></td>
                                        <td><?= date('h:i A', strtotime($visit->start_time)) ?> - <?= date('h:i A', strtotime($visit->end_time)) ?></td>
                                        <td><?= htmlspecialchars($visit->doctor_first_name . ' ' . $visit->doctor_last_name) ?></td>
                                        <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $visit->appointment_type))) ?></td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?= htmlspecialchars($visit->status_id) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/appointments/<?= $visit->appointment_id ?>" class="btn btn-sm btn-info" title="View Details">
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
