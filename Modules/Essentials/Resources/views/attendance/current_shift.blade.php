@if(!empty($shift_info))


	<table class="table table-striped text-center">
		<caption class="text-center">
			{{ucfirst($shift_info->name)}} (<code>@lang('essentials::lang.'.$shift_info->type)</code>)
		</caption>
		<thead>
			<tr>
				@if($shift_info->type == 'fixed_shift')
				<th>
					@lang('essentials::lang.start_date')
				</th>
				<th>
					@lang('essentials::lang.end_date')
				</th>
				
					<th>
						Denda absen
					</th>
				@endif
			</tr>
		</thead>
		<tbody>
			<tr>
				@if($shift_info->type == 'fixed_shift')
				<td>
					{{@format_time($shift_info->start_time) ?? '-'}} 
				</td>
				<td>
					{{@format_time($shift_info->end_time) ?? '-'}}
				</td>
				
					<td>
						@format_currency($validate_late['late'])
					</td>
				@endif
			</tr>
		</tbody>
	</table>

@endif