@extends('layouts.app')
@section('title', 'Marketplace Modul')

@section('css')
<style>
	.marketplace-container {
		padding: 15px 0;
	}
	
	.modules-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
		gap: 15px;
		margin-bottom: 20px;
	}
	
	.module-card {
		background: #fff;
		border-radius: 8px;
		box-shadow: 0 1px 3px rgba(0,0,0,0.1);
		transition: all 0.2s ease;
		overflow: hidden;
		height: 100%;
		display: flex;
		flex-direction: column;
		position: relative;
		border: 1px solid #e0e0e0;
	}
	
	.module-card:hover {
		box-shadow: 0 2px 8px rgba(0,0,0,0.15);
		border-color: #8e0000;
	}
	
	.module-card-header {
		background: #8e0000;
		color: #fff;
		padding: 12px 15px;
		text-align: center;
		position: relative;
	}
	
	/* Warna khusus untuk modul aktif */
	.active-module-accounting .module-card-header {
		background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
	}
	.active-module-whatsapp .module-card-header {
		background: linear-gradient(135deg, #25D366 0%, #128C7E 100%) !important;
	}
	.active-module-commissions .module-card-header {
		background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%) !important;
	}
	.active-module-project .module-card-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
	}
	.active-module-essentials .module-card-header {
		background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
	}
	.active-module-productcatalogue .module-card-header,
	.active-module-product_catalogue .module-card-header {
		background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%) !important;
	}
	.active-module-repair .module-card-header {
		background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
	}
	.active-module-woocommerce .module-card-header {
		background: linear-gradient(135deg, #96588a 0%, #8B4C89 100%) !important;
	}
	.active-module-connector .module-card-header {
		background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%) !important;
	}
	.active-module-assetmanagement .module-card-header,
	.active-module-asset_management .module-card-header {
		background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
	}
	.active-module-crm .module-card-header {
		background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
	}
	.active-module-cms .module-card-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
	}
	.active-module-ecommerce .module-card-header {
		background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
	}
	.active-module-fieldforce .module-card-header {
		background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
	}
	.active-module-gym .module-card-header {
		background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
	}
	.active-module-hms .module-card-header {
		background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%) !important;
	}
	.active-module-manufacturing .module-card-header {
		background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%) !important;
	}
	.active-module-spreadsheet .module-card-header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
	}
	.active-module-aiassistance .module-card-header {
		background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
	}
	.active-module-inboxreport .module-card-header {
		background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
	}
	.active-module-customdashboard .module-card-header {
		background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
	}
	.active-module-zatcaintegrationksa .module-card-header {
		background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
	}
	
	/* Fallback untuk modul aktif lainnya */
	.module-card.active-module- .module-card-header {
		background: linear-gradient(135deg, #8e0000 0%, #a30000 100%) !important;
	}
	
	.module-card-header h3 {
		margin: 0;
		font-size: 16px;
		font-weight: 600;
		position: relative;
		z-index: 1;
	}
	
	.module-card-body {
		padding: 15px;
		flex: 1;
		display: flex;
		flex-direction: column;
	}
	
	.module-description {
		color: #666;
		font-size: 13px;
		line-height: 1.5;
		margin-bottom: 12px;
		min-height: 40px;
		flex: 1;
	}
	
	.module-pricing {
		text-align: center;
		margin: 12px 0;
		padding: 12px;
		background: #f5f5f5;
		border-radius: 6px;
		border: 1px solid #e0e0e0;
	}
	
	.module-price {
		font-size: 24px;
		font-weight: 700;
		color: #8e0000;
		margin: 0;
		line-height: 1.2;
	}
	
	.module-price-interval {
		font-size: 11px;
		color: #666;
		font-weight: 500;
		margin-top: 4px;
		display: block;
	}
	
	.module-price-free {
		font-size: 20px;
		font-weight: 700;
		color: #28a745;
		margin: 0;
	}
	
	.module-payment-type {
		font-size: 10px;
		color: #8e0000;
		margin-top: 6px;
		text-transform: uppercase;
		letter-spacing: 0.3px;
		font-weight: 600;
	}
	
	.module-status {
		text-align: center;
		margin: 10px 0;
	}
	
	.module-status-badge {
		display: inline-block;
		padding: 5px 12px;
		border-radius: 12px;
		font-size: 11px;
		font-weight: 600;
		box-shadow: 0 1px 3px rgba(0,0,0,0.1);
	}
	
	.module-status-badge.active {
		background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
		color: #155724;
		border: 2px solid #28a745;
	}
	
	.module-status-badge.expired {
		background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
		color: #856404;
		border: 2px solid #ffc107;
	}
	
	.module-status-badge.not-purchased {
		background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
		color: #495057;
		border: 2px solid #adb5bd;
	}
	
	.module-card-footer {
		padding: 12px 15px;
		background: #fafafa;
		border-top: 1px solid #e0e0e0;
	}
	
	.module-btn {
		width: 100%;
		padding: 8px 15px;
		border-radius: 6px;
		font-weight: 600;
		font-size: 13px;
		transition: all 0.2s ease;
		border: none;
		text-transform: none;
	}
	
	.module-btn-primary {
		background: #8e0000;
		color: #fff;
	}
	
	.module-btn-primary:hover {
		background: #a30000;
	}
	
	.module-btn-info {
		background: #17a2b8;
		color: #fff;
	}
	
	.module-btn-info:hover {
		background: #138496;
	}
	
	.marketplace-header {
		background: #8e0000;
		color: #fff;
		padding: 15px 20px;
		border-radius: 6px;
		margin-bottom: 20px;
	}
	
	.marketplace-header h1 {
		margin: 0 0 5px 0;
		font-size: 20px;
		font-weight: 600;
	}
	
	.marketplace-header p {
		margin: 0;
		font-size: 14px;
		opacity: 0.9;
	}
	
	/* Responsive Design */
	@media (max-width: 991px) {
		.modules-grid {
			grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
			gap: 12px;
		}
	}
	
	@media (max-width: 767px) {
		.marketplace-container {
			padding: 10px 0;
		}
		
		.modules-grid {
			grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
			gap: 10px;
		}
		
		.module-card-header {
			padding: 10px 12px;
		}
		
		.module-card-header h3 {
			font-size: 15px;
		}
		
		.module-card-body {
			padding: 12px;
		}
		
		.module-price {
			font-size: 20px;
		}
		
		.marketplace-header {
			padding: 12px 15px;
			margin-bottom: 15px;
		}
		
		.marketplace-header h1 {
			font-size: 18px;
		}
		
		.marketplace-header p {
			font-size: 13px;
		}
	}
	
	@media (max-width: 480px) {
		.modules-grid {
			grid-template-columns: 1fr;
		}
	}
</style>
@endsection

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
	<div class="marketplace-header">
		<h1><i class="fa fa-store"></i> Marketplace Modul</h1>
		<p>Beli modul sesuai kebutuhan bisnis Anda</p>
	</div>
</section>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

	@if(!$has_active_package_subscription)
		<div class="alert alert-warning" style="border-radius: 6px; border-left: 3px solid #ffc107; margin-bottom: 15px; padding: 12px 15px;">
			<h4 style="margin-top: 0; margin-bottom: 8px; font-size: 14px; font-weight: 600;"><i class="fa fa-exclamation-triangle"></i> Perhatian</h4>
			<p style="margin-bottom: 8px; font-size: 13px;">
				<strong>Anda harus berlangganan paket terlebih dahulu sebelum dapat membeli modul.</strong>
			</p>
			<p style="margin-bottom: 0; font-size: 13px;">
				Silakan berlangganan paket di menu <a href="{{ url('/subscription') }}" class="btn btn-warning btn-sm" style="margin-left: 5px;"><i class="fa fa-sync"></i> Paket Langganan</a> terlebih dahulu.
			</p>
		</div>
	@endif

	<div class="marketplace-container">
		<div class="modules-grid" id="modules-grid">
			@forelse($module_prices as $module_price)
				@php
					$module_name_lower = strtolower($module_price->module_name);
					$is_active = in_array($module_name_lower, array_map('strtolower', $purchased_modules ?? []));
					$active_class = $is_active ? 'active-module-' . $module_name_lower : '';
				@endphp
				<div class="module-card {{ $active_class }}" 
					 data-module-name="{{ $module_name_lower }}">
						<div class="module-card-header">
							<h3>{{$module_price->module_display_name}}</h3>
						</div>
						<div class="module-card-body">
							@if(!empty($module_price->description))
								<p class="module-description">
									{{$module_price->description}}
								</p>
							@endif

							<div class="module-pricing">
								@if($module_price->price > 0)
									<h2 class="module-price">
										<span class="display_currency" data-currency_symbol="true">
											{{$module_price->price}}
										</span>
										@if(!$module_price->is_one_time)
											<small class="module-price-interval">
												/ {{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}
											</small>
										@endif
									</h2>
									<p class="module-payment-type">
										@if($module_price->is_one_time)
											<i class="fa fa-check-circle"></i> Sekali Bayar
										@else
											<i class="fa fa-sync"></i> Berlangganan
										@endif
									</p>
								@else
									<h2 class="module-price-free">
										<i class="fa fa-gift"></i> Gratis
									</h2>
								@endif
							</div>

							<div class="module-status">
								@if(in_array($module_price->module_name, $active_modules))
									<span class="module-status-badge active">
										<i class="fa fa-check-circle"></i> Aktif
									</span>
									<p style="margin-top: 6px; font-size: 11px; color: #666; margin-bottom: 0;">
										Modul ini sudah aktif di akun Anda
									</p>
								@elseif(in_array($module_price->module_name, $subscribed_modules))
									<span class="module-status-badge expired">
										<i class="fa fa-clock"></i> Berakhir
									</span>
									<p style="margin-top: 6px; font-size: 11px; color: #666; margin-bottom: 0;">
										Langganan modul ini sudah berakhir
									</p>
								@else
									<span class="module-status-badge not-purchased">
										<i class="fa fa-shopping-cart"></i> Belum Dibeli
									</span>
								@endif
							</div>
						</div>
						<div class="module-card-footer">
							@if(in_array($module_price->module_name, $active_modules))
								<a href="{{action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'show'], [$module_price->module_name])}}" 
									class="btn module-btn module-btn-info">
									<i class="fa fa-info-circle"></i> Lihat Detail
								</a>
							@elseif(!$has_active_package_subscription)
								<button class="btn module-btn module-btn-primary" disabled style="opacity: 0.6; cursor: not-allowed;" title="Anda harus berlangganan paket terlebih dahulu">
									<i class="fa fa-lock"></i> 
									@if($module_price->price > 0)
										Beli Sekarang
									@else
										Aktifkan Gratis
									@endif
								</button>
								<p style="margin-top: 8px; font-size: 10px; color: #999; text-align: center; margin-bottom: 0;">
									<i class="fa fa-info-circle"></i> Berlangganan paket terlebih dahulu
								</p>
							@else
								<a href="{{action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'show'], [$module_price->module_name])}}" 
									class="btn module-btn module-btn-primary">
									<i class="fa fa-shopping-cart"></i> 
									@if($module_price->price > 0)
										Beli Sekarang
									@else
										Aktifkan Gratis
									@endif
								</a>
							@endif
						</div>
					</div>
			@empty
				<div style="grid-column: 1 / -1;">
					<div class="alert alert-info" style="border-radius: 6px; padding: 12px 15px;">
						<i class="fa fa-info-circle"></i> Belum ada modul yang tersedia untuk dibeli.
					</div>
				</div>
			@endforelse
		</div>
	</div>
</section>
<!-- /.content -->
@endsection

@section('javascript')
<script type="text/javascript">
	// Module marketplace ready
	$(document).ready(function() {
		// Any future JavaScript for module marketplace can go here
	});
</script>
@endsection

