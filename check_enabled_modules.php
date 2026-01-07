<?php
/**
 * Script untuk cek dan fix enabled_modules
 * Jalankan: php check_enabled_modules.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$business_id = 1; // Ganti dengan business_id yang ingin dicek

$business = \App\Business::find($business_id);

if (!$business) {
    echo "Business ID $business_id tidak ditemukan!\n";
    exit;
}

echo "=== CEK ENABLED MODULES ===\n";
echo "Business ID: {$business->id}\n";
echo "Business Name: {$business->name}\n\n";

$enabled_modules = $business->enabled_modules ?? [];
if (!is_array($enabled_modules)) {
    $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
}

echo "Enabled Modules dari Database:\n";
print_r($enabled_modules);
echo "\n";

// Cek module subscriptions yang approved
$subscriptions = \Modules\Superadmin\Entities\ModuleSubscription::where('business_id', $business_id)
    ->where('status', 'approved')
    ->get();

echo "=== MODULE SUBSCRIPTIONS (APPROVED) ===\n";
$missing_modules = [];
foreach ($subscriptions as $sub) {
    $module_name_lower = strtolower($sub->module_name);
    echo "Module: {$sub->module_name} (status: {$sub->status})\n";
    
    if (!in_array($module_name_lower, array_map('strtolower', $enabled_modules))) {
        $missing_modules[] = $module_name_lower;
        echo "  ⚠️  MODUL INI TIDAK ADA DI enabled_modules!\n";
    } else {
        echo "  ✓ Modul sudah ada di enabled_modules\n";
    }
    echo "\n";
}

// Fix: Tambahkan modul yang missing
if (!empty($missing_modules)) {
    echo "=== FIX: Menambahkan modul yang missing ===\n";
    $baseController = new \Modules\Superadmin\Http\Controllers\BaseController();
    
    foreach ($missing_modules as $module) {
        echo "Menambahkan modul: $module\n";
        $baseController->_enable_module_for_business($business_id, $module);
    }
    
    // Refresh business
    $business->refresh();
    $enabled_modules_after = $business->enabled_modules ?? [];
    
    echo "\nEnabled Modules SETELAH FIX:\n";
    print_r($enabled_modules_after);
} else {
    echo "✓ Semua modul sudah ada di enabled_modules\n";
}

