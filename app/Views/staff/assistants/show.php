<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Assistant Details</h3>
                    <div class="card-tools">
                        <a href="/staff/assistants" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/staff/assistants/<?= $assistant->assistant_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($assistant->first_name . ' ' . $assistant->last_name) ?></h4>
                            <p class="text-muted">Assistant ID: <?= $assistant->assistant_id ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $assistant->is_available ? 'success' : 'secondary' ?> badge-lg">
                                <?= $assistant->is_available ? 'Available' : 'Unavailable' ?>
                            </span>
                            <span class="badge badge-<?= $assistant->user_status === 'active' ? 'success' : 'danger' ?> badge-lg">
                                <?= ucfirst($assistant->user_status) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($assistant->email) ?></td>
                                    <th>Phone</th>
                                    <td><?= htmlspecialchars($assistant->phone ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Branch</th>
                                    <td><?= htmlspecialchars($assistant->branch_name) ?></td>
                                    <th>Specialization</th>
                                    <td><?= htmlspecialchars($assistant->specialization ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>License Number</th>
                                    <td><?= htmlspecialchars($assistant->license_number ?? 'N/A') ?></td>
                                    <th>Certification</th>
                                    <td><?= htmlspecialchars($assistant->certification ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Years of Experience</th>
                                    <td><?= $assistant->years_of_experience ?> years</td>
                                    <th>Availability</th>
                                    <td><?= $assistant->is_available ? 'Available' : 'Unavailable' ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Statistics</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Total Appointments</th>
                                            <td><?= $assistant->appointments ? count($assistant->appointments()) : 0 ?></td>
                                        </tr>
                                        <tr>
                                            <th>Treatment Sessions</th>
                                            <td><?= $assistant->treatmentSessions ? count($assistant->treatmentSessions()) : 0 ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
