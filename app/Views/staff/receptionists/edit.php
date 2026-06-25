<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Receptionist</h3>
                    <div class="card-tools">
                        <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/staff/receptionists/<?= $receptionist->receptionist_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <h5 class="mb-3">Account Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" 
                                           value="<?= htmlspecialchars($receptionist->email) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="active" <?= $receptionist->user_status === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= $receptionist->user_status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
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
                                           value="<?= htmlspecialchars($receptionist->first_name) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" 
                                           value="<?= htmlspecialchars($receptionist->last_name) ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control" 
                                   value="<?= htmlspecialchars($receptionist->phone ?? '') ?>">
                        </div>

                        <h5 class="mb-3 mt-4">Professional Information</h5>
                        <div class="form-group">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" id="branch_id" class="form-control" required>
                                <option value="">Select Branch</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch->branch_id ?>" 
                                            <?= $receptionist->branch_id == $branch->branch_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($branch->branch_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Receptionist
                            </button>
                            <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
