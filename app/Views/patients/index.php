<?php
$pageTitle = 'Patients';
$breadcrumbs = ['Patients'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Patients</h3>
                    <a href="/patients/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Register Patient
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <form action="/patients" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by name, patient number, phone, or email" 
                                       value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    <option value="all" <?= ($filters['status'] ?? '') === 'all' ? 'selected' : '' ?>>All</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Search</button>
                                <a href="/patients" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Patients Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Patient #</th>
                                    <th>Name</th>
                                    <th>Date of Birth</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Last Visit</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($patients)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No patients found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($patients as $patient): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($patient->patient_number ?? 'N/A') ?></td>
                                        <td>
                                            <?= htmlspecialchars($patient->first_name . ' ' . $patient->last_name) ?>
                                            <?php if ($patient->photo_path): ?>
                                                <img src="<?= asset($patient->photo_path) ?>" 
                                                     class="rounded-circle" width="30" height="30" alt="">
                                            <?php endif; ?>
                                        </td>
                                        <td><?= format_date($patient->date_of_birth) ?></td>
                                        <td><?= htmlspecialchars($patient->phone) ?></td>
                                        <td><?= htmlspecialchars($patient->email ?? 'N/A') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $patient->status === 'active' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($patient->status) ?>
                                            </span>
                                        </td>
                                        <td><?= $patient->last_visit_date ? format_date($patient->last_visit_date) : 'N/A' ?></td>
                                        <td>
                                            <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/patients/<?= $patient->patient_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/appointments/create?patient_id=<?= $patient->patient_id ?>" class="btn btn-sm btn-primary" title="Book Appointment">
                                                <i class="fas fa-calendar-plus"></i>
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
