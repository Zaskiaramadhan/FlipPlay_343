<?php

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    // Origin frontend (Live Server / Vite). Sesuaikan jika berbeda.
    'allowed_origins' => ['http://localhost:5500', 'http://127.0.0.1:5500', 'http://localhost:5173'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Content-Type', 'Accept', 'Authorization'],
    'exposed_headers' => [],
    'max_age' => 0,
    // false: autentikasi pakai Bearer token, bukan cookie
    'supports_credentials' => false,
];
