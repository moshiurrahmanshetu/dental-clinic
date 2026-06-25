<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Appointment Calendar</h3>
                    <div class="card-tools">
                        <a href="/appointments" class="btn btn-secondary">
                            <i class="fas fa-list"></i> List View
                        </a>
                        <a href="/appointments/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Appointment
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Calendar Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" id="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" id="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-3">
                            <label>Doctor</label>
                            <select id="doctor_filter" class="form-control">
                                <option value="">All Doctors</option>
                                <!-- Doctors will be populated dynamically -->
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <button id="filter_btn" class="btn btn-secondary w-100">Filter</button>
                        </div>
                    </div>

                    <!-- Calendar -->
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Appointment Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="appointmentModalBody">
                <!-- Content loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php startSection('scripts'); ?>
<script>
$(document).ready(function() {
    var calendar = $('#calendar').fullCalendar({
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        defaultView: 'month',
        editable: false,
        selectable: true,
        selectHelper: true,
        events: function(start, end, timezone, callback) {
            $.ajax({
                url: '/api/v1/appointments',
                type: 'GET',
                data: {
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val(),
                    doctor_id: $('#doctor_filter').val()
                },
                success: function(events) {
                    var formattedEvents = events.map(function(event) {
                        return {
                            id: event.appointment_id,
                            title: event.appointment_number,
                            start: event.appointment_date + 'T' + event.start_time,
                            end: event.appointment_date + 'T' + event.end_time,
                            backgroundColor: getStatusColor(event.status_id),
                            borderColor: getStatusColor(event.status_id)
                        };
                    });
                    callback(formattedEvents);
                }
            });
        },
        eventClick: function(calEvent) {
            $.get('/appointments/' + calEvent.id, function(data) {
                $('#appointmentModalBody').html(data);
                $('#appointmentModal').modal('show');
            });
        },
        select: function(start, end) {
            // Redirect to create form with pre-filled date
            var date = start.format('YYYY-MM-DD');
            window.location.href = '/appointments/create?date=' + date;
        }
    });

    $('#filter_btn').click(function() {
        calendar.fullCalendar('refetchEvents');
    });

    function getStatusColor(statusId) {
        var colors = {
            1: '#3B82F6', // scheduled - blue
            2: '#10B981', // confirmed - green
            3: '#8B5CF6', // in progress - purple
            4: '#10B981', // completed - green
            5: '#EF4444', // cancelled - red
            6: '#EF4444', // no show - red
            7: '#F59E0B'  // checked in - orange
        };
        return colors[statusId] || '#3B82F6';
    }
});
</script>
<?php endSection(); ?>

<?php endSection(); ?>
