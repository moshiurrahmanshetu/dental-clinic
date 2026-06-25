<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Receptionists</h3>
                    <div class="card-tools">
                        <a href="/staff/receptionists/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Receptionist
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form action="/staff/receptionists" method="GET" class="mb-3">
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
                            <div class="col-md-7">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search receptionists..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary">Filter</button>
                                <a href="/staff/receptionists" class="btn btn-link">Clear</a>
                            </div>
                        </div>
                    </form>

                    <!-- Receptionists Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Branch</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($receptionists)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No receptionists found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($receptionists as $receptionist): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($receptionist->first_name . ' ' . $receptionist->last_name) ?></td>
                                        <td><?= htmlspecialchars($receptionist->email) ?></td>
                                        <td><?= htmlspecialchars($receptionist->phone ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($receptionist->branch_name) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $receptionist->user_status === 'active' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($receptionist->user_status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>/edit" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>/delete" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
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
