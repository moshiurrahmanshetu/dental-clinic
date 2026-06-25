<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Doctor Schedules</h3>
                    <div class="card-tools">
                        <a href="/staff/schedules/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Schedule
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/staff/schedules" method="GET" class="mb-3">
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
                                <select name="branch_id" class="form-control">
                                    <option value="">All Branches</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>" 
                                                <?= ($filters['branch_id'] ?? '') == $branch->branch_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($branch->branch_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="day_of_week" class="form-control">
                                    <option value="">All Days</option>
                                    <option value="monday" <?= ($filters['day_of_week'] ?? '') === 'monday' ? 'selected' : '' ?>>Monday</option>
                                    <option value="tuesday" <?= ($filters['day_of_week'] ?? '') === 'tuesday' ? 'selected' : '' ?>>Tuesday</option>
                                    <option value="wednesday" <?= ($filters['day_of_week'] ?? '') === 'wednesday' ? 'selected' : '' ?>>Wednesday</option>
                                    <option value="thursday" <?= ($filters['day_of_week'] ?? '') === 'thursday' ? 'selected' : '' ?>>Thursday</option>
                                    <option value="friday" <?= ($filters['day_of_week'] ?? '') === 'friday' ? 'selected' : '' ?>>Friday</option>
                                    <option value="saturday" <?= ($filters['day_of_week'] ?? '') === 'saturday' ? 'selected' : '' ?>>Saturday</option>
                                    <option value="sunday" <?= ($filters['day_of_week'] ?? '') === 'sunday' ? 'selected' : '' ?>>Sunday</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/staff/schedules" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Schedules Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Branch</th>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Break</th>
                                    <th>Max Appointments</th>
                                    <th>Availability</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($schedules)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No schedules found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($schedule->first_name . ' ' . $schedule->last_name) ?></td>
                                        <td><?= htmlspecialchars($schedule->branch_name) ?></td>
                                        <td><?= ucfirst($schedule->day_of_week) ?></td>
                                        <td><?= $schedule->start_time ?></td>
                                        <td><?= $schedule->end_time ?></td>
                                        <td>
                                            <?php if ($schedule->break_start_time && $schedule->break_end_time): ?>
                                                <?= $schedule->break_start_time ?> - <?= $schedule->break_end_time ?>
                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $schedule->max_appointments ?></td>
                                        <td>
                                            <span class="badge badge-<?= $schedule->is_available ? 'success' : 'secondary' ?>">
                                                <?= $schedule->is_available ? 'Available' : 'Unavailable' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/staff/schedules/<?= $schedule->schedule_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/staff/schedules/<?= $schedule->schedule_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/staff/schedules/<?= $schedule->schedule_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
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
