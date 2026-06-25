<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Doctor Leaves</h3>
                    <div class="card-tools">
                        <a href="/staff/leaves/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Leave
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/staff/leaves" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="doctor_id" class="form-control">
                                    <option value="">All Doctors</option>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <option value="<?= $doctor->doctor_id ?>" 
                                                <?= ($filters['doctor_id'] ?? '') == $doctor->doctor_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="leave_type" class="form-control">
                                    <option value="">All Types</option>
                                    <option value="sick" <?= ($filters['leave_type'] ?? '') === 'sick' ? 'selected' : '' ?>>Sick Leave</option>
                                    <option value="vacation" <?= ($filters['leave_type'] ?? '') === 'vacation' ? 'selected' : '' ?>>Vacation</option>
                                    <option value="personal" <?= ($filters['leave_type'] ?? '') === 'personal' ? 'selected' : '' ?>>Personal</option>
                                    <option value="emergency" <?= ($filters['leave_type'] ?? '') === 'emergency' ? 'selected' : '' ?>>Emergency</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/staff/leaves" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Leaves Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Type</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Total Days</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($leaves)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No leaves found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($leaves as $leave): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($leave->first_name . ' ' . $leave->last_name) ?></td>
                                        <td><?= ucfirst($leave->leave_type) ?></td>
                                        <td><?= format_date($leave->start_date) ?></td>
                                        <td><?= format_date($leave->end_date) ?></td>
                                        <td><?= $leave->total_days ?> days</td>
                                        <td><?= htmlspecialchars(substr($leave->reason ?? '', 0, 30)) ?>...</td>
                                        <td>
                                            <span class="badge badge-<?= $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : ($leave->status === 'cancelled' ? 'secondary' : 'warning')) ?>">
                                                <?= ucfirst($leave->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/staff/leaves/<?= $leave->leave_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($leave->status === 'pending'): ?>
                                                <a href="/staff/leaves/<?= $leave->leave_id ?>/approve" class="btn btn-sm btn-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <a href="/staff/leaves/<?= $leave->leave_id ?>/reject" class="btn btn-sm btn-danger" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($leave->status === 'pending'): ?>
                                                <a href="/staff/leaves/<?= $leave->leave_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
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
