<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Assistant</h3>
                    <div class="card-tools">
                        <a href="/staff/assistants/<?= $assistant->assistant_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/staff/assistants/<?= $assistant->assistant_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <h5 class="mb-3">Account Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->email) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="active" <?= $assistant->user_status === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= $assistant->user_status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password (leave blank to keep current)</label>
                            <input type="password" name="password" id="password" class="form-control" minlength="8">
                        </div>

                        <h5 class="mb-3 mt-4">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->first_name) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->last_name) ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control" 
                                   value="<?= htmlspecialchars($assistant->phone ?? '') ?>">
                        </div>

                        <h5 class="mb-3 mt-4">Professional Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id">Branch <span class="text-danger">*</span></label>
                                    <select name="branch_id" id="branch_id" class="form-control" required>
                                        <option value="">Select Branch</option>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch->branch_id ?>" 
                                                    <?= $assistant->branch_id == $branch->branch_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($branch->branch_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="specialization">Specialization</label>
                                    <input type="text" name="specialization" id="specialization" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->specialization ?? '') ?>" 
                                           placeholder="e.g., Dental Hygiene, Orthodontic Assistant">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="license_number">License Number</label>
                                    <input type="text" name="license_number" id="license_number" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->license_number ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="certification">Certification</label>
                                    <input type="text" name="certification" id="certification" class="form-control" 
                                           value="<?= htmlspecialchars($assistant->certification ?? '') ?>" 
                                           placeholder="e.g., CDA, RDA">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="years_of_experience">Years of Experience</label>
                            <input type="number" name="years_of_experience" id="years_of_experience" class="form-control" 
                                   min="0" value="<?= $assistant->years_of_experience ?>">
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_available" id="is_available" class="custom-control-input" 
                                       <?= $assistant->is_available ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="is_available">Available for Appointments</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Assistant
                            </button>
                            <a href="/staff/assistants/<?= $assistant->assistant_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
