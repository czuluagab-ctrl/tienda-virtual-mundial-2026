<?php

return [
    'secret' => getenv('JWT_SECRET') ?: 'mundial_2026_secret_key_change_in_production',
    'algorithm' => 'HS256',
    'expire' => getenv('JWT_EXPIRE') ?: '+24 hours',
    'iss' => getenv('APP_URL') ?: 'http://localhost:8000'
];