<?php
$pdo = new PDO('mysql:host=localhost;port=3306;dbname=mundial2026_shop', 'root', '');
$password = password_hash('123456', PASSWORD_DEFAULT);
$pdo->exec("INSERT INTO users (nombre, email, password, rol) VALUES ('admin2', 'admin2@mundial2026.com', '$password', 'admin')");
echo "Admin creado!";