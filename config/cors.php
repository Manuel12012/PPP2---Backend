<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        'https://ppp-2-frontend.vercel.app',
    ],

    'allowed_origins_patterns' => [
        '#^https://ppp-2-frontend-[a-z0-9]+-manuel-09f4\.vercel\.app$#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,
];
