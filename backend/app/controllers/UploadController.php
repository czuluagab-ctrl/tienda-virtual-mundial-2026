<?php

require_once __DIR__ . '/../../utils/Response.php';

class UploadController {
    private $uploadDir;

    public function __construct() {
        $this->uploadDir = __DIR__ . '/../../public/uploads';
    }

    public function upload() {
        require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
        $user = AuthMiddleware::handle();

        if ($user['rol'] !== 'admin') {
            Response::forbidden('Solo administradores pueden subir archivos');
        }

        if (!isset($_FILES['imagen'])) {
            Response::badRequest('No se ha proporcionado ninguna imagen');
        }

        $file = $_FILES['imagen'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            Response::badRequest('Tipo de archivo no permitido. Solo se admiten JPEG, PNG, GIF y WebP');
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            Response::badRequest('El archivo es demasiado grande. Máximo 5MB');
        }

        $seleccion = $_POST['seleccion'] ?? 'general';
        $seleccion = strtolower(trim($seleccion));
        $seleccion = preg_replace('/[^a-z0-9-]/', '', $seleccion);
        
        $targetDir = $this->uploadDir . '/' . $seleccion;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $targetPath = $targetDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $url = '/uploads/' . $seleccion . '/' . $filename;
            Response::success(['url' => $url], 'Imagen subida exitosamente');
        }

        Response::internalError('Error al subir la imagen');
    }
}