<?php

require_once __DIR__ . '/../services/JWTService.php';
require_once __DIR__ . '/../../utils/Response.php';

class AuthMiddleware {
    private static $user = null;

    public static function handle() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (!$authHeader) {
            Response::unauthorized('Token no proporcionado');
        }

        $token = str_replace('Bearer ', '', $authHeader);
        $user = JWTService::getUserFromToken($token);

        if (!$user) {
            Response::unauthorized('Token inválido o expirado');
        }

        self::$user = $user;
        return $user;
    }

    public static function getUser() {
        return self::$user;
    }

    public static function requireAdmin() {
        $user = self::handle();
        if ($user['rol'] !== 'admin') {
            Response::forbidden('Se requiere permisos de administrador');
        }
        return $user;
    }

    public static function optional() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if ($authHeader) {
            $token = str_replace('Bearer ', '', $authHeader);
            self::$user = JWTService::getUserFromToken($token);
        }

        return self::$user;
    }
}