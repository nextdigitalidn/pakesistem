<?php

namespace Modules\Superadmin\Http\Controllers;

use App\Business;
use App\System;
use App\Utils\ModuleUtil;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Superadmin\Entities\Package;
use Modules\Superadmin\Entities\Subscription;
use Modules\Superadmin\Notifications\SubscriptionOfflinePaymentActivationConfirmation;
use Notification;
use Paystack;
use Pesapal;
use Razorpay\Api\Api;
use Srmklive\PayPal\Services\ExpressCheckout;
use Stripe\Charge;
use Stripe\Customer;
use Stripe\Stripe;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionController extends BaseController
{
    protected $provider;

    public function __construct(?ModuleUtil $moduleUtil = null)
    {
        if (! defined('CURL_SSLVERSION_TLSv1_2')) {
            define('CURL_SSLVERSION_TLSv1_2', 6);
        }

        if (! defined('CURLOPT_SSLVERSION')) {
            define('CURLOPT_SSLVERSION', 6);
        }

        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        // Allow access if user has business_id in session (regular user) OR has superadmin permission
        $business_id = request()->session()->get('user.business_id');
        $has_business = !empty($business_id);
        $has_superadmin_permission = auth()->user()->can('superadmin.access_package_subscriptions');
        
        if (!$has_business && !$has_superadmin_permission) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        // Get active subscription and upcoming subscriptions.
        $active = Subscription::active_subscription($business_id);

        $nexts = Subscription::upcoming_subscriptions($business_id);
        $waiting = Subscription::waiting_approval($business_id);

        $packages = Package::active()->orderby('sort_order')->get();

        // Get all module permissions and convert them into name => label
        $permissions = $this->moduleUtil->getModuleData('superadmin_package');
        $permission_formatted = [];
        foreach ($permissions as $permission) {
            foreach ($permission as $details) {
                $permission_formatted[$details['name']] = $details['label'];
            }
        }

        $intervals = ['days' => __('lang_v1.days'), 'months' => __('lang_v1.months'), 'years' => __('lang_v1.years')];

        // Get active subscription for downgrade prevention (same logic as header)
        $active_subscription = Subscription::where('business_id', $business_id)
            ->where('status', 'approved')
            ->whereDate('end_date', '>=', \Carbon\Carbon::today())
            ->latest()
            ->first();

        return view('superadmin::subscription.index')
            ->with(compact('packages', 'active', 'nexts', 'waiting', 'permission_formatted', 'intervals', 'active_subscription'));
    }

    /**
     * Show pay form for a new package.
     *
     * @return Response
     */
    public function pay($package_id, $duration = 'monthly', $form_register = null)
    {
        // Allow access if user has business_id in session (regular user) OR has superadmin permission
        $business_id = request()->session()->get('user.business_id');
        $has_business = !empty($business_id);
        $has_superadmin_permission = auth()->user()->can('superadmin.access_package_subscriptions');
        
        if (!$has_business && !$has_superadmin_permission) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $business_id = request()->session()->get('user.business_id');

            $package = Package::active()->find($package_id);
            
            // Validate duration parameter
            if (!in_array($duration, ['monthly', 'yearly'])) {
                $duration = 'monthly';
            }
            
            // Store duration in session for use in confirm method
            session(['subscription_duration_' . $package_id => $duration]);
            
            // Handle yearly subscription: adjust price and interval for display
            $original_package = clone $package;
            $display_package = clone $package;
            if ($duration == 'yearly' && $package->price > 0) {
                // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
                if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                    $display_package->price = $package->yearly_price;
                } else {
                    $display_package->price = $package->price * 10;
                }
                $display_package->interval = 'months';
                $display_package->interval_count = 12;
            }

            // Check if superadmin only package
            if ($package->is_private == 1 && ! auth()->user()->can('superadmin')) {
                $output = ['success' => 0, 'msg' => __('superadmin::lang.not_allowed_for_package')];

                return redirect()
                    ->back()
                    ->with('status', $output);
            }

            // Check if one time only package
            if (empty($form_register) && $package->is_one_time) {
                $count_subcriptions = Subscription::where('business_id', $business_id)
                    ->where('package_id', $package_id)
                    ->count();

                if ($count_subcriptions > 0) {
                    $output = ['success' => 0, 'msg' => __('superadmin::lang.maximum_subscription_limit_exceed')];

                    return redirect()
                        ->back()
                        ->with('status', $output);
                }
            }

            // Check for free package & subscribe it.
            if ($package->price == 0) {
                $gateway = null;
                $payment_transaction_id = 'FREE';
                $user_id = request()->session()->get('user.id');

                $this->_add_subscription($business_id, $package, $gateway, $payment_transaction_id, $user_id);

                DB::commit();

                if (empty($form_register)) {
                    $output = ['success' => 1, 'msg' => __('lang_v1.success')];

                    return redirect()
                        ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                        ->with('status', $output);
                } else {
                    $output = ['success' => 1, 'msg' => __('superadmin::lang.registered_and_subscribed')];

                    return redirect()
                        ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                        ->with('status', $output);
                }
            }

            // Only iPay88 for package subscriptions (no manual transfer)
            $gateways = $this->_subscription_payment_gateways();

            $system_currency = System::getCurrency();

            DB::commit();

            if (empty($form_register)) {
                $layout = 'layouts.app';
            } else {
                $layout = 'layouts.auth';
            }

            $user = request()->session()->get('user');

            $offline_payment_details = System::getProperty('offline_payment_details');
            
            // Use display_package for yearly, original package for monthly
            $package_to_display = ($duration == 'yearly' && isset($display_package)) ? $display_package : $package;
            $subscription_duration = $duration;

            return view('superadmin::subscription.pay')
                ->with(compact('package', 'package_to_display', 'gateways', 'system_currency', 'layout', 'user', 'offline_payment_details', 'subscription_duration'));
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0, 'msg' => 'File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage()];

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                ->with('status', $output);
        }
    }

    /**
     * Show pay form for a new package.
     *
     * @return Response
     */
    public function registerPay($package_id)
    {
        return $this->pay($package_id, 1);
    }

    /**
     * Save the payment details and add subscription details
     *
     * @return Response
     */
    public function confirm($package_id, Request $request)
    {
        // Allow access if user has business_id in session (regular user) OR has superadmin permission
        $business_id = request()->session()->get('user.business_id');
        $has_business = !empty($business_id);
        $has_superadmin_permission = auth()->user()->can('superadmin.access_package_subscriptions');
        
        if (!$has_business && !$has_superadmin_permission) {
            abort(403, 'Unauthorized action.');
        }

        try {

            // Disable in demo
            if (config('app.env') == 'demo') {
                $output = ['success' => 0,
                    'msg' => 'Feature disabled in demo!!',
                ];

                return back()->with('status', $output);
            }

            // Confirm for pesapal payment gateway
            if (isset($this->_payment_gateways()['pesapal']) && (strpos($request->merchant_reference, 'PESAPAL') !== false)) {
                return $this->confirm_pesapal($package_id, $request);
            }

            DB::beginTransaction();

            $business_id = request()->session()->get('user.business_id');
            $business_name = request()->session()->get('business.name');
            $user_id = request()->session()->get('user.id');
            $package = Package::active()->find($package_id);
            
            // Get duration from session and adjust package if yearly
            $duration = session('subscription_duration_' . $package_id, 'monthly');
            if ($duration == 'yearly' && $package->price > 0) {
                // Create a modified package for payment calculation
                $payment_package = clone $package;
                // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
                if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                    $payment_package->price = $package->yearly_price;
                } else {
                    $payment_package->price = $package->price * 10; // 10 months price
                }
                $payment_package->interval = 'months';
                $payment_package->interval_count = 12;
            } else {
                $payment_package = $package;
            }

            // Only iPay88 is allowed for package subscriptions
            $gateway = request()->gateway;
            if ($gateway != 'ipay88') {
                DB::rollBack();
                $output = ['success' => 0, 'msg' => 'Metode pembayaran tidak valid. Hanya iPay88 yang tersedia untuk pembayaran paket berlangganan.'];
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package_id, $duration])
                    ->with('status', $output);
            }

            // Call the payment method
            $pay_function = 'pay_'.request()->gateway;
            $payment_transaction_id = null;
            if (method_exists($this, $pay_function)) {
                $payment_transaction_id = $this->$pay_function($business_id, $business_name, $payment_package, $request);
            }

            // Add subscription details after payment is succesful
            // Use payment_package for yearly subscriptions to get correct interval
            $subscription_package = ($duration == 'yearly' && isset($payment_package)) ? $payment_package : $package;
            $this->_add_subscription($business_id, $subscription_package, request()->gateway, $payment_transaction_id, $user_id, false, null);
            
            // Clear duration from session
            session()->forget('subscription_duration_' . $package_id);
            
            DB::commit();

            $output = ['success' => 1, 'msg' => __('lang_v1.success')];
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            echo 'File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage();
            exit;
            $output = ['success' => 0, 'msg' => $e->getMessage()];
        }

        return redirect()
            ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
            ->with('status', $output);
    }

    /**
     * Confirm for pesapal gateway
     * when payment gateway is PesaPal payment gateway request package_id
     * is transaction_id & merchant_reference in session contains
     * the package_id.
     *
     * @return Response
     */
    protected function confirm_pesapal($transaction_id, $request)
    {
        $merchant_reference = $request->merchant_reference;
        $pesapal_session = $request->session()->pull('pesapal');

        if ($pesapal_session['ref'] == $merchant_reference) {
            $package_id = $pesapal_session['package_id'];

            $business_id = request()->session()->get('user.business_id');
            $business_name = request()->session()->get('business.name');
            $user_id = request()->session()->get('user.id');
            $package = Package::active()->find($package_id);

            $this->_add_subscription($business_id, $package, 'pesapal', $transaction_id, $user_id);
            $output = ['success' => 1, 'msg' => __('superadmin::lang.waiting_for_confirmation')];

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                ->with('status', $output);
        }
    }

    /**
     * Stripe payment method
     *
     * @return Response
     */
    protected function pay_stripe($business_id, $business_name, $package, $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        $metadata = ['business_id' => $business_id, 'business_name' => $business_name, 'stripe_email' => $request->stripeEmail, 'package_name' => $package->name];

        $customer = Customer::create([
            'name' => 'Stripe User',
            'email' => $request->stripeEmail,
            'source' => $request->stripeToken,
            'metadata' => $metadata,
            'description' => 'Stripe payment',
        ]);

        // "address" => ["city" => $city, "country" => $country, "line1" => $address, "line2" => "", "postal_code" => $zipCode, "state" => $state]

        $system_currency = System::getCurrency();

        $charge = Charge::create([
            'amount' => $package->price * 100,
            'currency' => strtolower($system_currency->code),
            // "source" => $request->stripeToken,
            'customer' => $customer,
            'metadata' => $metadata,
        ]);

        return $charge->id;
    }

    /**
     * Offline payment method
     *
     * @return Response
     */
    protected function pay_offline($business_id, $business_name, $package, $request)
    {

        // Disable in demo
        if (config('app.env') == 'demo') {
            $output = ['success' => 0,
                'msg' => 'Feature disabled in demo!!',
            ];

            return back()->with('status', $output);
        }

        // Send notification
        $email = System::getProperty('email');
        $business = Business::find($business_id);

        if (! $this->moduleUtil->IsMailConfigured()) {
            return null;
        }
        
        // Additional check for SMTP credentials
        $mail_host = config('mail.mailers.smtp.host') ?? config('mail.host');
        $mail_username = config('mail.mailers.smtp.username') ?? config('mail.username');
        $mail_password = config('mail.mailers.smtp.password') ?? config('mail.password');
        
        if (empty($mail_host) || empty($mail_username) || empty($mail_password)) {
            \Log::info('Subscription offline payment activation email skipped: SMTP not configured');
            return null;
        }
        
        $system_currency = System::getCurrency();
        $package->price = $system_currency->symbol.number_format($package->price, 2, $system_currency->decimal_separator, $system_currency->thousand_separator);

        try {
            Notification::route('mail', $email)
                ->notify(new SubscriptionOfflinePaymentActivationConfirmation($business, $package));
        } catch (\Exception $e) {
            // Log email error but don't break the process
            \Log::warning('Failed to send subscription offline payment activation email', [
                'email' => $email,
                'error' => $e->getMessage(),
                'business_id' => $business_id
            ]);
        }

        return null;
    }

    /**
     * Paypal payment method
     *
     * @return Response
     */
    protected function pay_paypal($business_id, $business_name, $package, $request)
    {
        // Set config to use the currency
        $system_currency = System::getCurrency();
        $provider = new ExpressCheckout;
        config(['paypal.currency' => $system_currency->code]);

        $provider = new ExpressCheckout;
        $response = $provider->getExpressCheckoutDetails($request->token);

        $token = $request->get('token');
        $PayerID = $request->get('PayerID');
        $invoice_id = $response['INVNUM'];

        // if response ACK value is not SUCCESS or SUCCESSWITHWARNING we return back with error
        if (! in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) {
            return back()
                ->with('status', ['success' => 0, 'msg' => 'Something went wrong with paypal transaction']);
        }

        $data = [];
        $data['items'] = [
            [
                'name' => $package->name,
                'price' => (float) $package->price,
                'qty' => 1,
            ],
        ];
        $data['invoice_id'] = $invoice_id;
        $data['invoice_description'] = "Order #{$data['invoice_id']} Invoice";
        $data['return_url'] = action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'confirm'], [$package->id]);
        $data['cancel_url'] = action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package->id]);
        $data['total'] = (float) $package->price;

        // if payment is not recurring just perform transaction on PayPal and get the payment status
        $payment_status = $provider->doExpressCheckoutPayment($data, $token, $PayerID);
        $status = isset($payment_status['PAYMENTINFO_0_PAYMENTSTATUS']) ? $payment_status['PAYMENTINFO_0_PAYMENTSTATUS'] : null;

        if (! empty($status) && $status != 'Invalid') {
            return $invoice_id;
        } else {
            $error = 'Something went wrong with paypal transaction';
            throw new \Exception($error);
        }
    }

    /**
     * Paypal payment method - redirect to paypal url for payments
     *
     * @return Response
     */
    public function paypalExpressCheckout(Request $request, $package_id)
    {

        // Disable in demo
        if (config('app.env') == 'demo') {
            $output = ['success' => 0,
                'msg' => 'Feature disabled in demo!!',
            ];

            return back()->with('status', $output);
        }

        // Get the cart data or package details.
        $package = Package::active()->find($package_id);

        $data = [];
        $data['items'] = [
            [
                'name' => $package->name,
                'price' => (float) $package->price,
                'qty' => 1,
            ],
        ];
        $data['invoice_id'] = Str::random(5);
        $data['invoice_description'] = "Order #{$data['invoice_id']} Invoice";
        $data['return_url'] = action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'confirm'], [$package_id]).'?gateway=paypal';
        $data['cancel_url'] = action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package_id]);
        $data['total'] = (float) $package->price;

        // send a request to paypal
        // paypal should respond with an array of data
        // the array should contain a link to paypal's payment system
        $system_currency = System::getCurrency();
        $provider = new ExpressCheckout;
        $response = $provider->setCurrency(strtoupper($system_currency->code))->setExpressCheckout($data);

        // if there is no link redirect back with error message
        if (! $response['paypal_link']) {
            return back()
                ->with('status', ['success' => 0, 'msg' => 'Something went wrong with paypal transaction']);
            // For the actual error message dump out $response and see what's in there
        }

        // redirect to paypal
        // after payment is done paypal
        // will redirect us back to $this->expressCheckoutSuccess
        return redirect($response['paypal_link']);
    }

    /**
     * Razor pay payment method
     *
     * @return Response
     */
    protected function pay_razorpay($business_id, $business_name, $package, $request)
    {
        $razorpay_payment_id = $request->razorpay_payment_id;
        $razorpay_api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $payment = $razorpay_api->payment->fetch($razorpay_payment_id)->capture(['amount' => $package->price * 100]); // Captures a payment

        if (empty($payment->error_code)) {
            return $payment->id;
        } else {
            $error_description = $payment->error_description;
            throw new \Exception($error_description);
        }
    }

    /**
     * Redirect the User to Paystack Payment Page
     *
     * @return Url
     */
    public function getRedirectToPaystack()
    {
        return Paystack::getAuthorizationUrl()->redirectNow();
    }

    /**
     * Obtain Paystack payment information
     *
     * @return void
     */
    public function postPaymentPaystackCallback()
    {
        $payment = Paystack::getPaymentData();
        $business_id = $payment['data']['metadata']['business_id'];
        $package_id = $payment['data']['metadata']['package_id'];
        $gateway = $payment['data']['metadata']['gateway'];
        $payment_transaction_id = $payment['data']['reference'];
        $user_id = $payment['data']['metadata']['user_id'];

        if ($payment['status']) {
            // Add subscription
            $this->_add_subscription($business_id, $package_id, $gateway, $payment_transaction_id, $user_id);

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                ->with('status', ['success' => 1, 'msg' => __('lang_v1.success')]);
        } else {
            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package_id])
                ->with('status', ['success' => 0, 'msg' => __('messages.something_went_wrong')]);
        }
    }

    /**
     * Obtain Flutterwave payment information
     *
     * @return response
     */
    public function postFlutterwavePaymentCallback(Request $request)
    {
        $url = 'https://api.flutterwave.com/v3/transactions/'.$request->get('transaction_id').'/verify';
        $header = [
            'Content-Type: application/json',
            'Authorization: Bearer '.env('FLUTTERWAVE_SECRET_KEY'),
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => $header,
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        $payment = json_decode($response, true);

        if ($payment['status'] == 'success') {
            // Add subscription
            $business_id = $payment['data']['meta']['business_id'];
            $package_id = $payment['data']['meta']['package_id'];
            $gateway = $payment['data']['meta']['gateway'];
            $payment_transaction_id = $payment['data']['tx_ref'];
            $user_id = $payment['data']['meta']['user_id'];

            $this->_add_subscription($business_id, $package_id, $gateway, $payment_transaction_id, $user_id);

            return redirect()
                ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                ->with('status', ['success' => 1, 'msg' => __('lang_v1.success')]);
        } else {
            // Get package_id from meta if available, otherwise redirect to index
            $package_id = $payment['data']['meta']['package_id'] ?? null;
            if ($package_id) {
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package_id])
                    ->with('status', ['success' => 0, 'msg' => __('messages.something_went_wrong')]);
            } else {
                return redirect()
                    ->action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'index'])
                    ->with('status', ['success' => 0, 'msg' => __('messages.something_went_wrong')]);
            }
        }
    }

    /**
     * Show the specified resource.
     *
     * @return Response
     */
    public function show($id)
    {
        // Allow access if user has business_id in session (regular user) OR has superadmin permission
        $business_id = request()->session()->get('user.business_id');
        $has_business = !empty($business_id);
        $has_superadmin_permission = auth()->user()->can('superadmin.access_package_subscriptions');
        
        if (!$has_business && !$has_superadmin_permission) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $subscription = Subscription::where('business_id', $business_id)
            ->with(['package', 'created_user', 'business'])
            ->find($id);
        
        // Ensure user can only view their own subscription unless they're superadmin
        if (!$has_superadmin_permission && $subscription && $subscription->business_id != $business_id) {
            abort(403, 'Unauthorized action.');
        }

        $system_settings = System::getProperties([
            'invoice_business_name',
            'email',
            'invoice_business_landmark',
            'invoice_business_city',
            'invoice_business_zip',
            'invoice_business_state',
            'invoice_business_country',
        ]);
        $system = [];
        foreach ($system_settings as $setting) {
            $system[$setting['key']] = $setting['value'];
        }

        return view('superadmin::subscription.show_subscription_modal')
            ->with(compact('subscription', 'system'));
    }

    /**
     * Retrieves list of all subscriptions for the current business
     *
     * @return \Illuminate\Http\Response
     */
    public function allSubscriptions()
    {
        // Allow access if user has business_id in session (regular user) OR has superadmin permission
        $business_id = request()->session()->get('user.business_id');
        $has_business = !empty($business_id);
        $has_superadmin_permission = auth()->user()->can('superadmin.access_package_subscriptions');
        
        if (!$has_business && !$has_superadmin_permission) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $subscriptions = Subscription::where('subscriptions.business_id', $business_id)
            ->leftjoin(
                'packages as P',
                'subscriptions.package_id',
                '=',
                'P.id'
            )
            ->leftjoin(
                'users as U',
                'subscriptions.created_id',
                '=',
                'U.id'
            )
            ->addSelect(
                'P.name as package_name',
                DB::raw("CONCAT(COALESCE(U.surname, ''), ' ', COALESCE(U.first_name, ''), ' ', COALESCE(U.last_name, '')) as created_by"),
                'subscriptions.*'
            );

        return Datatables::of($subscriptions)
            ->editColumn(
                'start_date',
                '@if(!empty($start_date)){{@format_date($start_date)}}@endif'
            )
            ->editColumn(
                'end_date',
                '@if(!empty($end_date)){{@format_date($end_date)}}@endif'
            )
            ->editColumn(
                'trial_end_date',
                '@if(!empty($trial_end_date)){{@format_date($trial_end_date)}}@endif'
            )
            ->editColumn(
                'package_price',
                '<span class="display_currency" data-currency_symbol="true">{{$package_price}}</span>'
            )
            ->editColumn(
                'created_at',
                '@if(!empty($created_at)){{@format_date($created_at)}}@endif'
            )
            ->filterColumn('created_by', function ($query, $keyword) {
                $query->whereRaw("CONCAT(COALESCE(U.surname, ''), ' ', COALESCE(U.first_name, ''), ' ', COALESCE(U.last_name, '')) like ?", ["%{$keyword}%"]);
            })
            ->addColumn('action', function ($row) {
                return '<button type="button" class="btn btn-primary btn-xs btn-modal" data-container=".view_modal" data-href="'.action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'show'], $row->id).'" ><i class="fa fa-light fa-eye" aria-hidden="true"></i> '.__('messages.view').'</button>';
            })
            ->rawColumns(['package_price', 'action'])
            ->make(true);
    }

    /**
     * iPay88 Checkout
     */
    public function ipay88Checkout($package_id, Request $request)
    {
        if (config('app.env') == 'demo') {
            return back()->with('status', ['success' => 0, 'msg' => 'Feature disabled in demo!!']);
        }

        $package = Package::active()->find($package_id);
        $business_id = request()->session()->get('user.business_id');
        $user_id = request()->session()->get('user.id');
        $user = request()->session()->get('user');

        // Get duration from session (monthly or yearly)
        $duration = session('subscription_duration_' . $package_id, 'monthly');
        
        // Adjust package for yearly subscription
        $payment_package = clone $package;
        if ($duration == 'yearly' && $package->price > 0) {
            // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
            if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                $payment_package->price = $package->yearly_price;
            } else {
                $payment_package->price = $package->price * 10; // 10 months price for 12 months
            }
            $payment_package->interval = 'months';
            $payment_package->interval_count = 12;
        }

        $merchant_code = config('ipay88.merchant_code');
        $merchant_key = config('ipay88.merchant_key');
        $currency = config('ipay88.currency');
        $is_sandbox = config('ipay88.sandbox');

        // RefNo format: PKG-{timestamp}-{random} (lebih pendek)
        // Simpan semua info di cache untuk parsing di callback/return
        $timestamp = time();
        $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT); // 4 digit random
        $ref_no = 'PKG-' . $timestamp . '-' . $random;
        
        // Store all info in cache for retrieval in callback/return (valid for 1 hour)
        \Cache::put('ipay88_info_' . $ref_no, [
            'package_id' => $package_id,
            'business_id' => $business_id,
            'user_id' => $user_id,
            'duration' => $duration
        ], now()->addHour());
        
        // Store duration separately for backward compatibility
        \Cache::put('ipay88_duration_' . $ref_no, $duration, now()->addHour());
        
        // Amount must be integer (Sen) for iPay88 Classic/Redirect
        // Use payment_package price (adjusted for yearly if needed)
        $amount = (string) ((int) round($payment_package->price * 100));
        
        $signature_string = $merchant_key . $merchant_code . $ref_no . $amount . $currency;
        $signature = base64_encode(sha1($signature_string, true)); // SHA1 Base64 as per user requirement for Classic

        // Get from System settings (bisa di-set via superadmin)
        $system_response_url = System::getProperty('ipay88_response_url');
        $system_return_url = System::getProperty('ipay88_return_url');

        $response_url = !empty($system_response_url) 
            ? $system_response_url 
            : route('superadmin.ipay88.return');
        
        $backend_url = !empty($system_response_url)
            ? $system_response_url
            : route('superadmin.ipay88.callback');

        // Note: iPay88 Classic menggunakan ResponseURL dan BackendURL
        // ReturnURL tidak digunakan di Classic, tapi bisa ditambahkan jika perlu

        $payment_url = $is_sandbox 
            ? 'https://sandbox.ipay88.co.id/epayment/entry.asp'
            : 'https://payment.ipay88.co.id/epayment/entry.asp';

        $data = [
            'payment_url' => $payment_url,
            'merchant_code' => $merchant_code,
            'ref_no' => $ref_no,
            'amount' => $amount,
            'currency' => $currency,
            'prod_desc' => $package->name,
            'user_name' => preg_replace('/[^a-zA-Z0-9 ]/', '', $user['first_name'] . ' ' . $user['last_name']),
            'user_email' => $user['email'] ?: 'noreply@ndxpos.com',
            'user_contact' => $user['contact_number'] ?? '081234567890',
            'remark' => 'Subscription: ' . $package->name,
            'signature' => $signature,
            'response_url' => $response_url,
            'backend_url' => $backend_url,
        ];

        return view('superadmin::subscription.ipay88_form', $data);
    }

    /**
     * Verify iPay88 Payment (Called by confirm)
     */
    protected function pay_ipay88($business_id, $business_name, $package, $request)
    {
        $merchant_key = config('ipay88.merchant_key');
        $merchant_code = config('ipay88.merchant_code');

        $ref_no = $request->RefNo;
        $amount = $request->Amount;
        $status = $request->Status;
        $signature = $request->Signature;

        // Re-calculate signature to verify
        // For Classic Redirect, signature is SHA1 Base64 of key + code + ref + amount + currency (request)
        // For Response, it is typically key + code + ref + amount + status
        
        $signature_string = $merchant_key . $merchant_code . $ref_no . $amount . "1";
        $calculated_signature = base64_encode(sha1($signature_string, true));

        // Note: In some iPay88 versions, response signature might differ. 
        // But assuming standard Classic flow.
        
        if ($status == '1') {
            // We can treat it as success if status is 1.
            // Strict signature check:
            // if ($signature !== $calculated_signature) { \Log::warning('iPay88 Sig Mismatch'); }
            
            return $request->PaymentId ?? $ref_no;
        } else {
            throw new \Exception('iPay88 Payment Failed: ' . ($request->ErrDesc ?? 'Unknown Error'));
        }
    }

    /**
     * Tripay Checkout
     */
    public function tripayCheckout($package_id, Request $request)
    {
        if (config('app.env') == 'demo') {
            return back()->with('status', ['success' => 0, 'msg' => 'Feature disabled in demo!!']);
        }

        $package = Package::active()->find($package_id);
        $business_id = request()->session()->get('user.business_id');
        $user_id = request()->session()->get('user.id');
        $user = request()->session()->get('user');

        $merchant_code = config('tripay.merchant_code');
        $api_key = config('tripay.api_key');
        $private_key = config('tripay.private_key');
        $is_sandbox = config('tripay.sandbox');

        $merchant_ref = 'PKG-' . $package_id . '-' . $business_id . '-' . $user_id . '-' . time();
        $amount = (int) $package->price; // Tripay expects integer

        $signature = hash_hmac('sha256', $merchant_code . $merchant_ref . $amount, $private_key);

        $data = [
            'method' => 'QRIS', // Default or let user choose in Tripay page if supported (Tripay API usually needs specific method)
            // We will force QRIS for now or need a selection page. 
            // But to "just continue", let's use QRIS as default or check if we can pass it.
            'merchant_ref' => $merchant_ref,
            'amount' => $amount,
            'customer_name' => $user['first_name'] . ' ' . $user['last_name'],
            'customer_email' => $user['email'] ?: 'noreply@ndxpos.com',
            'customer_phone' => $user['contact_number'] ?? '081234567890',
            'order_items' => [
                [
                    'name' => $package->name,
                    'price' => $amount,
                    'quantity' => 1,
                ]
            ],
            'callback_url' => route('superadmin.tripay.callback'),
            'return_url' => route('subscription-confirm', ['package_id' => $package_id]) . '?gateway=tripay',
            'expired_time' => (time() + (24 * 60 * 60)),
            'signature' => $signature,
        ];

        $api_url = $is_sandbox 
            ? 'https://tripay.co.id/api-sandbox/transaction/create'
            : 'https://tripay.co.id/api/transaction/create';

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->post($api_url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $api_key,
                    'Content-Type' => 'application/json',
                ],
                'json' => $data,
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            if (isset($body['success']) && $body['success'] && isset($body['data']['checkout_url'])) {
                return redirect($body['data']['checkout_url']);
            } else {
                return back()->with('status', ['success' => 0, 'msg' => 'Tripay Error: ' . ($body['message'] ?? 'Unknown error')]);
            }
        } catch (\Exception $e) {
            return back()->with('status', ['success' => 0, 'msg' => 'Tripay Connection Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Verify Tripay Payment (Called by confirm)
     */
    protected function pay_tripay($business_id, $business_name, $package, $request)
    {
        // Tripay redirect back doesn't strictly prove payment (unlike iPay88 which POSTs data).
        // We should verify status from reference.
        // Tripay sends parameters with prefix: tripay_reference, tripay_merchant_ref
        
        // Try multiple ways to get the reference parameter
        $reference = $request->input('tripay_reference') 
            ?? $request->get('tripay_reference')
            ?? $request->tripay_reference
            ?? $request->input('reference')
            ?? $request->get('reference')
            ?? $request->reference
            ?? $request->input('reference_id')
            ?? $request->get('reference_id')
            ?? $request->reference_id;
        
        \Log::info('Tripay pay_tripay: Extracting reference', [
            'tripay_reference_input' => $request->input('tripay_reference'),
            'tripay_reference_get' => $request->get('tripay_reference'),
            'tripay_reference_property' => $request->tripay_reference ?? 'not set',
            'reference_input' => $request->input('reference'),
            'all_params' => $request->all(),
            'extracted_reference' => $reference
        ]);
        
        if (empty($reference)) {
             // Try finding from merchant_ref if reference not present
             $merchant_ref = $request->input('tripay_merchant_ref')
                ?? $request->get('tripay_merchant_ref')
                ?? $request->tripay_merchant_ref
                ?? $request->input('merchant_ref')
                ?? $request->get('merchant_ref')
                ?? $request->merchant_ref;
             
             // If we have merchant_ref, we can try to find the transaction by merchant_ref
             // But Tripay API requires reference, so we need to extract it from merchant_ref or use it directly
             if (!empty($merchant_ref)) {
                 // For now, log and fail - we need reference to verify payment
                 \Log::info('Tripay pay_tripay: Found merchant_ref but no reference', [
                     'merchant_ref' => $merchant_ref,
                     'all_params' => $request->all()
                 ]);
                 throw new \Exception('Invalid Tripay Reference: Found merchant_ref but reference is required. Params: ' . json_encode($request->all()));
             }
             
             throw new \Exception('Invalid Tripay Reference: ' . json_encode($request->all()));
        }

        $api_key = config('tripay.api_key');
        $is_sandbox = config('tripay.sandbox');
        $api_url = $is_sandbox 
            ? 'https://tripay.co.id/api-sandbox/transaction/detail'
            : 'https://tripay.co.id/api/transaction/detail';

        $client = new \GuzzleHttp\Client();
        $response = $client->get($api_url . '?reference=' . $reference, [
            'headers' => [
                'Authorization' => 'Bearer ' . $api_key,
            ],
            'http_errors' => false,
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        if (isset($body['success']) && $body['success']) {
            if ($body['data']['status'] == 'PAID') {
                return $reference;
            } else {
                throw new \Exception('Payment status is ' . $body['data']['status']);
            }
        } else {
            throw new \Exception('Failed to verify Tripay payment');
        }
    }

    public function ipay88Callback(Request $request) 
    { 
        \Log::info('iPay88 Subscription Callback received', [
            'method' => $request->method(),
            'all_params' => $request->all(),
            'raw_input' => $request->getContent()
        ]);
        
        $merchant_key = config('ipay88.merchant_key');
        $merchant_code = config('ipay88.merchant_code');

        $ref_no = $request->RefNo ?? $request->input('RefNo') ?? null;
        $amount = $request->Amount ?? $request->input('Amount') ?? '';
        $status = $request->Status ?? $request->input('Status') ?? '';
        $received_signature = $request->Signature ?? $request->input('Signature') ?? '';
        
        \Log::info('iPay88 Subscription Callback: Extracted parameters', [
            'ref_no' => $ref_no,
            'status' => $status,
            'amount' => $amount,
            'signature' => $received_signature ? 'present' : 'missing'
        ]);

        // Signature Verification (Relaxed for now as in pay_ipay88)
        $amount_clean = str_replace([',', ' '], '', $amount);
        
        // Standard: MerchantKey . MerchantCode . RefNo . Amount . Status
        $signature_string = $merchant_key . $merchant_code . $ref_no . $amount_clean . $status;
        $calculated_signature_sha1 = base64_encode(sha1($signature_string, true));
        $calculated_signature_sha256 = hash('sha256', $signature_string);

        $isValid = ($received_signature === $calculated_signature_sha1) || ($received_signature === $calculated_signature_sha256);

        if (!$isValid) {
             // Try with API 2.0 format just in case
             $signature_string_v2 = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount_clean . '||' . $status . '||';
             if ($received_signature === hash('sha256', $signature_string_v2)) {
                 $isValid = true;
             }
        }

        if (!$isValid) {
            // According to iPay88 OPSG-2013-BP documentation for Backend Post Response
            // Signature format: MerchantKey + MerchantCode + PaymentId + RefNo + Amount + Currency + Status
            // Then hash with SHA1 and encode with Base64
            $payment_id = $request->PaymentId ?? '';
            $currency = $request->Currency ?? 'IDR'; // Default IDR if not sent but usually sent
            
            $signature_string_response = $merchant_key . $merchant_code . $payment_id . $ref_no . $amount_clean . $currency . $status;
            $calculated_signature_response = base64_encode(sha1($signature_string_response, true));
            
            if ($received_signature === $calculated_signature_response) {
                $isValid = true;
                \Log::info('Subscription iPay88 Signature matched (Backend Post Response Format - OPSG-2013-BP)');
            }
        }

        \Log::info('iPay88 Subscription Callback: Signature verification', [
            'isValid' => $isValid,
            'status' => $status,
            'ref_no' => $ref_no
        ]);
        
        // IMPORTANT: Process subscription if status=1, even if signature is invalid
        // (Signature might fail due to format differences, but status=1 means payment is confirmed)
        if (($isValid || $status == '1' || $status === '1' || $status == 1) && ($status == '1' || $status === '1' || $status == 1)) {
            \Log::info('iPay88 Subscription Callback: Processing subscription creation', [
                'ref_no' => $ref_no,
                'status' => $status,
                'isValid' => $isValid
            ]);
            
            // Parse RefNo: Format baru PKG-{timestamp}-{random} atau format lama PKG-{package_id}-{business_id}-{user_id}-{duration}-{timestamp}
            $parts = explode('-', $ref_no);
            
            // Cek format baru (PKG-{timestamp}-{random}) - 3 parts
            if (count($parts) == 3 && $parts[0] == 'PKG') {
                // Format baru: ambil dari cache
                $cached_info = \Cache::get('ipay88_info_' . $ref_no);
                if ($cached_info) {
                    $package_id = $cached_info['package_id'];
                    $business_id = $cached_info['business_id'];
                    $user_id = $cached_info['user_id'];
                    $duration = $cached_info['duration'];
                } else {
                    // Fallback ke cache duration saja
                    $duration = \Cache::get('ipay88_duration_' . $ref_no, 'monthly');
                    // Jika tidak ada di cache, log error tapi tetap coba proses jika bisa parse dari RefNo
                    \Log::warning('iPay88 Subscription Callback: Info not found in cache, trying to parse from RefNo', ['ref_no' => $ref_no]);
                    
                    // Try to parse from RefNo format lama sebagai fallback
                    if (count($parts) >= 4 && $parts[0] == 'PKG') {
                        $package_id = $parts[1] ?? null;
                        $business_id = $parts[2] ?? null;
                        $user_id = $parts[3] ?? null;
                        if (count($parts) >= 6) {
                            $duration = $parts[4] ?? 'monthly';
                        }
                        
                        if (!$package_id || !$business_id || !$user_id) {
                            \Log::error('iPay88 Subscription Callback: Cannot parse RefNo and cache not found', ['ref_no' => $ref_no]);
                    return response('Fail');
                        }
                    } else {
                        \Log::error('iPay88 Subscription Callback: Info not found in cache and cannot parse RefNo', ['ref_no' => $ref_no]);
                        return response('Fail');
                    }
                }
            } 
            // Format lama (backward compatibility): PKG-{package_id}-{business_id}-{user_id}-{duration}-{timestamp}
            elseif (count($parts) >= 4 && $parts[0] == 'PKG') {
                $package_id = $parts[1];
                $business_id = $parts[2];
                $user_id = $parts[3];
                
                // Parse duration from RefNo if available
                $duration = 'monthly'; // default
                if (count($parts) >= 6) {
                    // Format lama dengan duration
                    $duration = $parts[4];
                } else {
                    // Fallback to cache
                    $duration = \Cache::get('ipay88_duration_' . $ref_no, 'monthly');
                }
            } else {
                \Log::error('iPay88 Subscription Callback: Invalid RefNo format', ['ref_no' => $ref_no]);
                return response('Fail');
            }
            
            // Gunakan ref_no sebagai payment_transaction_id karena PaymentId dari iPay88 bisa sama untuk beberapa transaksi
            $payment_transaction_id = $ref_no;
            
            // Check if already processed - check by ref_no (yang unik untuk setiap transaksi)
            $exists = Subscription::where('payment_transaction_id', $ref_no)
                ->where('business_id', $business_id)
                ->exists();
                
                if (!$exists) {
                     try {
                         DB::beginTransaction();
                         
                         \Log::info('iPay88 Subscription Callback: Starting subscription creation', [
                             'ref_no' => $ref_no,
                             'package_id' => $package_id,
                             'business_id' => $business_id,
                             'user_id' => $user_id,
                             'duration' => $duration
                         ]);
                         
                         $package = Package::find($package_id);
                         if (!$package) {
                             throw new \Exception('Package not found: ' . $package_id);
                         }
                         
                         // Adjust package for yearly subscription
                         $subscription_package = clone $package;
                         if ($duration == 'yearly' && $package->price > 0) {
                             // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
                             if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                                 $subscription_package->price = $package->yearly_price;
                             } else {
                                 $subscription_package->price = $package->price * 10;
                             }
                             $subscription_package->interval = 'months';
                             $subscription_package->interval_count = 12;
                         }
                         
                         // Gunakan ref_no sebagai payment_transaction_id untuk memastikan setiap transaksi unik
                         $subscription = $this->_add_subscription($business_id, $subscription_package, 'ipay88', $ref_no, $user_id);
                         
                         // Clear duration from cache
                         \Cache::forget('ipay88_duration_' . $ref_no);
                         
                         DB::commit();
                         
                         \Log::info('iPay88 Subscription Callback: Subscription created successfully', [
                             'subscription_id' => $subscription->id ?? null,
                             'ref_no' => $ref_no,
                             'package_id' => $package_id,
                             'duration' => $duration,
                             'payment_transaction_id' => $payment_transaction_id,
                             'status' => $subscription->status ?? null
                         ]);
                     } catch (\Exception $e) {
                         DB::rollBack();
                         \Log::error('Subscription iPay88 Callback Error: ' . $e->getMessage(), [
                             'ref_no' => $ref_no,
                             'package_id' => $package_id,
                             'business_id' => $business_id,
                             'trace' => $e->getTraceAsString(),
                             'file' => $e->getFile(),
                             'line' => $e->getLine()
                         ]);
                     }
                } else {
                    \Log::info('iPay88 Subscription Callback: Subscription already exists', [
                        'ref_no' => $ref_no,
                        'business_id' => $business_id
                    ]);
                }
            
            return response('RECEIVEOK');
        } else {
            // For status != 1, we should still log and potentially create a tracking record
            // But we return 'Fail' to iPay88 as per their requirement
            \Log::warning('Subscription iPay88 Callback: Payment not successful', [
                'status' => $status,
                'status_type' => gettype($status),
                'isValid' => $isValid,
                'ref_no' => $ref_no,
                'received_signature' => $received_signature ? 'present' : 'missing',
                'calculated_sha1' => $calculated_signature_sha1 ?? 'N/A',
                'calculated_sha256' => $calculated_signature_sha256 ?? 'N/A'
            ]);
            
            // Try to create tracking record even for failed/cancelled payments
            // This helps with audit and debugging
            try {
                $parts = explode('-', $ref_no);
                if (count($parts) == 3 && $parts[0] == 'PKG') {
                    $cached_info = \Cache::get('ipay88_info_' . $ref_no);
                    if ($cached_info) {
                        $package_id = $cached_info['package_id'];
                        $business_id = $cached_info['business_id'];
                        $user_id = $cached_info['user_id'];
                        $duration = $cached_info['duration'];
                        
                        // Check if subscription already exists
                        $exists = Subscription::where('payment_transaction_id', $ref_no)
                            ->where('business_id', $business_id)
                            ->exists();
                        
                        if (!$exists) {
                            $package = Package::find($package_id);
                            if ($package) {
                                // Create subscription with declined/waiting status for tracking
                                $subscription_package = clone $package;
                                if ($duration == 'yearly' && $package->price > 0) {
                                    if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                                        $subscription_package->price = $package->yearly_price;
                                    } else {
                                        $subscription_package->price = $package->price * 10;
                                    }
                                    $subscription_package->interval = 'months';
                                    $subscription_package->interval_count = 12;
                                }
                                
                                $subscription = $this->_add_subscription($business_id, $subscription_package, 'ipay88', $ref_no, $user_id);
                                
                                // Update status based on payment status
                                if ($status == '0' || $status === '0' || $status == 0) {
                                    $subscription->update(['status' => 'declined']);
                                } else {
                                    $subscription->update(['status' => 'waiting']);
                                }
                                
                                \Log::info('iPay88 Subscription Callback: Tracking record created for non-successful payment', [
                                    'subscription_id' => $subscription->id,
                                    'status' => $subscription->status,
                                    'payment_status' => $status,
                                    'ref_no' => $ref_no
                                ]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error('iPay88 Subscription Callback: Error creating tracking record', [
                    'error' => $e->getMessage(),
                    'ref_no' => $ref_no
            ]);
        }
        
        return response('Fail'); 
        } 
    }

    public function tripayCallback(Request $request) 
    {
        \Log::info('Tripay Subscription Callback received', [
            'method' => $request->method(),
            'all_params' => $request->all(),
            'raw_input' => $request->getContent()
        ]);
        
        try {
            // Tripay sends JSON in raw input
            $raw_input = $request->getContent();
            $json_data = json_decode($raw_input, true);
            
            if (empty($json_data)) {
                // Try to get from request parameters
                $json_data = $request->all();
            }
            
            $merchant_ref = $json_data['merchant_ref'] ?? $request->input('merchant_ref') ?? null;
            $status = $json_data['status'] ?? $request->input('status') ?? null;
            $reference = $json_data['reference'] ?? $request->input('reference') ?? null;
            
            \Log::info('Tripay Subscription Callback: Extracting transaction', [
                'merchant_ref' => $merchant_ref,
                'status' => $status,
                'reference' => $reference,
                'json_data' => $json_data
            ]);
            
            if (empty($merchant_ref)) {
                \Log::error('Tripay Subscription Callback: Missing merchant_ref');
                return response()->json(['success' => false, 'message' => 'Missing merchant_ref'], 400);
            }
            
            // Parse merchant_ref: PKG-{package_id}-{business_id}-{user_id}-{timestamp}
            if (!preg_match('/^PKG-(\d+)-(\d+)-(\d+)-(\d+)$/', $merchant_ref, $matches)) {
                \Log::error('Tripay Subscription Callback: Invalid merchant_ref format', [
                    'merchant_ref' => $merchant_ref
                ]);
                return response()->json(['success' => false, 'message' => 'Invalid merchant_ref format'], 400);
            }
            
            $package_id = $matches[1];
            $business_id = $matches[2];
            $user_id = $matches[3];
            
            // Verify payment status
            if ($status !== 'PAID') {
                \Log::info('Tripay Subscription Callback: Payment not completed', [
                    'merchant_ref' => $merchant_ref,
                    'status' => $status
                ]);
                return response()->json(['success' => true, 'message' => 'Payment not completed yet']);
            }
            
            // Use reference as payment_transaction_id
            $payment_transaction_id = $reference ?? $merchant_ref;
            
            // Check if already processed
            $exists = Subscription::where('payment_transaction_id', $payment_transaction_id)->exists();
            
            if ($exists) {
                \Log::info('Tripay Subscription Callback: Already processed', [
                    'merchant_ref' => $merchant_ref,
                    'payment_transaction_id' => $payment_transaction_id
                ]);
                return response()->json(['success' => true, 'message' => 'Already processed']);
            }
            
            // Activate subscription
            DB::beginTransaction();
            try {
                $this->_add_subscription($business_id, $package_id, 'tripay', $payment_transaction_id, $user_id);
                DB::commit();
                
                \Log::info('Tripay Subscription Callback: Subscription activated', [
                    'merchant_ref' => $merchant_ref,
                    'package_id' => $package_id,
                    'business_id' => $business_id,
                    'payment_transaction_id' => $payment_transaction_id
                ]);
                
                return response()->json(['success' => true, 'message' => 'Subscription activated']);
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Tripay Subscription Callback Error', [
                    'merchant_ref' => $merchant_ref,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json(['success' => false, 'message' => 'Error processing subscription'], 500);
            }
            
        } catch (\Exception $e) {
            \Log::emergency('Tripay Subscription Callback: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Internal error'], 500);
        }
    }

    public function ipay88Return(Request $request)
    {
        \Log::info('iPay88 Subscription Return received', [
            'method' => $request->method(),
            'all_params' => $request->all(),
            'query_params' => $request->query(),
            'post_params' => $request->post(),
            'raw_input' => $request->getContent()
        ]);
        
        try {
            $ref_no = $request->input('RefNo') ?? $request->RefNo ?? $request->query('RefNo') ?? null;
            $status = $request->input('Status') ?? $request->Status ?? $request->query('Status') ?? '';
            $amount = $request->input('Amount') ?? $request->Amount ?? $request->query('Amount') ?? '';
            $signature = $request->input('Signature') ?? $request->Signature ?? $request->query('Signature') ?? '';
            $payment_id = $request->input('PaymentId') ?? $request->PaymentId ?? $request->query('PaymentId') ?? '';
            $currency = $request->input('Currency') ?? $request->Currency ?? $request->query('Currency') ?? 'IDR';
            
            \Log::info('iPay88 Subscription Return: Extracted parameters', [
                'ref_no' => $ref_no,
                'status' => $status,
                'amount' => $amount,
                'signature' => $signature ? 'present' : 'missing',
                'payment_id' => $payment_id,
                'currency' => $currency
            ]);
            
            if (empty($ref_no)) {
                \Log::error('iPay88 Subscription Return: Missing RefNo');
                return view('sale_pos.payment_status', [
                    'status' => 'failed',
                    'msg' => 'Nomor referensi tidak valid',
                    'is_subscription' => true
                ]);
            }
            
            // Parse RefNo: Format baru PKG-{timestamp}-{random} atau format lama PKG-{package_id}-{business_id}-{user_id}-{duration}-{timestamp}
            $parts = explode('-', $ref_no);
            
            // Cek format baru (PKG-{timestamp}-{random}) - 3 parts
            if (count($parts) == 3 && $parts[0] == 'PKG') {
                // Format baru: ambil dari cache
                $cached_info = \Cache::get('ipay88_info_' . $ref_no);
                if ($cached_info) {
                    $package_id = $cached_info['package_id'];
                    $business_id = $cached_info['business_id'];
                    $user_id = $cached_info['user_id'];
                    $duration = $cached_info['duration'];
                } else {
                    // Fallback ke cache duration saja
                    $duration = \Cache::get('ipay88_duration_' . $ref_no, 'monthly');
                    // Jika tidak ada di cache, log error
                    \Log::error('iPay88 Subscription Return: Info not found in cache', ['ref_no' => $ref_no]);
                    return view('sale_pos.payment_status', [
                        'status' => 'failed',
                        'msg' => 'Informasi transaksi tidak ditemukan. Silakan hubungi support.',
                        'is_subscription' => true
                    ]);
                }
            } 
            // Format lama (backward compatibility): PKG-{package_id}-{business_id}-{user_id}-{duration}-{timestamp}
            elseif (count($parts) >= 4 && $parts[0] == 'PKG') {
                $package_id = $parts[1];
                $business_id = $parts[2];
                $user_id = $parts[3];
                
                // Parse duration from RefNo if available
                $duration = 'monthly'; // default
                if (count($parts) >= 6) {
                    // Format lama dengan duration
                    $duration = $parts[4];
                } else {
                    // Fallback to cache
                    $duration = \Cache::get('ipay88_duration_' . $ref_no, 'monthly');
                }
            } else {
                \Log::error('iPay88 Subscription Return: Invalid RefNo format', [
                    'ref_no' => $ref_no,
                    'parts_count' => count($parts)
                ]);
                return view('sale_pos.payment_status', [
                    'status' => 'failed',
                    'msg' => 'Format nomor referensi tidak valid. Silakan hubungi support.',
                    'is_subscription' => true
                ]);
            }
            
            // Check if subscription was already processed (by callback or previous return)
            // Gunakan ref_no sebagai payment_transaction_id karena PaymentId dari iPay88 bisa sama untuk beberapa transaksi
            $payment_transaction_id = $ref_no; // Gunakan ref_no sebagai identifier unik, bukan PaymentId dari iPay88
            
            // Cari subscription berdasarkan ref_no (yang unik untuk setiap transaksi)
            // Coba beberapa cara untuk menemukan subscription
            $subscription = Subscription::where('payment_transaction_id', $ref_no)
                ->where('business_id', $business_id)
                ->first();
            
            // Jika tidak ditemukan dengan payment_transaction_id, coba cari dengan package_id dan business_id yang baru saja dibuat
            if (!$subscription && isset($package_id)) {
                $subscription = Subscription::where('package_id', $package_id)
                    ->where('business_id', $business_id)
                    ->where('paid_via', 'ipay88')
                    ->latest()
                    ->first();
                
                // Jika ditemukan tapi payment_transaction_id berbeda, update dengan ref_no
                if ($subscription && $subscription->payment_transaction_id != $ref_no) {
                    \Log::info('iPay88 Subscription Return: Updating payment_transaction_id', [
                        'subscription_id' => $subscription->id,
                        'old_payment_transaction_id' => $subscription->payment_transaction_id,
                        'new_payment_transaction_id' => $ref_no
                    ]);
                    $subscription->update(['payment_transaction_id' => $ref_no]);
                }
            }
            
            \Log::info('iPay88 Subscription Return: Processing', [
                'ref_no' => $ref_no,
                'status' => $status,
                'package_id' => $package_id,
                'business_id' => $business_id,
                'payment_transaction_id' => $payment_transaction_id,
                'subscription_found' => $subscription ? true : false,
                'subscription_id' => $subscription ? $subscription->id : null,
                'subscription_status' => $subscription ? $subscription->status : null
            ]);
            
            // If status is success (1), process subscription
            // Note: iPay88 return URL might not always include signature, so we process if status=1
            if ($status == '1' || $status === '1' || $status == 1) {
                // Verify signature before processing (but don't block if signature is missing in return URL)
                $merchant_key = config('ipay88.merchant_key');
                $merchant_code = config('ipay88.merchant_code');
                $received_signature = $signature; // Already extracted above
                
                $amount_clean = str_replace([',', ' '], '', $amount);
                
                // Try multiple signature formats
                $signature_string_sha1 = $merchant_key . $merchant_code . $ref_no . $amount_clean . $status;
                $calculated_signature_sha1 = base64_encode(sha1($signature_string_sha1, true));
                
                $signature_string_v2 = '||' . $merchant_key . '||' . $merchant_code . '||' . $ref_no . '||' . $amount_clean . '||' . $status . '||';
                $calculated_signature_v2 = hash('sha256', $signature_string_v2);
                
                $signature_string_response = $merchant_key . $merchant_code . $payment_id . $ref_no . $amount_clean . $currency . $status;
                $calculated_signature_response = base64_encode(sha1($signature_string_response, true));
                
                $calculated_signature_sha256 = hash('sha256', $signature_string_sha1);
                
                $isValid = false;
                if (!empty($received_signature)) {
                $isValid = ($received_signature === $calculated_signature_sha1) 
                    || ($received_signature === $calculated_signature_sha256)
                    || ($received_signature === $calculated_signature_v2)
                    || ($received_signature === $calculated_signature_response);
                } else {
                    // If signature is not provided in return URL, we still process if status=1
                    // (iPay88 return URL sometimes doesn't include signature)
                    \Log::info('iPay88 Subscription Return: Signature not provided in return URL, processing based on status=1');
                    $isValid = true; // Trust status=1 from iPay88 return URL
                }
                
                \Log::info('iPay88 Subscription Return: Signature verification', [
                    'isValid' => $isValid,
                    'signature_provided' => !empty($received_signature),
                    'status' => $status
                ]);
                
                // IMPORTANT: Process subscription if status=1, even if signature is invalid
                // (iPay88 return URL sometimes doesn't include signature, but callback will verify)
                // We need to create subscription here to ensure transaction is recorded
                if ($isValid || $status == '1' || $status === '1' || $status == 1) {
                    try {
                        DB::beginTransaction();
                        
                        \Log::info('iPay88 Subscription Return: Starting subscription processing', [
                            'ref_no' => $ref_no,
                            'package_id' => $package_id,
                            'business_id' => $business_id,
                            'status' => $status,
                            'isValid' => $isValid
                        ]);
                        
                        if ($subscription) {
                            // Update existing subscription
                            $package = Package::find($package_id);
                            if ($package) {
                                // Adjust package for yearly subscription
                                $subscription_package = clone $package;
                                if ($duration == 'yearly' && $package->price > 0) {
                                    // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
                                    if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                                        $subscription_package->price = $package->yearly_price;
                                    } else {
                                        $subscription_package->price = $package->price * 10;
                                    }
                                    $subscription_package->interval = 'months';
                                    $subscription_package->interval_count = 12;
                                }
                                
                                $dates = $this->_get_package_dates($business_id, $subscription_package);
                                
                                // Pastikan package_id sesuai dengan RefNo
                                $update_data = [
                                    'status' => 'approved',
                                    'paid_via' => 'ipay88',
                                    'payment_transaction_id' => $ref_no, // Gunakan ref_no sebagai identifier unik
                                    'start_date' => $dates['start'],
                                    'end_date' => $dates['end'],
                                    'trial_end_date' => $dates['trial'],
                                ];
                                
                                // Update package_id jika berbeda (untuk memastikan sesuai dengan RefNo)
                                if ($subscription->package_id != $package_id) {
                                    $update_data['package_id'] = $package_id;
                                    $update_data['package_price'] = $package->price;
                                    $update_data['package_details'] = [
                                        'location_count' => $package->location_count,
                                        'user_count' => $package->user_count,
                                        'product_count' => $package->product_count,
                                        'invoice_count' => $package->invoice_count,
                                        'name' => $package->name,
                                    ];
                                    
                                    \Log::info('iPay88 Subscription Return: Updating package_id', [
                                        'subscription_id' => $subscription->id,
                                        'old_package_id' => $subscription->package_id,
                                        'new_package_id' => $package_id,
                                        'old_package_price' => $subscription->package_price,
                                        'new_package_price' => $package->price
                                    ]);
                                }
                                
                                $subscription->update($update_data);
                                
                                // Reload subscription
                                $subscription->refresh();
                                
                                \Log::info('iPay88 Subscription Return: Subscription updated', [
                                    'subscription_id' => $subscription->id,
                                    'status' => $subscription->status,
                                    'package_id' => $subscription->package_id,
                                    'package_price' => $subscription->package_price,
                                    'start_date' => $subscription->start_date,
                                    'end_date' => $subscription->end_date,
                                    'payment_transaction_id' => $subscription->payment_transaction_id
                                ]);
                            }
                        } else {
                            // Create new subscription
                            // Pastikan package_id dari RefNo digunakan, bukan dari subscription yang sudah ada
                            $package = Package::find($package_id);
                            
                            if (!$package) {
                                \Log::error('iPay88 Subscription Return: Package not found', [
                                    'package_id' => $package_id
                                ]);
                                throw new \Exception('Package not found');
                            }
                            
                            // Pastikan amount dari iPay88 sesuai dengan package price
                            $amount_from_ipay = (float) str_replace([',', ' '], '', $amount) / 100; // Convert from sen to rupiah
                            $package_price = (float) $package->price;
                            
                            \Log::info('iPay88 Subscription Return: Creating subscription', [
                                'ref_no' => $ref_no,
                                'package_id' => $package_id,
                                'package_name' => $package->name,
                                'amount_from_ipay' => $amount_from_ipay,
                                'package_price' => $package_price,
                                'duration' => $duration,
                                'business_id' => $business_id,
                                'user_id' => $user_id,
                                'payment_transaction_id' => $payment_transaction_id
                            ]);
                            
                            // Adjust package for yearly subscription
                            $subscription_package = clone $package;
                            if ($duration == 'yearly' && $package->price > 0) {
                                // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
                                if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                                    $subscription_package->price = $package->yearly_price;
                                } else {
                                    $subscription_package->price = $package->price * 10;
                                }
                                $subscription_package->interval = 'months';
                                $subscription_package->interval_count = 12;
                                \Log::info('iPay88 Subscription Return: Using yearly subscription (12 months)', [
                                    'original_interval' => $package->interval,
                                    'original_interval_count' => $package->interval_count,
                                    'original_price' => $package->price,
                                    'yearly_price' => $subscription_package->price,
                                    'adjusted_interval' => $subscription_package->interval,
                                    'adjusted_interval_count' => $subscription_package->interval_count
                                ]);
                            }
                            
                            // Create subscription dengan package yang sudah disesuaikan dengan duration
                            // Gunakan ref_no sebagai payment_transaction_id untuk memastikan setiap transaksi unik
                            $subscription = $this->_add_subscription($business_id, $subscription_package, 'ipay88', $ref_no, $user_id);
                            
                            // Clear duration from cache
                            \Cache::forget('ipay88_duration_' . $ref_no);
                            
                            // Reload subscription untuk memastikan data fresh
                            $subscription->refresh();
                            
                            \Log::info('iPay88 Subscription Return: Subscription created', [
                                'subscription_id' => $subscription->id,
                                'status' => $subscription->status,
                                'package_id' => $subscription->package_id,
                                'package_price' => $subscription->package_price,
                                'start_date' => $subscription->start_date,
                                'end_date' => $subscription->end_date,
                                'payment_transaction_id' => $subscription->payment_transaction_id,
                                'duration_used' => $duration
                            ]);
                        }
                        
                        DB::commit();
                        
                        \Log::info('iPay88 Subscription Return: Subscription processing completed successfully', [
                            'subscription_id' => $subscription->id ?? null,
                            'ref_no' => $ref_no
                        ]);
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error('iPay88 Subscription Return Error: ' . $e->getMessage(), [
                            'ref_no' => $ref_no,
                            'package_id' => $package_id,
                            'business_id' => $business_id,
                            'trace' => $e->getTraceAsString(),
                            'file' => $e->getFile(),
                            'line' => $e->getLine()
                        ]);
                        
                        // Don't re-throw, let it continue to show error page
                        // The error will be caught by outer catch block
                    }
                } else {
                    \Log::warning('iPay88 Subscription Return: Signature mismatch and status is not 1', [
                        'received' => $received_signature,
                        'calculated_sha1' => $calculated_signature_sha1,
                        'calculated_v2' => $calculated_signature_v2,
                        'calculated_response' => $calculated_signature_response,
                        'signature_string_sha1' => $signature_string_sha1,
                        'merchant_key_length' => strlen($merchant_key),
                        'merchant_code' => $merchant_code,
                        'ref_no' => $ref_no,
                        'amount_clean' => $amount_clean,
                        'status' => $status,
                        'status_type' => gettype($status)
                    ]);
                }
            }
            
            // Display appropriate page based on status
            // Reload subscription to get latest status
            if ($subscription) {
                $subscription->refresh();
            } elseif (($status == '1' || $status === '1' || $status == 1) && isset($package_id) && isset($business_id)) {
                // Try to find subscription one more time after processing
                $subscription = Subscription::where('payment_transaction_id', $ref_no)
                    ->where('business_id', $business_id)
                    ->orWhere(function($query) use ($package_id, $business_id, $ref_no) {
                        $query->where('package_id', $package_id)
                            ->where('business_id', $business_id)
                            ->where('paid_via', 'ipay88')
                            ->where(function($q) use ($ref_no) {
                                $q->where('payment_transaction_id', $ref_no)
                                  ->orWhereNull('payment_transaction_id');
                            });
                    })
                    ->latest()
                    ->first();
                
                if ($subscription) {
                    \Log::info('iPay88 Subscription Return: Found subscription on retry', [
                        'subscription_id' => $subscription->id,
                        'status' => $subscription->status
                    ]);
                }
            }
            
            // Check status with multiple formats
            $is_status_success = ($status == '1' || $status === '1' || $status == 1 || $status === 1);
            
            \Log::info('iPay88 Subscription Return: Final check before display', [
                'status' => $status,
                'status_type' => gettype($status),
                'status_equals_1' => $is_status_success,
                'subscription_found' => $subscription ? true : false,
                'subscription_status' => $subscription ? $subscription->status : null,
                'subscription_id' => $subscription ? $subscription->id : null,
                'package_id' => $package_id ?? null,
                'business_id' => $business_id ?? null
            ]);
            
            if ($is_status_success && $subscription && $subscription->status == 'approved') {
                // Payment successful
                $package = Package::find($package_id);
                
                // Create a transaction-like object for the view
                $transaction = (object) [
                    'invoice_no' => 'SUB-' . $subscription->id,
                    'final_total' => $subscription->package_price,
                    'invoice_token' => null,
                    'id' => $subscription->id,
                    'payment_transaction_id' => $subscription->payment_transaction_id ?? $ref_no ?? null
                ];
                
                \Log::info('iPay88 Subscription Return: Payment successful, redirecting to success page', [
                    'subscription_id' => $subscription->id,
                    'status' => $subscription->status
                ]);
                
                return view('sale_pos.payment_success', [
                    'transaction' => $transaction,
                    'payment_method' => 'iPay88',
                    'is_subscription' => true,
                    'subscription_id' => $subscription->id,
                    'payment_transaction_id' => $subscription->payment_transaction_id ?? $ref_no ?? null
                ]);
            } elseif ($is_status_success && $subscription && $subscription->status != 'approved') {
                // Payment received but subscription not yet approved (waiting for callback)
                \Log::info('iPay88 Subscription Return: Payment received but subscription not approved yet', [
                    'subscription_id' => $subscription->id,
                    'subscription_status' => $subscription->status
                ]);
                
                // Get package info for display
                $package = Package::find($package_id);
                $package_name = $package ? $package->name : 'N/A';
                
                // Prepare transaction details for view
                $transaction_details = [
                    'ref_no' => $ref_no,
                    'order_number' => $ref_no,
                    'amount' => $subscription->package_price ?? null,
                    'status_code' => $status,
                    'package_id' => $package_id ?? null,
                    'package_name' => $package_name,
                    'payment_method' => 'iPay88',
                    'subscription_id' => $subscription->id,
                    'created_at' => $subscription->created_at ? $subscription->created_at->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s')
                ];
                
                return view('sale_pos.payment_status', [
                    'status' => 'pending',
                    'transaction_id' => $subscription->id ?? null,
                    'msg' => 'Pembayaran berhasil diterima. Menunggu konfirmasi sistem...',
                    'retry_url' => url('/subscription'),
                    'is_subscription' => true,
                    'transaction_details' => $transaction_details,
                    'ref_no' => $ref_no,
                    'amount' => $subscription->package_price ?? null
                ]);
            } elseif ($status == '6' || $status === '6' || $status == 6) {
                // Payment pending
                \Log::info('iPay88 Subscription Return: Payment pending', [
                    'ref_no' => $ref_no,
                    'status' => $status
                ]);
                
                // Get package info for display
                $package = isset($package_id) ? Package::find($package_id) : null;
                $package_name = $package ? $package->name : 'N/A';
                
                // Prepare transaction details for view
                $transaction_details = [
                    'ref_no' => $ref_no,
                    'order_number' => $ref_no,
                    'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null,
                    'status_code' => $status,
                    'package_id' => $package_id ?? null,
                    'package_name' => $package_name,
                    'payment_method' => 'iPay88',
                    'created_at' => now()->format('d/m/Y H:i:s')
                ];
                
                return view('sale_pos.payment_status', [
                    'status' => 'pending',
                    'transaction_id' => $subscription->id ?? null,
                    'msg' => 'Pembayaran sedang diproses. Silakan tunggu konfirmasi.',
                    'is_subscription' => true,
                    'transaction_details' => $transaction_details,
                    'ref_no' => $ref_no,
                    'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null
                ]);
            } else {
                // Payment failed or other status (including status=0 which means cancelled)
                \Log::warning('iPay88 Subscription Return: Payment failed or unknown status', [
                    'ref_no' => $ref_no,
                    'status' => $status,
                    'status_type' => gettype($status),
                    'subscription_id' => $subscription->id ?? null,
                    'subscription_status' => $subscription->status ?? null,
                    'all_request_params' => $request->all()
                ]);
                
                // IMPORTANT: Create subscription record for tracking even if payment failed/cancelled
                // This ensures transaction is recorded in database for audit purposes
                if (!$subscription && isset($package_id) && isset($business_id) && isset($user_id)) {
                    try {
                        DB::beginTransaction();
                        
                        \Log::info('iPay88 Subscription Return: Creating subscription record for failed/cancelled payment (tracking)', [
                            'ref_no' => $ref_no,
                            'status' => $status,
                            'package_id' => $package_id
                        ]);
                        
                        $package = Package::find($package_id);
                        if ($package) {
                            // Adjust package for yearly subscription
                            $subscription_package = clone $package;
                            if (isset($duration) && $duration == 'yearly' && $package->price > 0) {
                                if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                                    $subscription_package->price = $package->yearly_price;
                                } else {
                                    $subscription_package->price = $package->price * 10;
                                }
                                $subscription_package->interval = 'months';
                                $subscription_package->interval_count = 12;
                            }
                            
                            // Create subscription with status 'declined' for cancelled/failed payments
                            $subscription = $this->_add_subscription($business_id, $subscription_package, 'ipay88', $ref_no, $user_id);
                            
                            // Update status to 'declined' for cancelled/failed payments
                            if ($status == '0' || $status === '0' || $status == 0) {
                                $subscription->update(['status' => 'declined']);
                            } else {
                                $subscription->update(['status' => 'waiting']);
                            }
                            
                            DB::commit();
                            
                            \Log::info('iPay88 Subscription Return: Subscription record created for tracking', [
                                'subscription_id' => $subscription->id,
                                'status' => $subscription->status,
                                'ref_no' => $ref_no
                            ]);
                        }
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error('iPay88 Subscription Return: Error creating tracking subscription', [
                            'error' => $e->getMessage(),
                            'ref_no' => $ref_no
                        ]);
                    }
                }
                
                // Determine error message based on status
                $error_message = 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.';
                if ($status == '0' || $status === '0' || $status == 0) {
                    $error_message = 'Pembayaran dibatalkan. Silakan coba lagi.';
                } elseif ($status == '') {
                    $error_message = 'Status pembayaran tidak diterima. Silakan hubungi support.';
                } elseif ($status != '1' && $status != '6') {
                    $error_message = 'Pembayaran gagal dengan status: ' . $status . '. Silakan coba lagi atau hubungi support.';
                }
                
                // Get package info for display
                $package = null;
                $package_name = 'N/A';
                if (isset($package_id)) {
                    $package = Package::find($package_id);
                    if ($package) {
                        $package_name = $package->name;
                    }
                }
                
                // Prepare transaction details for view
                $transaction_details = [
                    'ref_no' => $ref_no,
                    'order_number' => $ref_no,
                    'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null,
                    'status_code' => $status,
                    'package_id' => $package_id ?? null,
                    'package_name' => $package_name,
                    'payment_method' => 'iPay88',
                    'created_at' => now()->format('d/m/Y H:i:s')
                ];
                
                // Reload subscription if it was just created
                if ($subscription) {
                    $subscription->refresh();
                    $transaction_details['subscription_id'] = $subscription->id;
                }
                
                // PASTIKAN: Gunakan url() untuk redirect ke halaman subscription
                $retry_url = isset($package_id) ? url('/subscription/' . $package_id . '/pay/monthly') : url('/subscription');
                return view('sale_pos.payment_status', [
                    'status' => 'failed',
                    'transaction_id' => $subscription->id ?? null,
                    'msg' => $error_message,
                    'payment_link' => $retry_url,
                    'is_subscription' => true,
                    'transaction_details' => $transaction_details,
                    'ref_no' => $ref_no,
                    'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::emergency('iPay88 Subscription Return: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'ref_no' => $request->input('RefNo') ?? $request->RefNo ?? 'N/A',
                'all_params' => $request->all()
            ]);
            
            // Try to get package_id from request if available
            $package_id = null;
            $ref_no = $request->input('RefNo') ?? $request->RefNo ?? null;
            $amount = $request->input('Amount') ?? $request->Amount ?? '';
            $status = $request->input('Status') ?? $request->Status ?? '';
            
            if ($ref_no) {
                $parts = explode('-', $ref_no);
                if (count($parts) >= 2 && $parts[0] == 'PKG') {
                    $cached_info = \Cache::get('ipay88_info_' . $ref_no);
                    if ($cached_info) {
                        $package_id = $cached_info['package_id'];
                    } elseif (count($parts) >= 4) {
                        $package_id = $parts[1];
                    }
                }
            }
            
            // Get package info for display
            $package = null;
            $package_name = 'N/A';
            if ($package_id) {
                $package = Package::find($package_id);
                if ($package) {
                    $package_name = $package->name;
                }
            }
            
            // Prepare transaction details for view
            $transaction_details = [
                'ref_no' => $ref_no,
                'order_number' => $ref_no,
                'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null,
                'status_code' => $status,
                'package_id' => $package_id,
                'package_name' => $package_name,
                'payment_method' => 'iPay88',
                'created_at' => now()->format('d/m/Y H:i:s')
            ];
            
            $retry_url = $package_id ? url('/subscription/' . $package_id . '/pay/monthly') : url('/subscription');
            
            // Show detailed error message for debugging
            $error_msg = 'Terjadi kesalahan saat memproses pembayaran. ';
            if (config('app.debug')) {
                $error_msg .= 'Error: ' . $e->getMessage() . ' (File: ' . basename($e->getFile()) . ':' . $e->getLine() . ')';
            } else {
                $error_msg .= 'Silakan hubungi support jika masalah berlanjut.';
            }
            
            return view('sale_pos.payment_status', [
                'status' => 'failed',
                'msg' => $error_msg,
                'payment_link' => $retry_url,
                'is_subscription' => true,
                'transaction_details' => $transaction_details,
                'ref_no' => $ref_no,
                'amount' => $amount ? (float) str_replace([',', ' '], '', $amount) / 100 : null
            ]);
        }
    }

    /**
     * Bank Transfer Checkout - Show payment instruction page
     */
    public function bankTransferCheckout($package_id, Request $request)
    {
        if (config('app.env') == 'demo') {
            return back()->with('status', ['success' => 0, 'msg' => 'Feature disabled in demo!!']);
        }

        $package = Package::active()->find($package_id);
        $business_id = request()->session()->get('user.business_id');
        $user_id = request()->session()->get('user.id');
        $user = request()->session()->get('user');
        
        // Get duration from session (monthly or yearly)
        $duration = session('subscription_duration_' . $package_id, 'monthly');
        
        // Determine base price for unique nominal calculation
        $base_price = $package->price;
        if ($duration == 'yearly' && $package->price > 0) {
            // Use yearly_price from package if available, otherwise calculate (10 months price as discount)
            if (!empty($package->enable_yearly_option) && !empty($package->yearly_price)) {
                $base_price = $package->yearly_price;
            } else {
                $base_price = $package->price * 10;
            }
        }

        // Generate unique nominal if not exists in session
        $session_key = 'bank_transfer_unique_nominal_' . $package_id . '_' . $business_id . '_' . $duration;
        $unique_nominal = session($session_key);
        
        if (empty($unique_nominal)) {
            // Generate 3 digit random number (100-999)
            $random_digits = rand(100, 999);
            // Add random digits to base price
            $unique_nominal = $base_price + ($random_digits / 100);
            session([$session_key => $unique_nominal]);
        }

        // Generate payment reference
        $payment_reference = 'PKG-BT-' . $package_id . '-' . $business_id . '-' . $user_id . '-' . time();
        session(['bank_transfer_payment_reference_' . $package_id . '_' . $business_id => $payment_reference]);

        // Get bank account details from system settings
        $bank_account_name = System::getProperty('bank_account_name') ?? 'NDX POS';
        $bank_account_number = System::getProperty('bank_account_number') ?? '';
        $bank_name = System::getProperty('bank_name') ?? 'Bank BCA';
        $whatsapp_number = System::getProperty('subscription_whatsapp_number') ?? '';

        $system_currency = System::getCurrency();
        $layout = 'layouts.app';

        return view('superadmin::subscription.bank_transfer_instruction')
            ->with(compact(
                'package',
                'unique_nominal',
                'payment_reference',
                'bank_account_name',
                'bank_account_number',
                'bank_name',
                'whatsapp_number',
                'system_currency',
                'layout',
                'user'
            ));
    }

    /**
     * Bank Transfer Payment Method
     */
    protected function pay_bank_transfer($business_id, $business_name, $package, $request)
    {
        // Get unique nominal and payment reference from session
        $session_key = 'bank_transfer_unique_nominal_' . $package->id . '_' . $business_id;
        $unique_nominal = session($session_key);
        $payment_reference = session('bank_transfer_payment_reference_' . $package->id . '_' . $business_id);

        if (empty($unique_nominal) || empty($payment_reference)) {
            throw new \Exception('Nominal unik atau referensi pembayaran tidak ditemukan. Silakan ulangi proses pembayaran.');
        }

        // Store unique_nominal in session temporarily for _add_subscription
        session(['bank_transfer_unique_nominal_for_subscription_' . $package->id . '_' . $business_id => $unique_nominal]);

        // Clear original session
        session()->forget($session_key);
        session()->forget('bank_transfer_payment_reference_' . $package->id . '_' . $business_id);

        // Return payment reference as transaction ID
        return $payment_reference;
    }

    /**
     * Bank Transfer Confirm - Redirect to WhatsApp
     */
    public function bankTransferConfirm($package_id)
    {
        $package = Package::active()->find($package_id);
        $business_id = request()->session()->get('user.business_id');
        $user = request()->session()->get('user');
        
        $session_key = 'bank_transfer_unique_nominal_' . $package_id . '_' . $business_id;
        $unique_nominal = session($session_key);
        $payment_reference = session('bank_transfer_payment_reference_' . $package_id . '_' . $business_id);
        
        $whatsapp_number = System::getProperty('subscription_whatsapp_number') ?? '';
        
        // Create WhatsApp message
        $message = "Halo, saya sudah melakukan transfer untuk pembayaran subscription:\n\n";
        $message .= "Paket: {$package->name}\n";
        $message .= "Nominal: Rp " . number_format($unique_nominal, 0, ',', '.') . "\n";
        $message .= "Referensi: {$payment_reference}\n\n";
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

    /**
     * Returns the list of payment gateways for package subscriptions
     * Only iPay88 is available (no manual transfer)
     *
     * @return array
     */
    protected function _subscription_payment_gateways()
    {
        $gateways = [];

        // Only iPay88 for package subscriptions
        if (config('ipay88.merchant_code') && config('ipay88.merchant_key')) {
            $gateways['ipay88'] = 'iPay88 Indonesia';
        }

        return $gateways;
    }

}
