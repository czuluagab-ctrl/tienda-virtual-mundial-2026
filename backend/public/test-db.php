<?php

require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/plain');

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    echo "✅ Conexión exitosa a la base de datos\n";
    echo "Host: localhost\n";
    echo "Base de datos: mundial2026_shop\n";
    echo "Usuario: root\n";

    $result = $db->query("SELECT DATABASE() as db_name");
    $currentDb = $result->fetch();
    echo "Base de datos actual: " . $currentDb['db_name'] . "\n";

    $tables = $db->fetchAll("SHOW TABLES");
    echo "\nTablas encontradas: " . count($tables) . "\n";
    foreach ($tables as $table) {
        $tableName = array_values($table)[0];
        echo "  - $tableName\n";
    }

} catch (PDOException $e) {
    echo "❌ Error de conexión:\n";
    echo $e->getMessage() . "\n";
}