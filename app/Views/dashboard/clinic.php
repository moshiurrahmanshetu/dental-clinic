<?php
$pageTitle = 'Clinic Admin Dashboard';
$breadcrumbs = ['Dashboard', 'Clinic Admin'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Clinic Admin Dashboard</h2>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card primary position-relative">
                <i class="fas fa-users"></i>
                <p>Total Patients</p>
                <h3><?= $stats['total_patients'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card success position-relative">
                <i class="fas fa-user-md"></i>
                <p>Total Staff</p>
                <h3><?= $stats['total_staff'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card warning position-relative">
                <i class="fas fa-calendar-check"></i>
                <p>Today's Appointments</p>
                <h3><?= $stats['today_appointments'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card info position-relative">
                <i class="fas fa-dollar-sign"></i>
                <p>Monthly Revenue</p>
                <h3><?= number_format($stats['monthly_revenue'] ?? 0, 2) ?></h3>
            </div>
        </div>
    </div>

    <!-- Pending Invoices -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pending Invoices</h5>
                </div>
                <div class="card-body">
                    <h3 class="text-warning"><?= $stats['pending_invoices'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Invoices awaiting payment</p>
                </div>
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
                            <a href="/patients/create" class="btn btn-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>Add Patient
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/appointments/create" class="btn btn-success w-100">
                                <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/billing/invoices/create" class="btn btn-warning w-100">
                                <i class="fas fa-file-invoice me-2"></i>Create Invoice
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/reports" class="btn btn-info w-100">
                                <i class="fas fa-chart-bar me-2"></i>View Reports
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
