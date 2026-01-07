@extends('layouts.app')
@section('title', 'Konfirmasi Transfer Manual')

@section('css')
<style>
	.confirmation-box {
		background: #fff;
		border-radius: 12px;
		box-shadow: 0 4px 20px rgba(0,0,0,0.1);
		padding: 30px;
		margin-bottom: 20px;
	}
	
	.transaction-id {
		background: linear-gradient(135deg, #8e0000 0%, #a30000 100%);
		color: #fff;
		padding: 20px;
		border-radius: 8px;
		text-align: center;
		margin-bottom: 30px;
	}
	
	.transaction-id h3 {
		margin: 0 0 10px 0;
		font-size: 18px;
		font-weight: 600;
	}
	
	.transaction-id-code {
		font-size: 24px;
		font-weight: 700;
		letter-spacing: 2px;
		font-family: 'Courier New', monospace;
	}
	
	.amount-box {
		background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
		border: 2px solid #8e0000;
		border-radius: 12px;
		padding: 25px;
		text-align: center;
		margin: 25px 0;
	}
	
	.amount-label {
		font-size: 14px;
		color: #666;
		margin-bottom: 10px;
		text-transform: uppercase;
		letter-spacing: 1px;
	}
	
	.amount-value {
		font-size: 42px;
		font-weight: 800;
		color: #8e0000;
		margin: 0;
	}
	
	.instruction-box {
		background: #fff3cd;
		border-left: 4px solid #ffc107;
		padding: 20px;
		border-radius: 8px;
		margin: 20px 0;
	}
	
	.instruction-box h4 {
		margin: 0 0 15px 0;
		color: #856404;
		font-weight: 600;
	}
	
	.instruction-box ol {
		margin: 0;
		padding-left: 20px;
	}
	
	.instruction-box li {
		margin-bottom: 10px;
		color: #856404;
		line-height: 1.6;
	}
	
	.bank-details {
		background: #f8f9fa;
		border-radius: 8px;
		padding: 20px;
		margin: 20px 0;
	}
	
	.bank-details h4 {
		margin: 0 0 15px 0;
		color: #333;
		font-weight: 600;
	}
	
	.bank-details p {
		margin: 5px 0;
		color: #555;
		white-space: pre-line;
	}
	
	.info-box {
		background: #e7f3ff;
		border-left: 4px solid #2196F3;
		padding: 15px;
		border-radius: 8px;
		margin: 20px 0;
	}
	
	.info-box p {
		margin: 0;
		color: #0c5460;
	}
	
	.confirm-btn {
		background: linear-gradient(135deg, #8e0000 0%, #a30000 100%);
		color: #fff;
		padding: 15px 40px;
		border-radius: 8px;
		font-size: 18px;
		font-weight: 700;
		border: none;
		width: 100%;
		transition: all 0.3s ease;
		box-shadow: 0 4px 15px rgba(142, 0, 0, 0.3);
	}
	
	.confirm-btn:hover {
		background: linear-gradient(135deg, #a30000 0%, #8e0000 100%);
		transform: translateY(-2px);
		box-shadow: 0 6px 20px rgba(142, 0, 0, 0.4);
	}
	
	.detail-table {
		width: 100%;
	}
	
	.detail-table th {
		width: 40%;
		padding: 12px;
		background: #f8f9fa;
		border: 1px solid #dee2e6;
		text-align: left;
		font-weight: 600;
	}
	
	.detail-table td {
		padding: 12px;
		border: 1px solid #dee2e6;
	}
	
	@media (max-width: 767px) {
		.confirmation-box {
			padding: 20px;
		}
		
		.transaction-id-code {
			font-size: 18px;
		}
		
		.amount-value {
			font-size: 32px;
		}
		
		.confirm-btn {
			padding: 12px 30px;
			font-size: 16px;
		}
	}
</style>
@endsection

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Konfirmasi Transfer Manual <small>Lengkapi pembayaran Anda</small></h1>
</section>

<!-- Main content -->
<section class="content">
	@include('superadmin::layouts.partials.currency')

	<div class="row">
		<div class="col-md-8 col-md-offset-2">
			<div class="confirmation-box">
				<!-- Transaction ID -->
				<div class="transaction-id">
					<h3><i class="fa fa-receipt"></i> ID Transaksi</h3>
					<div class="transaction-id-code">{{$payment_transaction_id}}</div>
					<p style="margin: 10px 0 0 0; font-size: 12px; opacity: 0.9;">Simpan ID ini untuk memudahkan pencarian transaksi</p>
				</div>

				<!-- Payment Details -->
				<h3 style="margin-top: 0;"><i class="fa fa-info-circle"></i> Detail Pembayaran</h3>
				<table class="detail-table">
					<tr>
						<th>Modul</th>
						<td><strong>{{$module_price->module_display_name}}</strong></td>
					</tr>
					<tr>
						<th>Harga Normal</th>
						<td>
							<span class="display_currency" data-currency_symbol="true">
								{{$module_price->price}}
							</span>
						</td>
					</tr>
					<tr>
						<th>Tipe Pembayaran</th>
						<td>
							@if($module_price->is_one_time)
								<span class="label bg-info">Sekali Bayar</span>
							@else
								<span class="label bg-primary">Berlangganan</span>
							@endif
						</td>
					</tr>
				</table>

				<!-- Unique Amount -->
				<div class="amount-box">
					<div class="amount-label">Jumlah yang harus ditransfer</div>
					<div class="amount-value">
						<span class="display_currency" data-currency_symbol="true">
							{{$unique_amount}}
						</span>
					</div>
					<p style="margin: 10px 0 0 0; font-size: 12px; color: #666;">
						<i class="fa fa-info-circle"></i> Nominal unik untuk memudahkan verifikasi pembayaran
					</p>
				</div>

				<!-- Bank Details -->
				@if(!empty($offline_payment_details))
				<div class="bank-details">
					<h4><i class="fa fa-university"></i> Rekening Tujuan</h4>
					<p>{!! nl2br(e($offline_payment_details)) !!}</p>
				</div>
				@endif

				<!-- Instructions -->
				<div class="instruction-box">
					<h4><i class="fa fa-list-ol"></i> Instruksi Pembayaran</h4>
					<ol>
						<li>Transfer sesuai dengan <strong>jumlah unik</strong> yang tertera di atas</li>
						<li>Transfer ke rekening yang tertera di bagian "Rekening Tujuan"</li>
						<li>Pastikan ID Transaksi (<strong>{{$payment_transaction_id}}</strong>) tercantum dalam keterangan transfer</li>
						<li>Setelah transfer, klik tombol "Konfirmasi Pembayaran" di bawah</li>
						<li>Admin akan memverifikasi pembayaran Anda dan mengaktifkan modul</li>
					</ol>
				</div>

				<!-- Info Box -->
				<div class="info-box">
					<p>
						<i class="fa fa-clock"></i> <strong>Catatan:</strong> Proses verifikasi pembayaran biasanya memakan waktu 1-2 hari kerja. 
						Anda akan mendapat notifikasi setelah pembayaran diverifikasi.
					</p>
				</div>

				<!-- Confirm Button -->
				{!! Form::open(['url' => route('module-subscription.offline-confirm-submit', [$module_subscription->id]), 'method' => 'post', 'id' => 'confirm_form']) !!}
					<button type="submit" class="confirm-btn">
						<i class="fa fa-check-circle"></i> Konfirmasi Pembayaran
					</button>
				{!! Form::close() !!}

				<div style="text-align: center; margin-top: 20px;">
					<a href="{{route('module-marketplace')}}" class="btn btn-default">
						<i class="fa fa-arrow-left"></i> Kembali ke Marketplace
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /.content -->
@endsection

@section('javascript')
<script>
	$(document).ready(function() {
		$('#confirm_form').on('submit', function(e) {
			e.preventDefault();
			
			swal({
				title: "Konfirmasi Pembayaran",
				text: "Apakah Anda sudah melakukan transfer sesuai dengan instruksi di atas?",
				icon: "warning",
				buttons: {
					cancel: {
						text: "Belum",
						value: false,
						visible: true,
						className: "btn-default"
					},
					confirm: {
						text: "Sudah Transfer",
						value: true,
						visible: true,
						className: "btn-primary"
					}
				},
				dangerMode: false
			}).then((confirmed) => {
				if (confirmed) {
					// Submit form
					$(this).off('submit').submit();
				}
			});
		});
	});
</script>
@endsection

