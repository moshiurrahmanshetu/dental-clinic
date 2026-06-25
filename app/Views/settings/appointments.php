<?php
$pageTitle = 'Appointment Settings';
$breadcrumbs = ['Settings', 'Appointments'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Appointment Settings</h3>
                </div>
                <div class="card-body">
                    <form action="/settings/appointments/update" method="POST">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Default Duration (Minutes)</label>
                                <input type="number" name="appointment_duration" class="form-control" value="<?= htmlspecialchars($settings['appointment_duration'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Buffer Time (Minutes)</label>
                                <input type="number" name="appointment_buffer" class="form-control" value="<?= htmlspecialchars($settings['appointment_buffer'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Max Appointments Per Day</label>
                                <input type="number" name="max_appointments_per_day" class="form-control" value="<?= htmlspecialchars($settings['max_appointments_per_day'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Auto Reminder (Hours Before)</label>
                                <input type="number" name="auto_reminder_hours" class="form-control" value="<?= htmlspecialchars($settings['auto_reminder_hours'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="allow_weekend_appointments" id="allow_weekend_appointments" <?= ($settings['allow_weekend_appointments'] ?? '0') == '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="allow_weekend_appointments">Allow Weekend Appointments</label>
                                </div>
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
