# Patient Management Module Documentation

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

The Patient Management Module is a comprehensive system for managing patient registration, profiles, medical records, and history. It provides complete patient lifecycle management from registration through ongoing care, including medical history tracking, file management, and comprehensive history views.

### Key Capabilities
- Patient registration with auto-generated patient numbers
- Comprehensive patient profiles with photos
- Medical history tracking (chronic diseases, surgeries, medications)
- Dental history tracking (treatments, habits, oral hygiene)
- Family history tracking (hereditary conditions)
- Allergy management with severity levels
- File upload system (reports, X-rays, documents)
- Visit history tracking
- Treatment history tracking
- Prescription history tracking
- Invoice history tracking
- Search functionality
- Audit trail for all changes

---

## 2. FEATURES

### 2.1 Patient Registration
- Complete personal information capture
- Address management
- Emergency contact information
- Photo upload
- Insurance information
- Medical alerts (allergies, conditions)
- Auto-generated patient numbers

### 2.2 Patient Profile
- Comprehensive patient dashboard
- Photo display
- Personal information summary
- Medical alerts display
- Tabbed interface for different sections
- Quick actions (edit, book appointment)

### 2.3 Medical History
- Chronic diseases tracking
- Previous surgeries
- Current medications
- Family medical history
- Lifestyle habits
- Notes and additional information

### 2.4 Dental History
- Previous dental treatments
- Dental habits
- Oral hygiene routine
- Dental anxiety level
- Notes and additional information

### 2.5 Family History
- Father's medical history
- Mother's medical history
- Siblings' medical history
- Known hereditary conditions
- Notes and additional information

### 2.6 Allergy Information
- Drug allergies
- Food allergies
- Environmental allergies
- Other allergies
- Allergy severity levels
- Critical safety alerts

### 2.7 Uploaded Reports
- File upload with category selection
- Supported formats: PDF, JPG, PNG, DICOM
- Categories: Reports, X-Rays, Photos, Documents, Insurance
- File size validation (10MB max)
- File type validation
- View and download functionality
- File deletion with confirmation

### 2.8 Uploaded X-Rays
- DICOM support
- X-ray category
- Medical imaging storage
- View and download functionality

### 2.9 Visit History
- Complete appointment history
- Doctor information
- Appointment type and status
- Date and time details
- Quick access to appointment details

### 2.10 Treatment History
- Treatment plan history
- Treatment details
- Doctor information
- Cost tracking (estimated vs actual)
- Status tracking
- Quick access to treatment plans

### 2.11 Prescription History
- Prescription records
- Doctor information
- Diagnosis
- Notes
- Active/inactive status
- Quick access to prescriptions

### 2.12 Invoice History
- Complete billing history
- Invoice details
- Payment tracking
- Balance tracking
- Status tracking
- Print functionality

---

## 3. BUSINESS RULES

### 3.1 Patient Number Generation
**Rule:** Each patient receives a unique identifier.

**Format:** `PAT-{branch_id}-{YYYYMMDD}-{sequence}`

**Implementation:**
```php
PatientService::generatePatientNumber($branchId)
```

**Example:** `PAT-1-20240624-0001`

### 3.2 Email Uniqueness
**Rule:** Email addresses must be unique across all patients.

**Implementation:**
- Validation during registration
- Validation during update (if changed)
- Error message if duplicate exists

### 3.3 Patient Deletion
**Rule:** Patients with existing appointments cannot be deleted.

**Implementation:**
```php
PatientService::deletePatient($id)
```

**Logic:**
- Check for existing appointments
- Throw exception if appointments exist
- Allow deletion only if no appointments

### 3.4 File Upload Validation
**Rule:** Uploaded files must meet type and size requirements.

**Allowed Types:**
- Images: JPEG, JPG, PNG, GIF
- Documents: PDF, DOC, DOCX
- Medical: DICOM

**Maximum Size:** 10MB

**Implementation:**
```php
FileService::validateFile($file)
```

