<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends ApiController
{
    /**
     * Get all categories
     * GET /api/android/v1/categories
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $type = $request->get('type', 'product'); // 'product' or 'expense'
        $parentOnly = $request->get('parent_only', false);

        $query = Category::where('business_id', $businessId)
            ->where('category_type', $type)
            ->where('is_active', 1);

        if ($parentOnly) {
            $query->whereNull('parent_id');
        }

        $categories = $query->orderBy('name', 'asc')->get();

        $formattedCategories = $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->short_code,
                'description' => $category->description,
                'parent_id' => $category->parent_id,
                'parent_name' => $category->parent->name ?? null,
                'image' => $category->image ? asset('uploads/categories/' . $category->image) : null,
                'color' => $category->color,
            ];
        });

        return $this->successResponse([
            'categories' => $formattedCategories,
            'count' => $formattedCategories->count(),
        ], 'Categories retrieved successfully');
    }

    /**
     * Get category details
     * GET /api/android/v1/categories/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $category = Category::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$category) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        return $this->successResponse([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->short_code,
                'description' => $category->description,
                'parent_id' => $category->parent_id,
                'parent_name' => $category->parent->name ?? null,
                'image' => $category->image ? asset('uploads/categories/' . $category->image) : null,
                'color' => $category->color,
                'created_at' => $category->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $category->updated_at->format('Y-m-d H:i:s'),
            ],
        ], 'Category details');
    }

    /**
     * Get products by category
     * GET /api/android/v1/categories/{id}/products
     */
    public function products(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);

        // Verify category exists
        $category = Category::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$category) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        // Get category and its children IDs
        $categoryIds = Category::where('business_id', $businessId)
            ->where('is_active', 1)
            ->where(function ($q) use ($id) {
                $q->where('id', $id)
                  ->orWhere('parent_id', $id);
            })
            ->pluck('id')
            ->toArray();

        $query = \App\Product::where('business_id', $businessId)
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->with(['category', 'unit']);

        // Filter by location if provided
        if ($locationId) {
            $query->whereHas('product_locations', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        $products = $query->orderBy('name', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedProducts = $products->getCollection()->map(function ($product) {
            $variation = $product->variations->first();
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'description' => $product->description,
                'category_id' => $product->category_id,
                'category_name' => $product->category->name ?? null,
                'unit_id' => $product->unit_id,
                'unit_name' => $product->unit->actual_name ?? null,
                'image' => $product->image ? asset('uploads/products/' . $product->image) : null,
                'price' => $variation ? (float) $variation->sell_price_inc_tax : 0,
                'price_without_tax' => $variation ? (float) $variation->default_sell_price : 0,
                'cost' => $variation ? (float) $variation->default_purchase_price : 0,
                'stock' => $variation ? \App\VariationLocationDetails::where('variation_id', $variation->id)->sum('qty_available') : 0,
                'type' => $product->type,
            ];
        });

        return $this->successResponse([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
            'products' => $formattedProducts,
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ], 'Products by category');
    }

    /**
     * Create new category (optional)
     * POST /api/android/v1/categories
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:product,expense',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'short_code' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Verify parent category belongs to same business
        if ($request->parent_id) {
            $parent = Category::where('business_id', $businessId)
                ->where('id', $request->parent_id)
                ->first();

            if (!$parent) {
                return $this->errorResponse('Parent category tidak ditemukan');
            }
        }

        $category = Category::create([
            'business_id' => $businessId,
            'name' => $request->name,
            'short_code' => $request->short_code,
            'parent_id' => $request->parent_id,
            'category_type' => $request->type,
            'description' => $request->description,
            'color' => $request->color,
            'is_active' => 1,
        ]);

        return $this->successResponse([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
        ], 'Kategori berhasil dibuat', 201);
    }

    /**
     * Update category (optional)
     * PUT /api/android/v1/categories/{id}
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $category = Category::where('business_id', $businessId)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'short_code' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $category->update($request->only(['name', 'parent_id', 'description', 'short_code', 'color']));

        return $this->successResponse([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
        ], 'Kategori berhasil diperbarui');
    }

    /**
     * Delete category (optional)
     * DELETE /api/android/v1/categories/{id}
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $category = Category::where('business_id', $businessId)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        // Check if category has products
        $productCount = \App\Product::where('category_id', $id)->count();
        if ($productCount > 0) {
            return $this->errorResponse('Kategori tidak dapat dihapus karena masih memiliki produk');
        }

        // Check if category has child categories
        $childCount = Category::where('parent_id', $id)->count();
        if ($childCount > 0) {
            return $this->errorResponse('Kategori tidak dapat dihapus karena masih memiliki sub-kategori');
        }

        $category->delete();

        return $this->successResponse(null, 'Kategori berhasil dihapus');
    }
}

