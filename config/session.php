<?php
/**
 * Session Configuration
 */

return [
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => env('SESSION_LIFETIME', 120),
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => STORAGE_PATH . '/sessions',
    'cookie' => 'dental_clinic_session',
    'path' => '/',
    'domain' => null,
    'secure' => env('SESSION_SECURE', false),
    'http_only' => true,
    'same_site' => 'lax',
];
