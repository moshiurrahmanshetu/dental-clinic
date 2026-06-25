<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Week View</h3>
                    <div class="card-tools">
                        <a href="/appointments/calendar" class="btn btn-info">
                            <i class="fas fa-calendar"></i> Calendar
                        </a>
                        <a href="/appointments/day?date=<?= htmlspecialchars($week_start) ?>" class="btn btn-secondary">
                            <i class="fas fa-calendar-day"></i> Day View
                        </a>
                        <a href="/appointments" class="btn btn-secondary">
                            <i class="fas fa-list"></i> List
                        </a>
                        <a href="/appointments/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Week Navigation -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <a href="/appointments/week?date=<?= date('Y-m-d', strtotime($week_start . ' -7 days')) ?>" class="btn btn-secondary">
                                <i class="fas fa-chevron-left"></i> Previous Week
                            </a>
                        </div>
                        <div class="col-md-4 text-center">
                            <h4>
                                <?= format_date($week_start, 'M d') ?> - 
                                <?= format_date($week_end, 'M d, Y') ?>
                            </h4>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="/appointments/week?date=<?= date('Y-m-d', strtotime($week_start . ' +7 days')) ?>" class="btn btn-secondary">
                                Next Week <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Doctor Filter -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <select id="doctor_filter" class="form-control">
                                <option value="">All Doctors</option>
                                <!-- Doctors will be populated dynamically -->
                            </select>
                        </div>
                    </div>

                    <!-- Week Grid -->
                    <div class="week-grid">
                        <?php
                        $days = [];
                        $currentDate = strtotime($week_start);
                        while ($currentDate <= strtotime($week_end)) {
                            $days[] = date('Y-m-d', $currentDate);
                            $currentDate = strtotime('+1 day', $currentDate);
                        }

                        // Group appointments by date
                        $appointmentsByDate = [];
                        foreach ($appointments as $appointment) {
                            if (!isset($appointmentsByDate[$appointment->appointment_date])) {
                                $appointmentsByDate[$appointment->appointment_date] = [];
                            }
                            $appointmentsByDate[$appointment->appointment_date][] = $appointment;
                        }
                        ?>

                        <div class="row week-header">
                            <?php foreach ($days as $day): ?>
                            <div class="col">
                                <div class="day-header <?= date('Y-m-d') === $day ? 'today' : '' ?>">
                                    <h5><?= format_date($day, 'D') ?></h5>
                                    <h6><?= format_date($day, 'M d') ?></h6>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="row week-body">
                            <?php foreach ($days as $day): ?>
                            <div class="col day-column">
                                <div class="day-content">
                                    <?php if (isset($appointmentsByDate[$day])): ?>
                                        <?php foreach ($appointmentsByDate[$day] as $appointment): ?>
                                        <div class="appointment-item"
                                             style="border-left: 4px solid <?= getStatusColor($appointment->status_id) ?>"
                                             onclick="viewAppointment(<?= $appointment->appointment_id ?>)">
                                            <div class="time">
                                                <?= date('h:i A', strtotime($appointment->start_time)) ?>
                                            </div>
                                            <div class="details">
                                                <strong><?= htmlspecialchars($appointment->appointment_number ?? 'N/A') ?></strong><br>
                                                <small><?= htmlspecialchars($appointment->patient_id) ?></small>
                                            </div>
                                            <div class="status">
                                                <span class="badge badge-info">
                                                    <?= htmlspecialchars($appointment->status_id) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="no-appointments">
                                            <small class="text-muted">No appointments</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.week-header {
    border-bottom: 2px solid #dee2e6;
    margin-bottom: 10px;
}

.day-header {
    text-align: center;
    padding: 10px;
    background-color: #f8f9fa;
    border-radius: 4px;
}

.day-header.today {
    background-color: #3B82F6;
    color: white;
}

.week-body {
    min-height: 400px;
}

.day-column {
    border-right: 1px solid #dee2e6;
}

.day-column:last-child {
    border-right: none;
}

.day-content {
    min-height: 400px;
    padding: 5px;
}

.appointment-item {
    padding: 8px;
    margin-bottom: 5px;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    cursor: pointer;
    transition: transform 0.2s;
}

.appointment-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.appointment-item .time {
    font-size: 12px;
    color: #6c757d;
}

.appointment-item .details {
    font-size: 13px;
}

.appointment-item .status {
    margin-top: 5px;
}

.no-appointments {
    text-align: center;
    padding: 20px;
    color: #6c757d;
}
</style>

<?php startSection('scripts'); ?>
<script>
function viewAppointment(id) {
    window.location.href = '/appointments/' + id;
}

function getStatusColor(statusId) {
    var colors = {
        1: '#3B82F6',
        2: '#10B981',
        3: '#8B5CF6',
        4: '#10B981',
        5: '#EF4444',
        6: '#EF4444',
        7: '#F59E0B'
    };
    return colors[statusId] || '#3B82F6';
}

$('#doctor_filter').change(function() {
    var doctorId = $(this).val();
    var startDate = '<?= $week_start ?>';
    window.location.href = '/appointments/week?date=' + startDate + '&doctor_id=' + doctorId;
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>
