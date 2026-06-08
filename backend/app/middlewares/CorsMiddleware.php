<?php

require_once __DIR__ . '/../../config/app.php';

class CorsMiddleware {
    private static $config;

    private static function getConfig() {
        if (self::$config === null) {
            self::$config = require __DIR__ . '/../../config/app.php';
        }
        return self::$config;
    }

    public static function handle() {
        $config = self::getConfig();
        $cors = $config['cors'];

        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $allowedOrigins = explode(',', $cors['allowed_origins']);

        if (in_array($origin, $allowedOrigins) || in_array('*', $allowedOrigins)) {
            header('Access-Control-Allow-Origin: ' . ($origin ?: '*'));
            header('Access-Control-Allow-Methods: ' . implode(', ', $cors['allowed_methods']));
            header('Access-Control-Allow-Headers: ' . implode(', ', $cors['allowed_headers']));
            header('Access-Control-Expose-Headers: ' . implode(', ', $cors['expose_headers']));
            header('Access-Control-Max-Age: ' . $cors['max_age']);
            header('Access-Control-Allow-Credentials: ' . ($cors['supports_credentials'] ? 'true' : 'false'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }
}