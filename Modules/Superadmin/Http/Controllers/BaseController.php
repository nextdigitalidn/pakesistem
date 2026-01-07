<?php

namespace Modules\Superadmin\Http\Controllers;

use App\System;
use Illuminate\Routing\Controller;
use Modules\Superadmin\Entities\ModuleSubscription;
use Modules\Superadmin\Entities\Package;
use Modules\Superadmin\Entities\Subscription;
use Modules\Superadmin\Notifications\NewSubscriptionNotification;
use Notification;

class BaseController extends Controller
{
    /**
     * Returns the list of all configured payment gateway
     *
     * @return Response
     */
    public function _payment_gateways()
    {
        $gateways = [];

        // Check if iPay88 is configured
        if (config('ipay88.merchant_code') && config('ipay88.merchant_key')) {
            $gateways['ipay88'] = 'iPay88 Indonesia';
        }

        // Bank Transfer selalu tersedia
        $gateways['bank_transfer'] = 'Transfer Bank';

        return $gateways;
    }

    /**
     * Enter details for subscriptions
     *
     * @return object
     */
    public function _add_subscription($business_id, $package, $gateway, $payment_transaction_id, $user_id, $is_superadmin = false, $unique_nominal = null)
    {
        if (! is_object($package)) {
            $package = Package::active()->find($package);
        }

        $subscription = ['business_id' => $business_id,
            'package_id' => $package->id,
            'paid_via' => $gateway,
            'payment_transaction_id' => $payment_transaction_id,
        ];

        // Add unique_nominal for bank_transfer
        if ($gateway == 'bank_transfer' && !empty($unique_nominal)) {
            $subscription['unique_nominal'] = $unique_nominal;
        }

        if ($package->price != 0 && (in_array($gateway, ['offline', 'pesapal', 'bank_transfer']) && ! $is_superadmin)) {
            // If offline or bank_transfer then dates will be decided when approved by superadmin
            $subscription['start_date'] = null;
            $subscription['end_date'] = null;
            $subscription['trial_end_date'] = null;
            $subscription['status'] = 'waiting';
        } else {
            $dates = $this->_get_package_dates($business_id, $package);

            $subscription['start_date'] = $dates['start'];
            $subscription['end_date'] = $dates['end'];
            $subscription['trial_end_date'] = $dates['trial'];
            $subscription['status'] = 'approved';
        }

        $subscription['package_price'] = $package->price;
        $subscription['package_details'] = [
            'location_count' => $package->location_count,
            'user_count' => $package->user_count,
            'product_count' => $package->product_count,
            'invoice_count' => $package->invoice_count,
            'name' => $package->name,
        ];
        // Custom permissions.
        if (! empty($package->custom_permissions)) {
            foreach ($package->custom_permissions as $name => $value) {
                $subscription['package_details'][$name] = $value;
            }
        }

        $subscription['created_id'] = $user_id;
        $subscription = Subscription::create($subscription);

        if (! $is_superadmin) {
            $email = System::getProperty('email');
            $is_notif_enabled = System::getProperty('enable_new_subscription_notification');

            if (! empty($email) && $is_notif_enabled == 1) {
                // Check if SMTP is properly configured before sending email
                $mail_host = config('mail.mailers.smtp.host') ?? config('mail.host');
                $mail_username = config('mail.mailers.smtp.username') ?? config('mail.username');
                $mail_password = config('mail.mailers.smtp.password') ?? config('mail.password');
                
                // Ensure from address is set to prevent errors
                if (empty(config('mail.from.address'))) {
                    config(['mail.from.address' => 'noreply@ndxpos.com']);
                    config(['mail.from.name' => 'NDX POS']);
                }

                // Only send email if SMTP is properly configured
                if (!empty($mail_host) && !empty($mail_username) && !empty($mail_password)) {
                    try {
                        Notification::route('mail', $email)
                            ->notify(new NewSubscriptionNotification($subscription));
                    } catch (\Exception $e) {
                        // Log email error but don't break subscription activation
                        \Log::warning('Failed to send subscription notification email', [
                            'email' => $email,
                            'error' => $e->getMessage(),
                            'subscription_id' => $subscription->id
                        ]);
                    }
                } else {
                    \Log::info('Subscription notification email skipped: SMTP not configured', [
                        'email' => $email,
                        'subscription_id' => $subscription->id
                    ]);
                }
            }
        }

        return $subscription;
    }

