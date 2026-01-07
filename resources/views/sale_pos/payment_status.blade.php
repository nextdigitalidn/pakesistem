@php $no_header = true; @endphp
@extends('layouts.auth')
@section('title', $status == 'pending' ? 'Menunggu Pembayaran' : 'Pembayaran Gagal')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="box box-{{ $status == 'pending' ? 'warning' : 'danger' }}" style="margin-top: 50px; text-align: center; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="box-body">
                    @if($status == 'pending')
                        <i class="fas fa-clock text-warning" style="font-size: 80px; color: #f39c12; margin-bottom: 20px;"></i>
                        <h2 class="text-warning" style="font-weight: bold; margin-bottom: 10px;">Menunggu Pembayaran</h2>
                        <p class="lead" style="color: #555;">{{ $msg ?? 'Transaksi Anda sedang diproses. Silakan selesaikan pembayaran.' }}</p>
                    @else
                        <i class="fas fa-times-circle text-danger" style="font-size: 80px; color: #dd4b39; margin-bottom: 20px;"></i>
                        <h2 class="text-danger" style="font-weight: bold; margin-bottom: 10px;">Pembayaran Gagal</h2>
                        <p class="lead" style="color: #555;">{{ $msg ?? 'Maaf, pembayaran Anda gagal atau dibatalkan.' }}</p>
                    @endif
                    
                    @if(isset($transaction_details) || isset($transaction) || isset($ref_no))
                    <div style="margin: 30px 0; text-align: left; background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #e9ecef;">
                        <h4 style="margin-bottom: 20px; color: #333; border-bottom: 2px solid #ddd; padding-bottom: 10px;">Detail Transaksi</h4>
                        
                        @if(isset($transaction_details['order_number']) || isset($ref_no))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Nomor Order:</strong> 
                            <span class="pull-right" style="font-family: monospace; color: #007bff; font-weight: bold;">
                                {{ $transaction_details['order_number'] ?? $ref_no ?? 'N/A' }}
                            </span>
                        </p>
                        @endif
                        
                        @if(isset($transaction_details['ref_no']))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Ref No:</strong> 
                            <span class="pull-right" style="font-family: monospace; color: #666;">
                                {{ $transaction_details['ref_no'] }}
                            </span>
                        </p>
                        @endif
                        
                        @if(isset($transaction))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>No. Invoice:</strong> 
                            <span class="pull-right">{{ $transaction->invoice_no }}</span>
                        </p>
                        @endif
                        
                        @if(isset($transaction_details['subscription_id']))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>ID Subscription:</strong> 
                            <span class="pull-right">#{{ $transaction_details['subscription_id'] }}</span>
                        </p>
                        @endif
                        
                        @if(isset($transaction_details['package_name']))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Paket:</strong> 
                            <span class="pull-right">{{ $transaction_details['package_name'] }}</span>
                        </p>
                        @endif
                        
                        @if(isset($transaction_details['payment_method']))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Metode Pembayaran:</strong> 
                            <span class="pull-right">{{ $transaction_details['payment_method'] }}</span>
                        </p>
                        @endif
                        
                        @if(isset($transaction_details['status_code']))
                        <p style="margin-bottom: 10px; font-size: 16px;">
                            <strong>Status Code:</strong> 
                            <span class="pull-right">
                                <span class="label label-{{ $transaction_details['status_code'] == '1' ? 'success' : ($transaction_details['status_code'] == '6' ? 'warning' : 'danger') }}">
                                    {{ $transaction_details['status_code'] }}
                                </span>
                            </span>
                        </p>
                        @endif
                        
                        <p style="margin-bottom: 10px; font-size: 16px; border-top: 1px dashed #ddd; padding-top: 10px; border-bottom: 1px dashed #ddd; padding-bottom: 10px;">
                            <strong>Total Bayar:</strong> 
                            <span class="pull-right" style="font-weight: bold; font-size: 18px; color: #28a745;">
                                @if(isset($transaction_details['amount']))
                                    Rp {{ number_format($transaction_details['amount'], 0, ',', '.') }}
                                @elseif(isset($transaction))
                                    Rp {{ number_format($transaction->final_total, 0, ',', '.') }}
                                @elseif(isset($amount))
                                    Rp {{ number_format($amount, 0, ',', '.') }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </p>
                        
                        @if(isset($transaction_details['created_at']))
                        <p style="margin-bottom: 0; font-size: 14px; color: #666;">
                            <strong>Waktu Transaksi:</strong> 
                            <span class="pull-right">{{ $transaction_details['created_at'] }}</span>
                        </p>
                        @endif
                    </div>
                    @endif

                    <div class="text-center" style="margin-top: 30px;">
                        @if(isset($is_subscription) && $is_subscription)
                            <a href="{{ url('/subscription') }}" class="btn btn-primary btn-lg btn-block" style="margin-bottom: 15px; border-radius: 50px;">
                                <i class="fas fa-list"></i> &nbsp; Lihat Langganan Saya
                            </a>
                        @else
                            <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="btn btn-primary btn-lg btn-block" style="margin-bottom: 15px; border-radius: 50px;">
                                <i class="fas fa-cash-register"></i> &nbsp; Kembali ke POS
                            </a>
                        @endif
                        @if($status == 'failed' && isset($payment_link))
                            <a href="{{ $payment_link }}" class="btn btn-warning btn-lg btn-block" style="border-radius: 50px;">
                                <i class="fas fa-sync"></i> &nbsp; Coba Bayar Lagi
                            </a>
                        @elseif($status == 'failed' && isset($retry_url))
                            <a href="{{ $retry_url }}" class="btn btn-warning btn-lg btn-block" style="border-radius: 50px;">
                                <i class="fas fa-sync"></i> &nbsp; Coba Bayar Lagi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    body { background-color: #f0f2f5 !important; }
    .login-box, .register-box { display: none !important; }
</style>
@endsection

