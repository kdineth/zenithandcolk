<?php

return [
    'paths' => [
        'api/*',
        'sanctum/csrf-cookie', // harmless; only used if you later do cookie SPA auth
    ],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    // use .env to control origins
    'allowed_origins' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173,http://127.0.0.1:5173')))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Authorization', 'Accept', 'Origin'],

    'exposed_headers' => [],

    'max_age' => 3600,

    // false = best for Bearer token flows
    'supports_credentials' => (bool) env('CORS_SUPPORTS_CREDENTIALS', false),

    

];


