<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/CartItem.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../../utils/Response.php';
require_once __DIR__ . '/../../utils/Validator.php';

class OrderController {
    private $orderModel;
    private $cartModel;
    private $productModel;

    public function __construct() {
        $this->orderModel = new Order();
        $this->cartModel = new CartItem();
        $this->productModel = new Product();
    }

    public function index() {
        $user = AuthMiddleware::handle();
        
        if ($user['rol'] === 'admin') {
            $orders = $this->orderModel->findAll();
        } else {
            $orders = $this->orderModel->findByUserId($user['id']);
        }

        Response::success($orders);
    }

    public function show($id) {
        $user = AuthMiddleware::handle();
        $order = $this->orderModel->findById($id);

        if (!$order) {
            Response::notFound('Pedido no encontrado');
        }

        if ($order['user_id'] != $user['id'] && $user['rol'] !== 'admin') {
            Response::forbidden('No tienes permiso para ver este pedido');
        }

        $details = $this->orderModel->getDetails($id);
        $order['items'] = $details;

        Response::success($order);
    }

    public function store() {
        $user = AuthMiddleware::handle();
        $data = json_decode(file_get_contents('php://input'), true);

        $cartItems = $this->cartModel->findByUserId($user['id']);

        if (empty($cartItems)) {
            Response::badRequest('El carrito está vacío');
        }

        $items = [];
        $total = 0;

        foreach ($cartItems as $item) {
            $product = $this->productModel->findById($item['product_id']);
            
            if (!$product || $product['stock'] < $item['cantidad']) {
                Response::badRequest("Stock insuficiente para: {$product['nombre']}");
            }

            $subtotal = $product['precio'] * $item['cantidad'];
            $total += $subtotal;

            $items[] = [
                'product_id' => $item['product_id'],
                'cantidad' => $item['cantidad'],
                'precio' => $product['precio']
            ];

            $this->productModel->updateStock($item['product_id'], $item['cantidad']);
        }

        $orderId = $this->orderModel->create([
            'user_id' => $user['id'],
            'total' => $total,
            'items' => $items
        ]);

        $this->cartModel->clearByUserId($user['id']);

        $order = $this->orderModel->findById($orderId);
        $order['items'] = $this->orderModel->getDetails($orderId);

        Response::success($order, 'Pedido creado exitosamente');
    }

    public function updateStatus($id) {
        AuthMiddleware::requireAdmin();

        $data = json_decode(file_get_contents('php://input'), true);

        $validator = Validator::validate($data, [
            'estado' => 'required|in:pendiente,pagado,enviado,entregado,cancelado'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Estado inválido', $validator->getErrors());
        }

        $order = $this->orderModel->findById($id);
        if (!$order) {
            Response::notFound('Pedido no encontrado');
        }

        $this->orderModel->update($id, ['estado' => $data['estado']]);
        $order = $this->orderModel->findById($id);

        Response::success($order, 'Estado actualizado');
    }

    public function stats() {
        AuthMiddleware::requireAdmin();

        $estados = ['pendiente', 'pagado', 'enviado', 'entregado'];
        $stats = [];

        foreach ($estados as $estado) {
            $stats[$estado] = $this->orderModel->getCountByStatus($estado);
        }

        $stats['total_ventas'] = (float)$this->orderModel->getTotalVentas();

        Response::success($stats);
    }
}