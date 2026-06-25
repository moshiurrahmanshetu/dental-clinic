<?php
$pageTitle = 'Edit Treatment Plan';
$breadcrumbs = ['Treatments', 'Plans', 'Edit'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Treatment Plan</h3>
                    <a href="/treatments/plans/<?= $plan->plan_id ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/treatments/plans/<?= $plan->plan_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-select" required>
                                        <option value="">Select Patient</option>
                                        <?php foreach ($patients as $patient): ?>
                                            <option value="<?= $patient->patient_id ?>" 
                                                    <?= $plan->patient_id == $patient->patient_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($patient->first_name . ' ' . $patient->last_name) ?> (<?= htmlspecialchars($patient->patient_number) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="doctor_id" class="form-label">Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-select" required>
                                        <option value="">Select Doctor</option>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?= $doctor->doctor_id ?>" 
                                                    <?= $plan->doctor_id == $doctor->doctor_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="plan_name" class="form-label">Plan Name <span class="text-danger">*</span></label>
                            <input type="text" name="plan_name" id="plan_name" class="form-control" 
                                   value="<?= htmlspecialchars($plan->plan_name) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis</label>
                            <textarea name="diagnosis" id="diagnosis" class="form-control" rows="3"><?= htmlspecialchars($plan->diagnosis ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="total_estimated_cost" class="form-label">Total Estimated Cost <span class="text-danger">*</span></label>
                                    <input type="number" name="total_estimated_cost" id="total_estimated_cost" class="form-control" 
                                           step="0.01" min="0" value="<?= $plan->total_estimated_cost ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="discount_percentage" class="form-label">Discount Percentage</label>
                                    <input type="number" name="discount_percentage" id="discount_percentage" class="form-control" 
                                           step="0.1" min="0" max="100" value="<?= $plan->discount_percentage ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" 
                                           value="<?= $plan->start_date ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estimated_completion_date" class="form-label">Estimated Completion Date</label>
                                    <input type="date" name="estimated_completion_date" id="estimated_completion_date" class="form-control" 
                                           value="<?= $plan->estimated_completion_date ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="draft" <?= $plan->status === 'draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="proposed" <?= $plan->status === 'proposed' ? 'selected' : '' ?>>Proposed</option>
                                        <option value="approved" <?= $plan->status === 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="in_progress" <?= $plan->status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="completed" <?= $plan->status === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?= htmlspecialchars($plan->notes ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Treatment Plan
                            </button>
                            <a href="/treatments/plans/<?= $plan->plan_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
