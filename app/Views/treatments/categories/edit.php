<?php
$pageTitle = 'Edit Treatment Category';
$breadcrumbs = ['Treatments', 'Categories', 'Edit'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Treatment Category</h3>
                    <a href="/treatments/categories/<?= $category->category_id ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="/treatments/categories/<?= $category->category_id ?>/update" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="category_name" id="category_name" class="form-control" 
                                   value="<?= htmlspecialchars($category->category_name) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="parent_category_id" class="form-label">Parent Category</label>
                            <select name="parent_category_id" id="parent_category_id" class="form-select">
                                <option value="">None (Root Category)</option>
                                <?php foreach ($parentCategories as $parent): ?>
                                    <option value="<?= $parent->category_id ?>" 
                                            <?= $category->parent_category_id == $parent->category_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($parent->category_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($category->description ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="icon" class="form-label">Icon (FontAwesome class)</label>
                                    <input type="text" name="icon" id="icon" class="form-control" 
                                           value="<?= htmlspecialchars($category->icon ?? '') ?>" placeholder="fas fa-tooth">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="color_code" class="form-label">Color Code</label>
                                    <input type="color" name="color_code" id="color_code" class="form-control form-control-color" 
                                           value="<?= $category->color_code ?? '#000000' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" id="sort_order" class="form-control" 
                                           value="<?= $category->sort_order ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                       <?= $category->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Category
                            </button>
                            <a href="/treatments/categories/<?= $category->category_id ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
