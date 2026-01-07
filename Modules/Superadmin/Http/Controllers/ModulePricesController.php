<?php

namespace Modules\Superadmin\Http\Controllers;

use App\System;
use App\Utils\BusinessUtil;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Superadmin\Entities\ModulePrice;

class ModulePricesController extends Controller
{
    protected $businessUtil;

    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    /**
     * Display a listing of module prices.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        $module_prices = ModulePrice::orderBy('sort_order')
            ->orderBy('module_display_name')
            ->get();

        // Get all available modules from the system
        $available_modules = $this->getAvailableModulesList();

        return view('superadmin::module_prices.index')
            ->with(compact('module_prices', 'available_modules'));
    }

    /**
     * Show the form for creating a new module price.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        $intervals = ['days' => __('lang_v1.days'), 'months' => __('lang_v1.months'), 'years' => __('lang_v1.years')];
        $currency = System::getCurrency();
        $available_modules = $this->getAvailableModulesList();
        $module_descriptions = require __DIR__ . '/../../module_descriptions.php';

        return view('superadmin::module_prices.create')
            ->with(compact('intervals', 'currency', 'available_modules', 'module_descriptions'));
    }

    /**
     * Store a newly created module price.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only([
                'module_name',
                'module_display_name',
                'description',
                'price',
                'interval',
                'interval_count',
                'is_active',
                'is_one_time',
                'sort_order',
            ]);

            $currency = System::getCurrency();
            $input['price'] = $this->businessUtil->num_uf($input['price'], $currency);
            $input['is_active'] = empty($input['is_active']) ? 0 : 1;
            $input['is_one_time'] = empty($input['is_one_time']) ? 0 : 1;
            $input['interval_count'] = !empty($input['interval_count']) ? $input['interval_count'] : 1;

            // Check if module_name already exists (including soft-deleted records)
            $existing = ModulePrice::withTrashed()->where('module_name', $input['module_name'])->first();
            
            if ($existing) {
                // If it's soft-deleted, permanently delete it first
                if ($existing->trashed()) {
                    $existing->forceDelete();
                } else {
                    // If it's not deleted, it's a duplicate
                    $output = ['success' => 0,
                        'msg' => __('lang_v1.module_price_already_exists'),
                    ];
                    return redirect()
                        ->action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'index'])
                        ->with('status', $output);
                }
            }
            
            // Create new module price
            $module_price = ModulePrice::create($input);

            $output = ['success' => 1,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            
            // Check for duplicate entry error
            if ($e->getCode() == '23000' && strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $output = ['success' => 0,
                    'msg' => __('lang_v1.module_price_already_exists'),
                ];
            } else {
                $output = ['success' => 0,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()
            ->action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'index'])
            ->with('status', $output);
    }

    /**
     * Show the form for editing the specified module price.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        $module_price = ModulePrice::findOrFail($id);
        $intervals = ['days' => __('lang_v1.days'), 'months' => __('lang_v1.months'), 'years' => __('lang_v1.years')];
        $currency = System::getCurrency();
        $available_modules = $this->getAvailableModulesList();
        $module_descriptions = require __DIR__ . '/../../module_descriptions.php';

        return view('superadmin::module_prices.edit')
            ->with(compact('module_price', 'intervals', 'currency', 'available_modules', 'module_descriptions'));
    }

    /**
     * Update the specified module price.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $module_price = ModulePrice::findOrFail($id);

            $input = $request->only([
                'module_name',
                'module_display_name',
                'description',
                'price',
                'interval',
                'interval_count',
                'is_active',
                'is_one_time',
                'sort_order',
            ]);

            $currency = System::getCurrency();
            $input['price'] = $this->businessUtil->num_uf($input['price'], $currency);
            $input['is_active'] = empty($input['is_active']) ? 0 : 1;
            $input['is_one_time'] = empty($input['is_one_time']) ? 0 : 1;
            $input['interval_count'] = !empty($input['interval_count']) ? $input['interval_count'] : 1;
            
            // Auto-fill description if empty
            if (empty($input['description'])) {
                $input['description'] = $this->getDefaultModuleDescription($input['module_name']);
            }

            // Check if module_name already exists for another record
            if ($input['module_name'] != $module_price->module_name && 
                ModulePrice::where('module_name', $input['module_name'])->where('id', '!=', $id)->exists()) {
                $output = ['success' => 0,
                    'msg' => __('lang_v1.module_price_already_exists'),
                ];
            } else {
                $module_price->update($input);

                $output = ['success' => 1,
                    'msg' => __('lang_v1.success'),
                ];
            }
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            
            // Check for duplicate entry error
            if ($e->getCode() == '23000' && strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $output = ['success' => 0,
                    'msg' => __('lang_v1.module_price_already_exists'),
                ];
            } else {
                $output = ['success' => 0,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()
            ->action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'index'])
            ->with('status', $output);
    }

    /**
     * Remove the specified module price.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $module_price = ModulePrice::findOrFail($id);
            
            // Use forceDelete to permanently delete from database
            // This ensures the unique constraint won't conflict with soft-deleted records
            $module_price->forceDelete();

            $output = ['success' => 1,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()
            ->action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'index'])
            ->with('status', $output);
    }

    /**
     * Get list of available modules in the system
     *
     * @return array
     */
    private function getAvailableModulesList()
    {
        $modules = [
            'Accounting' => 'Accounting',
            'AssetManagement' => 'Asset Management',
            'Commissions' => 'Commissions',
            'Connector' => 'Connector/API',
            'Essentials' => 'Essentials',
            'ProductCatalogue' => 'Product Catalogue',
            'Project' => 'Project',
            'Repair' => 'Repair',
            'Superadmin' => 'Superadmin',
            'WhatsApp' => 'WhatsApp',
            'Woocommerce' => 'Woocommerce',
        ];

        return $modules;
    }

    /**
     * Get default description for a module
     *
     * @param  string  $module_name
     * @return string|null
     */
    private function getDefaultModuleDescription($module_name)
    {
        $descriptions = require __DIR__ . '/../../module_descriptions.php';
        return $descriptions[$module_name] ?? null;
    }
}

