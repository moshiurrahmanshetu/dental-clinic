<?php
$pageTitle = 'Edit Prescription';
$breadcrumbs = ['Treatments', 'Prescriptions', 'Edit'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Prescription</h3>
                    <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/treatments/prescriptions/<?= $prescription->prescription_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-select" required>
                                        <option value="">Select Patient</option>
                                        <?php foreach ($patients as $patient): ?>
                                            <option value="<?= $patient->patient_id ?>" 
                                                    <?= $prescription->patient_id == $patient->patient_id ? 'selected' : '' ?>>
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
                                                    <?= $prescription->doctor_id == $doctor->doctor_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($doctor->first_name . ' ' . $doctor->last_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="appointment_id" class="form-label">Appointment</label>
                            <select name="appointment_id" id="appointment_id" class="form-select">
                                <option value="">Select Appointment</option>
                                <?php foreach ($appointments as $appointment): ?>
                                    <option value="<?= $appointment->appointment_id ?>" 
                                            <?= $prescription->appointment_id == $appointment->appointment_id ? 'selected' : '' ?>>
                                        <?= format_date($appointment->appointment_date) ?> <?= $appointment->start_time ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis</label>
                            <textarea name="diagnosis" id="diagnosis" class="form-control" rows="3"><?= htmlspecialchars($prescription->diagnosis ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Prescription Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="5" placeholder="Enter medications, dosages, and instructions..."><?= htmlspecialchars($prescription->notes ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                       <?= $prescription->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Prescription
                            </button>
                            <a href="/treatments/prescriptions/<?= $prescription->prescription_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
