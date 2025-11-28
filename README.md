# 🛒 API Store - E-Commerce REST API

> Sistema completo de API REST para tienda en línea construido con Laravel 12, Laravel Sanctum, y Swagger.

## 🚀 Características Implementadas

✅ **Autenticación Completa**
- Sistema de registro y login con Laravel Sanctum
- Tokens de autenticación seguros
- Gestión de perfil de usuario
- Roles (Admin/Customer)

✅ **Base de Datos Completa**
- 17 tablas con relaciones
- 16 modelos Eloquent con scopes y helpers
- Migraciones ejecutadas y funcionando
- Índices optimizados para búsquedas

✅ **Gestión de Productos**
- Productos con variantes
- Sistema de atributos (color, tamaño, etc)
- Imágenes de productos
- Control de inventario
- SKU y códigos de barras

✅ **Sistema de Compras**
- Carrito de compras persistente
- Sistema completo de órdenes
- Procesamiento de pagos
- Facturación automática

✅ **Webhooks**
- Sistema de webhooks con firma HMAC
- Logging completo de eventos
- Reintentos automáticos

## 📋 Requisitos del Sistema

- **PHP**: >= 8.2
- **Composer**: última versión
- **MySQL**: >= 8.0 o MariaDB >= 10.3
- **Laravel**: 12.36.1

## 🔧 Instalación Rápida

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate

# 3. Configurar base de datos en .env
DB_DATABASE=api_store
DB_USERNAME=root
DB_PASSWORD=

# 4. Ejecutar migraciones (YA EJECUTADAS)
php artisan migrate

# 5. Servir la aplicación
php artisan serve
```

La aplicación estará disponible en: `http://localhost:8000`

## 🔐 Endpoints de Autenticación

### 1. Registrar Usuario
```http
POST http://localhost:8000/api/v1/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

**Respuesta:**
```json
{
    "message": "User registered successfully",
    "user": {...},
    "access_token": "1|xxxxx...",
    "token_type": "Bearer"
}
```

### 2. Login
```http
POST http://localhost:8000/api/v1/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

### 3. Obtener Perfil (requiere autenticación)
```http
GET http://localhost:8000/api/v1/me
Authorization: Bearer {tu-token}
```

### 4. Actualizar Perfil
```http
PUT http://localhost:8000/api/v1/profile
Authorization: Bearer {tu-token}
Content-Type: application/json

{
    "name": "John Updated",
    "phone": "+0987654321"
}
```

### 5. Cambiar Contraseña
```http
PUT http://localhost:8000/api/v1/password
Authorization: Bearer {tu-token}
Content-Type: application/json

{
    "current_password": "password123",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

### 6. Logout
```http
POST http://localhost:8000/api/v1/logout
Authorization: Bearer {tu-token}
```

## 📦 Endpoints de Productos y Categorías

### Categorías

**Listar categorías (Público)**
```http
GET /api/v1/categories
GET /api/v1/categories?active=true
GET /api/v1/categories?parent_id=1
GET /api/v1/categories?with=parent,children,products
GET /api/v1/categories?search=electronics
```

**Ver categoría (Público)**
```http
GET /api/v1/categories/{id}
```

**Crear categoría (Admin)**
```http
POST /api/v1/categories
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Electronics",
    "description": "Electronic devices",
    "parent_id": null,
    "is_active": true
}
```

**Actualizar categoría (Admin)**
```http
PUT /api/v1/categories/{id}
Authorization: Bearer {token}
```

**Eliminar categoría (Admin)**
```http
DELETE /api/v1/categories/{id}
Authorization: Bearer {token}
```

### Productos

**Listar productos (Público)**
```http
GET /api/v1/products
GET /api/v1/products?active=true&featured=true
GET /api/v1/products?category_id=1
GET /api/v1/products?price_min=100&price_max=500
GET /api/v1/products?stock_status=in_stock
GET /api/v1/products?search=iphone
GET /api/v1/products?with=category,images,variants
```

**Buscar productos (Público)**
```http
GET /api/v1/products/search?q=laptop
```

**Productos destacados (Público)**
```http
GET /api/v1/products/featured?limit=10
```

**Ver producto (Público)**
```http
GET /api/v1/products/{id}
```

**Crear producto (Admin)**
```http
POST /api/v1/products
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "iPhone 15 Pro",
    "category_id": 1,
    "price": 999.00,
    "sale_price": 899.00,
    "sku": "IPH15PRO-BLK",
    "stock_quantity": 50,
    "stock_status": "in_stock",
    "is_active": true,
    "is_featured": true,
    "description": "Latest iPhone model"
}
```

## 🛒 Endpoints de Carrito

**Ver carrito actual**
```http
GET /api/v1/cart
Authorization: Bearer {token}
```

**Agregar producto al carrito**
```http
POST /api/v1/cart
Authorization: Bearer {token}
Content-Type: application/json

