@extends('layouts.auth2')
@section('title', __('lang_v1.register'))

@section('content')
<style>
    /* Override semua background untuk halaman register */
    body.register-page,
    body.register-page .container-fluid,
    body.register-page .right-col,
    body.register-page .register-container {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
    }
    
    .register-container {
        min-height: 100vh;
        background: #ffffff !important;
        padding: 0;
        width: 100%;
        margin: 0;
    }
    
    .register-body {
        padding: 60px 40px;
        max-width: 100%;
        width: 100%;
        background: #ffffff !important;
    }
    
    .register-title {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .register-title {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }
    
    .register-title img {
        height: 80px;
        width: auto;
        object-fit: contain;
    }
    
    .register-title h1 {
        display: none;
    }
    
    .register-title h2 {
        font-size: 16px;
        font-weight: 400;
        color: #6b7280;
        margin: 0;
    }
    
    @media (max-width: 768px) {
        .register-body {
            padding: 40px 20px;
        }
        
        .register-title h1 {
            font-size: 24px;
        }
        
        .register-title h2 {
            font-size: 14px;
        }
    }
</style>

<div class="register-container">
    <div class="register-body">
        <div class="register-title">
            <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
            <h2>@lang('business.register_and_get_started_in_minutes')</h2>
        </div>
        
        {!! Form::open([
            'url' => route('business.postRegister'),
            'method' => 'post',
            'id' => 'business_register_form',
            'files' => true,
        ]) !!}
        @include('business.partials.register_form', ['is_register' => true])
        {!! Form::hidden('package_id', $package_id) !!}
        {!! Form::close() !!}
    </div>
</div>
@stop

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            // Add class to body for specific styling
            $('body').addClass('register-page');
            
            $('.change_lang').click(function() {
                window.location = "{{ route('business.getRegister') }}?lang=" + $(this).attr('value');
            });
        })
    </script>
@endsection
