<?php
/**
 * Script untuk sync SEMUA modul yang sudah dibeli (status approved) ke enabled_modules
 * Jalankan: php fix_approved_modules.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== SYNC ALL APPROVED MODULES TO enabled_modules ===\n\n";

// Get semua business yang punya module subscriptions approved
$all_businesses = \App\Business::all();

$total_fixed = 0;
$total_businesses = 0;

foreach ($all_businesses as $business) {
    $approved_subscriptions = \Modules\Superadmin\Entities\ModuleSubscription::where('business_id', $business->id)
        ->where('status', 'approved')
        ->get();
    
    if ($approved_subscriptions->isEmpty()) {
        continue;
    }
    
    $total_businesses++;
    echo "Business: {$business->name} (ID: {$business->id})\n";
    
    $enabled_modules = $business->enabled_modules ?? [];
    if (!is_array($enabled_modules)) {
        $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
    }
    $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
    
    $before_count = count($enabled_modules);
    
    foreach ($approved_subscriptions as $subscription) {
        $module_name = strtolower($subscription->module_name);
        if (!in_array($module_name, $enabled_modules)) {
            $enabled_modules[] = $module_name;
            echo "  + Menambahkan: $module_name\n";
            $total_fixed++;
        }
    }
    
    if (count($enabled_modules) > $before_count) {
        $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
        $business->enabled_modules = $enabled_modules;
        $business->save();
        echo "  ✓ Updated: " . count($enabled_modules) . " modules\n";
    } else {
        echo "  ✓ Sudah sync (no changes)\n";
    }
    echo "\n";
}

echo "=== SELESAI ===\n";
echo "Total business yang diproses: $total_businesses\n";
echo "Total modul yang ditambahkan: $total_fixed\n";

