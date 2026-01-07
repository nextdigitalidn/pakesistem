<?php
/**
 * Script untuk cek status modul di database
 * Jalankan: php check_modules.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Ganti dengan business_id yang ingin dicek
$business_id = 1;

$business = \App\Business::find($business_id);

if (!$business) {
    echo "Business ID $business_id tidak ditemukan!\n";
    exit;
}

echo "=== CEK STATUS MODUL ===\n";
echo "Business ID: {$business->id}\n";
echo "Business Name: {$business->name}\n";
echo "\n";

$enabled_modules = $business->enabled_modules ?? [];
if (!is_array($enabled_modules)) {
    $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
}

echo "Enabled Modules dari Database:\n";
echo json_encode($enabled_modules, JSON_PRETTY_PRINT) . "\n\n";

// Cek module subscriptions
$subscriptions = \Modules\Superadmin\Entities\ModuleSubscription::where('business_id', $business_id)->get();

echo "=== MODULE SUBSCRIPTIONS ===\n";
foreach ($subscriptions as $sub) {
    echo "Module: {$sub->module_name}\n";
    echo "Status: {$sub->status}\n";
    echo "Start Date: {$sub->start_date}\n";
    echo "End Date: {$sub->end_date}\n";
    echo "---\n";
}

echo "\n=== CEK PERMISSION ===\n";
$moduleUtil = new \App\Utils\ModuleUtil();
$test_modules = ['whatsapp', 'commissions', 'accounting', 'essentials'];

foreach ($test_modules as $mod) {
    $has_permission = $moduleUtil->hasThePermissionInSubscription($business_id, $mod);
    echo "$mod: " . ($has_permission ? 'AKTIF' : 'TIDAK AKTIF') . "\n";
}

