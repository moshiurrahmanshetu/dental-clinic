# PROJECT ARCHITECTURE
## Dental Clinic Management System

**Document Version:** 1.0  
**Date:** June 24, 2026  
**Architecture Pattern:** MVC (Model-View-Controller)  
**PHP Version:** 8.3  
**Database:** MySQL 8.0

---

## TABLE OF CONTENTS

1. [Project Structure Overview](#1-project-structure-overview)
2. [Directory Structure](#2-directory-structure)
3. [File Responsibilities](#3-file-responsibilities)
4. [MVC Implementation](#4-mvc-implementation)
5. [Request Lifecycle](#5-request-lifecycle)
6. [Dependency Management](#6-dependency-management)
7. [Configuration Management](#7-configuration-management)
8. [Security Architecture](#8-security-architecture)
9. [API Architecture](#9-api-architecture)

---

## 1. PROJECT STRUCTURE OVERVIEW

### 1.1 Architecture Philosophy
- **Separation of Concerns:** Clear separation between business logic, presentation, and data access
- **Dependency Injection:** Loose coupling through service container
- **Middleware Pipeline:** Request/response processing through middleware layers
- **Service Layer:** Business logic encapsulation in services
- **Repository Pattern:** Data access abstraction
- **RESTful Design:** API-first approach for future integrations

### 1.2 Technology Stack
- **Backend:** PHP 8.3
- **Database:** MySQL 8.0 with PDO
- **Frontend:** Bootstrap 5.3, jQuery 3.7
- **Dependency Manager:** Composer
- **Template Engine:** Native PHP with helper functions
- **Session Management:** Native PHP sessions
- **Logging:** Monolog (via Composer)

---

## 2. DIRECTORY STRUCTURE

```
dental-clinic/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PatientController.php
│   │   ├── AppointmentController.php
│   │   ├── TreatmentController.php
│   │   ├── InvoiceController.php
│   │   ├── PaymentController.php
│   │   ├── DoctorController.php
│   │   ├── AssistantController.php
│   │   ├── ReceptionistController.php
│   │   ├── ReportController.php
│   │   ├── NotificationController.php
│   │   ├── ScheduleController.php
│   │   ├── SettingsController.php
│   │   ├── ApiController.php
│   │   └── Controller.php (Base)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Clinic.php
│   │   ├── Branch.php
│   │   ├── Doctor.php
│   │   ├── Assistant.php
│   │   ├── Receptionist.php
│   │   ├── Patient.php
│   │   ├── PatientAddress.php
│   │   ├── Appointment.php
│   │   ├── AppointmentStatus.php
│   │   ├── Treatment.php
│   │   ├── TreatmentCategory.php
│   │   ├── TreatmentPlan.php
│   │   ├── TreatmentSession.php
│   │   ├── Prescription.php
│   │   ├── Invoice.php
│   │   ├── InvoiceItem.php
│   │   ├── Payment.php
│   │   ├── PaymentMethod.php
│   │   ├── Expense.php
│   │   ├── MedicalRecord.php
│   │   ├── UploadedFile.php
│   │   ├── Notification.php
│   │   ├── Schedule.php
│   │   ├── DoctorLeave.php
│   │   ├── SmsLog.php
│   │   ├── EmailLog.php
│   │   ├── ActivityLog.php
│   │   ├── SystemSetting.php
│   │   └── Model.php (Base)
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── app.php
│   │   │   ├── auth.php
│   │   │   └── blank.php
│   │   ├── partials/
│   │   │   ├── header.php
│   │   │   ├── footer.php
│   │   │   ├── sidebar.php
│   │   │   ├── navbar.php
│   │   │   └── notifications.php
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   ├── forgot-password.php
│   │   │   └── reset-password.php
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   ├── patients/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   ├── show.php
│   │   │   └── medical-history.php
│   │   ├── appointments/
│   │   │   ├── index.php
│   │   │   ├── calendar.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── treatments/
│   │   │   ├── index.php
│   │   │   ├── plans.php
│   │   │   ├── sessions.php
│   │   │   └── prescriptions.php
│   │   ├── billing/
│   │   │   ├── invoices.php
│   │   │   ├── payments.php
│   │   │   └── expenses.php
│   │   ├── staff/
│   │   │   ├── doctors.php
│   │   │   ├── assistants.php
│   │   │   └── receptionists.php
│   │   ├── reports/
│   │   │   ├── index.php
│   │   │   └── generate.php
│   │   ├── settings/
│   │   │   ├── general.php
│   │   │   ├── users.php
│   │   │   └── system.php
│   │   └── errors/
│   │       ├── 404.php
│   │       ├── 500.php
│   │       └── 403.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── GuestMiddleware.php
│   │   ├── RoleMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   ├── LoggingMiddleware.php
│   │   └── Middleware.php (Base)
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── PatientService.php
│   │   ├── AppointmentService.php
│   │   ├── TreatmentService.php
│   │   ├── BillingService.php
│   │   ├── NotificationService.php
│   │   ├── ReportService.php
│   │   ├── FileService.php
│   │   ├── SmsService.php
│   │   ├── EmailService.php
│   │   ├── AuditService.php
│   │   └── Service.php (Base)
│   ├── Helpers/
│   │   ├── Auth.php
│   │   ├── Session.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Validator.php
│   │   ├── FileHelper.php
│   │   ├── DateHelper.php
│   │   ├── FormatHelper.php
│   │   ├── UrlHelper.php
│   │   └── View.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       └── RouteServiceProvider.php
├── config/
│   ├── app.php
│   ├── database.php
│   ├── mail.php
│   ├── session.php
│   ├── security.php
│   └── routes.php
├── public/
│   ├── index.php (Entry Point)
│   ├── .htaccess
│   ├── assets/
│   │   ├── css/
│   │   │   ├── app.css
│   │   │   └── custom.css
│   │   ├── js/
│   │   │   ├── app.js
│   │   │   └── custom.js
│   │   ├── images/
│   │   │   ├── logo.png
│   │   │   └── favicon.ico
│   │   └── fonts/
│   └── uploads/
│       ├── patients/
│       ├── treatments/
│       ├── documents/
│       └── receipts/
├── storage/
│   ├── logs/
│   │   ├── app.log
│   │   ├── error.log
│   │   └── audit.log
│   ├── cache/
│   │   ├── views/
│   │   └── data/
│   └── sessions/
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_clinics_table.php
│   │   ├── 2024_01_01_000002_create_branches_table.php
│   │   └── ...
│   ├── seeders/
│   │   ├── RoleSeeder.php
│   │   ├── AppointmentStatusSeeder.php
│   │   ├── PaymentMethodSeeder.php
│   │   └── SystemSettingSeeder.php
│   └── schema.sql
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── tests/
│   ├── Unit/
│   │   ├── Models/
│   │   └── Services/
│   └── Feature/
│       ├── AuthTest.php
│       └── PatientTest.php
├── .env
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── README.md
└── LICENSE
```

---

## 3. FILE RESPONSIBILITIES

### 3.1 Root Level Files

#### composer.json
- **Purpose:** Dependency management and autoloading configuration
- **Responsibilities:**
  - Define project dependencies (PHP packages)
  - Configure PSR-4 autoloading
  - Define scripts for common tasks
  - Set project metadata

#### .env
- **Purpose:** Environment-specific configuration
- **Responsibilities:**
  - Store sensitive credentials (database, API keys)
  - Environment-specific settings (debug mode, URLs)
  - Never committed to version control

#### .gitignore
- **Purpose:** Exclude files from Git tracking
- **Responsibilities:**
  - Ignore .env files
  - Ignore node_modules, vendor
  - Ignore storage files
  - Ignore OS-specific files

#### README.md
- **Purpose:** Project documentation
- **Responsibilities:**
  - Installation instructions
  - Configuration guide
  - Usage examples
  - Contributing guidelines

### 3.2 app/ Directory

#### Controllers/
**Purpose:** Handle HTTP requests and coordinate responses

**Base Controller (Controller.php):**
- Common controller functionality
- Request/response handling
- Middleware execution
- View rendering

**Individual Controllers:**
- **AuthController:** Login, logout, password reset
- **DashboardController:** Main dashboard data
- **PatientController:** Patient CRUD operations
- **AppointmentController:** Appointment scheduling and management
- **TreatmentController:** Treatment plans and sessions
- **InvoiceController:** Invoice generation and management
- **PaymentController:** Payment processing
- **DoctorController:** Doctor management
- **AssistantController:** Assistant management
- **ReceptionistController:** Receptionist management
- **ReportController:** Report generation
- **NotificationController:** Notification management
- **ScheduleController:** Doctor schedules
- **SettingsController:** System configuration
- **ApiController:** RESTful API endpoints

#### Models/
**Purpose:** Represent database entities and business rules

**Base Model (Model.php):**
- Database connection (PDO)
- Common CRUD operations
- Query builder methods
- Validation rules
- Relationship definitions

**Individual Models:**
- Map to database tables
- Define table relationships
- Implement business logic
- Data validation
- Accessors and mutators

#### Views/
**Purpose:** Presentation layer for user interface

**layouts/:
- Master page templates
- Common HTML structure
- CSS/JS includes

**partials/:
- Reusable UI components
- Header, footer, sidebar
- Navigation menus
- Notification widgets

**Module Views:**
- Module-specific pages
- Forms and tables
- Data displays
- Modals and dialogs

**errors/:
- Custom error pages
- 404, 403, 500 pages

#### Middleware/
**Purpose:** Request/response processing pipeline

**Base Middleware (Middleware.php):**
- Middleware interface
- Before/after request hooks
- Pipeline execution

**Individual Middleware:**
- **AuthMiddleware:** Require authenticated user
- **GuestMiddleware:** Require guest (no auth)
- **RoleMiddleware:** Require specific role
- **CsrfMiddleware:** CSRF token validation
- **LoggingMiddleware:** Request/response logging

#### Services/
**Purpose:** Business logic layer

**Base Service (Service.php):**
- Common service functionality
- Dependency injection
- Error handling

**Individual Services:**
- **AuthService:** Authentication and authorization
- **PatientService:** Patient business logic
- **AppointmentService:** Appointment scheduling logic
- **TreatmentService:** Treatment planning logic
- **BillingService:** Invoice and payment logic
- **NotificationService:** Notification delivery
- **ReportService:** Report generation
- **FileService:** File upload/download
- **SmsService:** SMS sending
- **EmailService:** Email sending
- **AuditService:** Activity logging

#### Helpers/
**Purpose:** Utility functions and classes

**Auth:** Authentication helper functions
**Session:** Session management
**Request:** Request data access
**Response:** Response formatting
**Validator:** Input validation
**FileHelper:** File operations
**DateHelper:** Date/time formatting
**FormatHelper:** Data formatting
**UrlHelper:** URL generation
**View:** View rendering

#### Providers/
**Purpose:** Service container registration

**AppServiceProvider:** Core service registration
**AuthServiceProvider:** Authentication services
**RouteServiceProvider:** Route registration

### 3.3 config/ Directory

**app.php:** Application configuration (timezone, locale, debug mode)
**database.php:** Database connection settings
**mail.php:** Email configuration (SMTP, templates)
**session.php:** Session driver and settings
**security.php:** Security settings (CSRF, encryption)
**routes.php:** Route configuration files

### 3.4 public/ Directory

**index.php:** Application entry point
- Bootstrap the application
- Load autoloader
- Handle incoming requests
- Route to controllers

**.htaccess:** Apache configuration
- URL rewriting
- Security headers
- Cache control

**assets/:** Static assets
- CSS files
- JavaScript files
- Images
- Fonts

**uploads/:** User-uploaded files
- Organized by entity type
- Web-accessible directory

### 3.5 storage/ Directory

**logs/:** Application logs
- Application logs
- Error logs
- Audit logs

**cache/:** Cached data
- View cache
- Data cache

**sessions/:** Session files (if file driver used)

### 3.6 database/ Directory

**migrations/:** Database schema changes
- Version-controlled schema updates
- Rollback capability

**seeders/:** Initial data population
- Reference data (roles, statuses)
- Test data

**schema.sql:** Complete database schema
- Initial schema creation
- Reference documentation

### 3.7 routes/ Directory

**web.php:** Web routes (HTML responses)
**api.php:** API routes (JSON responses)
**console.php:** CLI routes (commands)

### 3.8 tests/ Directory

**Unit/:** Unit tests
- Model tests
- Service tests
- Helper tests

**Feature/:** Feature tests
- End-to-end tests
- Integration tests

---

## 4. MVC IMPLEMENTATION

### 4.1 Model Layer

**Responsibilities:**
- Database interaction via PDO
- Data validation
- Business rules
- Relationships
- Scopes and queries

**Example Model Structure:**
```php
<?php
namespace App\Models;

use App\Models\Model;

class Patient extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'patient_id';
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 
        'date_of_birth', 'gender', 'branch_id'
    ];
    
    // Relationships
    public function addresses()
    {
        return $this->hasMany(PatientAddress::class, 'patient_id');
    }
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }
    
    // Validation
    public function validate()
    {
        // Validation logic
    }
}
```

### 4.2 View Layer

**Responsibilities:**
- HTML generation
- Data presentation
- User interaction
- Form rendering

**Example View Structure:**
```php
<?php require APP_PATH . '/Views/layouts/app.php'; ?>

<?php startSection('content'); ?>
<div class="container">
    <h1>Patient List</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $patient): ?>
            <tr>
                <td><?= htmlspecialchars($patient->first_name . ' ' . $patient->last_name) ?></td>
                <td><?= htmlspecialchars($patient->email) ?></td>
                <td><?= htmlspecialchars($patient->phone) ?></td>
                <td>
                    <a href="/patients/<?= $patient->patient_id ?>">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endSection(); ?>
```

### 4.3 Controller Layer

**Responsibilities:**
- Request handling
- Input validation
- Service invocation
- Response preparation
- View rendering

**Example Controller Structure:**
```php
<?php
namespace App\Controllers;

use App\Services\PatientService;
use App\Helpers\Request;
use App\Helpers\Response;

class PatientController extends Controller
{
    private $patientService;
    
    public function __construct()
    {
        $this->patientService = new PatientService();
    }
    
    public function index()
    {
        $patients = $this->patientService->getAllPatients();
        return $this->view('patients.index', ['patients' => $patients]);
    }
    
    public function create()
    {
        return $this->view('patients.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'required'
        ]);
        
        $patient = $this->patientService->createPatient($validated);
        
        return Response::redirect('/patients/' . $patient->patient_id)
            ->with('success', 'Patient created successfully');
    }
}
```

---

## 5. REQUEST LIFECYCLE

### 5.1 Request Flow

```
1. User makes HTTP request
   ↓
2. Apache/Nginx routes to public/index.php
   ↓
3. Bootstrap application (load config, autoloader)
   ↓
4. Parse URL and determine route
   ↓
5. Execute middleware pipeline (before)
   ↓
6. Instantiate controller
   ↓
7. Execute controller action
   ↓
8. Controller invokes service layer
   ↓
9. Service layer interacts with models
   ↓
10. Models query database via PDO
   ↓
11. Data flows back: Models → Service → Controller
   ↓
12. Controller renders view or returns response
   ↓
13. Execute middleware pipeline (after)
   ↓
14. Send HTTP response to client
```

### 5.2 Middleware Pipeline

```
Request → CsrfMiddleware → AuthMiddleware → RoleMiddleware → LoggingMiddleware → Controller
```

**Execution Order:**
1. CSRF token validation
2. Authentication check
3. Role/permission validation
4. Request logging
5. Controller execution
6. Response logging (reverse order)

---

## 6. DEPENDENCY MANAGEMENT

### 6.1 composer.json Structure

```json
{
    "name": "dental-clinic/management-system",
    "description": "Dental Clinic Management System",
    "type": "project",
    "license": "MIT",
    "require": {
        "php": ">=8.3",
        "ext-pdo": "*",
        "ext-json": "*",
        "ext-mbstring": "*",
        "monolog/monolog": "^3.0",
        "phpmailer/phpmailer": "^6.8",
        "twilio/sdk": "^8.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0",
        "squizlabs/php_codesniffer": "^3.7"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Config\\": "config/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\": "tests/"
        }
    },
    "scripts": {
        "post-autoload-dump": [
            "php -r \"file_exists('.env') || copy('.env.example', '.env');\""
        ]
    },
    "config": {
        "optimize-autoloader": true,
        "preferred-install": "dist",
        "sort-packages": true
    }
}
```

### 6.2 Dependencies

**Production Dependencies:**
- **monolog/monolog:** Logging library
- **phpmailer/phpmailer:** Email sending
- **twilio/sdk:** SMS sending (optional)

**Development Dependencies:**
- **phpunit/phpunit:** Unit testing
- **squizlabs/php_codesniffer:** Code quality checking

---

## 7. CONFIGURATION MANAGEMENT

### 7.1 Configuration Files

**config/app.php:**
```php
<?php
return [
    'name' => env('APP_NAME', 'Dental Clinic'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'America/New_York'),
    'locale' => env('APP_LOCALE', 'en'),
];
```

**config/database.php:**
```php
<?php
return [
    'default' => env('DB_CONNECTION', 'mysql'),
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'dental_clinic'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
        ],
    ],
];
```

### 7.2 Environment Variables

**.env.example:**
```env
APP_NAME=Dental Clinic
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=dental_clinic
DB_USERNAME=root
DB_PASSWORD=

MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls

TWILIO_SID=
TWILIO_TOKEN=
TWILIO_FROM=

SESSION_DRIVER=file
SESSION_LIFETIME=120
```

---

## 8. SECURITY ARCHITECTURE

### 8.1 Security Measures

**Authentication:**
- Password hashing (bcrypt/argon2)
- Session management
- Remember me functionality
- Two-factor authentication (optional)

**Authorization:**
- Role-based access control (RBAC)
- Permission checks
- Middleware-based protection

**Input Validation:**
- Server-side validation
- SQL injection prevention (PDO prepared statements)
- XSS prevention (output escaping)
- CSRF token validation

**Data Protection:**
- HTTPS enforcement
- Secure session cookies
- Sensitive data encryption
- Audit logging

**File Security:**
- File type validation
- File size limits
- Upload directory protection
- Filename sanitization

### 8.2 Security Middleware

**CsrfMiddleware:**
- Generate CSRF tokens
- Validate tokens on POST/PUT/DELETE
- Token regeneration

**AuthMiddleware:**
- Check session authentication
- Redirect unauthenticated users
- Set user context

**RoleMiddleware:**
- Verify user role
- Check specific permissions
- Deny unauthorized access

---

## 9. API ARCHITECTURE

### 9.1 RESTful API Design

**Base URL:** `/api/v1`

**Authentication:** Bearer token / API key

**Response Format:**
```json
{
    "success": true,
    "data": {},
    "message": "Success",
    "errors": []
}
```

### 9.2 API Endpoints

**Patients:**
- GET /api/v1/patients - List patients
- GET /api/v1/patients/{id} - Get patient
- POST /api/v1/patients - Create patient
- PUT /api/v1/patients/{id} - Update patient
- DELETE /api/v1/patients/{id} - Delete patient

**Appointments:**
- GET /api/v1/appointments - List appointments
- GET /api/v1/appointments/{id} - Get appointment
- POST /api/v1/appointments - Create appointment
- PUT /api/v1/appointments/{id} - Update appointment
- DELETE /api/v1/appointments/{id} - Cancel appointment

### 9.3 API Controller

```php
<?php
namespace App\Controllers;

use App\Helpers\Response;
use App\Services\PatientService;

class ApiController extends Controller
{
    public function getPatients()
    {
        $patients = $this->patientService->getAllPatients();
        return Response::json([
            'success' => true,
            'data' => $patients
        ]);
    }
}
```

---

## APPENDICES

### Appendix A: Naming Conventions

**Classes:** PascalCase (PatientController, PatientService)
**Methods:** camelCase (getPatients, createAppointment)
**Variables:** camelCase ($patientId, $appointmentDate)
**Constants:** UPPER_SNAKE_CASE (MAX_APPOINTMENTS, DB_HOST)
**Files:** PascalCase for classes, snake_case for others
**Tables:** snake_case (patients, appointment_status)
**Columns:** snake_case (patient_id, created_at)

### Appendix B: Coding Standards

- Follow PSR-12 coding standards
- Use strict types where appropriate
- Document public methods with PHPDoc
- Keep methods focused and small
- Use meaningful variable names
- Avoid deep nesting
- Use early returns
- Comment complex logic

### Appendix C: Error Handling

**Exception Hierarchy:**
- Exception (base)
  - ValidationException
  - AuthenticationException
  - AuthorizationException
  - NotFoundException
  - DatabaseException

**Error Pages:**
- 404: Resource not found
- 403: Access denied
- 500: Server error
- 419: CSRF token mismatch

---

**END OF DOCUMENT**
