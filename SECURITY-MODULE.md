# Security Module Documentation

**Module Version:** 1.0  
**Date:** June 24, 2026  
**Status:** Complete  
**Compliance:** OWASP Top 10 2021

---

## TABLE OF CONTENTS

1. [Overview](#1-overview)
2. [Security Features](#2-security-features)
3. [OWASP Compliance](#3-owasp-compliance)
4. [Architecture](#4-architecture)
5. [File Structure](#5-file-structure)
6. [Implementation Details](#6-implementation-details)
7. [Configuration](#7-configuration)
8. [Best Practices](#8-best-practices)
9. [Testing](#9-testing)
10. [Troubleshooting](#10-troubleshooting)

---

## 1. OVERVIEW

The Security Module provides enterprise-grade security for the Dental Clinic Management System, implementing comprehensive protection against common web vulnerabilities following OWASP standards. The module includes RBAC, CSRF protection, XSS prevention, SQL injection protection, session security, password hashing, rate limiting, audit logging, activity tracking, and secure file upload validation.

### Key Capabilities
- Role-Based Access Control (RBAC)
- Cross-Site Request Forgery (CSRF) protection
- Cross-Site Scripting (XSS) prevention
- SQL injection protection via prepared statements
- Secure session management with timeout and validation
- Strong password hashing with Argon2ID/BCRYPT
- Login rate limiting to prevent brute force attacks
- Comprehensive audit logging
- User activity tracking and anomaly detection
- Secure file upload validation

---

## 2. SECURITY FEATURES

### 2.1 Role-Based Access Control (RBAC)
- Hierarchical role system
- Granular permission management
- Role inheritance
- Permission checks for actions
- Super admin with all permissions

### 2.2 CSRF Protection
- Token-based CSRF protection
- Token expiration (1 hour)
- Token validation on POST requests
- Automatic token generation
- AJAX support via X-CSRF-Token header

### 2.3 XSS Protection
- Input sanitization using htmlspecialchars
- Recursive array sanitization
- HTML content cleaning (with HTML Purifier if available)
- JavaScript escaping
- CSS escaping
- URL encoding
- XSS pattern detection

### 2.4 SQL Injection Protection
- Prepared statements for all queries
- SQL injection pattern detection
- Parameter sanitization
- Null byte removal
- Query validation

### 2.5 Session Security
- Secure cookie configuration (HttpOnly, Secure, SameSite)
- Session ID regeneration on login
- Session timeout (1 hour)
- IP address validation (optional)
- User agent validation
- Session activity tracking
- Session fixation prevention

### 2.6 Password Hashing
- Argon2ID hashing (preferred)
- BCRYPT fallback (cost 12)
- Password strength validation
- Common password detection
- Password rehashing support
- Secure password requirements

### 2.7 Login Rate Limiting
- 5 attempts per 15 minutes per email
- Account lockout after 5 failed attempts
- Configurable limits
- Session-based storage
- API rate limiting (100 requests/minute)
- Password reset rate limiting (3 attempts/hour)

### 2.8 Audit Logs
- Comprehensive activity logging
- Security event logging
- Failed login tracking
- Successful login tracking
- Data access logging
- Configuration change logging
- Privilege escalation detection
- IP and user agent tracking
- Session ID tracking

### 2.9 Activity Tracking
- Page view tracking
- Form submission tracking
- API call tracking
- Data export tracking
- Data modification tracking
- File download/upload tracking
- Search query tracking
- Permission check tracking
- Anomaly detection
- Activity statistics

### 2.10 File Upload Validation
- MIME type validation
- File extension validation
- File size validation (10MB max)
- Double extension prevention
- Null byte detection
- Path traversal prevention
- Dangerous character detection
- Image content validation (embedded scripts)
- Secure filename generation
- Upload error handling

---

## 3. OWASP COMPLIANCE

### 3.1 OWASP Top 10 2021 Coverage

| OWASP Risk | Mitigation | Status |
|------------|------------|--------|
| A01: Broken Access Control | RBAC, permission checks, session validation | ✅ Implemented |
| A02: Cryptographic Failures | Argon2ID/BCRYPT hashing, secure session cookies | ✅ Implemented |
| A03: Injection | Prepared statements, SQL injection detection | ✅ Implemented |
| A04: Insecure Design | Security by design, threat modeling | ✅ Implemented |
| A05: Security Misconfiguration | Security headers, secure defaults | ✅ Implemented |
| A06: Vulnerable Components | Dependency management, regular updates | ⚠️ Requires Process |
| A07: Authentication Failures | Rate limiting, strong passwords, account lockout | ✅ Implemented |
| A08: Software/Data Integrity Failures | Audit logging, change tracking | ✅ Implemented |
| A09: Security Logging Failures | Comprehensive audit logs, activity tracking | ✅ Implemented |
| A10: Server-Side Request Forgery | Input validation, allowlist | ✅ Implemented |

### 3.2 Additional Security Measures

- **Content Security Policy (CSP)**: Restricts sources of scripts, styles, and other resources
- **X-Frame-Options**: Prevents clickjacking
- **X-Content-Type-Options**: Prevents MIME type sniffing
- **X-XSS-Protection**: Browser XSS protection
- **Strict-Transport-Security**: HTTPS enforcement
- **Referrer-Policy**: Controls referrer information
- **Permissions-Policy**: Controls browser features

---

## 4. ARCHITECTURE

### 4.1 Security Layer Architecture

```
┌─────────────────────────────────────────┐
│         Security Middleware              │
│  - Request Validation                   │
│  - Security Headers                     │
│  - Input Sanitization                   │
│  - Rate Limiting                        │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         CSRF Middleware                 │
│  - Token Validation                     │
│  - Token Expiration Check               │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Application Layer                │
│  - Controllers                          │
│  - Services                             │
│  - Models (SQL Injection Protection)    │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Security Services                │
│  - SecurityService                      │
│  - AuditService                         │
│  - ActivityTracker                      │
│  - RateLimiter                          │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│         Helpers                         │
│  - Auth (RBAC, Password Hashing)         │
│  - Session (Secure Session Management)   │
│  - XssProtection (XSS Prevention)         │
└─────────────────────────────────────────┘
```

### 4.2 Security Flow

1. **Request arrives** → Security Middleware validates
2. **CSRF check** → CsrfMiddleware validates token
3. **Authentication** → Auth helper checks session
4. **Authorization** → RBAC checks permissions
5. **Input processing** → XSS sanitization applied
6. **Database operations** → Prepared statements used
7. **Response** → Security headers added
8. **Logging** → AuditService logs activity

---

## 5. FILE STRUCTURE

```
app/
├── Middleware/
│   ├── SecurityMiddleware.php
│   └── CsrfMiddleware.php
├── Services/
│   ├── SecurityService.php
│   ├── AuditService.php
│   ├── ActivityTracker.php
│   └── RateLimiter.php
├── Helpers/
│   ├── Auth.php
│   ├── Session.php
│   └── XssProtection.php
└── Models/
    ├── Model.php (enhanced with SQL injection protection)
    └── ActivityLog.php
```

---

## 6. IMPLEMENTATION DETAILS

### 6.1 SecurityService

**Purpose:** Centralized security operations

**Key Methods:**
- `generateToken()`: Generate secure random token
- `generateCsrfToken()`: Generate CSRF token
- `validateCsrfToken()`: Validate CSRF token
- `sanitizeInput()`: Sanitize string for XSS
- `sanitizeInputs()`: Sanitize array recursively
- `validatePasswordStrength()`: Validate password requirements
- `isCommonPassword()`: Check against common passwords
- `getClientIp()`: Get client IP address
- `getUserAgent()`: Get user agent
- `isSuspiciousIp()`: Check IP blacklist
- `encrypt()`: Encrypt sensitive data
- `decrypt()`: Decrypt sensitive data
- `validateFileUpload()`: Validate file uploads
- `sanitizeFilename()`: Sanitize filename
- `setSecurityHeaders()`: Set OWASP security headers

**Password Requirements:**
- Minimum 8 characters
- At least 1 uppercase letter
- At least 1 lowercase letter
- At least 1 number
- At least 1 special character
- Not in common passwords list

### 6.2 CsrfMiddleware

**Purpose:** CSRF protection for POST requests

**Implementation:**
- Skips GET requests (read-only)
- Skips API routes (use token-based auth)
- Validates token from POST or header
- Token expires after 1 hour
- Returns 403 on validation failure

**Usage:**
```php
// In forms
<input type="hidden" name="_token" value="<?= csrf_token() ?>">

// In AJAX
headers: {
    'X-CSRF-Token': csrf_token()
}
```

### 6.3 XssProtection

**Purpose:** XSS prevention utilities

**Key Methods:**
- `sanitize()`: Sanitize string
- `sanitizeArray()`: Sanitize array recursively
- `cleanHtml()`: Clean HTML (with HTML Purifier)
- `escapeJs()`: Escape JavaScript
- `escapeCss()`: Escape CSS
- `escapeUrl()`: Escape URL
- `validateInput()`: Validate and sanitize input
- `containsXss()`: Check for XSS patterns
- `removeDangerousAttributes()`: Remove dangerous HTML attributes
- `sanitizeFilename()`: Sanitize filename for XSS

### 6.4 Model SQL Injection Protection

**Purpose:** Prevent SQL injection in database queries

**Implementation:**
- All queries use prepared statements
- SQL injection pattern detection
- Parameter sanitization
- Null byte removal
- Throws exception on detection

**Protected Patterns:**
- UNION SELECT
- DROP TABLE
- DELETE FROM
- INSERT INTO
- UPDATE SET
- Comments (--)
- Multi-line comments (/* */)
- EXEC/EXECUTE
- Extended stored procedures (xp_, sp_)
- WAITFOR DELAY

### 6.5 Session Security

**Purpose:** Secure session management

**Configuration:**
- `session.cookie_httponly = 1`
- `session.use_only_cookies = 1`
- `session.cookie_secure = 1` (HTTPS only)
- `session.cookie_samesite = Strict`
- `session.use_strict_mode = 1`
- `session.gc_maxlifetime = 3600` (1 hour)
- `session.cookie_lifetime = 3600` (1 hour)

**Validation:**
- Session timeout check (1 hour)
- IP address validation (optional)
- User agent validation
- Session ID regeneration on login
- Session fixation prevention

### 6.6 RateLimiter

**Purpose:** Prevent brute force and abuse

**Rate Limits:**
- Login: 5 attempts per 15 minutes
- API: 100 requests per minute
- Password Reset: 3 attempts per hour

**Methods:**
- `isExceeded()`: Check if limit exceeded
- `getAttempts()`: Get attempt count
- `increment()`: Increment attempt counter
- `clear()`: Clear attempts
- `remaining()`: Get remaining attempts
- `availableIn()`: Get time until reset

**Account Lockout:**
- Account locked after 5 failed login attempts
- Requires admin to unlock
- Logged as security event

### 6.7 AuditService

**Purpose:** Comprehensive activity logging

**Logged Events:**
- User actions (create, update, delete)
- Security events (failed login, suspicious activity)
- Authentication events (login, logout, password change)
- Data access events (read, write)
- Configuration changes
- Privilege escalation attempts

**Methods:**
- `log()`: Log general activity
- `logSecurityEvent()`: Log security event
- `logFailedLogin()`: Log failed login
- `logSuccessfulLogin()`: Log successful login
- `logLogout()`: Log logout
- `logPasswordChange()`: Log password change
- `logSuspiciousActivity()`: Log suspicious activity
- `logDataAccess()`: Log data access
- `logPrivilegeEscalation()`: Log privilege escalation
- `logConfigChange()`: Log configuration change
- `getSecurityEvents()`: Get security events
- `getFailedLogins()`: Get failed logins
- `getAuditReport()`: Get audit trail report
- `getUserActivitySummary()`: Get user activity summary

**Logged Data:**
- User ID
- User type
- Action
- Entity type and ID
- Description
- Old values (JSON)
- New values (JSON)
- IP address
- User agent
- Session ID
- Timestamp

### 6.8 ActivityTracker

**Purpose:** Track user activity for analytics

**Tracked Activities:**
- Page views
- Form submissions
- API calls
- Data exports
- Data modifications
- File downloads/uploads
- Search queries
- Authentication attempts
- Permission checks

**Methods:**
- `trackPageView()`: Track page view
- `trackFormSubmission()`: Track form submission
- `trackApiCall()`: Track API call
- `trackDataExport()`: Track data export
- `trackDataModification()`: Track data modification
- `trackFileDownload()`: Track file download
- `trackFileUpload()`: Track file upload
- `trackSearch()`: Track search query
- `trackAuthAttempt()`: Track auth attempt
- `trackPermissionCheck()`: Track permission check
- `getUserTimeline()`: Get user activity timeline
- `getActivityStatistics()`: Get activity statistics
- `getMostActiveUsers()`: Get most active users
- `detectAnomalies()`: Detect anomalous activity
- `getSessionActivity()`: Get session activity
- `getActivityHeatmap()`: Get activity heatmap

**Anomaly Detection:**
- Rapid successive actions (>20 in 1 minute)
- Multiple IPs in short time (>3 in 1 hour)
- Unusual time access (midnight to 5 AM)
- Suspicious patterns

### 6.9 FileService Security

**Purpose:** Secure file upload validation

**Validations:**
- Upload error checking
- File size validation (10MB max)
- Actual upload verification (is_uploaded_file)
- MIME type validation
- Extension matching MIME type
- Double extension prevention
- Null byte detection
- Dangerous character detection
- Path traversal prevention
- Image content validation (embedded scripts)

**Allowed MIME Types:**
- Images: image/jpeg, image/jpg, image/png, image/gif
- Documents: application/pdf, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document
- Medical: application/dicom
- Text: text/plain

**Image Content Validation:**
- Script tag detection
- PHP tag detection
- First 8KB scanned for embedded code

### 6.10 SecurityMiddleware

**Purpose:** Request validation and security checks

**Checks:**
- Request method validation
- Suspicious activity detection
- IP blacklist check
- Attack pattern detection in URI
- Request size validation (10MB max)
- Input sanitization
- API rate limiting

**Security Headers:**
- X-Frame-Options: SAMEORIGIN
- X-Content-Type-Options: nosniff
- X-XSS-Protection: 1; mode=block
- Rate limit headers for API

### 6.11 Auth Helper

**Purpose:** Authentication and authorization

**Enhanced Features:**
- Rate limiting on login attempts
- Account lockout after failed attempts
- Password strength validation
- Common password detection
- Argon2ID hashing (preferred)
- BCRYPT fallback (cost 12)
- Password rehashing support
- Session age tracking
- Session refresh capability
- Comprehensive RBAC methods

**RBAC Methods:**
- `hasRole()`: Check single role
- `hasAnyRole()`: Check any of multiple roles
- `hasAllRoles()`: Check all of multiple roles
- `can()`: Check single permission
- `canAny()`: Check any of multiple permissions
- `canAll()`: Check all of multiple permissions

**Login Flow:**
1. Check rate limit
2. Validate credentials
3. Check account status
4. Log failed attempts
5. Lock account if needed
6. Clear rate limit on success
7. Log successful login
8. Create secure session

---

## 7. CONFIGURATION

### 7.1 Environment Variables

```env
APP_KEY=your-secure-random-key-here
APP_DEBUG=false
APP_ENV=production
```

### 7.2 Session Configuration

```php
// In Session helper
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', true); // HTTPS only
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 3600);
ini_set('session.cookie_lifetime', 3600);
```

### 7.3 Rate Limiting Configuration

```php
// Login rate limit
$maxAttempts = 5;
$decayMinutes = 15;

// API rate limit
$maxRequests = 100;
$decayMinutes = 60;

// Password reset rate limit
$maxAttempts = 3;
$decayMinutes = 60;
```

### 7.4 File Upload Configuration

```php
// Maximum file size
$maxFileSize = 10485760; // 10MB

// Allowed MIME types
$allowedTypes = [
    'image/jpeg',
    'image/jpg',
    'image/png',
    'image/gif',
    'application/pdf',
    'application/dicom',
    'text/plain',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];
```

### 7.5 Password Requirements

```php
// Minimum length
$minLength = 8;

// Required character types
$requireUppercase = true;
$requireLowercase = true;
$requireNumber = true;
$requireSpecial = true;

// Hashing algorithm
$preferredAlgorithm = PASSWORD_ARGON2ID;
$fallbackAlgorithm = PASSWORD_BCRYPT;
$cost = 12;
```

---

## 8. BEST PRACTICES

### 8.1 Authentication

- Always use HTTPS in production
- Implement multi-factor authentication for sensitive operations
- Force password expiration (every 90 days)
- Implement password history (prevent reuse)
- Use secure password reset tokens
- Log all authentication events

### 8.2 Authorization

- Follow principle of least privilege
- Use role-based access control
- Implement permission checks at controller level
- Log authorization failures
- Regularly audit permissions

### 8.3 Input Validation

- Validate all user input
- Sanitize output before rendering
- Use parameterized queries
- Implement allowlist validation
- Validate file uploads thoroughly

### 8.4 Session Management

- Regenerate session ID on login
- Implement session timeout
- Use secure cookie settings
- Validate session integrity
- Destroy sessions on logout

### 8.5 Logging

- Log all security events
- Include IP address and user agent
- Log both successes and failures
- Protect log files from unauthorized access
- Implement log rotation
- Monitor logs for suspicious activity

### 8.6 File Handling

- Validate file types
- Scan uploaded files for malware
- Store files outside web root
- Use secure file names
- Implement access controls
- Log file operations

### 8.7 Communication

- Use HTTPS for all communications
- Implement HSTS
- Use secure headers
- Validate and sanitize all data
- Implement CSP
- Disable unnecessary features

---

## 9. TESTING

### 9.1 Security Testing

**CSRF Protection Test:**
```php
// Test without token
POST /resource without _token → Should fail with 403

// Test with invalid token
POST /resource with invalid _token → Should fail with 403

// Test with valid token
POST /resource with valid _token → Should succeed
```

**XSS Protection Test:**
```php
// Test script injection
Input: <script>alert('XSS')</script>
Output: &lt;script&gt;alert('XSS')&lt;/script&gt;

// Test SQL injection
Input: ' OR '1'='1
Output: \' OR \'1\'=\'1
```

**SQL Injection Test:**
```php
// Test union select
Input: 1 UNION SELECT * FROM users
Result: Exception thrown

// Test comment injection
Input: 1; DROP TABLE users--
Result: Exception thrown
```

**Rate Limiting Test:**
```php
// Test login rate limit
5 failed attempts → Rate limit exceeded
Wait 15 minutes → Limit reset

// Test API rate limit
100 requests → Rate limit exceeded
Wait 1 minute → Limit reset
```

**File Upload Test:**
```php
// Test malicious file
Upload: exploit.php → Rejected

// Test double extension
Upload: image.jpg.php → Rejected

// Test path traversal
Upload: ../../etc/passwd → Rejected

// Test embedded script
Upload: image with <script> → Rejected
```

### 9.2 Penetration Testing

**Recommended Tools:**
- OWASP ZAP
- Burp Suite
- SQLMap
- XSSer
- Nmap
- Nikto

**Test Areas:**
- Authentication bypass
- Authorization bypass
- SQL injection
- XSS vulnerabilities
- CSRF vulnerabilities
- File upload vulnerabilities
- Session management
- Cryptographic weaknesses

### 9.3 Code Review

**Security Checklist:**
- [ ] All user input validated
- [ ] All output sanitized
- [ ] Prepared statements used
- [ ] CSRF protection implemented
- [ ] XSS protection implemented
- [ ] Session security configured
- [ ] Passwords hashed properly
- [ ] Rate limiting implemented
- [ ] Audit logging enabled
- [ ] File uploads validated
- [ ] Security headers set
- [ ] Error handling secure

---

## 10. TROUBLESHOOTING

### 10.1 Common Issues

**Issue:** CSRF token validation fails
**Solution:**
- Check token is included in form
- Verify token is not expired
- Ensure session is started
- Check for multiple form submissions

**Issue:** Rate limit exceeded
**Solution:**
- Wait for limit to reset
- Clear rate limit manually (admin only)
- Adjust rate limit configuration
- Check for automated attacks

**Issue:** File upload rejected
**Solution:**
- Verify file type is allowed
- Check file size limit
- Ensure file is actually uploaded
- Validate filename format
- Check for embedded scripts

**Issue:** Session timeout too frequent
**Solution:**
- Increase session lifetime
- Disable IP validation for mobile users
- Check session configuration
- Verify session storage

**Issue:** Password strength validation fails
**Solution:**
- Ensure password meets requirements
- Check for common passwords
- Verify validation rules
- Update password requirements if needed

### 10.2 Security Incident Response

**Steps:**
1. Identify the incident
2. Contain the threat
3. Eradicate the threat
4. Recover systems
5. Document the incident
6. Post-incident review

**Logging:**
- Log all incident details
- Capture IP addresses
- Record timestamps
- Document actions taken
- Notify stakeholders

**Recovery:**
- Restore from backups if needed
- Reset compromised credentials
- Review and update security measures
- Conduct security audit
- Update documentation

---

## 11. FUTURE ENHANCEMENTS

### 11.1 Planned Features
- Multi-factor authentication (MFA)
- OAuth 2.0 / OpenID Connect integration
- Web Application Firewall (WAF) integration
- Real-time threat intelligence
- Automated security scanning
- Security dashboard
- Compliance reporting (HIPAA, GDPR)
- Encryption at rest
- Database encryption
- API key management
- Certificate management

### 11.2 Security Monitoring
- Real-time alerting
- Security metrics dashboard
- Anomaly detection with ML
- Behavioral analysis
- Threat hunting
- Incident response automation

---

**END OF DOCUMENT**
