<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">New Appointment</h3>
                    <div class="card-tools">
                        <a href="/appointments" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="/appointments/store" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="patient_id">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-control" required>
                                        <option value="">Select Patient</option>
                                        <!-- Patients will be populated dynamically -->
                                    </select>
                                    <?php if (View::hasError('patient_id')): ?>
                                        <small class="text-danger"><?= View::error('patient_id') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="doctor_id">Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-control" required onchange="loadAvailableSlots()">
                                        <option value="">Select Doctor</option>
                                        <!-- Doctors will be populated dynamically -->
                                    </select>
                                    <?php if (View::hasError('doctor_id')): ?>
                                        <small class="text-danger"><?= View::error('doctor_id') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assistant_id">Assistant</label>
                                    <select name="assistant_id" id="assistant_id" class="form-control">
                                        <option value="">No Assistant</option>
                                        <!-- Assistants will be populated dynamically -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appointment_type">Appointment Type <span class="text-danger">*</span></label>
                                    <select name="appointment_type" id="appointment_type" class="form-control" required onchange="updateDuration()">
                                        <option value="">Select Type</option>
                                        <option value="consultation">Consultation</option>
                                        <option value="treatment">Treatment</option>
                                        <option value="follow_up">Follow Up</option>
                                        <option value="emergency">Emergency</option>
                                        <option value="checkup">Checkup</option>
                                        <option value="surgery">Surgery</option>
                                    </select>
                                    <?php if (View::hasError('appointment_type')): ?>
                                        <small class="text-danger"><?= View::error('appointment_type') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="appointment_date">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="appointment_date" id="appointment_date" 
                                           class="form-control" required 
                                           value="<?= old('appointment_date', $this->input('date')) ?>"
                                           onchange="loadAvailableSlots()">
                                    <?php if (View::hasError('appointment_date')): ?>
                                        <small class="text-danger"><?= View::error('appointment_date') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="start_time">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" name="start_time" id="start_time" 
                                           class="form-control" required 
                                           value="<?= old('start_time', $this->input('time')) ?>"
                                           onchange="loadAvailableSlots()">
                                    <?php if (View::hasError('start_time')): ?>
                                        <small class="text-danger"><?= View::error('start_time') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration">Duration (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="duration" id="duration" 
                                           class="form-control" required min="15" step="15"
                                           value="<?= old('duration', 30) ?>"
                                           onchange="loadAvailableSlots()">
                                    <?php if (View::hasError('duration')): ?>
                                        <small class="text-danger"><?= View::error('duration') ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Available Slots Display -->
                        <div class="form-group">
                            <label>Available Time Slots</label>
                            <div id="available_slots" class="slots-container">
                                <p class="text-muted">Select doctor, date, and duration to see available slots</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="reason">Reason for Visit</label>
                            <textarea name="reason" id="reason" class="form-control" rows="3"><?= old('reason') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3"><?= old('notes') ?></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Appointment
                            </button>
                            <a href="/appointments" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.slots-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    min-height: 60px;
}

.time-slot-btn {
    padding: 8px 16px;
    background-color: #fff;
    border: 1px solid #3B82F6;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
}

.time-slot-btn:hover {
    background-color: #3B82F6;
    color: white;
}

.time-slot-btn.selected {
    background-color: #3B82F6;
    color: white;
}

.time-slot-btn.unavailable {
    background-color: #e9ecef;
    border-color: #dee2e6;
    cursor: not-allowed;
    color: #6c757d;
}
</style>

<?php startSection('scripts'); ?>
<script>
function loadAvailableSlots() {
    var doctorId = $('#doctor_id').val();
    var date = $('#appointment_date').val();
    var duration = $('#duration').val();

    if (!doctorId || !date || !duration) {
        $('#available_slots').html('<p class="text-muted">Select doctor, date, and duration to see available slots</p>');
        return;
    }

    $.ajax({
        url: '/appointments/get-available-slots',
        type: 'GET',
        data: {
            doctor_id: doctorId,
            date: date,
            duration: duration
        },
        success: function(response) {
            if (response.success) {
                displaySlots(response.slots);
            } else {
                $('#available_slots').html('<p class="text-danger">' + response.message + '</p>');
            }
        },
        error: function() {
            $('#available_slots').html('<p class="text-danger">Error loading available slots</p>');
        }
    });
}

function displaySlots(slots) {
    var html = '';
    
    if (slots.length === 0) {
        html = '<p class="text-danger">No available slots for the selected date and time</p>';
    } else {
        slots.forEach(function(slot) {
            if (slot.available) {
                html += '<button type="button" class="time-slot-btn" onclick="selectSlot(\'' + slot.start_time + '\', \'' + slot.end_time + '\')">';
                html += formatTime(slot.start_time) + ' - ' + formatTime(slot.end_time);
                html += '</button>';
            }
        });
    }
    
    $('#available_slots').html(html);
}

function selectSlot(startTime, endTime) {
    $('#start_time').val(startTime);
    $('.time-slot-btn').removeClass('selected');
    $(event.target).addClass('selected');
}

function formatTime(time) {
    var [hours, minutes] = time.split(':');
    var h = parseInt(hours);
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12;
    h = h ? h : 12;
    minutes = minutes.toString().padStart(2, '0');
    return h + ':' + minutes + ' ' + ampm;
}

function updateDuration() {
    var type = $('#appointment_type').val();
    var durations = {
        'consultation': 30,
        'treatment': 60,
        'follow_up': 30,
        'emergency': 45,
        'checkup': 30,
        'surgery': 120
    };
    
    if (durations[type]) {
        $('#duration').val(durations[type]);
    }
}

// Load initial data
$(document).ready(function() {
    // Load patients
    $.get('/api/v1/patients', function(data) {
        if (data.success) {
            data.data.forEach(function(patient) {
                $('#patient_id').append('<option value="' + patient.patient_id + '">' + patient.first_name + ' ' + patient.last_name + '</option>');
            });
        }
    });

    // Load doctors
    $.get('/api/v1/doctors', function(data) {
        if (data.success) {
            data.data.forEach(function(doctor) {
                $('#doctor_id').append('<option value="' + doctor.doctor_id + '">' + doctor.first_name + ' ' + doctor.last_name + '</option>');
            });
        }
    });

    // Load assistants
    $.get('/api/v1/assistants', function(data) {
        if (data.success) {
            data.data.forEach(function(assistant) {
                $('#assistant_id').append('<option value="' + assistant.assistant_id + '">' + assistant.first_name + ' ' + assistant.last_name + '</option>');
            });
        }
    });
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>
