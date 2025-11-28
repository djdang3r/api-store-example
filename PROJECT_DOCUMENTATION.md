# API Store - Documentación Completa del Proyecto

## 📋 Resumen del Proyecto

Sistema completo de API REST para tienda en línea construido con Laravel 12. Incluye autenticación con Sanctum, gestión completa de productos, carrito de compras, órdenes, pagos, facturación, webhooks, y gestión de inventario.

---

## ✅ Lo Implementado Hasta Ahora

### 1. Base de Datos y Migraciones

**17 Tablas Creadas:**

1. **users** - Usuarios con roles (customer/admin)
2. **categories** - Categorías con jerarquía (parent/child)
3. **attributes** - Atributos de productos (color, tamaño, etc)
4. **products** - Productos principales
5. **product_variants** - Variantes de productos
6. **product_attributes** - Tabla pivote producto-atributo
7. **product_images** - Imágenes de productos
8. **addresses** - Direcciones de usuarios
9. **cart** - Carritos de compras
10. **cart_items** - Items en carritos
11. **orders** - Órdenes/Pedidos
12. **order_items** - Items de órdenes
13. **payments** - Pagos
14. **invoices** - Facturas
15. **inventory** - Historial de inventario
16. **webhooks** - Configuración de webhooks
17. **webhook_logs** - Logs de webhooks

**Características de las migraciones:**
- Relaciones con claves foráneas
- Índices para optimización de búsquedas
- Soft deletes donde aplica
- Campos JSON para datos flexibles
- Soporte multimoneda

### 2. Modelos Eloquent

**16 Modelos Completos con:**
- Relaciones (HasMany, BelongsTo, BelongsToMany)
- Fillable arrays completos
- Casts para tipos de datos
- Scopes para consultas comunes
- Métodos helper (isOnSale(), getCurrentPrice(), etc)

### 3. Autenticación con Laravel Sanctum

**AuthController completo con:**
- `register()` - Registro de usuarios
- `login()` - Login con generación de token
- `logout()` - Revocación de token
- `me()` - Obtener perfil del usuario
- `updateProfile()` - Actualizar perfil
- `updatePassword()` - Cambiar contraseña

**Rutas configuradas:**
```
POST /api/v1/register
POST /api/v1/login
POST /api/v1/logout (protected)
GET /api/v1/me (protected)
PUT /api/v1/profile (protected)
PUT /api/v1/password (protected)
```

---

## 📁 Estructura de Modelos

### Modelo: User
```php
// Relaciones
- addresses() : HasMany
- orders() : HasMany
- cart() : HasMany

// Métodos Helper
- isAdmin() : bool
- isCustomer() : bool
```

### Modelo: Category
```php
// Relaciones
- parent() : BelongsTo
- children() : HasMany
- products() : HasMany

// Scopes
- scopeActive($query)
- scopeRoot($query)
```

### Modelo: Product
```php
// Relaciones
- category() : BelongsTo
- variants() : HasMany
- images() : HasMany
- attributes() : BelongsToMany
- inventoryRecords() : HasMany
- primaryImage() : HasOne

// Scopes
- scopeActive($query)
- scopeFeatured($query)
- scopeInStock($query)
- scopePriceBetween($query, $min, $max)

// Métodos Helper
- isOnSale() : bool
- getCurrentPrice() : float
```

### Modelo: Order
```php
// Relaciones
- user() : BelongsTo
- items() : HasMany
- payment() : HasOne
- invoice() : HasOne

// Scopes
- scopeStatus($query, $status)
- scopePaid($query)

// Métodos Helper
- isPaid() : bool
- isDelivered() : bool
```

### Modelo: Cart
```php
// Relaciones
- user() : BelongsTo
- items() : HasMany

// Atributos Computados
- getTotalAttribute() : float
- getTotalItemsAttribute() : int

// Métodos
- clear() : void
```

---

## 🔑 Variables de Entorno Configuradas

```env
# API Configuration
API_VERSION=v1
API_RATE_LIMIT=60

# Webhook Configuration
WEBHOOK_SECRET=your-webhook-secret-key-change-in-production
WEBHOOK_SIGNATURE_HEADER=X-Webhook-Signature

# Payment Gateway Configuration
STRIPE_KEY=
STRIPE_SECRET=

# Store Configuration
STORE_NAME="API Store"
STORE_CURRENCY=USD
STORE_TAX_RATE=0.10
```

