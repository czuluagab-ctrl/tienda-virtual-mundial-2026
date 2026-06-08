<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/JWTService.php';
require_once __DIR__ . '/../../utils/Response.php';
require_once __DIR__ . '/../../utils/Validator.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);

        $validator = Validator::validate($data, [
            'nombre' => 'required|min:3|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Datos inválidos', $validator->getErrors());
        }

        $data = $validator->getData();
        $data['email'] = filter_var($data['email'], FILTER_SANITIZE_EMAIL);

        if ($this->userModel->findByEmail($data['email'])) {
            Response::badRequest('El email ya está registrado');
        }

        $userId = $this->userModel->create($data);
        $user = $this->userModel->findById($userId);

        $token = JWTService::generateToken($user);

        Response::success([
            'user' => [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol']
            ],
            'token' => $token
        ], 'Usuario registrado exitosamente');
    }

    public function login() {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);

        $validator = Validator::validate($data, [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Datos inválidos', $validator->getErrors());
        }

        $data = $validator->getData();
        $data['email'] = filter_var($data['email'], FILTER_SANITIZE_EMAIL);

        $user = $this->userModel->verifyPassword($data['email'], $data['password']);

        if (!$user) {
            Response::unauthorized('Credenciales inválidas');
        }

        $token = JWTService::generateToken($user);

        Response::success([
            'user' => [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol']
            ],
            'token' => $token
        ], 'Login exitoso');
    }

    public function me() {
        $user = AuthMiddleware::handle();
        $userData = $this->userModel->findById($user['id']);

        if (!$userData) {
            Response::notFound('Usuario no encontrado');
        }

        Response::success([
            'id' => $userData['id'],
            'nombre' => $userData['nombre'],
            'email' => $userData['email'],
            'rol' => $userData['rol'],
            'created_at' => $userData['created_at']
        ]);
    }
}