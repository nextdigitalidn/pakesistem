<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Subscription - Pake Sistem</title>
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
                <h2 class="text-3xl font-bold text-gray-900">Pembayaran Subscription</h2>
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
                            <p class="text-3xl font-bold text-red-600">Rp {{ number_format($subscription->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-red-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-calendar-alt text-red-600 mr-2"></i>
                            Berlaku hingga: <strong>{{ $subscription->end_date->format('d M Y') }}</strong>
                        </p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Metode Pembayaran</h3>
                    
                    <div class="space-y-4">
                        @if($ipay88_enabled)
                        <a href="{{ route('subscription.ipay88.payment', $subscription->id) }}" class="block p-6 border-2 border-gray-200 rounded-xl hover:border-red-500 hover:shadow-lg transition group">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition">
                                        <i class="fas fa-credit-card text-2xl text-red-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">iPay88</h4>
                                        <p class="text-sm text-gray-600">Kartu Kredit, Debit, E-Wallet</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400 group-hover:text-red-600 transition"></i>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('subscription.bank_transfer.payment', $subscription->id) }}" class="block p-6 border-2 border-gray-200 rounded-xl hover:border-red-500 hover:shadow-lg transition group">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition">
                                        <i class="fas fa-university text-2xl text-red-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Transfer Bank</h4>
                                        <p class="text-sm text-gray-600">Transfer Bank dengan Nominal Unik</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400 group-hover:text-red-600 transition"></i>
                            </div>
                        </a>

                        @if(!$ipay88_enabled)
                        <div class="p-6 bg-yellow-50 border-2 border-yellow-200 rounded-xl">
                            <p class="text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                iPay88 belum dikonfigurasi. Silakan konfigurasi iPay88 di Business Settings untuk menggunakan metode pembayaran tersebut.
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-red-600 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
