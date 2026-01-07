@extends('landing.layout')

@section('title', 'POS System - Sistem Kasir Modern untuk Kembangkan Usaha')

@section('styles')
<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 6rem 2rem 4rem;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
    }

    .hero-content {
        max-width: 900px;
        position: relative;
        z-index: 1;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
        animation: fadeInUp 0.8s ease;
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 2.5rem;
        opacity: 0.95;
        animation: fadeInUp 1s ease;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeInUp 1.2s ease;
    }

    .btn-hero {
        background: white;
        color: #059669;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-block;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .btn-hero-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-hero-secondary:hover {
        background: white;
        color: #059669;
    }

    /* Features Grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .feature-card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #e5e7eb;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        color: white;
        font-size: 1.5rem;
    }

    /* Stats Section */
    .stats-section {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 5rem 2rem;
    }

    .stats-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 3rem;
        margin-top: 3rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1.1rem;
        color: #6b7280;
        font-weight: 500;
    }

    /* Business Types */
    .business-types {
        background: white;
        padding: 5rem 2rem;
    }

    .business-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .business-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 2rem;
        border-radius: 16px;
        text-align: center;
        transition: transform 0.3s;
        border: 2px solid transparent;
    }

    .business-card:hover {
        transform: translateY(-5px);
        border-color: #10b981;
    }

    .business-card i {
        font-size: 3rem;
        color: #10b981;
        margin-bottom: 1rem;
    }

    .business-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }
        .hero p {
            font-size: 1.1rem;
        }
        .features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Software dan Sistem Aplikasi Kasir Terbaik</h1>
        <p>Satu Aplikasi POS untuk Semua Kebutuhan Bisnis. Kelola penjualan, stok, dan operasional usaha Anda dengan mudah.</p>
        <div class="hero-buttons">
            <a href="{{ route('business.getRegister') }}" class="btn-hero">Jadwalkan Demo</a>
            <a href="{{ route('contact') }}" class="btn-hero-secondary">Hubungi Kami</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section" id="features">
    <h2 class="section-title">Pemberdayaan Bisnis</h2>
    <p class="section-subtitle">Sistem kasir online yang memudahkan penjualan dan proses operasional usaha Anda.</p>
    
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Manajemen Pesanan</h3>
            <p>Kelola transaksi dengan mudah menggunakan tampilan kasir yang intuitif serta integrasi dengan berbagai platform.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Pembayaran Digital</h3>
            <p>Berikan pelanggan berbagai pilihan pembayaran digital. Aman, cepat, dan banyak promosi.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-table"></i>
            </div>
            <h3>Manajemen Meja</h3>
            <p>Rencana denah ciptakan suasana terbaik yang pelanggan Anda butuhkan.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <h3>Electronic Receipt</h3>
            <p>Saatnya jadi generasi paperless untuk seluruh nota. Tidak perlu print nota, cukup kirimkan lewat SMS atau email.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Laporan Penjualan</h3>
            <p>Laporan penjualan harian, transaksi, dan sif karyawan lebih mudah dicerna.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <h3>Manajemen Stok</h3>
            <p>Pertahankan inventaris yang sehat, database pemasok, dan ketersediaan stok untuk menjaga bisnis Anda tetap teratur.</p>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-container">
        <h2 class="section-title" style="color: #059669;">Investasi terbaik bisnis dimulai dari POS yang andal.</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">10+</div>
                <div class="stat-label">Tahun</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">200+</div>
                <div class="stat-label">Area</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">45K+</div>
                <div class="stat-label">Pebisnis</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">21.6T+</div>
                <div class="stat-label">Total Transaksi</div>
            </div>
        </div>
    </div>
</section>

<!-- Business Types Section -->
<section class="business-types">
    <h2 class="section-title">Melayani semua jenis usaha</h2>
    <div class="business-grid">
        <div class="business-card">
            <i class="fas fa-utensils"></i>
            <h3>Restoran</h3>
        </div>
        <div class="business-card">
            <i class="fas fa-hamburger"></i>
            <h3>Restoran Cepat Saji</h3>
        </div>
        <div class="business-card">
            <i class="fas fa-coffee"></i>
            <h3>Kedai Kopi</h3>
        </div>
        <div class="business-card">
            <i class="fas fa-store"></i>
            <h3>Retail</h3>
        </div>
        <div class="business-card">
            <i class="fas fa-cut"></i>
            <h3>Barbershop & Salon</h3>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section testimonials" id="testimonials">
    <h2 class="section-title">Dipercaya lebih dari 45.000 pebisnis di seluruh Indonesia</h2>
    
    <div class="testimonial-grid">
        <div class="testimonial-card">
            <p class="testimonial-text">"Pengecekan stok diseluruh outlet kini jadi lebih cepat. Kami juga bisa langsung melihat laporan penjualan, apakah omzet meningkat atau tidak, merek atau tipe apa yang paling best-seller. Itu adalah fitur yang bagus buat saya."</p>
            <div class="testimonial-author">
                <div class="author-avatar">A</div>
                <div class="author-info">
                    <h5>Agus</h5>
                    <p>Owner of Juragan Helm</p>
                </div>
            </div>
        </div>
        
        <div class="testimonial-card">
            <p class="testimonial-text">"Data yang dihadirkan sangat lengkap, sehingga kami bisa membuat strategi bisnis dari data tersebut. Pelayanannya pun sangat profesional dan responsif."</p>
            <div class="testimonial-author">
                <div class="author-avatar">R</div>
                <div class="author-info">
                    <h5>Rico</h5>
                    <p>Managing director and Co-Founder</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Siap memulai usaha? Kembangkan usaha anda sekarang!</h2>
        <p>Daftar sekarang dan dapatkan akses ke semua fitur premium</p>
        <a href="{{ route('business.getRegister') }}" class="btn-cta">Ajukan Demo</a>
    </div>
</section>
@endsection

