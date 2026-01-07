@extends('layouts.app')
@section('title', 'Detail Modul: ' . $module_price->module_display_name)

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 30px 0; margin-bottom: 30px; border-radius: 0 0 10px 10px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h1 style="margin: 0; font-size: 32px; font-weight: 700;">
                    <i class="fa {{ $module_features['icon'] ?? 'fa-cube' }}" style="margin-right: 15px;"></i>
                    {{ $module_price->module_display_name }}
                </h1>
                <p style="margin: 10px 0 0 0; font-size: 18px; opacity: 0.9;">
                    {{ $module_features['tagline'] ?? 'Modul profesional untuk bisnis Anda' }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

	<!-- Hero Section -->
	<div class="row" style="margin-bottom: 30px;">
		<div class="col-md-8">
			<div class="box box-primary" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border: none;">
				<div class="box-body" style="padding: 30px;">
					<h2 style="margin-top: 0; color: #333; font-weight: 600;">Tentang Modul</h2>
					<p style="font-size: 16px; line-height: 1.8; color: #555;">
						{{ $module_features['description'] ?? ($module_price->description ?? 'Modul profesional yang dirancang untuk meningkatkan efisiensi dan produktivitas bisnis Anda.') }}
					</p>
					
					@if(!empty($module_features['benefits']))
					<div style="margin-top: 30px;">
						<h3 style="color: #667eea; font-weight: 600; margin-bottom: 20px;">
							<i class="fa fa-check-circle" style="margin-right: 10px;"></i>Keuntungan Menggunakan Modul Ini
						</h3>
						<ul style="list-style: none; padding: 0;">
							@foreach($module_features['benefits'] as $benefit)
							<li style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 15px;">
								<i class="fa fa-check text-success" style="margin-right: 10px;"></i>
								{{ $benefit }}
							</li>
							@endforeach
						</ul>
					</div>
					@endif
					
					@if(!empty($module_features['use_cases']))
					<div style="margin-top: 30px;">
						<h3 style="color: #667eea; font-weight: 600; margin-bottom: 20px;">
							<i class="fa fa-lightbulb" style="margin-right: 10px;"></i>Cocok Untuk
						</h3>
						<div class="row">
							@foreach($module_features['use_cases'] as $use_case)
							<div class="col-md-6" style="margin-bottom: 15px;">
								<div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #667eea;">
									<i class="fa fa-arrow-right text-primary" style="margin-right: 10px;"></i>
									{{ $use_case }}
								</div>
							</div>
							@endforeach
						</div>
					</div>
					@endif
				</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="box box-success" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border: none; position: sticky; top: 20px;">
				<div class="box-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border-radius: 10px 10px 0 0; padding: 20px; text-align: center;">
					<h3 class="box-title" style="margin: 0; font-size: 20px; font-weight: 600;">
						<i class="fa fa-shopping-cart"></i> Informasi Pembelian
					</h3>
				</div>
				<div class="box-body" style="padding: 25px;">
					@if($has_active_subscription)
						<div style="text-align: center; margin-bottom: 20px;">
							<span class="label" style="background: #28a745; font-size: 16px; padding: 12px 25px; border-radius: 25px; display: inline-block;">
								<i class="fa fa-check-circle"></i> Modul Aktif
							</span>
						</div>
						@if($existing_subscription)
							<hr>
							<div style="margin-bottom: 15px;">
								<strong style="color: #666;">Tanggal Mulai:</strong><br>
								<span style="color: #333;">{{@format_date($existing_subscription->start_date)}}</span>
							</div>
							<div style="margin-bottom: 15px;">
								<strong style="color: #666;">Tanggal Berakhir:</strong><br>
								<span style="color: #333;">{{@format_date($existing_subscription->end_date)}}</span>
							</div>
							@if($existing_subscription->end_date >= \Carbon::today())
								<div style="background: #e7f3ff; padding: 12px; border-radius: 8px; text-align: center; margin-top: 15px;">
									<small style="color: #0066cc;">
										<i class="fa fa-info-circle"></i> 
										Sisa {{ \Carbon::today()->diffInDays($existing_subscription->end_date) }} hari
									</small>
								</div>
							@endif
						@endif
					@else
						<div style="text-align: center; margin-bottom: 25px;">
							<span class="label" style="background: #6c757d; font-size: 16px; padding: 12px 25px; border-radius: 25px; display: inline-block;">
								<i class="fa fa-times-circle"></i> Belum Aktif
							</span>
						</div>
						<hr>
						<div style="text-align: center; margin-bottom: 20px;">
							@if($module_price->price > 0)
								<h2 style="margin: 0; color: #667eea; font-weight: 700;">
									<span class="display_currency" data-currency_symbol="true">
										{{$module_price->price}}
									</span>
								</h2>
								<p style="margin: 5px 0; color: #666; font-size: 14px;">
									@if($module_price->is_one_time)
										<span class="label bg-info">Sekali Bayar</span>
									@else
										per {{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}
									@endif
								</p>
							@else
								<h2 style="margin: 0; color: #28a745; font-weight: 700;">Gratis</h2>
								<p style="margin: 5px 0; color: #666; font-size: 14px;">Selamanya</p>
							@endif
						</div>
						
						@if(!$has_active_package_subscription)
							<div class="alert alert-warning" style="border-radius: 8px; margin-bottom: 20px;">
								<i class="fa fa-exclamation-triangle"></i> 
								<strong>Berlangganan Paket Terlebih Dahulu</strong>
								<p style="margin: 10px 0 0 0; font-size: 13px;">
									Silakan berlangganan paket di menu 
									<a href="{{ url('/subscription') }}" style="color: #856404; font-weight: 600;">Paket Langganan</a> 
									terlebih dahulu.
								</p>
							</div>
							<button class="btn btn-primary btn-block btn-lg" disabled style="background: #667eea; border: none; padding: 15px; border-radius: 8px; font-weight: 600; font-size: 16px; opacity: 0.6; cursor: not-allowed;">
								<i class="fa fa-lock"></i> 
								@if($module_price->price > 0)
									Beli Sekarang
								@else
									Aktifkan Gratis
								@endif
							</button>
						@else
							<form action="{{action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'purchase'], [$module_price->module_name])}}" method="POST">
								@csrf
								<button type="submit" class="btn btn-primary btn-block btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 15px; border-radius: 8px; font-weight: 600; font-size: 16px; transition: all 0.3s;">
									<i class="fa fa-shopping-cart"></i> 
									@if($module_price->price > 0)
										Beli Sekarang
									@else
										Aktifkan Gratis
									@endif
								</button>
							</form>
						@endif
					@endif
					
					<hr style="margin: 20px 0;">
					
					<div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
						<h4 style="margin-top: 0; font-size: 16px; color: #333;">
							<i class="fa fa-info-circle text-primary"></i> Informasi Harga
						</h4>
						<table style="width: 100%; font-size: 14px;">
							<tr>
								<td style="padding: 8px 0; color: #666;">Tipe Pembayaran:</td>
								<td style="padding: 8px 0; text-align: right;">
									@if($module_price->is_one_time)
										<span class="label bg-info">Sekali Bayar</span>
									@else
										<span class="label bg-primary">Berlangganan</span>
									@endif
								</td>
							</tr>
							@if(!$module_price->is_one_time)
							<tr>
								<td style="padding: 8px 0; color: #666;">Interval:</td>
								<td style="padding: 8px 0; text-align: right; color: #333;">
									{{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}
								</td>
							</tr>
							@endif
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Features Section -->
	@if(!empty($module_features['features']))
	<div class="row">
		<div class="col-md-12">
			<div class="box box-primary" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border: none;">
				<div class="box-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border-radius: 10px 10px 0 0; padding: 25px 30px;">
					<h3 class="box-title" style="margin: 0; font-size: 24px; font-weight: 600;">
						<i class="fa fa-star"></i> Fitur-Fitur Lengkap
					</h3>
					<p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 15px;">
						Semua fitur yang akan Anda dapatkan dengan modul ini
					</p>
				</div>
				<div class="box-body" style="padding: 30px;">
					<div class="row">
						@foreach($module_features['features'] as $index => $feature)
						<div class="col-md-6" style="margin-bottom: 30px;">
							<div style="background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 25px; height: 100%; transition: all 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.05);" 
								 onmouseover="this.style.boxShadow='0 5px 15px rgba(102, 126, 234, 0.2)'; this.style.transform='translateY(-5px)'"
								 onmouseout="this.style.boxShadow='0 2px 5px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
								<div style="display: flex; align-items: flex-start;">
									<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0;">
										<i class="fa {{ $feature['icon'] ?? 'fa-check' }}" style="font-size: 20px;"></i>
									</div>
									<div style="flex: 1;">
										<h4 style="margin: 0 0 10px 0; color: #333; font-size: 18px; font-weight: 600;">
											{{ $feature['title'] }}
										</h4>
										<p style="margin: 0; color: #666; font-size: 14px; line-height: 1.6;">
											{{ $feature['description'] }}
										</p>
									</div>
								</div>
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
	@endif

	<!-- Call to Action -->
	@if(!$has_active_subscription && $has_active_package_subscription)
	<div class="row" style="margin-top: 30px;">
		<div class="col-md-12">
			<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 40px; border-radius: 10px; text-align: center; box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);">
				<h2 style="margin: 0 0 15px 0; font-size: 28px; font-weight: 700;">
					Siap untuk Meningkatkan Bisnis Anda?
				</h2>
				<p style="margin: 0 0 30px 0; font-size: 18px; opacity: 0.9;">
					Dapatkan modul ini sekarang dan rasakan perbedaannya
				</p>
				<form action="{{action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'purchase'], [$module_price->module_name])}}" method="POST" style="display: inline-block;">
					@csrf
					<button type="submit" class="btn btn-lg" style="background: #fff; color: #667eea; border: none; padding: 15px 40px; border-radius: 50px; font-weight: 700; font-size: 18px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); transition: all 0.3s;"
							onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.3)'"
							onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.2)'">
						<i class="fa fa-shopping-cart"></i> 
						@if($module_price->price > 0)
							Beli Sekarang
						@else
							Aktifkan Gratis
						@endif
					</button>
				</form>
			</div>
		</div>
	</div>
	@endif
</section>
<!-- /.content -->
@endsection

@section('javascript')
<script type="text/javascript">
	$(document).ready(function() {
		// Smooth scroll untuk anchor links
		$('a[href^="#"]').on('click', function(event) {
			var target = $(this.getAttribute('href'));
			if( target.length ) {
				event.preventDefault();
				$('html, body').stop().animate({
					scrollTop: target.offset().top - 100
				}, 1000);
			}
		});
	});
</script>
@endsection
