<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Register New Patient</h3>
                    <div class="card-tools">
                        <a href="/patients" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/patients/store" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <!-- Personal Information -->
                        <h5 class="mb-3">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control" required
                                           value="<?= old('first_name') ?>">
                                    <?php if (View::hasError('first_name')): ?>
                                        <small class="text-danger"><?= View::error('first_name') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" required
                                           value="<?= old('last_name') ?>">
                                    <?php if (View::hasError('last_name')): ?>
                                        <small class="text-danger"><?= View::error('last_name') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required
                                           value="<?= old('date_of_birth') ?>">
                                    <?php if (View::hasError('date_of_birth')): ?>
                                        <small class="text-danger"><?= View::error('date_of_birth') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="gender">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-control" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                                        <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                                        <option value="other" <?= old('gender') === 'other' ? 'selected' : '' ?>>Other</option>
                                    </select>
                                    <?php if (View::hasError('gender')): ?>
                                        <small class="text-danger"><?= View::error('gender') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="blood_type">Blood Type</label>
                                    <select name="blood_type" id="blood_type" class="form-control">
                                        <option value="">Select Blood Type</option>
                                        <option value="A+" <?= old('blood_type') === 'A+' ? 'selected' : '' ?>>A+</option>
                                        <option value="A-" <?= old('blood_type') === 'A-' ? 'selected' : '' ?>>A-</option>
                                        <option value="B+" <?= old('blood_type') === 'B+' ? 'selected' : '' ?>>B+</option>
                                        <option value="B-" <?= old('blood_type') === 'B-' ? 'selected' : '' ?>>B-</option>
                                        <option value="AB+" <?= old('blood_type') === 'AB+' ? 'selected' : '' ?>>AB+</option>
                                        <option value="AB-" <?= old('blood_type') === 'AB-' ? 'selected' : '' ?>>AB-</option>
                                        <option value="O+" <?= old('blood_type') === 'O+' ? 'selected' : '' ?>>O+</option>
                                        <option value="O-" <?= old('blood_type') === 'O-' ? 'selected' : '' ?>>O-</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                           value="<?= old('email') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" id="phone" class="form-control" required
                                           value="<?= old('phone') ?>">
                                    <?php if (View::hasError('phone')): ?>
                                        <small class="text-danger"><?= View::error('phone') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="photo">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                            <small class="text-muted">Upload patient photo (optional)</small>
                        </div>

                        <!-- Address -->
                        <h5 class="mb-3 mt-4">Address</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address_line1">Address Line 1</label>
                                    <input type="text" name="address_line1" id="address_line1" class="form-control"
                                           value="<?= old('address_line1') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address_line2">Address Line 2</label>
                                    <input type="text" name="address_line2" id="address_line2" class="form-control"
                                           value="<?= old('address_line2') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" name="city" id="city" class="form-control"
                                           value="<?= old('city') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" name="state" id="state" class="form-control"
                                           value="<?= old('state') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="zip_code">Zip Code</label>
                                    <input type="text" name="zip_code" id="zip_code" class="form-control"
                                           value="<?= old('zip_code') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <h5 class="mb-3 mt-4">Emergency Contact</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_name">Contact Name</label>
                                    <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control"
                                           value="<?= old('emergency_contact_name') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_phone">Contact Phone</label>
                                    <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control"
                                           value="<?= old('emergency_contact_phone') ?>">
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
                                              placeholder="List any known allergies"><?= old('allergies') ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medical_conditions">Medical Conditions</label>
                                    <textarea name="medical_conditions" id="medical_conditions" class="form-control" rows="2"
                                              placeholder="List any chronic medical conditions"><?= old('medical_conditions') ?></textarea>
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
                                           value="<?= old('insurance_provider') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="insurance_policy_number">Policy Number</label>
                                    <input type="text" name="insurance_policy_number" id="insurance_policy_number" class="form-control"
                                           value="<?= old('insurance_policy_number') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="form-group mt-4">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"
                                      placeholder="Any additional notes"><?= old('notes') ?></textarea>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Register Patient
                            </button>
                            <a href="/patients" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
