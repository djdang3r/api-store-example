# 🚀 Guía de Pruebas API con Postman - API Store

## 📋 Información del Proyecto

- **URL Base**: `http://localhost:8000`
- **Prefijo API**: `/api/v1`
- **Autenticación**: Bearer Token (Laravel Sanctum)

---

## 🔧 Configuración Inicial en Postman

### 1. Crear Variable de Entorno

1. Clic en el ícono de engranaje ⚙️ arriba a la derecha
2. Click en "Add" para crear un nuevo environment
3. Nombre: `API Store Local`
4. Añadir las siguientes variables:

| Variable | Valor Inicial |
|----------|--------------|
| `base_url` | `http://localhost:8000` |
| `token` | (dejar vacío) |
| `admin_token` | (dejar vacío) |

### 2. Seleccionar el Environment

En el dropdown de la esquina superior derecha, seleccionar "API Store Local".

---

## 👥 Usuarios de Prueba Disponibles

| Rol | Email | Contraseña | Descripción |
|-----|-------|------------|-------------|
| Admin | `admin@apistore.com` | `admin123` | Administrador del sistema |
| Customer | `john@example.com` | `password123` | Cliente activo 1 |
| Customer | `jane@example.com` | `password123` | Cliente activo 2 |
| Customer | `bob@example.com` | `password123` | Cliente activo 3 |
| Inactive | `inactive@example.com` | `password123` | Usuario desactivado |

---

## 🔐 Autenticación

### 1. Login de Admin

**Request:**
```
POST {{base_url}}/api/v1/login
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "email": "admin@apistore.com",
    "password": "admin123"
}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Login successful",
    "user": {...},
    "access_token": "1|xxxxx...",
    "token_type": "Bearer"
}
```

**En Postman:**
1. Copiar el valor de `access_token` de la respuesta
2. Ir al environment "API Store Local"
3. Pegar el token en la variable `admin_token`
4. Guardar

**Prueba Automatizada (Tests en Postman):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has access token", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('access_token');
    
    // Guardar automáticamente el token
    pm.environment.set("admin_token", jsonData.access_token);
});

pm.test("User is admin", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.user.role).to.eql('admin');
});
```

---

### 2. Login de Cliente

**Request:**
```
POST {{base_url}}/api/v1/login
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has access token", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('access_token');
    
    // Guardar el token del cliente
    pm.environment.set("token", jsonData.access_token);
});

pm.test("User is customer", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.user.role).to.eql('customer');
});
```

---

### 3. Registro de Nuevo Usuario

**Request:**
```
POST {{base_url}}/api/v1/register
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "Nuevo Usuario",
    "email": "nuevo@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

**Respuesta Exitosa (201):**
```json
{
    "message": "User registered successfully",
    "user": {...},
    "access_token": "1|xxxxx...",
    "token_type": "Bearer"
}
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 201", function () {
    pm.response.to.have.status(201);
});

pm.test("User created successfully", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.message).to.eql('User registered successfully');
    pm.expect(jsonData.user).to.be.an('object');
});
```

---

### 4. Obtener Perfil (Requiere Autenticación)

**Request:**
```
GET {{base_url}}/api/v1/me
Authorization: Bearer {{token}}
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has user data", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('id');
    pm.expect(jsonData).to.have.property('name');
    pm.expect(jsonData).to.have.property('email');
});
```

---

### 5. Actualizar Perfil

**Request:**
```
PUT {{base_url}}/api/v1/profile
Authorization: Bearer {{token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "John Actualizado",
    "phone": "+9876543210"
}
```

---

### 6. Cambiar Contraseña

**Request:**
```
PUT {{base_url}}/api/v1/password
Authorization: Bearer {{token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "current_password": "password123",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

---

### 7. Logout

**Request:**
```
POST {{base_url}}/api/v1/logout
Authorization: Bearer {{token}}
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Logged out successfully", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.message).to.eql('Logged out successfully');
});
```

---

## 📦 Categorías (Endpoints Públicos)

### 1. Listar Todas las Categorías

**Request:**
```
GET {{base_url}}/api/v1/categories
```

**Parámetros Opcionales:**
- `page`: Número de página (default: 1)
- `per_page`: Items por página (default: 15, usar "all" para todas)
- `active`: Filtrar por activos (true/false)
- `parent_id`: Filtrar por padre ("null" para raíz)
- `search`: Búsqueda por nombre
- `with`: Relaciones a incluir (parent, children, products)
- `with_count`: Incluir conteos (true/false)
- `sort_by`: Campo de ordenamiento (default: sort_order)
- `sort_order`: Orden (asc/desc)

**Ejemplos:**

Obtener primeras 15 categorías:
```
GET {{base_url}}/api/v1/categories
```

Obtener solo categorías raíz con sus hijos:
```
GET {{base_url}}/api/v1/categories?parent_id=null&with=children
```

Buscar categorías:
```
GET {{base_url}}/api/v1/categories?search=electronics
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has data array", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('data');
    pm.expect(jsonData.data).to.be.an('array');
});

