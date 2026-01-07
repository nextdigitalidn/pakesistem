<div class="pos-tab-content">
    <div class="row">
        <div class="col-xs-6">
            <div class="form-group">
                <label>
                {!! Form::checkbox('enable_offline_payment', 1,!empty($settings["enable_offline_payment"]), 
                [ 'class' => 'input-icheck']); !!}
                @lang('superadmin::lang.enable_offline_payment')
                </label>
            </div>
        </div>
        <div class="col-xs-6">
            <div class="form-group">
                {!! Form::label('offline_payment_details', __('superadmin::lang.offline_payment_details') . ':') !!}
                @show_tooltip(__('superadmin::lang.offline_payment_details_tooltip'))
                {!! Form::textarea('offline_payment_details', !empty($settings["offline_payment_details"]) ? $settings["offline_payment_details"] : null, ['class' => 'form-control','placeholder' => __('superadmin::lang.offline_payment_details'), 'rows' => 3]); !!}
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <h4>iPay88:</h4>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('IPAY88_MERCHANT_CODE', 'Merchant Code:') !!}
                {!! Form::text('IPAY88_MERCHANT_CODE', $default_values['IPAY88_MERCHANT_CODE'], ['class' => 'form-control', 'placeholder' => 'Merchant Code']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('IPAY88_MERCHANT_KEY', 'Merchant Key:') !!}
                {!! Form::text('IPAY88_MERCHANT_KEY', $default_values['IPAY88_MERCHANT_KEY'], ['class' => 'form-control', 'placeholder' => 'Merchant Key']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('IPAY88_SANDBOX', 'Sandbox Mode:') !!}
                {!! Form::select('IPAY88_SANDBOX', ['1' => 'Yes', '0' => 'No'], $default_values['IPAY88_SANDBOX'], ['class' => 'form-control']); !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <h4>Tripay:</h4>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('TRIPAY_API_KEY', 'API Key:') !!}
                {!! Form::text('TRIPAY_API_KEY', $default_values['TRIPAY_API_KEY'], ['class' => 'form-control', 'placeholder' => 'API Key']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('TRIPAY_PRIVATE_KEY', 'Private Key:') !!}
                {!! Form::text('TRIPAY_PRIVATE_KEY', $default_values['TRIPAY_PRIVATE_KEY'], ['class' => 'form-control', 'placeholder' => 'Private Key']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('TRIPAY_MERCHANT_CODE', 'Merchant Code:') !!}
                {!! Form::text('TRIPAY_MERCHANT_CODE', $default_values['TRIPAY_MERCHANT_CODE'], ['class' => 'form-control', 'placeholder' => 'Merchant Code']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('TRIPAY_SANDBOX', 'Sandbox Mode:') !!}
                {!! Form::select('TRIPAY_SANDBOX', ['1' => 'Yes', '0' => 'No'], $default_values['TRIPAY_SANDBOX'], ['class' => 'form-control']); !!}
            </div>
        </div>
    </div>
</div>
</div>