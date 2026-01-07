<?php

// use App\Http\Controllers\BusinessController;
// use App\Http\Controllers\Modules;
// use Illuminate\Support\Facades\Route;

Route::get('/pricing', [Modules\Superadmin\Http\Controllers\PricingController::class, 'index'])->name('pricing');

// Payment gateway callbacks and returns (no auth required)
Route::match(['get', 'post'], '/subscription/ipay88-callback', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'ipay88Callback'])->name('superadmin.ipay88.callback');
Route::match(['get', 'post'], '/subscription/ipay88-return', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'ipay88Return'])->name('superadmin.ipay88.return');
Route::match(['get', 'post'], '/subscription/tripay-callback', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'tripayCallback'])->name('superadmin.tripay.callback');

// Module Subscription iPay88 callbacks and returns
Route::match(['get', 'post'], '/module-subscription/ipay88-callback', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'ipay88Callback'])->name('module-subscription.ipay88.callback');
Route::match(['get', 'post'], '/module-subscription/ipay88-return', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'ipay88Return'])->name('module-subscription.ipay88.return');

// Subscription payment routes sudah dipindahkan ke routes/web.php agar terdaftar lebih awal
// Route ini dihapus dari sini untuk menghindari duplikasi

Route::middleware('web', 'auth', 'language', 'AdminSidebarMenu', 'superadmin')->prefix('superadmin')->group(function () {
    Route::get('/install', [Modules\Superadmin\Http\Controllers\InstallController::class, 'index']);
    Route::get('/install/update', [Modules\Superadmin\Http\Controllers\InstallController::class, 'update']);
    Route::get('/install/uninstall', [Modules\Superadmin\Http\Controllers\InstallController::class, 'uninstall']);

    Route::get('/', [Modules\Superadmin\Http\Controllers\SuperadminController::class, 'index']);
    Route::get('/stats', [Modules\Superadmin\Http\Controllers\SuperadminController::class, 'stats']);

    Route::get('/{business_id}/toggle-active/{is_active}', [Modules\Superadmin\Http\Controllers\BusinessController::class, 'toggleActive']);
    Route::post('/{business_id}/update-enabled-modules', [Modules\Superadmin\Http\Controllers\BusinessController::class, 'updateEnabledModules'])->name('superadmin.business.update-enabled-modules');

    Route::get('/users/{business_id}', [Modules\Superadmin\Http\Controllers\BusinessController::class, 'usersList']);
    Route::post('/update-password', [Modules\Superadmin\Http\Controllers\BusinessController::class, 'updatePassword']);

    Route::resource('/business', Modules\Superadmin\Http\Controllers\BusinessController::class);
    Route::get('/business/{id}/destroy', [Modules\Superadmin\Http\Controllers\BusinessController::class, 'destroy']);

    Route::resource('/packages', 'Modules\Superadmin\Http\Controllers\PackagesController');
    Route::get('/packages/{id}/destroy', [Modules\Superadmin\Http\Controllers\PackagesController::class, 'destroy']);

    Route::resource('/module-prices', 'Modules\Superadmin\Http\Controllers\ModulePricesController');
    Route::get('/module-prices/{id}/destroy', [Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'destroy']);

    Route::get('/settings', [Modules\Superadmin\Http\Controllers\SuperadminSettingsController::class, 'edit']);
    Route::put('/settings', [Modules\Superadmin\Http\Controllers\SuperadminSettingsController::class, 'update']);
    Route::get('/edit-subscription/{id}', [Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController::class, 'editSubscription']);
    Route::post('/update-subscription', [Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController::class, 'updateSubscription']);
    Route::get('/superadmin-subscription/{id}/detail', [Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController::class, 'showDetail'])->name('superadmin-subscription.detail');
    Route::resource('/superadmin-subscription', 'Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController');
    
    // Subscription payment routes (with superadmin prefix) - MUST be before resource route
    Route::get('/subscription/{package_id}/pay/{duration?}', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'])->where(['package_id' => '[0-9]+', 'duration' => 'monthly|yearly'])->name('superadmin.subscription.pay');
    Route::any('/subscription/{package_id}/confirm/{duration?}', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'confirm'])->where(['package_id' => '[0-9]+', 'duration' => 'monthly|yearly'])->name('subscription-confirm');
    Route::get('/subscription/{package_id}/bank-transfer-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferCheckout'])->where('package_id', '[0-9]+')->name('superadmin.bank-transfer.checkout');
    Route::get('/subscription/bank-transfer-instruction/{id}', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferInstruction'])->where('id', '[0-9]+')->name('superadmin.bank-transfer.instruction');
    Route::get('/subscription/bank-transfer-confirm-whatsapp/{id}', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferConfirmWhatsapp'])->where('id', '[0-9]+')->name('superadmin.bank-transfer.confirm-whatsapp');
    Route::get('/subscription/{package_id}/ipay88-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'ipay88Checkout'])->where('package_id', '[0-9]+')->name('superadmin.subscription.ipay88-checkout');
    Route::get('/subscription/{package_id}/tripay-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'tripayCheckout'])->where('package_id', '[0-9]+');
    Route::get('/all-subscriptions', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'allSubscriptions']);
    Route::resource('/subscription', 'Modules\Superadmin\Http\Controllers\SubscriptionController')->except(['show']); // Exclude show to avoid conflict
    
    // Module Subscriptions Routes
    Route::get('/module-subscriptions', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionsController::class, 'index'])->name('module-subscriptions.index');
    Route::post('/module-subscriptions/{id}/approve', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionsController::class, 'approve'])->name('module-subscriptions.approve');
    Route::post('/module-subscriptions/{id}/decline', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionsController::class, 'decline'])->name('module-subscriptions.decline');

    Route::get('/communicator', [Modules\Superadmin\Http\Controllers\CommunicatorController::class, 'index']);
    Route::post('/communicator/send', [Modules\Superadmin\Http\Controllers\CommunicatorController::class, 'send']);
    Route::get('/communicator/get-history', [Modules\Superadmin\Http\Controllers\CommunicatorController::class, 'getHistory']);

    Route::resource('/frontend-pages', 'Modules\Superadmin\Http\Controllers\PageController');
});

