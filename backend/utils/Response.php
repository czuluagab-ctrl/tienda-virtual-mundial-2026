<?php

class Response {
    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success($data = null, $message = '') {
        self::json([
            'success' => true,
            'data' => $data,
            'message' => $message
        ]);
    }

    public static function error($message, $statusCode = 400, $errors = null) {
        $response = [
            'success' => false,
            'message' => $message
        ];
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        self::json($response, $statusCode);
    }

    public static function notFound($message = 'Recurso no encontrado') {
        self::error($message, 404);
    }

    public static function unauthorized($message = 'No autorizado') {
        self::error($message, 401);
    }

    public static function forbidden($message = 'Acceso denegado') {
        self::error($message, 403);
    }

    public static function badRequest($message = 'Datos inválidos', $errors = null) {
        self::error($message, 400, $errors);
    }

    public static function serverError($message = 'Error interno del servidor') {
        self::error($message, 500);
    }

    public static function methodNotAllowed($message = 'Método no permitido') {
        self::error($message, 405);
    }
}