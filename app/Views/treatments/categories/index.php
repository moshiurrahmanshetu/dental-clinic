<?php
$pageTitle = 'Treatment Categories';
$breadcrumbs = ['Treatments', 'Categories'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Treatment Categories</h3>
                    <a href="/treatments/categories/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Category
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Parent</th>
                                    <th>Treatments</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($categories)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No categories found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-folder" style="color: <?= $category->color_code ?? '#000' ?>"></i>
                                            <?= htmlspecialchars($category->category_name) ?>
                                        </td>
                                        <td><?= htmlspecialchars($category->category_slug) ?></td>
                                        <td><?= $category->parent_category_id ? 'Subcategory' : 'Root' ?></td>
                                        <td><?= isset($category->treatment_count) ? $category->treatment_count : 0 ?></td>
                                        <td><?= $category->sort_order ?? 0 ?></td>
                                        <td>
                                            <span class="badge bg-<?= $category->is_active ? 'success' : 'secondary' ?>">
                                                <?= $category->is_active ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/treatments/categories/<?= $category->category_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/treatments/categories/<?= $category->category_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/treatments/categories/<?= $category->category_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
