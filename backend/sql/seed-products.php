<?php
require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

$camisetas = [
    ['Camiseta Oficial Local - México', 'México', 89.99, 100],
    ['Camiseta Oficial Visitante - México', 'México', 89.99, 100],
    ['Camiseta Oficial Local - Argentina', 'Argentina', 94.99, 80],
    ['Camiseta Oficial Local - Brasil', 'Brasil', 94.99, 80],
    ['Camiseta Oficial Local - España', 'España', 89.99, 60],
    ['Camiseta Oficial Local - Francia', 'Francia', 94.99, 70],
    ['Camiseta Oficial Local - Alemania', 'Alemania', 94.99, 75],
    ['Camiseta Oficial Local - Estados Unidos', 'Estados Unidos', 84.99, 90],
    ['Camiseta Oficial Local - Canadá', 'Canadá', 84.99, 50],
    ['Camiseta Oficial Local - Japón', 'Japón', 79.99, 55],
    ['Camiseta Oficial Local - Portugal', 'Portugal', 94.99, 65],
    ['Camiseta Oficial Local - Inglaterra', 'Inglaterra', 94.99, 70],
    ['Camiseta Oficial Local - Países Bajos', 'Países Bajos', 89.99, 45],
    ['Camiseta Oficial Local - Italia', 'Italia', 89.99, 60],
    ['Camiseta Oficial Local - Bélgica', 'Bélgica', 84.99, 40],
    ['Camiseta Oficial Local - Croacia', 'Croacia', 79.99, 35],
    ['Camiseta Oficial Local - Marruecos', 'Marruecos', 79.99, 30],
    ['Camiseta Oficial Local - Corea del Sur', 'Corea del Sur', 79.99, 40],
    ['Camiseta Oficial Local - Australia', 'Australia', 79.99, 35],
    ['Camiseta Oficial Local - Suiza', 'Suiza', 84.99, 38],
];

$tallas = ['S', 'M', 'L', 'XL', 'XXL'];
$insertados = 0;

foreach ($camisetas as $camiseta) {
    foreach ($tallas as $talla) {
        $sql = "INSERT INTO products (nombre, seleccion, precio, stock, talla, imagen) VALUES (?, ?, ?, ?, ?, ?)";
        $stock = rand(20, 50);
        $pdo->prepare($sql)->execute([
            $camiseta[0] . ' - Talla ' . $talla,
            $camiseta[1],
            $camiseta[2],
            $stock,
            $talla,
            null
        ]);
        $insertados++;
    }
}

echo "Se insertaron $insertados productos con todas las tallas.\n";

$stmt = $db->query("SELECT COUNT(*) as total FROM products");
$result = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Total en BD: " . $result['total'] . " productos\n";

$stmt = $db->query("SELECT seleccion, COUNT(*) as total FROM products GROUP BY seleccion");
echo "\nProductos por selección:\n";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "- {$row['seleccion']}: {$row['total']} productos\n";
}