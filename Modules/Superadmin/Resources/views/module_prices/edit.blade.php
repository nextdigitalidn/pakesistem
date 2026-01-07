@extends('layouts.app')
@section('title', __('superadmin::lang.superadmin') . ' | Edit Harga Modul')

@section('content')
@include('superadmin::layouts.nav')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Edit Harga Modul</h1>
</section>

<!-- Main content -->
<section class="content">
	<!-- Page level currency setting -->
	<input type="hidden" id="p_code" value="{{$currency->code}}">
	<input type="hidden" id="p_symbol" value="{{$currency->symbol}}">
	<input type="hidden" id="p_thousand" value="{{$currency->thousand_separator}}">
	<input type="hidden" id="p_decimal" value="{{$currency->decimal_separator}}">

	{!! Form::open(['url' => action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'update'], [$module_price->id]), 'method' => 'put', 'id' => 'edit_module_price_form']) !!}

	<div class="box box-solid">
		<div class="box-body">
			<div class="row">
				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('module_name', 'Nama Modul (System)'.':') !!}
						{!! Form::select('module_name', $available_modules, $module_price->module_name, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']); !!}
						<span class="help-block">Nama modul sesuai dengan nama di sistem (contoh: Accounting, Repair, dll)</span>
					</div>
				</div>

				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('module_display_name', 'Nama Tampilan'.':') !!}
						{!! Form::text('module_display_name', $module_price->module_display_name, ['class' => 'form-control', 'required', 'placeholder' => 'Contoh: Accounting Module']); !!}
						<span class="help-block">Nama yang akan ditampilkan ke user</span>
					</div>
				</div>

				<div class="clearfix"></div>

				<div class="col-sm-12">
					<div class="form-group">
						{!! Form::label('description', 'Deskripsi'.':') !!}
						{!! Form::textarea('description', $module_price->description, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Deskripsi singkat tentang modul ini', 'id' => 'description']); !!}
						<span class="help-block">
							<button type="button" class="btn btn-xs btn-info" id="fill_default_description" style="display: none;">
								<i class="fa fa-magic"></i> Gunakan Deskripsi Default
							</button>
						</span>
					</div>
				</div>

				<div class="clearfix"></div>

				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('price', 'Harga'.':') !!}
						{!! Form::text('price', $module_price->price, ['class' => 'form-control input_number', 'required', 'placeholder' => '0']); !!}
					</div>
				</div>

				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('interval', 'Interval'.':') !!}
						{!! Form::select('interval', $intervals, $module_price->interval, ['class' => 'form-control select2', 'required']); !!}
					</div>
				</div>

				<div class="col-sm-3">
					<div class="form-group">
						{!! Form::label('interval_count', 'Jumlah Interval'.':') !!}
						{!! Form::number('interval_count', $module_price->interval_count, ['class' => 'form-control', 'required', 'min' => 1, 'placeholder' => '1']); !!}
					</div>
				</div>

				<div class="clearfix"></div>

				<div class="col-sm-6">
					<div class="form-group">
						<div class="checkbox">
							<label>
								{!! Form::checkbox('is_active', 1, $module_price->is_active); !!} Aktif (Modul dapat dibeli)
							</label>
						</div>
					</div>
				</div>

				<div class="col-sm-6">
					<div class="form-group">
						<div class="checkbox">
							<label>
								{!! Form::checkbox('is_one_time', 1, $module_price->is_one_time); !!} Pembayaran Sekali (Bukan berlangganan)
							</label>
						</div>
					</div>
				</div>

				<div class="clearfix"></div>

				<div class="col-sm-6">
					<div class="form-group">
						{!! Form::label('sort_order', 'Urutan Tampilan'.':') !!}
						{!! Form::number('sort_order', $module_price->sort_order, ['class' => 'form-control', 'min' => 0, 'placeholder' => '0']); !!}
						<span class="help-block">Angka lebih kecil akan ditampilkan lebih dulu</span>
					</div>
				</div>
			</div>
		</div>
		<div class="box-footer">
			<button type="submit" class="btn btn-primary">Simpan</button>
			<a href="{{action([\Modules\Superadmin\Http\Controllers\ModulePricesController::class, 'index'])}}" class="btn btn-default">Batal</a>
		</div>
	</div>

	{!! Form::close() !!}
</section>
<!-- /.content -->
@endsection

@section('javascript')
<script type="text/javascript">
	$(document).ready(function() {
		$('.input_number').inputmask('decimal', {
			radixPoint: "{{$currency->decimal_separator}}",
			groupSeparator: "{{$currency->thousand_separator}}",
			digits: 4,
			autoGroup: true,
			rightAlign: true,
			oncleared: function () { this.value = ''; }
		});

		// Auto-fill description when module is selected
		var moduleDescriptions = @json($module_descriptions ?? []);
		
		$('#module_name').on('change', function() {
			var moduleName = $(this).val();
			if (moduleName && moduleDescriptions[moduleName]) {
				$('#fill_default_description').show();
			} else {
				$('#fill_default_description').hide();
			}
		});

		$('#fill_default_description').on('click', function() {
			var moduleName = $('#module_name').val();
			if (moduleName && moduleDescriptions[moduleName]) {
				$('#description').val(moduleDescriptions[moduleName]);
			}
		});

		// Show button if module has default description
		var currentModule = $('#module_name').val();
		if (currentModule && moduleDescriptions[currentModule]) {
			$('#fill_default_description').show();
		}
	});
</script>
@endsection

