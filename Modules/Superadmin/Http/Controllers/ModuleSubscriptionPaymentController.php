<?php

namespace Modules\Superadmin\Http\Controllers;

use App\System;
use App\Utils\BusinessUtil;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Superadmin\Entities\ModulePrice;
use Modules\Superadmin\Entities\ModuleSubscription;

class ModuleSubscriptionPaymentController extends BaseController
{
    protected $businessUtil;

    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    /**
     * Show payment form for module subscription
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function pay($id)
    {
        if (! auth()->user()->can('superadmin.access_package_subscriptions')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $module_subscription = ModuleSubscription::where('id', $id)
            ->where('business_id', $business_id)
            ->firstOrFail();

        if ($module_subscription->status == 'approved') {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('success', 'Modul sudah aktif!');
        }

        $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
        
        if (!$module_price) {
            abort(404, 'Module price not found');
        }

        // Only iPay88 for module subscriptions (no manual transfer)
        $gateways = $this->_module_payment_gateways();
        $currency = System::getCurrency();

        return view('superadmin::module_marketplace.payment')
            ->with(compact('module_subscription', 'module_price', 'gateways', 'currency'));
    }

    /**
     * Returns the list of payment gateways for module subscriptions
     * Only iPay88 is available (no manual transfer)
     *
     * @return array
     */
    protected function _module_payment_gateways()
    {
        $gateways = [];

        // Only iPay88 for module subscriptions
        if (config('ipay88.merchant_code') && config('ipay88.merchant_key')) {
            $gateways['ipay88'] = 'iPay88 Indonesia';
        }

        return $gateways;
    }

