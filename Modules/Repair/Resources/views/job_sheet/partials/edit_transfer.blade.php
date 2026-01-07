<div class="row mt-15">
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label('status_id_modal',  __('Lokasi transfer') . ':*') !!}
    		   {!! Form::select('location_transfer_id', $business_locations, 1, ['class' => 'form-control', 'placeholder' => __('messages.please_select'), 'required', 'style' => 'width: 100%;']); !!}
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="form-group">
			{!! Form::label('update_note', __( 'repair::lang.update_note' ) . ':') !!}
				{!! Form::textarea('update_note', $status_update_data['update_note'] ?? null, ['class' => 'form-control', 'placeholder' => __( 'repair::lang.update_note' ), 'rows' => 3, 'id' => 'update_note' ]); !!}
			</div>
		</div>
	</div>
<div class="row email_template" @if(empty($status_update_data['send_email'])) style="display: none !important;" @endif>
	<div class="col-md-12">
		<div class="form-group">
    		{!! Form::label('email_subject', __( 'lang_v1.email_subject' ) . ':') !!}
    		{!! Form::text('email_subject', $status_update_data['email_subject'] ?? null, ['class' => 'form-control', 'placeholder' => __( 'lang_v1.email_subject' ), 'id' => 'email_subject']); !!}
		</div>
	</div>
		<div class="col-md-12">
		<div class="form-group">
    		{!! Form::label('email_body', __( 'lang_v1.email_body' ) . ':') !!}
    		{!! Form::textarea('email_body', $status_update_data['email_body'] ?? null, ['class' => 'form-control', 'placeholder' => __( 'lang_v1.email_body' ), 'rows' => 5, 'id' => 'email_body']); !!}
    		<p class="help-block">
        		<label>{{$status_template_tags['help_text']}}:</label><br>
        		{{implode(', ', $status_template_tags['tags'])}}
    		</p>
		</div>
	</div>
</div>