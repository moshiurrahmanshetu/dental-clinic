# Treatment Module Documentation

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

The Treatment Module provides comprehensive dental treatment management capabilities for the Dental Clinic Management System. It includes treatment catalog management, treatment planning, session tracking, and prescription management with support for tooth charting and progress tracking.

### Key Capabilities
- Treatment Category Management (hierarchical categories)
- Treatment Catalog (services with pricing and duration)
- Treatment Plans (multi-session treatment plans)
- Treatment Sessions (individual treatment executions)
- Prescription Management (medication prescriptions)
- Progress Tracking (plan completion status)
- Tooth Chart Support (tooth-specific treatments)
- Follow-up Scheduling

---

## 2. FEATURES

### 2.1 Treatment Categories
- Hierarchical category structure (parent/child)
- Category icons and color coding
- Sort order for display
- Active/inactive status
- Treatment count per category

### 2.2 Treatment Catalog
- Treatment code generation
- Category association
- Default pricing and duration
- Resource requirements (doctor, assistant, anesthesia)
- Active/inactive status
- Treatment search and filtering

### 2.3 Treatment Plans
- Patient-specific treatment plans
- Doctor assignment
- Estimated vs actual cost tracking
- Discount support (percentage and amount)
- Plan status workflow (draft → proposed → approved → in_progress → completed)
- Patient approval workflow
- Start and completion date tracking
- Progress tracking (sessions completed/total)
- Notes and diagnosis

### 2.4 Treatment Sessions
- Session scheduling (date and time)
- Patient, doctor, and assistant assignment
- Treatment selection
- Appointment linking
- Tooth number and position tracking
- Before/after photo support
- Clinical notes
- Session status (scheduled → in_progress → completed → cancelled)
- Actual cost tracking
- Duration tracking

### 2.5 Prescriptions
- Patient and doctor assignment
- Appointment linking
- Diagnosis recording
- Prescription notes (medications, dosages, instructions)
- Active/inactive status
- Print functionality

---

## 3. ARCHITECTURE

### 3.1 Module Architecture

```
┌─────────────────────────────────────────┐
│         TreatmentController              │
│  - HTTP request handling                 │
│  - Response rendering                    │
│  - CSRF validation                       │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         TreatmentService                 │
│  - Business logic                        │
│  - Data validation                       │
│  - Progress calculation                  │
│  - Statistics generation                 │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Models                           │
│  - TreatmentCategory                     │
│  - Treatment                             │
│  - TreatmentPlan                         │
│  - TreatmentSession                      │
│  - Prescription                          │
└─────────────────────────────────────────┘
```

### 3.2 Data Flow

1. **Treatment Creation:**
   - User submits form → Controller validates → Service validates → Model stores → Audit log

2. **Treatment Plan Creation:**
   - User selects patient/doctor → Service validates → Plan created → Sessions can be added

3. **Session Execution:**
   - Session scheduled → Doctor performs treatment → Session completed → Progress updated

4. **Prescription:**
   - Doctor prescribes → Prescription created → Can be printed → Linked to appointment

---

## 4. FILE STRUCTURE

```
app/
├── Controllers/
│   └── TreatmentController.php
├── Services/
│   └── TreatmentService.php
├── Models/
│   ├── TreatmentCategory.php
│   ├── Treatment.php
│   ├── TreatmentPlan.php
│   ├── TreatmentSession.php
│   └── Prescription.php
└── Views/
    └── treatments/
        ├── index.php
        ├── create.php
        ├── show.php
        ├── edit.php
        ├── categories/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        ├── plans/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        ├── sessions/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   └── edit.php
        └── prescriptions/
            ├── index.php
            ├── create.php
            ├── show.php
            └── edit.php
```

---

## 5. IMPLEMENTATION DETAILS

### 5.1 TreatmentController

**Purpose:** Handle HTTP requests for treatment operations

