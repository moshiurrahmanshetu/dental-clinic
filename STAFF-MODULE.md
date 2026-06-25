# Staff Management Module Documentation

**Module Version:** 1.0  
**Date:** June 24, 2026  
**Status:** Complete

---

## TABLE OF CONTENTS

1. [Overview](#1-overview)
2. [Features](#2-features)
3. [Architecture](#3-architecture)
4. [File Structure](#4-file-structure)
5. [Implementation Details](#5-implementation-details)
6. [API Reference](#6-api-reference)
7. [Views](#7-views)
8. [Services](#8-services)
9. [Models](#9-models)
10. [Routes](#10-routes)
11. [Validation](#11-validation)
12. [Business Rules](#12-business-rules)
13. [Testing](#13-testing)
14. [Troubleshooting](#14-troubleshooting)

---

## 1. OVERVIEW

The Staff Management Module provides comprehensive staff management capabilities for the Dental Clinic Management System. It includes doctor management, assistant management, receptionist management, schedule management, and leave management with support for availability tracking and performance statistics.

### Key Capabilities
- Doctor Management (CRUD, availability, statistics)
- Assistant Management (CRUD, availability)
- Receptionist Management (CRUD)
- Schedule Management (doctor schedules, working hours)
- Leave Management (doctor leaves, approval workflow)
- Search and filtering
- Status management
- Availability management

---

## 2. FEATURES

### 2.1 Doctor Management
- Full CRUD operations
- User account creation
- Professional information (specialization, license, education)
- Consultation fee and commission rate
- Availability management
- Rating and reviews tracking
- Performance statistics
- Branch assignment

### 2.2 Assistant Management
- Full CRUD operations
- User account creation
- Professional information (license, certification, specialization)
- Years of experience tracking
- Availability management
- Branch assignment

### 2.3 Receptionist Management
- Full CRUD operations
- User account creation
- Branch assignment
- Status management

### 2.4 Schedule Management
- Doctor schedule creation
- Day-of-week scheduling
- Working hours (start/end time)
- Break time management
- Maximum appointments per day
- Availability toggle

### 2.5 Leave Management
- Leave request creation
- Leave types (sick, vacation, personal, emergency)
- Date range selection
- Automatic day calculation
- Approval workflow (pending → approved/rejected)
- Rejection reason tracking

---

## 3. ARCHITECTURE

### 3.1 Module Architecture

```
┌─────────────────────────────────────────┐
│         Controllers                      │
│  - DoctorController                     │
│  - AssistantController                  │
│  - ReceptionistController               │
│  - ScheduleController                   │
│  - LeaveController                      │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Services                         │
│  - DoctorService                        │
│  - AssistantService                     │
│  - ReceptionistService                  │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Models                           │
│  - Doctor                               │
│  - Assistant                            │
│  - Receptionist                         │
│  - Schedule                             │
│  - DoctorLeave                          │
└─────────────────────────────────────────┘
```

### 3.2 Data Flow

1. **Doctor Creation:**
   - User submits form → Service validates → User created → Doctor profile created → Redirect

2. **Schedule Creation:**
   - User selects doctor/day/times → Service validates → Schedule created → Redirect

3. **Leave Request:**
   - Doctor submits leave → Service calculates days → Leave created → Pending status → Admin approves/rejects

---

## 4. FILE STRUCTURE

```
app/
├── Services/
│   ├── DoctorService.php
│   ├── AssistantService.php
│   └── ReceptionistService.php
├── Models/
│   ├── Doctor.php
│   ├── Assistant.php
│   ├── Receptionist.php
│   ├── Schedule.php
│   └── DoctorLeave.php
└── Views/
    └── staff/
        ├── doctors/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        ├── assistants/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        ├── receptionists/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        ├── schedules/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        └── leaves/
            ├── index.php
            ├── create.php
            ├── show.php
            └── edit.php
```

---

## 5. IMPLEMENTATION DETAILS

### 5.1 DoctorService

**Purpose:** Business logic for doctor operations

**Key Methods:**
- `getAllDoctors()` - Get doctors with filters
- `getActiveDoctors()` - Get available doctors
- `getDoctorsByBranch()` - Get doctors by branch
- `getDoctor()` - Get doctor by ID
- `getDoctorWithUser()` - Get doctor with user details
- `createDoctor()` - Create doctor with user account
- `updateDoctor()` - Update doctor and user
- `deleteDoctor()` - Delete doctor (with checks)
- `updateAvailability()` - Toggle availability
- `getDoctorStatistics()` - Get performance statistics
- `getBranches()` - Get available branches

### 5.2 AssistantService

**Purpose:** Business logic for assistant operations

**Key Methods:**
- `getAllAssistants()` - Get assistants with filters
- `getActiveAssistants()` - Get available assistants
- `getAssistantsByBranch()` - Get assistants by branch
- `getAssistant()` - Get assistant by ID
- `getAssistantWithUser()` - Get assistant with user details
- `createAssistant()` - Create assistant with user account
- `updateAssistant()` - Update assistant and user
- `deleteAssistant()` - Delete assistant (with checks)
- `updateAvailability()` - Toggle availability
- `getAssistantStatistics()` - Get statistics
- `getBranches()` - Get available branches

### 5.3 ReceptionistService

**Purpose:** Business logic for receptionist operations

**Key Methods:**
- `getAllReceptionists()` - Get receptionists with filters
- `getActiveReceptionists()` - Get active receptionists
- `getReceptionistsByBranch()` - Get receptionists by branch
- `getReceptionist()` - Get receptionist by ID
- `getReceptionistWithUser()` - Get receptionist with user details
- `createReceptionist()` - Create receptionist with user account
- `updateReceptionist()` - Update receptionist and user
- `deleteReceptionist()` - Delete receptionist
- `getBranches()` - Get available branches

---

## 6. API REFERENCE

### 6.1 Doctors

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/staff/doctors` | List doctors |
| GET | `/staff/doctors/create` | Show create form |
| POST | `/staff/doctors/store` | Store doctor |
| GET | `/staff/doctors/{id}` | Show doctor |
| GET | `/staff/doctors/{id}/edit` | Show edit form |
| POST | `/staff/doctors/{id}/update` | Update doctor |
| POST | `/staff/doctors/{id}/delete` | Delete doctor |
| POST | `/staff/doctors/{id}/availability` | Update availability |
| GET | `/staff/doctors/{id}/statistics` | Get statistics |

### 6.2 Assistants

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/staff/assistants` | List assistants |
| GET | `/staff/assistants/create` | Show create form |
| POST | `/staff/assistants/store` | Store assistant |
| GET | `/staff/assistants/{id}` | Show assistant |
| GET | `/staff/assistants/{id}/edit` | Show edit form |
| POST | `/staff/assistants/{id}/update` | Update assistant |
| POST | `/staff/assistants/{id}/delete` | Delete assistant |
| POST | `/staff/assistants/{id}/availability` | Update availability |

### 6.3 Receptionists

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/staff/receptionists` | List receptionists |
| GET | `/staff/receptionists/create` | Show create form |
| POST | `/staff/receptionists/store` | Store receptionist |
| GET | `/staff/receptionists/{id}` | Show receptionist |
| GET | `/staff/receptionists/{id}/edit` | Show edit form |
| POST | `/staff/receptionists/{id}/update` | Update receptionist |
| POST | `/staff/receptionists/{id}/delete` | Delete receptionist |

### 6.4 Schedules

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/staff/schedules` | List schedules |
| GET | `/staff/schedules/create` | Show create form |
| POST | `/staff/schedules/store` | Store schedule |
| GET | `/staff/schedules/{id}` | Show schedule |
| GET | `/staff/schedules/{id}/edit` | Show edit form |
| POST | `/staff/schedules/{id}/update` | Update schedule |
| POST | `/staff/schedules/{id}/delete` | Delete schedule |

### 6.5 Leaves

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/staff/leaves` | List leaves |
| GET | `/staff/leaves/create` | Show create form |
| POST | `/staff/leaves/store` | Store leave |
| GET | `/staff/leaves/{id}` | Show leave |
| GET | `/staff/leaves/{id}/edit` | Show edit form |
| POST | `/staff/leaves/{id}/update` | Update leave |
| POST | `/staff/leaves/{id}/delete` | Delete leave |
| POST | `/staff/leaves/{id}/approve` | Approve leave |
| POST | `/staff/leaves/{id}/reject` | Reject leave |

---

## 7. VIEWS

### 7.1 Doctor Views

**doctors/index.php**
- Lists all doctors with filters
- Filters: Branch, Availability, Search
- Shows: Name, Email, Branch, Specialization, Fee, Rating, Availability, Status
- Actions: View, Edit, Delete

**doctors/create.php**
- Form to create new doctor
- Sections: Account Info, Personal Info, Professional Info
- Fields: Username, Email, Password, Status, Name, Phone, Branch, Specialization, License, Education, Experience, Fee, Commission, Bio, Availability

**doctors/show.php**
- Displays doctor details
- Shows statistics (appointments, sessions, plans, prescriptions)
- Shows schedule overview

**doctors/edit.php**
- Form to edit doctor
- Pre-populated with existing data
- Password field optional (keep current if blank)

### 7.2 Assistant Views

**assistants/index.php**
- Lists all assistants with filters
- Filters: Branch, Availability, Search
- Shows: Name, Email, Branch, Specialization, Experience, Availability, Status
- Actions: View, Edit, Delete

**assistants/create.php**
- Form to create new assistant
- Sections: Account Info, Personal Info, Professional Info
- Fields: Username, Email, Password, Status, Name, Phone, Branch, Specialization, License, Certification, Experience, Availability

**assistants/show.php**
- Displays assistant details
- Shows statistics (appointments, sessions)

**assistants/edit.php**
- Form to edit assistant
- Pre-populated with existing data

### 7.3 Receptionist Views

**receptionists/index.php**
- Lists all receptionists with filters
- Filters: Branch, Search
- Shows: Name, Email, Phone, Branch, Status
- Actions: View, Edit, Delete

**receptionists/create.php**
- Form to create new receptionist
- Sections: Account Info, Personal Info, Professional Info
- Fields: Username, Email, Password, Status, Name, Phone, Branch

**receptionists/show.php**
- Displays receptionist details

**receptionists/edit.php**
- Form to edit receptionist
- Pre-populated with existing data

### 7.4 Schedule Views

**schedules/index.php**
- Lists all schedules with filters
- Filters: Doctor, Branch, Day
- Shows: Doctor, Branch, Day, Start, End, Break, Max Appointments, Availability
- Actions: View, Edit, Delete

**schedules/create.php**
- Form to create new schedule
- Fields: Doctor, Branch, Day, Start Time, End Time, Break Times, Max Appointments, Availability

**schedules/show.php**
- Displays schedule details
- Shows working hours calculation

**schedules/edit.php**
- Form to edit schedule
- Pre-populated with existing data

### 7.5 Leave Views

**leaves/index.php**
- Lists all leaves with filters
- Filters: Doctor, Status, Leave Type
- Shows: Doctor, Type, Start Date, End Date, Total Days, Reason, Status
- Actions: View, Approve, Reject, Edit (pending only)

**leaves/create.php**
- Form to create new leave request
- Fields: Doctor, Leave Type, Start Date, End Date, Reason

**leaves/show.php**
- Displays leave details
- Shows approval/rejection information

**leaves/edit.php**
- Form to edit leave request
- Only editable if pending status

---

## 8. SERVICES

### 8.1 DoctorService Methods

**Data Retrieval:**
- `getAllDoctors($filters)` - Returns doctors with user and branch info
- `getActiveDoctors()` - Returns available active doctors
- `getDoctorsByBranch($branchId)` - Returns doctors for specific branch
- `getDoctor($id)` - Returns doctor profile
- `getDoctorWithUser($id)` - Returns doctor with user details

**CRUD Operations:**
- `createDoctor($data)` - Creates user and doctor profile
- `updateDoctor($id, $data)` - Updates user and doctor profile
- `deleteDoctor($id)` - Deletes user and doctor (with checks)

**Management:**
- `updateAvailability($id, $isAvailable)` - Toggles availability
- `getDoctorStatistics($id, $fromDate, $toDate)` - Returns performance stats

**Helper:**
- `getBranches()` - Returns active branches for dropdowns

### 8.2 AssistantService Methods

**Data Retrieval:**
- `getAllAssistants($filters)` - Returns assistants with user and branch info
- `getActiveAssistants()` - Returns available active assistants
- `getAssistantsByBranch($branchId)` - Returns assistants for specific branch
- `getAssistant($id)` - Returns assistant profile
- `getAssistantWithUser($id)` - Returns assistant with user details

**CRUD Operations:**
- `createAssistant($data)` - Creates user and assistant profile
- `updateAssistant($id, $data)` - Updates user and assistant profile
- `deleteAssistant($id)` - Deletes user and assistant (with checks)

**Management:**
- `updateAvailability($id, $isAvailable)` - Toggles availability
- `getAssistantStatistics($id, $fromDate, $toDate)` - Returns statistics

**Helper:**
- `getBranches()` - Returns active branches for dropdowns

### 8.3 ReceptionistService Methods

**Data Retrieval:**
- `getAllReceptionists($filters)` - Returns receptionists with user and branch info
- `getActiveReceptionists()` - Returns active receptionists
- `getReceptionistsByBranch($branchId)` - Returns receptionists for specific branch
- `getReceptionist($id)` - Returns receptionist profile
- `getReceptionistWithUser($id)` - Returns receptionist with user details

**CRUD Operations:**
- `createReceptionist($data)` - Creates user and receptionist profile
- `updateReceptionist($id, $data)` - Updates user and receptionist profile
- `deleteReceptionist($id)` - Deletes user and receptionist

**Helper:**
- `getBranches()` - Returns active branches for dropdowns

---

## 9. MODELS

### 9.1 Doctor

**Table:** `doctors`

**Fillable Fields:**
- user_id
- branch_id
- specialization
- license_number
- license_expiry_date
- education
- years_of_experience
- bio
- consultation_fee
- commission_rate
- is_available
- rating
- total_reviews

**Relationships:**
- `user()` - Belongs to user
- `branch()` - Belongs to branch
- `appointments()` - Has many appointments
- `schedules()` - Has many schedules
- `leaves()` - Has many leaves
- `treatmentSessions()` - Has many treatment sessions
- `medicalRecords()` - Has many medical records
- `treatmentPlans()` - Has many treatment plans
- `prescriptions()` - Has many prescriptions

### 9.2 Assistant

**Table:** `assistants`

**Fillable Fields:**
- user_id
- branch_id
- license_number
- certification
- specialization
- years_of_experience
- is_available

**Relationships:**
- `user()` - Belongs to user
- `branch()` - Belongs to branch
- `appointments()` - Has many appointments
- `treatmentSessions()` - Has many treatment sessions

### 9.3 Receptionist

**Table:** `receptionists`

**Fillable Fields:**
- user_id
- branch_id

**Relationships:**
- `user()` - Belongs to user
- `branch()` - Belongs to branch

### 9.4 Schedule

**Table:** `schedules`

**Fillable Fields:**
- doctor_id
- branch_id
- day_of_week
- start_time
- end_time
- break_start_time
- break_end_time
- is_available
- max_appointments

**Relationships:**
- `doctor()` - Belongs to doctor
- `branch()` - Belongs to branch

### 9.5 DoctorLeave

**Table:** `doctor_leaves`

**Fillable Fields:**
- doctor_id
- leave_type
- start_date
- end_date
- total_days
- reason
- status
- approved_by
- approved_at
- rejection_reason

**Relationships:**
- `doctor()` - Belongs to doctor
- `approver()` - Belongs to user (approver)

---

## 10. ROUTES

All staff routes are prefixed with `/staff`:

**Doctors:**
- `/staff/doctors` - List doctors
- `/staff/doctors/create` - Create doctor form
- `/staff/doctors/store` - Store doctor
- `/staff/doctors/{id}` - Show doctor
- `/staff/doctors/{id}/edit` - Edit doctor form
- `/staff/doctors/{id}/update` - Update doctor
- `/staff/doctors/{id}/delete` - Delete doctor
- `/staff/doctors/{id}/availability` - Update availability
- `/staff/doctors/{id}/statistics` - Get statistics

**Assistants:**
- `/staff/assistants` - List assistants
- `/staff/assistants/create` - Create assistant form
- `/staff/assistants/store` - Store assistant
- `/staff/assistants/{id}` - Show assistant
- `/staff/assistants/{id}/edit` - Edit assistant form
- `/staff/assistants/{id}/update` - Update assistant
- `/staff/assistants/{id}/delete` - Delete assistant
- `/staff/assistants/{id}/availability` - Update availability

**Receptionists:**
- `/staff/receptionists` - List receptionists
- `/staff/receptionists/create` - Create receptionist	form
- `/staff/receptionists/store` - Store receptionist
- `/staff/receptionists/{id}` - Show receptionist
- `/staff/receptionists/{id}/edit` - Edit receptionist form
- `/staff/receptionists/{id}/update` - Update receptionist
- `/staff/receptionists/{id}/delete` - Delete receptionist

**Schedules:**
- `/staff/schedules` - List schedules
- `/staff/schedules/create` - Create schedule form
- `/staff/schedules/store` - Store schedule
- `/staff/schedules/{id}` - Show schedule
- `/staff/schedules/{id}/edit` - Edit schedule form
- `/staff/schedules/{id}/update` - Update schedule
- `/staff/schedules/{id}/delete` - Delete schedule

**Leaves:**
- `/staff/leaves` - List leaves
- `/staff/leaves/create` - Create leave form
- `/staff/leaves/store` - Store leave
- `/staff/leaves/{id}` - Show leave
- `/staff/leaves/{id}/edit` - Edit leave form
- `/staff/leaves/{id}/update` - Update leave
- `/staff/leaves/{id}/delete` - Delete leave
- `/staff/leaves/{id}/approve` - Approve leave
- `/staff/leaves/{id}/reject` - Reject leave

---

## 11. VALIDATION

### 11.1 Doctor Validation Rules
- Branch: required, must exist
- Username: required, unique
- Email: required, valid format, unique
- First name: required
- Last name: required
- Password: required on create, min 8 characters
- License expiry: valid date if provided

### 11.2 Assistant Validation Rules
- Branch: required, must exist
- Username: required, unique
- Email: required, valid format, unique
- First name: required
- Last name: required
- Password: required on create, min 8 characters
- Years of experience: non-negative

### 11.3 Receptionist Validation Rules
- Branch: required, must exist
- Username: required, unique
- Email: required, valid format, unique
- First name: required
- Last name: required
- Password: required on create, min 8 characters

### 11.4 Schedule Validation Rules
- Doctor: required, must exist
- Branch: required, must exist
- Day of week: required
- Start time: required
- End time: required
- Max appointments: positive integer

### 11.5 Leave Validation Rules
- Doctor: required, must exist
- Leave type: required
- Start date: required
- End date: required, must be after start date
- Reason: required

---

## 12. BUSINESS RULES

### 12.1 Doctor Rules
- A doctor cannot be deleted if they have appointments
- A doctor cannot be deleted if they have treatment sessions
- User account is created/deleted with doctor profile
- Password is optional on update (keeps current if blank)
- Availability affects appointment scheduling

### 12.2 Assistant Rules
- An assistant cannot be deleted if they have appointments
- An assistant cannot be deleted if they have treatment sessions
- User account is created/deleted with assistant profile
- Password is optional on update (keeps current if blank)

### 12.3 Receptionist Rules
- User account is created/deleted with receptionist profile
- Password is optional on update (keeps current if blank)

### 12.4 Schedule Rules
- A doctor can have multiple schedules (one per day)
- Schedules define working hours and breaks
- Max appointments limits daily capacity
- Availability toggle overrides schedule

### 12.5 Leave Rules
- Only pending leaves can be edited
- Only pending leaves can be approved/rejected
- Approved leaves cannot be modified
- Total days calculated automatically
- Approval workflow: pending → approved/rejected

---

## 13. TESTING

### 13.1 Doctor Testing
- Create doctor with valid data
- Create doctor with duplicate username (should fail)
- Create doctor with invalid email (should fail)
- Delete doctor without appointments (should succeed)
- Delete doctor with appointments (should fail)
- Update availability toggle
- Filter doctors by branch and status

### 13.2 Assistant Testing
- Create assistant with valid data
- Create assistant with duplicate email (should fail)
- Delete assistant without appointments (should succeed)
- Delete assistant with appointments (should fail)
- Update availability toggle

### 13.3 Receptionist Testing
- Create receptionist with valid data
- Update receptionist
- Delete receptionist

### 13.4 Schedule Testing
- Create schedule for doctor
- Create multiple schedules on different days
- Update schedule times
- Delete schedule
- Filter schedules by doctor and day

### 13.5 Leave Testing
- Create leave request
- Calculate total days correctly
- Approve pending leave
- Reject pending leave with reason
- Edit pending leave
- Attempt to edit approved leave (should fail)

---

## 14. TROUBLESHOOTING

### 14.1 Common Issues

**Issue:** Doctor deletion fails
**Solution:** Check if doctor has appointments or treatment sessions. Cancel or reassign them first.

**Issue:** Username already exists
**Solution:** Use a unique username. Check existing users before creation.

**Issue:** Schedule not showing
**Solution:** Verify doctor is assigned and schedule is marked as available.

**Issue:** Leave cannot be edited
**Solution:** Leave must be in pending status to be editable. Approved/rejected leaves are locked.

**Issue:** Availability not updating
**Solution:** Check if the updateAvailability method is being called correctly.

### 14.2 Data Integrity

**Orphaned Users:** Users without staff profiles
**Solution:** Implement foreign key constraints in database

**Orphaned Schedules:** Schedules without valid doctor
**Solution:** Validate doctor before schedule creation

**Circular References:** Leave → Doctor → Leave
**Solution:** Prevent deletion of doctor with active leaves

---

**END OF DOCUMENT**
