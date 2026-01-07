@extends($layout)

@section('title', __('superadmin::lang.subscription'))

@section('content')
<style>
    .subscription-pay-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .subscription-pay-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .subscription-pay-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 2rem;
        color: white;
        text-align: center;
    }

    .subscription-pay-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .subscription-pay-header p {
        margin: 0;
        opacity: 0.95;
        font-size: 1rem;
    }

    .subscription-pay-body {
        padding: 2.5rem;
    }

    .package-info {
        text-align: center;
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .package-name {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }

    .package-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: #10b981;
        margin-bottom: 0.5rem;
    }

    .package-duration {
        font-size: 1.1rem;
        color: #6b7280;
        margin-bottom: 1rem;
    }

    .package-badge {
        display: inline-block;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .package-features {
        list-style: none;
        padding: 0;
        margin: 0 0 2rem 0;
    }

    .package-features li {
        padding: 1rem;
        margin-bottom: 0.75rem;
        background: #f9fafb;
        border-radius: 8px;
        display: flex;
        align-items: center;
        font-size: 1rem;
        color: #374151;
    }

    .package-features li i {
        color: #10b981;
        margin-right: 1rem;
        font-size: 1.2rem;
        width: 24px;
    }

    .payment-methods {
        margin-top: 2rem;
    }

    .payment-method-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .payment-method-item {
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s;
    }

    .payment-method-item:hover {
        border-color: #10b981;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }

    .payment-method-item h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }

    .btn-payment {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-payment:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-payment i {
        font-size: 1.2rem;
    }

    @media (max-width: 768px) {
        .subscription-pay-container {
            margin: 1rem auto;
            padding: 0 0.5rem;
        }

        .subscription-pay-body {
            padding: 1.5rem;
        }

        .package-name {
            font-size: 1.5rem;
        }

        .package-price {
            font-size: 2rem;
        }
    }
</style>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

    <div class="subscription-pay-container">
        <div class="subscription-pay-card">
            <div class="subscription-pay-header">
                <h2>@lang('superadmin::lang.pay_and_subscribe')</h2>
                <p>Lengkapi pembayaran untuk mengaktifkan paket Anda</p>
        </div>

            <div class="subscription-pay-body">
                <div class="package-info">
                    <div class="package-name">{{$package->name}}</div>
                    <div class="package-price">
                        <span class="display_currency" data-currency_symbol="true">{{isset($package_to_display) ? $package_to_display->price : $package->price}}</span>
                    </div>
                    <div class="package-duration">
                        / {{isset($package_to_display) ? $package_to_display->interval_count : $package->interval_count}} 
                        {{ucfirst(isset($package_to_display) ? $package_to_display->interval : $package->interval)}}
						@if(isset($subscription_duration) && $subscription_duration == 'yearly')
                            <span class="package-badge">Paket 1 Tahun</span>
						@endif
                    </div>
                </div>

                <ul class="package-features">
					<li>
                        <i class="fas fa-check-circle"></i>
                        <span>
						@if($package->location_count == 0)
							@lang('superadmin::lang.unlimited')
						@else
							{{$package->location_count}}
						@endif
						@lang('business.business_locations')
                        </span>
					</li>

					<li>
                        <i class="fas fa-check-circle"></i>
                        <span>
						@if($package->user_count == 0)
							@lang('superadmin::lang.unlimited')
						@else
							{{$package->user_count}}
						@endif
						@lang('superadmin::lang.users')
                        </span>
					</li>

					<li>
                        <i class="fas fa-check-circle"></i>
                        <span>
						@if($package->product_count == 0)
							@lang('superadmin::lang.unlimited')
						@else
							{{$package->product_count}}
						@endif
						@lang('superadmin::lang.products')
                        </span>
					</li>

					<li>
                        <i class="fas fa-check-circle"></i>
                        <span>
						@if($package->invoice_count == 0)
							@lang('superadmin::lang.unlimited')
						@else
							{{$package->invoice_count}}
						@endif
						@lang('superadmin::lang.invoices')
                        </span>
					</li>

					@if($package->trial_days != 0)
						<li>
                            <i class="fas fa-star"></i>
                            <span>{{$package->trial_days}} @lang('superadmin::lang.trial_days')</span>
						</li>
					@endif
				</ul>

                <div class="payment-methods">
                    <h3 class="payment-method-title">Pilih Metode Pembayaran</h3>
                    
					@foreach($gateways as $k => $v)
                        <div class="payment-method-item">
                            <h4>@lang('superadmin::lang.pay_via', ['method' => $v])</h4>
							
                            <div id="paymentdiv_{{$k}}">
								@php 
									$view = 'superadmin::subscription.partials.pay_'.$k;
								@endphp
								@includeIf($view)
							</div>
						</div>
					@endforeach
                </div>
			</div>
        </div>
    </div>
</section>
@endsection
