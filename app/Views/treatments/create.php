<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Add Treatment</h3>
                    <div class="card-tools">
                        <a href="/treatments" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/treatments/store" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category->category_id ?>">
                                        <?= htmlspecialchars($category->category_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="treatment_code">Treatment Code</label>
                            <input type="text" name="treatment_code" id="treatment_code" class="form-control" 
                                   placeholder="Auto-generated if empty">
                        </div>

                        <div class="form-group">
                            <label for="treatment_name">Treatment Name <span class="text-danger">*</span></label>
                            <input type="text" name="treatment_name" id="treatment_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="default_price">Default Price <span class="text-danger">*</span></label>
                                    <input type="number" name="default_price" id="default_price" class="form-control" 
                                           step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="default_duration">Default Duration (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="default_duration" id="default_duration" class="form-control" 
                                           min="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Requirements</label>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_doctor" id="requires_doctor" class="custom-control-input" checked>
                                <label class="custom-control-label" for="requires_doctor">Requires Doctor</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_assistant" id="requires_assistant" class="custom-control-input">
                                <label class="custom-control-label" for="requires_assistant">Requires Assistant</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_anesthesia" id="requires_anesthesia" class="custom-control-input">
                                <label class="custom-control-label" for="requires_anesthesia">Requires Anesthesia</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_active" id="is_active" class="custom-control-input" checked>
                                <label class="custom-control-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Treatment
                            </button>
                            <a href="/treatments" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
