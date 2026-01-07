<div class="pos-tab-content">
	<div class="row">
	@if(!empty($modules))
		<h4>@lang('lang_v1.enable_disable_modules')</h4>
		<p class="text-muted">
			<small>@lang('lang_v1.note'): @lang('lang_v1.only_purchased_modules_can_be_enabled')</small>
		</p>
		
		@php
			// Separate modules into purchased and default modules
			$default_modules = ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'];
			$purchased_modules_list = isset($purchased_modules) ? $purchased_modules : [];
		@endphp
		
		@if(!empty($purchased_modules_list))
			<div class="col-sm-12">
				<h5 style="margin-top: 20px; margin-bottom: 15px;">
					<i class="fa fa-shopping-cart"></i> @lang('lang_v1.purchased_modules')
				</h5>
			</div>
			@foreach($modules as $k => $v)
				@if(in_array(strtolower($k), $purchased_modules_list))
					<div class="col-sm-4">
						<div class="form-group">
							<div class="checkbox">
							<br>
							  <label>
								{!! Form::checkbox('enabled_modules[]', $k, in_array($k, $enabled_modules), ['class' => 'input-icheck']) !!} {{$v['name']}}
								<span class="label label-success" style="margin-left: 5px; font-size: 10px;">
									<i class="fa fa-check"></i> @lang('lang_v1.purchased')
								</span>
							  </label>
							  @if(!empty($v['tooltip'])) @show_tooltip($v['tooltip']) @endif
							</div>
						</div>
					</div>
				@endif
			@endforeach
		@endif
		
		<div class="col-sm-12">
			<h5 style="margin-top: 20px; margin-bottom: 15px;">
				<i class="fa fa-cog"></i> @lang('lang_v1.default_modules')
			</h5>
		</div>
		@foreach($modules as $k => $v)
			@if(in_array($k, $default_modules))
				<div class="col-sm-4">
					<div class="form-group">
						<div class="checkbox">
						<br>
						  <label>
							{!! Form::checkbox('enabled_modules[]', $k, in_array($k, $enabled_modules), ['class' => 'input-icheck']) !!} {{$v['name']}}
						  </label>
						  @if(!empty($v['tooltip'])) @show_tooltip($v['tooltip']) @endif
						</div>
					</div>
				</div>
			@endif
		@endforeach
		
		@if(empty($purchased_modules_list))
			<div class="col-sm-12">
				<div class="alert alert-info" style="margin-top: 20px;">
					<i class="fa fa-info-circle"></i> @lang('lang_v1.no_purchased_modules_yet')
					<a href="{{action([\Modules\Superadmin\Http\Controllers\ModuleMarketplaceController::class, 'index'])}}" class="btn btn-sm btn-primary" style="margin-left: 10px;">
						<i class="fa fa-shopping-cart"></i> @lang('lang_v1.buy_modules')
					</a>
				</div>
			</div>
		@endif
	@endif
	</div>
</div>