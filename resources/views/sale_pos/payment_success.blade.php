@php $no_header = true; @endphp
@extends('layouts.auth')
@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="box box-success" style="margin-top: 50px; text-align: center; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="box-body">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px; color: #28a745; margin-bottom: 20px;"></i>
                    <h2 class="text-success" style="font-weight: bold; margin-bottom: 10px;">Pembayaran Berhasil!</h2>
                    <p class="lead" style="color: #555;">Terima kasih, pembayaran Anda telah kami terima.</p>
                    
                    <div style="margin: 30px 0; text-align: left; background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #e9ecef;">
                        <p style="margin-bottom: 10px; font-size: 16px;"><strong>No. Invoice:</strong> <span class="pull-right">{{ $transaction->invoice_no }}</span></p>
                        @if(!empty($payment_transaction_id) || !empty($transaction->payment_transaction_id))
                            <p style="margin-bottom: 10px; font-size: 16px;">
                                <strong>Transaction ID:</strong> 
                                <span class="pull-right" style="font-family: monospace; color: #007bff; font-weight: bold;">
                                    {{ $payment_transaction_id ?? $transaction->payment_transaction_id }}
                                </span>
                            </p>
                        @endif
                        <p style="margin-bottom: 10px; font-size: 16px; border-bottom: 1px dashed #ddd; padding-bottom: 10px;">
                            <strong>Total Bayar:</strong> 
                            <span class="pull-right text-success" style="font-weight: bold; font-size: 18px;">
                                Rp {{ number_format($transaction->final_total, 0, ',', '.') }}
                            </span>
                        </p>
                        <p style="margin-bottom: 10px; font-size: 16px;"><strong>Metode Pembayaran:</strong> <span class="pull-right">{{ ucfirst($payment_method) }}</span></p>
                        <p style="margin-bottom: 0; font-size: 16px;"><strong>Waktu:</strong> <span class="pull-right">{{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</span></p>
                    </div>

                    <div class="text-center" style="margin-top: 30px;">
                        @if(isset($is_subscription) && $is_subscription)
                            <a href="{{ url('/subscription') }}" class="btn btn-primary btn-lg btn-block" style="margin-bottom: 15px; border-radius: 50px;">
                                <i class="fas fa-check-circle"></i> &nbsp; Lihat Langganan Saya
                            </a>
                        @else
                            <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="btn btn-primary btn-lg btn-block" style="margin-bottom: 15px; border-radius: 50px;">
                                <i class="fas fa-cash-register"></i> &nbsp; Kembali ke POS
                            </a>
                        @endif
                        @if(!empty($transaction->invoice_token))
                            <a href="{{ route('show_invoice', ['token' => $transaction->invoice_token]) }}" class="btn btn-default btn-lg btn-block" style="border-radius: 50px;">
                                <i class="fas fa-file-invoice"></i> &nbsp; Lihat Invoice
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
    .login-box, .register-box { display: none !important; } /* Hide default auth box if any */
</style>
@endsection

