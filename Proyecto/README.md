# 🏆 Mundial 2026 - Tienda Oficial de Camisetas

eCommerce completo para la venta de camisetas oficiales de las selecciones que participarán en el Mundial de Fútbol 2026.

## 📋 Requisitos Previos

- **PHP 8.1+** con extensión PDO
- **MySQL 8.0+** o MariaDB
- **Node.js 18+**
- **Composer** (para dependencias PHP)
- **XAMPP** o **Laragon** (servidor local)

---

## 🚀 Instalación

### 1. Base de Datos

1. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Crea una nueva base de datos llamada: `mundial2026_shop`
3. Selecciona la base de datos y ve a la pestaña **Importar**
4. Ejecuta el contenido del archivo: `backend/sql/schema.sql`

### 2. Backend (PHP)

```bash
cd backend

# Configurar variables de entorno
cp .env.example .env
# Edita .env con tus credenciales de MySQL
```

**Configuración del archivo `.env`:**
```
DB_HOST=localhost
DB_NAME=mundial2026_shop
DB_USER=root
DB_PASSWORD=
JWT_SECRET=tu_clave_secreta_aqui
JWT_EXPIRE=24h
APP_ENV=development
APP_URL=http://localhost:8000
```

**Iniciar el servidor PHP:**
```bash
# Usando PHP内置 server
php -S localhost:8000 -t public

# O usando XAMPP:
# Coloca la carpeta backend en htdocs y accede a http://localhost/backend/public
```

### 3. Frontend (Next.js)

```bash
cd frontend

# Instalar dependencias
npm install

# Iniciar servidor de desarrollo
npm run dev
```

Accede a: **http://localhost:3000**

---

## 🔗 Endpoints de la API

| Método | Endpoint | Descripción | Autenticación |
|--------|----------|-------------|---------------|
| POST | `/api/auth/register` | Registrar usuario | No |
| POST | `/api/auth/login` | Iniciar sesión | No |
| GET | `/api/auth/me` | Ver perfil | Sí |
| GET | `/api/products` | Listar productos | No |
| GET | `/api/products/{id}` | Ver producto | No |
| POST | `/api/products` | Crear producto | Admin |
| PUT | `/api/products/{id}` | Actualizar producto | Admin |
| DELETE | `/api/products/{id}` | Eliminar producto | Admin |
| GET | `/api/cart` | Ver carrito | Sí |
| POST | `/api/cart` | Agregar al carrito | Sí |
| PUT | `/api/cart/{id}` | Actualizar cantidad | Sí |
| DELETE | `/api/cart/{id}` | Eliminar item | Sí |
| GET | `/api/orders` | Ver pedidos | Sí |
| POST | `/api/orders` | Crear pedido | Sí |
| GET | `/api/orders/{id}` | Ver pedido | Sí |

---

## 👤 Credenciales de Prueba

| Rol | Email | Contraseña |
|----|------|-----------|
| Admin | `admin@mundial2026.com` | `admin123` |
| Usuario | `user@example.com` | `user123` |

---

## 🛠 Estructura del Proyecto

```
Mi_Proyecto_web/
├── backend/                    # API REST en PHP
│   ├── app/
│   │   ├── controllers/       # Controladores MVC
│   │   ├── models/            # Modelos de datos
│   │   ├── services/          # Servicios (JWT)
│   │   └── middlewares/        # Middlewares (Auth, CORS)
│   ├── config/                 # Configuración
│   ├── routes/                # Rutas de la API
│   ├── public/                # Entry point público
│   ├── utils/                # Utilidades
│   ├── sql/                  # Script de base de datos
│   └── uploads/              # Imágenes de productos
│
└── frontend/                  # Next.js App
    ├── app/                  # Páginas (App Router)
    ├── components/           # Componentes React
    ├── services/             # Servicios API
    └── store/                # Estado global (Zustand)
```

---

## 🖼 Imágenes de Productos

Las imágenes de productos se almacenan en la carpeta `backend/uploads/`:

1. Crea la carpeta: `backend/uploads/`
2. Coloca las imágenes (JPG, PNG) en esa carpeta
3. En los productos, usa la ruta relativa: `/uploads/nombre-imagen.jpg`

---

## 🔧 Comandos Útiles

### Backend
```bash
# Verificar sintaxis PHP
php -l backend/public/index.php

# Iniciar servidor con PHP 8+
php -S localhost:8000 -t public
```

### Frontend
```bash
# Instalar dependencias
npm install

# Iniciar desarrollo
npm run dev

# Construir para producción
npm run build

# Verificar tipos TypeScript
npx tsc --noEmit
```

---

## 📱Funcionalidades

### Público
- ✅ Ver productos destacados en Landing
- ✅ Catálogo con filtros (selección, precio, talla)
- ✅ Buscador con debounce
- ✅ Ver detalle de producto
- ✅ Registro y Login
- ✅ Carrito de compras
- ✅ Checkout

### Administrador
- ✅ CRUD de productos
- ✅ Gestión de pedidos
- ✅ Actualizar estado de pedidos

---

## 🔐 Seguridad Implementada

- **JWT** para autenticación sin estado
- **password_hash()** para contraseñas
- **PDO prepared statements** contra SQL Injection
- **Sanitización** contra XSS
- **CORS** configurado para el frontend
- **.htaccess** para proteger archivos sensibles

---

## 📄 Licencia

MIT License - © 2026 Mundial 2026 Shop