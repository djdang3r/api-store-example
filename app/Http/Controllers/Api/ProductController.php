<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of products with advanced filtering.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter by active status
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        // Filter by featured
        if ($request->has('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by stock status
        if ($request->has('stock_status')) {
            $query->where('stock_status', $request->stock_status);
        }

        // Filter by in stock
        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        // Filter by price range
        if ($request->has('price_min') || $request->has('price_max')) {
            $query->priceBetween(
                $request->get('price_min', 0),
                $request->get('price_max', 999999)
            );
        }

        // Search by name, SKU, or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Include relationships
        if ($request->has('with')) {
            $withs = explode(',', $request->with);
            $allowedRelations = ['category', 'variants', 'images', 'primaryImage', 'attributes'];
            $withs = array_intersect($withs, $allowedRelations);
            if (!empty($withs)) {
                $query->with($withs);
            }
        }

        // Add counts
        if ($request->boolean('with_count')) {
            $query->withCount('variants');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        if ($perPage === 'all') {
            $products = $query->get();
            return ProductResource::collection($products);
        }

        $products = $query->paginate($perPage);
        return ProductResource::collection($products);
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());

        return new ProductResource($product->load('category'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product, Request $request): ProductResource
    {
        // Load relationships if requested
        if ($request->has('with')) {
            $withs = explode(',', $request->with);
            $allowedRelations = ['category', 'variants', 'images', 'primaryImage', 'attributes'];
            $withs = array_intersect($withs, $allowedRelations);
            if (!empty($withs)) {
                $product->load($withs);
            }
        } else {
            // Load default relationships
            $product->load(['category', 'images', 'primaryImage']);
        }

        // Load counts if requested
        if ($request->boolean('with_count')) {
            $product->loadCount('variants');
        }

        return new ProductResource($product);
    }

    /**
     * Update the specified product.
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->load('category'));
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): JsonResponse
    {
        // Soft delete the product
        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado exitosamente.',
        ]);
    }

    /**
     * Search products by various criteria.
     */
    public function search(Request $request)
    {
        $query = Product::query()->active();

        // Full text search
        if ($request->has('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Category filter
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Price range
        if ($request->has('price_min') || $request->has('price_max')) {
            $query->priceBetween(
                $request->get('price_min', 0),
                $request->get('price_max', 999999)
            );
        }

        // Only in stock
        if ($request->boolean('in_stock_only')) {
            $query->inStock();
        }

        // Only featured
        if ($request->boolean('featured_only')) {
            $query->featured();
        }

        // Load relationships
        $query->with(['category', 'primaryImage']);

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'price') {
            $query->orderBy('price', $sortOrder);
        } elseif ($sortBy === 'name') {
            $query->orderBy('name', $sortOrder);
        } elseif ($sortBy === 'created_at') {
            $query->orderBy('created_at', $sortOrder);
        }

        $perPage = $request->get('per_page', 20);
        $products = $query->paginate($perPage);

        return ProductResource::collection($products);
    }

    /**
     * Get featured products.
     */
    public function featured(Request $request)
    {
        $query = Product::query()
            ->active()
            ->featured()
            ->inStock()
            ->with(['category', 'primaryImage']);

        $limit = $request->get('limit', 10);
        $products = $query->limit($limit)->get();

        return ProductResource::collection($products);
    }
}
