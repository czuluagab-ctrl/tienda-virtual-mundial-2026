<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../../utils/Response.php';
require_once __DIR__ . '/../../utils/Validator.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        $filters = [
            'seleccion' => $_GET['seleccion'] ?? null,
            'talla' => $_GET['talla'] ?? null,
            'min_precio' => $_GET['min_precio'] ?? null,
            'max_precio' => $_GET['max_precio'] ?? null,
            'busqueda' => $_GET['busqueda'] ?? null,
            'limit' => $_GET['limit'] ?? null
        ];

        $filters = array_filter($filters, function($v) { return $v !== null; });
        $products = $this->productModel->findAll($filters);

        Response::success($products);
    }

    public function show($id) {
        $product = $this->productModel->findById($id);

        if (!$product) {
            Response::notFound('Producto no encontrado');
        }

        Response::success($product);
    }

    public function store() {
        AuthMiddleware::requireAdmin();

        $data = json_decode(file_get_contents('php://input'), true);

        $validator = Validator::validate($data, [
            'nombre' => 'required|min:3|max:100',
            'seleccion' => 'required|min:2|max:50',
            'precio' => 'required|numeric|minValue:0',
            'talla' => 'required|in:S,M,L,XL,XXL',
            'stock' => 'numeric|minValue:0'
        ]);

        if ($validator->fails()) {
            Response::badRequest('Datos inválidos', $validator->getErrors());
        }

        $data = $validator->getData();
        $data['precio'] = (float)$data['precio'];
        $data['stock'] = $data['stock'] ?? 0;

        $id = $this->productModel->create($data);
        $product = $this->productModel->findById($id);

        Response::success($product, 'Producto creado exitosamente');
    }

    public function update($id) {
        AuthMiddleware::requireAdmin();

        $data = json_decode(file_get_contents('php://input'), true);

        $existing = $this->productModel->findById($id);
        if (!$existing) {
            Response::notFound('Producto no encontrado');
        }

        if (isset($data['precio'])) {
            $data['precio'] = (float)$data['precio'];
        }
        if (isset($data['stock'])) {
            $data['stock'] = (int)$data['stock'];
        }

        $this->productModel->update($id, $data);
        $product = $this->productModel->findById($id);

        Response::success($product, 'Producto actualizado exitosamente');
    }

    public function destroy($id) {
        AuthMiddleware::requireAdmin();

        $product = $this->productModel->findById($id);

        if (!$product) {
            Response::notFound('Producto no encontrado');
        }

        $this->productModel->delete($id);

        Response::success(null, 'Producto eliminado exitosamente');
    }

    public function getSelecciones() {
        $selecciones = $this->productModel->getSelecciones();
        Response::success(array_column($selecciones, 'seleccion'));
    }

    public function getTallas() {
        $tallas = $this->productModel->getTallas();
        Response::success(array_column($tallas, 'talla'));
    }
}