---

## 🚀 Próximos Pasos para Completar el Proyecto

### 1. Crear Seeders

```bash
php artisan make:seeder CategorySeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder AttributeSeeder
```

### 2. Crear Controllers

Para cada recurso, crear controllers en `app/Http/Controllers/Api/`:
- CategoryController
- ProductController
- AttributeController
- CartController
- OrderController
- PaymentController
- InvoiceController
- WebhookController
- InventoryController

### 3. Crear Request Validators

```bash
php artisan make:request StoreCategoryRequest
php artisan make:request UpdateCategoryRequest
php artisan make:request StoreProductRequest
# ... etc
```

### 4. Crear API Resources

```bash
php artisan make:resource CategoryResource
php artisan make:resource ProductResource
php artisan make:resource OrderResource
# ... etc
```

### 5. Middleware para Admin

Crear middleware para proteger rutas de administrador:

```bash
php artisan make:middleware EnsureUserIsAdmin
```

---

## 📖 Ejemplo: Implementación Completa de CategoryController

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        // Filtros
        if ($request->has('active')) {
            $query->active();
        }

        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Búsqueda
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Ordenamiento
        $query->orderBy($request->get('sort', 'sort_order'), $request->get('direction', 'asc'));

        $categories = $query->with(['parent', 'children'])->paginate(15);

        return CategoryResource::collection($categories);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return new CategoryResource($category);
    }

    public function show(Category $category)
    {
        $category->load(['parent', 'children', 'products']);

        return new CategoryResource($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return new CategoryResource($category);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
```

---

## 📖 Ejemplo: CategoryResource

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => $this->image,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'parent' => new CategoryResource($this->whenLoaded('parent')),
            'children' => CategoryResource::collection($this->whenLoaded('children')),
            'products_count' => $this->when(isset($this->products_count), $this->products_count),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
```

---

## 📖 Ejemplo: StoreCategoryRequest

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'parent_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ];
    }
}
```

---

## 🔍 Sistema de Búsqueda y Filtrado

### Ejemplo para ProductController:

```php
public function index(Request $request)
{
    $query = Product::with(['category', 'variants', 'images']);

    // Filtros básicos
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('is_featured')) {
        $query->where('is_featured', true);
    }

    // Filtro de precio
    if ($request->filled('min_price') && $request->filled('max_price')) {
        $query->priceBetween($request->min_price, $request->max_price);
    }

    // Búsqueda
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('description', 'like', '%' . $request->search . '%')
              ->orWhere('sku', 'like', '%' . $request->search . '%');
        });
    }

    // Filtro de stock
    if ($request->filled('in_stock')) {
        $query->inStock();
    }

    // Ordenamiento
    $sort = $request->get('sort', 'created_at');
    $direction = $request->get('direction', 'desc');
    $query->orderBy($sort, $direction);

    return ProductResource::collection($query->paginate(20));
}
```

---

## 🔐 Sistema de Webhooks

### Implementación de WebhookService:

```php
<?php

namespace App\Services;

use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\Http;

class WebhookService
{
    public function dispatch(string $event, array $payload)
    {
        $webhooks = Webhook::active()->forEvent($event)->get();

        foreach ($webhooks as $webhook) {
            $this->sendWebhook($webhook, $event, $payload);
        }
    }