### 3.5 Audit Trail
**Rule:** All patient changes must be logged.

**Implementation:**
```php
AuditService::log($action, $entityType, $entityId, $description, $oldValues, $newValues)
```

**Logged Actions:**
- create
- update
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
- **Model:** `Patient.php` - Data access and relationships
- **View:** `patients/*.php` - UI templates
- **Controller:** `PatientController.php` - Request handling

### 4.2 Service Layer
- **PatientService:** Business logic and validation
- **FileService:** File upload and management
- **AuditService:** Activity logging

### 4.3 Helper Layer
- **Auth:** Authentication
- **Session:** Session management
- **Request:** Request handling
- **Response:** Response formatting

---

## 5. FILE STRUCTURE

```
app/
├── Controllers/
│   └── PatientController.php
├── Models/
│   ├── Patient.php
│   ├── PatientAddress.php
│   ├── MedicalRecord.php
│   └── UploadedFile.php
├── Services/
│   ├── PatientService.php
│   ├── FileService.php
│   └── AuditService.php
└── Views/
    └── patients/
        ├── index.php
        ├── create.php
        ├── show.php
        ├── edit.php
        ├── medical-history.php
        ├── dental-history.php
        ├── family-history.php
        ├── allergies.php
        ├── files.php
        ├── visit-history.php
        ├── treatment-history.php
        ├── prescription-history.php
        └── invoice-history.php

routes/
└── web.php (updated)
```

---

## 6. API REFERENCE

### 6.1 Controller Methods

#### index()
**Route:** `GET /patients`
**Purpose:** Display patients list
**Filters:** search, status

#### create()
**Route:** `GET /patients/create`
**Purpose:** Display registration form

#### store()
**Route:** `POST /patients/store`
**Purpose:** Register new patient
**Validation:** All required fields

#### show()
**Route:** `GET /patients/{id}`
**Purpose:** Display patient profile
**Data:** Patient info, medical history, dental history, family history, allergies, visit history, treatment history, prescription history, invoice history, uploaded files

#### edit()
**Route:** `GET /patients/{id}/edit`
**Purpose:** Display edit form

#### update()
**Route:** `POST /patients/{id}/update`
**Purpose:** Update patient

#### delete()
**Route:** `POST /patients/{id}/delete`
**Purpose:** Delete patient

#### medicalHistory()
**Route:** `GET /patients/{id}/medical-history`
**Purpose:** Display medical history form

#### updateMedicalHistory()
**Route:** `POST /patients/{id}/medical-history`
**Purpose:** Update medical history

#### dentalHistory()
**Route:** `GET /patients/{id}/dental-history`
**Purpose:** Display dental history form

#### updateDentalHistory()
**Route:** `POST /patients/{id}/dental-history`
**Purpose:** Update dental history

#### familyHistory()
**Route:** `GET /patients/{id}/family-history`
**Purpose:** Display family history form

#### updateFamilyHistory()
**Route:** `POST /patients/{id}/family-history`
**Purpose:** Update family history

#### allergies()
**Route:** `GET /patients/{id}/allergies`
**Purpose:** Display allergies form

#### updateAllergies()
**Route:** `POST /patients/{id}/allergies`
**Purpose:** Update allergies

#### files()
**Route:** `GET /patients/{id}/files`
**Purpose:** Display uploaded files

#### uploadFile()
**Route:** `POST /patients/{id}/files/upload`
**Purpose:** Upload new file

#### deleteFile()
**Route:** `POST /patients/{id}/files/{fileId}/delete`
**Purpose:** Delete uploaded file

#### visitHistory()
**Route:** `GET /patients/{id}/visit-history`
**Purpose:** Display visit history

#### treatmentHistory()
**Route:** `GET /patients/{id}/treatment-history`
**Purpose:** Display treatment history

#### prescriptionHistory()
**Route:** `GET /patients/{id}/prescription-history`
**Purpose:** Display prescription history

