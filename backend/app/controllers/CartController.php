<?php

require_once __DIR__ . '/../models/CartItem.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../../utils/Response.php';
require_once __DIR__ . '/../../utils/Validator.php';

class CartController {
    private $cartModel;
    private $productModel;

    public function __construct() {
        $this->cartModel = new CartItem();
        $this->productModel = new Product();
    }

    public function index() {
        $user = AuthMiddleware::handle();
        $items = $this->cartModel->findByUserId($user['id']);
        $total = $this->cartModel->getTotal($user['id']);

        Response::success([
            'items' => $items,
            'total' => (float)$total,
            'count' => count($items)
        ]);
    }

    public function store() {
        $user = AuthMiddleware::handle();
        $data = json_decode(file_get_contents('php://input'), true);

        $validator = Validator::validate($data, [
            'product_id' => 'required|numeric',
            'cantidad' => 'numeric|minValue:1'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Datos inválidos', $validator->getErrors());
        }

        $data = $validator->getData();
        $product = $this->productModel->findById($data['product_id']);

        if (!$product) {
            Response::notFound('Producto no encontrado');
        }

        if ($product['stock'] < $data['cantidad']) {
            Response::badRequest('Stock insuficiente');
        }

        $this->cartModel->create([
            'user_id' => $user['id'],
            'product_id' => $data['product_id'],
            'cantidad' => $data['cantidad'] ?? 1
        ]);

        $items = $this->cartModel->findByUserId($user['id']);
        $total = $this->cartModel->getTotal($user['id']);

        Response::success([
            'items' => $items,
            'total' => (float)$total,
            'count' => count($items)
        ], 'Producto agregado al carrito');
    }

    public function update($id) {
        $user = AuthMiddleware::handle();
        $data = json_decode(file_get_contents('php://input'), true);

        $item = $this->cartModel->findById($id);

        if (!$item) {
            Response::notFound('Item no encontrado');
        }

        if ($item['user_id'] != $user['id']) {
            Response::forbidden('No tienes permiso para modificar este item');
        }

        $validator = Validator::validate($data, [
            'cantidad' => 'required|numeric|minValue:1'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Datos inválidos', $validator->getErrors());
        }

        $data = $validator->getData();
        $product = $this->productModel->findById($item['product_id']);

        if ($product['stock'] < $data['cantidad']) {
            Response::badRequest('Stock insuficiente');
        }

        $this->cartModel->update($id, $data);

        $items = $this->cartModel->findByUserId($user['id']);
        $total = $this->cartModel->getTotal($user['id']);

        Response::success([
            'items' => $items,
            'total' => (float)$total,
            'count' => count($items)
        ], 'Cantidad actualizada');
    }

    public function destroy($id) {
        $user = AuthMiddleware::handle();
        $item = $this->cartModel->findById($id);

        if (!$item) {
            Response::notFound('Item no encontrado');
        }

        if ($item['user_id'] != $user['id']) {
            Response::forbidden('No tienes permiso para eliminar este item');
        }

        $this->cartModel->delete($id);

        $items = $this->cartModel->findByUserId($user['id']);
        $total = $this->cartModel->getTotal($user['id']);

        Response::success([
            'items' => $items,
            'total' => (float)$total,
            'count' => count($items)
        ], 'Item eliminado del carrito');
    }

    public function clear() {
        $user = AuthMiddleware::handle();
        $this->cartModel->clearByUserId($user['id']);

        Response::success([
            'items' => [],
            'total' => 0,
            'count' => 0
        ], 'Carrito vaciado');
    }
}