<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // Filter by active status
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        // Filter by parent (root categories or children)
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Include relationships
        if ($request->has('with')) {
            $withs = explode(',', $request->with);
            $allowedRelations = ['parent', 'children', 'products'];
            $withs = array_intersect($withs, $allowedRelations);
            if (!empty($withs)) {
                $query->with($withs);
            }
        }

        // Add products count
        if ($request->boolean('with_count')) {
            $query->withCount('products');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        if ($perPage === 'all') {
            $categories = $query->get();
            return CategoryResource::collection($categories);
        }

        $categories = $query->paginate($perPage);
        return CategoryResource::collection($categories);
    }

    /**
     * Store a newly created category.
     *
     * @param StoreCategoryRequest $request
     * @return CategoryResource
     */
    public function store(StoreCategoryRequest $request): CategoryResource
    {
        $category = Category::create($request->validated());

        return new CategoryResource($category);
    }

    /**
     * Display the specified category.
     *
     * @param Category $category
     * @param Request $request
     * @return CategoryResource
     */
    public function show(Category $category, Request $request): CategoryResource
    {
        // Load relationships if requested
        if ($request->has('with')) {
            $withs = explode(',', $request->with);
            $allowedRelations = ['parent', 'children', 'products'];
            $withs = array_intersect($withs, $allowedRelations);
            if (!empty($withs)) {
                $category->load($withs);
            }
        }

        // Load products count if requested
        if ($request->boolean('with_count')) {
            $category->loadCount('products');
        }

        return new CategoryResource($category);
    }

    /**
     * Update the specified category.
     *
     * @param UpdateCategoryRequest $request
     * @param Category $category
     * @return CategoryResource
     */
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        $category->update($request->validated());

        return new CategoryResource($category);
    }

    /**
     * Remove the specified category.
     *
     * @param Category $category
     * @return JsonResponse
     */
    public function destroy(Category $category): JsonResponse
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar la categoría porque tiene productos asociados.',
            ], 422);
        }

        // Check if category has children
        if ($category->children()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar la categoría porque tiene subcategorías asociadas.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Categoría eliminada exitosamente.',
        ]);
    }
}
