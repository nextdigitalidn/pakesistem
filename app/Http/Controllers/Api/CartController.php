<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Product;
use App\Variation;
use App\Transaction;
use App\TransactionSellLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CartController extends ApiController
{
    /**
     * Get current cart
     * GET /api/android/v1/cart
     */
    public function getCart(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        // For simplicity, we'll return empty cart structure
        // In production, you might want to store cart in database or cache
        return $this->successResponse([
            'cart' => [
                'items' => [],
                'subtotal' => 0,
                'discount' => 0,
                'discount_type' => 'fixed',
                'discount_amount' => 0,
                'tax' => 0,
                'tax_amount' => 0,
                'total' => 0,
            ],
            'location_id' => $locationId,
        ], 'Cart retrieved');
    }

    /**
     * Add product to cart
     * POST /api/android/v1/cart/add
     */
    public function addToCart(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'variation_id' => 'nullable|exists:variations,id',
            'quantity' => 'required|numeric|min:0.0001',
            'unit_price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Verify product exists and belongs to business
        $product = Product::where('business_id', $businessId)
            ->where('id', $request->product_id)
            ->where('is_active', 1)
            ->first();

        if (!$product) {
            return $this->notFound('Produk tidak ditemukan');
        }

        // Verify variation if provided
        $variation = null;
        if ($request->variation_id) {
            $variation = Variation::where('product_id', $request->product_id)
                ->where('id', $request->variation_id)
                ->first();

            if (!$variation) {
                return $this->notFound('Variasi tidak ditemukan');
            }
        } else {
            // Get default variation
            $variation = Variation::where('product_id', $request->product_id)->first();
        }

        if (!$variation) {
            return $this->errorResponse('Produk tidak memiliki variasi');
        }

        $quantity = $request->quantity;
        $unitPrice = $request->unit_price;
        $discountPercent = $request->discount_percent ?? 0;

        // Calculate line total
        $lineTotal = $quantity * $unitPrice;
        $discountAmount = ($lineTotal * $discountPercent) / 100;
        $subtotalAfterDiscount = $lineTotal - $discountAmount;

        // Calculate tax (simplified - you may need to adjust based on your tax settings)
        $taxAmount = 0; // Tax calculation would be more complex in real implementation
        $total = $subtotalAfterDiscount + $taxAmount;

        $cartItem = [
            'id' => uniqid(),
            'product_id' => $product->id,
            'variation_id' => $variation->id,
            'product_name' => $product->name,
            'variation_name' => $variation->name,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'unit' => $product->unit->actual_name ?? 'unit',
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax' => $taxAmount,
            'line_total' => $total,
            'image' => $product->image ? asset('uploads/products/' . $product->image) : null,
        ];

        return $this->successResponse([
            'item' => $cartItem,
        ], 'Produk ditambahkan ke keranjang');
    }

    /**
     * Update cart item quantity
     * PUT /api/android/v1/cart/update/{productId}
     */
    public function updateQuantity(Request $request, $productId)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|numeric|min:0.0001',
            'unit_price' => 'nullable|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // In real implementation, you'd update the stored cart item
        return $this->successResponse([
            'product_id' => $productId,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price ?? 0,
            'discount_percent' => $request->discount_percent ?? 0,
        ], 'Quantity updated');
    }

    /**
     * Remove item from cart
     * DELETE /api/android/v1/cart/remove/{productId}
     */
    public function removeFromCart(Request $request, $productId)
    {
        // In real implementation, you'd remove from stored cart
        return $this->successResponse([
            'product_id' => $productId,
        ], 'Produk dihapus dari keranjang');
    }

    /**
     * Clear cart
     * DELETE /api/android/v1/cart/clear
     */
    public function clearCart(Request $request)
    {
        // In real implementation, you'd clear stored cart
        return $this->successResponse(null, 'Keranjang dikosongkan');
    }

    /**
     * Apply discount to cart
     * POST /api/android/v1/cart/apply-discount
     */
    public function applyDiscount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'discount_type' => 'required|in:fixed,percent',
            'discount_amount' => 'required|numeric|min:0',
            'discount_reason' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        return $this->successResponse([
            'discount_type' => $request->discount_type,
            'discount_amount' => $request->discount_amount,
            'discount_reason' => $request->discount_reason,
        ], 'Discount applied');
    }

    /**
     * Remove discount from cart
     * POST /api/android/v1/cart/remove-discount
     */
    public function removeDiscount(Request $request)
    {
        return $this->successResponse(null, 'Discount removed');
    }

    /**
     * Sync cart to server (for offline support)
     * POST /api/android/v1/cart/sync
     */
    public function syncCart(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variation_id' => 'required|exists:variations,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Validate all products exist
        foreach ($request->items as $item) {
            $product = Product::where('business_id', $businessId)
                ->where('id', $item['product_id'])
                ->where('is_active', 1)
                ->first();

            if (!$product) {
                return $this->errorResponse("Produk dengan ID {$item['product_id']} tidak ditemukan");
            }
        }

        // In real implementation, you'd save to database or cache
        return $this->successResponse([
            'synced' => count($request->items),
            'cart_id' => uniqid('cart_'),
        ], 'Cart synced successfully');
    }

    /**
     * Calculate cart totals
     * POST /api/android/v1/cart/calculate
     */
    public function calculateTotals(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount_type' => 'nullable|in:fixed,percent',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_id' => 'nullable|exists:tax_rates,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $subtotal = 0;
        $discountAmount = 0;
        $taxAmount = 0;
        $total = 0;

        // Calculate subtotal
        foreach ($request->items as $item) {
            $lineTotal = $item['quantity'] * $item['unit_price'];
            $subtotal += $lineTotal;
        }

        // Calculate discount
        if ($request->discount_type === 'percent' && $request->discount_amount) {
            $discountAmount = ($subtotal * $request->discount_amount) / 100;
        } elseif ($request->discount_type === 'fixed') {
            $discountAmount = $request->discount_amount;
        }

        $subtotalAfterDiscount = $subtotal - $discountAmount;

        // Calculate tax (simplified)
        if ($request->tax_id) {
            $tax = \App\TaxRate::find($request->tax_id);
            if ($tax) {
                if ($tax->amount_type === 'percent') {
                    $taxAmount = ($subtotalAfterDiscount * $tax->amount) / 100;
                } else {
                    $taxAmount = $tax->amount;
                }
            }
        }

        $total = $subtotalAfterDiscount + $taxAmount;

        return $this->successResponse([
            'subtotal' => round($subtotal, 2),
            'discount' => round($discountAmount, 2),
            'discount_type' => $request->discount_type ?? 'none',
            'tax' => round($taxAmount, 2),
            'total' => round($total, 2),
            'item_count' => count($request->items),
        ], 'Cart totals calculated');
    }
}

