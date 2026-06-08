<?php

require_once __DIR__ . '/../../config/database.php';

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM products WHERE id = ?",
            [$id]
        );
    }

    public function findAll($filters = []) {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if (!empty($filters['seleccion'])) {
            $sql .= " AND seleccion = ?";
            $params[] = $filters['seleccion'];
        }
        if (!empty($filters['talla'])) {
            $sql .= " AND talla = ?";
            $params[] = $filters['talla'];
        }
        if (!empty($filters['min_precio'])) {
            $sql .= " AND precio >= ?";
            $params[] = $filters['min_precio'];
        }
        if (!empty($filters['max_precio'])) {
            $sql .= " AND precio <= ?";
            $params[] = $filters['max_precio'];
        }
        if (!empty($filters['busqueda'])) {
            $sql .= " AND (nombre LIKE ? OR seleccion LIKE ?)";
            $busqueda = '%' . $filters['busqueda'] . '%';
            $params[] = $busqueda;
            $params[] = $busqueda;
        }

        $sql .= " ORDER BY created_at DESC";

        if (isset($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = (int)$filters['limit'];
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function create($data) {
        $sql = "INSERT INTO products (nombre, seleccion, precio, stock, talla, imagen) VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['nombre'],
            $data['seleccion'],
            $data['precio'],
            $data['stock'] ?? 0,
            $data['talla'],
            $data['imagen'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [];

        $allowedFields = ['nombre', 'seleccion', 'precio', 'stock', 'talla', 'imagen'];
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function delete($id) {
        return $this->db->query("DELETE FROM products WHERE id = ?", [$id]);
    }

    public function updateStock($id, $cantidad) {
        $sql = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";
        return $this->db->query($sql, [$cantidad, $id, $cantidad]);
    }

    public function getSelecciones() {
        return $this->db->fetchAll("SELECT DISTINCT seleccion FROM products ORDER BY seleccion");
    }

    public function getTallas() {
        return $this->db->fetchAll("SELECT DISTINCT talla FROM products ORDER BY talla");
    }
}