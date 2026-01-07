@extends('layouts.app')
@section('title', 'Pembayaran Modul: ' . $module_price->module_display_name)

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Pembayaran Modul <small>{{$module_price->module_display_name}}</small></h1>
</section>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

	<div class="row">
		<div class="col-md-8">
			<div class="box box-primary">
				<div class="box-header with-border">
					<h3 class="box-title">Detail Pembayaran</h3>
				</div>
				<div class="box-body">
					<table class="table table-bordered">
						<tr>
							<th width="40%">Modul</th>
							<td><strong>{{$module_price->module_display_name}}</strong></td>
						</tr>
						<tr>
							<th>Harga</th>
							<td>
								<span class="display_currency" data-currency_symbol="true">
									{{$module_price->price}}
								</span>
								@if(!$module_price->is_one_time)
									/ {{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}
								@endif
							</td>
						</tr>
						<tr>
							<th>Tipe Pembayaran</th>
							<td>
								@if($module_price->is_one_time)
									<span class="label bg-info">Sekali Bayar</span>
								@else
									<span class="label bg-primary">Berlangganan</span>
								@endif
							</td>
						</tr>
						@if(!empty($module_price->description))
						<tr>
							<th>Deskripsi</th>
							<td>{{$module_price->description}}</td>
						</tr>
						@endif
					</table>
				</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Metode Pembayaran</h3>
				</div>
				<div class="box-body">
					{!! Form::open(['url' => action([\Modules\Superadmin\Http\Controllers\ModuleSubscriptionPaymentController::class, 'confirm'], [$module_subscription->id]), 'method' => 'post', 'id' => 'payment_form']) !!}
					
					@if(!empty($gateways))
						@foreach($gateways as $key => $gateway_name)
							<div class="form-group">
								<label>
									{!! Form::radio('gateway', $key, $loop->first, ['required']) !!}
									{{$gateway_name}}
								</label>
							</div>
						@endforeach
						
						<hr>
						
						<button type="submit" class="btn btn-primary btn-block btn-lg">
							<i class="fa fa-credit-card"></i> Lanjutkan Pembayaran
						</button>
					@else
						<div class="alert alert-warning">
							<i class="fa fa-exclamation-triangle"></i> Tidak ada metode pembayaran yang tersedia. Silakan hubungi administrator.
						</div>
					@endif
					
					{!! Form::close() !!}
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /.content -->
@endsection

