<?php
$pageTitle = 'Clinic Settings';
$breadcrumbs = ['Settings', 'Clinic'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Clinic Settings</h3>
                </div>
                <div class="card-body">
                    <form action="/settings/clinic/update" method="POST">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Clinic Name</label>
                                <input type="text" name="clinic_name" class="form-control" value="<?= htmlspecialchars($settings['clinic_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="clinic_phone" class="form-control" value="<?= htmlspecialchars($settings['clinic_phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="clinic_email" class="form-control" value="<?= htmlspecialchars($settings['clinic_email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Website</label>
                                <input type="url" name="clinic_website" class="form-control" value="<?= htmlspecialchars($settings['clinic_website'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">License Number</label>
                                <input type="text" name="clinic_license" class="form-control" value="<?= htmlspecialchars($settings['clinic_license'] ?? '') ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="clinic_address" class="form-control" rows="3"><?= htmlspecialchars($settings['clinic_address'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
