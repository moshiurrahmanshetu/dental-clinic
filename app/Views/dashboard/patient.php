<?php
$pageTitle = 'Patient Dashboard';
$breadcrumbs = ['Dashboard', 'Patient'];
?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Patient Dashboard</h2>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card primary position-relative">
                <i class="fas fa-calendar-check"></i>
                <p>Upcoming Appointments</p>
                <h3><?= $stats['upcoming_appointments'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card success position-relative">
                <i class="fas fa-tooth"></i>
                <p>Active Treatments</p>
                <h3><?= $stats['active_treatments'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card warning position-relative">
                <i class="fas fa-prescription"></i>
                <p>Prescriptions</p>
                <h3><?= $stats['prescriptions'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card info position-relative">
                <i class="fas fa-dollar-sign"></i>
                <p>Due Amount</p>
                <h3><?= number_format($stats['due_amount'] ?? 0, 2) ?></h3>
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
                                <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/treatments/plans" class="btn btn-success w-100">
                                <i class="fas fa-clipboard-list me-2"></i>View Treatment Plans
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/billing/invoices" class="btn btn-warning w-100">
                                <i class="fas fa-file-invoice-dollar me-2"></i>My Invoices
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="/billing/payments" class="btn btn-info w-100">
                                <i class="fas fa-money-bill-wave me-2"></i>Payment History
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
