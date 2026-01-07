<?php

namespace App\Http\Controllers;

use App\Subscription;
use App\Business;
use App\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:umkm,professional,enterprise',
            'business_id' => 'required|exists:business,id',
        ]);

        $prices = [
            'umkm' => 399000,
            'professional' => 799000,
            'enterprise' => 1499000,
        ];

        $plan = $request->plan;
        $price = $prices[$plan];

        DB::beginTransaction();
        try {
            $subscription = Subscription::create([
                'business_id' => $request->business_id,
                'plan' => $plan,
                'price' => $price,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'status' => 'pending',
            ]);

            DB::commit();
            return redirect()->route('subscription.payment', $subscription->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat subscription');
        }
    }

    public function payment($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        $business = $subscription->business;
        
        // Check iPay88 from business settings first, then from config
        $pos_settings = empty($business->pos_settings) ? [] : json_decode($business->pos_settings, true);
        
        // Check iPay88 from business settings
        $ipay88_enabled_business = !empty($pos_settings['enable_ipay88'])
            && !empty($pos_settings['ipay88_merchant_code'])
            && !empty($pos_settings['ipay88_merchant_key']);
        
        // Check iPay88 from global config (superadmin settings)
        $ipay88_enabled_config = !empty(config('ipay88.merchant_code'))
            && !empty(config('ipay88.merchant_key'));
        
        // Enable iPay88 if configured in either business settings or global config
        $ipay88_enabled = $ipay88_enabled_business || $ipay88_enabled_config;
        
        return view('subscription.payment', compact('subscription', 'ipay88_enabled'));
    }

    public function generateTripayPayment($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        $business = $subscription->business;
        
        $pos_settings = empty($business->pos_settings) ? [] : json_decode($business->pos_settings, true);
        
        if (empty($pos_settings['enable_tripay']) || empty($pos_settings['tripay_api_key']) || empty($pos_settings['tripay_private_key']) || empty($pos_settings['tripay_merchant_code'])) {
            return redirect()->route('subscription.payment', $id)->with('error', 'Tripay belum dikonfigurasi');
        }
        
        $api_key = $pos_settings['tripay_api_key'];
        $private_key = $pos_settings['tripay_private_key'];
        $merchant_code = $pos_settings['tripay_merchant_code'];
        $is_sandbox = !empty($pos_settings['tripay_sandbox']);
        
        $amount = (int) round($subscription->price);
        $merchant_ref = 'SUB-' . $subscription->id . '-' . time();
        $payment_method = $pos_settings['tripay_payment_method'] ?? 'QRIS';
        
        $api_url = $is_sandbox 
            ? 'https://tripay.co.id/api-sandbox/transaction/create'
            : 'https://tripay.co.id/api/transaction/create';
        
        $callback_url = !empty($pos_settings['tripay_callback_url']) 
            ? $pos_settings['tripay_callback_url'] 
            : url('/subscription/tripay/callback');
        $callback_url = str_replace('tps://', 'https://', $callback_url);
        if (!preg_match('/^https?:\/\//', $callback_url)) {
            $callback_url = url($callback_url);
        }
        
        $return_url = !empty($pos_settings['tripay_return_url']) 
            ? $pos_settings['tripay_return_url'] 
            : url('/subscription/tripay/return');
        $return_url = str_replace('tps://', 'https://', $return_url);
        if (!preg_match('/^https?:\/\//', $return_url)) {
            $return_url = url($return_url);
        }
        
        $signature = hash_hmac('sha256', $merchant_code . $merchant_ref . $amount, $private_key);
        
        $data = [
            'method' => $payment_method,
            'merchant_ref' => $merchant_ref,
            'amount' => $amount,
            'customer_name' => $business->name,
            'customer_email' => $business->owner->email ?? '',
            'order_items' => [
                [
                    'name' => 'Subscription ' . ucfirst($subscription->plan) . ' - NDX POS',
                    'price' => $amount,
                    'quantity' => 1,
                ]
            ],
            'callback_url' => $callback_url,
            'return_url' => $return_url,
            'expired_time' => (time() + (24 * 60 * 60)),
            'signature' => $signature,
        ];
        
        try {
            $client = new Client();
            $response = $client->post($api_url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $api_key,
                    'Content-Type' => 'application/json',
                ],
                'json' => $data,
                'timeout' => 30,
            ]);
            
            $response_data = json_decode($response->getBody()->getContents(), true);
            
            if (!empty($response_data['success']) && !empty($response_data['data']['checkout_url'])) {
                $subscription->update([
                    'payment_reference' => $merchant_ref,
                ]);
                
                return redirect($response_data['data']['checkout_url']);
            }
            
            return redirect()->route('subscription.payment', $id)->with('error', 'Gagal membuat payment Tripay');
        } catch (\Exception $e) {
            \Log::error('Tripay Subscription Payment Error', [
                'subscription_id' => $id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('subscription.payment', $id)->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function tripayCallback(Request $request)
    {
        $merchant_ref = $request->input('merchant_ref');
        $status = $request->input('status');
        
        if (preg_match('/SUB-(\d+)-/', $merchant_ref, $matches)) {
            $subscription_id = $matches[1];
            $subscription = Subscription::find($subscription_id);
            
            if ($subscription && $status === 'PAID') {
                $subscription->update([
                    'status' => 'active',
                    'payment_method' => 'tripay',
                    'payment_reference' => $request->input('reference'),
                ]);
            }
        }
        
        return response()->json(['success' => true]);
    }

    public function tripayReturn(Request $request)
    {
        $merchant_ref = $request->input('merchant_ref');
        
        if (preg_match('/SUB-(\d+)-/', $merchant_ref, $matches)) {
            $subscription_id = $matches[1];
            $subscription = Subscription::find($subscription_id);
            
            if ($subscription) {
                if ($subscription->status === 'active') {
                    return redirect()->route('home')->with('success', 'Subscription berhasil diaktifkan!');
                } else {
                    return redirect()->route('subscription.payment', $subscription_id)->with('error', 'Pembayaran belum dikonfirmasi');
                }
            }
        }
        
        return redirect()->route('home')->with('error', 'Subscription tidak ditemukan');
    }

    public function generateIpay88Payment($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        $business = $subscription->business;
        
        $pos_settings = empty($business->pos_settings) ? [] : json_decode($business->pos_settings, true);
        
        // Get iPay88 settings from business settings first, then from global config
        $merchant_code = $pos_settings['ipay88_merchant_code'] ?? config('ipay88.merchant_code');
        $merchant_key = $pos_settings['ipay88_merchant_key'] ?? config('ipay88.merchant_key');
        $is_sandbox = isset($pos_settings['ipay88_sandbox']) ? (bool)$pos_settings['ipay88_sandbox'] : config('ipay88.sandbox', true);
        $api_version = $pos_settings['ipay88_api_version'] ?? config('ipay88.api_version', '2.0');
        
        // Check if iPay88 is enabled in business settings or config
        $ipay88_enabled_business = !empty($pos_settings['enable_ipay88'])
            && !empty($pos_settings['ipay88_merchant_code'])
            && !empty($pos_settings['ipay88_merchant_key']);
        
        $ipay88_enabled_config = !empty(config('ipay88.merchant_code'))
            && !empty(config('ipay88.merchant_key'));
        
        if (!$ipay88_enabled_business && !$ipay88_enabled_config) {
            return redirect()->route('subscription.payment', $id)->with('error', 'iPay88 belum dikonfigurasi. Silakan hubungi administrator.');
        }
        
        // Use business settings if available, otherwise use config
        if (!$ipay88_enabled_business) {
            $merchant_code = config('ipay88.merchant_code');
            $merchant_key = config('ipay88.merchant_key');
        }
        
        $ref_no = 'SUB-' . $subscription->id . '-' . time();
        $amount = (int) round($subscription->price * 100);
        
        // Get callback URLs from settings or use defaults
        $response_url = !empty($pos_settings['ipay88_response_url']) 
            ? $pos_settings['ipay88_response_url'] 
            : url('/subscription/ipay88/callback');
        
        // Ensure URL is absolute
        if (!preg_match('/^https?:\/\//', $response_url)) {
            $response_url = url($response_url);
        }
        
        $return_url = !empty($pos_settings['ipay88_return_url']) 
            ? $pos_settings['ipay88_return_url'] 
            : url('/subscription/ipay88/return');
        
        // Ensure URL is absolute
        if (!preg_match('/^https?:\/\//', $return_url)) {
            $return_url = url($return_url);
        }
        
        if ($api_version === '2.0') {
            $signature_string = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount . '||IDR||';
            $signature = hash('sha256', $signature_string);
            
            $api_url = $is_sandbox 
                ? 'https://sandbox.ipay88.co.id/ePayment/WebService/PaymentAPI/Checkout'
                : 'https://payment.ipay88.co.id/ePayment/WebService/PaymentAPI/Checkout';
            
            $request_data = [
                'MerchantCode' => $merchant_code,
                'PaymentId' => '',
                'RefNo' => $ref_no,
                'Amount' => (string)$amount,
                'Currency' => 'IDR',
                'ProdDesc' => 'Subscription ' . ucfirst($subscription->plan) . ' - NDX POS',
                'UserName' => $business->name,
                'UserEmail' => $business->owner->email ?? '',
                'UserContact' => '',
                'Remark' => 'Subscription ID: ' . $subscription->id,
                'Lang' => 'UTF-8',
                'Signature' => $signature,
                'ResponseURL' => $response_url,
                'BackendURL' => $response_url,
                'ReturnURL' => $return_url,
            ];
            
            $subscription->update([
                'payment_reference' => $ref_no,
            ]);
            
            try {
                $client = new \GuzzleHttp\Client();
                $response = $client->post($api_url, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $request_data,
                    'timeout' => 30,
                ]);
                
                $response_body = $response->getBody()->getContents();
                $response_data = json_decode($response_body, true);
                
                if (!empty($response_data['PaymentUrl'])) {
                    return redirect($response_data['PaymentUrl']);
                } elseif (!empty($response_data['RedirectUrl'])) {
                    return redirect($response_data['RedirectUrl']);
                } else {
                    return redirect()->route('subscription.payment', $id)->with('error', 'Gagal mendapatkan URL pembayaran dari iPay88');
                }
            } catch (\Exception $e) {
                \Log::error('iPay88 Subscription Payment Error', [
                    'subscription_id' => $id,
                    'error' => $e->getMessage(),
                ]);
                return redirect()->route('subscription.payment', $id)->with('error', 'Error: ' . $e->getMessage());
            }
        } else {
            $amount_old = str_replace('.', '', number_format($subscription->price, 2, '.', ''));
            $amount_old = ltrim($amount_old, '0') ?: '0';
            
            $payment_url = $is_sandbox 
                ? 'https://sandbox.ipay88.co.id/epayment/entry.asp'
                : 'https://payment.ipay88.co.id/epayment/entry.asp';
            
            $signature_string = $merchant_key . $merchant_code . $ref_no . $amount_old . 'IDR';
            $signature = hash_hmac('sha256', $signature_string, $merchant_key);
            
            $subscription->update([
                'payment_reference' => $ref_no,
            ]);
            
            return view('payment.ipay88_form', [
                'payment_url' => $payment_url,
                'MerchantCode' => $merchant_code,
                'RefNo' => $ref_no,
                'Amount' => $amount_old,
                'Currency' => 'IDR',
                'Signature' => $signature,
                'ResponseURL' => $response_url,
                'ReturnURL' => $return_url,
                'Lang' => '2',
                'ProdDesc' => 'Subscription ' . ucfirst($subscription->plan) . ' - NDX POS',
                'UserName' => $business->name,
                'UserEmail' => $business->owner->email ?? '',
                'UserContact' => '',
            ]);
        }
    }

    public function ipay88Callback(Request $request)
    {
        try {
            $ref_no = $request->input('RefNo') ?? $request->RefNo ?? null;
            
            if (empty($ref_no) || !preg_match('/SUB-(\d+)-/', $ref_no, $matches)) {
                \Log::error('iPay88 Subscription Callback: Invalid RefNo', ['ref_no' => $ref_no]);
                return response('RECEIVEOK');
            }
            
            $subscription_id = $matches[1];
            $subscription = Subscription::with('business')->find($subscription_id);
            
            if (!$subscription) {
                \Log::error('iPay88 Subscription Callback: Subscription not found', ['subscription_id' => $subscription_id]);
                return response('RECEIVEOK');
            }
            
            $pos_settings = empty($subscription->business->pos_settings) ? [] : json_decode($subscription->business->pos_settings, true);
            
            // Get iPay88 settings from business settings first, then from global config
            $merchant_key = $pos_settings['ipay88_merchant_key'] ?? config('ipay88.merchant_key');
            $merchant_code = $pos_settings['ipay88_merchant_code'] ?? config('ipay88.merchant_code');
            $api_version = $pos_settings['ipay88_api_version'] ?? config('ipay88.api_version', '2.0');
            
            // If not found in business settings, use config
            if (empty($merchant_key) || empty($merchant_code)) {
                $merchant_key = config('ipay88.merchant_key');
                $merchant_code = config('ipay88.merchant_code');
            }
            
            $status = $request->input('Status') ?? $request->Status ?? '';
            $amount = $request->input('Amount') ?? $request->Amount ?? '';
            $received_signature = $request->input('Signature') ?? $request->Signature ?? '';
            
            $amount_clean = trim((string)$amount);
            
            if ($api_version === '2.0') {
                $signature_string = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount_clean . '||' . $status . '||';
            } else {
                $signature_string = $merchant_key . $merchant_code . $ref_no . $amount_clean . $status;
            }
            
            $calculated_signature = hash('sha256', $signature_string);
            
            \Log::info('iPay88 Subscription Callback', [
                'subscription_id' => $subscription_id,
                'ref_no' => $ref_no,
                'status' => $status,
                'amount' => $amount_clean,
                'api_version' => $api_version,
                'signature_match' => $calculated_signature === $received_signature,
            ]);
            
            if ($calculated_signature === $received_signature && $status === '1') {
                $subscription->update([
                    'status' => 'active',
                    'payment_method' => 'ipay88',
                    'payment_reference' => $ref_no,
                ]);
                \Log::info('iPay88 Subscription activated', ['subscription_id' => $subscription_id]);
            }
            
            return response('RECEIVEOK');
        } catch (\Exception $e) {
            \Log::emergency('iPay88 Subscription Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response('RECEIVEOK');
        }
    }

    public function ipay88Return(Request $request)
    {
        try {
            $ref_no = $request->input('RefNo') ?? $request->RefNo ?? null;
            $status = $request->input('Status') ?? $request->Status ?? '';
            
            if (empty($ref_no) || !preg_match('/SUB-(\d+)-/', $ref_no, $matches)) {
                \Log::error('iPay88 Subscription Return: Invalid RefNo', ['ref_no' => $ref_no]);
                return redirect()->route('home')->with('error', 'Nomor referensi tidak valid');
            }
            
            $subscription_id = $matches[1];
            $subscription = Subscription::find($subscription_id);
            
            if (!$subscription) {
                \Log::error('iPay88 Subscription Return: Subscription not found', ['subscription_id' => $subscription_id]);
                return redirect()->route('home')->with('error', 'Subscription tidak ditemukan');
            }
            
            \Log::info('iPay88 Subscription Return', [
                'subscription_id' => $subscription_id,
                'ref_no' => $ref_no,
                'status' => $status,
                'subscription_status' => $subscription->status,
            ]);
            
            if ($subscription->status === 'active') {
                return redirect()->route('home')->with('success', 'Subscription berhasil diaktifkan!');
            } elseif ($status === '1') {
                return redirect()->route('home')->with('warning', 'Pembayaran berhasil, menunggu konfirmasi...');
            } else {
                return redirect()->route('subscription.payment', $subscription_id)->with('error', 'Pembayaran gagal atau belum dikonfirmasi');
            }
        } catch (\Exception $e) {
            \Log::emergency('iPay88 Subscription Return Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('home')->with('error', 'Terjadi kesalahan saat memproses pembayaran');
        }
    }

    public function bankTransferPayment($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        
        // Generate unique nominal if not exists
        if (empty($subscription->unique_nominal)) {
            // Generate 3 digit random number (100-999)
            $random_digits = rand(100, 999);
            // Add random digits to price
            $unique_nominal = $subscription->price + ($random_digits / 100);
            
            $subscription->update([
                'unique_nominal' => $unique_nominal,
                'payment_method' => 'bank_transfer',
                'payment_reference' => 'BT-' . $subscription->id . '-' . time(),
            ]);
        }
        
        // Get bank account details from system settings
        $bank_account_name = System::getProperty('bank_account_name') ?? 'NDX POS';
        $bank_account_number = System::getProperty('bank_account_number') ?? '';
        $bank_name = System::getProperty('bank_name') ?? 'Bank BCA';
        $whatsapp_number = System::getProperty('subscription_whatsapp_number') ?? '';
        
        return view('subscription.bank_transfer_instruction', compact(
            'subscription',
            'bank_account_name',
            'bank_account_number',
            'bank_name',
            'whatsapp_number'
        ));
    }

    public function bankTransferConfirm($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        $whatsapp_number = System::getProperty('subscription_whatsapp_number') ?? '';
        
        // Create WhatsApp message
        $message = "Halo, saya sudah melakukan transfer untuk pembayaran subscription:\n\n";
        $message .= "ID Subscription: #{$subscription->id}\n";
        $message .= "Paket: " . ucfirst($subscription->plan) . "\n";
        $message .= "Nominal: Rp " . number_format($subscription->unique_nominal, 0, ',', '.') . "\n";
        $message .= "Referensi: {$subscription->payment_reference}\n\n";
        $message .= "Mohon konfirmasi pembayaran saya.";
        
        // Clean WhatsApp number (remove +, spaces, dashes)
        $clean_number = preg_replace('/[^0-9]/', '', $whatsapp_number);
        if (!empty($clean_number) && substr($clean_number, 0, 2) !== '62') {
            // If doesn't start with 62, assume it's Indonesian number and add 62
            if (substr($clean_number, 0, 1) === '0') {
                $clean_number = '62' . substr($clean_number, 1);
            } else {
                $clean_number = '62' . $clean_number;
            }
        }
        
        $whatsapp_url = 'https://wa.me/' . $clean_number . '?text=' . urlencode($message);
        
        return redirect($whatsapp_url);
    }

    public function bankTransferConfirmWhatsapp($id)
    {
        $subscription = Subscription::with('business')->findOrFail($id);
        $whatsapp_number = System::getProperty('subscription_whatsapp_number');
        
        if (empty($whatsapp_number)) {
            return back()->with('error', 'Nomor WhatsApp konfirmasi belum diatur oleh Superadmin.');
        }
        
        // Clean WhatsApp number (remove +, spaces, dashes)
        $clean_number = preg_replace('/[^0-9]/', '', $whatsapp_number);
        if (!empty($clean_number) && substr($clean_number, 0, 2) !== '62') {
            // If doesn't start with 62, assume it's Indonesian number and add 62
            if (substr($clean_number, 0, 1) === '0') {
                $clean_number = '62' . substr($clean_number, 1);
            } else {
                $clean_number = '62' . $clean_number;
            }
        }
        
        $message = "Halo, saya ingin konfirmasi pembayaran subscription NDX POS.\n\n";
        $message .= "ID Subscription: #SUB-" . $subscription->id . "\n";
        $message .= "Paket: " . ucfirst($subscription->plan) . "\n";
        $message .= "Nominal Transfer: Rp " . number_format($subscription->unique_nominal, 2, ',', '.') . "\n";
        $message .= "Referensi Pembayaran: " . $subscription->payment_reference . "\n\n";
        $message .= "Mohon diproses. Terima kasih.";
        
        $whatsapp_url = "https://wa.me/{$clean_number}?text=" . urlencode($message);
        
        return redirect()->away($whatsapp_url);
    }
}