#### invoiceHistory()
**Route:** `GET /patients/{id}/invoice-history`
**Purpose:** Display invoice history

#### search()
**Route:** `GET /patients/search`
**Purpose:** AJAX search endpoint
**Parameters:** q (search query)

---

## 7. VIEWS

### 7.1 index.php
**Purpose:** List view with search and filters
**Features:**
- Search by name, patient number, phone, email
- Status filter (active/inactive)
- Sortable table
- Quick actions (view, edit, book appointment)
- Patient photo display
- Status badges

### 7.2 create.php
**Purpose:** Patient registration form
**Features:**
- Personal information section
- Address section
- Emergency contact section
- Medical information section
- Insurance information section
- Photo upload
- Notes field
- Validation

### 7.3 show.php
**Purpose:** Comprehensive patient profile
**Features:**
- Patient photo display
- Personal information summary
- Medical alerts display
- Tabbed interface:
  - Medical History
  - Dental History
  - Family History
  - Allergies
  - Visit History
  - Treatment History
  - Prescriptions
  - Invoices
  - Files
- Quick actions (edit, book appointment)

### 7.4 edit.php
**Purpose:** Patient edit form
**Features:**
- Pre-populated form
- Photo upload (change)
- Status management
- All registration fields
- Validation

### 7.5 medical-history.php
**Purpose:** Medical history form
**Features:**
- Chronic diseases
- Previous surgeries
- Current medications
- Family medical history
- Lifestyle habits
- Notes field

### 7.6 dental-history.php
**Purpose:** Dental history form
**Features:**
- Previous dental treatments
- Dental habits
- Oral hygiene
- Dental anxiety level
- Notes field

### 7.7 family-history.php
**Purpose:** Family history form
**Features:**
- Father's medical history
- Mother's medical history
- Siblings' medical history
- Hereditary conditions
- Notes field

### 7.8 allergies.php
**Purpose:** Allergies form
**Features:**
- Drug allergies
- Food allergies
- Environmental allergies
- Other allergies
- Allergy severity level
- Safety alert banner
- Notes field

### 7.9 files.php
**Purpose:** File management
**Features:**
- Upload form with category selection
- File type validation
- File size validation
- Files list with details
- View functionality
- Download functionality
- Delete functionality

### 7.10 visit-history.php
**Purpose:** Visit history display
**Features:**
- Complete appointment list
- Doctor information
- Appointment type and status
- Date and time
- Quick access to appointment details
- Book appointment button

### 7.11 treatment-history.php
**Purpose:** Treatment history display
**Features:**
- Treatment plan list
- Treatment details
- Doctor information
- Cost tracking
- Status tracking
- Quick access to treatment plans

### 7.12 prescription-history.php
**Purpose:** Prescription history display
**Features:**
- Prescription list
- Doctor information
- Diagnosis
- Notes
- Status tracking
- Quick access to prescriptions

### 7.13 invoice-history.php
**Purpose:** Invoice history display
**Features:**
- Invoice list
- Cost breakdown
- Payment tracking
- Balance tracking
- Status tracking
- Print functionality
- Quick access to invoices

---

## 8. SERVICES

### 8.1 PatientService

#### Methods

**getAllPatients(array $filters)**
- Returns filtered patients
- Supports branch, search, status filters

**getPatient(int $id)**
- Returns single patient
- Includes relationships

**registerPatient(array $data)**
- Registers new patient
- Validates required fields
- Checks email uniqueness
- Auto-generates patient number
- Creates address if provided
- Logs audit trail

**updatePatient(int $id, array $data)**
- Updates patient
- Validates email uniqueness
- Logs audit trail

**deletePatient(int $id)**
- Deletes patient
- Checks for existing appointments
- Logs audit trail

**generatePatientNumber(int $branchId)**
- Generates unique patient number
- Format: PAT-{branch_id}-{YYYYMMDD}-{sequence}

**addAddress(array $data)**
- Adds patient address

