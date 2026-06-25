<?php
$pageTitle = 'Treatment Sessions';
$breadcrumbs = ['Treatments', 'Sessions'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Treatment Sessions</h3>
                    <a href="/treatments/sessions/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Session
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/treatments/sessions" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <input type="text" name="plan_id" class="form-control" 
                                       placeholder="Plan ID" value="<?= htmlspecialchars($filters['plan_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="patient_id" class="form-control" 
                                       placeholder="Patient ID" value="<?= htmlspecialchars($filters['patient_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="doctor_id" class="form-control" 
                                       placeholder="Doctor ID" value="<?= htmlspecialchars($filters['doctor_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="scheduled" <?= ($filters['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                    <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                    <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="from_date" class="form-control" 
                                       placeholder="From Date" value="<?= htmlspecialchars($filters['from_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="to_date" class="form-control" 
                                       placeholder="To Date" value="<?= htmlspecialchars($filters['to_date'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/treatments/sessions" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Sessions Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Treatment</th>
                                    <th>Tooth</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($sessions)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No treatment sessions found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($sessions as $session): ?>
                                    <tr>
                                        <td><?= format_date($session->session_date ?? '') ?> <?= $session->session_time ?? '' ?></td>
                                        <td><?= htmlspecialchars($session->patient_name ?? ($session->first_name ?? '') . ' ' . ($session->last_name ?? '')) ?></td>
                                        <td><?= htmlspecialchars($session->doctor_name ?? ($session->doctor_first_name ?? '') . ' ' . ($session->doctor_last_name ?? '')) ?></td>
                                        <td><?= htmlspecialchars($session->treatment_name ?? 'N/A') ?></td>
                                        <td><?= $session->tooth_number ? '#' . htmlspecialchars($session->tooth_number) : 'N/A' ?></td>
                                        <td><?= $session->duration ?? 0 ?> min</td>
                                        <td>
                                            <span class="badge bg-<?= $session->status === 'completed' ? 'success' : ($session->status === 'in_progress' ? 'warning' : ($session->status === 'cancelled' ? 'danger' : 'info')) ?>">
                                                <?= ucfirst($session->status ?? 'scheduled') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/treatments/sessions/<?= $session->session_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($session->status === 'scheduled'): ?>
                                                <a href="/treatments/sessions/<?= $session->session_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($session->status === 'in_progress'): ?>
                                                <a href="/treatments/sessions/<?= $session->session_id ?>/complete" class="btn btn-sm btn-success" title="Complete">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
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