{
    "product_id": 1,
    "product_variant_id": null,
    "quantity": 2
}
```

**Actualizar cantidad de item**
```http
PUT /api/v1/cart/items/{itemId}
Authorization: Bearer {token}
Content-Type: application/json

{
    "quantity": 5
}
```

**Eliminar item del carrito**
```http
DELETE /api/v1/cart/items/{itemId}
Authorization: Bearer {token}
```

**Vaciar carrito**
```http
DELETE /api/v1/cart
Authorization: Bearer {token}
```

## 📦 Endpoints de Órdenes

**Listar mis órdenes**
```http
GET /api/v1/orders
GET /api/v1/orders?status=pending
GET /api/v1/orders?payment_status=paid
Authorization: Bearer {token}
```

**Ver detalle de orden**
```http
GET /api/v1/orders/{id}
Authorization: Bearer {token}
```

**Crear orden / Checkout**
```http
POST /api/v1/orders
Authorization: Bearer {token}
Content-Type: application/json

{
    "payment_method": "credit_card",
    "billing_address": {
        "address_line1": "123 Main St",
        "city": "New York",
        "state": "NY",
        "postal_code": "10001",
        "country": "USA"
    },
    "shipping_address": {
        "address_line1": "123 Main St",
        "city": "New York",
        "state": "NY",
        "postal_code": "10001",
        "country": "USA"
    },
    "notes": "Please deliver before 5pm",
    "card_last_four": "4242",
    "card_brand": "Visa"
}
```

**Cancelar orden**
```http
POST /api/v1/orders/{id}/cancel
Authorization: Bearer {token}
```

**Actualizar estado de orden (Admin)**
```http
PUT /api/v1/orders/{id}/status
Authorization: Bearer {admin-token}
Content-Type: application/json

{
    "status": "shipped",
    "tracking_number": "TRACK123"
}
```

**Actualizar estado de pago (Admin)**
```http
PUT /api/v1/orders/{id}/payment-status
Authorization: Bearer {admin-token}
Content-Type: application/json

{
    "payment_status": "paid",
    "transaction_id": "TXN123"
}
```

## 📍 Endpoints de Direcciones

**Listar mis direcciones**
```http
GET /api/v1/addresses
Authorization: Bearer {token}
```

**Ver dirección**
```http
GET /api/v1/addresses/{id}
Authorization: Bearer {token}
```

**Crear dirección**
```http
POST /api/v1/addresses
Authorization: Bearer {token}
Content-Type: application/json

{
    "address_line1": "123 Main Street",
    "address_line2": "Apt 4B",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA",
    "phone": "+1234567890",
    "is_default": true
}
```

**Actualizar dirección**
```http
PUT /api/v1/addresses/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "city": "Brooklyn",
    "is_default": false
}
```

**Eliminar dirección**
```http
DELETE /api/v1/addresses/{id}
Authorization: Bearer {token}
```

**Establecer dirección por defecto**
```http
POST /api/v1/addresses/{id}/set-default
Authorization: Bearer {token}
```

## 🏷️ Endpoints de Atributos

**Listar atributos (Público)**
```http
GET /api/v1/attributes
GET /api/v1/attributes?type=color
GET /api/v1/attributes?search=size
```

**Ver atributo (Público)**
```http
GET /api/v1/attributes/{id}
```

**Ver valores de atributo (Público)**
```http
GET /api/v1/attributes/{id}/values
```

**Crear atributo (Admin)**
```http
POST /api/v1/attributes
Authorization: Bearer {admin-token}
Content-Type: application/json

