<?php
$pageTitle = 'Prescriptions';
$breadcrumbs = ['Treatments', 'Prescriptions'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Prescriptions</h3>
                    <a href="/treatments/prescriptions/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Prescription
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/treatments/prescriptions" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="patient_id" class="form-control" 
                                       placeholder="Patient ID" value="<?= htmlspecialchars($filters['patient_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="doctor_id" class="form-control" 
                                       placeholder="Doctor ID" value="<?= htmlspecialchars($filters['doctor_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="appointment_id" class="form-control" 
                                       placeholder="Appointment ID" value="<?= htmlspecialchars($filters['appointment_id'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="is_active" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="1" <?= ($filters['is_active'] ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= ($filters['is_active'] ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/treatments/prescriptions" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Prescriptions Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Appointment</th>
                                    <th>Diagnosis</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($prescriptions)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No prescriptions found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($prescriptions as $prescription): ?>
                                    <tr>
                                        <td>#<?= $prescription->prescription_id ?></td>
                                        <td><?= isset($prescription->patient_name) ? htmlspecialchars($prescription->patient_name) : 'N/A' ?></td>
                                        <td><?= isset($prescription->doctor_name) ? htmlspecialchars($prescription->doctor_name) : 'N/A' ?></td>
                                        <td><?= $prescription->appointment_id ? '# ' . $prescription->appointment_id : 'N/A' ?></td>
                                        <td><?= htmlspecialchars(substr($prescription->diagnosis ?? '', 0, 50)) ?>...</td>
                                        <td>
                                            <span class="badge bg-<?= $prescription->is_active ? 'success' : 'secondary' ?>">
                                                <?= $prescription->is_active ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td><?= format_date($prescription->created_at ?? '') ?></td>
                                        <td>
                                            <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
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
