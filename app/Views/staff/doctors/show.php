<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Doctor Details</h3>
                    <div class="card-tools">
                        <a href="/staff/doctors" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/staff/doctors/<?= $doctor->doctor_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?></h4>
                            <p class="text-muted">Doctor ID: <?= $doctor->doctor_id ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $doctor->is_available ? 'success' : 'secondary' ?> badge-lg">
                                <?= $doctor->is_available ? 'Available' : 'Unavailable' ?>
                            </span>
                            <span class="badge badge-<?= $doctor->user_status === 'active' ? 'success' : 'danger' ?> badge-lg">
                                <?= ucfirst($doctor->user_status) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($doctor->email) ?></td>
                                    <th>Phone</th>
                                    <td><?= htmlspecialchars($doctor->phone ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Branch</th>
                                    <td><?= htmlspecialchars($doctor->branch_name) ?></td>
                                    <th>Specialization</th>
                                    <td><?= htmlspecialchars($doctor->specialization ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>License Number</th>
                                    <td><?= htmlspecialchars($doctor->license_number ?? 'N/A') ?></td>
                                    <th>License Expiry</th>
                                    <td><?= $doctor->license_expiry_date ? format_date($doctor->license_expiry_date) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Education</th>
                                    <td colspan="3"><?= htmlspecialchars($doctor->education ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Years of Experience</th>
                                    <td><?= $doctor->years_of_experience ?> years</td>
                                    <th>Consultation Fee</th>
                                    <td><?= format_currency($doctor->consultation_fee ?? 0) ?></td>
                                </tr>
                                <tr>
                                    <th>Commission Rate</th>
                                    <td><?= $doctor->commission_rate ?>%</td>
                                    <th>Rating</th>
                                    <td>
                                        <?php if ($doctor->rating > 0): ?>
                                            <?= $doctor->rating ?>/5 (<?= $doctor->total_reviews ?> reviews)
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Bio</th>
                                    <td colspan="3"><?= htmlspecialchars($doctor->bio ?? 'N/A') ?></td>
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
                                            <td><?= $doctor->appointments ? count($doctor->appointments()) : 0 ?></td>
                                        </tr>
                                        <tr>
                                            <th>Treatment Sessions</th>
                                            <td><?= $doctor->treatmentSessions ? count($doctor->treatmentSessions()) : 0 ?></td>
                                        </tr>
                                        <tr>
                                            <th>Treatment Plans</th>
                                            <td><?= $doctor->treatmentPlans ? count($doctor->treatmentPlans()) : 0 ?></td>
                                        </tr>
                                        <tr>
                                            <th>Prescriptions</th>
                                            <td><?= $doctor->prescriptions ? count($doctor->prescriptions()) : 0 ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Schedule</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($doctor->schedules && !empty($doctor->schedules())): ?>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Day</th>
                                                    <th>Start</th>
                                                    <th>End</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($doctor->schedules() as $schedule): ?>
                                                <tr>
                                                    <td><?= ucfirst($schedule->day_of_week) ?></td>
                                                    <td><?= $schedule->start_time ?></td>
                                                    <td><?= $schedule->end_time ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php else: ?>
                                        <p class="text-muted">No schedule configured</p>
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
<?php endSection(); ?>