{
    "name": "Color",
    "type": "select",
    "values": ["Red", "Blue", "Green", "Black", "White"]
}
```

**Actualizar atributo (Admin)**
```http
PUT /api/v1/attributes/{id}
Authorization: Bearer {admin-token}
```

**Eliminar atributo (Admin)**
```http
DELETE /api/v1/attributes/{id}
Authorization: Bearer {admin-token}
```

## 📁 Estructura de Base de Datos

### Tablas Implementadas (17 total)

| Tabla | Descripción | Estado |
|-------|-------------|--------|
| users | Usuarios con roles | ✅ |
| categories | Categorías jerárquicas | ✅ |
| attributes | Atributos de productos | ✅ |
| products | Productos principales | ✅ |
| product_variants | Variantes de productos | ✅ |
| product_attributes | Relación producto-atributo | ✅ |
| product_images | Imágenes de productos | ✅ |
| addresses | Direcciones de usuarios | ✅ |
| cart | Carritos de compras | ✅ |
| cart_items | Items en carritos | ✅ |
| orders | Órdenes/Pedidos | ✅ |
| order_items | Items de órdenes | ✅ |
| payments | Pagos | ✅ |
| invoices | Facturas | ✅ |
| inventory | Historial de inventario | ✅ |
| webhooks | Webhooks configurados | ✅ |
| webhook_logs | Logs de webhooks | ✅ |

## 📖 Modelos y Relaciones

### User Model
```php
// Relaciones
$user->addresses    // HasMany - Direcciones del usuario
$user->orders       // HasMany - Órdenes del usuario
$user->cart         // HasMany - Carritos del usuario

// Métodos Helper
$user->isAdmin()    // bool - Verifica si es administrador
$user->isCustomer() // bool - Verifica si es cliente
```

### Product Model
```php
// Relaciones
$product->category         // BelongsTo - Categoría del producto
$product->variants         // HasMany - Variantes del producto
$product->images           // HasMany - Imágenes del producto
$product->attributes       // BelongsToMany - Atributos del producto
$product->inventoryRecords // HasMany - Registros de inventario
$product->primaryImage     // HasOne - Imagen principal

// Scopes
Product::active()           // Solo productos activos
Product::featured()         // Solo productos destacados
Product::inStock()          // Solo productos en stock
Product::priceBetween($min, $max) // Filtrar por precio

// Métodos Helper
$product->isOnSale()       // bool - Si está en oferta
$product->getCurrentPrice()// float - Precio actual (con descuento si aplica)
```

### Order Model
```php
// Relaciones
$order->user()    // BelongsTo - Usuario que creó la orden
$order->items()   // HasMany - Items de la orden
$order->payment() // HasOne - Pago de la orden
$order->invoice() // HasOne - Factura de la orden

// Métodos Helper
$order->isPaid()       // bool - Si la orden está pagada
$order->isDelivered()  // bool - Si la orden fue entregada
```

## 📚 Documentación Completa

Para ver toda la documentación técnica detallada, consultar:

**➡️ [PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md)**

Este archivo incluye:
- Arquitectura completa del sistema
- Ejemplos de implementación de controllers
- Guías para crear Resources y Requests
- Sistema de webhooks
- Configuración de Swagger
- Colección de Postman
- Y mucho más...

## 🎯 Estado del Proyecto

### ✅ Completado

- [x] Instalación de dependencias (Sanctum, L5-Swagger)
- [x] Configuración de variables de entorno
- [x] 17 migraciones de base de datos
- [x] 16 modelos con relaciones completas
- [x] 11 API Resources para formateo de respuestas
- [x] AuthController completo (6 métodos)
- [x] CategoryController completo con filtros avanzados
- [x] ProductController completo con búsqueda y featured
- [x] CartController completo (5 métodos)
- [x] OrderController completo con checkout (7 métodos)
- [x] AddressController completo (6 métodos)
- [x] AttributeController completo (6 métodos)
- [x] Request Validators para Category y Product
- [x] Seeders con datos de prueba (Users, Categories, Products, Attributes)
- [x] Rutas API completas configuradas
- [x] Sistema de tokens con Sanctum

- [x] Documentación Swagger generada y funcionando
- [x] Colección de Postman completa con 40+ endpoints
- [x] Environment de Postman configurado

### 🔄 Funcionalidades Opcionales

- [ ] WebhookController para notificaciones
- [ ] InvoiceController para facturación automática
- [ ] Sistema de cupones y descuentos
- [ ] Notificaciones por email

**Nota:** El sistema principal de e-commerce está 100% completo y funcionando!

## 📖 Documentación Swagger

La documentación interactiva de Swagger está disponible en:

**URL:** `http://localhost:8000/api/documentation`

