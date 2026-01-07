<div class="pos-tab-content active">
    <div class="row">
    	<div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('invoice_business_name', __('business.business_name') . ':') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-light fa-suitcase"></i>
                    </span>
                {!! Form::text('invoice_business_name', $settings["invoice_business_name"], ['class' => 'form-control','placeholder' => __('business.business_name'), 'required']); !!}
            </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('email', __('business.email'). ':')!!}
                <div class="input-group">
                    <span class="input-group-addon">
                    <i class="fa fa-light fa-envelope"></i>
                    </span>
                {!! Form::email('email',$settings["email"], ['class'=>'form-control', 'placeholder'=> __('business.email')])!!}
                </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('app_currency_id', __('business.currency') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fal fa fa-light fa-money-bill-alt"></i>
                </span>
                {!! Form::select('app_currency_id', $currencies, $settings["app_currency_id"], ['class' => 'form-control select2','placeholder' => __('business.currency_placeholder'), 'required']); !!}
            </div>
            </div>
        </div>

        <div class="clearfix"></div>
        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('invoice_business_landmark', __('business.landmark') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-map-marker"></i>
                </span>
                {!! Form::text('invoice_business_landmark', $settings["invoice_business_landmark"], ['class' => 'form-control','placeholder' => __('business.landmark'),'required']); !!}
            </div>
            </div>
        </div> 
        
        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('invoice_business_zip', __('business.zip_code') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-map-marker"></i>
                </span>
                {!! Form::text('invoice_business_zip',$settings["invoice_business_zip"], ['class' => 'form-control','placeholder' => __('business.zip_code'), 'required']); !!}
            </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('invoice_business_state', __('business.state') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-map-marker"></i>
                </span>
                {!! Form::text('invoice_business_state', $settings["invoice_business_state"], ['class' => 'form-control','placeholder' => __('business.state'), 'required']); !!}
            </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('invoice_business_city', __('business.city') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-map-marker"></i>
                </span>
                {!! Form::text('invoice_business_city',$settings["invoice_business_city"], ['class' => 'form-control','placeholder' => __('business.city'),'required']); !!}
            </div>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('invoice_business_country', __('business.country') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-globe"></i>
                </span>
                {!! Form::text('invoice_business_country', $settings["invoice_business_country"], ['class' => 'form-control','placeholder' => __('business.country'), 'required']); !!}
            </div>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                 {!! Form::label('package_expiry_alert_days', __('superadmin::lang.package_expiry_alert_days') . ':') !!}
                <div class="input-group">
                <span class="input-group-addon">
                    <i class="fa fa-light fa-exclamation-triangle"></i>
                </span>
                {!! Form::number('package_expiry_alert_days', $settings["package_expiry_alert_days"], ['class' => 'form-control','placeholder' => __('superadmin::lang.package_expiry_alert_days'), 'required']); !!}
            </div>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="col-xs-12">
            <h4 style="margin-top: 20px; margin-bottom: 15px;">Pengaturan Pembayaran Subscription</h4>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('subscription_whatsapp_number', 'Nomor WhatsApp Konfirmasi:') !!}
                @show_tooltip('Nomor WhatsApp untuk konfirmasi pembayaran subscription via bank transfer')
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fab fa-whatsapp"></i>
                    </span>
                    {!! Form::text('subscription_whatsapp_number', !empty($settings["subscription_whatsapp_number"]) ? $settings["subscription_whatsapp_number"] : null, ['class' => 'form-control','placeholder' => '6281234567890']); !!}
                </div>
                <p class="help-block">Format: 6281234567890 (tanpa +, spasi, atau tanda hubung)</p>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('bank_name', 'Nama Bank:') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-university"></i>
                    </span>
                    {!! Form::text('bank_name', !empty($settings["bank_name"]) ? $settings["bank_name"] : null, ['class' => 'form-control','placeholder' => 'Bank BCA']); !!}
                </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('bank_account_name', 'Nama Rekening:') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-user"></i>
                    </span>
                    {!! Form::text('bank_account_name', !empty($settings["bank_account_name"]) ? $settings["bank_account_name"] : null, ['class' => 'form-control','placeholder' => 'NDX POS']); !!}
                </div>
            </div>
        </div>

        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('bank_account_number', 'Nomor Rekening:') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-credit-card"></i>
                    </span>
                    {!! Form::text('bank_account_number', !empty($settings["bank_account_number"]) ? $settings["bank_account_number"] : null, ['class' => 'form-control','placeholder' => '1234567890']); !!}
                </div>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="col-xs-4">
            <div class="form-group">
                <label>
                    {!! Form::checkbox('enable_business_based_username', 1, (int)$settings["enable_business_based_username"] , 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'superadmin::lang.enable_business_based_username' ) }}
                </label>
                <p class="help-block">@lang('superadmin::lang.business_based_username_help')</p>
            </div>
        </div>

        <div class="col-xs-12">
            <p class="help-block"><i>{!! __('superadmin::lang.version_info', ['version' => $superadmin_version]) !!}</i></p>
        </div>
    </div>
</div>