<?php

namespace Modules\Superadmin\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Business;

class ClearModuleSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'module:clear-subscriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus semua module subscriptions dan reset enabled_modules ke default';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!$this->confirm('Apakah Anda yakin ingin menghapus semua module subscriptions?', true)) {
            $this->info('Operasi dibatalkan.');
            return 0;
        }

        try {
            DB::beginTransaction();

            // 1. Hapus semua module subscriptions
            $deleted = DB::table('module_subscriptions')->delete();
            $this->info("✓ Menghapus {$deleted} module subscriptions");

            // 2. Reset enabled_modules
            $default_modules = ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'];
            
            $businesses = Business::all();
            $updated = 0;

            foreach ($businesses as $business) {
                $current_modules = $business->enabled_modules ?? [];
                
                // Filter hanya default modules
                $filtered_modules = array_filter($current_modules, function($module) use ($default_modules) {
                    return in_array(strtolower($module), array_map('strtolower', $default_modules));
                });
                
                // Jika tidak ada default modules, set default
                if (empty($filtered_modules)) {
                    $filtered_modules = $default_modules;
                }
                
                // Normalize to lowercase
                $filtered_modules = array_map('strtolower', array_values($filtered_modules));
                
                $business->enabled_modules = $filtered_modules;
                $business->save();
                
                $updated++;
            }

            $this->info("✓ Update enabled_modules untuk {$updated} business");

            DB::commit();

            $this->newLine();
            $this->info('=== Selesai ===');
            $this->info('✓ Semua module subscriptions telah dihapus');
            $this->info('✓ Enabled modules telah di-reset ke default modules');
            $this->newLine();
            $this->info('Silakan refresh halaman atau logout/login untuk melihat perubahan.');

            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('✗ Error: ' . $e->getMessage());
            return 1;
        }
    }
}