pm.test("Categories have required fields", function () {
    var jsonData = pm.response.json();
    if (jsonData.data.length > 0) {
        pm.expect(jsonData.data[0]).to.have.property('id');
        pm.expect(jsonData.data[0]).to.have.property('name');
        pm.expect(jsonData.data[0]).to.have.property('slug');
    }
});
```

---

### 2. Ver Detalle de Categoría

**Request:**
```
GET {{base_url}}/api/v1/categories/1
```

**Respuesta Exitosa (200):**
```json
{
    "data": {
        "id": 1,
        "name": "Electronics",
        "slug": "electronics",
        "description": "Electronic devices and accessories",
        ...
    }
}
```

---

## 🛍️ Productos (Endpoints Públicos)

### 1. Listar Productos

**Request:**
```
GET {{base_url}}/api/v1/products
```

**Parámetros Opcionales:**
- `page`: Número de página
- `per_page`: Items por página
- `active`: Filtrar activos (true/false)
- `featured`: Solo destacados (true/false)
- `category_id`: Filtrar por categoría
- `stock_status`: Filtrar por estado (in_stock, out_of_stock, low_stock)
- `in_stock`: Solo con stock (true)
- `price_min`: Precio mínimo
- `price_max`: Precio máximo
- `search`: Búsqueda por nombre, SKU o descripción
- `with`: Relaciones (category, variants, images, primaryImage, attributes)
- `with_count`: Incluir conteos (true)
- `sort_by`: Campo ordenamiento (price, created_at, name, etc)
- `sort_order`: Orden (asc/desc)

**Ejemplos:**

Ver todos los productos:
```
GET {{base_url}}/api/v1/products
```

Ver solo productos destacados:
```
GET {{base_url}}/api/v1/products?featured=true
```

Buscar productos:
```
GET {{base_url}}/api/v1/products?search=iPhone
```

Filtrar por precio:
```
GET {{base_url}}/api/v1/products?price_min=0&price_max=1000
```

Filtrar por categoría:
```
GET {{base_url}}/api/v1/products?category_id=2
```

Productos con todas las relaciones:
```
GET {{base_url}}/api/v1/products?with=category,variants,images,attributes
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has data array", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('data');
    pm.expect(jsonData.data).to.be.an('array');
});

pm.test("Products have required fields", function () {
    var jsonData = pm.response.json();
    if (jsonData.data.length > 0) {
        pm.expect(jsonData.data[0]).to.have.property('id');
        pm.expect(jsonData.data[0]).to.have.property('name');
        pm.expect(jsonData.data[0]).to.have.property('price');
        pm.expect(jsonData.data[0]).to.have.property('sku');
    }
});
```

---

### 2. Buscar Productos

**Request:**
```
GET {{base_url}}/api/v1/products/search
```

**Parámetros:**
- `q`: Query de búsqueda (requerido)

**Ejemplo:**
```
GET {{base_url}}/api/v1/products/search?q=iPhone
```

---

### 3. Productos Destacados

**Request:**
```
GET {{base_url}}/api/v1/products/featured
```

---

### 4. Ver Detalle de Producto

**Request:**
```
GET {{base_url}}/api/v1/products/1
```

**Ejemplo con relaciones:**
```
GET {{base_url}}/api/v1/products/1?with=category,variants,images,attributes
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Product has all details", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.data).to.have.property('name');
    pm.expect(jsonData.data).to.have.property('description');
    pm.expect(jsonData.data).to.have.property('price');
    pm.expect(jsonData.data).to.have.property('stock_quantity');
});
```

---

## 👨‍💼 Endpoints de Administrador

### Crear Categoría (Requiere Autenticación Admin)

**Request:**
```
POST {{base_url}}/api/v1/categories
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "Nueva Categoría",
    "slug": "nueva-categoria",
    "description": "Descripción de la categoría",
    "parent_id": null,
    "is_active": true,
    "sort_order": 10
}
```

**Prueba Automatizada (Tests):**
```javascript
pm.test("Status code is 201", function () {
    pm.response.to.have.status(201);
});

