<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Leave Details</h3>
                    <div class="card-tools">
                        <a href="/staff/leaves" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <?php if ($leave->status === 'pending'): ?>
                            <a href="/staff/leaves/<?= $leave->leave_id ?>/edit" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= ucfirst($leave->leave_type) ?> Leave</h4>
                            <p class="text-muted">Leave ID: <?= $leave->leave_id ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : ($leave->status === 'cancelled' ? 'secondary' : 'warning')) ?> badge-lg">
                                <?= ucfirst($leave->status) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Doctor</th>
                                    <td><?= htmlspecialchars($leave->first_name . ' ' . $leave->last_name) ?></td>
                                    <th>Leave Type</th>
                                    <td><?= ucfirst($leave->leave_type) ?></td>
                                </tr>
                                <tr>
                                    <th>Start Date</th>
                                    <td><?= format_date($leave->start_date) ?></td>
                                    <th>End Date</th>
                                    <td><?= format_date($leave->end_date) ?></td>
                                </tr>
                                <tr>
                                    <th>Total Days</th>
                                    <td><?= $leave->total_days ?> days</td>
                                    <th>Status</th>
                                    <td><?= ucfirst($leave->status) ?></td>
                                </tr>
                                <tr>
                                    <th>Reason</th>
                                    <td colspan="3"><?= htmlspecialchars($leave->reason) ?></td>
                                </tr>
                                <?php if ($leave->status === 'approved'): ?>
                                <tr>
                                    <th>Approved By</th>
                                    <td><?= htmlspecialchars($leave->approver_name ?? 'N/A') ?></td>
                                    <th>Approved At</th>
                                    <td><?= $leave->approved_at ? format_datetime($leave->approved_at) : 'N/A' ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($leave->status === 'rejected'): ?>
                                <tr>
                                    <th>Rejection Reason</th>
                                    <td colspan="3"><?= htmlspecialchars($leave->rejection_reason ?? 'N/A') ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
