<?php

return [
    'name' => 'Mundial 2026 Shop API',
    'version' => '1.0.0',
    'env' => getenv('APP_ENV') ?: 'development',
    'debug' => getenv('APP_DEBUG') ?: true,
    'url' => getenv('APP_URL') ?: 'http://localhost:8000',
    'timezone' => 'America/Mexico_City',
    'cors' => [
        'allowed_origins' => getenv('CORS_ORIGINS') ?: 'http://localhost:3000',
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
        'expose_headers' => ['Content-Length', 'Content-Type'],
        'max_age' => 86400,
        'supports_credentials' => true
    ]
];