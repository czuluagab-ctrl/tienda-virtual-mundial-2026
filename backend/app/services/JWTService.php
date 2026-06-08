<?php

require_once __DIR__ . '/../../config/jwt.php';

class JWTService {
    private static $config;

    private static function getConfig() {
        if (self::$config === null) {
            self::$config = require __DIR__ . '/../../config/jwt.php';
        }
        return self::$config;
    }

    public static function encode($payload) {
        $config = self::getConfig();
        
        $header = [
            'typ' => 'JWT',
            'alg' => $config['algorithm']
        ];

        $payload['iss'] = $config['iss'];
        $payload['iat'] = time();
        $payload['exp'] = strtotime($config['expire'], time());

        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac(
            'sha256',
            $headerEncoded . '.' . $payloadEncoded,
            $config['secret'],
            true
        );
        $signatureEncoded = self::base64UrlEncode($signature);

        return $headerEncoded . '.' . $payloadEncoded . '.' . $signatureEncoded;
    }

    public static function decode($token) {
        $config = self::getConfig();
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return false;
        }

        list($headerEncoded, $payloadEncoded, $signature) = $parts;

        $expectedSignature = hash_hmac(
            'sha256',
            $headerEncoded . '.' . $payloadEncoded,
            $config['secret'],
            true
        );
        $expectedSignatureEncoded = self::base64UrlEncode($expectedSignature);

        if (!hash_equals($expectedSignatureEncoded, $signature)) {
            return false;
        }

        $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);

        if (!$payload || $payload['exp'] < time()) {
            return false;
        }

        return $payload;
    }

    public static function getUserFromToken($token) {
        $payload = self::decode($token);
        if (!$payload || !isset($payload['sub'])) {
            return null;
        }
        return [
            'id' => $payload['sub'],
            'email' => $payload['email'] ?? null,
            'rol' => $payload['rol'] ?? 'user'
        ];
    }

    public static function generateToken($user) {
        return self::encode([
            'sub' => $user['id'],
            'email' => $user['email'],
            'rol' => $user['rol']
        ]);
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}