**Key Methods:**
- `categories()` - List treatment categories
- `createCategory()` - Show category creation form
- `storeCategory()` - Store new category
- `showCategory()` - Display category details
- `editCategory()` - Show category edit form
- `updateCategory()` - Update category
- `deleteCategory()` - Delete category
- `index()` - List treatments
- `create()` - Show treatment creation form
- `store()` - Store new treatment
- `show()` - Display treatment details
- `edit()` - Show treatment edit form
- `update()` - Update treatment
- `delete()` - Delete treatment
- `plans()` - List treatment plans
- `createPlan()` - Show plan creation form
- `storePlan()` - Store new plan
- `showPlan()` - Display plan details
- `editPlan()` - Show plan edit form
- `updatePlan()` - Update plan
- `deletePlan()` - Delete plan
- `approvePlan()` - Approve plan (patient)
- `sessions()` - List treatment sessions
- `createSession()` - Show session creation form
- `storeSession()` - Store new session
- `showSession()` - Display session details
- `editSession()` - Show session edit form
- `updateSession()` - Update session
- `deleteSession()` - Delete session
- `completeSession()` - Complete session
- `prescriptions()` - List prescriptions
- `createPrescription()` - Show prescription creation form
- `storePrescription()` - Store new prescription
- `showPrescription()` - Display prescription details
- `editPrescription()` - Show prescription edit form
- `updatePrescription()` - Update prescription
- `deletePrescription()` - Delete prescription
- `getTreatmentsByCategory()` - AJAX endpoint for treatments
- `getPlanProgress()` - AJAX endpoint for plan progress

### 5.2 TreatmentService

**Purpose:** Business logic for treatment operations

**Key Methods:**
- `getAllCategories()` - Get all categories
- `getActiveCategories()` - Get active categories
- `getParentCategories()` - Get parent categories for dropdown
- `getCategory()` - Get category by ID
- `createCategory()` - Create new category
- `updateCategory()` - Update category
- `deleteCategory()` - Delete category
- `getAllTreatments()` - Get treatments with filters
- `getActiveTreatments()` - Get active treatments
- `getTreatmentsByCategory()` - Get treatments by category
- `getTreatment()` - Get treatment by ID
- `createTreatment()` - Create new treatment
- `updateTreatment()` - Update treatment
- `deleteTreatment()` - Delete treatment
- `getAllPlans()` - Get treatment plans with filters
- `getActivePlans()` - Get active plans
- `getPlan()` - Get plan by ID
- `createPlan()` - Create new plan
- `updatePlan()` - Update plan
- `deletePlan()` - Delete plan
- `approvePlan()` - Approve plan
- `getPlanSessions()` - Get plan sessions
- `getPlanProgress()` - Calculate plan progress
- `getAllSessions()` - Get sessions with filters
- `getSession()` - Get session by ID
- `createSession()` - Create new session
- `updateSession()` - Update session
- `deleteSession()` - Delete session
- `completeSession()` - Complete session
- `getAllPrescriptions()` - Get prescriptions with filters
- `getPrescription()` - Get prescription by ID
- `createPrescription()` - Create new prescription
- `updatePrescription()` - Update prescription
- `deletePrescription()` - Delete prescription
- `getTreatmentStatistics()` - Get treatment statistics

### 5.3 Validation

**Category Validation:**
- Category name required
- Category name max 255 characters
- Parent category must exist

**Treatment Validation:**
- Category required and must exist
- Treatment name required
- Treatment name max 255 characters
- Default price required and positive
- Default duration required and at least 1 minute

**Plan Validation:**
- Patient required and must exist
- Doctor required and must exist
- Plan name required
- Total estimated cost required and positive

**Session Validation:**
- Patient required and must exist
- Doctor required and must exist
- Treatment required and must exist
- Session date required
- Session time required
- Duration required and at least 1 minute
- Assistant must exist if provided
- Appointment must exist if provided

**Prescription Validation:**
- Patient required and must exist
- Doctor required and must exist
- Either notes or diagnosis required
- Appointment must exist if provided

---

## 6. API REFERENCE

