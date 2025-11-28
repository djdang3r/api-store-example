<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Store - E-Commerce REST API",
 *     description="Sistema completo de API REST para tienda en línea con Laravel 12, Sanctum y Swagger",
 *     @OA\Contact(
 *         email="admin@apistore.com"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Local Development Server"
 * )
 *
 * @OA\Server(
 *     url="https://api.example.com/api",
 *     description="Production Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your Bearer token in the format: Bearer {token}"
 * )
 *
 * @OA\Tag(
 *     name="Authentication",
 *     description="Endpoints de autenticación y gestión de usuarios"
 * )
 *
 * @OA\Tag(
 *     name="Categories",
 *     description="Gestión de categorías de productos"
 * )
 *
 * @OA\Tag(
 *     name="Products",
 *     description="Gestión de productos y búsqueda"
 * )
 *
 * @OA\Tag(
 *     name="Cart",
 *     description="Gestión del carrito de compras"
 * )
 *
 * @OA\Tag(
 *     name="Orders",
 *     description="Gestión de órdenes y checkout"
 * )
 *
 * @OA\Tag(
 *     name="Addresses",
 *     description="Gestión de direcciones de usuario"
 * )
 *
 * @OA\Tag(
 *     name="Attributes",
 *     description="Gestión de atributos de productos"
 * )
 */
abstract class Controller
{
    //
}
