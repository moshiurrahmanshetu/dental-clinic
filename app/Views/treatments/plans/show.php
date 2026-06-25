<?php
$pageTitle = 'Treatment Plan Details';
$breadcrumbs = ['Treatments', 'Plans', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Treatment Plan Details</h3>
                    <div>
                        <a href="/treatments/plans" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/treatments/plans/<?= $plan->plan_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <?php if (!$plan->patient_approval && $plan->status === 'proposed'): ?>
                            <a href="/treatments/plans/<?= $plan->plan_id ?>/approve" class="btn btn-success">
                                <i class="fas fa-check"></i> Approve
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($plan->plan_name) ?></h4>
                            <p class="text-muted">Plan ID: <?= $plan->plan_id ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= $plan->status === 'completed' ? 'success' : ($plan->status === 'in_progress' ? 'warning' : 'info') ?> fs-6">
                                <?= ucfirst(str_replace('_', ' ', $plan->status)) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Patient</th>
                                    <td><?= isset($plan->patient_name) ? htmlspecialchars($plan->patient_name) : 'N/A' ?></td>
                                    <th>Doctor</th>
                                    <td><?= isset($plan->doctor_name) ? htmlspecialchars($plan->doctor_name) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Diagnosis</th>
                                    <td colspan="3"><?= htmlspecialchars($plan->diagnosis ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Total Estimated Cost</th>
                                    <td><?= format_currency($plan->total_estimated_cost) ?></td>
                                    <th>Total Actual Cost</th>
                                    <td><?= format_currency($plan->total_actual_cost) ?></td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td><?= $plan->discount_percentage ?>% (<?= format_currency($plan->discount_amount) ?>)</td>
                                    <th>Start Date</th>
                                    <td><?= $plan->start_date ? format_date($plan->start_date) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Estimated Completion</th>
                                    <td><?= $plan->estimated_completion_date ? format_date($plan->estimated_completion_date) : 'N/A' ?></td>
                                    <th>Actual Completion</th>
                                    <td><?= $plan->actual_completion_date ? format_date($plan->actual_completion_date) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Patient Approval</th>
                                    <td><?= $plan->patient_approval ? 'Yes' : 'No' ?></td>
                                    <th>Approved At</th>
                                    <td><?= $plan->patient_approved_at ? format_datetime($plan->patient_approved_at) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Notes</th>
                                    <td colspan="3"><?= htmlspecialchars($plan->notes ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Progress</h5>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                                     style="width: 0%" id="progress-bar"></div>
                            </div>
                            <div class="mt-2" id="progress-stats"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Treatment Sessions (<?= count($sessions) ?>)</h5>
                                    <div class="card-tools">
                                        <a href="/treatments/sessions/create?plan_id=<?= $plan->plan_id ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-plus"></i> Add Session
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($sessions)): ?>
                                        <p class="text-muted">No sessions in this plan.</p>
                                    <?php else: ?>
                                        <table class="table table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Treatment</th>
                                                    <th>Tooth</th>
                                                    <th>Duration</th>
                                                    <th>Status</th>
                                                    <th>Cost</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($sessions as $session): ?>
                                                <tr>
                                                    <td><?= format_date($session->session_date) ?> <?= $session->session_time ?></td>
                                                    <td><?= $session->treatment ? htmlspecialchars($session->treatment->treatment_name) : 'N/A' ?></td>
                                                    <td><?= $session->tooth_number ? '#' . htmlspecialchars($session->tooth_number) : 'N/A' ?></td>
                                                    <td><?= $session->duration ?> min</td>
                                                    <td>
                                                        <span class="badge badge-<?= $session->status === 'completed' ? 'success' : ($session->status === 'in_progress' ? 'warning' : 'info') ?>">
                                                            <?= ucfirst($session->status) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= $session->actual_cost ? format_currency($session->actual_cost) : 'N/A' ?></td>
                                                    <td>
                                                        <a href="/treatments/sessions/<?= $session->session_id ?>" class="btn btn-sm btn-info">
                                                            View
                                                        </a>
                                                        <?php if ($session->status === 'scheduled'): ?>
                                                            <a href="/treatments/sessions/<?= $session->session_id ?>/edit" class="btn btn-sm btn-warning">
                                                                Edit
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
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

<?php startSection('scripts'); ?>
<script>
$(document).ready(function() {
    // Load progress
    $.get('/treatments/plans/<?= $plan->plan_id ?>/progress', function(data) {
        if (data.success) {
            const progress = data.progress;
            $('#progress-bar').css('width', progress.percentage + '%');
            $('#progress-bar').text(progress.percentage + '%');
            $('#progress-stats').html(
                '<strong>Total:</strong> ' + progress.total + ' | ' +
                '<strong>Completed:</strong> ' + progress.completed + ' | ' +
                '<strong>In Progress:</strong> ' + progress.in_progress + ' | ' +
                '<strong>Scheduled:</strong> ' + progress.scheduled
            );
        }
    });
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
