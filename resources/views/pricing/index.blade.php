<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pake Sistem - Sistem POS Modern untuk Bisnis Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%); }
        .gradient-bg-light { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 50%, #6ee7b7 100%); }
        .gradient-text { background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .gradient-button { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .gradient-button:hover { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
        .hero-pattern {
            background-color: #10b981;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.25);
        }
        .pricing-card {
            transition: all 0.3s ease;
        }
        .pricing-card.popular {
            border-color: #10b981;
            box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.25);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="flex items-center">
                        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo" style="height: 60px; width: auto; object-fit: contain;">
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="#features" class="text-gray-700 hover:text-emerald-600 font-medium transition">Fitur</a>
                    <a href="#pricing" class="text-gray-700 hover:text-emerald-600 font-medium transition">Harga</a>
                    @auth
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-emerald-600 font-medium transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition">Login</a>
                        <a href="{{ route('business.getRegister') }}" class="gradient-button text-white px-6 py-2.5 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-105">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg hero-pattern text-white py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-emerald-700/20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-8">
                    <i class="fas fa-rocket mr-2"></i>
                    Solusi POS #1 untuk UMKM Indonesia
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                    Kelola Bisnis<br>
                    <span class="text-emerald-200">Lebih Mudah</span>
                </h1>
                <p class="text-xl md:text-2xl mb-10 text-emerald-100 max-w-3xl mx-auto">
                    Sistem Point of Sale modern yang membantu bisnis Anda berkembang lebih cepat dengan fitur lengkap dan harga terjangkau
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="#pricing" class="bg-white text-emerald-600 px-8 py-4 rounded-xl font-bold text-lg hover:shadow-2xl transition transform hover:scale-105 inline-flex items-center justify-center">
                        <i class="fas fa-play-circle mr-2"></i>
                        Mulai Sekarang
                    </a>
                    <a href="#features" class="bg-emerald-600/30 backdrop-blur-sm border-2 border-white/50 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-emerald-600 transition inline-flex items-center justify-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
        <!-- Decorative elements -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f9fafb"/>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Fitur Unggulan</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">Semua yang Anda Butuhkan</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Platform lengkap untuk mengelola bisnis Anda dari mana saja</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-cash-register text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">POS Modern</h3>
                    <p class="text-gray-600 leading-relaxed">Sistem kasir yang cepat dan mudah digunakan dengan interface yang intuitif dan responsif</p>
                </div>
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Laporan Real-time</h3>
                    <p class="text-gray-600 leading-relaxed">Pantau penjualan, stok, dan keuntungan secara real-time dari dashboard yang informatif</p>
                </div>
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-credit-card text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Payment Gateway</h3>
                    <p class="text-gray-600 leading-relaxed">Integrasi dengan berbagai payment gateway untuk kemudahan pembayaran pelanggan</p>
                </div>
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-boxes text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Manajemen Stok</h3>
                    <p class="text-gray-600 leading-relaxed">Kelola inventori dengan mudah, termasuk notifikasi alert stok rendah otomatis</p>
                </div>
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-users text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Multi User</h3>
                    <p class="text-gray-600 leading-relaxed">Kelola tim dengan role dan permission yang fleksibel sesuai kebutuhan bisnis</p>
                </div>
                <div class="feature-card bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-3xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Responsive Design</h3>
                    <p class="text-gray-600 leading-relaxed">Akses dari desktop, tablet, atau smartphone dengan tampilan optimal di semua perangkat</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Harga</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">Pilih Paket Terbaik</h2>
                <p class="text-xl text-gray-600">Mulai dari Rp 399.000/bulan, tanpa biaya tersembunyi</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($plans as $key => $plan)
                <div class="pricing-card bg-white rounded-3xl p-8 border-2 {{ $key === 'professional' ? 'popular border-emerald-500 transform scale-105 ring-4 ring-emerald-100' : 'border-gray-200' }} hover:shadow-2xl transition">
                    @if($key === 'professional')
                    <div class="gradient-button text-white text-center py-2 px-4 rounded-full text-sm font-bold mb-6 inline-flex items-center">
                        <i class="fas fa-star mr-2"></i> POPULER
                    </div>
                    @else
                    <div class="mb-8"></div>
                    @endif
                    <div class="text-center mb-8">
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">{{ $plan['name'] }}</h3>
                        <div class="mb-6">
                            <span class="text-3xl font-bold text-gray-900">Rp {{ number_format($plan['price'], 0, ',', '.') }}</span>
                            <span class="text-gray-600 text-base">/bulan</span>
                        </div>
                    </div>

                    <ul class="space-y-4 mb-8">
                        @foreach($plan['features'] as $feature)
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-emerald-500 text-xl mr-3 mt-0.5"></i>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>

                    @auth
                        <form action="{{ route('subscription.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan" value="{{ $key }}">
                            <input type="hidden" name="business_id" value="{{ session('user.business_id') }}">
                            <button type="submit" class="w-full {{ $key === 'professional' ? 'gradient-button' : 'bg-gray-900' }} text-white py-4 px-6 rounded-xl font-bold text-lg hover:shadow-lg transition transform hover:scale-105">
                                Pilih Paket
                            </button>
                        </form>
                    @else
                        <a href="{{ route('business.getRegister') }}" class="block w-full {{ $key === 'professional' ? 'gradient-button' : 'bg-gray-900' }} text-white py-4 px-6 rounded-xl font-bold text-lg hover:shadow-lg transition transform hover:scale-105 text-center">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 gradient-bg text-white relative overflow-hidden">
        <div class="absolute inset-0 hero-pattern opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Siap Memulai?</h2>
            <p class="text-xl mb-10 text-emerald-100 max-w-2xl mx-auto">Bergabung dengan ribuan bisnis yang sudah menggunakan Pake Sistem untuk mengelola bisnis mereka</p>
            @auth
                <a href="#pricing" class="bg-white text-emerald-600 px-10 py-5 rounded-xl font-bold text-lg hover:shadow-2xl transition transform hover:scale-105 inline-flex items-center">
                    <i class="fas fa-rocket mr-2"></i> Pilih Paket
                </a>
            @else
                <a href="{{ route('business.getRegister') }}" class="bg-white text-emerald-600 px-10 py-5 rounded-xl font-bold text-lg hover:shadow-2xl transition transform hover:scale-105 inline-flex items-center">
                    <i class="fas fa-rocket mr-2"></i> Daftar Gratis Sekarang
                </a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h4 class="font-bold mb-4 text-white">Pake Sistem</h4>
                    <p class="text-gray-400">Sistem POS modern untuk bisnis Anda</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Produk</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#features" class="hover:text-emerald-400 transition">Fitur</a></li>
                        <li><a href="#pricing" class="hover:text-emerald-400 transition">Harga</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-emerald-400 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:bg-emerald-600 hover:text-white transition"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:bg-emerald-600 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:bg-emerald-600 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Pake Sistem. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
