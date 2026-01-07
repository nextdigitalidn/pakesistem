<?php

namespace App\Http\Middleware;

use App\Business;
use App\Utils\BusinessUtil;
use Closure;
use Illuminate\Support\Facades\Auth;

class SetSessionData
{
    /**
     * Checks if session data is set or not for a user. If data is not set then set it.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! $request->session()->has('user')) {
            $business_util = new BusinessUtil;

            $user = Auth::user();
            $session_data = ['id' => $user->id,
                'surname' => $user->surname,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'business_id' => $user->business_id,
                'language' => $user->language,
            ];
            $business = Business::findOrFail($user->business_id);

            $currency = $business->currency;
            $currency_data = ['id' => $currency->id,
                'code' => $currency->code,
                'symbol' => $currency->symbol,
                'thousand_separator' => $currency->thousand_separator,
                'decimal_separator' => $currency->decimal_separator,
            ];

            $request->session()->put('user', $session_data);
            $request->session()->put('business', $business);
            $request->session()->put('currency', $currency_data);

            //set current financial year to session
            $financial_year = $business_util->getCurrentFinancialYear($business->id);
            $request->session()->put('financial_year', $financial_year);
        } else {
            // SELALU refresh business data dari database untuk pastikan enabled_modules up-to-date
            $user = Auth::user();
            if ($user && $request->session()->has('user.business_id')) {
                $business_id = $request->session()->get('user.business_id');
                $business = Business::find($business_id);
                
                if ($business) {
                    // Get enabled_modules dari database
                    $enabled_modules = $business->enabled_modules ?? [];
                    if (!is_array($enabled_modules)) {
                        $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
                    }
                    $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
                    
                    // PASTIKAN: Default modules selalu ada (termasuk add_sale dan pos_sale untuk menu penjualan)
                    $default_modules = ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'];
                    $needs_update = false;
                    foreach ($default_modules as $default_module) {
                        if (!in_array(strtolower($default_module), $enabled_modules)) {
                            $enabled_modules[] = strtolower($default_module);
                            $needs_update = true;
                        }
                    }
                    
                    // JANGAN auto-sync modul yang sudah dibeli ke enabled_modules
                    // enabled_modules di database adalah sumber kebenaran
                    // Jika user menonaktifkan modul, itu harus dihormati
                    // Modul baru akan di-enable otomatis saat purchase melalui _enable_module_for_business
                    
                    // Update session dengan data terbaru
                    $request->session()->put('business', $business);
                    $request->session()->put('business.enabled_modules', $enabled_modules);
                }
            }
        }

        return $next($request);
    }
}
