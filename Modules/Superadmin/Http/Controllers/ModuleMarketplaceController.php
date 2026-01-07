<?php

namespace Modules\Superadmin\Http\Controllers;

use App\System;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Superadmin\Entities\ModulePrice;
use Modules\Superadmin\Entities\ModuleSubscription;
use Modules\Superadmin\Entities\Subscription;

class ModuleMarketplaceController extends Controller
{
    protected $businessUtil;
    protected $moduleUtil;

    public function __construct(BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
    {
        $this->businessUtil = $businessUtil;
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display marketplace of available modules
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $business_id = session()->get('user.business_id');
        $business = \App\Business::find($business_id);
        
        // Check if business has active package subscription
        $has_active_package_subscription = Subscription::active_subscription($business_id) ? true : false;
        
        // Get all available module prices
        $module_prices = ModulePrice::getAvailableModules();
        
        // Get active module subscriptions for this business
        $active_modules = ModuleSubscription::getActiveModulesForBusiness($business_id);
        
        // Get all modules that business has subscribed to (including expired)
        $subscribed_modules = ModuleSubscription::where('business_id', $business_id)
            ->pluck('module_name')
            ->toArray();
        
        // Get purchased modules (approved subscriptions - tidak perlu cek date range)
        $purchased_modules = [];
        if ($this->moduleUtil->isSuperadminInstalled()) {
            $module_subscriptions = ModuleSubscription::where('business_id', $business_id)
                ->where('status', 'approved')
                ->pluck('module_name')
                ->toArray();
            
            $purchased_modules = array_map('strtolower', array_unique($module_subscriptions));
        }
        
        // Get all available modules from ModuleUtil
        $all_modules = $this->moduleUtil->availableModules();
        
        return view('superadmin::module_marketplace.index')
            ->with(compact('module_prices', 'active_modules', 'subscribed_modules', 'has_active_package_subscription', 'purchased_modules', 'all_modules'));
    }
    
    /**
     * Show purchase page for a specific module
     *
     * @param  string  $module_name
     * @return \Illuminate\Http\Response
     */
    public function show($module_name)
    {
        $business_id = session()->get('user.business_id');
        
        // Check if business has active package subscription
        $has_active_package_subscription = Subscription::active_subscription($business_id) ? true : false;
        
        if (!$has_active_package_subscription) {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('error', 'Anda harus berlangganan paket terlebih dahulu sebelum dapat membeli modul.');
        }
        
        $module_price = ModulePrice::getByModuleName($module_name);
        
        if (!$module_price) {
            abort(404, 'Module not found');
        }
        
        // Check if already subscribed
        $has_active_subscription = ModuleSubscription::hasActiveSubscription($business_id, $module_name);
        
        // Get existing subscription if any
        $existing_subscription = ModuleSubscription::where('business_id', $business_id)
            ->where('module_name', $module_name)
            ->orderBy('created_at', 'desc')
            ->first();
        
        $currency = System::getCurrency();
        
        // Load module features
        $module_features_file = base_path('Modules/Superadmin/module_features.php');
        $all_module_features = [];
        if (file_exists($module_features_file)) {
            $all_module_features = require $module_features_file;
        }
        
        // Try to find module features with case-insensitive matching
        $module_name_key = null;
        foreach ($all_module_features as $key => $value) {
            if (strtolower($key) === strtolower($module_price->module_name)) {
                $module_name_key = $key;
                break;
            }
        }
        
        // Get module features or use default
        if ($module_name_key && isset($all_module_features[$module_name_key])) {
            $module_features = $all_module_features[$module_name_key];
        } else {
            // Fallback: try common variations
            $variations = [
                $module_price->module_name,
                ucfirst(strtolower($module_price->module_name)),
                strtolower($module_price->module_name),
                ucwords(strtolower($module_price->module_name))
            ];
            
            $module_features = null;
            foreach ($variations as $variation) {
                if (isset($all_module_features[$variation])) {
                    $module_features = $all_module_features[$variation];
                    break;
                }
            }
            
            // If still not found, use default
            if (!$module_features) {
                $module_features = [
                    'name' => $module_price->module_name,
                    'display_name' => $module_price->module_display_name,
                    'tagline' => 'Modul profesional untuk bisnis Anda',
                    'description' => $module_price->description ?? 'Modul profesional yang dirancang untuk meningkatkan efisiensi dan produktivitas bisnis Anda.',
                    'icon' => 'fa-cube',
                    'color' => '#667eea',
                    'features' => [],
                    'benefits' => [],
                    'use_cases' => []
                ];
            }
        }
        
        // Ensure all required keys exist
        if (!isset($module_features['features'])) {
            $module_features['features'] = [];
        }
        if (!isset($module_features['benefits'])) {
            $module_features['benefits'] = [];
        }
        if (!isset($module_features['use_cases'])) {
            $module_features['use_cases'] = [];
        }
        
        // Debug logging
        \Log::info('Module Marketplace Show', [
            'module_name' => $module_price->module_name,
            'module_display_name' => $module_price->module_display_name,
            'features_file_exists' => file_exists($module_features_file),
            'features_file_path' => $module_features_file,
            'all_module_features_keys' => array_keys($all_module_features),
            'module_features_found' => isset($module_features['features']) && count($module_features['features']) > 0,
            'features_count' => count($module_features['features'] ?? []),
            'benefits_count' => count($module_features['benefits'] ?? []),
            'use_cases_count' => count($module_features['use_cases'] ?? []),
        ]);
        
        return view('superadmin::module_marketplace.show')
            ->with(compact('module_price', 'has_active_subscription', 'existing_subscription', 'currency', 'has_active_package_subscription', 'module_features'));
    }

    /**
     * Purchase a module
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $module_name
     * @return \Illuminate\Http\Response
     */
    public function purchase(Request $request, $module_name)
    {
        $business_id = session()->get('user.business_id');
        
        // Check if business has active package subscription
        $active_package_subscription = Subscription::active_subscription($business_id);
        
        if (!$active_package_subscription) {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('error', 'Anda harus berlangganan paket terlebih dahulu sebelum dapat membeli modul. Silakan berlangganan paket di menu "Paket Langganan".');
        }
        
        $module_price = ModulePrice::getByModuleName($module_name);
        
        if (!$module_price || !$module_price->is_active) {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('error', 'Modul tidak tersedia atau tidak aktif.');
        }
        
        // Check if already has active subscription
        if (ModuleSubscription::hasActiveSubscription($business_id, $module_name)) {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'show'], [$module_name])
                ->with('error', 'Anda sudah berlangganan modul ini.');
        }
        
