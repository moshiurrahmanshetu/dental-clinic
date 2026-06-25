<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Receptionist Details</h3>
                    <div class="card-tools">
                        <a href="/staff/receptionists" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/staff/receptionists/<?= $receptionist->receptionist_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4><?= htmlspecialchars($receptionist->first_name . ' ' . $receptionist->last_name) ?></h4>
                            <p class="text-muted">Receptionist ID: <?= $receptionist->receptionist_id ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <span class="badge badge-<?= $receptionist->user_status === 'active' ? 'success' : 'danger' ?> badge-lg">
                                <?= ucfirst($receptionist->user_status) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($receptionist->email) ?></td>
                                    <th>Phone</th>
                                    <td><?= htmlspecialchars($receptionist->phone ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Branch</th>
                                    <td colspan="3"><?= htmlspecialchars($receptionist->branch_name) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
