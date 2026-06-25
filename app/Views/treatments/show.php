<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Treatment Details</h3>
                    <div class="card-tools">
                        <a href="/treatments" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/treatments/<?= $treatment->treatment_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($treatment->treatment_name) ?></h4>
                            <p class="text-muted">Code: <?= htmlspecialchars($treatment->treatment_code) ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $treatment->is_active ? 'success' : 'secondary' ?> badge-lg">
                                <?= $treatment->is_active ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Category</th>
                                    <td><?= $treatment->category ? htmlspecialchars($treatment->category->category_name) : 'N/A' ?></td>
                                    <th>Default Price</th>
                                    <td><?= format_currency($treatment->default_price) ?></td>
                                </tr>
                                <tr>
                                    <th>Default Duration</th>
                                    <td><?= $treatment->default_duration ?> minutes</td>
                                    <th>Description</th>
                                    <td><?= htmlspecialchars($treatment->description ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Requires Doctor</th>
                                    <td><?= $treatment->requires_doctor ? 'Yes' : 'No' ?></td>
                                    <th>Requires Assistant</th>
                                    <td><?= $treatment->requires_assistant ? 'Yes' : 'No' ?></td>
                                </tr>
                                <tr>
                                    <th>Requires Anesthesia</th>
                                    <td><?= $treatment->requires_anesthesia ? 'Yes' : 'No' ?></td>
                                    <th>Total Sessions</th>
                                    <td><?= count($treatment->sessions()) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h5>Treatment Sessions (<?= count($treatment->sessions()) ?>)</h5>
                            <?php if (empty($treatment->sessions())): ?>
                                <p class="text-muted">No sessions recorded for this treatment.</p>
                            <?php else: ?>
                                <table class="table table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Patient</th>
                                            <th>Doctor</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($treatment->sessions() as $session): ?>
                                        <tr>
                                            <td><?= format_date($session->session_date) ?></td>
                                            <td><?= htmlspecialchars($session->patient->first_name . ' ' . $session->patient->last_name) ?></td>
                                            <td><?= htmlspecialchars($session->doctor->first_name . ' ' . $session->doctor->last_name) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $session->status === 'completed' ? 'success' : ($session->status === 'in_progress' ? 'warning' : 'info') ?>">
                                                    <?= ucfirst($session->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/treatments/sessions/<?= $session->session_id ?>" class="btn btn-sm btn-info">
                                                    View
                                                </a>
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
<?php endSection(); ?>
