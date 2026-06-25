<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Treatments</h3>
                    <div class="card-tools">
                        <a href="/treatments/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Treatment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/treatments" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="category_id" class="form-control">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>" 
                                                <?= ($filters['category_id'] ?? '') == $category->category_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category->category_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="is_active" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="1" <?= ($filters['is_active'] ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= ($filters['is_active'] ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search treatments..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/treatments" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Treatments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Duration</th>
                                    <th>Requirements</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($treatments)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No treatments found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($treatments as $treatment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($treatment->treatment_code) ?></td>
                                        <td><?= htmlspecialchars($treatment->treatment_name) ?></td>
                                        <td><?= $treatment->category ? htmlspecialchars($treatment->category->category_name) : 'N/A' ?></td>
                                        <td><?= format_currency($treatment->default_price) ?></td>
                                        <td><?= $treatment->default_duration ?> min</td>
                                        <td>
                                            <?php if ($treatment->requires_doctor): ?><span class="badge badge-info">Doctor</span><?php endif; ?>
                                            <?php if ($treatment->requires_assistant): ?><span class="badge badge-warning">Assistant</span><?php endif; ?>
                                            <?php if ($treatment->requires_anesthesia): ?><span class="badge badge-danger">Anesthesia</span><?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $treatment->is_active ? 'success' : 'secondary' ?>">
                                                <?= $treatment->is_active ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/treatments/<?= $treatment->treatment_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/treatments/<?= $treatment->treatment_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/treatments/<?= $treatment->treatment_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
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