pm.test("Category created with correct data", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.data.name).to.eql('Nueva Categoría');
});
```

---

### Actualizar Categoría

**Request:**
```
PUT {{base_url}}/api/v1/categories/1
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "Categoría Actualizada",
    "description": "Nueva descripción"
}
```

---

### Eliminar Categoría

**Request:**
```
DELETE {{base_url}}/api/v1/categories/1
Authorization: Bearer {{admin_token}}
```

---

### Crear Producto

**Request:**
```
POST {{base_url}}/api/v1/products
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "Producto de Prueba",
    "slug": "producto-de-prueba",
    "description": "Descripción del producto",
    "price": 99.99,
    "sale_price": 79.99,
    "sku": "TEST-001",
    "barcode": "123456789012",
    "stock_quantity": 100,
    "stock_status": "in_stock",
    "category_id": 2,
    "weight": 100,
    "is_featured": false,
    "is_active": true
}
```

---

### Actualizar Producto

**Request:**
```
PUT {{base_url}}/api/v1/products/1
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body (JSON):**
```json
{
    "name": "Producto Actualizado",
    "price": 149.99
}
```

---

### Eliminar Producto

**Request:**
```
DELETE {{base_url}}/api/v1/products/1
Authorization: Bearer {{admin_token}}
```

---

## ⚠️ Pruebas de Errores

### 1. Login con Credenciales Incorrectas

**Request:**
```
POST {{base_url}}/api/v1/login
```

**Body:**
```json
{
    "email": "admin@apistore.com",
    "password": "contraseña_incorrecta"
}
```

**Respuesta Esperada (422):**
```json
{
    "message": "The provided credentials are incorrect.",
    "errors": {
        "email": ["The provided credentials are incorrect."]
    }
}
```

---

### 2. Acceso sin Token

**Request:**
```
GET {{base_url}}/api/v1/me
```

**Respuesta Esperada (401):**
```json
{
    "message": "Unauthenticated."
}
```

---

### 3. Crear Categoría sin Permisos

**Request (con token de cliente):**
```
POST {{base_url}}/api/v1/categories
Authorization: Bearer {{token}}
```

**Body:**
```json
{
    "name": "Sin Permisos"
}
```

**Respuesta Esperada:** 
- 401 si no hay token
- 403 si el usuario no es admin
- 422 si falta validación

---

## 📊 Colección Completa de Postman

Para importar la colección completa, puedes crear un archivo JSON con todos estos endpoints y configuraciones.

---

## 🎯 Flujo de Prueba Recomendado

### 1. Flujo Básico (Usuario Cliente)
1. ✅ Login → Guardar token
2. ✅ Ver perfil
3. ✅ Listar categorías
4. ✅ Listar productos
5. ✅ Buscar productos
6. ✅ Ver detalle de producto
7. ✅ Actualizar perfil
8. ✅ Logout

### 2. Flujo Administrativo
1. ✅ Login de admin → Guardar admin_token
2. ✅ Ver perfil
3. ✅ Listar productos
4. ✅ Crear categoría
5. ✅ Crear producto
6. ✅ Actualizar producto
6. ✅ Eliminar producto

### 3. Flujo de Errores
1. ✅ Login con credenciales incorrectas
2. ✅ Acceso sin token
3. ✅ Operaciones no permitidas para cliente
4. ✅ Validaciones faltantes

---

## 📝 Notas Importantes

- **Tokens**: Los tokens se generan en cada login y se revocan en logout
- **Paginación**: Los endpoints de listado usan paginación Laravel (15 items por defecto)
- **Relaciones**: Usa el parámetro `with` para incluir datos relacionados
- **Filtros**: Combina múltiples filtros en un solo request
- **Testing**: Usa scripts de test en Postman para automatizar validaciones

---

## 🔗 URLs Rápidas

```
# Autenticación
POST http://localhost:8000/api/v1/register
POST http://localhost:8000/api/v1/login
GET  http://localhost:8000/api/v1/me
PUT  http://localhost:8000/api/v1/profile
POST http://localhost:8000/api/v1/logout

# Categorías (Público)
GET http://localhost:8000/api/v1/categories
GET http://localhost:8000/api/v1/categories/1

# Productos (Público)
GET http://localhost:8000/api/v1/products
GET http://localhost:8000/api/v1/products/search?q=iPhone
GET http://localhost:8000/api/v1/products/featured
GET http://localhost:8000/api/v1/products/1

# Admin - Categorías
POST   http://localhost:8000/api/v1/categories
PUT    http://localhost:8000/api/v1/categories/1
DELETE http://localhost:8000/api/v1/categories/1

# Admin - Productos
POST   http://localhost:8000/api/v1/products
PUT    http://localhost:8000/api/v1/products/1
DELETE http://localhost:8000/api/v1/products/1
```

---

**¡Listo para probar tu API con Postman!** 🚀