### 6.1 Treatment Categories

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/treatments/categories` | List all categories |
| GET | `/treatments/categories/create` | Show create form |
| POST | `/treatments/categories/store` | Store new category |
| GET | `/treatments/categories/{id}` | Show category details |
| GET | `/treatments/categories/{id}/edit` | Show edit form |
| POST | `/treatments/categories/{id}/update` | Update category |
| POST | `/treatments/categories/{id}/delete` | Delete category |

### 6.2 Treatments

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/treatments` | List treatments |
| GET | `/treatments/create` | Show create form |
| POST | `/treatments/store` | Store new treatment |
| GET | `/treatments/{id}` | Show treatment details |
| GET | `/treatments/{id}/edit` | Show edit form |
| POST | `/treatments/{id}/update` | Update treatment |
| POST | `/treatments/{id}/delete` | Delete treatment |
| GET | `/treatments/treatments-by-category` | Get treatments by category (AJAX) |

### 6.3 Treatment Plans

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/treatments/plans` | List treatment plans |
| GET | `/treatments/plans/create` | Show create form |
| POST | `/treatments/plans/store` | Store new plan |
| GET | `/treatments/plans/{id}` | Show plan details |
| GET | `/treatments/plans/{id}/edit` | Show edit form |
| POST | `/treatments/plans/{id}/update` | Update plan |
| POST | `/treatments/plans/{id}/delete` | Delete plan |
| POST | `/treatments/plans/{id}/approve` | Approve plan |
| GET | `/treatments/plans/{id}/progress` | Get plan progress (AJAX) |

### 6.4 Treatment Sessions

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/treatments/sessions` | List sessions |
| GET | `/treatments/sessions/create` | Show create form |
| POST | `/treatments/sessions/store` | Store new session |
| GET | `/treatments/sessions/{id}` | Show session details |
| GET | `/treatments/sessions/{id}/edit` | Show edit form |
| POST | `/treatments/sessions/{id}/update` | Update session |
| POST | `/treatments/sessions/{id}/delete` | Delete session |
| POST | `/treatments/sessions/{id}/complete` | Complete session |

### 6.5 Prescriptions

| Method | Endpoint | Description |
|--------|-----------|-------------|
| GET | `/treatments/prescriptions` | List prescriptions |
| GET | `/treatments/prescriptions/create` | Show create form |
| POST | `/treatments/prescriptions/store` | Store new prescription |
| GET | `/treatments/prescriptions/{id}` | Show prescription details |
| GET | `/treatments/prescriptions/{id}/edit` | Show edit form |
| POST | `/treatments/prescriptions/{id}/update` | Update prescription |
| POST | `/treatments/prescriptions/{id}/delete` | Delete prescription |

---

## 7. VIEWS

### 7.1 Category Views

**categories/index.php**
- Lists all treatment categories
- Shows category name, slug, parent, treatment count, sort order, status
- Actions: View, Edit, Delete

**categories/create.php**
- Form to create new category
- Fields: Name, Parent Category, Description, Icon, Color Code, Sort Order, Active

**categories/show.php**
- Displays category details
- Shows treatments in category
- Shows subcategories

**categories/edit.php**
- Form to edit category
- Pre-populated with existing data

### 7.2 Treatment Views

**index.php**
- Lists all treatments with filters
- Filters: Category, Status, Search
- Shows: Code, Name, Category, Price, Duration, Requirements, Status
- Actions: View, Edit, Delete

**create.php**
- Form to create new treatment
- Fields: Category, Code, Name, Description, Price, Duration, Requirements, Active

**show.php**
- Displays treatment details
- Shows treatment sessions

**edit.php**
- Form to edit treatment
- Pre-populated with existing data

### 7.3 Plan Views

**plans/index.php**
- Lists all treatment plans with filters
- Filters: Patient, Doctor, Status
- Shows: Plan Name, Patient, Doctor, Estimated Cost, Actual Cost, Status, Progress
- Actions: View, Edit, Approve, Delete
- AJAX progress loading

**plans/create.php**
- Form to create new treatment plan
- Fields: Patient, Doctor, Plan Name, Diagnosis, Estimated Cost, Discount, Dates, Status, Notes

