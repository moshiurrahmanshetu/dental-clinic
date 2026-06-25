<?php
$pageTitle = 'General Settings';
$breadcrumbs = ['Settings', 'General'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">General Settings</h3>
                </div>
                <div class="card-body">
                    <form action="/settings/general/update" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Application Name</label>
                                <input type="text" name="app_name" class="form-control" value="<?= htmlspecialchars($settings['app_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Timezone</label>
                                <select name="app_timezone" class="form-select">
                                    <option value="UTC" <?= ($settings['app_timezone'] ?? '') == 'UTC' ? 'selected' : '' ?>>UTC</option>
                                    <option value="America/New_York" <?= ($settings['app_timezone'] ?? '') == 'America/New_York' ? 'selected' : '' ?>>America/New_York</option>
                                    <option value="America/Los_Angeles" <?= ($settings['app_timezone'] ?? '') == 'America/Los_Angeles' ? 'selected' : '' ?>>America/Los_Angeles</option>
                                    <option value="Europe/London" <?= ($settings['app_timezone'] ?? '') == 'Europe/London' ? 'selected' : '' ?>>Europe/London</option>
                                    <option value="Asia/Kolkata" <?= ($settings['app_timezone'] ?? '') == 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Currency</label>
                                <select name="app_currency" class="form-select">
                                    <option value="USD" <?= ($settings['app_currency'] ?? '') == 'USD' ? 'selected' : '' ?>>USD</option>
                                    <option value="EUR" <?= ($settings['app_currency'] ?? '') == 'EUR' ? 'selected' : '' ?>>EUR</option>
                                    <option value="GBP" <?= ($settings['app_currency'] ?? '') == 'GBP' ? 'selected' : '' ?>>GBP</option>
                                    <option value="INR" <?= ($settings['app_currency'] ?? '') == 'INR' ? 'selected' : '' ?>>INR</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Locale</label>
                                <select name="app_locale" class="form-select">
                                    <option value="en" <?= ($settings['app_locale'] ?? '') == 'en' ? 'selected' : '' ?>>English</option>
                                    <option value="es" <?= ($settings['app_locale'] ?? '') == 'es' ? 'selected' : '' ?>>Spanish</option>
                                    <option value="fr" <?= ($settings['app_locale'] ?? '') == 'fr' ? 'selected' : '' ?>>French</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date Format</label>
                                <select name="date_format" class="form-select">
                                    <option value="Y-m-d" <?= ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD</option>
                                    <option value="d/m/Y" <?= ($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY</option>
                                    <option value="m/d/Y" <?= ($settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : '' ?>>MM/DD/YYYY</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Time Format</label>
                                <select name="time_format" class="form-select">
                                    <option value="H:i:s" <?= $settings['time_format'] == 'H:i:s' ? 'selected' : '' ?>>24 Hour</option>
                                    <option value="h:i:s A" <?= $settings['time_format'] == 'h:i:s A' ? 'selected' : '' ?>>12 Hour</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Logo</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <?php if ($settings['app_logo']): ?>
                                    <small class="text-muted">Current: <img src="<?= htmlspecialchars($settings['app_logo']) ?>" height="50"></small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Favicon</label>
                                <input type="file" name="favicon" class="form-control" accept="image/x-icon,image/png">
                                <?php if ($settings['app_favicon']): ?>
                                    <small class="text-muted">Current: <img src="<?= htmlspecialchars($settings['app_favicon']) ?>" height="30"></small>
                                <?php endif; ?>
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
