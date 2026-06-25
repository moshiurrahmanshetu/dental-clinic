<?php
/**
 * API Routes
 * 
 * Define all API routes here
 */

return [
    // Authentication
    'POST /api/v1/auth/login' => 'ApiController@login',
    'POST /api/v1/auth/logout' => 'ApiController@logout',
    'POST /api/v1/auth/refresh' => 'ApiController@refresh',
    
    // Patients
    'GET /api/v1/patients' => 'ApiController@getPatients',
    'GET /api/v1/patients/{id}' => 'ApiController@getPatient',
    'POST /api/v1/patients' => 'ApiController@createPatient',
    'PUT /api/v1/patients/{id}' => 'ApiController@updatePatient',
    'DELETE /api/v1/patients/{id}' => 'ApiController@deletePatient',
    
    // Appointments
    'GET /api/v1/appointments' => 'ApiController@getAppointments',
    'GET /api/v1/appointments/{id}' => 'ApiController@getAppointment',
    'POST /api/v1/appointments' => 'ApiController@createAppointment',
    'PUT /api/v1/appointments/{id}' => 'ApiController@updateAppointment',
    'DELETE /api/v1/appointments/{id}' => 'ApiController@cancelAppointment',
    'GET /api/v1/appointments/available-slots' => 'ApiController@getAvailableSlots',
    
    // Treatments
    'GET /api/v1/treatments' => 'ApiController@getTreatments',
    'GET /api/v1/treatments/{id}' => 'ApiController@getTreatment',
    'GET /api/v1/treatment-plans' => 'ApiController@getTreatmentPlans',
    'GET /api/v1/treatment-plans/{id}' => 'ApiController@getTreatmentPlan',
    'POST /api/v1/treatment-plans' => 'ApiController@createTreatmentPlan',
    'PUT /api/v1/treatment-plans/{id}' => 'ApiController@updateTreatmentPlan',
    
    // Invoices
    'GET /api/v1/invoices' => 'ApiController@getInvoices',
    'GET /api/v1/invoices/{id}' => 'ApiController@getInvoice',
    'POST /api/v1/invoices' => 'ApiController@createInvoice',
    'PUT /api/v1/invoices/{id}' => 'ApiController@updateInvoice',
    
    // Payments
    'GET /api/v1/payments' => 'ApiController@getPayments',
    'GET /api/v1/payments/{id}' => 'ApiController@getPayment',
    'POST /api/v1/payments' => 'ApiController@createPayment',
];