**plans/show.php**
- Displays plan details
- Shows plan progress with progress bar
- Lists treatment sessions
- Actions: Add Session

**plans/edit.php**
- Form to edit treatment plan
- Pre-populated with existing data

### 7.4 Session Views

**sessions/index.php**
- Lists all sessions with filters
- Filters: Plan, Patient, Doctor, Status, Date Range
- Shows: Date, Patient, Doctor, Treatment, Tooth, Duration, Status
- Actions: View, Edit, Complete

**sessions/create.php**
- Form to create new session
- Fields: Plan, Patient, Doctor, Assistant, Treatment, Appointment, Duration, Date/Time, Tooth, Notes, Clinical Notes

**sessions/show.php**
- Displays session details
- Shows before/after photos
- Actions: Edit, Complete

**sessions/edit.php**
- Form to edit session
- Pre-populated with existing data

### 7.5 Prescription Views

**prescriptions/index.php**
- Lists all prescriptions with filters
- Filters: Patient, Doctor, Appointment, Status
- Shows: ID, Patient, Doctor, Appointment, Diagnosis, Status, Date
- Actions: View, Edit, Delete

**prescriptions/create.php**
- Form to create new prescription
- Fields: Patient, Doctor, Appointment, Diagnosis, Notes, Active

**prescriptions/show.php**
- Displays prescription details
- Print functionality

**prescriptions/edit.php**
- Form to edit prescription
- Pre-populated with existing data

---

## 8. SERVICES

### 8.1 TreatmentService Methods

**Category Management:**
- `getAllCategories()` - Returns all categories sorted by sort order
- `getActiveCategories()` - Returns only active categories
- `getParentCategories()` - Returns root categories for parent selection
- `createCategory()` - Creates category with auto-generated slug
- `deleteCategory()` - Deletes category if no treatments or subcategories

**Treatment Management:**
- `getAllTreatments()` - Returns treatments with optional filters
- `getActiveTreatments()` - Returns only active treatments
- `createTreatment()` - Creates treatment with auto-generated code
- `deleteTreatment()` - Deletes treatment if not used in sessions

**Plan Management:**
- `getAllPlans()` - Returns plans with optional filters
- `getActivePlans()` - Returns non-completed plans
- `createPlan()` - Creates plan with audit trail
- `deletePlan()` - Deletes plan if draft or proposed
- `approvePlan()` - Marks plan as patient-approved
- `getPlanProgress()` - Calculates completion percentage

**Session Management:**
- `getAllSessions()` - Returns sessions with patient/doctor names
- `createSession()` - Creates session with validation
- `completeSession()` - Marks session as completed, updates plan if all done
- `deleteSession()` - Deletes session if not started

**Prescription Management:**
- `getAllPrescriptions()` - Returns prescriptions with filters
- `createPrescription()` - Creates prescription with validation

**Helper Methods:**
- `getActivePatients()` - Returns active patients for dropdowns
- `getActiveDoctors()` - Returns available doctors with names
- `getActiveAssistants()` - Returns available assistants with names
- `getAvailableAppointments()` - Returns scheduled appointments
- `getTreatmentStatistics()` - Returns treatment statistics for reports

---

## 9. MODELS

### 9.1 TreatmentCategory

**Table:** `treatment_categories`

**Fillable Fields:**
- category_name
- category_slug
- description
- parent_category_id
- icon
- color_code
- sort_order
- is_active

**Relationships:**
- `treatments()` - Has many treatments
- `parent()` - Belongs to parent category
- `subcategories()` - Has many subcategories

### 9.2 Treatment

**Table:** `treatments`

**Fillable Fields:**
- category_id
- treatment_code
- treatment_name
- description
- default_price
- default_duration
- is_active
- requires_doctor
- requires_assistant
- requires_anesthesia

**Relationships:**
- `category()` - Belongs to category
- `sessions()` - Has many treatment sessions

### 9.3 TreatmentPlan

**Table:** `treatment_plans`

