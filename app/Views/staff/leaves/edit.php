<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Leave Request</h3>
                    <div class="card-tools">
                        <a href="/staff/leaves/<?= $leave->leave_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($leave->status !== 'pending'): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> This leave request has already been <?= $leave->status ?> and cannot be edited.
                        </div>
                    <?php else: ?>
                    <form action="/staff/leaves/<?= $leave->leave_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label for="doctor_id">Doctor <span class="text-danger">*</span></label>
                            <select name="doctor_id" id="doctor_id" class="form-control" required>
                                <option value="">Select Doctor</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?= $doctor->doctor_id ?>" 
                                            <?= $leave->doctor_id == $doctor->doctor_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="leave_type">Leave Type <span class="text-danger">*</span></label>
                            <select name="leave_type" id="leave_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="sick" <?= $leave->leave_type === 'sick' ? 'selected' : '' ?>>Sick Leave</option>
                                <option value="vacation" <?= $leave->leave_type === 'vacation' ? 'selected' : '' ?>>Vacation</option>
                                <option value="personal" <?= $leave->leave_type === 'personal' ? 'selected' : '' ?>>Personal</option>
                                <option value="emergency" <?= $leave->leave_type === 'emergency' ? 'selected' : '' ?>>Emergency</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" 
                                           value="<?= $leave->start_date ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date <span class="text-danger">*</span></label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" 
                                           value="<?= $leave->end_date ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="reason">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="3" required><?= htmlspecialchars($leave->reason) ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Leave Request
                            </button>
                            <a href="/staff/leaves/<?= $leave->leave_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