    protected function sendWebhook(Webhook $webhook, string $event, array $payload)
    {
        $signature = $this->generateSignature($payload, $webhook->secret);

        $log = WebhookLog::create([
            'webhook_id' => $webhook->id,
            'event' => $event,
            'payload' => $payload,
            'status' => 'pending',
            'attempt' => 1,
        ]);

        try {
            $response = Http::timeout($webhook->timeout)
                ->withHeaders(array_merge(
                    $webhook->headers ?? [],
                    [config('app.webhook_signature_header') => $signature]
                ))
                ->post($webhook->url, $payload);

            $log->update([
                'status' => $response->successful() ? 'success' : 'failed',
                'http_status' => $response->status(),
                'response' => $response->body(),
                'sent_at' => now(),
            ]);

            $webhook->update(['last_triggered_at' => now()]);

        } catch (\Exception $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    protected function generateSignature(array $payload, string $secret): string
    {
        return hash_hmac('sha256', json_encode($payload), $secret);
    }

    public function verifySignature(string $signature, array $payload, string $secret): bool
    {
        return hash_equals($signature, $this->generateSignature($payload, $secret));
    }
}
```

---

## 📝 Configuración Básica de Swagger

### En app/Http/Controllers/Controller.php agregar:

```php
/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Store Documentation",
 *     description="Complete e-commerce REST API",
 *     @OA\Contact(
 *         email="admin@api-store.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
```

### Generar documentación:

```bash
php artisan l5-swagger:generate
```

---

## 📮 Colección de Postman

### Endpoints de Autenticación

**1. Register**
```
POST {{base_url}}/api/v1/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

**2. Login**
```
POST {{base_url}}/api/v1/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

**3. Get Profile**
```
GET {{base_url}}/api/v1/me
Authorization: Bearer {{token}}
```

**4. Logout**
```
POST {{base_url}}/api/v1/logout
Authorization: Bearer {{token}}
```

---

## 🗂️ Estructura del Proyecto

```
api-store/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── AuthController.php
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductVariant.php
│   │   ├── Order.php
│   │   ├── Cart.php
│   │   ├── Payment.php
│   │   └── ... (16 modelos en total)
│   └── Services/
├── database/
│   ├── migrations/
│   │   └── ... (17 migraciones)
│   └── seeders/
├── routes/
│   └── api.php
└── config/
    ├── sanctum.php
    └── l5-swagger.php
```

---

## 🎯 Comandos Útiles

```bash
# Ejecutar migraciones
php artisan migrate:fresh

# Ejecutar seeders
php artisan db:seed

# Generar documentación Swagger
php artisan l5-swagger:generate

# Crear un controller
php artisan make:controller Api/CategoryController --api

# Crear un modelo con migración
php artisan make:model Category -m

# Crear un resource
php artisan make:resource CategoryResource

# Crear un request
php artisan make:request StoreCategoryRequest

# Limpiar cache
php artisan optimize:clear
```

---

## 🔧 Testing con Postman

1. Importar variables de entorno:
   - `base_url`: http://localhost:8000
   - `token`: Se actualizará automáticamente tras login

2. Orden de testing:
   1. Register → Guarda el token
   2. Login → Actualiza el token
   3. Get Profile → Verifica autenticación
   4. Otros endpoints

---

## 📊 Estado del Proyecto

### Completado ✅
- [x] Migraciones (17 tablas)
- [x] Modelos con relaciones (16 modelos)
- [x] Autenticación con Sanctum
- [x] AuthController completo
- [x] Rutas API básicas
- [x] Configuración de variables de entorno

### Pendiente 🔄
- [ ] Seeders completos
- [ ] Controllers para todos los recursos
- [ ] API Resources
- [ ] Request Validators
- [ ] Middleware de admin
- [ ] Sistema de búsqueda avanzada
- [ ] Implementación de webhooks
- [ ] Documentación Swagger completa
- [ ] Colección de Postman completa
- [ ] Tests automatizados

---

## 📝 Notas Importantes

1. **Seguridad**: Cambiar `WEBHOOK_SECRET` en producción
2. **Tokens**: Los tokens de Sanctum no expiran por defecto
3. **Rate Limiting**: Configurado en 60 peticiones/minuto
4. **CORS**: Configurar según necesidades
5. **Pagination**: Default 15 items por página

---

## 🤝 Contribución

Para agregar nuevas funcionalidades, seguir el patrón establecido:

1. Crear migración
2. Crear modelo con relaciones
3. Crear controller con CRUD
4. Crear Resource para formatear respuesta
5. Crear Requests para validación
6. Agregar rutas en api.php
7. Documentar en Swagger
8. Agregar a colección Postman

---

## 📞 Soporte

Para dudas o problemas, revisar:
- Logs: `storage/logs/laravel.log`
- Documentación de Laravel: https://laravel.com/docs
- Documentación de Sanctum: https://laravel.com/docs/sanctum

---

**Fecha de Creación**: Noviembre 2025
**Versión de Laravel**: 12.36.1
**Versión de PHP**: >= 8.2
