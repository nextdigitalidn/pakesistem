@extends('layouts.auth2')
@section('title', __('lang_v1.login'))
@inject('request', 'Illuminate\Http\Request')
@section('content')
    @php
        $username = old('username');
        $password = null;
        if (config('app.env') == 'demo') {
            $username = 'admin';
            $password = '123456';

            $demo_types = [
                'all_in_one' => 'admin',
                'super_market' => 'admin',
                'pharmacy' => 'admin-pharmacy',
                'electronics' => 'admin-electronics',
                'services' => 'admin-services',
                'restaurant' => 'admin-restaurant',
                'superadmin' => 'superadmin',
                'woocommerce' => 'woocommerce_user',
                'essentials' => 'admin-essentials',
                'manufacturing' => 'manufacturer-demo',
            ];

            if (!empty($_GET['demo_type']) && array_key_exists($_GET['demo_type'], $demo_types)) {
                $username = $demo_types[$_GET['demo_type']];
            }
        }
    @endphp

    <style>
        body {
            background: #ffffff !important;
            background-color: #ffffff !important;
            background-image: none !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            width: 100%;
            overflow-x: hidden;
        }
        
        @media (min-width: 769px) {
            body {
                padding: 20px;
            }
        }
        
        .container-fluid {
            background: #ffffff !important;
            background-color: #ffffff !important;
            background-image: none !important;
            width: 100%;
            padding: 0;
            margin: 0;
        }
        
        .row,
        .eq-height-row {
            background: #ffffff !important;
            background-color: #ffffff !important;
            background-image: none !important;
            margin: 0;
        }
        
        .right-col {
            background: #ffffff !important;
            background-color: #ffffff !important;
            background-image: none !important;
            padding: 0;
            margin: 0;
        }
        
        @media (min-width: 769px) {
            .right-col {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
            }
            
            .col-md-12 {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
        
        html {
            background: #ffffff !important;
            background-color: #ffffff !important;
        }
        
        .login-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            margin: 0 auto;
            box-sizing: border-box;
            position: relative;
        }
        
        @media (min-width: 769px) {
            .login-container {
                margin: 0 auto;
                max-width: 900px;
            }
        }
        .login-left {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100%;
        }
        .login-right {
            flex: 1;
            background: #ffffff;
            color: #333;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .login-right::before {
            display: none;
        }
        .login-right h2 {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 32px;
            position: relative;
            z-index: 1;
        }
        .login-right p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        .custom-input {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 18px;
            width: 100%;
            font-size: 14px;
            transition: all 0.3s;
            background: #f9fafb;
        }
        .custom-input:focus {
            border-color: #10b981;
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }
        .login-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 16px;
            width: 100%;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.45);
        }
        .brand-logo {
            height: 60px;
            margin-bottom: 30px;
        }
        .forgot-link {
            color: #6b7280;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .forgot-link:hover {
            color: #10b981;
        }
        .feature-icons {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin-top: 30px;
            background: rgba(255,255,255,0.15);
            padding: 24px;
            border-radius: 16px;
            position: relative;
            z-index: 1;
        }
        .feature-icons i {
            font-size: 28px;
            opacity: 0.9;
        }
        @media (max-width: 768px) {
            body {
                padding: 0 !important;
                margin: 0 !important;
                align-items: flex-start !important;
                justify-content: flex-start !important;
                min-height: 100vh;
                background: #ffffff !important;
                background-color: #ffffff !important;
                background-image: none !important;
            }
            
            .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            .row,
            .eq-height-row {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            
            .right-col {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
            
            .col-md-12 {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
            
            .login-container {
                flex-direction: column;
                max-width: 100vw;
                width: 100vw;
                margin: 0 !important;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
                border: none;
                position: relative;
            }
            
            .login-left {
                padding: 40px 25px;
                width: 100%;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .login-right {
                display: none;
            }
            .brand-logo {
                height: 70px;
                margin-bottom: 25px;
            }
            .login-left h3 {
                font-size: 26px !important;
            }
            .login-left p {
                font-size: 15px !important;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 0 !important;
                margin: 0 !important;
                align-items: flex-start !important;
                justify-content: flex-start !important;
            }
            
            .container-fluid,
            .row,
            .eq-height-row,
            .right-col,
            .col-md-12 {
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .login-container {
                border-radius: 0;
                width: 100vw;
                max-width: 100vw;
                margin: 0 !important;
            }
            
            .login-left {
                padding: 30px 20px;
                width: 100%;
            }
            .brand-logo {
                height: 60px;
                margin-bottom: 20px;
            }
            .login-left h3 {
                font-size: 24px !important;
            }
            .login-left p {
                font-size: 14px !important;
            }
            .custom-input {
                padding: 14px 16px;
                font-size: 16px;
            }
            .login-btn {
                padding: 16px;
                font-size: 16px;
            }
        }
    </style>

    <div class="login-container">
        <div class="login-left">
            <div class="text-center mb-4">
                <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 30px; text-align: center;">
                    <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo" class="brand-logo" style="width: auto; object-fit: contain;">
                    <h3 style="font-weight: 700; color: #1f2937; margin-bottom: 5px; font-size: 28px; text-align: center;">@lang('lang_v1.welcome_back')</h3>
                    <p style="color: #6b7280; font-size: 16px; text-align: center;">@lang('lang_v1.login_to_your') Pake Sistem</p>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" id="login-form">
                {{ csrf_field() }}
                
                <div class="form-group has-feedback {{ $errors->has('username') ? ' has-error' : '' }}" style="margin-bottom: 20px;">
                    <label style="font-weight: 600; color: #374151; margin-bottom: 8px; display: block;">@lang('lang_v1.username')</label>
                    <input class="custom-input" name="username" required autofocus placeholder="@lang('lang_v1.username')" value="{{ $username }}" />
                    @if ($errors->has('username'))
                        <span class="help-block" style="color: #ef4444; font-size: 12px; margin-top: 5px;">
                            <strong>{{ $errors->first('username') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="form-group has-feedback {{ $errors->has('password') ? ' has-error' : '' }}" style="margin-bottom: 20px; position: relative;">
                    <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 8px;">
                        <label style="font-weight: 600; color: #374151; margin-bottom: 0;">@lang('lang_v1.password')</label>
                        @if (config('app.env') != 'demo')
                            <a href="{{ route('password.request') }}" class="forgot-link">@lang('lang_v1.forgot_your_password')</a>
                        @endif
                    </div>
                    <input class="custom-input" id="password" type="password" name="password" value="{{ $password }}" required placeholder="@lang('lang_v1.password')" />
                    <span id="show_hide_icon" style="position: absolute; top: 46px; right: 18px; cursor: pointer; color: #9ca3af;">
                        <i class="fas fa-eye"></i>
                    </span>
                    @if ($errors->has('password'))
                        <span class="help-block" style="color: #ef4444; font-size: 12px; margin-top: 5px;">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} style="width: 18px; height: 18px; margin-right: 10px; accent-color: #10b981; border-radius: 4px;">
                        <span style="font-size: 14px; color: #4b5563;">@lang('lang_v1.remember_me')</span>
                    </label>
                </div>

                @if(config('constants.enable_cloudflare_turnstile'))
                    <div class="form-group" style="margin-bottom: 20px;">
                        <div class="cf-turnstile" data-sitekey="{{ config('constants.cloudflare_turnstile_site_key') }}" data-theme="light"></div>
                        @if ($errors->has('cf-turnstile-response'))
                            <span class="text-danger" style="font-size: 12px; margin-top: 5px; display: block;">{{ $errors->first('cf-turnstile-response') }}</span>
                        @endif
                    </div>
                @elseif(config('constants.enable_recaptcha'))
                    <div class="form-group" style="margin-bottom: 20px;">
                        <div class="g-recaptcha" data-sitekey="{{ config('constants.google_recaptcha_key') }}"></div>
                        @if ($errors->has('g-recaptcha-response'))
                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                        @endif
                    </div>
                @endif

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    @lang('lang_v1.login')
                </button>

                <div class="text-center mt-4">
                    @if (!($request->segment(1) == 'business' && $request->segment(2) == 'register'))
                        @if (config('constants.allow_registration'))
                            <p style="color: #6b7280; margin-top: 24px;">
                                {{ __('business.not_yet_registered') }}
                                <a href="{{ route('business.getRegister') }}@if (!empty(request()->lang)) {{ '?lang=' . request()->lang }} @endif" style="color: #10b981; font-weight: 600; text-decoration: none;">
                                    {{ __('business.register_now') }}
                                </a>
                            </p>
                        @endif
                    @endif
                </div>
            </form>
        </div>
        
        <div class="login-right">
            <h2>Kelola Bisnis Lebih Mudah</h2>
            <p>Solusi POS modern yang membantu Anda mengelola penjualan, inventaris, dan pelanggan dalam satu platform terintegrasi.</p>
            <div class="feature-icons">
                <i class="fas fa-chart-line" title="Analitik"></i>
                <i class="fas fa-box-open" title="Stok"></i>
                <i class="fas fa-users" title="Pelanggan"></i>
                <i class="fas fa-mobile-alt" title="Mobile Friendly"></i>
            </div>
        </div>
    </div>
@stop
@section('javascript')
    @if(config('constants.enable_cloudflare_turnstile'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    
    <script type="text/javascript">
        $(document).ready(function() {
            $('#show_hide_icon').off('click');
            $('.change_lang').click(function() {
                window.location = "{{ route('login') }}?lang=" + $(this).attr('value');
            });
            $('a.demo-login').click(function(e) {
                e.preventDefault();
                $('#username').val($(this).data('admin'));
                $('#password').val("{{ $password }}");
                $('form#login-form').submit();
            });

            $('#show_hide_icon').on('click', function(e) {
                e.preventDefault();
                const passwordInput = $('#password');
                const icon = $(this).find('i');

                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        })
    </script>
@endsection
