<?php
$pageTitle = 'Create User';
$breadcrumbs = ['Settings', 'Create User'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Create User</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">User creation functionality is under development. Please use the Registration page for new patient accounts.</p>
                    <a href="/register" class="btn btn-primary">Go to Registration</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
