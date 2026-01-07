<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 200px; background-color: #f5f5f5;">@lang('superadmin::lang.subscription') ID</th>
                    <td><strong>#SUB-{{ $subscription->id }}</strong></td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.business_name')</th>
                    <td>{{ $subscription->business->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.package_name')</th>
                    <td>{{ $subscription->package->name ?? ($subscription->package_details['name'] ?? '-') }}</td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.status')</th>
                    <td>
                        @php
                            $status = $subscription->status ?? 'N/A';
                            $status_label = '';
                            $status_class = '';
                            
                            if ($status == 'approved') {
                                $status_class = 'bg-light-green';
                                $status_label = __('superadmin::lang.approved');
                            } elseif ($status == 'waiting') {
                                $status_class = 'bg-aqua';
                                $status_label = __('superadmin::lang.waiting');
                            } elseif ($status == 'declined') {
                                $status_class = 'bg-red';
                                $status_label = __('superadmin::lang.declined');
                            } else {
                                $status_class = 'bg-gray';
                                $status_label = $status;
                            }
                        @endphp
                        <span class="label {{ $status_class }}">{{ $status_label }}</span>
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.price')</th>
                    <td>
                        @if(!empty($subscription->package_price))
                            <strong style="font-size: 16px; color: #28a745;">Rp {{ number_format((float)$subscription->package_price, 0, ',', '.') }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @if($has_unique_nominal && !empty($subscription->unique_nominal))
                <tr>
                    <th style="background-color: #f5f5f5;">Nominal Unik (Transfer Bank)</th>
                    <td>
                        <strong style="font-size: 16px; color: #17a2b8;">Rp {{ number_format((float)$subscription->unique_nominal, 0, ',', '.') }}</strong>
                    </td>
                </tr>
                @endif
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.paid_via')</th>
                    <td>
                        @php
                            $paid_via = $subscription->paid_via ?? 'N/A';
                            $translations = [
                                'ipay88' => 'iPay88',
                                'bank_transfer' => 'Transfer Bank',
                                'offline' => 'Offline',
                                'tripay' => 'Tripay',
                            ];
                            $paid_via_label = $translations[$paid_via] ?? ucfirst($paid_via);
                        @endphp
                        {{ $paid_via_label }}
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.payment_transaction_id')</th>
                    <td>
                        @if(!empty($subscription->payment_transaction_id))
                            <code style="font-size: 12px;">{{ $subscription->payment_transaction_id }}</code>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('lang_v1.created_at')</th>
                    <td>
                        @if(!empty($subscription->created_at))
                            @php
                                $date = \Carbon\Carbon::parse($subscription->created_at);
                                echo $date->format('d/m/Y H:i:s');
                            @endphp
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.start_date')</th>
                    <td>
                        @if(!empty($subscription->start_date))
                            {{ @format_date($subscription->start_date) }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.trial_end_date')</th>
                    <td>
                        @if(!empty($subscription->trial_end_date))
                            {{ @format_date($subscription->trial_end_date) }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th style="background-color: #f5f5f5;">@lang('superadmin::lang.end_date')</th>
                    <td>
                        @if(!empty($subscription->end_date))
                            {{ @format_date($subscription->end_date) }}
                            @if(isset($remaining_days))
                                @if($remaining_days >= 0)
                                    <br><small class="text-info">(@lang('superadmin::lang.remaining', ['days' => $remaining_days]))</small>
                                @else
                                    <br><small class="text-danger">(@lang('superadmin::lang.subscription_expired'))</small>
                                @endif
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @if(!empty($subscription->package_details))
                <tr>
                    <th style="background-color: #f5f5f5;">Detail Paket</th>
                    <td>
                        <ul style="margin-bottom: 0;">
                            @if(isset($subscription->package_details['location_count']))
                                <li>@lang('superadmin::lang.location_count'): {{ $subscription->package_details['location_count'] == 0 ? __('superadmin::lang.unlimited') : $subscription->package_details['location_count'] }}</li>
                            @endif
                            @if(isset($subscription->package_details['user_count']))
                                <li>@lang('superadmin::lang.user_count'): {{ $subscription->package_details['user_count'] == 0 ? __('superadmin::lang.unlimited') : $subscription->package_details['user_count'] }}</li>
                            @endif
                            @if(isset($subscription->package_details['product_count']))
                                <li>@lang('superadmin::lang.product_count'): {{ $subscription->package_details['product_count'] == 0 ? __('superadmin::lang.unlimited') : $subscription->package_details['product_count'] }}</li>
                            @endif
                            @if(isset($subscription->package_details['invoice_count']))
                                <li>@lang('superadmin::lang.invoice_count'): {{ $subscription->package_details['invoice_count'] == 0 ? __('superadmin::lang.unlimited') : $subscription->package_details['invoice_count'] }}</li>
                            @endif
                        </ul>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