**getAddresses(int $patientId)**
- Returns patient addresses

**getMedicalHistory(int $patientId)**
- Returns medical history records

**updateMedicalHistory(int $patientId, array $data)**
- Updates or creates medical history

**getDentalHistory(int $patientId)**
- Returns dental history records

**updateDentalHistory(int $patientId, array $data)**
- Updates or creates dental history

**getFamilyHistory(int $patientId)**
- Returns family history records

**updateFamilyHistory(int $patientId, array $data)**
- Updates or creates family history

**getAllergies(int $patientId)**
- Returns allergy records

**updateAllergies(int $patientId, array $data)**
- Updates or creates allergy records

**getVisitHistory(int $patientId)**
- Returns appointment history

**getTreatmentHistory(int $patientId)**
- Returns treatment history

**getPrescriptionHistory(int $patientId)**
- Returns prescription history

**getInvoiceHistory(int $patientId)**
- Returns invoice history

**getUploadedFiles(int $patientId)**
- Returns uploaded files

**addUploadedFile(array $data)**
- Adds uploaded file record

**deleteUploadedFile(int $fileId)**
- Deletes uploaded file
- Removes physical file

**searchPatients(string $query, ?int $branchId)**
- Searches patients by name, number, phone, email

**getPatientStatistics(int $patientId)**
- Returns patient statistics (visits, treatments, prescriptions, invoices)

### 8.2 FileService

#### Methods

**uploadFile(array $file, string $directory)**
- Uploads file to specified directory
- Validates file type and size
- Generates unique filename
- Creates directory if needed

**validateFile(array $file)**
- Validates file upload
- Checks for errors
- Validates size (10MB max)
- Validates MIME type

**deleteFile(string $filepath)**
- Deletes physical file

**formatFileSize(int $bytes)**
- Returns human-readable file size

**isImage(array $file)**
- Checks if file is an image

**isPdf(array $file)**
- Checks if file is a PDF

**resizeImage(string $filepath, int $maxWidth, int $maxHeight)**
- Resizes image while maintaining aspect ratio
- Preserves transparency for PNG/GIF

---

## 9. MODELS

### 9.1 Patient

**Table:** `patients`
**Primary Key:** `patient_id`

**Fillable Fields:**
- branch_id, patient_number
- first_name, last_name, date_of_birth, gender
- email, phone
- emergency_contact_name, emergency_contact_phone
- blood_type, allergies, medical_conditions
- insurance_provider, insurance_policy_number
- photo_path, status
- registration_date, last_visit_date
- notes

**Relationships:**
- addresses() - PatientAddress[]
- appointments() - Appointment[]
- medicalRecords() - MedicalRecord[]
- treatmentPlans() - TreatmentPlan[]
- invoices() - Invoice[]
- prescriptions() - Prescription[]

**Static Methods:**
- search()
- getFullName()

### 9.2 PatientAddress

**Table:** `patient_addresses`
**Primary Key:** `address_id`

**Fillable Fields:**
- patient_id, address_type
- address_line1, address_line2
- city, state, zip_code, country
- is_default

### 9.3 MedicalRecord

**Table:** `medical_records`
**Primary Key:** `record_id`

**Fillable Fields:**
- patient_id, doctor_id, appointment_id
- record_type (medical_history, dental_history, family_history, allergies)
- chief_complaint, diagnosis, findings, notes
- attachments

**Relationships:**
- patient() - Patient
- doctor() - Doctor
- appointment() - Appointment

### 9.4 UploadedFile

**Table:** `uploaded_files`
**Primary Key:** `file_id`

**Fillable Fields:**
- entity_type, entity_id
- file_name, file_path
- file_size, file_type, mime_type
- file_category (reports, x-rays, photos, documents, insurance)
- uploaded_by

**Relationships:**
- uploader() - User

---

## 10. HELPERS

### 10.1 Format Functions

**format_date(string $date, string $format = 'M d, Y')**
- Formats date for display

