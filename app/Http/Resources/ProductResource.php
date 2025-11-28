<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'short_description' => $this->short_description,

            // Pricing
            'price' => (float) $this->price,
            'sale_price' => $this->sale_price ? (float) $this->sale_price : null,
            'cost' => $this->cost ? (float) $this->cost : null,
            'current_price' => (float) $this->getCurrentPrice(),
            'is_on_sale' => $this->isOnSale(),

            // Stock
            'stock_quantity' => $this->stock_quantity,
            'manage_stock' => $this->manage_stock,
            'stock_status' => $this->stock_status,
            'low_stock_threshold' => $this->low_stock_threshold,

            // Physical properties
            'barcode' => $this->barcode,
            'weight' => $this->weight ? (float) $this->weight : null,
            'length' => $this->length ? (float) $this->length : null,
            'width' => $this->width ? (float) $this->width : null,
            'height' => $this->height ? (float) $this->height : null,

            // Status
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'meta_data' => $this->meta_data,

            // Category
            'category_id' => $this->category_id,
            'category' => $this->when($this->relationLoaded('category'), function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),

            // Images
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'primary_image' => $this->when($this->relationLoaded('primaryImage'), function () {
                return $this->primaryImage ? new ProductImageResource($this->primaryImage) : null;
            }),

            // Variants
            'variants' => ProductVariantResource::collection($this->whenLoaded('variants')),
            'variants_count' => $this->when($this->variants_count !== null, $this->variants_count),

            // Attributes
            'attributes' => $this->when($this->relationLoaded('attributes'), function () {
                return $this->attributes->map(function ($attribute) {
                    return [
                        'id' => $attribute->id,
                        'name' => $attribute->name,
                        'slug' => $attribute->slug,
                        'type' => $attribute->type,
                        'value' => $attribute->pivot->value,
                    ];
                });
            }),

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
