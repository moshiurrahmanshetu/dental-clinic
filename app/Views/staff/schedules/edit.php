<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Schedule</h3>
                    <div class="card-tools">
                        <a href="/staff/schedules/<?= $schedule->schedule_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/staff/schedules/<?= $schedule->schedule_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="doctor_id">Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                                        <option value="">Select Doctor</option>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?= $doctor->doctor_id ?>" 
                                                    <?= $schedule->doctor_id == $doctor->doctor_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id">Branch <span class="text-danger">*</span></label>
                                    <select name="branch_id" id="branch_id" class="form-control" required>
                                        <option value="">Select Branch</option>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch->branch_id ?>" 
                                                    <?= $schedule->branch_id == $branch->branch_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($branch->branch_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="day_of_week">Day of Week <span class="text-danger">*</span></label>
                            <select name="day_of_week" id="day_of_week" class="form-control" required>
                                <option value="">Select Day</option>
                                <option value="monday" <?= $schedule->day_of_week === 'monday' ? 'selected' : '' ?>>Monday</option>
                                <option value="tuesday" <?= $schedule->day_of_week === 'tuesday' ? 'selected' : '' ?>>Tuesday</option>
                                <option value="wednesday" <?= $schedule->day_of_week === 'wednesday' ? 'selected' : '' ?>>Wednesday</option>
                                <option value="thursday" <?= $schedule->day_of_week === 'thursday' ? 'selected' : '' ?>>Thursday</option>
                                <option value="friday" <?= $schedule->day_of_week === 'friday' ? 'selected' : '' ?>>Friday</option>
                                <option value="saturday" <?= $schedule->day_of_week === 'saturday' ? 'selected' : '' ?>>Saturday</option>
                                <option value="sunday" <?= $schedule->day_of_week === 'sunday' ? 'selected' : '' ?>>Sunday</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="start_time">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" name="start_time" id="start_time" class="form-control" 
                                           value="<?= $schedule->start_time ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="end_time">End Time <span class="text-danger">*</span></label>
                                    <input type="time" name="end_time" id="end_time" class="form-control" 
                                           value="<?= $schedule->end_time ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="max_appointments">Max Appointments</label>
                                    <input type="number" name="max_appointments" id="max_appointments" class="form-control" 
                                           min="1" value="<?= $schedule->max_appointments ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="break_start_time">Break Start Time</label>
                                    <input type="time" name="break_start_time" id="break_start_time" class="form-control" 
                                           value="<?= $schedule->break_start_time ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="break_end_time">Break End Time</label>
                                    <input type="time" name="break_end_time" id="break_end_time" class="form-control" 
                                           value="<?= $schedule->break_end_time ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_available" id="is_available" class="custom-control-input" 
                                       <?= $schedule->is_available ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="is_available">Available for Appointments</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Schedule
                            </button>
                            <a href="/staff/schedules/<?= $schedule->schedule_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