**format_datetime(string $datetime)**
- Formats datetime for display

**format_currency(float $amount)**
- Formats currency for display

---

## 11. ROUTES

### 11.1 Web Routes

```php
'/patients' => 'PatientController@index'
'/patients/create' => 'PatientController@create'
'/patients/store' => 'PatientController@store'
'/patients/{id}' => 'PatientController@show'
'/patients/{id}/edit' => 'PatientController@edit'
'/patients/{id}/update' => 'PatientController@update'
'/patients/{id}/delete' => 'PatientController@delete'
'/patients/{id}/medical-history' => 'PatientController@medicalHistory'
'/patients/{id}/dental-history' => 'PatientController@dentalHistory'
'/patients/{id}/family-history' => 'PatientController@familyHistory'
'/patients/{id}/allergies' => 'PatientController@allergies'
'/patients/{id}/files' => 'PatientController@files'
'/patients/{id}/files/upload' => 'PatientController@uploadFile'
'/patients/{id}/files/{fileId}/delete' => 'PatientController@deleteFile'
'/patients/{id}/visit-history' => 'PatientController@visitHistory'
'/patients/{id}/treatment-history' => 'PatientController@treatmentHistory'
'/patients/{id}/prescription-history' => 'PatientController@prescriptionHistory'
'/patients/{id}/invoice-history' => 'PatientController@invoiceHistory'
'/patients/search' => 'PatientController@search'
```

---

## 12. CONFIGURATION

### 12.1 File Upload Configuration

**Upload Directory:** `public/uploads/`

**Subdirectories:**
- `patients/photos/` - Patient photos
- `patients/reports/` - Medical reports
- `patients/x-rays/` - X-ray images
- `patients/photos/` - Additional photos
- `patients/documents/` - General documents
- `patients/insurance/` - Insurance documents

**Allowed File Types:**
- Images: image/jpeg, image/jpg, image/png, image/gif
- Documents: application/pdf, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document
- Medical: application/dicom

**Maximum File Size:** 10MB (10485760 bytes)

### 12.2 Database Tables Required

- patients
- patient_addresses
- medical_records
- uploaded_files
- activity_logs

---

## 13. TESTING

### 13.1 Unit Tests

**Test Cases:**
- Patient number generation
- Email uniqueness validation
- Patient deletion with appointments
- File upload validation
- File size validation
- File type validation

### 13.2 Feature Tests

**Test Cases:**
- Patient registration flow
- Patient update flow
- Medical history update
- Dental history update
- Family history update
- Allergies update
- File upload flow
- File deletion flow

### 13.3 Integration Tests

**Test Cases:**
- Audit trail logging
- Search functionality
- History retrieval
- File storage and retrieval

---

## 14. TROUBLESHOOTING

### 14.1 Common Issues

**Issue:** File upload fails
**Solution:**
- Check file size (max 10MB)
- Verify file type is allowed
- Ensure upload directory exists and is writable
- Check PHP upload_max_filesize and post_max_size settings

**Issue:** Patient number duplicate
**Solution:**
- Verify database connection
- Check for concurrent registrations
- Review generatePatientNumber() logic

**Issue:** Medical history not saving
**Solution:**
- Verify medical_records table exists
- Check JSON encoding of data
- Review updateMedicalHistory() logic

**Issue:** Files not displaying
**Solution:**
- Check file path in database
- Verify public/uploads directory structure
- Check file permissions
- Verify asset() function is correct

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
- Patient portal for self-service
- Online appointment booking
- Medical record export (PDF)
- Integration with external systems (EMR)
- Patient communication system
- Automated reminders for check-ups
- Patient health dashboards
- Family account management
- Insurance verification integration
- Payment portal integration

### 15.2 Performance Optimizations
- Caching for patient search
- Database query optimization
- Lazy loading for relationships
- Pagination for large datasets
- Image optimization and CDN

---

**END OF DOCUMENT**
