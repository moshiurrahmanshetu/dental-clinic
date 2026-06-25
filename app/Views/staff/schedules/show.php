<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Schedule Details</h3>
                    <div class="card-tools">
                        <a href="/staff/schedules" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/staff/schedules/<?= $schedule->schedule_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= ucfirst($schedule->day_of_week) ?> Schedule</h4>
                            <p class="text-muted">Schedule ID: <?= $schedule->schedule_id ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $schedule->is_available ? 'success' : 'secondary' ?> badge-lg">
                                <?= $schedule->is_available ? 'Available' : 'Unavailable' ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Doctor</th>
                                    <td><?= htmlspecialchars($schedule->first_name . ' ' . $schedule->last_name) ?></td>
                                    <th>Branch</th>
                                    <td><?= htmlspecialchars($schedule->branch_name) ?></td>
                                </tr>
                                <tr>
                                    <th>Day of Week</th>
                                    <td><?= ucfirst($schedule->day_of_week) ?></td>
                                    <th>Availability</th>
                                    <td><?= $schedule->is_available ? 'Available' : 'Unavailable' ?></td>
                                </tr>
                                <tr>
                                    <th>Start Time</th>
                                    <td><?= $schedule->start_time ?></td>
                                    <th>End Time</th>
                                    <td><?= $schedule->end_time ?></td>
                                </tr>
                                <tr>
                                    <th>Break Start</th>
                                    <td><?= $schedule->break_start_time ?: 'N/A' ?></td>
                                    <th>Break End</th>
                                    <td><?= $schedule->break_end_time ?: 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Max Appointments</th>
                                    <td><?= $schedule->max_appointments ?></td>
                                    <th>Working Hours</th>
                                    <td>
                                        <?php 
                                        $start = strtotime($schedule->start_time);
                                        $end = strtotime($schedule->end_time);
                                        $hours = round(($end - $start) / 3600, 1);
                                        echo $hours . ' hours';
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
