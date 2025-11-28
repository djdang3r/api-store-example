# 📋 Ejemplos Listos para Copiar en Postman

## 🔐 Autenticación

### 1️⃣ Login como Admin

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/login`  
**Headers**:
```
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "email": "admin@apistore.com",
    "password": "admin123"
}
```

---

### 2️⃣ Login como Cliente

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/login`  
**Headers**:
```
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

---

### 3️⃣ Registrar Nuevo Usuario

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/register`  
**Headers**:
```
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "name": "Nuevo Usuario",
    "email": "nuevo@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

---

### 4️⃣ Ver Mi Perfil (Reemplazar TU_TOKEN)

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/me`  
**Headers**:
```
Authorization: Bearer TU_TOKEN_AQUI
```

---

## 📦 Productos (Público - No Requiere Token)

### 1️⃣ Ver Todos los Productos

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products`

---

### 2️⃣ Ver Productos Destacados

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products/featured`

---

### 3️⃣ Buscar Productos

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products/search?q=iPhone`

---

### 4️⃣ Ver Detalle de Producto

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products/1`

**Otros IDs de productos disponibles**: 2, 3, 4, 5, 6, 7, 8, 9, 10

---

### 5️⃣ Filtrar Productos por Precio

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products?price_min=0&price_max=500`

---

### 6️⃣ Filtrar Productos por Categoría

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products?category_id=2`

---

### 7️⃣ Ver Productos con Todas las Relaciones

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/products?with=category,variants,images,attributes`

---

## 📂 Categorías (Público - No Requiere Token)

### 1️⃣ Ver Todas las Categorías

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/categories`

---

### 2️⃣ Ver Solo Categorías Raíz

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/categories?parent_id=null`

---

### 3️⃣ Ver Categorías con Hijos

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/categories?with=children`

---

### 4️⃣ Buscar Categorías

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/categories?search=electronics`

---

### 5️⃣ Ver Detalle de Categoría

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/categories/1`

---

## 👨‍💼 Endpoints de Admin (Requiere Token de Admin)

### 1️⃣ Crear Categoría

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/categories`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "name": "Categoría Nueva",
    "slug": "categoria-nueva",
    "description": "Descripción aquí",
    "parent_id": null,
    "is_active": true,
    "sort_order": 10
}
```

---

### 2️⃣ Actualizar Categoría

**Method**: `PUT`  
**URL**: `http://localhost:8000/api/v1/categories/1`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "name": "Categoría Actualizada",
    "description": "Nueva descripción"
}
```

---

### 3️⃣ Eliminar Categoría

**Method**: `DELETE`  
**URL**: `http://localhost:8000/api/v1/categories/1`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
```

---

### 4️⃣ Crear Producto

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/products`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body** (JSON):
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

### 5️⃣ Actualizar Producto

**Method**: `PUT`  
**URL**: `http://localhost:8000/api/v1/products/1`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "name": "Producto Actualizado",
    "price": 149.99
}
```

---

### 6️⃣ Eliminar Producto

**Method**: `DELETE`  
**URL**: `http://localhost:8000/api/v1/products/1`  
**Headers**:
```
Authorization: Bearer {{admin_token}}
```

---

## 🔐 Gestión de Perfil (Requiere Token)

### 1️⃣ Actualizar Perfil

**Method**: `PUT`  
**URL**: `http://localhost:8000/api/v1/profile`  
**Headers**:
```
Authorization: Bearer {{token}}
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "name": "Nombre Actualizado",
    "phone": "+9876543210"
}
```

---

### 2️⃣ Cambiar Contraseña

**Method**: `PUT`  
**URL**: `http://localhost:8000/api/v1/password`  
**Headers**:
```
Authorization: Bearer {{token}}
Content-Type: application/json
```

**Body** (JSON):
```json
{
    "current_password": "password123",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

---

### 3️⃣ Logout

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/logout`  
**Headers**:
```
Authorization: Bearer {{token}}
```

---

## ⚠️ Pruebas de Errores

### 1️⃣ Login con Credenciales Incorrectas

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/login`  
**Body**:
```json
{
    "email": "admin@apistore.com",
    "password": "contraseña_incorrecta"
}
```

**Resultado esperado**: Error 422

---

### 2️⃣ Acceso Sin Token

**Method**: `GET`  
**URL**: `http://localhost:8000/api/v1/me`

**Resultado esperado**: Error 401

---

### 3️⃣ Crear Categoría Sin Ser Admin

**Method**: `POST`  
**URL**: `http://localhost:8000/api/v1/categories`  
**Headers**:
```
Authorization: Bearer {{token}}
```
(usando token de cliente, no de admin)

**Resultado esperado**: Error 401 o 403

---

## 📝 Notas

- **{{token}}**: Token del usuario cliente (john@example.com, etc)
- **{{admin_token}}**: Token del usuario admin (admin@apistore.com)
- Reemplazar `TU_TOKEN_AQUI` con un token real
- Todos los endpoints devuelven JSON
- Los endpoints públicos no requieren autenticación
- Los endpoints protegidos requieren header `Authorization: Bearer TOKEN`

---

## 🎯 Orden Recomendado de Pruebas

### Sesión 1: Endpoints Públicos
1. Ver categorías
2. Ver productos
3. Buscar productos
4. Ver producto específico
5. Ver productos destacados

### Sesión 2: Autenticación
1. Registrar usuario
2. Login
3. Ver perfil
4. Actualizar perfil
5. Logout

### Sesión 3: Administrador
1. Login como admin
2. Crear categoría
3. Crear producto
4. Actualizar producto
5. Eliminar producto

### Sesión 4: Errores
1. Login incorrecto
2. Acceso sin token
3. Operaciones no permitidas

---

**¡Copiar y pegar estos ejemplos en Postman para empezar!** 🚀

