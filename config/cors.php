<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | This controls what cross-origin requests are allowed to your API.
    | Important for Angular ↔ Laravel communication.
    |
    */

    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
    ],

    'allowed_methods' => [
        '*',
    ],

    /*
    | IMPORTANT:
    | In production, DO NOT use '*'
    | Replace with your Angular domain like:
    | http://localhost:4200
    | https://your-frontend-domain.com
    */
        'allowed_origins' => ['http://localhost:4200'], // Angular dev server


    /*
    | You can also use wildcard patterns if needed:
    | 'allowed_origins_patterns' => [],
    */
    'allowed_origins_patterns' => [],

    'allowed_headers' => [
        '*',
    ],

    /*
    | If you need cookies/auth later (Sanctum, JWT sessions), set true
    */
    'supports_credentials' => false,

    /*
    | Expose response headers to frontend (optional)
    */
    'exposed_headers' => [],

    /*
    | How long browser caches preflight request (seconds)
    */
    'max_age' => 0,

];