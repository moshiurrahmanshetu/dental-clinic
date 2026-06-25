<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Day View - <?= format_date($date) ?></h3>
                    <div class="card-tools">
                        <a href="/appointments/calendar" class="btn btn-info">
                            <i class="fas fa-calendar"></i> Calendar
                        </a>
                        <a href="/appointments" class="btn btn-secondary">
                            <i class="fas fa-list"></i> List
                        </a>
                        <a href="/appointments/create?date=<?= htmlspecialchars($date) ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Date Navigation -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <a href="/appointments/day?date=<?= date('Y-m-d', strtotime($date . ' -1 day')) ?>" class="btn btn-secondary">
                                <i class="fas fa-chevron-left"></i> Previous Day
                            </a>
                        </div>
                        <div class="col-md-4 text-center">
                            <h4><?= format_date($date, 'l, F d, Y') ?></h4>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="/appointments/day?date=<?= date('Y-m-d', strtotime($date . ' +1 day')) ?>" class="btn btn-secondary">
                                Next Day <i class="fas fa-chevron-right"></i>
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
                        <div class="col-md-6">
                            <button id="refresh_btn" class="btn btn-secondary">
                                <i class="fas fa-sync"></i> Refresh
                            </button>
                        </div>
                    </div>

                    <!-- Time Slots -->
                    <div class="day-view-container">
                        <?php
                        $timeSlots = [
                            '08:00', '08:30', '09:00', '09:30', '10:00', '10:30',
                            '11:00', '11:30', '12:00', '12:30', '13:00', '13:30',
                            '14:00', '14:30', '15:00', '15:30', '16:00', '16:30',
                            '17:00', '17:30'
                        ];
                        
                        // Group appointments by time slot
                        $appointmentsByTime = [];
                        foreach ($appointments as $appointment) {
                            $timeSlot = substr($appointment->start_time, 0, 5);
                            if (!isset($appointmentsByTime[$timeSlot])) {
                                $appointmentsByTime[$timeSlot] = [];
                            }
                            $appointmentsByTime[$timeSlot][] = $appointment;
                        }
                        ?>

                        <?php foreach ($timeSlots as $timeSlot): ?>
                        <div class="time-slot" data-time="<?= $timeSlot ?>">
                            <div class="time-label">
                                <?= date('h:i A', strtotime($timeSlot)) ?>
                            </div>
                            <div class="slot-content">
                                <?php if (isset($appointmentsByTime[$timeSlot])): ?>
                                    <?php foreach ($appointmentsByTime[$timeSlot] as $appointment): ?>
                                    <div class="appointment-card" 
                                         style="border-left: 4px solid <?= getStatusColor($appointment->status_id) ?>"
                                         onclick="viewAppointment(<?= $appointment->appointment_id ?>)">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <?= htmlspecialchars($appointment->appointment_number ?? 'N/A') ?>
                                            </h6>
                                            <p class="card-text mb-1">
                                                <strong>Patient:</strong> <?= htmlspecialchars($appointment->patient_id) ?>
                                            </p>
                                            <p class="card-text mb-1">
                                                <strong>Doctor:</strong> <?= htmlspecialchars($appointment->doctor_id) ?>
                                            </p>
                                            <p class="card-text mb-0">
                                                <strong>Type:</strong> <?= htmlspecialchars(ucwords(str_replace('_', ' ', $appointment->appointment_type))) ?>
                                            </p>
                                            <span class="badge badge-info">
                                                <?= htmlspecialchars($appointment->status_id) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-slot">
                                        <button class="btn btn-sm btn-outline-success" 
                                                onclick="createAppointment('<?= $date ?>', '<?= $timeSlot ?>')">
                                            <i class="fas fa-plus"></i> Book
                                        </button>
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

<style>
.time-slot {
    display: flex;
    border-bottom: 1px solid #dee2e6;
    min-height: 80px;
}

.time-label {
    width: 100px;
    padding: 10px;
    font-weight: bold;
    background-color: #f8f9fa;
    border-right: 1px solid #dee2e6;
}

.slot-content {
    flex: 1;
    padding: 10px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.appointment-card {
    flex: 1;
    min-width: 250px;
    cursor: pointer;
    transition: transform 0.2s;
}

.appointment-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.empty-slot {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
    border: 2px dashed #dee2e6;
    border-radius: 4px;
}
</style>

<?php startSection('scripts'); ?>
<script>
function viewAppointment(id) {
    window.location.href = '/appointments/' + id;
}

function createAppointment(date, time) {
    window.location.href = '/appointments/create?date=' + date + '&time=' + time;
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
    var date = '<?= $date ?>';
    window.location.href = '/appointments/day?date=' + date + '&doctor_id=' + doctorId;
});

$('#refresh_btn').click(function() {
    location.reload();
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>