Route::middleware('web', 'SetSessionData', 'auth', 'language', 'timezone', 'AdminSidebarMenu')->group(function () {
    // Routes related to paypal checkout
    Route::get('/subscription/{package_id}/paypal-express-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'paypalExpressCheckout']);

    Route::get('/subscription/post-flutterwave-payment', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'postFlutterwavePaymentCallback']);

    Route::post('/subscription/pay-stack', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'getRedirectToPaystack']);
    Route::get('/subscription/post-payment-pay-stack-callback', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'postPaymentPaystackCallback']);

    // iPay88 & Tripay - Route ini sudah didefinisikan di routes/web.php dengan name 'subscription.ipay88-checkout'
    // Route::get('/subscription/{package_id}/ipay88-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'ipay88Checkout']);
    // Route::get('/subscription/{package_id}/tripay-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'tripayCheckout']);
    
    // Bank Transfer - Route ini sudah didefinisikan di routes/web.php dengan name 'subscription.bank-transfer-checkout'
    // Route::get('/subscription/{package_id}/bank-transfer-checkout', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferCheckout']);
    Route::get('/subscription/{package_id}/bank-transfer-confirm', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferConfirm']);

    // Routes related to pesapal checkout
    Route::get('/subscription/{package_id}/pesapal-callback', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pesapalCallback'])->name('pesapalCallback');

    // These routes are already defined in the superadmin prefix group above, so we don't need them here
    // Route::get('/subscription/{package_id}/pay/{duration?}', ...) - already in superadmin group
    // Route::any('/subscription/{package_id}/confirm', ...) - already in superadmin group
    Route::get('/all-subscriptions', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'allSubscriptions']);

    Route::get('/subscription/{package_id}/register-pay', [Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'registerPay'])->name('register-pay');

    Route::resource('/subscription', 'Modules\Superadmin\Http\Controllers\SubscriptionController')->except(['show']); // Exclude show to avoid conflict with /subscription/{package_id}/pay

    // Module Marketplace Routes
    Route::get('/module-marketplace', [Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])->name('module-marketplace');
    Route::get('/module-marketplace/{module_name}', [Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'show'])->name('module-marketplace.show');
    Route::post('/module-marketplace/{module_name}/purchase', [Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'purchase'])->name('module-marketplace.purchase');
    
    // Module Subscription Payment Routes
    Route::get('/module-subscription/{id}/pay', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'pay'])->name('module-subscription.pay');
    Route::post('/module-subscription/{id}/confirm', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'confirm'])->name('module-subscription.confirm');
    Route::get('/module-subscription/{id}/offline-confirm', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'offlineConfirm'])->name('module-subscription.offline-confirm');
    Route::post('/module-subscription/{id}/offline-confirm', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'offlineConfirmSubmit'])->name('module-subscription.offline-confirm-submit');
    Route::get('/module-subscription/{id}/ipay88-checkout', [Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'ipay88Checkout'])->where('id', '[0-9]+')->name('module-subscription.ipay88-checkout');
});

Route::get('/page/{slug}', [Modules\Superadmin\Http\Controllers\PageController::class, 'showPage'])->name('frontend-pages');
