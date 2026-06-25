<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Assistants</h3>
                    <div class="card-tools">
                        <a href="/staff/assistants/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Assistant
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/staff/assistants" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="branch_id" class="form-control">
                                    <option value="">All Branches</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>" 
                                                <?= ($filters['branch_id'] ?? '') == $branch->branch_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($branch->branch_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="is_available" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="1" <?= ($filters['is_available'] ?? '') === '1' ? 'selected' : '' ?>>Available</option>
                                    <option value="0" <?= ($filters['is_available'] ?? '') === '0' ? 'selected' : '' ?>>Unavailable</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search assistants..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/staff/assistants" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Assistants Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Branch</th>
                                    <th>Specialization</th>
                                    <th>Experience</th>
                                    <th>Availability</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($assistants)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No assistants found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($assistants as $assistant): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($assistant->first_name . ' ' . $assistant->last_name) ?></td>
                                        <td><?= htmlspecialchars($assistant->email) ?></td>
                                        <td><?= htmlspecialchars($assistant->branch_name) ?></td>
                                        <td><?= htmlspecialchars($assistant->specialization ?? 'N/A') ?></td>
                                        <td><?= $assistant->years_of_experience ?> years</td>
                                        <td>
                                            <span class="badge badge-<?= $assistant->is_available ? 'success' : 'secondary' ?>">
                                                <?= $assistant->is_available ? 'Available' : 'Unavailable' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $assistant->user_status === 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($assistant->user_status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/staff/assistants/<?= $assistant->assistant_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/staff/assistants/<?= $assistant->assistant_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/staff/assistants/<?= $assistant->assistant_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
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
