<?php
require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();

$password = password_hash('123456', PASSWORD_DEFAULT);

$db->query(
    "INSERT INTO users (nombre, email, password, rol) VALUES (?, ?, ?, ?)",
    ['admin2', 'admin2@mundial2026.com', $password, 'admin']
);

echo "Admin creado exitosamente!";