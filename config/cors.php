<?php
/**
 * ==============================================================================
 * SPRINT 11 (PERTEMUAN 13): WEB PROGRAMMING - CORS CONFIGURATION
 * TASK 01: CONFIGURE CORS (config/cors.php)
 * ==============================================================================
 * Mengizinkan frontend pada origin yang dikonfigurasi (mis. http://localhost:3000)
 * untuk mengakses endpoint Laravel / PHP API pada http://localhost:8000
 * tanpa mengalami CORS error di browser.
 * ==============================================================================
 */

return [
    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
        'storage/*',
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:8000',
        'http://127.0.0.1:8000',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 86400,

    'supports_credentials' => false,
];
