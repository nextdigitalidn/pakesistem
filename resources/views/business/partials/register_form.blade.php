@if(empty($is_admin))
    <h3 class="section-title">@lang('business.business')</h3>
@endif
{!! Form::hidden('language', request()->lang); !!}
{!! Form::hidden('country', 'Indonesia'); !!}
{!! Form::hidden('state', 'Indonesia'); !!}
{!! Form::hidden('city', 'Jakarta'); !!}
{!! Form::hidden('zip_code', '10000'); !!}
{!! Form::hidden('landmark', '-'); !!}
{!! Form::hidden('time_zone', 'Asia/Jakarta'); !!}
{!! Form::hidden('website', ''); !!}
{!! Form::hidden('mobile', ''); !!}
{!! Form::hidden('alternate_number', ''); !!}
{!! Form::hidden('surname', ''); !!}

<style>
    .register-form-section {
        background: #fff;
        border-radius: 12px;
        padding: 35px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .section-title {
        font-size: 22px;
        font-weight: 600;
        color: #10b981;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 2px solid #10b981;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .register-form-section h4 {
        color: #10b981;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #10b981;
    }
    
    .form-group-modern {
        margin-bottom: 22px;
    }
    
    .form-group-modern label {
        display: flex;
        align-items: center;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 10px;
    }
    
    .form-group-modern label .label-icon {
        margin-right: 8px;
        color: #10b981;
        font-size: 14px;
        width: 18px;
        text-align: center;
    }
    
    .form-group-modern label .required {
        color: #10b981;
        margin-left: 3px;
    }
    
    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .input-wrapper input,
    .input-wrapper select {
        width: 100%;
        padding: 14px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
        background: #fff;
        font-family: inherit;
    }
    
    .input-wrapper input:focus,
    .input-wrapper select:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    
    .input-wrapper input::placeholder {
        color: #9ca3af;
    }
    
    .btn-register-submit {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        max-width: 1200px;
        margin: 30px auto 0;
        display: block;
    }
    
    .btn-register-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }
    
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
    }
    
    .file-upload-area {
        padding: 20px;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        text-align: center;
        background: #f9fafb;
        transition: all 0.2s;
    }
    
    .file-upload-area:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .file-upload-area input[type="file"] {
        width: 100%;
        padding: 10px;
        cursor: pointer;
    }
    
    @media (max-width: 768px) {
        .register-form-section {
            padding: 25px 20px;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .section-title {
            font-size: 20px;
        }
    }
</style>

<!-- Business Details -->
<div class="register-form-section">
    <h4>@lang('business.business_details')</h4>
    
    <div class="form-group-modern">
        <label>
            <i class="fa fa-suitcase label-icon"></i>
            @lang('business.business_name') <span class="required">*</span>
        </label>
        <div class="input-wrapper">
            {!! Form::text('name', null, ['class' => 'form-control','placeholder' => __('business.business_name'), 'required']); !!}
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-calendar label-icon"></i>
                @lang('business.start_date')
            </label>
            <div class="input-wrapper">
                {!! Form::text('start_date', null, ['class' => 'form-control start-date-picker','placeholder' => __('business.start_date'), 'readonly']); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fas fa-money-bill-alt label-icon"></i>
                @lang('business.currency') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::select('currency_id', $currencies, '', ['class' => 'form-control select2_register','placeholder' => __('business.currency_placeholder'), 'required']); !!}
            </div>
        </div>
    </div>
    
    <div class="form-group-modern">
        <label>
            <i class="fa fa-image label-icon"></i>
            @lang('business.upload_logo')
        </label>
        <div class="file-upload-area">
            {!! Form::file('business_logo', ['accept' => 'image/*']); !!}
        </div>
    </div>
</div>

<!-- Business Settings -->
@if(empty($is_admin))
<div class="register-form-section">
    <h4>@lang('business.business_settings')</h4>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-info label-icon"></i>
                @lang('business.tax_1_name')
            </label>
            <div class="input-wrapper">
                {!! Form::text('tax_label_1', null, ['class' => 'form-control','placeholder' => __('business.tax_1_placeholder')]); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fa fa-info label-icon"></i>
                @lang('business.tax_1_no')
            </label>
            <div class="input-wrapper">
                {!! Form::text('tax_number_1', null, ['class' => 'form-control']); !!}
            </div>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-calendar label-icon"></i>
                @lang('business.fy_start_month') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::select('fy_start_month', $months, null, ['class' => 'form-control select2_register', 'required', 'style' => 'width:100%;']); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fa fa-calculator label-icon"></i>
                @lang('business.accounting_method') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::select('accounting_method', $accounting_methods, null, ['class' => 'form-control select2_register', 'required', 'style' => 'width:100%;']); !!}
            </div>
        </div>
    </div>
</div>
@endif

<!-- Owner Information -->
<div class="register-form-section">
    <h4>@lang('business.owner_info')</h4>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-user label-icon"></i>
                @lang('business.first_name') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::text('first_name', null, ['class' => 'form-control','placeholder' => __('business.first_name'), 'required']); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fa fa-user label-icon"></i>
                @lang('business.last_name')
            </label>
            <div class="input-wrapper">
                {!! Form::text('last_name', null, ['class' => 'form-control','placeholder' => __('business.last_name')]); !!}
            </div>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-user label-icon"></i>
                @lang('business.username') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::text('username', null, ['class' => 'form-control','placeholder' => __('business.username'), 'required']); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fa fa-envelope label-icon"></i>
                @lang('business.email') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::text('email', null, ['class' => 'form-control','placeholder' => __('business.email'), 'required']); !!}
            </div>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group-modern">
            <label>
                <i class="fa fa-lock label-icon"></i>
                @lang('business.password') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::password('password', ['class' => 'form-control','placeholder' => __('business.password'), 'required']); !!}
            </div>
        </div>
        
        <div class="form-group-modern">
            <label>
                <i class="fa fa-lock label-icon"></i>
                @lang('business.confirm_password') <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                {!! Form::password('confirm_password', ['class' => 'form-control','placeholder' => __('business.confirm_password'), 'required']); !!}
            </div>
        </div>
    </div>
    
    @if(!empty($system_settings['superadmin_enable_register_tc']) && !empty($is_register))
        <div class="form-group-modern" style="margin-top: 20px;">
            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal;">
                {!! Form::checkbox('accept_tc', 0, false, ['required', 'class' => 'input-check-box']); !!}
                <a class="terms_condition cursor-pointer" data-toggle="modal" data-target="#tc_modal" style="color: #dc3545; text-decoration: none;">
                    @lang('lang_v1.accept_terms_and_conditions')
                </a>
            </label>
            @include('business.partials.terms_conditions')
        </div>
    @endif

    @if(config('constants.enable_recaptcha') && !empty($is_register))
        <div class="form-group-modern">
            <div id="recaptcha-container"></div>
            @if ($errors->has('g-recaptcha-response'))
                <span class="text-danger" style="font-size: 13px;">{{ $errors->first('g-recaptcha-response') }}</span>
            @endif
        </div>
    @endif
    
    <button type="submit" class="btn-register-submit">
        <i class="fa fa-check-circle" style="margin-right: 8px;"></i>
        @lang('business.register')
    </button>
</div>

@if(config('constants.enable_recaptcha') && !empty($is_register))
    <script>
        window.RECAPTCHA_SITE_KEY = "{{ config('constants.google_recaptcha_key') }}";
    </script>
@endif