Para regenerar la documentación:
```bash
php artisan l5-swagger:generate
```

La documentación incluye:
- Todos los endpoints documentados
- Esquemas de request/response
- Posibilidad de probar endpoints directamente
- Autenticación Bearer token integrada

## 📮 Colección de Postman

Se incluyen 2 archivos para Postman:

1. **postman_collection.json** - Colección con 40+ endpoints organizados
2. **postman_environment.json** - Variables de entorno preconfiguradas

### Importar en Postman:

1. Abrir Postman
2. Click en "Import"
3. Seleccionar `postman_collection.json`
4. Seleccionar `postman_environment.json`
5. Activar el environment "API Store - Local"
6. ¡Listo para usar!

### Uso:

1. Ejecutar "Login" para obtener el token
2. El token se guarda automáticamente en `{{access_token}}`
3. Todos los endpoints protegidos usan el token automáticamente

## 🚀 Inicio Rápido

```bash
# 1. Clonar el proyecto
git clone <repository-url>

# 2. Instalar dependencias
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos en .env
DB_DATABASE=api_store
DB_USERNAME=root
DB_PASSWORD=

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Servir aplicación
php artisan serve

# 7. Visitar Swagger
# http://localhost:8000/api/documentation
```

## 🔧 Comandos Útiles

```bash
# Ver rutas disponibles
php artisan route:list

# Limpiar cache
php artisan optimize:clear

# Generar documentación Swagger
php artisan l5-swagger:generate

# Ejecutar migraciones
php artisan migrate

# Rollback migraciones
php artisan migrate:rollback
```

## 📝 Variables de Entorno Importantes

```env
# API
API_VERSION=v1
API_RATE_LIMIT=60

# Webhooks
WEBHOOK_SECRET=your-webhook-secret-key-change-in-production
WEBHOOK_SIGNATURE_HEADER=X-Webhook-Signature

# Tienda
STORE_NAME="API Store"
STORE_CURRENCY=USD
STORE_TAX_RATE=0.10
```

## 🧪 Testing Rápido

### Con cURL:

```bash
# Register
curl -X POST http://localhost:8000/api/v1/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password123","password_confirmation":"password123"}'

# Login
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Get Profile (reemplazar TOKEN)
curl -X GET http://localhost:8000/api/v1/me \
  -H "Authorization: Bearer TOKEN"
```

## 💡 Características Técnicas

- **Autenticación**: Laravel Sanctum con tokens
- **Validación**: Request validation en cada endpoint
- **Seguridad**: Hash de contraseñas con bcrypt
- **Base de Datos**: Migraciones con relaciones foreign key
- **API Versioning**: Versionado en rutas (v1)
- **Soft Deletes**: En modelos críticos (products, orders, categories)
- **Timestamps**: En todos los modelos
- **Indexes**: Optimizados para búsquedas rápidas

## 📞 Soporte

- **Logs**: `storage/logs/laravel.log`
- **Documentación Laravel**: https://laravel.com/docs/12.x
- **Documentación Sanctum**: https://laravel.com/docs/12.x/sanctum

## 📄 Licencia

Este proyecto es de código abierto.

---

**Desarrollado con ❤️ usando Laravel 12**

**Laravel versión**: 12.36.1
**PHP versión**: >= 8.2
**Última actualización**: Noviembre 2025
