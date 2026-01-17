<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Transaction;
use App\TransactionSellLine;
use App\TransactionPayment;
use App\BusinessLocation;
use App\Contact;
use App\Product;
use App\Variation;
use App\VariationLocationDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends ApiController
{
    /**
     * Get all orders with filters
     * GET /api/android/v1/orders
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $status = $request->get('status');
        $paymentStatus = $request->get('payment_status');
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->with(['contact', 'location', 'payment']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        if ($startDate && $endDate) {
            $query->whereBetween('transaction_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedOrders = $orders->getCollection()->map(function ($order) {
            return $this->formatOrder($order);
        });

        return $this->successResponse([
            'orders' => $formattedOrders,
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ], 'Orders retrieved successfully');
    }

    /**
     * Get order details
     * GET /api/android/v1/orders/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $order = Transaction::where('business_id', $businessId)
            ->where('id', $id)
            ->where('type', 'sell')
            ->with(['contact', 'location', 'sell_lines.product', 'sell_lines.variation', 'payment'])
            ->first();

        if (!$order) {
            return $this->notFound('Pesanan tidak ditemukan');
        }

        $formattedOrder = $this->formatOrder($order, true);

        return $this->successResponse([
            'order' => $formattedOrder,
        ], 'Order details');
    }

    /**
     * Create new order
     * POST /api/android/v1/orders
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $validator = Validator::make($request->all(), [
            'location_id' => 'required|exists:business_locations,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'status' => 'nullable|in:draft,final',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variation_id' => 'required|exists:variations,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount_type' => 'nullable|in:fixed,percent',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_rate_id' => 'nullable|exists:tax_rates,id',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Verify location exists
        $location = BusinessLocation::where('business_id', $businessId)
            ->where('id', $request->location_id)
            ->where('is_active', 1)
            ->first();

        if (!$location) {
            return $this->notFound('Lokasi tidak ditemukan');
        }

        // Verify contact if provided
        if ($request->contact_id) {
            $contact = Contact::where('business_id', $businessId)
                ->where('id', $request->contact_id)
                ->where('is_active', 1)
                ->first();

            if (!$contact) {
                return $this->notFound('Customer tidak ditemukan');
            }
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $discountAmount = 0;
        if ($request->discount_type === 'percent' && $request->discount_amount) {
            $discountAmount = ($subtotal * $request->discount_amount) / 100;
        } elseif ($request->discount_type === 'fixed') {
            $discountAmount = $request->discount_amount;
        }

        $taxAmount = 0;
        if ($request->tax_rate_id) {
            $tax = \App\TaxRate::find($request->tax_rate_id);
            if ($tax && $tax->amount_type === 'percent') {
                $taxAmount = (($subtotal - $discountAmount) * $tax->amount) / 100;
            }
        }

        $total = $subtotal - $discountAmount + $taxAmount;

        // Generate invoice number
        $invoicePrefix = $location->invoice_scheme_id 
            ? \App\InvoiceScheme::find($location->invoice_scheme_id)->prefix 
            : 'INV';
        $invoiceNumber = $invoicePrefix . '-' . date('Ymd') . '-' . str_pad(Transaction::where('business_id', $businessId)->count() + 1, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {
            // Create transaction
            $order = Transaction::create([
                'business_id' => $businessId,
                'location_id' => $request->location_id,
                'contact_id' => $request->contact_id ?? null,
                'type' => 'sell',
                'status' => $request->status ?? 'draft',
                'invoice_no' => $invoiceNumber,
                'transaction_date' => now(),
                'sub_total' => $subtotal,
                'discount_type' => $request->discount_type,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'final_total' => $total,
                'total_before_tax' => $subtotal - $discountAmount,
                'tax_id' => $request->tax_rate_id,
                'payment_status' => 'due',
                'notes' => $request->notes,
                'created_by' => $user->id,
            ]);

            // Create sell lines
            foreach ($request->items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                
                TransactionSellLine::create([
                    'transaction_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variation_id' => $item['variation_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'unit_price_inc_tax' => $item['unit_price'],
                    'line_discount_type' => null,
                    'line_discount_amount' => 0,
                    'item_tax' => 0,
                    'tax_id' => null,
                    'sub_total' => $lineTotal,
                ]);

                // Update stock if order is final
                if ($order->status === 'final') {
                    VariationLocationDetails::where('variation_id', $item['variation_id'])
                        ->where('location_id', $request->location_id)
                        ->decrement('qty_available', $item['quantity']);
                }
            }

            DB::commit();

            return $this->successResponse([
                'order' => $this->formatOrder($order, true),
            ], 'Pesanan berhasil dibuat', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Update order
     * PUT /api/android/v1/orders/{id}
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $order = Transaction::where('business_id', $businessId)
            ->where('id', $id)
            ->where('type', 'sell')
            ->first();

        if (!$order) {
            return $this->notFound('Pesanan tidak ditemukan');
        }

        // Only allow update for draft orders
        if ($order->status !== 'draft') {
            return $this->errorResponse('Hanya pesanan draft yang dapat diperbarui');
        }

        $validator = Validator::make($request->all(), [
            'contact_id' => 'nullable|exists:contacts,id',
            'items' => 'sometimes|required|array|min:1',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.variation_id' => 'required_with:items|exists:variations,id',
            'items.*.quantity' => 'required_with:items|numeric|min:0.0001',
            'items.*.unit_price' => 'required_with:items|numeric|min:0',
            'discount_type' => 'nullable|in:fixed,percent',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Update contact if provided
        if ($request->has('contact_id')) {
            $order->update(['contact_id' => $request->contact_id]);
        }

        // Update items if provided
        if ($request->has('items')) {
            // Delete old sell lines
            TransactionSellLine::where('transaction_id', $id)->delete();

            // Recalculate totals
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }

            $discountAmount = 0;
            if ($request->discount_type === 'percent' && $request->discount_amount) {
                $discountAmount = ($subtotal * $request->discount_amount) / 100;
            } elseif ($request->discount_type === 'fixed') {
                $discountAmount = $request->discount_amount;
            }

            $taxAmount = $order->tax_amount;

            $total = $subtotal - $discountAmount + $taxAmount;

            // Create new sell lines
            foreach ($request->items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                
                TransactionSellLine::create([
                    'transaction_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variation_id' => $item['variation_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'unit_price_inc_tax' => $item['unit_price'],
                    'line_discount_type' => null,
                    'line_discount_amount' => 0,
                    'item_tax' => 0,
                    'tax_id' => null,
                    'sub_total' => $lineTotal,
                ]);
            }

            $order->update([
                'sub_total' => $subtotal,
                'discount_type' => $request->discount_type,
                'discount_amount' => $discountAmount,
                'final_total' => $total,
                'total_before_tax' => $subtotal - $discountAmount,
                'notes' => $request->notes,
            ]);
        } else {
            if ($request->has('notes')) {
                $order->update(['notes' => $request->notes]);
            }
        }

        return $this->successResponse([
            'order' => $this->formatOrder($order, true),
        ], 'Pesanan berhasil diperbarui');
    }

    /**
     * Update order status
     * PUT /api/android/v1/orders/{id}/status
     */
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $order = Transaction::where('business_id', $businessId)
            ->where('id', $id)
            ->where('type', 'sell')
            ->first();

        if (!$order) {
            return $this->notFound('Pesanan tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,final',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // If changing from draft to final, update stock
        if ($oldStatus === 'draft' && $newStatus === 'final') {
            $sellLines = TransactionSellLine::where('transaction_id', $id)->get();
            
            foreach ($sellLines as $line) {
                VariationLocationDetails::where('variation_id', $line->variation_id)
                    ->where('location_id', $order->location_id)
                    ->decrement('qty_available', $line->quantity);
            }
        }

        // If changing from final to draft, revert stock
        if ($oldStatus === 'final' && $newStatus === 'draft') {
            $sellLines = TransactionSellLine::where('transaction_id', $id)->get();
            
            foreach ($sellLines as $line) {
                VariationLocationDetails::where('variation_id', $line->variation_id)
                    ->where('location_id', $order->location_id)
                    ->increment('qty_available', $line->quantity);
            }
        }

        $order->update(['status' => $newStatus]);

        return $this->successResponse([
            'order' => $this->formatOrder($order),
        ], 'Status pesanan berhasil diperbarui');
    }

    /**
     * Delete order
     * DELETE /api/android/v1/orders/{id}
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $order = Transaction::where('business_id', $businessId)
            ->where('id', $id)
            ->where('type', 'sell')
            ->first();

        if (!$order) {
            return $this->notFound('Pesanan tidak ditemukan');
        }

        // Only allow delete for draft orders
        if ($order->status !== 'draft') {
            return $this->errorResponse('Hanya pesanan draft yang dapat dihapus');
        }

        // Delete sell lines
        TransactionSellLine::where('transaction_id', $id)->delete();

        // Delete order
        $order->delete();

        return $this->successResponse(null, 'Pesanan berhasil dihapus');
    }

    /**
     * Get order invoice
     * GET /api/android/v1/orders/{id}/invoice
     */
    public function invoice(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $order = Transaction::where('business_id', $businessId)
            ->where('id', $id)
            ->where('type', 'sell')
            ->with(['contact', 'location', 'sell_lines.product', 'sell_lines.variation', 'business'])
            ->first();

        if (!$order) {
            return $this->notFound('Pesanan tidak ditemukan');
        }

        $invoiceData = [
            'invoice_no' => $order->invoice_no,
            'date' => $order->transaction_date->format('d/m/Y H:i'),
            'business' => [
                'name' => $order->business->name ?? '',
                'address' => $order->location->address ?? '',
                'phone' => $order->location->phone ?? '',
            ],
            'customer' => [
                'name' => $order->contact->name ?? 'Walk-in Customer',
                'address' => $order->contact->address ?? '',
                'mobile' => $order->contact->mobile ?? '',
            ],
            'items' => $order->sell_lines->map(function ($line) {
                return [
                    'name' => $line->product->name . ($line->variation->name !== 'DUMMY' ? ' - ' . $line->variation->name : ''),
                    'quantity' => $line->quantity,
                    'unit_price' => (float) $line->unit_price,
                    'subtotal' => (float) $line->sub_total,
                ];
            }),
            'subtotal' => (float) $order->sub_total,
            'discount' => (float) $order->discount_amount,
            'tax' => (float) $order->tax_amount,
            'total' => (float) $order->final_total,
            'notes' => $order->notes,
        ];

        return $this->successResponse([
            'invoice' => $invoiceData,
        ], 'Order invoice');
    }

    /**
     * Get order statuses
     * GET /api/android/v1/orders/statuses
     */
    public function statuses(Request $request)
    {
        return $this->successResponse([
            'statuses' => [
                ['value' => 'draft', 'label' => 'Draft'],
                ['value' => 'final', 'label' => 'Final'],
            ],
            'payment_statuses' => [
                ['value' => 'due', 'label' => 'Belum Lunas'],
                ['value' => 'partial', 'label' => 'Cicilan'],
                ['value' => 'paid', 'label' => 'Lunas'],
            ],
        ], 'Order statuses');
    }

    /**
     * Format order data
     */
    private function formatOrder($order, $fullDetails = false)
    {
        $formatted = [
            'id' => $order->id,
            'invoice_no' => $order->invoice_no,
            'customer_id' => $order->contact_id,
            'customer_name' => $order->contact->name ?? 'Walk-in Customer',
            'location_id' => $order->location_id,
            'location_name' => $order->location->name ?? null,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'subtotal' => (float) $order->sub_total,
            'discount' => (float) $order->discount_amount,
            'tax' => (float) $order->tax_amount,
            'total' => (float) $order->final_total,
            'date' => $order->transaction_date->format('Y-m-d H:i:s'),
        ];

        if ($fullDetails) {
            $formatted['items'] = $order->sell_lines->map(function ($line) {
                return [
                    'id' => $line->id,
                    'product_id' => $line->product_id,
                    'product_name' => $line->product->name,
                    'variation_id' => $line->variation_id,
                    'variation_name' => $line->variation->name,
                    'quantity' => (float) $line->quantity,
                    'unit_price' => (float) $line->unit_price,
                    'subtotal' => (float) $line->sub_total,
                ];
            });
            $formatted['notes'] = $order->notes;
            $formatted['created_at'] = $order->created_at->format('Y-m-d H:i:s');
            $formatted['updated_at'] = $order->updated_at->format('Y-m-d H:i:s');
        }

        return $formatted;
    }
}

