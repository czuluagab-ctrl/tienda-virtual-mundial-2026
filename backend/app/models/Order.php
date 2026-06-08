<?php

require_once __DIR__ . '/../../config/database.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT o.*, u.nombre as usuario_nombre, u.email as usuario_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.id = ?",
            [$id]
        );
    }

    public function findByUserId($userId) {
        return $this->db->fetchAll(
            "SELECT o.*, u.nombre as usuario_nombre, u.email as usuario_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.user_id = ? 
             ORDER BY o.created_at DESC",
            [$userId]
        );
    }

    public function findAll() {
        return $this->db->fetchAll(
            "SELECT o.*, u.nombre as usuario_nombre, u.email as usuario_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             ORDER BY o.created_at DESC"
        );
    }

    public function create($data) {
        $this->db->getConnection()->beginTransaction();

        try {
            $sql = "INSERT INTO orders (user_id, total, estado) VALUES (?, ?, ?)";
            $this->db->query($sql, [
                $data['user_id'],
                $data['total'],
                'pendiente'
            ]);
            $orderId = $this->db->lastInsertId();

            foreach ($data['items'] as $item) {
                $sqlDetail = "INSERT INTO order_details (order_id, product_id, cantidad, precio) VALUES (?, ?, ?, ?)";
                $this->db->query($sqlDetail, [
                    $orderId,
                    $item['product_id'],
                    $item['cantidad'],
                    $item['precio']
                ]);
            }

            $this->db->getConnection()->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->getConnection()->rollBack();
            throw $e;
        }
    }

    public function update($id, $data) {
        $fields = [];
        $params = [];

        if (isset($data['estado'])) {
            $fields[] = 'estado = ?';
            $params[] = $data['estado'];
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE orders SET " . implode(', ', $fields) . " WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function getDetails($orderId) {
        return $this->db->fetchAll(
            "SELECT od.*, p.nombre, p.seleccion, p.talla, p.imagen 
             FROM order_details od 
             JOIN products p ON od.product_id = p.id 
             WHERE od.order_id = ?",
            [$orderId]
        );
    }

    public function getCountByStatus($status) {
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM orders WHERE estado = ?",
            [$status]
        );
        return $result['count'];
    }

    public function getTotalVentas() {
        $result = $this->db->fetchOne(
            "SELECT SUM(total) as total FROM orders WHERE estado != 'cancelado'"
        );
        return $result['total'] ?? 0;
    }
}