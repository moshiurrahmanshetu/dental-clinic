# Financial Management Module Documentation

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
10. [Routes](#10-routes)
11. [Configuration](#11-configuration)
12. [Testing](#12-testing)
13. [Troubleshooting](#13-troubleshooting)

---

## 1. OVERVIEW

The Financial Management Module is a comprehensive system for managing invoices, payments, discounts, refunds, taxes, and service charges. It provides complete financial tracking with ledger entries, payment history, and automated calculations.

### Key Capabilities
- Invoice creation with auto-generated numbers
- Multiple payment method support
- Partial and full payment processing
- Discount application with percentage-based calculation
- Tax calculation with configurable rates
- Service charge management
- Refund processing
- Due collection tracking
- Complete ledger entries for audit trail
- Payment receipt generation
- Invoice printing

---

## 2. FEATURES

### 2.1 Invoice Creation
- Auto-generated invoice numbers (INV-YYYYMMDD-XXXX)
- Multiple line items with quantity and pricing
- Per-item discount support
- Tax calculation (percentage-based)
- Overall discount support (percentage-based)
- Due date calculation (default 30 days)
- Patient and appointment linking
- Treatment plan linking

### 2.2 Partial Payment
- Record partial payments against invoices
- Automatic balance calculation
- Payment method tracking
- Reference number support
- Payment date and time tracking
- Notes and comments

### 2.3 Full Payment
- Complete invoice settlement
- Automatic status update to "paid"
- Ledger entry creation
- Receipt generation

### 2.4 Due Collection
- Overdue invoice tracking
- Due date monitoring
- Payment reminder system
- Status management (pending, partial, paid, overdue)

### 2.5 Refund
- Invoice-level refunds
- Payment-level refunds
- Refund reason tracking
- Refund method selection
- Ledger entry creation for reversals
- Balance recalculation

### 2.6 Discount
- Percentage-based discount application
- Discount reason tracking
- Automatic total recalculation
- Ledger entry creation
- Cannot apply to paid invoices

### 2.7 Tax
- Configurable tax percentage
- Automatic tax calculation
- Tax amount display
- Included in total calculation

### 2.8 Service Charges
- Additional charges support
- Service charge description
- Ledger entry creation
- Added to invoice total

### 2.9 Ledger Entries
- Automatic entry creation for all transactions
- Debit/credit tracking
- Entry type classification (invoice, payment, discount, refund, service_charge)
- Date and time tracking
- User attribution
- Reference linking

---

## 3. BUSINESS RULES

### 3.1 Invoice Number Generation
**Rule:** Each invoice receives a unique identifier.

**Format:** `INV-YYYYMMDD-XXXX`

**Implementation:**
```php
InvoiceService::generateInvoiceNumber()
```

**Example:** `INV-20240624-0001`

### 3.2 Payment Receipt Number Generation
**Rule:** Each payment receives a unique identifier.

**Format:** `PAY-YYYYMMDD-XXXX`

**Implementation:**
```php
PaymentService::generatePaymentNumber()
```

**Example:** `PAY-20240624-0001`

### 3.3 Auto Due Calculation
**Rule:** Invoice due date is automatically set to 30 days from invoice date if not specified.

**Implementation:**
```php
$data['due_date'] = date('Y-m-d', strtotime('+30 days'));
```

### 3.4 Payment History Tracking
**Rule:** All payments are tracked with complete history.

**Implementation:**
- Payment records with status
- Ledger entries for each payment
- Invoice balance recalculation
- Payment method tracking

### 3.5 Multiple Payment Methods
**Rule:** Support for multiple payment methods.

**Supported Methods:**
- Cash
- Credit Card
- Debit Card
- Bank Transfer
- Check

**Implementation:**
```php
PaymentMethod model with method_id, method_name, method_slug
```

### 3.6 Ledger Entries
**Rule:** All financial transactions create ledger entries.

**Entry Types:**
- invoice (debit)
- payment (credit)
- discount (credit)
- refund (credit)
- service_charge (debit)
- reversal (opposite of original)

**Implementation:**
```php
LedgerService::createEntry($data)
```

### 3.7 Invoice Edit Restrictions
**Rule:** Paid invoices cannot be edited or deleted.

**Implementation:**
```php
if ($invoice->status === 'paid') {
    throw new \Exception('Cannot update paid invoices');
}
```

### 3.8 Refund Validation
**Rule:** Refund amount cannot exceed paid amount.

**Implementation:**
```php
if ($invoice->paid_amount < $data['refund_amount']) {
    throw new \Exception('Refund amount cannot exceed paid amount');
}
```

### 3.9 Audit Trail
**Rule:** All financial changes must be logged.

**Implementation:**
```php
AuditService::log($action, $entityType, $entityId, $description, $oldValues, $newValues)
```

---

## 4. ARCHITECTURE

### 4.1 MVC Pattern
- **Model:** `Invoice.php`, `Payment.php`, `LedgerEntry.php` - Data access
- **View:** `billing/invoices/*.php`, `billing/payments/*.php` - UI templates
- **Controller:** `InvoiceController.php`, `PaymentController.php` - Request handling

### 4.2 Service Layer
- **InvoiceService:** Invoice business logic and calculations
- **PaymentService:** Payment processing and validation
- **LedgerService:** Ledger entry management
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
│   ├── InvoiceController.php
│   └── PaymentController.php
├── Models/
│   ├── Invoice.php
│   ├── InvoiceItem.php
│   ├── Payment.php
│   ├── PaymentMethod.php
│   └── LedgerEntry.php
├── Services/
│   ├── InvoiceService.php
│   ├── PaymentService.php
│   ├── LedgerService.php
│   └── AuditService.php
└── Views/
    └── billing/
        ├── invoices/
        │   ├── index.php
        │   ├── create.php
        │   ├── show.php
        │   ├── edit.php
        │   └── print.php
        └── payments/
            ├── index.php
            ├── create.php
            ├── show.php
            └── receipt.php

routes/
└── web.php (updated)
```

---

## 6. API REFERENCE

### 6.1 InvoiceController Methods

#### index()
**Route:** `GET /billing/invoices`
**Purpose:** Display invoices list
**Filters:** patient_id, status, from_date, to_date

#### create()
**Route:** `GET /billing/invoices/create`
**Purpose:** Display create form

#### store()
**Route:** `POST /billing/invoices/store`
**Purpose:** Create new invoice
**Validation:** All required fields

#### show()
**Route:** `GET /billing/invoices/{id}`
**Purpose:** Display invoice details
**Data:** Invoice info, items, payments, ledger entries

#### edit()
**Route:** `GET /billing/invoices/{id}/edit`
**Purpose:** Display edit form

#### update()
**Route:** `POST /billing/invoices/{id}/update`
**Purpose:** Update invoice

#### delete()
**Route:** `POST /billing/invoices/{id}/delete`
**Purpose:** Delete invoice

#### print()
**Route:** `GET /billing/invoices/{id}/print`
**Purpose:** Print invoice

#### applyDiscount()
**Route:** `POST /billing/invoices/{id}/discount`
**Purpose:** Apply discount to invoice

#### refund()
**Route:** `POST /billing/invoices/{id}/refund`
**Purpose:** Process invoice refund

#### markOverdue()
**Route:** `POST /billing/invoices/{id}/mark-overdue`
**Purpose:** Mark invoice as overdue

#### sendReminder()
**Route:** `POST /billing/invoices/{id}/send-reminder`
**Purpose:** Send payment reminder

### 6.2 PaymentController Methods

#### index()
**Route:** `GET /billing/payments`
**Purpose:** Display payments list
**Filters:** invoice_id, payment_method_id, from_date, to_date

#### create()
**Route:** `GET /billing/payments/create`
**Purpose:** Display create form

#### store()
**Route:** `POST /billing/payments/store`
**Purpose:** Record new payment

#### show()
**Route:** `GET /billing/payments/{id}`
**Purpose:** Display payment details

#### printReceipt()
**Route:** `GET /billing/payments/{id}/print`
**Purpose:** Print payment receipt

#### delete()
**Route:** `POST /billing/payments/{id}/delete`
**Purpose:** Delete payment

#### refund()
**Route:** `POST /billing/payments/{id}/refund`
**Purpose:** Process payment refund

#### getInvoiceBalance()
**Route:** `GET /billing/payments/balance/{invoiceId}`
**Purpose:** AJAX endpoint for invoice balance

---

## 7. VIEWS

### 7.1 invoices/index.php
**Purpose:** List view with filters
**Features:**
- Search by patient ID
- Status filter (pending, partial, paid, overdue)
- Date range filter
- Sortable table
- Quick actions (view, print, add payment)
- Status badges
- Balance display

### 7.2 invoices/create.php
**Purpose:** Invoice creation form
**Features:**
- Patient selection
- Appointment linking
- Treatment plan linking
- Dynamic item addition
- Quantity and pricing
- Per-item discount
- Tax percentage
- Overall discount percentage
- Automatic total calculation
- Notes field

### 7.3 invoices/show.php
**Purpose:** Invoice details view
**Features:**
- Invoice header with number and dates
- Patient information
- Invoice items table
- Payment summary
- Payment history
- Ledger entries
- Action buttons (print, add payment, edit, discount, refund, reminder)
- Modals for discount and refund

### 7.4 invoices/edit.php
**Purpose:** Invoice edit form
**Features:**
- Pre-populated form
- Dynamic item editing
- Tax and discount adjustment
- Automatic recalculation
- Notes editing

### 7.5 invoices/print.php
**Purpose:** Invoice print view
**Features:**
- Clean print layout
- Invoice details
- Patient information
- Items table
- Totals breakdown
- Payment history
- Auto-print on load

### 7.6 payments/index.php
**Purpose:** Payments list view
**Features:**
- Search by invoice ID
- Payment method filter
- Date range filter
- Sortable table
- Quick actions (view, print receipt, refund)
- Status badges

### 7.7 payments/create.php
**Purpose:** Payment recording form
**Features:**
- Invoice selection with balance display
- Payment method selection
- Amount input with validation
- Date and time selection
- Reference number input
- Notes field
- AJAX balance loading

### 7.8 payments/show.php
**Purpose:** Payment details view
**Features:**
- Payment header with number and transaction ID
- Payment information
- Invoice information
- Ledger entries
- Action buttons (print receipt, refund)

### 7.9 payments/receipt.php
**Purpose:** Payment receipt print view
**Features:**
- Clean receipt layout
- Payment details
- Invoice information
- Amount display (large)
- Balance calculation
- Auto-print on load

---

## 8. SERVICES

### 8.1 InvoiceService

#### Methods

**getAllInvoices(array $filters)**
- Returns filtered invoices
- Supports branch, patient, status, date range filters

**getInvoice(int $id)**
- Returns single invoice with patient info
- Calculates paid amount and balance

**createInvoice(array $data)**
- Creates new invoice
- Auto-generates invoice number
- Calculates totals (subtotal, tax, discount, total)
- Creates invoice items
- Sets default due date (30 days)
- Logs audit trail

**updateInvoice(int $id, array $data)**
- Updates invoice
- Recalculates totals if items changed
- Updates balance
- Cannot update paid invoices
- Logs audit trail

**deleteInvoice(int $id)**
- Deletes invoice
- Deletes invoice items
- Cannot delete paid invoices
- Logs audit trail

**applyDiscount(int $id, array $data)**
- Applies percentage-based discount
- Recalculates total and balance
- Creates ledger entry
- Logs audit trail

**processRefund(int $id, array $data)**
- Processes invoice refund
- Validates refund amount
- Updates paid amount and balance
- Creates ledger entry
- Logs audit trail

**markAsPaid(int $id)**
- Marks invoice as paid

**markAsOverdue(int $id)**
- Marks invoice as overdue

**recalculateInvoiceBalance(int $id)**
- Recalculates balance from payments
- Updates status based on balance

**getInvoiceItems(int $invoiceId)**
- Returns invoice items

**getInvoicePayments(int $invoiceId)**
- Returns invoice payments

**getPaidAmount(int $invoiceId)**
- Returns total paid amount

**getOverdueInvoices(int $branchId)**
- Returns overdue invoices

**getInvoiceStatistics(int $branchId, string $fromDate, string $toDate)**
- Returns invoice statistics (total, paid, pending, overdue)

### 8.2 PaymentService

#### Methods

**getAllPayments(array $filters)**
- Returns filtered payments
- Supports branch, invoice, payment method, date range filters

**getPayment(int $id)**
- Returns single payment with invoice and patient info

**createPayment(array $data)**
- Creates new payment
- Auto-generates payment number
- Auto-generates transaction ID
- Logs audit trail

**updatePayment(int $id, array $data)**
- Updates payment
- Logs audit trail

**deletePayment(int $id)**
- Deletes payment
- Logs audit trail

**processPaymentRefund(int $id, array $data)**
- Processes payment refund
- Validates refund amount
- Updates payment status
- Logs audit trail

**getPaymentMethods()**
- Returns active payment methods

**getPaymentStatistics(int $branchId, string $fromDate, string $toDate)**
- Returns payment statistics (total, completed, refunded)

**getPaymentsByMethod(int $branchId, string $fromDate, string $toDate)**
- Returns payments grouped by method

### 8.3 LedgerService

#### Methods

**createEntry(array $data)**
- Creates ledger entry
- Auto-sets date and time
- Logs audit trail

**getInvoiceEntries(int $invoiceId)**
- Returns ledger entries for invoice

**getPaymentEntries(int $paymentId)**
- Returns ledger entries for payment

**getEntriesByDateRange(int $branchId, string $fromDate, string $toDate)**
- Returns ledger entries for date range

**getLedgerBalance(int $branchId, string $date)**
- Returns ledger balance (debit - credit)

**getDailySummary(int $branchId, string $date)**
- Returns daily summary by entry type

**getPaymentHistory(int $invoiceId)**
- Returns payment history with method details

**addServiceCharge(int $invoiceId, float $amount, string $description)**
- Adds service charge to invoice

**reverseEntry(int $entryId, string $reason)**
- Reverses a ledger entry
- Creates opposite entry

---

## 9. MODELS

### 9.1 Invoice

**Table:** `invoices`
**Primary Key:** `invoice_id`

**Fillable Fields:**
- branch_id, invoice_number
- patient_id, appointment_id, treatment_plan_id
- invoice_date, due_date
- subtotal, tax_amount, discount_amount, total_amount
- paid_amount, balance_amount
- tax_percentage, discount_percentage
- discount_reason
- status (pending, partial, paid, overdue, cancelled)
- notes
- created_by, updated_by

**Relationships:**
- patient() - Patient
- appointment() - Appointment
- treatmentPlan() - TreatmentPlan
- items() - InvoiceItem[]
- payments() - Payment[]

### 9.2 InvoiceItem

**Table:** `invoice_items`
**Primary Key:** `item_id`

**Fillable Fields:**
- invoice_id, treatment_id
- description, quantity, unit_price
- discount_amount, subtotal

**Relationships:**
- invoice() - Invoice
- treatment() - Treatment

### 9.3 Payment

**Table:** `payments`
**Primary Key:** `payment_id`

**Fillable Fields:**
- branch_id, invoice_id
- payment_number, transaction_id
- payment_method_id
- amount
- payment_date, payment_time
- reference_number
- status (completed, refunded, cancelled)
- notes
- refund_amount, refund_reason
- received_by

**Relationships:**
- invoice() - Invoice
- paymentMethod() - PaymentMethod

### 9.4 PaymentMethod

**Table:** `payment_methods`
**Primary Key:** `method_id`

**Fillable Fields:**
- method_name, method_slug
- description
- is_active
- processing_fee_percentage
- sort_order

**Relationships:**
- payments() - Payment[]

### 9.5 LedgerEntry

**Table:** `ledger_entries`
**Primary Key:** `entry_id`

**Fillable Fields:**
- invoice_id, payment_id
- entry_type (invoice, payment, discount, refund, service_charge, reversal)
- debit_amount, credit_amount
- description
- entry_date, entry_time
- reference_entry_id
- created_by

**Relationships:**
- invoice() - Invoice
- payment() - Payment
- creator() - User
- referenceEntry() - LedgerEntry

---

## 10. ROUTES

### 10.1 Web Routes

```php
// Invoices
'/billing/invoices' => 'InvoiceController@index'
'/billing/invoices/create' => 'InvoiceController@create'
'/billing/invoices/store' => 'InvoiceController@store'
'/billing/invoices/{id}' => 'InvoiceController@show'
'/billing/invoices/{id}/edit' => 'InvoiceController@edit'
'/billing/invoices/{id}/update' => 'InvoiceController@update'
'/billing/invoices/{id}/delete' => 'InvoiceController@delete'
'/billing/invoices/{id}/print' => 'InvoiceController@print'
'/billing/invoices/{id}/discount' => 'InvoiceController@applyDiscount'
'/billing/invoices/{id}/refund' => 'InvoiceController@refund'
'/billing/invoices/{id}/mark-overdue' => 'InvoiceController@markOverdue'
'/billing/invoices/{id}/send-reminder' => 'InvoiceController@sendReminder'

// Payments
'/billing/payments' => 'PaymentController@index'
'/billing/payments/create' => 'PaymentController@create'
'/billing/payments/store' => 'PaymentController@store'
'/billing/payments/{id}' => 'PaymentController@show'
'/billing/payments/{id}/print' => 'PaymentController@printReceipt'
'/billing/payments/{id}/delete' => 'PaymentController@delete'
'/billing/payments/{id}/refund' => 'PaymentController@refund'
'/billing/payments/balance/{invoiceId}' => 'PaymentController@getInvoiceBalance'
```

---

## 11. CONFIGURATION

### 11.1 Invoice Configuration

**Default Due Period:** 30 days
**Default Tax Percentage:** 0%
**Default Discount Percentage:** 0%

### 11.2 Payment Methods

**Pre-configured Methods:**
1. Cash
2. Credit Card
3. Debit Card
4. Bank Transfer
5. Check

### 11.3 Database Tables Required

- invoices
- invoice_items
- payments
- payment_methods
- ledger_entries
- activity_logs

---

## 12. TESTING

### 12.1 Unit Tests

**Test Cases:**
- Invoice number generation
- Payment number generation
- Total calculation (subtotal, tax, discount)
- Balance calculation
- Refund validation
- Paid invoice edit restriction

### 12.2 Feature Tests

**Test Cases:**
- Invoice creation flow
- Payment recording flow
- Discount application flow
- Refund processing flow
- Overdue marking flow

### 12.3 Integration Tests

**Test Cases:**
- Ledger entry creation
- Payment history tracking
- Balance recalculation
- Audit trail logging

---

## 13. TROUBLESHOOTING

### 13.1 Common Issues

**Issue:** Invoice total calculation incorrect
**Solution:**
- Verify tax and discount percentages
- Check item quantities and prices
- Review calculateInvoiceTotals() logic

**Issue:** Balance not updating after payment
**Solution:**
- Verify payment status is "completed"
- Check recalculateInvoiceBalance() execution
- Review ledger entry creation

**Issue:** Cannot edit paid invoice
**Solution:**
- This is expected behavior
- Process refund first if changes needed
- Create new invoice if necessary

**Issue:** Refund amount exceeds paid amount
**Solution:**
- Verify paid amount calculation
- Check for multiple payments
- Review refund validation logic

### 13.2 Debug Mode

Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

Check logs in `storage/logs/`:
- `app.log` - Application logs
- `error.log` - Error logs
- `audit.log` - Audit logs

---

## 14. FUTURE ENHANCEMENTS

### 14.1 Planned Features
- Recurring invoices
- Payment plans/EMI
- Online payment gateway integration
- Automatic payment reminders
- Invoice templates
- Multi-currency support
- Tax exemption handling
- Credit management
- Financial reports (P&L, Balance Sheet)
- Export to accounting software

### 14.2 Performance Optimizations
- Caching for invoice calculations
- Database query optimization
- Batch payment processing
- Ledger entry archiving

---

**END OF DOCUMENT**
