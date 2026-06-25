<?php
$pageTitle = 'Add Treatment Session';
$breadcrumbs = ['Treatments', 'Sessions', 'Add'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Add Treatment Session</h3>
                    <a href="/treatments/sessions" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/treatments/sessions/store" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="plan_id" class="form-label">Treatment Plan</label>
                                    <select name="plan_id" id="plan_id" class="form-select">
                                        <option value="">Select Plan</option>
                                        <?php foreach ($plans as $plan): ?>
                                            <option value="<?= $plan->plan_id ?>" 
                                                    <?= ($_GET['plan_id'] ?? '') == $plan->plan_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($plan->plan_name) ?> - <?= htmlspecialchars($plan->patient->first_name . ' ' . $plan->patient->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-select" required>
                                        <option value="">Select Patient</option>
                                        <?php foreach ($patients as $patient): ?>
                                            <option value="<?= $patient->patient_id ?>">
                                                <?= htmlspecialchars($patient->first_name . ' ' . $patient->last_name) ?> (<?= htmlspecialchars($patient->patient_number) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="doctor_id" class="form-label">Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-select" required>
                                        <option value="">Select Doctor</option>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?= $doctor->doctor_id ?>">
                                                <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="assistant_id" class="form-label">Assistant</label>
                                    <select name="assistant_id" id="assistant_id" class="form-select">
                                        <option value="#">Select Assistant</option>
                                        <?php foreach ($assistants as $assistant): ?>
                                            <option value="<?= $assistant->assistant_id ?>">
                                                <?= htmlspecialchars($assistant->first_name . ' ' . $assistant->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="treatment_id" class="form-label">Treatment <span class="text-danger">*</span></label>
                                    <select name="treatment_id" id="treatment_id" class="form-select" required>
                                        <option value="">Select Treatment</option>
                                        <?php foreach ($treatments as $treatment): ?>
                                            <option value="<?= $treatment->treatment_id ?>">
                                                <?= htmlspecialchars($treatment->treatment_name) ?> - <?= format_currency($treatment->default_price) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="appointment_id" class="form-label">Appointment</label>
                                    <select name="appointment_id" id="appointment_id" class="form-select">
                                        <option value="">Select Appointment</option>
                                        <?php foreach ($appointments as $appointment): ?>
                                            <option value="<?= $appointment->appointment_id ?>">
                                                <?= format_date($appointment->appointment_date) ?> <?= $appointment->start_time ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="duration" class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="duration" id="duration" class="form-control" 
                                           min="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="session_date" class="form-label">Session Date <span class="text-danger">*</span></label>
                                    <input type="date" name="session_date" id="session_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="session_time">Session Time <span class="text-danger">*</span></label>
                                    <input type="time" name="session_time" id="session_time" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="actual_cost" class="form-label">Actual Cost</label>
                                    <input type="number" name="actual_cost" id="actual_cost" class="form-control" 
                                           step="0.01" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tooth_number" class="form-label">Tooth Number</label>
                                    <input type="text" name="tooth_number" id="tooth_number" class="form-control" 
                                           placeholder="e.g., 14, 18, 24">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tooth_position" class="form-label">Tooth Position</label>
                                    <select name="tooth_position" id="tooth_position" class="form-select">
                                        <option value="">Select Position</option>
                                        <option value="upper_right">Upper Right</option>
                                        <option value="upper_left">Upper Left</option>
                                        <option value="lower_right">Lower Right</option>
                                        <option value="lower_left">Lower Left</option>
                                        <option value="front">Front</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="clinical_notes" class="form-label">Clinical Notes</label>
                            <textarea name="clinical_notes" id="clinical_notes" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Session
                            </button>
                            <a href="/treatments/sessions" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
