<div class="packages-grid">
@foreach ($packages as $package)
	@if($package->is_private == 1 && !auth()->user()->can('superadmin'))
		@php
			continue;
		@endphp
	@endif
	
	@php
		// Check if this is a downgrade attempt
		$is_downgrade = false;
		$downgrade_message = '';
		if (!empty($active_subscription)) {
			// Get active package price from relationship
			$active_package = $active_subscription->package;
			$active_package_price = $active_package ? ($active_package->price ?? 0) : 0;
			$new_package_price = $package->price ?? 0;
			
			// Compare monthly prices - only prevent if new package is cheaper
			if ($new_package_price < $active_package_price) {
				$is_downgrade = true;
				$days_left = \Carbon\Carbon::today()->diffInDays($active_subscription->end_date, false);
				if ($days_left < 0) {
					$days_left = 0;
				}
				$downgrade_message = 'Untuk downgrade, tunggu langganan aktif habis dulu. Tersisa ' . $days_left . ' hari.';
			}
		}
	@endphp
	
	<div class="package-item">
		<div class="package-card">
			<div class="package-header">
				<h3 class="package-name">{{$package->name}}</h3>
			</div>
			
			<ul class="package-features">
				<li>
					<i class="fa fa-check-circle"></i>
					@if($package->location_count == 0)
						@lang('superadmin::lang.unlimited')
					@else
						{{$package->location_count}}
					@endif
					@lang('business.business_locations')
				</li>
				
				<li>
					<i class="fa fa-check-circle"></i>
					@if($package->user_count == 0)
						@lang('superadmin::lang.unlimited')
					@else
						{{$package->user_count}}
					@endif
					@lang('superadmin::lang.users')
				</li>
				
				<li>
					<i class="fa fa-check-circle"></i>
					@if($package->product_count == 0)
						@lang('superadmin::lang.unlimited')
					@else
						{{$package->product_count}}
					@endif
					@lang('superadmin::lang.products')
				</li>
				
				<li>
					<i class="fa fa-check-circle"></i>
					@if($package->invoice_count == 0)
						@lang('superadmin::lang.unlimited')
					@else
						{{$package->invoice_count}}
					@endif
					@lang('superadmin::lang.invoices')
				</li>
				
				@if(!empty($package->custom_permissions))
					@foreach($package->custom_permissions as $permission => $value)
						@isset($permission_formatted[$permission])
							<li>
								<i class="fa fa-check-circle"></i>
								{{$permission_formatted[$permission]}}
							</li>
						@endisset
					@endforeach
				@endif
				
				@if($package->trial_days != 0)
					<li>
						<i class="fa fa-check-circle"></i>
						{{$package->trial_days}} @lang('superadmin::lang.trial_days')
					</li>
				@endif
			</ul>
			
			<div class="package-price">
				@php
					$interval_type = !empty($intervals[$package->interval]) ? $intervals[$package->interval] : __('lang_v1.' . $package->interval);
					$currency = \App\System::getCurrency();
					$currency_symbol = $currency ? $currency->symbol : 'Rp';
					$formatted_price = $package->price != 0 ? number_format(round($package->price), 0, ',', '.') : 0;
				@endphp
				@if($package->price != 0)
					<div class="price">
						{{$currency_symbol}} {{$formatted_price}}
					</div>
					<div class="period">
						/ {{$package->interval_count}} {{$interval_type}}
					</div>
				@else
					<div class="price" style="font-size: 16px;">
						@lang('superadmin::lang.free_for_duration', ['duration' => $package->interval_count . ' ' . $interval_type])
					</div>
				@endif
			</div>
			
			<div class="package-actions">
				@if($package->enable_custom_link == 1)
					<a href="{{$package->custom_link}}" class="package-button btn-success">
						{{$package->custom_link_text}}
					</a>
				@else
					@if(isset($action_type) && $action_type == 'register')
						<a href="{{ route('business.getRegister') }}?package={{$package->id}}" 
							class="package-button btn-success">
							@if($package->price != 0)
								@lang('superadmin::lang.register_subscribe')
							@else
								@lang('superadmin::lang.register_free')
							@endif
						</a>
					@else
						@if($is_downgrade)
							<button type="button" class="package-button btn-default" disabled>
								Tidak Dapat Downgrade
							</button>
							<div class="downgrade-warning">
								<i class="fa fa-info-circle"></i> {{ $downgrade_message }}
							</div>
						@else
							@if($package->price != 0)
								@if(!empty($package->enable_yearly_option) && !empty($package->yearly_price))
									@php
										$currency = \App\System::getCurrency();
										$currency_symbol = $currency ? $currency->symbol : 'Rp';
										$monthly_price = number_format(round($package->price), 0, ',', '.');
										$yearly_price = number_format(round($package->yearly_price), 0, ',', '.');
										$monthly_total = $package->price * 12;
										$savings = $monthly_total - $package->yearly_price;
										$savings_percent = 0;
										if ($savings > 0) {
											$savings_percent = round(($savings / $monthly_total) * 100);
										}
									@endphp
									<div style="display: flex; flex-direction: column; gap: 8px;">
										<a href="{{ route('subscription.pay', ['package_id' => $package->id, 'duration' => 'monthly']) }}" 
											class="package-button btn-success">
											{{$currency_symbol}} {{$monthly_price}} - 1 Bulan
										</a>
										<a href="{{ route('subscription.pay', ['package_id' => $package->id, 'duration' => 'yearly']) }}" 
											class="package-button btn-success">
											{{$currency_symbol}} {{$yearly_price}} - 1 Tahun
											@if($savings_percent > 0)
												<br><small style="font-size: 10px; opacity: 0.9;">Hemat {{$savings_percent}}%</small>
											@endif
										</a>
									</div>
								@else
									<a href="{{ route('subscription.pay', ['package_id' => $package->id, 'duration' => 'monthly']) }}" 
										class="package-button btn-success">
										@lang('superadmin::lang.pay_and_subscribe') - 1 Bulan
									</a>
								@endif
							@else
								<a href="{{ route('subscription.pay', ['package_id' => $package->id]) }}" 
									class="package-button btn-success">
									@lang('superadmin::lang.subscribe')
								</a>
							@endif
						@endif
					@endif
				@endif
				
				@if(!empty($package->description))
					<div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e9ecef; font-size: 11px; color: #6c757d; text-align: center;">
						{{$package->description}}
					</div>
				@endif
			</div>
		</div>
	</div>
@endforeach
</div>
