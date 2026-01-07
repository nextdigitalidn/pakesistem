@extends($layout)

@section('title', __('superadmin::lang.subscription'))

@section('content')

<!-- Main content -->
<section class="content">
    <div class="box box-success">
        <div class="box-header">
            <h3 class="box-title">Instruksi Pembayaran Bank Transfer</h3>
        </div>

        <div class="box-body">
            <div class="col-md-8">
                <h3>
                    {{$package->name}}

                    (<span class="display_currency" data-currency_symbol="true">{{$package->price}}</span>

                    <small>
                        / {{$package->interval_count}} {{ucfirst($package->interval)}}
                    </small>)
                </h3>

                <div class="alert alert-warning">
                    <h4><i class="icon fa fa-warning"></i> Total Pembayaran dengan Nominal Unik</h4>
                    <p style="font-size: 24px; font-weight: bold; color: #d9534f;">
                        Rp {{number_format($unique_nominal, 0, ',', '.')}}
                    </p>
                    <p><small>*Nominal unik untuk identifikasi pembayaran Anda</small></p>
                    <p><strong>Referensi: {{$payment_reference}}</strong></p>
                </div>

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="fa fa-university"></i> Informasi Rekening</h3>
                    </div>
                    <div class="panel-body">
                        <table class="table table-bordered">
                            <tr>
                                <td width="40%"><strong>Nama Bank:</strong></td>
                                <td>{{$bank_name}}</td>
                            </tr>
                            <tr>
                                <td><strong>Nama Rekening:</strong></td>
                                <td>{{$bank_account_name}}</td>
                            </tr>
                            <tr>
                                <td><strong>Nomor Rekening:</strong></td>
                                <td style="font-size: 18px; font-weight: bold;">{{$bank_account_number}}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="alert alert-danger">
                    <h4><i class="icon fa fa-exclamation-triangle"></i> Penting!</h4>
                    <ul>
                        <li>Pastikan transfer dengan nominal <strong>Rp {{number_format($unique_nominal, 0, ',', '.')}}</strong> (nominal unik)</li>
                        <li>Jangan transfer dengan nominal yang berbeda</li>
                        <li>Simpan bukti transfer Anda</li>
                        <li>Setelah transfer, klik tombol konfirmasi di bawah untuk menghubungi kami via WhatsApp</li>
                    </ul>
                </div>

                <div class="row">
                    @if(!empty($whatsapp_number))
                    <div class="col-md-6">
                        <a href="{{ action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'bankTransferConfirm'], [$package->id]) }}" 
                           class="btn btn-success btn-block btn-lg">
                            <i class="fab fa-whatsapp"></i> Konfirmasi via WhatsApp
                        </a>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <a href="{{ action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'pay'], [$package->id]) }}" 
                           class="btn btn-default btn-block btn-lg">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="alert alert-info" style="margin-top: 20px;">
                    <p><i class="fa fa-info-circle"></i> Jika Anda sudah melakukan transfer, silakan klik tombol "Konfirmasi via WhatsApp" untuk mempercepat proses verifikasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

