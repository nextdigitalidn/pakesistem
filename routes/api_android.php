<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for Android App
|--------------------------------------------------------------------------
|
| Routes specifically designed for PakeSistem Android Mobile Application
| Base URL: /api/android/
|
*/

// API Version
Route::prefix('android/v1')->group(function () {

    // ============================================
    // AUTHENTICATION
    // ============================================
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
        Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api');
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('auth:api');
    });

    // ============================================
    // DASHBOARD
    // ============================================
    Route::prefix('dashboard')->middleware('auth:api')->group(function () {
        Route::get('/stats', [DashboardController::class, 'stats']);
        Route::get('/sales-today', [DashboardController::class, 'salesToday']);
        Route::get('/top-products', [DashboardController::class, 'topProducts']);
        Route::get('/recent-transactions', [DashboardController::class, 'recentTransactions']);
        Route::get('/summary', [DashboardController::class, 'summary']);
    });

    // ============================================
    // LOCATIONS
    // ============================================
    Route::prefix('locations')->middleware('auth:api')->group(function () {
        Route::get('/', [LocationController::class, 'index']);
        Route::get('/{id}', [LocationController::class, 'show']);
        Route::get('/default', [LocationController::class, 'default']);
    });

    // ============================================
    // CATEGORIES
    // ============================================
    Route::prefix('categories')->middleware('auth:api')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::get('/{id}', [CategoryController::class, 'show']);
        Route::get('/{id}/products', [CategoryController::class, 'products']);
    });

    // ============================================
    // PRODUCTS
    // ============================================
    Route::prefix('products')->middleware('auth:api')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('/search', [ProductController::class, 'search']);
        Route::get('/barcode/{barcode}', [ProductController::class, 'byBarcode']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::get('/{id}/variations', [ProductController::class, 'variations']);
        Route::get('/featured', [ProductController::class, 'featured']);
    });

    // ============================================
    // CART (Offline Support)
    // ============================================
    Route::prefix('cart')->middleware('auth:api')->group(function () {
        Route::get('/', [CartController::class, 'getCart']);
        Route::post('/add', [CartController::class, 'addToCart']);
        Route::put('/update/{productId}', [CartController::class, 'updateQuantity']);
        Route::delete('/remove/{productId}', [CartController::class, 'removeFromCart']);
        Route::delete('/clear', [CartController::class, 'clearCart']);
        Route::post('/apply-discount', [CartController::class, 'applyDiscount']);
        Route::post('/remove-discount', [CartController::class, 'removeDiscount']);
    });

    // ============================================
    // CUSTOMERS
    // ============================================
    Route::prefix('customers')->middleware('auth:api')->group(function () {
        Route::get('/', [CustomerController::class, 'index']);
        Route::get('/search', [CustomerController::class, 'search']);
        Route::get('/{id}', [CustomerController::class, 'show']);
        Route::post('/', [CustomerController::class, 'store']);
        Route::put('/{id}', [CustomerController::class, 'update']);
        Route::get('/{id}/balance', [CustomerController::class, 'balance']);
        Route::get('/{id}/transactions', [CustomerController::class, 'transactions']);
    });

    // ============================================
    // ORDERS / SALES
    // ============================================
    Route::prefix('orders')->middleware('auth:api')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::get('/{id}', [OrderController::class, 'show']);
        Route::post('/', [OrderController::class, 'store']);
        Route::put('/{id}', [OrderController::class, 'update']);
        Route::put('/{id}/status', [OrderController::class, 'updateStatus']);
        Route::delete('/{id}', [OrderController::class, 'destroy']);
        Route::get('/{id}/invoice', [OrderController::class, 'invoice']);
        Route::get('/statuses', [OrderController::class, 'statuses']);
    });

    // ============================================
    // PAYMENTS
    // ============================================
    Route::prefix('payments')->middleware('auth:api')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('/{id}', [PaymentController::class, 'show']);
        Route::post('/', [PaymentController::class, 'store']);
        Route::get('/methods', [PaymentController::class, 'methods']);
        Route::post('/cash', [PaymentController::class, 'cash']);
        Route::post('/transfer', [PaymentController::class, 'transfer']);
        Route::post('/card', [PaymentController::class, 'card']);
        Route::get('/order/{orderId}', [PaymentController::class, 'byOrder']);
    });

    // ============================================
    // REPORTS
    // ============================================
    Route::prefix('reports')->middleware('auth:api')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales']);
        Route::get('/sales/daily', [ReportController::class, 'dailySales']);
        Route::get('/sales/weekly', [ReportController::class, 'weeklySales']);
        Route::get('/sales/monthly', [ReportController::class, 'monthlySales']);
        Route::get('/products', [ReportController::class, 'products']);
        Route::get('/customers', [ReportController::class, 'customers']);
        Route::get('/payments', [ReportController::class, 'payments']);
    });

    // ============================================
    // SETTINGS
    // ============================================
    Route::prefix('settings')->middleware('auth:api')->group(function () {
        Route::get('/business', [DashboardController::class, 'businessSettings']);
        Route::get('/pos', [DashboardController::class, 'posSettings']);
        Route::get('/taxes', [DashboardController::class, 'taxes']);
    });
});

