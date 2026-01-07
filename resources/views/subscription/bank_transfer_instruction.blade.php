<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran Bank Transfer - Pake Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <div class="text-center mb-8">
                <span class="text-2xl font-bold text-gray-900 mx-auto mb-4">Pake Sistem</span>
                <h2 class="text-3xl font-bold text-gray-900">Instruksi Pembayaran</h2>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="mb-8 p-6 bg-red-50 rounded-lg border-2 border-red-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Paket</p>
                            <p class="text-2xl font-bold text-gray-900">{{ ucfirst($subscription->plan) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600 mb-1">Total Pembayaran</p>
                            <p class="text-3xl font-bold text-red-600">Rp {{ number_format($subscription->unique_nominal, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">*Nominal unik untuk identifikasi</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-red-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-calendar-alt text-red-600 mr-2"></i>
                            Berlaku hingga: <strong>{{ $subscription->end_date->format('d M Y') }}</strong>
                        </p>
                        <p class="text-sm text-gray-600 mt-2">
                            <i class="fas fa-hashtag text-red-600 mr-2"></i>
                            Referensi: <strong>{{ $subscription->payment_reference }}</strong>
                        </p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Rekening</h3>
                    <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Nama Bank:</span>
                            <span class="font-bold text-gray-900">{{ $bank_name }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Nama Rekening:</span>
                            <span class="font-bold text-gray-900">{{ $bank_account_name }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Nomor Rekening:</span>
                            <span class="font-bold text-gray-900 text-xl">{{ $bank_account_number }}</span>
                        </div>
                    </div>
                </div>

                <div class="mb-6 p-6 bg-yellow-50 border-2 border-yellow-200 rounded-lg">
                    <h4 class="font-bold text-yellow-900 mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Penting!
                    </h4>
                    <ul class="text-sm text-yellow-800 space-y-2 list-disc list-inside">
                        <li>Pastikan transfer dengan nominal <strong>Rp {{ number_format($subscription->unique_nominal, 0, ',', '.') }}</strong> (nominal unik)</li>
                        <li>Jangan transfer dengan nominal yang berbeda</li>
                        <li>Simpan bukti transfer Anda</li>
                        <li>Setelah transfer, klik tombol konfirmasi di bawah untuk menghubungi kami via WhatsApp</li>
                    </ul>
                </div>

                <div class="flex space-x-4">
                    @if(!empty($whatsapp_number))
                    <a href="{{ route('subscription.bank_transfer.confirm_whatsapp', $subscription->id) }}" 
                       class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-xl transition text-center">
                        <i class="fab fa-whatsapp mr-2"></i>
                        Konfirmasi via WhatsApp
                    </a>
                    @else
                    <div class="flex-1 bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4 text-center">
                        <p class="text-yellow-800 text-sm">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Nomor WhatsApp belum dikonfigurasi. Silakan hubungi administrator.
                        </p>
                    </div>
                    @endif
                    <a href="{{ route('subscription.payment', $subscription->id) }}" 
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-xl transition text-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-500">
                        Jika Anda sudah melakukan transfer, silakan klik tombol "Konfirmasi via WhatsApp" untuk mempercepat proses verifikasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

