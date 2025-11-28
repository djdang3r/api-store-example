<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Get all orders for authenticated user
     */
    public function index(Request $request)
    {
        $query = Order::where('user_id', $request->user()->id)
            ->with(['items', 'payment']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Sort by newest first
        $query->orderBy('created_at', 'desc');

        $perPage = $request->get('per_page', 15);
        $orders = $query->paginate($perPage);

        return OrderResource::collection($orders);
    }

    /**
     * Get single order details
     */
    public function show(Request $request, Order $order)
    {
        // Verify order belongs to user
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $order->load(['items', 'payment', 'user']);

        return new OrderResource($order);
    }

    /**
     * Create order from cart (Checkout)
     */
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:credit_card,debit_card,paypal,bank_transfer,cash_on_delivery',
            'billing_address' => 'required|array',
            'billing_address.address_line1' => 'required|string',
            'billing_address.city' => 'required|string',
            'billing_address.state' => 'required|string',
            'billing_address.postal_code' => 'required|string',
            'billing_address.country' => 'required|string',
            'shipping_address' => 'required|array',
            'shipping_address.address_line1' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.state' => 'required|string',
            'shipping_address.postal_code' => 'required|string',
            'shipping_address.country' => 'required|string',
            'notes' => 'nullable|string',
            'card_last_four' => 'nullable|string|size:4',
            'card_brand' => 'nullable|string',
        ]);

        // Get user's cart
        $cart = Cart::with(['items.product', 'items.variant'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 422);
        }

        // Verify stock availability for all items
        foreach ($cart->items as $item) {
            if ($item->product_variant_id) {
                $variant = ProductVariant::find($item->product_variant_id);
                if (!$variant || $variant->stock_quantity < $item->quantity) {
                    return response()->json([
                        'message' => "Insufficient stock for {$item->product->name}"
                    ], 422);
                }
            } else {
                $product = Product::find($item->product_id);
                if (!$product || $product->stock_quantity < $item->quantity) {
                    return response()->json([
                        'message' => "Insufficient stock for {$item->product->name}"
                    ], 422);
                }
            }
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $cart->items->sum(function ($item) {
                return $item->price * $item->quantity;
            });

            $taxRate = floatval(config('app.tax_rate', 0.10));
            $tax = $subtotal * $taxRate;
            $shipping = $this->calculateShipping($cart);
            $discount = 0; // Future: apply coupon codes
            $total = $subtotal + $tax + $shipping - $discount;

            // Generate unique order number
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));

            // Create order
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'discount' => $discount,
                'total' => $total,
                'billing_address' => $request->billing_address,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            // Create order items and update inventory
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_variant_id' => $cartItem->product_variant_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'variant_attributes' => $cartItem->variant ? $cartItem->variant->attributes : null,
                ]);

                // Reduce stock
                if ($cartItem->product_variant_id) {
                    $variant = ProductVariant::find($cartItem->product_variant_id);
                    $variant->decrement('stock_quantity', $cartItem->quantity);
                } else {
                    $product = Product::find($cartItem->product_id);
                    $product->decrement('stock_quantity', $cartItem->quantity);

                    // Update stock status if out of stock
                    if ($product->stock_quantity <= 0) {
                        $product->update(['stock_status' => 'out_of_stock']);
                    }
                }
            }

            // Create payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_gateway' => $this->getPaymentGateway($request->payment_method),
                'status' => 'pending',
                'card_last_four' => $request->card_last_four,
                'card_brand' => $request->card_brand,
            ]);

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            // Load relationships
            $order->load(['items', 'payment']);

            return response()->json([
                'message' => 'Order created successfully',
                'order' => new OrderResource($order)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update order status (Admin only)
     */
    public function updateStatus(Request $request, Order $order)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
            'tracking_number' => 'nullable|string',
        ]);

        $order->update([
            'status' => $request->status,
            'tracking_number' => $request->tracking_number,
            'shipped_at' => $request->status === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $request->status === 'delivered' ? now() : $order->delivered_at,
        ]);

        $order->load(['items', 'payment']);

        return response()->json([
            'message' => 'Order status updated',
            'order' => new OrderResource($order)
        ], 200);
    }

    /**
     * Update payment status (Admin only)
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'transaction_id' => 'nullable|string',
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        if ($order->payment) {
            $order->payment->update([
                'status' => $request->payment_status,
                'transaction_id' => $request->transaction_id ?? $order->payment->transaction_id,
                'paid_at' => $request->payment_status === 'paid' ? now() : $order->payment->paid_at,
            ]);
        }

        $order->load(['items', 'payment']);

        return response()->json([
            'message' => 'Payment status updated',
            'order' => new OrderResource($order)
        ], 200);
    }

    /**
     * Cancel order (User can cancel own pending orders)
     */
    public function cancel(Request $request, Order $order)
    {
        // Verify order belongs to user or user is admin
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // Only pending or processing orders can be cancelled
        if (!in_array($order->status, ['pending', 'processing'])) {
            return response()->json([
                'message' => 'Order cannot be cancelled'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Restore stock
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $variant = ProductVariant::find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('stock_quantity', $item->quantity);
                    }
                } else {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('stock_quantity', $item->quantity);

                        // Update stock status
                        if ($product->stock_quantity > 0 && $product->stock_status === 'out_of_stock') {
                            $product->update(['stock_status' => 'in_stock']);
                        }
                    }
                }
            }

            // Update order status
            $order->update(['status' => 'cancelled']);

            DB::commit();

            $order->load(['items', 'payment']);

            return response()->json([
                'message' => 'Order cancelled successfully',
                'order' => new OrderResource($order)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to cancel order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate shipping cost
     */
    private function calculateShipping(Cart $cart): float
    {
        // Simple shipping calculation - can be enhanced later
        $totalWeight = $cart->items->sum(function ($item) {
            return ($item->product->weight ?? 0) * $item->quantity;
        });

        if ($totalWeight === 0) {
            return 10.00; // Default flat rate
        }

        // $5 base + $2 per kg
        return 5.00 + ($totalWeight * 2.00);
    }

    /**
     * Get payment gateway name
     */
    private function getPaymentGateway(string $paymentMethod): string
    {
        $gateways = [
            'credit_card' => 'stripe',
            'debit_card' => 'stripe',
            'paypal' => 'paypal',
            'bank_transfer' => 'manual',
            'cash_on_delivery' => 'manual',
        ];

        return $gateways[$paymentMethod] ?? 'unknown';
    }
}
