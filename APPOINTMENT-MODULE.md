# Appointment Management Module Documentation

**Module Version:** 1.0  
**Date:** June 24, 2026  
**Status:** Complete

---

## TABLE OF CONTENTS

1. [Overview](#1-overview)
2. [Features](#2-features)
3. [Business Rules](#3-business-rules)
4. [Architecture](#4-architecture)
5. [File Structure](#5-file-structure)
6. [API Reference](#6-api-reference)
7. [Views](#7-views)
8. [Services](#8-services)
9. [Models](#9-models)
10. [Helpers](#10-helpers)
11. [Routes](#11-routes)
12. [Configuration](#12-configuration)
13. [Testing](#13-testing)
14. [Troubleshooting](#14-troubleshooting)

---

## 1. OVERVIEW

The Appointment Management Module is a comprehensive system for scheduling, managing, and tracking dental appointments. It provides multiple viewing options (calendar, day, week), automated conflict detection, reminder systems, and complete audit trails.

### Key Capabilities
- Multi-view appointment scheduling (Calendar, Day, Week)
- Real-time availability checking
- Automated conflict prevention
- Doctor leave integration
- Clinic hours enforcement
- Email and SMS reminders
- Follow-up appointment creation
- Complete audit trail
- Status workflow management

---

## 2. FEATURES

### 2.1 Calendar View
- Monthly calendar display with FullCalendar.js integration
- Color-coded appointments by status
- Click to view appointment details
- Filter by doctor and date range
- Drag to create new appointments

### 2.2 Day View
- Hourly time slot display
- Visual appointment cards
- Quick booking from empty slots
- Doctor filtering
- Navigation between days

### 2.3 Week View
- 7-day grid layout
- Appointment cards per day
- Today highlighting
- Doctor filtering
- Week navigation

### 2.4 Doctor Availability
- Schedule-based availability checking
- Doctor leave integration
- Real-time slot generation
- Maximum appointment limits
- Break time consideration

### 2.5 Chair Availability
- Future enhancement for multi-chair clinics
- Resource-based scheduling
- Conflict detection per chair

### 2.6 Slot Booking
- Dynamic available slot display
- AJAX-based slot loading
- Duration-based slot calculation
- Instant booking from slots

### 2.7 Reschedule
- Date/time change validation
- Conflict checking for new time
- Audit trail for changes
- Notification system integration

### 2.8 Cancel
- Cancellation reason tracking
- Status-based cancellation rules
- Cancellation notifications
- Audit trail

### 2.9 Follow-up Appointments
- One-click follow-up creation
- Auto-populated patient/doctor
- Separate scheduling workflow
- Linked to original appointment

### 2.10 Appointment Reminders
- Automated email reminders
- SMS reminders (Twilio integration)
- Configurable reminder timing
- Bulk reminder processing (cron job)

---

## 3. BUSINESS RULES

### 3.1 Double Booking Prevention
**Rule:** No two appointments can overlap for the same doctor at the same time.

**Implementation:**
```php
Appointment::hasConflict($doctorId, $date, $startTime, $endTime, $excludeId)
```

**Logic:**
- Excludes cancelled and no-show appointments
- Checks time overlap for same doctor and date
- Allows editing current appointment without self-conflict

### 3.2 Doctor Leave Prevention
**Rule:** Appointments cannot be booked during approved doctor leave periods.

**Implementation:**
```php
Appointment::isDoctorOnLeave($doctorId, $date)
```

**Logic:**
- Checks doctor_leaves table for approved leaves
- Validates date falls within leave period
- Blocks booking if leave exists

### 3.3 Clinic Hours Enforcement
**Rule:** Appointments must be within branch operating hours.

**Implementation:**
```php
AppointmentService::isWithinClinicHours($branch, $startTime, $endTime)
```

**Logic:**
- Compares appointment time with branch.opening_time and branch.closing_time
- Validates both start and end times
- Blocks booking outside hours

### 3.4 Auto-generated Appointment Numbers
**Rule:** Each appointment receives a unique identifier.

**Format:** `APT-{branch_id}-{YYYYMMDD}-{sequence}`

**Implementation:**
```php
Appointment::generateNumber($branchId)
```

**Example:** `APT-1-20240624-0001`

### 3.5 Audit Trail
**Rule:** All appointment changes must be logged.

**Implementation:**
```php
AuditService::log($action, $entityType, $entityId, $description, $oldValues, $newValues)
```

**Logged Actions:**
- create
- update
- reschedule
- cancel
- delete

**Logged Data:**
- User who made the change
- Timestamp
- IP address
- Old values (JSON)
- New values (JSON)

---

## 4. ARCHITECTURE

### 4.1 MVC Pattern
- **Model:** `Appointment.php` - Data access and business rules
- **View:** `appointments/*.php` - UI templates
- **Controller:** `AppointmentController.php` - Request handling

### 4.2 Service Layer
- **AppointmentService:** Business logic and validation
- **AuditService:** Activity logging
- **ReminderService:** Email/SMS notifications
- **EmailService:** Email sending (PHPMailer)
- **SmsService:** SMS sending (Twilio)

### 4.3 Helper Layer
- **AppointmentHelper:** Utility functions
- **Auth:** Authentication
- **Session:** Session management
- **Request:** Request handling
- **Response:** Response formatting

---

## 5. FILE STRUCTURE

```
app/
├── Controllers/
│   └── AppointmentController.php
├── Models/
│   ├── Appointment.php
│   ├── AppointmentStatus.php
│   ├── Patient.php
│   ├── Doctor.php
│   ├── Assistant.php
│   ├── Branch.php
│   └── [Related Models]
├── Services/
│   ├── AppointmentService.php
│   ├── AuditService.php
│   ├── ReminderService.php
│   ├── EmailService.php
│   └── SmsService.php
├── Helpers/
│   └── AppointmentHelper.php
└── Views/
    └── appointments/
        ├── index.php
        ├── calendar.php
        ├── day.php
        ├── week.php
        ├── create.php
        ├── show.php
        └── edit.php

routes/
└── web.php (updated)
```

---

## 6. API REFERENCE

### 6.1 Controller Methods

#### index()
**Route:** `GET /appointments`
**Purpose:** Display list of appointments
**Filters:** doctor_id, patient_id, status_id

#### calendar()
**Route:** `GET /appointments/calendar`
**Purpose:** Display calendar view
**Parameters:** start_date, end_date, doctor_id

#### dayView()
**Route:** `GET /appointments/day`
**Purpose:** Display day view
**Parameters:** date, doctor_id

#### weekView()
**Route:** `GET /appointments/week`
**Purpose:** Display week view
**Parameters:** date, doctor_id

#### create()
**Route:** `GET /appointments/create`
**Purpose:** Display create form

#### store()
**Route:** `POST /appointments/store`
**Purpose:** Create new appointment
**Validation:** All required fields

#### show()
**Route:** `GET /appointments/{id}`
**Purpose:** Display appointment details

#### edit()
**Route:** `GET /appointments/{id}/edit`
**Purpose:** Display edit form

#### update()
**Route:** `POST /appointments/{id}/update`
**Purpose:** Update appointment

#### reschedule()
**Route:** `POST /appointments/{id}/reschedule`
**Purpose:** Reschedule appointment
**Validation:** New time slot availability

#### cancel()
**Route:** `POST /appointments/{id}/cancel`
**Purpose:** Cancel appointment
**Required:** cancellation_reason

#### checkIn()
**Route:** `POST /appointments/{id}/check-in`
**Purpose:** Check in patient

#### checkOut()
**Route:** `POST /appointments/{id}/check-out`
**Purpose:** Check out patient

#### markNoShow()
**Route:** `POST /appointments/{id}/no-show`
**Purpose:** Mark as no-show

#### createFollowUp()
**Route:** `POST /appointments/{id}/follow-up`
**Purpose:** Create follow-up appointment

#### sendReminder()
**Route:** `POST /appointments/{id}/send-reminder`
**Purpose:** Send appointment reminder

#### getAvailableSlots()
**Route:** `GET /appointments/get-available-slots`
**Purpose:** AJAX endpoint for available slots
**Parameters:** doctor_id, date, duration

#### delete()
**Route:** `POST /appointments/{id}/delete`
**Purpose:** Delete appointment

---

## 7. VIEWS

### 7.1 index.php
**Purpose:** List view with filters
**Features:**
- Filter by doctor, status, patient
- Sortable table
- Quick actions (view, edit)
- Status badges

### 7.2 calendar.php
**Purpose:** FullCalendar integration
**Features:**
- Month/week/day views
- Color-coded appointments
- Click to view details
- Drag to create
- Date navigation

### 7.3 day.php
**Purpose:** Hourly time slot view
**Features:**
- Time slot cards
- Appointment details
- Quick booking
- Day navigation
- Doctor filter

### 7.4 week.php
**Purpose:** 7-day grid view
**Features:**
- Column per day
- Appointment cards
- Today highlighting
- Week navigation
- Doctor filter

### 7.5 create.php
**Purpose:** Appointment creation form
**Features:**
- Patient/doctor selection
- Date/time picker
- Available slots display
- Duration presets
- AJAX validation

### 7.6 show.php
**Purpose:** Appointment details
**Features:**
- Complete information display
- Status workflow buttons
- Action buttons based on status
- Cancellation modal
- Follow-up modal

### 7.7 edit.php
**Purpose:** Appointment editing
**Features:**
- Pre-populated form
- Available slots for new time
- Validation
- Audit trail display

---

## 8. SERVICES

### 8.1 AppointmentService

#### Methods

**getAllAppointments(array $filters)**
- Returns filtered appointments
- Supports branch, doctor, patient, status filters

**getAppointment(int $id)**
- Returns single appointment
- Includes relationships

**getAppointmentsForCalendar(string $startDate, string $endDate, ?int $doctorId, ?int $branchId)**
- Returns appointments for date range
- Optimized for calendar display

**getAvailableSlots(int $doctorId, int $branchId, string $date, int $duration)**
- Generates available time slots
- Considers schedule, leaves, existing appointments

**createAppointment(array $data)**
- Creates new appointment
- Validates all business rules
- Auto-generates appointment number
- Logs audit trail

**updateAppointment(int $id, array $data)**
- Updates appointment
- Validates changes
- Logs audit trail

**rescheduleAppointment(int $id, string $newDate, string $newStartTime, int $newDuration)**
- Specialized rescheduling method
- Validates new time slot
- Logs audit trail

**cancelAppointment(int $id, string $reason)**
- Cancels appointment
- Requires cancellation reason
- Logs audit trail

**checkIn(int $id)**
- Marks patient as checked in
- Updates status
- Records check-in time

**checkOut(int $id)**
- Marks patient as checked out
- Updates status to completed
- Records check-out time

**markNoShow(int $id)**
- Marks appointment as no-show
- Updates status

**createFollowUp(int $originalAppointmentId, string $followUpDate, string $startTime, int $duration)**
- Creates follow-up appointment
- Links to original
- Auto-populates patient/doctor

**sendReminder(int $id)**
- Marks reminder as sent
- Updates timestamp

**getAppointmentsNeedingReminders(int $hoursBefore)**
- Returns appointments needing reminders
- For cron job processing

**getDoctorDailySchedule(int $doctorId, string $date)**
- Returns daily schedule summary
- Statistics by status

### 8.2 AuditService

#### Methods

**log(string $action, string $entityType, ?int $entityId, ?string $description, ?array $oldValues, ?array $newValues)**
- Logs activity to activity_logs table
- Captures user, IP, user agent
- Stores old/new values as JSON

**getEntityLogs(string $entityType, int $entityId, int $limit)**
- Returns audit trail for entity

**getUserLogs(int $userId, int $limit)**
- Returns user activity history

### 8.3 ReminderService

#### Methods

**sendAppointmentReminder(int $appointmentId)**
- Sends email and SMS reminder
- Marks reminder as sent

**sendAppointmentConfirmation(int $appointmentId)**
- Sends confirmation email after booking

**sendCancellationNotification(int $appointmentId, string $reason)**
- Sends cancellation notification

**sendRescheduleNotification(int $appointmentId, string $oldDate, string $oldTime)**
- Sends reschedule notification

**processPendingReminders(int $hoursBefore)**
- Processes all pending reminders
- For cron job usage
- Returns count sent

### 8.4 EmailService

#### Methods

**send(string $to, string $subject, string $body, string $type)**
- Sends email via PHPMailer
- Logs to email_logs table

**sendBulk(array $recipients, string $subject, string $body, string $type)**
- Sends bulk emails
- Returns sent count

### 8.5 SmsService

#### Methods

**send(string $to, string $message, string $type)**
- Sends SMS via Twilio
- Logs to sms_logs table

**sendBulk(array $recipients, string $message, string $type)**
- Sends bulk SMS
- Returns sent count

**validatePhone(string $phone)**
- Validates phone number format

**formatPhone(string $phone)**
- Formats phone for SMS (adds country code)

---

## 9. MODELS

### 9.1 Appointment

**Table:** `appointments`
**Primary Key:** `appointment_id`

**Fillable Fields:**
- branch_id, patient_id, doctor_id, assistant_id
- appointment_date, start_time, end_time, duration
- appointment_type, status_id
- reason, notes
- reminder_sent, check_in_time, check_out_time
- cancelled_by, cancellation_reason, no_show
- created_by, updated_by

**Relationships:**
- patient() - Patient
- doctor() - Doctor
- assistant() - Assistant
- branch() - Branch
- status() - AppointmentStatus
- treatmentSessions() - TreatmentSession[]
- medicalRecords() - MedicalRecord[]

**Static Methods:**
- getByDateRange()
- getByDate()
- hasConflict()
- isDoctorOnLeave()
- getAvailableSlots()
- generateNumber()
- getUpcomingForPatient()
- getTodayForDoctor()
- getStatistics()

### 9.2 AppointmentStatus

**Table:** `appointment_status`
**Primary Key:** `status_id`

**Status Values:**
1. Scheduled
2. Confirmed
3. In Progress
4. Completed
5. Cancelled
6. No Show
7. Checked In

### 9.3 Related Models
- Patient
- Doctor
- Assistant
- Branch
- Schedule
- DoctorLeave
- ActivityLog

---

## 10. HELPERS

### 10.1 AppointmentHelper

**Methods:**

**getStatusColor(int $statusId)**
- Returns hex color for status

**getStatusColorClass(int $statusId)**
- Returns Bootstrap color class

**getStatusLabel(int $statusId)**
- Returns human-readable label

**getTypeLabel(string $type)**
- Returns appointment type label

**getTypeIcon(string $type)**
- Returns FontAwesome icon class

**canCancel(int $statusId)**
- Checks if appointment can be cancelled

**canReschedule(int $statusId)**
- Checks if appointment can be rescheduled

**canCheckIn(int $statusId)**
- Checks if patient can be checked in

**canCheckOut(int $statusId)**
- Checks if patient can be checked out

**canCreateFollowUp(int $statusId)**
- Checks if follow-up can be created

**calculateEndTime(string $startTime, int $duration)**
- Calculates end time from start + duration

**formatTimeRange(string $startTime, string $endTime)**
- Formats time range for display

**formatDuration(int $minutes)**
- Formats duration (e.g., "1h 30m")

**isToday(string $appointmentDate)**
- Checks if appointment is today

**isPast(string $appointmentDate, string $appointmentTime)**
- Checks if appointment is in the past

**isFuture(string $appointmentDate, string $appointmentTime)**
- Checks if appointment is in the future

**getTimeUntil(string $appointmentDate, string $appointmentTime)**
- Returns time until appointment

**getSummary(object $appointment)**
- Generates appointment summary string

**getDefaultDuration(string $type)**
- Returns default duration for appointment type

**isValidTimeSlot(string $startTime, string $endTime, string $openingTime, string $closingTime)**
- Validates time slot within clinic hours

**getBusinessDays(string $startDate)**
- Returns business days for a week

**isWeekend(string $date)**
- Checks if date is weekend

**getNextBusinessDay(string $date)**
- Returns next business day

---

## 11. ROUTES

### 11.1 Web Routes

```php
'/appointments' => 'AppointmentController@index'
'/appointments/calendar' => 'AppointmentController@calendar'
'/appointments/day' => 'AppointmentController@dayView'
'/appointments/week' => 'AppointmentController@weekView'
'/appointments/create' => 'AppointmentController@create'
'/appointments/store' => 'AppointmentController@store'
'/appointments/{id}' => 'AppointmentController@show'
'/appointments/{id}/edit' => 'AppointmentController@edit'
'/appointments/{id}/update' => 'AppointmentController@update'
'/appointments/{id}/reschedule' => 'AppointmentController@reschedule'
'/appointments/{id}/cancel' => 'AppointmentController@cancel'
'/appointments/{id}/check-in' => 'AppointmentController@checkIn'
'/appointments/{id}/check-out' => 'AppointmentController@checkOut'
'/appointments/{id}/no-show' => 'AppointmentController@markNoShow'
'/appointments/{id}/follow-up' => 'AppointmentController@createFollowUp'
'/appointments/{id}/send-reminder' => 'AppointmentController@sendReminder'
'/appointments/get-available-slots' => 'AppointmentController@getAvailableSlots'
'/appointments/{id}/delete' => 'AppointmentController@delete'
```

---

## 12. CONFIGURATION

### 12.1 Environment Variables

**Email Configuration:**
```env
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@dentalclinic.com
MAIL_FROM_NAME=Dental Clinic
```

**SMS Configuration (Twilio):**
```env
TWILIO_SID=
TWILIO_TOKEN=
TWILIO_FROM=
```

### 12.2 Database Tables Required

- appointments
- appointment_status
- patients
- patient_addresses
- doctors
- assistants
- branches
- clinics
- schedules
- doctor_leaves
- activity_logs
- email_logs
- sms_logs

---

## 13. TESTING

### 13.1 Unit Tests

**Test Cases:**
- Appointment conflict detection
- Doctor leave validation
- Clinic hours validation
- Appointment number generation
- Available slot calculation

### 13.2 Feature Tests

**Test Cases:**
- Create appointment flow
- Reschedule appointment flow
- Cancel appointment flow
- Check-in/check-out flow
- Follow-up creation

### 13.3 Integration Tests

**Test Cases:**
- Email sending
- SMS sending
- Audit trail logging
- Reminder processing

---

## 14. TROUBLESHOOTING

### 14.1 Common Issues

**Issue:** Available slots not showing
**Solution:** 
- Verify doctor has schedule for the day
- Check doctor is not on leave
- Ensure duration is valid

**Issue:** Double booking still occurs
**Solution:**
- Check appointment status filtering
- Verify hasConflict() logic
- Review timezone settings

**Issue:** Reminders not sending
**Solution:**
- Verify email/SMS configuration
- Check cron job is running
- Review error logs

**Issue:** Calendar not displaying
**Solution:**
- Ensure FullCalendar.js is loaded
- Check API endpoint returns valid JSON
- Verify date format

### 14.2 Debug Mode

Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

Check logs in `storage/logs/`:
- `app.log` - Application logs
- `error.log` - Error logs
- `audit.log` - Audit logs

---

## 15. FUTURE ENHANCEMENTS

### 15.1 Planned Features
- Chair availability management
- Recurring appointments
- Waiting list management
- Online patient booking portal
- Mobile app integration
- Calendar sync (Google, Outlook)
- Advanced reporting
- AI-powered appointment suggestions

### 15.2 Performance Optimizations
- Caching for available slots
- Database query optimization
- Lazy loading for relationships
- Pagination for large datasets

---

**END OF DOCUMENT**
