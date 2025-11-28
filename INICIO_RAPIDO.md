# 🚀 Inicio Rápido - API Store

## ✅ Estado del Proyecto

El proyecto **está completamente configurado y funcionando** en local.

---

## 📍 Ubicación y Servidor

- **Directorio**: `C:\laragon\www\api-store`
- **Servidor**: `http://localhost:8000` ✅ **En ejecución**
- **Prefijo API**: `/api/v1`

---

## 🎯 Primeros Pasos con Postman

### 1. Abrir Postman

### 2. Crear Variable de Entorno

1. Clic en el ⚙️ (icono de engranaje) arriba a la derecha
2. Click en **"Add"**
3. Nombre: `API Store Local`
4. Añadir variable:
   - **Variable**: `base_url`
   - **Initial Value**: `http://localhost:8000`

### 3. Seleccionar el Environment

En el dropdown de la esquina superior derecha, seleccionar **"API Store Local"**.

---

## 🔐 Login Rápido (Copia y Pega)

### Login como Admin

```
POST http://localhost:8000/api/v1/login
Content-Type: application/json

{
    "email": "admin@apistore.com",
    "password": "admin123"
}
```

**Respuesta**: Guarda el `access_token` para usarlo en otros requests.

### Login como Cliente

```
POST http://localhost:8000/api/v1/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

---

## 🧪 Pruebas Rápidas

### 1. Ver Categorías (No requiere autenticación)

```
GET http://localhost:8000/api/v1/categories
```

### 2. Ver Productos (No requiere autenticación)

```
GET http://localhost:8000/api/v1/products
```

### 3. Buscar Productos

```
GET http://localhost:8000/api/v1/products/search?q=iPhone
```

### 4. Ver Producto Específico

```
GET http://localhost:8000/api/v1/products/1
```

### 5. Ver Mi Perfil (Requiere token)

```
GET http://localhost:8000/api/v1/me
Authorization: Bearer TU_TOKEN_AQUI
```

---

## 📚 Documentación Completa

Para ver todos los endpoints, ejemplos de pruebas, scripts de automatización y más, consulta:

**📖 [GUIA_POSTMAN.md](GUIA_POSTMAN.md)**

---

## 👥 Usuarios de Prueba

| Email | Contraseña | Rol |
|-------|-----------|-----|
| admin@apistore.com | admin123 | Admin |
| john@example.com | password123 | Cliente |
| jane@example.com | password123 | Cliente |
| bob@example.com | password123 | Cliente |

---

## 🛍️ Datos de Prueba Disponibles

### Categorías
- Electronics
  - Smartphones
  - Laptops
  - Tablets
  - Headphones
- Clothing
  - Men's Clothing
  - Women's Clothing
  - Kids' Clothing
- Y más...

### Productos de Ejemplo
- iPhone 15 Pro ($999)
- MacBook Pro 16" ($2,299 en oferta)
- Samsung Galaxy S24 ($749 en oferta)
- Sony WH-1000XM5 Headphones ($349 en oferta)
- AirPods Pro (2nd Gen) ($249)
- Y más productos...

---

## 🔧 Comandos Útiles

### Ver estado del servidor
El servidor Laravel está corriendo en segundo plano en el puerto 8000.

### Detener el servidor
Si necesitas detener el servidor, presiona `Ctrl+C` en la terminal donde se inició.

### Reiniciar el servidor
```bash
php artisan serve --port=8000
```

### Ver rutas disponibles
```bash
php artisan route:list
```

### Limpiar caché
```bash
php artisan optimize:clear
```

---

## ✅ Verificación Rápida

Ejecuta estos requests en orden para verificar que todo funciona:

1. ✅ **GET** `/api/v1/categories` → Debe devolver lista de categorías
2. ✅ **GET** `/api/v1/products` → Debe devolver lista de productos
3. ✅ **POST** `/api/v1/login` → Debe devolver token
4. ✅ **GET** `/api/v1/me` → Debe devolver tu perfil

---

## 🎉 ¡Listo!

Tu API está **completamente funcional** y lista para probar con Postman.

**Siguiente paso**: Abre `GUIA_POSTMAN.md` para ver todos los ejemplos de endpoints, tests automatizados y flujos de prueba.

---

## 📞 Problemas Comunes

### El servidor no responde
```bash
# Verifica que esté corriendo
php artisan serve --port=8000
```

### Error de conexión a base de datos
Verifica tu archivo `.env` y que MySQL/Laragon esté corriendo.

### Token no válido
Los tokens se revocan en cada login. Haz un nuevo login para obtener un token fresco.

---

**¡Disfruta probando tu API!** 🚀

