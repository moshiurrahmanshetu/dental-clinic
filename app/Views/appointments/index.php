<?php
$pageTitle = 'Appointments';
$breadcrumbs = ['Appointments'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Appointments</h3>
                    <div>
                        <a href="/appointments/calendar" class="btn btn-info me-2">
                            <i class="fas fa-calendar"></i> Calendar View
                        </a>
                        <a href="/appointments/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/appointments" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="doctor_id" class="form-select">
                                    <option value="">All Doctors</option>
                                    <?php if (isset($doctors)): ?>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?= $doctor->doctor_id ?>" <?= ($filters['doctor_id'] ?? '') == $doctor->doctor_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="status_id" class="form-select">
                                    <option value="">All Status</option>
                                    <?php if (isset($statuses)): ?>
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= $status->status_id ?>" <?= ($filters['status_id'] ?? '') == $status->status_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($status->status_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="patient_id" class="form-control" placeholder="Patient ID" value="<?= htmlspecialchars($filters['patient_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/appointments" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Appointments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Appointment #</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($appointments)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No appointments found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($appointment->appointment_number ?? 'N/A') ?></td>
                                        <td><?= format_date($appointment->appointment_date) ?></td>
                                        <td>
                                            <?= date('h:i A', strtotime($appointment->start_time)) ?> - 
                                            <?= date('h:i A', strtotime($appointment->end_time)) ?>
                                        </td>
                                        <td><?= htmlspecialchars($appointment->patient_name ?? $appointment->patient_id) ?></td>
                                        <td><?= htmlspecialchars($appointment->doctor_name ?? $appointment->doctor_id) ?></td>
                                        <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $appointment->appointment_type))) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($appointment->status_name ?? $appointment->status_id) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/appointments/<?= $appointment->appointment_id ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/appointments/<?= $appointment->appointment_id ?>/edit" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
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
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
