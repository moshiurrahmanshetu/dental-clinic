<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Treatment</h3>
                    <div class="card-tools">
                        <a href="/treatments/<?= $treatment->treatment_id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/treatments/<?= $treatment->treatment_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category->category_id ?>" 
                                            <?= $treatment->category_id == $category->category_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category->category_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="treatment_code">Treatment Code</label>
                            <input type="text" name="treatment_code" id="treatment_code" class="form-control" 
                                   value="<?= htmlspecialchars($treatment->treatment_code) ?>">
                        </div>

                        <div class="form-group">
                            <label for="treatment_name">Treatment Name <span class="text-danger">*</span></label>
                            <input type="text" name="treatment_name" id="treatment_name" class="form-control" 
                                   value="<?= htmlspecialchars($treatment->treatment_name) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($treatment->description ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="default_price">Default Price <span class="text-danger">*</span></label>
                                    <input type="number" name="default_price" id="default_price" class="form-control" 
                                           step="0.01" min="0" value="<?= $treatment->default_price ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="default_duration">Default Duration (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="default_duration" id="default_duration" class="form-control" 
                                           min="1" value="<?= $treatment->default_duration ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Requirements</label>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_doctor" id="requires_doctor" class="custom-control-input" 
                                       <?= $treatment->requires_doctor ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="requires_doctor">Requires Doctor</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_assistant" id="requires_assistant" class="custom-control-input" 
                                       <?= $treatment->requires_assistant ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="requires_assistant">Requires Assistant</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="requires_anesthesia" id="requires_anesthesia" class="custom-control-input" 
                                       <?= $treatment->requires_anesthesia ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="requires_anesthesia">Requires Anesthesia</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_active" id="is_active" class="custom-control-input" 
                                       <?= $treatment->is_active ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Treatment
                            </button>
                            <a href="/treatments/<?= $treatment->treatment_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