**Fillable Fields:**
- patient_id
- doctor_id
- plan_name
- diagnosis
- total_estimated_cost
- total_actual_cost
- discount_amount
- discount_percentage
- status
- start_date
- estimated_completion_date
- actual_completion_date
- notes
- patient_approval
- patient_approved_at
- created_by
- updated_by

**Relationships:**
- `patient()` - Belongs to patient
- `doctor()` - Belongs to doctor
- `sessions()` - Has many treatment sessions

### 9.4 TreatmentSession

**Table:** `treatment_sessions`

**Fillable Fields:**
- plan_id
- patient_id
- doctor_id
- assistant_id
- appointment_id
- treatment_id
- session_date
- session_time
- duration
- tooth_number
- tooth_position
- before_photo
- after_photo
- notes
- clinical_notes
- status
- actual_cost

**Relationships:**
- `plan()` - Belongs to treatment plan
- `patient()` - Belongs to patient
- `doctor()` - Belongs to doctor
- `assistant()` - Belongs to assistant
- `appointment()` - Belongs to appointment
- `treatment()` - Belongs to treatment

### 9.5 Prescription

**Table:** `prescriptions`

**Fillable Fields:**
- patient_id
- doctor_id
- appointment_id
- diagnosis
- notes
- is_active

**Relationships:**
- `patient()` - Belongs to patient
- `doctor()` - Belongs to doctor
- `appointment()` - Belongs to appointment

---

## 10. ROUTES

All treatment routes are prefixed with `/treatments`:

**Categories:**
- `/treatments/categories` - List categories
- `/treatments/categories/create` - Create category form
- `/treatments/categories/store` - Store category
- `/treatments/categories/{id}` - Show category
- `/treatments/categories/{id}/edit` - Edit category form
- `/treatments/categories/{id}/update` - Update category
- `/treatments/categories/{id}/delete` - Delete category

**Treatments:**
- `/treatments` - List treatments
- `/treatments/create` - Create treatment form
- `/treatments/store` - Store treatment
- `/treatments/{id}` - Show treatment
- `/treatments/{id}/edit` - Edit treatment form
- `/treatments/{id}/update` - Update treatment
- `/treatments/{id}/delete` - Delete treatment
- `/treatments/treatments-by-category` - AJAX: Get treatments by category

**Plans:**
- `/treatments/plans` - List plans
- `/treatments/plans/create` - Create plan form
- `/treatments/plans/store` - Store plan
- `/treatments/plans/{id}` - Show plan
- `/treatments/plans/{id}/edit` - Edit plan form
- `/treatments/plans/{id}/update` - Update plan
- `/treatments/plans/{id}/delete` - Delete plan
- `/treatments/plans/{id}/approve` - Approve plan
- `/treatments/plans/{id}/progress` - AJAX: Get plan progress

**Sessions:**
- `/treatments/sessions` - List sessions
- `/treatments/sessions/create` - Create session form
- `/treatments/sessions/store` - Store session
- `/treatments/sessions/{id}` - Show session
- `/treatments/sessions/{id}/edit` - Edit session form
- `/treatments/sessions/{id}/update` - Update session
- `/treatments/sessions/{id}/delete` - Delete session
- `/treatments/sessions/{id}/complete` - Complete session

**Prescriptions:**
- `/treatments/prescriptions` - List prescriptions
- `/treatments/prescriptions/create` - Create prescription form
- `/treatments/prescriptions/store` - Store prescription
- `/treatments/prescriptions/{id}` - Show prescription
- `/treatments/prescriptions/{id}/edit` - Edit prescription form
- `/treatments/prescriptions/{id}/update` - Update prescription
- `/treatments/prescriptions/{id}/delete` - Delete prescription

---

## 11. VALIDATION

### 11.1 Category Validation Rules
- Category name: required, max 255 characters
- Parent category: must exist if provided

### 11.2 Treatment Validation Rules
- Category: required, must exist
- Treatment name: required, max 255 characters
- Default price: required, must be positive
- Default duration: required, minimum 1 minute

