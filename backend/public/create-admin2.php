<?php
$host = 'localhost';
$port = 3306;
$dbname = 'mundial2026_shop';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $passwordHash = password_hash('123456', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin2', 'admin2@mundial2026.com', $passwordHash, 'admin']);
    
    echo "Admin creado exitosamente!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}