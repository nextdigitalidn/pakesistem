@if(count($storeAssigned) > 0)
	<h5>@lang('essentials::lang.store_assigned'):</h5>
	@foreach($storeAssigned as $available_shift)
		<table class="table table-striped text-sm text-sm-center text-center">
			<thead>
				<tr>
					<th style="width: 30%">
						@lang('business.location')
					</th>
					<th>
						@lang('business.address')
					</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>
						{{ $available_shift->name }}
					</td>
					<td>
						{{ $available_shift->landmark }}
					</td>
				</tr>
			</tbody>
		</table>
	@endforeach
@endif