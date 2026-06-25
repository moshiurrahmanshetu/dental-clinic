<?php
$pageTitle = 'System Settings';
$breadcrumbs = ['Settings', 'System'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">System Settings</h3>
                </div>
                <div class="card-body">
                    <form action="/settings/system/update" method="POST">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance_mode" <?= ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="maintenance_mode">Maintenance Mode</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="backup_enabled" id="backup_enabled" <?= ($settings['backup_enabled'] ?? '0') == '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="backup_enabled">Enable Automatic Backups</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Backup Frequency</label>
                                <select name="backup_frequency" class="form-select">
                                    <option value="daily" <?= ($settings['backup_frequency'] ?? '') == 'daily' ? 'selected' : '' ?>>Daily</option>
                                    <option value="weekly" <?= ($settings['backup_frequency'] ?? '') == 'weekly' ? 'selected' : '' ?>>Weekly</option>
                                    <option value="monthly" <?= ($settings['backup_frequency'] ?? '') == 'monthly' ? 'selected' : '' ?>>Monthly</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Session Timeout (Minutes)</label>
                                <input type="number" name="session_timeout" class="form-control" value="<?= htmlspecialchars($settings['session_timeout'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Max Login Attempts</label>
                                <input type="number" name="max_login_attempts" class="form-control" value="<?= htmlspecialchars($settings['max_login_attempts'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lockout Duration (Minutes)</label>
                                <input type="number" name="lockout_duration" class="form-control" value="<?= htmlspecialchars($settings['lockout_duration'] ?? '') ?>">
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