        try {
            $currency = System::getCurrency();
            $price = $this->businessUtil->num_uf($module_price->price, $currency);
            
            // Calculate dates
            $start_date = \Carbon::today();
            $end_date = $start_date->copy();
            
            if ($module_price->is_one_time) {
                // One-time payment - set end date far in the future (e.g., 100 years)
                $end_date->addYears(100);
            } else {
                // Subscription - add interval
                if ($module_price->interval == 'days') {
                    $end_date->addDays($module_price->interval_count);
                } elseif ($module_price->interval == 'months') {
                    $end_date->addMonths($module_price->interval_count);
                } elseif ($module_price->interval == 'years') {
                    $end_date->addYears($module_price->interval_count);
                }
            }
            
            // Create subscription record
            $subscription = ModuleSubscription::create([
                'business_id' => $business_id,
                'module_name' => $module_name,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'price' => $price,
                'interval' => $module_price->interval,
                'interval_count' => $module_price->interval_count,
                'status' => 'waiting', // Will be approved after payment
                'created_id' => auth()->id(),
            ]);
            
            // For now, auto-approve if price is 0 (free)
            if ($price == 0) {
                $subscription->status = 'approved';
                $subscription->save();
                
                // Enable module for business
                $this->enableModuleForBusiness($business_id, $module_name);
                
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                    ->with('success', 'Modul berhasil diaktifkan!');
            }
            
            // Store module subscription ID in session for payment
            session(['module_subscription_id' => $subscription->id]);
            
            // Redirect to payment page (similar to package subscription)
            // We'll use a special route that handles module subscription payment
            return redirect()
                ->route('module-subscription.pay', ['id' => $subscription->id])
                ->with('success', 'Silakan lakukan pembayaran untuk mengaktifkan modul.');
                
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'show'], [$module_name])
                ->with('error', __('messages.something_went_wrong'));
        }
    }

    /**
     * Enable module for business
     *
     * @param  int  $business_id
     * @param  string  $module_name
     * @return void
     */
    private function enableModuleForBusiness($business_id, $module_name)
    {
        $baseController = new \Modules\Superadmin\Http\Controllers\BaseController();
        $baseController->_enable_module_for_business($business_id, $module_name);
    }
}