    /**
     * The function returns the start/end/trial end date for a package.
     *
     * @param  int  $business_id
     * @param  object  $package
     * @return array
     */
    protected function _get_package_dates($business_id, $package)
    {
        $output = ['start' => '', 'end' => '', 'trial' => ''];
        $date_today = \Carbon::today();

        // Get active subscription to check if same package
        $active_subscription = Subscription::where('business_id', $business_id)
            ->whereDate('start_date', '<=', $date_today)
            ->whereDate('end_date', '>=', $date_today)
            ->approved()
            ->orderBy('end_date', 'desc')
            ->first();

        // If same package is being purchased again, extend from existing end_date
        if ($active_subscription && $active_subscription->package_id == $package->id && $active_subscription->end_date) {
            // Same package: extend from existing end_date
            $start_date = \Carbon::parse($active_subscription->start_date); // Keep original start date
            $end_date = \Carbon::parse($active_subscription->end_date); // Start extending from current end_date
            
            \Log::info('Subscription Extension: Same package purchased, extending from existing end_date', [
                'business_id' => $business_id,
                'active_subscription_id' => $active_subscription->id,
                'package_id' => $package->id,
                'package_name' => $package->name,
                'current_start_date' => $active_subscription->start_date->toDateString(),
                'current_end_date' => $active_subscription->end_date->toDateString(),
                'package_interval' => $package->interval,
                'package_interval_count' => $package->interval_count
            ]);
        } else {
            // Different package or no active subscription: start from today
            $start_date = $date_today;
            $end_date = clone $date_today;
            
            // Calculate remaining days from active subscription to accumulate (if different package)
            $remaining_days = 0;
            if ($active_subscription && $active_subscription->end_date) {
                $end_date_active = \Carbon::parse($active_subscription->end_date);
                $remaining_days = $date_today->diffInDays($end_date_active, false);
                if ($remaining_days < 0) {
                    $remaining_days = 0;
                }
                
                \Log::info('Subscription Upgrade: Different package, accumulating remaining days', [
                    'business_id' => $business_id,
                    'active_subscription_id' => $active_subscription->id,
                    'active_package_id' => $active_subscription->package_id,
                    'new_package_id' => $package->id,
                    'active_end_date' => $active_subscription->end_date->toDateString(),
                    'today' => $date_today->toDateString(),
                    'remaining_days' => $remaining_days,
                    'new_package' => $package->name,
                    'new_package_interval' => $package->interval,
                    'new_package_interval_count' => $package->interval_count
                ]);
            }
            
            // Calculate end date based on package interval (starting from today)
            if ($package->interval == 'days') {
                $end_date->addDays($package->interval_count);
            } elseif ($package->interval == 'months') {
                $end_date->addMonths($package->interval_count);
            } elseif ($package->interval == 'years') {
                $end_date->addYears($package->interval_count);
            }

            // Add remaining days from previous subscription (accumulate)
            if ($remaining_days > 0) {
                $end_date->addDays($remaining_days);
            }
        }

        // If same package, extend from existing end_date
        if ($active_subscription && $active_subscription->package_id == $package->id && $active_subscription->end_date) {
            // Extend from existing end_date
            if ($package->interval == 'days') {
                $end_date->addDays($package->interval_count);
            } elseif ($package->interval == 'months') {
                $end_date->addMonths($package->interval_count);
            } elseif ($package->interval == 'years') {
                $end_date->addYears($package->interval_count);
            }
        }

        $output['start'] = $start_date->toDateString();
        $output['end'] = $end_date->toDateString();

        // Calculate trial end date
        $trial_end_date = clone $start_date;
        $trial_end_date->addDays($package->trial_days);
        $output['trial'] = $trial_end_date->toDateString();

        return $output;
    }

