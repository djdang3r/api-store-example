<?php

namespace App\Http\Controllers\Api;

/**
 * @OA\Post(
 *     path="/v1/register",
 *     summary="Registrar nuevo usuario",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","email","password","password_confirmation"},
 *             @OA\Property(property="name", type="string", example="John Doe"),
 *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123"),
 *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
 *             @OA\Property(property="phone", type="string", example="+1234567890")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Usuario registrado exitosamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="User registered successfully"),
 *             @OA\Property(property="user", type="object"),
 *             @OA\Property(property="access_token", type="string"),
 *             @OA\Property(property="token_type", type="string", example="Bearer")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/login",
 *     summary="Iniciar sesión",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email", example="admin@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Login exitoso",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Login successful"),
 *             @OA\Property(property="user", type="object"),
 *             @OA\Property(property="access_token", type="string"),
 *             @OA\Property(property="token_type", type="string", example="Bearer")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/logout",
 *     summary="Cerrar sesión",
 *     tags={"Authentication"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="Logout exitoso"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/me",
 *     summary="Obtener información del usuario autenticado",
 *     tags={"Authentication"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="Información del usuario"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/categories",
 *     summary="Listar categorías",
 *     tags={"Categories"},
 *     @OA\Parameter(
 *         name="active",
 *         in="query",
 *         description="Filtrar por estado activo",
 *         @OA\Schema(type="boolean")
 *     ),
 *     @OA\Parameter(
 *         name="parent_id",
 *         in="query",
 *         description="Filtrar por categoría padre",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="search",
 *         in="query",
 *         description="Buscar por nombre",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de categorías"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/categories/{id}",
 *     summary="Ver detalle de categoría",
 *     tags={"Categories"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Detalle de categoría"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/categories",
 *     summary="Crear categoría (Admin)",
 *     tags={"Categories"},
 *     security={{"bearerAuth": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name", type="string", example="Electronics"),
 *             @OA\Property(property="description", type="string"),
 *             @OA\Property(property="parent_id", type="integer", nullable=true),
 *             @OA\Property(property="is_active", type="boolean", example=true)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Categoría creada"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/products",
 *     summary="Listar productos",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="active",
 *         in="query",
 *         @OA\Schema(type="boolean")
 *     ),
 *     @OA\Parameter(
 *         name="featured",
 *         in="query",
 *         @OA\Schema(type="boolean")
 *     ),
 *     @OA\Parameter(
 *         name="category_id",
 *         in="query",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="price_min",
 *         in="query",
 *         @OA\Schema(type="number")
 *     ),
 *     @OA\Parameter(
 *         name="price_max",
 *         in="query",
 *         @OA\Schema(type="number")
 *     ),
 *     @OA\Parameter(
 *         name="search",
 *         in="query",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de productos"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/products/featured",
 *     summary="Obtener productos destacados",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="limit",
 *         in="query",
 *         @OA\Schema(type="integer", default=10)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Productos destacados"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/products/search",
 *     summary="Buscar productos",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="q",
 *         in="query",
 *         required=true,
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Resultados de búsqueda"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/cart",
 *     summary="Ver carrito actual",
 *     tags={"Cart"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="Carrito del usuario"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/cart",
 *     summary="Agregar producto al carrito",
 *     tags={"Cart"},
 *     security={{"bearerAuth": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"product_id","quantity"},
 *             @OA\Property(property="product_id", type="integer", example=1),
 *             @OA\Property(property="product_variant_id", type="integer", nullable=true),
 *             @OA\Property(property="quantity", type="integer", example=2)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Producto agregado al carrito"
 *     )
 * )
 *
 * @OA\Put(
 *     path="/v1/cart/items/{itemId}",
 *     summary="Actualizar cantidad de item",
 *     tags={"Cart"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(
 *         name="itemId",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"quantity"},
 *             @OA\Property(property="quantity", type="integer", example=5)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Item actualizado"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/v1/cart/items/{itemId}",
 *     summary="Eliminar item del carrito",
 *     tags={"Cart"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(
 *         name="itemId",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Item eliminado"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/v1/cart",
 *     summary="Vaciar carrito",
 *     tags={"Cart"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="Carrito vaciado"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/orders",
 *     summary="Listar mis órdenes",
 *     tags={"Orders"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Parameter(
 *         name="status",
 *         in="query",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Parameter(
 *         name="payment_status",
 *         in="query",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de órdenes"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/orders",
 *     summary="Crear orden (Checkout)",
 *     tags={"Orders"},
 *     security={{"bearerAuth": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"payment_method","billing_address","shipping_address"},
 *             @OA\Property(property="payment_method", type="string", example="credit_card"),
 *             @OA\Property(property="billing_address", type="object"),
 *             @OA\Property(property="shipping_address", type="object"),
 *             @OA\Property(property="notes", type="string"),
 *             @OA\Property(property="card_last_four", type="string"),
 *             @OA\Property(property="card_brand", type="string")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Orden creada"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/addresses",
 *     summary="Listar mis direcciones",
 *     tags={"Addresses"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de direcciones"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/v1/addresses",
 *     summary="Crear dirección",
 *     tags={"Addresses"},
 *     security={{"bearerAuth": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"address_line1","city","state","postal_code","country"},
 *             @OA\Property(property="address_line1", type="string"),
 *             @OA\Property(property="address_line2", type="string"),
 *             @OA\Property(property="city", type="string"),
 *             @OA\Property(property="state", type="string"),
 *             @OA\Property(property="postal_code", type="string"),
 *             @OA\Property(property="country", type="string"),
 *             @OA\Property(property="phone", type="string"),
 *             @OA\Property(property="is_default", type="boolean")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Dirección creada"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/v1/attributes",
 *     summary="Listar atributos",
 *     tags={"Attributes"},
 *     @OA\Parameter(
 *         name="type",
 *         in="query",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de atributos"
 *     )
 * )
 */
class SwaggerAnnotations
{
    // This class only contains Swagger annotations
}
