-- =====================================================
-- eCommerce Mundial 2026 - Schema de Base de Datos
-- =====================================================

CREATE DATABASE IF NOT EXISTS mundial2026_shop;
USE mundial2026_shop;

-- =====================================================
-- Tabla: users
-- =====================================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla: products
-- =====================================================
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    seleccion VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    talla ENUM('S', 'M', 'L', 'XL', 'XXL') NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_seleccion (seleccion),
    INDEX idx_talla (talla),
    INDEX idx_precio (precio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla: cart_items
-- =====================================================
DROP TABLE IF EXISTS cart_items;
CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uk_user_product (user_id, product_id),
    INDEX idx_user_id (user_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla: orders
-- =====================================================
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'pagado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_id (user_id),
    INDEX idx_estado (estado),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Tabla: order_details
-- =====================================================
DROP TABLE IF EXISTS order_details;
CREATE TABLE order_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Usuario Administrador de prueba
-- =====================================================
INSERT INTO users (nombre, email, password, rol) VALUES
('Admin', 'admin@mundial2026.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- Productos de muestra (Camisetas del Mundial 2026)
-- =====================================================
INSERT INTO products (nombre, seleccion, precio, stock, talla, imagen) VALUES
('Camiseta Oficial Local - México', 'México', 89.99, 100, 'M', '/uploads/mexico-local.jpg'),
('Camiseta Oficial Visitante - México', 'México', 89.99, 100, 'M', '/uploads/mexico-visitante.jpg'),
('Camiseta Oficial Local - Argentina', 'Argentina', 94.99, 80, 'L', '/uploads/argentina-local.jpg'),
('Camiseta Oficial Local - Brasil', 'Brasil', 94.99, 80, 'L', '/uploads/brasil-local.jpg'),
('Camiseta Oficial Local - España', 'España', 89.99, 60, 'M', '/uploads/espana-local.jpg'),
('Camiseta Oficial Local - Francia', 'Francia', 94.99, 70, 'L', '/uploads/francia-local.jpg'),
('Camiseta Oficial Local - Alemania', 'Alemania', 94.99, 75, 'M', '/uploads/alemania-local.jpg'),
('Camiseta Oficial Local - Estados Unidos', 'Estados Unidos', 84.99, 90, 'L', '/uploads/usa-local.jpg'),
('Camiseta Oficial Local - Canadá', 'Canadá', 84.99, 50, 'XL', '/uploads/canada-local.jpg'),
('Camiseta Oficial Local - Japón', 'Japón', 79.99, 55, 'M', '/uploads/japon-local.jpg');

-- =====================================================
-- Final del script
-- =====================================================
SELECT 'Base de datos creada exitosamente!' as mensaje;
SELECT COUNT(*) as total_usuarios FROM users;
SELECT COUNT(*) as total_productos FROM products;