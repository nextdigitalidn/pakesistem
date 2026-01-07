@extends('layouts.app')
@section('title', __('superadmin::lang.superadmin') . ' | ' . __('superadmin::lang.subscription'))

@section('content')
<style>
    .subscription-page {
        background: #f8f9fa;
        padding: 20px 0;
    }
    
    .subscription-header {
        background: #dc3545;
        color: white;
        padding: 20px 25px;
        border-radius: 8px;
        margin-bottom: 25px;
    }
    
    .subscription-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
    }
    
    .subscription-header p {
        margin: 6px 0 0 0;
        opacity: 0.9;
        font-size: 12px;
    }
    
    .active-subscription-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }
    
    .active-subscription-card h3 {
        color: #dc3545;
        margin: 0 0 12px 0;
        font-size: 16px;
        font-weight: 600;
    }
    
    .subscription-info-card {
        background: #fff;
        border-radius: 6px;
        padding: 12px;
        border: 1px solid #dc3545;
    }
    
    .subscription-info-card .package-name {
        font-size: 16px;
        font-weight: 600;
        color: #dc3545;
        margin-bottom: 8px;
    }
    
    .subscription-info-card .status-badge {
        display: inline-block;
        background: #28a745;
        color: white;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        margin-bottom: 10px;
    }
    
    .subscription-info-card .date-info {
        margin-bottom: 10px;
    }
    
    .subscription-info-card .date-item {
        font-size: 12px;
        color: #495057;
        margin-bottom: 4px;
    }
    
    .subscription-info-card .days-left {
        background: #dc3545;
        color: white;
        padding: 8px;
        border-radius: 6px;
        text-align: center;
        font-size: 12px;
        font-weight: 600;
        margin-top: 10px;
    }
    
    .packages-section {
        background: white;
        border-radius: 8px;
        padding: 20px;
        border: 1px solid #dee2e6;
    }
    
    .packages-section h3 {
        color: #dc3545;
        margin: 0 0 15px 0;
        font-size: 18px;
        font-weight: 600;
    }
    
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .package-item {
        display: flex;
    }
    
    .package-card {
        background: white;
        border-radius: 6px;
        padding: 15px;
        border: 1px solid #dee2e6;
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .package-card:hover {
        border-color: #dc3545;
    }
    
    .package-card .package-header {
        text-align: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .package-card .package-name {
        font-size: 16px;
        font-weight: 600;
        color: #dc3545;
        margin: 0;
    }
    
    .package-card .package-features {
        list-style: none;
        padding: 0;
        margin: 0 0 15px 0;
    }
    
    .package-card .package-features li {
        padding: 4px 0;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #495057;
        font-size: 12px;
    }
    
    .package-card .package-features li i {
        color: #28a745;
        width: 14px;
        font-size: 11px;
    }
    
    .package-card .package-price {
        text-align: center;
        margin-bottom: 12px;
    }
    
    .package-card .package-price .price {
        font-size: 20px;
        font-weight: 600;
        color: #dc3545;
    }
    
    .package-card .package-price .period {
        font-size: 11px;
        color: #6c757d;
    }
    
    .package-card .package-button {
        width: 100%;
        padding: 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .package-card .package-button.btn-success {
        background: #dc3545;
        color: white;
    }
    
    .package-card .package-button.btn-success:hover {
        background: #c82333;
    }
    
    .package-card .package-button.btn-default {
        background: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
    }
    
    .package-card .downgrade-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 4px;
        padding: 8px;
        margin-top: 10px;
        font-size: 11px;
        color: #856404;
    }
    
    .package-card .downgrade-warning i {
        margin-right: 4px;
    }
    
    .no-subscription {
        text-align: center;
        padding: 25px;
        color: #6c757d;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .subscription-page {
            padding: 10px;
        }
        
        .subscription-header {
            padding: 12px;
        }
        
        .subscription-header h2 {
            font-size: 18px;
        }
        
        .subscription-header p {
            font-size: 11px;
        }
        
        .active-subscription-card {
            padding: 12px;
        }
        
        .active-subscription-card h3 {
            font-size: 14px;
        }
        
        .packages-section {
            padding: 12px;
        }
        
        .packages-section h3 {
            font-size: 16px;
        }
        
        .packages-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .package-card {
            padding: 12px;
        }
        
        .package-card .package-name {
            font-size: 14px;
        }
        
        .package-card .package-price .price {
            font-size: 18px;
        }
    }
    
    @media (min-width: 768px) and (max-width: 991px) {
        .packages-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (min-width: 992px) {
        .packages-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>

<div class="subscription-page">
    <div class="container-fluid">
        @include('superadmin::layouts.partials.currency')
        @php
            $currency = \App\System::getCurrency();
            $currency_symbol = $currency ? $currency->symbol : 'Rp';
        @endphp
        
        <div class="subscription-header">
            <h2>Paket Berlangganan</h2>
            <p>Pilih paket yang sesuai dengan kebutuhan bisnis Anda</p>
        </div>

        @php
            $business_id = request()->session()->get('user.business_id');
            $active_subscription = \Modules\Superadmin\Entities\Subscription::where('business_id', $business_id)
                ->where('status', 'approved')
                ->whereDate('end_date', '>=', \Carbon\Carbon::today())
                ->latest()
                ->first();
            
            $days_left = 0;
            if ($active_subscription) {
                $days_left = \Carbon\Carbon::today()->diffInDays($active_subscription->end_date, false);
                if ($days_left < 0) {
                    $days_left = 0;
                }
            }
        @endphp

        @if(!empty($active_subscription))
            <div class="active-subscription-card">
                <h3>Berlangganan Aktif</h3>
                <div class="subscription-info-card">
                    <div class="package-name">{{$active_subscription->package_details['name'] ?? 'N/A'}}</div>
                    <span class="status-badge">Aktif</span>
                    
                    <div class="date-info">
                        <div class="date-item">{{@format_date($active_subscription->start_date)}}</div>
                        <div class="date-item">{{@format_date($active_subscription->end_date)}}</div>
                    </div>
                    
                    @if($days_left > 0)
                        <div class="days-left">Tersisa {{ $days_left }} hari</div>
                    @elseif($days_left == 0)
                        <div class="days-left" style="background: #ffc107;">Berakhir hari ini</div>
                    @endif
                </div>
            </div>
        @else
            <div class="active-subscription-card">
                <div class="no-subscription">
                    <p>@lang('superadmin::lang.no_active_subscription')</p>
                </div>
            </div>
        @endif

        <div class="packages-section">
            <h3>Pilih Paket</h3>
            @include('superadmin::subscription.partials.packages')
        </div>
    </div>
</div>

@endsection

@section('javascript')
@endsection
