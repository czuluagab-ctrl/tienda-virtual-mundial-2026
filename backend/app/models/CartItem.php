<?php

require_once __DIR__ . '/../../config/database.php';

class CartItem {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM cart_items WHERE id = ?",
            [$id]
        );
    }

    public function findByUserId($userId) {
        return $this->db->fetchAll(
            "SELECT ci.*, p.nombre, p.seleccion, p.precio, p.imagen, p.talla 
             FROM cart_items ci 
             JOIN products p ON ci.product_id = p.id 
             WHERE ci.user_id = ?",
            [$userId]
        );
    }

    public function findByUserAndProduct($userId, $productId) {
        return $this->db->fetchOne(
            "SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );
    }

    public function create($data) {
        $existing = $this->findByUserAndProduct($data['user_id'], $data['product_id']);
        
        if ($existing) {
            $sql = "UPDATE cart_items SET cantidad = cantidad + ? WHERE id = ?";
            return $this->db->query($sql, [$data['cantidad'], $existing['id']]);
        }

        $sql = "INSERT INTO cart_items (user_id, product_id, cantidad) VALUES (?, ?, ?)";
        return $this->db->query($sql, [
            $data['user_id'],
            $data['product_id'],
            $data['cantidad']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE cart_items SET cantidad = ? WHERE id = ?";
        return $this->db->query($sql, [$data['cantidad'], $id]);
    }

    public function delete($id) {
        return $this->db->query("DELETE FROM cart_items WHERE id = ?", [$id]);
    }

    public function clearByUserId($userId) {
        return $this->db->query("DELETE FROM cart_items WHERE user_id = ?", [$userId]);
    }

    public function getTotal($userId) {
        $result = $this->db->fetchOne(
            "SELECT SUM(ci.cantidad * p.precio) as total 
             FROM cart_items ci 
             JOIN products p ON ci.product_id = p.id 
             WHERE ci.user_id = ?",
            [$userId]
        );
        return $result['total'] ?? 0;
    }
}