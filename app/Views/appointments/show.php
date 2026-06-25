<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Appointment Details</h3>
                    <div class="card-tools">
                        <a href="/appointments" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="/appointments/<?= $appointment->appointment_id ?>/edit" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="confirmCancel()" class="btn btn-danger">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-calendar"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Appointment #</span>
                                    <span class="info-box-number"><?= htmlspecialchars($appointment->appointment_number ?? 'N/A') ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-<?= getStatusColorClass($appointment->status_id) ?>">
                                    <i class="fas fa-info-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Status</span>
                                    <span class="info-box-number"><?= htmlspecialchars($appointment->status_id) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h5>Patient Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Patient ID</th>
                                    <td><?= htmlspecialchars($appointment->patient_id) ?></td>
                                </tr>
                                <tr>
                                    <th>Date of Birth</th>
                                    <td><!-- Patient DOB from patient relation --></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td><!-- Patient phone from patient relation --></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Doctor Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Doctor ID</th>
                                    <td><?= htmlspecialchars($appointment->doctor_id) ?></td>
                                </tr>
                                <tr>
                                    <th>Specialization</th>
                                    <td><!-- Doctor specialization --></td>
                                </tr>
                                <tr>
                                    <th>Assistant</th>
                                    <td><?= $appointment->assistant_id ? htmlspecialchars($appointment->assistant_id) : 'N/A' ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h5>Appointment Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Date</th>
                                    <td><?= format_date($appointment->appointment_date) ?></td>
                                </tr>
                                <tr>
                                    <th>Time</th>
                                    <td>
                                        <?= date('h:i A', strtotime($appointment->start_time)) ?> - 
                                        <?= date('h:i A', strtotime($appointment->end_time)) ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Duration</th>
                                    <td><?= $appointment->duration ?> minutes</td>
                                </tr>
                                <tr>
                                    <th>Type</th>
                                    <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $appointment->appointment_type))) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Additional Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Reason</th>
                                    <td><?= htmlspecialchars($appointment->reason ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Notes</th>
                                    <td><?= htmlspecialchars($appointment->notes ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Check-in Time</th>
                                    <td><?= $appointment->check_in_time ? format_datetime($appointment->check_in_time) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Check-out Time</th>
                                    <td><?= $appointment->check_out_time ? format_datetime($appointment->check_out_time) : 'N/A' ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <?php if ($appointment->status_id == 5): ?>
                    <div class="alert alert-danger mt-3">
                        <h5><i class="fas fa-exclamation-triangle"></i> Cancelled</h5>
                        <p><strong>Reason:</strong> <?= htmlspecialchars($appointment->cancellation_reason ?? 'Not provided') ?></p>
                        <p><strong>Cancelled By:</strong> <?= htmlspecialchars($appointment->cancelled_by) ?></p>
                        <p><strong>Cancelled At:</strong> <?= format_datetime($appointment->cancelled_at) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($appointment->no_show): ?>
                    <div class="alert alert-warning mt-3">
                        <h5><i class="fas fa-user-clock"></i> No Show</h5>
                        <p>Patient did not show up for this appointment.</p>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="mt-4">
                        <h5>Actions</h5>
                        <div class="btn-group">
                            <?php if ($appointment->status_id == 1 || $appointment->status_id == 2): ?>
                                <a href="/appointments/<?= $appointment->appointment_id ?>/check-in" class="btn btn-success">
                                    <i class="fas fa-sign-in-alt"></i> Check In
                                </a>
                                <a href="/appointments/<?= $appointment->appointment_id ?>/reschedule" class="btn btn-warning">
                                    <i class="fas fa-calendar-alt"></i> Reschedule
                                </a>
                            <?php endif; ?>

                            <?php if ($appointment->status_id == 3): ?>
                                <a href="/appointments/<?= $appointment->appointment_id ?>/check-out" class="btn btn-success">
                                    <i class="fas fa-sign-out-alt"></i> Check Out
                                </a>
                            <?php endif; ?>

                            <?php if ($appointment->status_id == 4): ?>
                                <a href="/appointments/<?= $appointment->appointment_id ?>/follow-up" class="btn btn-info">
                                    <i class="fas fa-redo"></i> Create Follow-up
                                </a>
                            <?php endif; ?>

                            <?php if (!$appointment->reminder_sent): ?>
                                <a href="/appointments/<?= $appointment->appointment_id ?>/send-reminder" class="btn btn-primary">
                                    <i class="fas fa-bell"></i> Send Reminder
                                </a>
                            <?php endif; ?>

                            <?php if ($appointment->status_id != 5): ?>
                                <button onclick="confirmNoShow()" class="btn btn-danger">
                                    <i class="fas fa-user-clock"></i> Mark No-Show
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Appointment</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/appointments/<?= $appointment->appointment_id ?>/cancel" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="cancellation_reason">Reason for Cancellation</label>
                        <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Follow-up Modal -->
<div class="modal fade" id="followUpModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Follow-up Appointment</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/appointments/<?= $appointment->appointment_id ?>/follow-up" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" name="follow_up_date" id="follow_up_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="start_time">Start Time</label>
                        <input type="time" name="start_time" id="start_time" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration (minutes)</label>
                        <input type="number" name="duration" id="duration" class="form-control" value="30" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Follow-up</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
function confirmCancel() {
    $('#cancelModal').modal('show');
}

function confirmNoShow() {
    if (confirm('Are you sure you want to mark this appointment as no-show?')) {
        window.location.href = '/appointments/<?= $appointment->appointment_id ?>/no-show';
    }
}

function getStatusColorClass(statusId) {
    var classes = {
        1: 'info',
        2: 'success',
        3: 'purple',
        4: 'success',
        5: 'danger',
        6: 'danger',
        7: 'warning'
    };
    return classes[statusId] || 'info';
}
</script>
<?php endSection(); ?>

<?php endSection(); ?>