### 11.3 Plan Validation Rules
- Patient: required, must exist
- Doctor: required, must exist
- Plan name: required
- Total estimated cost: required, must be positive

### 11.4 Session Validation Rules
- Patient: required, must exist
- Doctor: required, must exist
- Treatment: required, must exist
- Session date: required
- Session time: required
- Duration: required, minimum 1 minute
- Assistant: must exist if provided
- Appointment: must exist if provided

### 11.5 Prescription Validation Rules
- Patient: required, must exist
- Doctor: required, must exist
- Notes or diagnosis: at least one required
- Appointment: must exist if provided

---

## 12. BUSINESS RULES

### 12.1 Category Rules
- A category cannot be deleted if it has treatments
- A category cannot be deleted if it has subcategories
- Category slugs are auto-generated from names
- Categories can be nested (parent/child relationship)

### 12.2 Treatment Rules
- A treatment cannot be deleted if it's used in sessions
- Treatment codes are auto-generated if not provided
- Treatment prices and durations are defaults (can be overridden in sessions)
- Treatments can require doctor, assistant, or anesthesia

### 12.3 Plan Rules
- Only draft or proposed plans can be deleted
- Approved or in-progress plans cannot be deleted
- Plans must be approved by patient before execution
- Plan status workflow: draft → proposed → approved → in_progress → completed
- When all sessions are completed, plan status auto-updates to completed
- Discounts can be percentage-based or fixed amount

### 12.4 Session Rules
- Scheduled or in-progress sessions cannot be deleted
- Completed sessions cannot be edited
- Sessions can be linked to appointments
- Sessions can have before/after photos
- Actual cost can differ from treatment default price
- Tooth number and position support dental charting

### 12.5 Prescription Rules
- Prescriptions can be linked to appointments
- Prescriptions can be active or inactive
- Either diagnosis or notes must be provided
- Prescriptions can be printed

---

## 13. TESTING

### 13.1 Category Testing
- Create category with valid data
- Create category with parent
- Create category with invalid parent (should fail)
- Delete category without treatments (should succeed)
- Delete category with treatments (should fail)
- Update category name (slug should auto-update)

### 13.2 Treatment Testing
- Create treatment with valid data
- Create treatment without category (should fail)
- Create treatment with negative price (should fail)
- Delete unused treatment (should succeed)
- Delete used treatment (should fail)
- Filter treatments by category and status

### 13.3 Plan Testing
- Create plan with valid data
- Create plan without patient (should fail)
- Approve proposed plan
- Delete draft plan (should succeed)
- Delete approved plan (should fail)
- Check plan progress calculation
- Complete all sessions (plan should auto-complete)

### 13.4 Session Testing
- Create session with valid data
- Create session without treatment (should fail)
- Complete session with notes
- Delete scheduled session (should succeed)
- Delete completed session (should fail)
- Link session to appointment

### 13.5 Prescription Testing
- Create prescription with valid data
- Create prescription without notes/diagnosis (should fail)
- Print prescription
- Update prescription
- Delete prescription

---

## 14. TROUBLESHOOTING

### 14.1 Common Issues

**Issue:** Category deletion fails
**Solution:** Check if category has treatments or subcategories. Delete or move them first.

**Issue:** Treatment code not generating
**Solution:** Check if treatment code is manually provided. Leave empty for auto-generation.

**Issue:** Plan progress not updating
**Solution:** Ensure sessions are marked as completed. Check AJAX endpoint is working.

**Issue:** Session cannot be completed
**Solution:** Verify session status is "in_progress". Only in-progress sessions can be completed.

**Issue:** Prescription not showing in list
**Solution:** Check if prescription is active. Filter may be hiding inactive prescriptions.

### 14.2 Data Integrity

** orphaned Sessions:** Sessions without valid plan, patient, or treatment
**Solution:** Implement foreign key constraints in database

**Orphaned Plans:** Plans without valid patient or doctor
**Solution:** Validate before creation/update

**Circular References:** Plan → Session → Plan
**Solution:** Prevent session from being added to completed plans

---

**END OF DOCUMENT**
