<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttributeResource;
use App\Models\Attribute;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    /**
     * Get all attributes (public - for product filtering)
     */
    public function index(Request $request)
    {
        $query = Attribute::query();

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Include products relationship if requested
        if ($request->has('with') && str_contains($request->with, 'products')) {
            $query->with('products');
        }

        $perPage = $request->get('per_page', 15);

        if ($perPage === 'all') {
            $attributes = $query->get();
            return AttributeResource::collection($attributes);
        }

        $attributes = $query->paginate($perPage);

        return AttributeResource::collection($attributes);
    }

    /**
     * Get single attribute
     */
    public function show(Attribute $attribute)
    {
        $attribute->load('products');

        return new AttributeResource($attribute);
    }

    /**
     * Create new attribute (Admin only)
     */
    public function store(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name',
            'type' => 'required|in:select,color,text,number',
            'values' => 'nullable|array',
            'values.*' => 'string',
        ]);

        $attribute = Attribute::create([
            'name' => $request->name,
            'type' => $request->type,
            'values' => $request->values,
        ]);

        return response()->json([
            'message' => 'Attribute created successfully',
            'attribute' => new AttributeResource($attribute)
        ], 201);
    }

    /**
     * Update attribute (Admin only)
     */
    public function update(Request $request, Attribute $attribute)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:attributes,name,' . $attribute->id,
            'type' => 'sometimes|required|in:select,color,text,number',
            'values' => 'nullable|array',
            'values.*' => 'string',
        ]);

        $attribute->update($request->only(['name', 'type', 'values']));

        return response()->json([
            'message' => 'Attribute updated successfully',
            'attribute' => new AttributeResource($attribute)
        ], 200);
    }

    /**
     * Delete attribute (Admin only)
     */
    public function destroy(Request $request, Attribute $attribute)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // Check if attribute is being used by any products
        $productsCount = $attribute->products()->count();

        if ($productsCount > 0) {
            return response()->json([
                'message' => "Cannot delete attribute. It is being used by {$productsCount} product(s)"
            ], 422);
        }

        $attribute->delete();

        return response()->json([
            'message' => 'Attribute deleted successfully'
        ], 200);
    }

    /**
     * Get attribute values for a specific attribute (Helper endpoint)
     */
    public function getValues(Attribute $attribute)
    {
        return response()->json([
            'attribute' => $attribute->name,
            'type' => $attribute->type,
            'values' => $attribute->values ?? [],
        ], 200);
    }
}
