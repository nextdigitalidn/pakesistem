@extends('layouts.auth2')

@section('title', __('lang_v1.reset_password'))

@section('content')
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
        }
        
        .container-fluid,
        .row,
        .right-col,
        .eq-height-row {
            background: #ffffff !important;
            background-color: #ffffff !important;
            background-image: none !important;
        }
        
        html {
            background: #ffffff !important;
            background-color: #ffffff !important;
        }
        
        .reset-container {
            max-width: 500px;
            width: 100%;
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            margin: 0 auto;
            padding: 50px;
            box-sizing: border-box;
        }
        
        .brand-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .brand-logo img {
            height: 80px;
            width: auto;
        }
        
        .reset-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .reset-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .reset-header p {
            font-size: 14px;
            color: #6b7280;
            margin: 0;
        }
        
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        
        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .custom-input {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 18px;
            width: 100%;
            font-size: 14px;
            transition: all 0.3s;
            background: #f9fafb;
            box-sizing: border-box;
        }
        
        .custom-input:focus {
            border-color: #10b981;
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }
        
        .help-block {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        
        .reset-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 24px;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .reset-btn:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .reset-btn:active {
            transform: translateY(0);
        }
        
        .back-to-login {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #6b7280;
        }
        
        .back-to-login a {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-to-login a:hover {
            color: #059669;
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 0 !important;
                margin: 0 !important;
                align-items: center !important;
                justify-content: center !important;
                min-height: 100vh;
                background: #ffffff !important;
            }
            
            .reset-container {
                max-width: 100vw;
                width: 100vw;
                margin: 0 auto;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
                border: none;
                padding: 40px 30px;
            }
            
            .brand-logo img {
                height: 70px;
            }
            
            .reset-header h2 {
                font-size: 24px;
            }
            
            .reset-header p {
                font-size: 13px;
            }
        }
        
        @media (max-width: 480px) {
            .reset-container {
                padding: 30px 20px;
            }
            
            .brand-logo img {
                height: 60px;
            }
            
            .reset-header h2 {
                font-size: 22px;
            }
        }
    </style>
    
    <div class="col-md-12">
        <div class="reset-container">
            <div class="brand-logo">
                <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
            </div>
            
            <div class="reset-header">
                <h2>@lang('lang_v1.send_password_reset_link')</h2>
                <p>Masukkan email Anda untuk menerima link reset password</p>
            </div>
            
            @if (session('status') && is_string(session('status')))
                <div class="alert alert-info" role="alert">{{ session('status') }}</div>
            @endif
            
            <form method="POST" action="{{ route('password.email') }}">
                {{ csrf_field() }}
                
                <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }}">
                    <label for="email">@lang('Email')</label>
                    <input 
                        id="email" 
                        type="email" 
                        class="custom-input" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        placeholder="@lang('lang_v1.email_address')">
                    @if ($errors->has('email'))
                        <span class="help-block">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                    @endif
                </div>
                
                <button type="submit" class="reset-btn">
                    @lang('lang_v1.send_password_reset_link')
                </button>
            </form>
            
            <div class="back-to-login">
                <a href="{{ route('login') }}">← Kembali ke halaman login</a>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.change_lang').click(function() {
                window.location = "{{ route('password.request') }}?lang=" + $(this).attr('value');
            });
        })
    </script>
@endsection
