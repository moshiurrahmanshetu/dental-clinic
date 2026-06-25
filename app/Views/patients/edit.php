<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Patient</h3>
                    <div class="card-tools">
                        <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/<?= $patient->patient_id ?>/update" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <!-- Personal Information -->
                        <h5 class="mb-3">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control" required
                                           value="<?= htmlspecialchars($patient->first_name) ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" required
                                           value="<?= htmlspecialchars($patient->last_name) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required
                                           value="<?= htmlspecialchars($patient->date_of_birth) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="gender">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-control" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" <?= $patient->gender === 'male' ? 'selected' : '' ?>>Male</option>
                                        <option value="female" <?= $patient->gender === 'female' ? 'selected' : '' ?>>Female</option>
                                        <option value="other" <?= $patient->gender === 'other' ? 'selected' : '' ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="blood_type">Blood Type</label>
                                    <select name="blood_type" id="blood_type" class="form-control">
                                        <option value="">Select Blood Type</option>
                                        <option value="A+" <?= $patient->blood_type === 'A+' ? 'selected' : '' ?>>A+</option>
                                        <option value="A-" <?= $patient->blood_type === 'A-' ? 'selected' : '' ?>>A-</option>
                                        <option value="B+" <?= $patient->blood_type === 'B+' ? 'selected' : '' ?>>B+</option>
                                        <option value="B-" <?= $patient->blood_type === 'B-' ? 'selected' : '' ?>>B-</option>
                                        <option value="AB+" <?= $patient->blood_type === 'AB+' ? 'selected' : '' ?>>AB+</option>
                                        <option value="AB-" <?= $patient->blood_type === 'AB-' ? 'selected' : '' ?>>AB-</option>
                                        <option value="O+" <?= $patient->blood_type === 'O+' ? 'selected' : '' ?>>O+</option>
                                        <option value="O-" <?= $patient->blood_type === 'O-' ? 'selected' : '' ?>>O-</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                           value="<?= htmlspecialchars($patient->email ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" id="phone" class="form-control" required
                                           value="<?= htmlspecialchars($patient->phone) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="photo">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                            <?php if ($patient->photo_path): ?>
                                <small class="text-muted">Current: <?= htmlspecialchars($patient->photo_path) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="active" <?= $patient->status === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $patient->status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <!-- Emergency Contact -->
                        <h5 class="mb-3 mt-4">Emergency Contact</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_name">Contact Name</label>
                                    <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control"
                                           value="<?= htmlspecialchars($patient->emergency_contact_name ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_phone">Contact Phone</label>
                                    <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control"
                                           value="<?= htmlspecialchars($patient->emergency_contact_phone ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Medical Information -->
                        <h5 class="mb-3 mt-4">Medical Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="allergies">Allergies</label>
                                    <textarea name="allergies" id="allergies" class="form-control" rows="2"
                                              placeholder="List any known allergies"><?= htmlspecialchars($patient->allergies ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medical_conditions">Medical Conditions</label>
                                    <textarea name="medical_conditions" id="medical_conditions" class="form-control" rows="2"
                                              placeholder="List any chronic medical conditions"><?= htmlspecialchars($patient->medical_conditions ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Insurance -->
                        <h5 class="mb-3 mt-4">Insurance Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="insurance_provider">Insurance Provider</label>
                                    <input type="text" name="insurance_provider" id="insurance_provider" class="form-control"
                                           value="<?= htmlspecialchars($patient->insurance_provider ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="insurance_policy_number">Policy Number</label>
                                    <input type="text" name="insurance_policy_number" id="insurance_policy_number" class="form-control"
                                           value="<?= htmlspecialchars($patient->insurance_policy_number ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="form-group mt-4">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"
                                      placeholder="Any additional notes"><?= htmlspecialchars($patient->notes ?? '') ?></textarea>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Patient
                            </button>
                            <a href="/patients/<?= $patient->patient_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
