<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Reports</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Revenue Reports -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary">
                                    <h5 class="card-title text-white">Revenue Reports</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <a href="/reports/daily-revenue" class="text-decoration-none">
                                                <i class="fas fa-calendar-day"></i> Daily Revenue
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/monthly-revenue" class="text-decoration-none">
                                                <i class="fas fa-calendar-alt"></i> Monthly Revenue
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/yearly-revenue" class="text-decoration-none">
                                                <i class="fas fa-calendar"></i> Yearly Revenue
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Operational Reports -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-success">
                                    <h5 class="card-title text-white">Operational Reports</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <a href="/reports/appointments" class="text-decoration-none">
                                                <i class="fas fa-calendar-check"></i> Appointment Report
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/patients" class="text-decoration-none">
                                                <i class="fas fa-users"></i> Patient Report
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/doctor-performance" class="text-decoration-none">
                                                <i class="fas fa-user-md"></i> Doctor Performance
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/treatments" class="text-decoration-none">
                                                <i class="fas fa-tooth"></i> Treatment Report
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Reports -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-warning">
                                    <h5 class="card-title text-white">Financial Reports</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <a href="/reports/due-collection" class="text-decoration-none">
                                                <i class="fas fa-money-bill-wave"></i> Due Collection
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <a href="/reports/expenses" class="text-decoration-none">
                                                <i class="fas fa-receipt"></i> Expense Report
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Today's Revenue</h5>
                                    <h3><?= format_currency(0) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">This Month</h5>
                                    <h3><?= format_currency(0) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Pending Dues</h5>
                                    <h3><?= format_currency(0) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5 class="card-title">This Year</h5>
                                    <h3><?= format_currency(0) ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endSection(); ?>
