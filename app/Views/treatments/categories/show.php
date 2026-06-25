<?php
$pageTitle = 'Category Details';
$breadcrumbs = ['Treatments', 'Categories', 'Details'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Category Details</h3>
                    <div>
                        <a href="/treatments/categories" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/treatments/categories/<?= $category->category_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>
                                <i class="fas fa-folder" style="color: <?= $category->color_code ?? '#000' ?>"></i>
                                <?= htmlspecialchars($category->category_name) ?>
                            </h4>
                            <p class="text-muted">Slug: <?= htmlspecialchars($category->category_slug) ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="badge bg-<?= $category->is_active ? 'success' : 'secondary' ?> fs-6">
                                <?= $category->is_active ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Parent Category</th>
                                    <td><?= isset($category->parent_name) ? htmlspecialchars($category->parent_name) : 'Root Category' ?></td>
                                    <th>Sort Order</th>
                                    <td><?= $category->sort_order ?? 0 ?></td>
                                </tr>
                                <tr>
                                    <th>Icon</th>
                                    <td><?= $category->icon ? '<i class="' . htmlspecialchars($category->icon) . '"></i> ' . htmlspecialchars($category->icon) : 'N/A' ?></td>
                                    <th>Color Code</th>
                                    <td>
                                        <span style="display:inline-block;width:20px;height:20px;background-color:<?= $category->color_code ?>;border:1px solid #ccc;"></span>
                                        <?= htmlspecialchars($category->color_code) ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td colspan="3"><?= htmlspecialchars($category->description ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Treatments in this Category (<?= isset($treatments) ? count($treatments) : 0 ?>)</h5>
                            <?php if (empty($treatments)): ?>
                                <p class="text-muted">No treatments in this category.</p>
                            <?php else: ?>
                                <table class="table table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>Price</th>
                                            <th>Duration</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($treatments as $treatment): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($treatment->treatment_code) ?></td>
                                            <td><?= htmlspecialchars($treatment->treatment_name) ?></td>
                                            <td><?= format_currency($treatment->default_price) ?></td>
                                            <td><?= $treatment->default_duration ?> min</td>
                                            <td>
                                                <span class="badge bg-<?= $treatment->is_active ? 'success' : 'secondary' ?>">
                                                    <?= $treatment->is_active ? 'Active' : 'Inactive' ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (isset($subcategories) && !empty($subcategories)): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Subcategories (<?= count($subcategories) ?>)</h5>
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Treatments</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subcategories as $subcategory): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($subcategory->category_name) ?></td>
                                        <td><?= htmlspecialchars($subcategory->category_slug) ?></td>
                                        <td><?= isset($subcategory->treatment_count) ? $subcategory->treatment_count : 0 ?></td>
                                        <td>
                                            <span class="badge bg-<?= $subcategory->is_active ? 'success' : 'secondary' ?>">
                                                <?= $subcategory->is_active ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
