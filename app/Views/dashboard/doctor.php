<?php
$pageTitle = 'Doctor Dashboard';
$breadcrumbs = ['Dashboard', 'Doctor'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Doctor Dashboard</h2>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card primary position-relative">
                <i class="fas fa-calendar-check"></i>
                <p>Today's Appointments</p>
                <h3><?= $stats['today_appointments'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card success position-relative">
                <i class="fas fa-tooth"></i>
                <p>Active Treatments</p>
                <h3><?= $stats['active_treatments'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card warning position-relative">
                <i class="fas fa-redo"></i>
                <p>Follow Ups</p>
                <h3><?= $stats['follow_ups'] ?? 0 ?></h3>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="/appointments/create" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-plus me-2"></i>New Appointment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/treatments/sessions/create" class="btn btn-success w-100">
                                <i class="fas fa-tooth me-2"></i>Start Treatment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/treatments/prescriptions/create" class="btn btn-warning w-100">
                                <i class="fas fa-prescription me-2"></i>New Prescription
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/patients" class="btn btn-info w-100">
                                <i class="fas fa-users me-2"></i>View Patients
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>

<?php require APP_PATH . '/Views/layouts/app.php'; ?>
