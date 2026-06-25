<?php
$pageTitle = 'Role Management';
$breadcrumbs = ['Settings', 'Roles'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Role Management</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">Role management functionality is available in the dedicated Role Management page.</p>
                    <a href="/admin/role-management" class="btn btn-primary">Go to Role Management</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
