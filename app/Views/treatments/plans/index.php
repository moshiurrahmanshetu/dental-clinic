<?php
$pageTitle = 'Treatment Plans';
$breadcrumbs = ['Treatments', 'Plans'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Treatment Plans</h3>
                    <a href="/treatments/plans/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Plan
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/treatments/plans" method="GET" class="mb-3">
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
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="proposed" <?= ($filters['status'] ?? '') === 'proposed' ? 'selected' : '' ?>>Proposed</option>
                                    <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                    <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/treatments/plans" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Plans Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Plan Name</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Estimated Cost</th>
                                    <th>Actual Cost</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($plans)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No treatment plans found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($plans as $plan): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($plan->plan_name ?? 'N/A') ?></td>
                                        <td><?= isset($plan->patient_name) ? htmlspecialchars($plan->patient_name) : 'N/A' ?></td>
                                        <td><?= isset($plan->doctor_name) ? htmlspecialchars($plan->doctor_name) : 'N/A' ?></td>
                                        <td><?= format_currency($plan->total_estimated_cost ?? 0) ?></td>
                                        <td><?= format_currency($plan->total_actual_cost ?? 0) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $plan->status === 'completed' ? 'success' : ($plan->status === 'in_progress' ? 'warning' : 'info') ?>">
                                                <?= ucfirst(str_replace('_', ' ', $plan->status ?? 'draft')) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($plan->status !== 'draft'): ?>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%" id="progress-<?= $plan->plan_id ?>"></div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="/treatments/plans/<?= $plan->plan_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/treatments/plans/<?= $plan->plan_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if (!$plan->patient_approval && $plan->status === 'proposed'): ?>
                                                <a href="/treatments/plans/<?= $plan->plan_id ?>/approve" class="btn btn-sm btn-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="/treatments/plans/<?= $plan->plan_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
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
