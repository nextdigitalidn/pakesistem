@extends('layouts.app')
@section('title', __('superadmin::lang.superadmin') . ' | Harga Modul')

@section('content')
@include('superadmin::layouts.nav')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Harga Modul <small>Kelola harga modul yang dapat dibeli terpisah</small></h1>
</section>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

	<div class="box box-solid">
        <div class="box-header">
            <h3 class="box-title">&nbsp;</h3>
        	<div class="box-tools">
                <a href="{{action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'create'])}}" 
                    class="btn btn-block btn-primary">
                	<i class="fa fa-plus"></i> Tambah Harga Modul</a>
            </div>
        </div>

        <div class="box-body">
        	<div class="table-responsive">
        		<table class="table table-bordered table-striped">
        			<thead>
        				<tr>
        					<th>Nama Modul</th>
        					<th>Nama Tampilan</th>
        					<th>Deskripsi</th>
        					<th>Harga</th>
        					<th>Interval</th>
        					<th>Status</th>
        					<th>Pembayaran</th>
        					<th>Aksi</th>
        				</tr>
        			</thead>
        			<tbody>
        				@forelse($module_prices as $module_price)
        					<tr>
        						<td><strong>{{$module_price->module_name}}</strong></td>
        						<td>{{$module_price->module_display_name}}</td>
        						<td>{{$module_price->description ?? '-'}}</td>
        						<td>
        							@if($module_price->price > 0)
        								<span class="display_currency" data-currency_symbol="true">
        									{{$module_price->price}}
        								</span>
        								<small>/ {{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}</small>
        							@else
        								<span class="label bg-green">Gratis</span>
        							@endif
        						</td>
        						<td>{{$module_price->interval_count}} {{__('lang_v1.' . $module_price->interval)}}</td>
        						<td>
        							@if($module_price->is_active)
        								<span class="label bg-green">Aktif</span>
        							@else
        								<span class="label bg-red">Tidak Aktif</span>
        							@endif
        						</td>
        						<td>
        							@if($module_price->is_one_time)
        								<span class="label bg-info">Sekali Bayar</span>
        							@else
        								<span class="label bg-primary">Berlangganan</span>
        							@endif
        						</td>
        						<td>
        							<a href="{{action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'edit'], [$module_price->id])}}" 
        								class="btn btn-xs btn-primary" title="Edit">
        								<i class="fa fa-edit"></i>
        							</a>
        							<a href="{{action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'destroy'], [$module_price->id])}}" 
        								class="btn btn-xs btn-danger link_confirmation" title="Hapus">
        								<i class="fa fa-trash"></i>
        							</a>
        						</td>
        					</tr>
        				@empty
        					<tr>
        						<td colspan="8" class="text-center">
        							<p class="text-muted">Belum ada harga modul yang diatur. <a href="{{action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'create'])}}">Tambah sekarang</a></p>
        						</td>
        					</tr>
        				@endforelse
        			</tbody>
        		</table>
        	</div>
        </div>
    </div>
</section>
<!-- /.content -->
@endsection

