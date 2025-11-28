<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Get current user's cart with items
     */
    public function index(Request $request)
    {
        $cart = Cart::with(['items.product.primaryImage', 'items.variant'])
            ->firstOrCreate([
                'user_id' => $request->user()->id
            ]);

        return new CartResource($cart);
    }

    /**
     * Add product to cart or update quantity if already exists
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Verify product is active and in stock
        $product = Product::active()->findOrFail($request->product_id);

        if ($product->stock_status === 'out_of_stock') {
            return response()->json([
                'message' => 'Product is out of stock'
            ], 422);
        }

        // Get or create cart for user
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        // Determine price
        $price = $product->getCurrentPrice();

        if ($request->product_variant_id) {
            $variant = ProductVariant::findOrFail($request->product_variant_id);

            // Verify variant belongs to product
            if ($variant->product_id !== $product->id) {
                return response()->json([
                    'message' => 'Variant does not belong to this product'
                ], 422);
            }

            $price = $variant->price;

            // Check variant stock
            if ($variant->stock_quantity < $request->quantity) {
                return response()->json([
                    'message' => 'Not enough stock available for this variant'
                ], 422);
            }
        } else {
            // Check product stock
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'message' => 'Not enough stock available'
                ], 422);
            }
        }

        // Check if item already exists in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;

            // Verify stock for new quantity
            if ($request->product_variant_id) {
                $variant = ProductVariant::find($request->product_variant_id);
                if ($variant->stock_quantity < $newQuantity) {
                    return response()->json([
                        'message' => 'Not enough stock available for requested quantity'
                    ], 422);
                }
            } else {
                if ($product->stock_quantity < $newQuantity) {
                    return response()->json([
                        'message' => 'Not enough stock available for requested quantity'
                    ], 422);
                }
            }

            $cartItem->update([
                'quantity' => $newQuantity,
                'price' => $price
            ]);

            $message = 'Cart item quantity updated';
        } else {
            // Create new cart item
            $cartItem = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'quantity' => $request->quantity,
                'price' => $price,
            ]);

            $message = 'Product added to cart';
        }

        // Reload cart with relationships
        $cart->load(['items.product.primaryImage', 'items.variant']);

        return response()->json([
            'message' => $message,
            'cart' => new CartResource($cart)
        ], 200);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = Cart::where('user_id', $request->user()->id)->firstOrFail();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $itemId)
            ->firstOrFail();

        // If quantity is 0, remove item
        if ($request->quantity === 0) {
            $cartItem->delete();
            $cart->load(['items.product.primaryImage', 'items.variant']);

            return response()->json([
                'message' => 'Item removed from cart',
                'cart' => new CartResource($cart)
            ], 200);
        }

        // Verify stock availability
        if ($cartItem->product_variant_id) {
            $variant = ProductVariant::find($cartItem->product_variant_id);
            if ($variant->stock_quantity < $request->quantity) {
                return response()->json([
                    'message' => 'Not enough stock available'
                ], 422);
            }
        } else {
            $product = Product::find($cartItem->product_id);
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'message' => 'Not enough stock available'
                ], 422);
            }
        }

        // Update quantity
        $cartItem->update(['quantity' => $request->quantity]);

        $cart->load(['items.product.primaryImage', 'items.variant']);

        return response()->json([
            'message' => 'Cart item updated',
            'cart' => new CartResource($cart)
        ], 200);
    }

    /**
     * Remove item from cart
     */
    public function destroy(Request $request, $itemId)
    {
        $cart = Cart::where('user_id', $request->user()->id)->firstOrFail();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $itemId)
            ->firstOrFail();

        $cartItem->delete();

        $cart->load(['items.product.primaryImage', 'items.variant']);

        return response()->json([
            'message' => 'Item removed from cart',
            'cart' => new CartResource($cart)
        ], 200);
    }

    /**
     * Clear all items from cart
     */
    public function clear(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if ($cart) {
            $cart->items()->delete();
        }

        $cart = Cart::with(['items.product.primaryImage', 'items.variant'])
            ->firstOrCreate([
                'user_id' => $request->user()->id
            ]);

        return response()->json([
            'message' => 'Cart cleared',
            'cart' => new CartResource($cart)
        ], 200);
    }
}
