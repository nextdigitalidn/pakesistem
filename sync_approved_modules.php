<?php
/**
 * Script untuk sync modul yang sudah dibeli (status approved) ke enabled_modules
 * Jalankan: php sync_approved_modules.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== SYNC APPROVED MODULES TO enabled_modules ===\n\n";

$subscriptions = \Modules\Superadmin\Entities\ModuleSubscription::where('status', 'approved')
    ->get()
    ->groupBy('business_id');

$total_fixed = 0;

foreach ($subscriptions as $business_id => $business_subscriptions) {
    $business = \App\Business::find($business_id);
    
    if (!$business) {
        echo "Business ID $business_id tidak ditemukan, skip...\n";
        continue;
    }
    
    echo "Business: {$business->name} (ID: $business_id)\n";
    
    $enabled_modules = $business->enabled_modules ?? [];
    if (!is_array($enabled_modules)) {
        $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
    }
    $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
    
    echo "  Enabled modules sebelum: " . implode(', ', $enabled_modules) . "\n";
    
    $needs_update = false;
    foreach ($business_subscriptions as $subscription) {
        $module_name = strtolower($subscription->module_name);
        if (!in_array($module_name, $enabled_modules)) {
            $enabled_modules[] = $module_name;
            $needs_update = true;
            echo "  + Menambahkan modul: $module_name\n";
            $total_fixed++;
        } else {
            echo "  ✓ Modul sudah ada: $module_name\n";
        }
    }
    
    if ($needs_update) {
        $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
        $business->enabled_modules = $enabled_modules;
        $business->save();
        echo "  ✓ Database updated\n";
    }
    
    echo "\n";
}

echo "=== SELESAI ===\n";
echo "Total modul yang ditambahkan: $total_fixed\n";

