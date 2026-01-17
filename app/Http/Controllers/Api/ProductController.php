<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Product;
use App\Variation;
use App\VariationLocationDetails;
use App\Category;
use App\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductController extends ApiController
{
    /**
     * Get all products with pagination and filters
     * GET /api/android/v1/products
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $search = $request->get('q');
        $categoryId = $request->get('category_id');
        $brandId = $request->get('brand_id');
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        $query = Product::where('business_id', $businessId)
            ->where('is_active', 1)
            ->with(['category', 'unit', 'brand']);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($categoryId) {
            // Include subcategories
            $categoryIds = Category::where('business_id', $businessId)
                ->where('is_active', 1)
                ->where(function ($q) use ($categoryId) {
                    $q->where('id', $categoryId)
                      ->orWhere('parent_id', $categoryId);
                })
                ->pluck('id')
                ->toArray();
            
            $query->whereIn('category_id', $categoryIds);
        }

        // Brand filter
        if ($brandId) {
            $query->where('brand_id', $brandId);
        }

        // Stock filter
        $inStock = $request->get('in_stock');
        if ($inStock !== null && $inStock) {
            $query->whereHas('variations', function ($q) use ($locationId) {
                $q->whereHas('variation_location_details', function ($q2) use ($locationId) {
                    if ($locationId) {
                        $q2->where('location_id', $locationId);
                    }
                    $q2->where('qty_available', '>', 0);
                });
            });
        }

        // Sorting
        $allowedSorts = ['name', 'sku', 'created_at', 'updated_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $products = $query->paginate($perPage, ['*'], 'page', $page);

        $formattedProducts = $products->getCollection()->map(function ($product) use ($locationId) {
            return $this->formatProduct($product, $locationId);
        });

        return $this->successResponse([
            'products' => $formattedProducts,
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ], 'Products retrieved successfully');
    }

    /**
     * Search products
     * GET /api/android/v1/products/search
     */
    public function search(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $q = $request->get('q');
        $limit = $request->get('limit', 20);

        if (!$q) {
            return $this->errorResponse('Query pencarian diperlukan');
        }

        $products = Product::where('business_id', $businessId)
            ->where('is_active', 1)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('sku', 'like', "%{$q}%")
                      ->orWhere('barcode', 'like', "%{$q}%");
            })
            ->with(['category', 'unit'])
            ->limit($limit)
            ->get();

        $formattedProducts = $products->map(function ($product) use ($locationId) {
            return $this->formatProduct($product, $locationId);
        });

        return $this->successResponse([
            'products' => $formattedProducts,
            'count' => $formattedProducts->count(),
        ], 'Search results');
    }

    /**
     * Get product by barcode
     * GET /api/android/v1/products/barcode/{barcode}
     */
    public function byBarcode(Request $request, $barcode)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $product = Product::where('business_id', $businessId)
            ->where('is_active', 1)
            ->where('barcode', $barcode)
            ->with(['category', 'unit', 'brand'])
            ->first();

        if (!$product) {
            return $this->notFound('Produk tidak ditemukan');
        }

        return $this->successResponse([
            'product' => $this->formatProduct($product, $locationId),
        ], 'Product found');
    }

    /**
     * Get product details
     * GET /api/android/v1/products/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $product = Product::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->with(['category', 'unit', 'brand', 'tax'])
            ->first();

        if (!$product) {
            return $this->notFound('Produk tidak ditemukan');
        }

        return $this->successResponse([
            'product' => $this->formatProduct($product, $locationId, true),
        ], 'Product details');
    }

    /**
     * Get product variations
     * GET /api/android/v1/products/{id}/variations
     */
    public function variations(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $product = Product::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$product) {
            return $this->notFound('Produk tidak ditemukan');
        }

        $variations = Variation::where('product_id', $id)
            ->with(['product_variation'])
            ->get();

        $formattedVariations = $variations->map(function ($variation) use ($locationId) {
            $stock = 0;
            if ($locationId) {
                $stock = VariationLocationDetails::where('variation_id', $variation->id)
                    ->where('location_id', $locationId)
                    ->value('qty_available');
            } else {
                $stock = VariationLocationDetails::where('variation_id', $variation->id)
                    ->sum('qty_available');
            }

            return [
                'id' => $variation->id,
                'name' => $variation->name,
                'sku' => $variation->sku,
                'barcode' => $variation->barcode,
                'sell_price' => (float) $variation->sell_price_inc_tax,
                'sell_price_without_tax' => (float) $variation->default_sell_price,
                'cost_price' => (float) $variation->default_purchase_price,
                'profit_margin' => $variation->default_purchase_price > 0 
                    ? (($variation->sell_price_inc_tax - $variation->default_purchase_price) / $variation->default_purchase_price) * 100 
                    : 0,
                'stock' => (float) $stock,
                'image_url' => $variation->image ? asset('uploads/products/' . $variation->image) : null,
            ];
        });

        return $this->successResponse([
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'type' => $product->type,
            ],
            'variations' => $formattedVariations,
        ], 'Product variations');
    }

    /**
     * Get featured products
     * GET /api/android/v1/products/featured
     */
    public function featured(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $limit = $request->get('limit', 10);

        // Get products with highest sales today
        $topProducts = DB::table('transaction_sell_lines as sl')
            ->join('transactions as t', 'sl.transaction_id', '=', 't.id')
            ->join('products as p', 'sl.product_id', '=', 'p.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->whereDate('t.transaction_date', now()->toDateString())
            ->select(
                'p.id', 
                DB::raw('SUM(sl.quantity) as total_quantity')
            )
            ->groupBy('p.id')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get();

        $productIds = $topProducts->pluck('id')->toArray();

        $products = Product::where('business_id', $businessId)
            ->where('is_active', 1)
            ->whereIn('id', $productIds)
            ->with(['category', 'unit'])
            ->get();

        $formattedProducts = $products->map(function ($product) use ($locationId) {
            $soldQty = $topProducts->where('id', $product->id)->first()->total_quantity ?? 0;
            $formatted = $this->formatProduct($product, $locationId);
            $formatted['sold_today'] = (float) $soldQty;
            return $formatted;
        });

        return $this->successResponse([
            'products' => $formattedProducts,
        ], 'Featured products');
    }

    /**
     * Get product stock
     * GET /api/android/v1/products/{id}/stock
     */
    public function stock(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $product = Product::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$product) {
            return $this->notFound('Produk tidak ditemukan');
        }

        $query = VariationLocationDetails::whereIn('variation_id', function ($query) use ($id) {
            $query->select('id')
                ->from('variations')
                ->where('product_id', $id);
        });

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $stockData = $query->get()->map(function ($item) {
            return [
                'location_id' => $item->location_id,
                'qty_available' => (float) $item->qty_available,
                'qty_reserved' => (float) $item->qty_reserved,
                'qty_on_hand' => (float) $item->qty_on_hand,
            ];
        });

        $totalStock = $stockData->sum('qty_available');

        return $this->successResponse([
            'product_id' => $id,
            'total_stock' => (float) $totalStock,
            'by_location' => $stockData,
        ], 'Product stock');
    }

    /**
     * Format product data
     */
    private function formatProduct($product, $locationId = null, $fullDetails = false)
    {
        $variation = $product->variations->first();
        $stock = 0;
        
        if ($variation) {
            if ($locationId) {
                $stock = VariationLocationDetails::where('variation_id', $variation->id)
                    ->where('location_id', $locationId)
                    ->value('qty_available');
            } else {
                $stock = VariationLocationDetails::where('variation_id', $variation->id)
                    ->sum('qty_available');
            }
        }

        $formatted = [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'description' => $product->description,
            'category_id' => $product->category_id,
            'category_name' => $product->category->name ?? null,
            'unit_id' => $product->unit_id,
            'unit_name' => $product->unit->actual_name ?? null,
            'brand_id' => $product->brand_id,
            'brand_name' => $product->brand->name ?? null,
            'image' => $product->image ? asset('uploads/products/' . $product->image) : null,
            'type' => $product->type,
            'stock' => (float) $stock,
        ];

        if ($variation) {
            $formatted['price'] = (float) $variation->sell_price_inc_tax;
            $formatted['price_without_tax'] = (float) $variation->default_sell_price;
            $formatted['cost'] = (float) $variation->default_purchase_price;
        }

        if ($fullDetails) {
            $formatted['created_at'] = $product->created_at->format('Y-m-d H:i:s');
            $formatted['updated_at'] = $product->updated_at->format('Y-m-d H:i:s');
        }

        return $formatted;
    }
}

