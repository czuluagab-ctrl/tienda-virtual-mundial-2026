<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/CartController.php';
require_once __DIR__ . '/../app/controllers/OrderController.php';
require_once __DIR__ . '/../app/controllers/UploadController.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

$routes = [
    'auth/register' => ['POST', 'auth', 'register'],
    'auth/login' => ['POST', 'auth', 'login'],
    'auth/me' => ['GET', 'auth', 'me'],
    
    'products' => ['GET', 'product', 'index'],
    'products/selecciones' => ['GET', 'product', 'getSelecciones'],
    'products/tallas' => ['GET', 'product', 'getTallas'],
    
    'cart' => ['GET', 'cart', 'index'],
    'cart/clear' => ['DELETE', 'cart', 'clear'],
    
    'orders' => ['GET', 'order', 'index'],
    'orders/stats' => ['GET', 'order', 'stats'],
];

function routeRequest($uri, $method) {
    $authController = new AuthController();
    $productController = new ProductController();
    $cartController = new CartController();
    $orderController = new OrderController();
    $uploadController = new UploadController();
    
    if ($uri === 'api/auth/register' && $method === 'POST') {
        return $authController->register();
    }
    if ($uri === 'api/auth/login' && $method === 'POST') {
        return $authController->login();
    }
    if ($uri === 'api/auth/me' && $method === 'GET') {
        return $authController->me();
    }
    
    if ($uri === 'api/products' && $method === 'GET') {
        return $productController->index();
    }
    if ($uri === 'api/products' && $method === 'POST') {
        return $productController->store();
    }
    if ($uri === 'api/products/selecciones' && $method === 'GET') {
        return $productController->getSelecciones();
    }
    if ($uri === 'api/products/tallas' && $method === 'GET') {
        return $productController->getTallas();
    }
    
    if (preg_match('#^api/products/(\d+)$#', $uri, $matches)) {
        $id = $matches[1];
        if ($method === 'GET') {
            return $productController->show($id);
        }
        if ($method === 'PUT') {
            return $productController->update($id);
        }
        if ($method === 'DELETE') {
            return $productController->destroy($id);
        }
    }
    
    if ($uri === 'api/cart' && $method === 'GET') {
        return $cartController->index();
    }
    if ($uri === 'api/cart' && $method === 'POST') {
        return $cartController->store();
    }
    if ($uri === 'api/cart/clear' && $method === 'DELETE') {
        return $cartController->clear();
    }
    
    if (preg_match('#^api/cart/(\d+)$#', $uri, $matches)) {
        $id = $matches[1];
        if ($method === 'PUT') {
            return $cartController->update($id);
        }
        if ($method === 'DELETE') {
            return $cartController->destroy($id);
        }
    }
    
    if ($uri === 'api/orders' && $method === 'GET') {
        return $orderController->index();
    }
    if ($uri === 'api/orders' && $method === 'POST') {
        return $orderController->store();
    }
    if ($uri === 'api/orders/stats' && $method === 'GET') {
        return $orderController->stats();
    }
    
    if (preg_match('#^api/orders/(\d+)$#', $uri, $matches)) {
        $id = $matches[1];
        if ($method === 'GET') {
            return $orderController->show($id);
        }
        if ($method === 'PUT') {
            return $orderController->updateStatus($id);
        }
    }
    
    if ($uri === 'api/upload' && $method === 'POST') {
        return $uploadController->upload();
    }
    
    return false;
}