    /**
     * Approve module subscription after payment
     *
     * @param  int  $module_subscription_id
     * @param  string  $gateway
     * @param  string  $payment_transaction_id
     * @return object
     */
    public function _approve_module_subscription($module_subscription_id, $gateway, $payment_transaction_id)
    {
        try {
            $module_subscription = ModuleSubscription::findOrFail($module_subscription_id);
            
            \Log::info('Approving module subscription', [
                'module_subscription_id' => $module_subscription_id,
                'business_id' => $module_subscription->business_id,
                'module_name' => $module_subscription->module_name,
                'gateway' => $gateway,
                'payment_transaction_id' => $payment_transaction_id,
                'current_start_date' => $module_subscription->start_date,
                'current_end_date' => $module_subscription->end_date
            ]);
            
            // Get module price to calculate dates if needed
            $module_price = \Modules\Superadmin\Entities\ModulePrice::getByModuleName($module_subscription->module_name);
            
            // Calculate dates - always recalculate from today if expired or not set
            $start_date = $module_subscription->start_date;
            $end_date = $module_subscription->end_date;
            
            // Check if subscription is expired or dates are not set
            $is_expired = false;
            if (!empty($end_date)) {
                try {
                    $end_date_carbon = \Carbon::parse($end_date);
                    $is_expired = $end_date_carbon->isPast();
                } catch (\Exception $e) {
                    $is_expired = true; // If date parsing fails, treat as expired
                }
            }
            
            // If expired, empty, or invalid, recalculate from today
            if (empty($start_date) || empty($end_date) || $is_expired) {
                $start_date = \Carbon::today();
                $end_date = $start_date->copy();
                
                if ($module_price) {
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
                } else {
                    // Default: 1 year if module price not found
                    $end_date->addYear();
                }
            } else {
                // Convert to Carbon if they're strings
                if (is_string($start_date)) {
                    $start_date = \Carbon::parse($start_date);
                }
                if (is_string($end_date)) {
                    $end_date = \Carbon::parse($end_date);
                }
            }
            
            // Update subscription status and dates
            $module_subscription->update([
                'status' => 'approved',
                'paid_via' => $gateway,
                'payment_transaction_id' => $payment_transaction_id,
                'start_date' => $start_date,
                'end_date' => $end_date,
            ]);
            
            // Enable module for business
            $this->_enable_module_for_business($module_subscription->business_id, $module_subscription->module_name);
            
            \Log::info('Module subscription approved and enabled', [
                'module_subscription_id' => $module_subscription_id,
                'business_id' => $module_subscription->business_id,
                'module_name' => $module_subscription->module_name,
                'start_date' => $start_date,
                'end_date' => $end_date
            ]);
            
            return $module_subscription;
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Enable module for business
     *
     * @param  int  $business_id
     * @param  string  $module_name
     * @return void
     */
    protected function _enable_module_for_business($business_id, $module_name)
    {
        $business = \App\Business::find($business_id);
        
        if (!$business) {
            \Log::warning('Business not found when enabling module', [
                'business_id' => $business_id,
                'module_name' => $module_name
            ]);
            return;
        }

        // LOGIKA SEDERHANA: Tambahkan modul ke enabled_modules
        $enabled_modules = $business->enabled_modules ?? [];
        
        // Pastikan array
        if (!is_array($enabled_modules)) {
            $enabled_modules = is_string($enabled_modules) ? json_decode($enabled_modules, true) ?: [] : [];
        }
        
        // Normalize ke lowercase
        $enabled_modules = array_map('strtolower', $enabled_modules);
        $module_key = strtolower($module_name);
        
        \Log::info('Enabling module for business', [
            'business_id' => $business_id,
            'module_name' => $module_name,
            'module_key' => $module_key,
            'enabled_modules_before' => $enabled_modules
        ]);
        
        // Tambahkan modul jika belum ada
        if (!in_array($module_key, $enabled_modules)) {
            $enabled_modules[] = $module_key;
            $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
            
            // Simpan ke database
            $business->enabled_modules = $enabled_modules;
            $business->save();
            $business->refresh();
            
            \Log::info('Module added to enabled_modules', [
                'business_id' => $business_id,
                'module_name' => $module_name,
                'enabled_modules_after' => $business->enabled_modules
            ]);
        } else {
            \Log::info('Module already in enabled_modules', [
                'business_id' => $business_id,
                'module_name' => $module_name
            ]);
        }
        
        // Update session jika user sedang login
        if (session()->get('user.business_id') == $business_id) {
            $business = \App\Business::find($business_id);
            $updated_modules = array_map('strtolower', ($business->enabled_modules ?? []));
            
            request()->session()->put('business', $business);
            request()->session()->put('business.enabled_modules', $updated_modules);
            
            \Log::info('Session updated with enabled modules', [
                'business_id' => $business_id,
                'enabled_modules_in_session' => $updated_modules
            ]);
        }
    }
}