    /**
     * Confirm payment for module subscription
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function confirm($id, Request $request)
    {
        if (! auth()->user()->can('superadmin.access_package_subscriptions')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $business_id = request()->session()->get('user.business_id');
            $module_subscription = ModuleSubscription::where('id', $id)
                ->where('business_id', $business_id)
                ->firstOrFail();

            if ($module_subscription->status == 'approved') {
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                    ->with('success', 'Modul sudah aktif!');
            }

            $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
            
            if (!$module_price) {
                abort(404, 'Module price not found');
            }

            $gateway = request()->gateway;
            
            // Only iPay88 is allowed for module subscriptions
            if ($gateway != 'ipay88') {
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'pay'], [$id])
                    ->with('error', 'Metode pembayaran tidak valid. Hanya iPay88 yang tersedia untuk pembayaran modul.');
            }
            
            // Generate unique transaction ID
            $payment_transaction_id = 'MOD-' . strtoupper(substr($module_subscription->module_name, 0, 3)) . '-' . $id . '-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Handle iPay88 payment - redirect to checkout
            DB::commit();
            return redirect()
                ->route('module-subscription.ipay88-checkout', ['id' => $id]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'pay'], [$id])
                ->with('error', __('messages.something_went_wrong'));
        }
    }

    /**
     * Show offline payment confirmation page
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function offlineConfirm($id)
    {
        if (! auth()->user()->can('superadmin.access_package_subscriptions')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $module_subscription = ModuleSubscription::where('id', $id)
            ->where('business_id', $business_id)
            ->firstOrFail();

        if ($module_subscription->status == 'approved') {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('success', 'Modul sudah aktif!');
        }

        $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
        
        if (!$module_price) {
            abort(404, 'Module price not found');
        }

        // Get offline payment details from system settings
        $offline_payment_details = System::getProperty('offline_payment_details');
        
        // Generate unique payment amount (add last 3 digits of subscription ID)
        $unique_amount = $module_price->price + ($id % 1000);
        
        // Get payment transaction ID from subscription or generate new one
        $payment_transaction_id = $module_subscription->payment_transaction_id;
        if (empty($payment_transaction_id)) {
            $payment_transaction_id = 'MOD-' . strtoupper(substr($module_subscription->module_name, 0, 3)) . '-' . $id . '-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $module_subscription->update(['payment_transaction_id' => $payment_transaction_id]);
        }

        $currency = System::getCurrency();

        return view('superadmin::module_marketplace.offline_confirm')
            ->with(compact('module_subscription', 'module_price', 'offline_payment_details', 'unique_amount', 'payment_transaction_id', 'currency'));
    }

    /**
     * Submit offline payment confirmation
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function offlineConfirmSubmit($id, Request $request)
    {
        if (! auth()->user()->can('superadmin.access_package_subscriptions')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $business_id = request()->session()->get('user.business_id');
            $module_subscription = ModuleSubscription::where('id', $id)
                ->where('business_id', $business_id)
                ->firstOrFail();

            if ($module_subscription->status == 'approved') {
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                    ->with('success', 'Modul sudah aktif!');
            }

            // Generate payment transaction ID if not exists
            $payment_transaction_id = $module_subscription->payment_transaction_id;
            if (empty($payment_transaction_id)) {
                $payment_transaction_id = 'MOD-' . strtoupper(substr($module_subscription->module_name, 0, 3)) . '-' . $id . '-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $module_subscription->update(['payment_transaction_id' => $payment_transaction_id]);
            }

            // Untuk transfer manual, auto-approve dan aktifkan modul langsung
            $gateway = $module_subscription->paid_via ?: 'offline';
            
            // Auto-approve setelah konfirmasi manual transfer
            $this->_approve_module_subscription($id, $gateway, $payment_transaction_id);
            
            DB::commit();

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('success', 'Modul berhasil diaktifkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            return redirect()
                ->route('module-subscription.offline-confirm', ['id' => $id])
                ->with('error', __('messages.something_went_wrong'));
        }
    }

    /**
     * iPay88 Checkout for module subscription
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ipay88Checkout($id, Request $request)
    {
        if (config('app.env') == 'demo') {
            return back()->with('status', ['success' => 0, 'msg' => 'Feature disabled in demo!!']);
        }

        if (! auth()->user()->can('superadmin.access_package_subscriptions')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $user_id = request()->session()->get('user.id');
        $user = request()->session()->get('user');

        $module_subscription = ModuleSubscription::where('id', $id)
            ->where('business_id', $business_id)
            ->firstOrFail();

        if ($module_subscription->status == 'approved') {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])
                ->with('success', 'Modul sudah aktif!');
        }

        $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
        
        if (!$module_price) {
            abort(404, 'Module price not found');
        }

        $merchant_code = config('ipay88.merchant_code');
        $merchant_key = config('ipay88.merchant_key');
        $currency = config('ipay88.currency');
        $is_sandbox = config('ipay88.sandbox');

        // RefNo format: MOD-{module_name_short}-{subscription_id}-{timestamp}-{random}
        $timestamp = time();
        $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $module_short = strtoupper(substr($module_subscription->module_name, 0, 3));
        $ref_no = 'MOD-' . $module_short . '-' . $id . '-' . $timestamp . '-' . $random;
        
        // Store all info in cache for retrieval in callback/return (valid for 1 hour)
        \Cache::put('ipay88_module_info_' . $ref_no, [
            'module_subscription_id' => $id,
            'business_id' => $business_id,
            'user_id' => $user_id,
            'module_name' => $module_subscription->module_name,
        ], now()->addHour());
        
        // Amount must be integer (Sen) for iPay88 Classic/Redirect
        $amount = (string) ((int) round($module_price->price * 100));
        
        $signature_string = $merchant_key . $merchant_code . $ref_no . $amount . $currency;
        $signature = base64_encode(sha1($signature_string, true)); // SHA1 Base64 as per user requirement for Classic

        // Get from System settings (bisa di-set via superadmin)
        $system_response_url = System::getProperty('ipay88_response_url');
        $system_return_url = System::getProperty('ipay88_return_url');

        $response_url = !empty($system_response_url) 
            ? $system_response_url 
            : route('module-subscription.ipay88.return');
        
        $backend_url = !empty($system_response_url)
            ? $system_response_url
            : route('module-subscription.ipay88.callback');

        $payment_url = $is_sandbox 
            ? 'https://sandbox.ipay88.co.id/epayment/entry.asp'
            : 'https://payment.ipay88.co.id/epayment/entry.asp';

        $data = [
            'payment_url' => $payment_url,
            'merchant_code' => $merchant_code,
            'ref_no' => $ref_no,
            'amount' => $amount,
            'currency' => $currency,
            'prod_desc' => 'Module: ' . $module_price->module_display_name,
            'user_name' => preg_replace('/[^a-zA-Z0-9 ]/', '', $user['first_name'] . ' ' . $user['last_name']),
            'user_email' => $user['email'] ?: 'noreply@ndxpos.com',
            'user_contact' => $user['contact_number'] ?? '081234567890',
            'remark' => 'Module Subscription: ' . $module_price->module_display_name,
            'signature' => $signature,
            'response_url' => $response_url,
            'backend_url' => $backend_url,
        ];

        return view('superadmin::subscription.ipay88_form', $data);
    }

    /**
     * iPay88 Callback for module subscription (Backend URL)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ipay88Callback(Request $request)
    {
        $merchant_key = config('ipay88.merchant_key');
        $merchant_code = config('ipay88.merchant_code');

        $ref_no = $request->RefNo;
        $amount = $request->Amount;
        $status = $request->Status;
        $received_signature = $request->Signature;

        // Signature Verification
        $amount_clean = str_replace([',', ' '], '', $amount);
        
        // Standard: MerchantKey . MerchantCode . RefNo . Amount . Status
        $signature_string = $merchant_key . $merchant_code . $ref_no . $amount_clean . $status;
        $calculated_signature_sha1 = base64_encode(sha1($signature_string, true));
        $calculated_signature_sha256 = hash('sha256', $signature_string);

        $isValid = ($received_signature === $calculated_signature_sha1) || ($received_signature === $calculated_signature_sha256);

        if (!$isValid) {
            // Try with API 2.0 format
            $signature_string_v2 = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount_clean . '||' . $status . '||';
            if ($received_signature === hash('sha256', $signature_string_v2)) {
                $isValid = true;
            }
        }

        if (!$isValid) {
            // Try Backend Post Response format
            $payment_id = $request->PaymentId ?? '';
            $currency = $request->Currency ?? 'IDR';
            
            $signature_string_response = $merchant_key . $merchant_code . $payment_id . $ref_no . $amount_clean . $currency . $status;
            $calculated_signature_response = base64_encode(sha1($signature_string_response, true));
            
            if ($received_signature === $calculated_signature_response) {
                $isValid = true;
                \Log::info('Module Subscription iPay88 Signature matched (Backend Post Response Format)');
            }
        }

        if ($isValid && $status == '1') {
            // Parse RefNo: MOD-{module_short}-{subscription_id}-{timestamp}-{random}
            if (!preg_match('/^MOD-([A-Z]+)-(\d+)-(\d+)-(\d+)$/', $ref_no, $matches)) {
                \Log::error('Module Subscription iPay88 Callback: Invalid RefNo format', ['ref_no' => $ref_no]);
                return response('Fail');
            }

            // Get info from cache
            $cached_info = \Cache::get('ipay88_module_info_' . $ref_no);
            if (!$cached_info) {
                \Log::error('Module Subscription iPay88 Callback: Info not found in cache', ['ref_no' => $ref_no]);
                return response('Fail');
            }

            $module_subscription_id = $cached_info['module_subscription_id'];
            $business_id = $cached_info['business_id'];
            $user_id = $cached_info['user_id'];

            // Use ref_no as payment_transaction_id
            $payment_transaction_id = $ref_no;
            
            // Check if already processed
            $exists = ModuleSubscription::where('payment_transaction_id', $ref_no)
                ->where('business_id', $business_id)
                ->exists();
                
            if (!$exists) {
                try {
                    DB::beginTransaction();
                    
                    $module_subscription = ModuleSubscription::find($module_subscription_id);
                    if (!$module_subscription) {
                        throw new \Exception('Module subscription not found: ' . $module_subscription_id);
                    }

                    // Approve module subscription
                    $this->_approve_module_subscription($module_subscription_id, 'ipay88', $payment_transaction_id);
                    
                    // Clear cache
                    \Cache::forget('ipay88_module_info_' . $ref_no);
                    
                    DB::commit();
                    
                    \Log::info('Module Subscription iPay88 Callback: Subscription approved', [
                        'ref_no' => $ref_no,
                        'module_subscription_id' => $module_subscription_id,
                        'payment_transaction_id' => $payment_transaction_id
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();
                    \Log::error('Module Subscription iPay88 Callback Error: ' . $e->getMessage(), [
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
            
            return response('RECEIVEOK');
        } elseif (!$isValid) {
            \Log::warning('Module Subscription iPay88 Callback: Signature Mismatch', [
                'received' => $received_signature,
                'calculated_sha1' => $calculated_signature_sha1,
                'calculated_sha256' => $calculated_signature_sha256,
            ]);
        }
        
        return response('Fail');
    }

    /**
     * iPay88 Return for module subscription (Response URL)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function ipay88Return(Request $request)
    {
        \Log::info('Module Subscription iPay88 Return received', [
            'method' => $request->method(),
            'all_params' => $request->all()
        ]);
        
        try {
            $ref_no = $request->input('RefNo') ?? $request->RefNo ?? null;
            $status = $request->input('Status') ?? $request->Status ?? '';
            $amount = $request->input('Amount') ?? $request->Amount ?? '';
            
            if (empty($ref_no)) {
                \Log::error('Module Subscription iPay88 Return: Missing RefNo');
                // Redirect to home instead of module marketplace (no auth required)
                return redirect()->route('home')
                    ->with('error', 'Nomor referensi tidak valid');
            }
            
            // Parse RefNo: MOD-{module_short}-{subscription_id}-{timestamp}-{random}
            if (!preg_match('/^MOD-([A-Z]+)-(\d+)-(\d+)-(\d+)$/', $ref_no, $matches)) {
                \Log::error('Module Subscription iPay88 Return: Invalid RefNo format', ['ref_no' => $ref_no]);
                return redirect()->route('home')
                    ->with('error', 'Format referensi tidak valid');
            }

            // Get info from cache
            $cached_info = \Cache::get('ipay88_module_info_' . $ref_no);
            if (!$cached_info) {
                \Log::error('Module Subscription iPay88 Return: Info not found in cache', ['ref_no' => $ref_no]);
                return redirect()->route('home')
                    ->with('error', 'Informasi transaksi tidak ditemukan');
            }

            $module_subscription_id = $cached_info['module_subscription_id'];
            $business_id = $cached_info['business_id'];

            // Verify signature for security (similar to callback)
            $merchant_key = config('ipay88.merchant_key');
            $merchant_code = config('ipay88.merchant_code');
            $received_signature = $request->input('Signature') ?? $request->Signature ?? '';
            $amount_clean = str_replace([',', ' '], '', $amount);
            
            // Standard: MerchantKey . MerchantCode . RefNo . Amount . Status
            $signature_string = $merchant_key . $merchant_code . $ref_no . $amount_clean . $status;
            $calculated_signature_sha1 = base64_encode(sha1($signature_string, true));
            $calculated_signature_sha256 = hash('sha256', $signature_string);

            $isValid = ($received_signature === $calculated_signature_sha1) || ($received_signature === $calculated_signature_sha256);

            if (!$isValid) {
                // Try with API 2.0 format
                $signature_string_v2 = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount_clean . '||' . $status . '||';
                if ($received_signature === hash('sha256', $signature_string_v2)) {
                    $isValid = true;
                }
            }

            if (!$isValid) {
                // Try Backend Post Response format
                $payment_id = $request->input('PaymentId') ?? $request->PaymentId ?? '';
                $currency = $request->input('Currency') ?? $request->Currency ?? 'IDR';
                
                $signature_string_response = $merchant_key . $merchant_code . $payment_id . $ref_no . $amount_clean . $currency . $status;
                $calculated_signature_response = base64_encode(sha1($signature_string_response, true));
                
                if ($received_signature === $calculated_signature_response) {
                    $isValid = true;
                }
            }

            // Check if payment was successful
            if ($status == '1' && $isValid) {
                // Get module subscription
                $module_subscription = ModuleSubscription::where('id', $module_subscription_id)
                    ->where('business_id', $business_id)
                    ->first();

                if (!$module_subscription) {
                    \Log::error('Module Subscription iPay88 Return: Subscription not found', [
                        'module_subscription_id' => $module_subscription_id,
                        'business_id' => $business_id
                    ]);
                    return redirect()->route('home')
                        ->with('error', 'Data subscription tidak ditemukan');
                }

                // Use ref_no as payment_transaction_id
                $payment_transaction_id = $ref_no;

                // Check if already processed
                if ($module_subscription->status == 'approved' && $module_subscription->payment_transaction_id == $payment_transaction_id) {
                    // Already processed, just show success message
                    \Cache::forget('ipay88_module_info_' . $ref_no);
                    
                    // Get module price for display
                    $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
                    $module_display_name = $module_price ? $module_price->module_display_name : $module_subscription->module_name;
                    
                    // Try to redirect to module marketplace, but fallback to home if session expired
                    try {
                        if (auth()->check() && session()->get('user.business_id') == $business_id) {
                            return redirect()->route('module-marketplace')
                                ->with('success', 'Pembayaran berhasil! Modul ' . $module_display_name . ' telah diaktifkan.');
                        } else {
                            return redirect()->route('home')
                                ->with('success', 'Pembayaran berhasil! Modul ' . $module_display_name . ' telah diaktifkan. Silakan login untuk melihat modul Anda.');
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Module Subscription iPay88 Return: Redirect error', ['error' => $e->getMessage()]);
                        return redirect()->route('home')
                            ->with('success', 'Pembayaran berhasil! Modul telah diaktifkan. Silakan login untuk melihat modul Anda.');
                    }
                } else {
                    // Payment successful but not yet processed - process it now as fallback
                    try {
                        DB::beginTransaction();
                        
                        // Check if already processed by another request (race condition protection)
                        $existing = ModuleSubscription::where('payment_transaction_id', $payment_transaction_id)
                            ->where('business_id', $business_id)
                            ->where('status', 'approved')
                            ->first();
                        
                        if ($existing && $existing->id != $module_subscription_id) {
                            // Different subscription with same transaction ID - this shouldn't happen
                            \Log::warning('Module Subscription iPay88 Return: Duplicate payment_transaction_id', [
                                'payment_transaction_id' => $payment_transaction_id,
                                'existing_id' => $existing->id,
                                'current_id' => $module_subscription_id
                            ]);
                            DB::rollBack();
                            return redirect()->route('home')
                                ->with('error', 'Transaksi sudah diproses sebelumnya');
                        }
                        
                        // Approve module subscription
                        $this->_approve_module_subscription($module_subscription_id, 'ipay88', $payment_transaction_id);
                        
                        // Clear cache
                        \Cache::forget('ipay88_module_info_' . $ref_no);
                        
                        DB::commit();
                        
                        \Log::info('Module Subscription iPay88 Return: Subscription approved', [
                            'ref_no' => $ref_no,
                            'module_subscription_id' => $module_subscription_id,
                            'payment_transaction_id' => $payment_transaction_id
                        ]);
                        
                        // Refresh module subscription to get updated data
                        $module_subscription->refresh();
                        
                        // Get module price for display
                        $module_price = ModulePrice::getByModuleName($module_subscription->module_name);
                        $module_display_name = $module_price ? $module_price->module_display_name : $module_subscription->module_name;
                        
                        // Redirect with success message
                        try {
                            if (auth()->check() && session()->get('user.business_id') == $business_id) {
                                return redirect()->route('module-marketplace')
                                    ->with('success', 'Pembayaran berhasil! Modul ' . $module_display_name . ' telah diaktifkan.');
                            } else {
                                return redirect()->route('home')
                                    ->with('success', 'Pembayaran berhasil! Modul ' . $module_display_name . ' telah diaktifkan. Silakan login untuk melihat modul Anda.');
                            }
                        } catch (\Exception $e) {
                            \Log::warning('Module Subscription iPay88 Return: Redirect error after approval', ['error' => $e->getMessage()]);
                            return redirect()->route('home')
                                ->with('success', 'Pembayaran berhasil! Modul telah diaktifkan. Silakan login untuk melihat modul Anda.');
                        }
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error('Module Subscription iPay88 Return: Error processing approval', [
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                        
                        // Even if approval fails, show info message (callback might process it)
                        try {
                            if (auth()->check() && session()->get('user.business_id') == $business_id) {
                                return redirect()->route('module-marketplace')
                                    ->with('info', 'Pembayaran berhasil. Modul sedang diproses dan akan diaktifkan dalam beberapa saat.');
                            } else {
                                return redirect()->route('home')
                                    ->with('info', 'Pembayaran berhasil. Silakan login untuk melihat status modul Anda.');
                            }
                        } catch (\Exception $redirectError) {
                            return redirect()->route('home')
                                ->with('info', 'Pembayaran berhasil. Silakan login untuk melihat status modul Anda.');
                        }
                    }
                }
            } else {
                // Payment failed
                $err_desc = $request->input('ErrDesc') ?? $request->ErrDesc ?? 'Pembayaran gagal';
                
                try {
                    if (auth()->check() && session()->get('user.business_id') == $business_id) {
                        return redirect()->route('module-marketplace')
                            ->with('error', 'Pembayaran gagal: ' . $err_desc);
                    } else {
                        return redirect()->route('home')
                            ->with('error', 'Pembayaran gagal: ' . $err_desc);
                    }
                } catch (\Exception $e) {
                    return redirect()->route('home')
                        ->with('error', 'Pembayaran gagal: ' . $err_desc);
                }
            }
        } catch (\Exception $e) {
            \Log::emergency('Module Subscription iPay88 Return Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('home')
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran');
        }
    }
}

