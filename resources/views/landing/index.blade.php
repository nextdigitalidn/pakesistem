@extends('landing.layout')

@section('title', 'PakeSISTEM - Sistem Kasir Modern untuk Kembangkan Usaha')

@section('styles')
<style>
    /* Prevent horizontal overflow */
    * {
        max-width: 100%;
    }
    
    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 8rem 2rem 6rem;
        position: relative;
        overflow: hidden;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 1;
    }
    
    /* Desktop: Hero lebih besar */
    @media (min-width: 969px) {
        .hero {
            min-height: 85vh;
            padding: 10rem 2rem 8rem;
        }
    }

    .hero-content {
        max-width: 900px;
        width: 100%;
        position: relative;
        z-index: 1;
        padding: 0 1rem;
        box-sizing: border-box;
    }

    .hero-logo {
        margin-bottom: 2.5rem;
    }

    .hero-logo img {
        height: 100px;
        width: auto;
        object-fit: contain;
    }
    
    /* Logo di hero - tanpa filter */
    .hero .hero-logo img {
        filter: none;
    }
    
    /* Desktop: Logo lebih besar */
    @media (min-width: 969px) {
        .hero-logo img {
            height: 120px;
        }
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }
    
    /* Desktop: Heading lebih besar */
    @media (min-width: 969px) {
        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.75rem;
        }
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 2.5rem;
        opacity: 0.95;
        animation: fadeInUp 1s ease;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    
    /* Desktop: Subheading lebih besar */
    @media (min-width: 969px) {
        .hero p {
            font-size: 1.4rem;
            margin-bottom: 3rem;
        }
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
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
        border: none;
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    /* Desktop: Button lebih besar */
    @media (min-width: 969px) {
        .btn-hero {
            padding: 1.125rem 3rem;
            font-size: 1.15rem;
        }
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
    
    /* Desktop: Button secondary lebih besar */
    @media (min-width: 969px) {
        .btn-hero-secondary {
            padding: 1.125rem 3rem;
            font-size: 1.15rem;
        }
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

    /* Benefits Section */
    .benefits-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        padding: 5rem 2rem;
        position: relative;
        overflow: hidden;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
    }

    .benefits-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
    }

    .benefits-container {
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
        padding: 0 1rem;
        box-sizing: border-box;
    }

    .benefits-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .benefits-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .benefits-subtitle {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.9);
        max-width: 700px;
        margin: 0 auto;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .benefit-card {
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .benefit-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .benefit-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 2rem;
    }

    .benefit-card h3 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }

    .benefit-card p {
        color: #6b7280;
        line-height: 1.7;
        font-size: 1rem;
        margin: 0;
    }

    .benefits-cta {
        text-align: center;
        margin-top: 3rem;
    }

    .btn-benefits-cta {
        display: inline-flex;
        align-items: center;
        background: white;
        color: #059669;
        padding: 1.2rem 3rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.2rem;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-benefits-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        color: #047857;
    }

    .benefits-note {
        margin-top: 1rem;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
    }

    /* Business Types */
    .business-types {
        background: white;
        padding: 5rem 2rem;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
    }

    .business-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .business-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 2.5rem 2rem;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s;
        border: 2px solid transparent;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .business-card:hover {
        transform: translateY(-8px);
        border-color: #10b981;
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.2);
    }

    .business-card i {
        font-size: 3.5rem;
        color: #10b981;
        margin-bottom: 1.5rem;
    }

    .business-card h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #1f2937;
    }

    .business-card p {
        color: #6b7280;
        line-height: 1.7;
        font-size: 0.95rem;
        margin: 0;
    }

    /* Simple fade in animation only */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    /* Simple scroll animation */
    .animate-on-scroll {
        opacity: 0;
        transition: opacity 0.6s ease-out;
    }
    
    .animate-on-scroll.animated {
        opacity: 1;
    }
    
    .fade-in-up,
    .fade-in-left,
    .fade-in-right,
    .scale-in {
        opacity: 0;
        transition: opacity 0.6s ease-out;
    }
    
    .fade-in-up.animated,
    .fade-in-left.animated,
    .fade-in-right.animated,
    .scale-in.animated {
        opacity: 1;
    }
    
    /* Smooth Scroll */
    html {
        scroll-behavior: smooth;
    }
    
    /* No parallax effects */
    .hero,
    .section,
    .benefits-section,
    .business-types {
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
    }
    
    /* Section base styles */
    .section {
        padding: 4rem 2rem;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
        overflow-x: hidden;
    }
    
    /* Ensure all containers don't overflow */
    .section > *,
    .benefits-container > *,
    .hero-content > * {
        max-width: 100%;
        box-sizing: border-box;
    }
    
    /* No animated background elements */
    
    /* Simple card hover effects */
    .feature-card,
    .benefit-card,
    .business-card,
    .testimonial-card {
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .feature-card:hover,
    .benefit-card:hover,
    .business-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.15);
    }
    
    .feature-icon,
    .benefit-icon {
        transition: transform 0.3s ease;
    }
    
    .feature-card:hover .feature-icon,
    .benefit-card:hover .benefit-icon {
        transform: scale(1.05);
    }
    
    /* Simple button hover effects */
    .btn-hero,
    .btn-hero-secondary,
    .btn-cta,
    .btn-benefits-cta {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .btn-hero:hover,
    .btn-cta:hover,
    .btn-benefits-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    
    /* No gradient animation */
    .benefits-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
    }
    
    /* No floating particles */
    .particles {
        display: none;
    }

    /* Testimonials */
    .testimonials {
        background: white;
    }

    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .testimonial-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 2rem;
        border-radius: 16px;
        border-left: 4px solid #10b981;
    }

    .testimonial-text {
        font-style: italic;
        color: #374151;
        margin-bottom: 1.5rem;
        line-height: 1.7;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .author-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .author-info h5 {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }

    .author-info p {
        font-size: 0.9rem;
        color: #6b7280;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 5rem 2rem;
        text-align: center;
        color: white;
        width: 100%;
        max-width: 100vw;
        box-sizing: border-box;
    }

    .cta-content {
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .cta-section p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }
    
    /* Mobile Responsive - CTA Section */
    @media (max-width: 768px) {
        .cta-section h2 {
            font-size: 1.75rem;
            line-height: 1.3;
        }
        .cta-section p {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 480px) {
        .cta-section h2 {
            font-size: 1.5rem;
            line-height: 1.3;
        }
        .cta-section p {
            font-size: 0.95rem;
        }
    }

    .btn-cta {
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

    .btn-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .hero {
            min-height: 70vh;
            padding: 4rem 1.5rem 3rem;
        }
        .hero-logo img {
            height: 70px;
        }
        .hero h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        .hero p {
            font-size: 1rem;
            margin-bottom: 2rem;
        }
        .hero-buttons {
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
        }
        .btn-hero,
        .btn-hero-secondary {
            width: 100%;
            padding: 0.875rem 2rem;
            font-size: 1rem;
        }
        .features-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .feature-card {
            padding: 1.5rem;
        }
        .business-types-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .business-type-card {
            padding: 1.5rem;
        }
        .benefits-section {
            padding: 3rem 1.5rem;
        }
        .benefits-header {
            margin-bottom: 2.5rem;
        }
        .benefits-title {
            font-size: 1.75rem;
        }
        .benefits-subtitle {
            font-size: 1rem;
        }
        .benefits-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .benefit-card {
            padding: 1.5rem;
        }
        .business-types {
            padding: 3rem 1.5rem;
        }
        .business-types-title {
            font-size: 1.75rem;
        }
        .business-types-subtitle {
            font-size: 1rem;
        }
        .business-types-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .business-type-card {
            padding: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .hero {
            min-height: 60vh;
            padding: 3rem 1rem 2rem;
        }
        .hero-logo img {
            height: 60px;
        }
        .hero h1 {
            font-size: 1.75rem;
        }
        .hero p {
            font-size: 0.95rem;
        }
        .btn-hero,
        .btn-hero-secondary {
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
        }
        .benefits-section {
            padding: 2.5rem 1rem;
        }
        .benefits-title {
            font-size: 1.5rem;
        }
        .benefits-subtitle {
            font-size: 0.95rem;
        }
        .business-types {
            padding: 2.5rem 1rem;
        }
        .business-types-title {
            font-size: 1.5rem;
        }
        .business-types-subtitle {
            font-size: 0.95rem;
        }
        .feature-card,
        .business-type-card,
        .benefit-card {
            padding: 1.25rem;
        }
        .feature-icon,
        .business-type-icon,
        .benefit-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
        .btn-benefits-cta {
            padding: 0.875rem 2rem;
            font-size: 1rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
        // Intersection Observer for Scroll Animations - Smooth
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });


    });

</script>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-logo">
            <img src="{{ asset('img/logo pakesistem-06.png') }}" alt="PakeSISTEM Logo">
        </div>
        <h1>Software dan Sistem Aplikasi Kasir Terbaik</h1>
        <p>Satu Aplikasi POS untuk Semua Kebutuhan Bisnis. Kelola penjualan, stok, dan operasional usaha Anda dengan mudah.</p>
        <div class="hero-buttons">
            <a href="{{ route('business.getRegister') }}" class="btn-hero">
                <span>Jadwalkan Demo</span>
            </a>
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

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="benefits-container">
        <div class="benefits-header">
            <h2 class="benefits-title">Tingkatkan Penjualan & Efisiensi Bisnis Anda Sekarang</h2>
            <p class="benefits-subtitle">Bergabung dengan ribuan pebisnis sukses yang sudah merasakan manfaat PakeSISTEM</p>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Naikkan Omzet Hingga 30%</h3>
                <p>Dengan laporan real-time dan analitik mendalam, optimalkan strategi penjualan dan tingkatkan pendapatan bisnis Anda</p>
            </div>
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Hemat Waktu 5 Jam/Hari</h3>
                <p>Otomasi proses manual seperti stok, laporan, dan transaksi. Fokus pada hal yang benar-benar penting untuk bisnis Anda</p>
            </div>
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3>Kurangi Biaya Operasional</h3>
                <p>Eliminasi kesalahan manual, kurangi waste, dan optimalkan inventori. Hemat hingga 20% dari biaya operasional bulanan</p>
            </div>
            <div class="benefit-card animate-on-scroll">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Kepuasan Pelanggan Meningkat</h3>
                <p>Proses checkout lebih cepat, layanan lebih baik, dan pengalaman pelanggan yang memuaskan meningkatkan loyalitas</p>
            </div>
        </div>
        <div class="benefits-cta animate-on-scroll fade-in-up">
            <a href="{{ route('business.getRegister') }}" class="btn-benefits-cta">
                <i class="fas fa-rocket mr-2"></i>
                <span>Mulai Gratis Sekarang</span>
            </a>
            <p class="benefits-note">Trial 3 hari gratis • Tanpa kartu kredit • Setup dalam 5 menit</p>
        </div>
    </div>
</section>

<!-- Business Types Section -->
<section class="business-types">
    <h2 class="section-title">Melayani Semua Jenis Usaha</h2>
    <p class="section-subtitle" style="max-width: 800px; margin: 0 auto 3rem;">Dari restoran hingga toko retail, dari kedai kopi hingga toko HP - PakeSISTEM siap membantu mengoptimalkan operasional bisnis Anda</p>
    <div class="business-grid">
        <div class="business-card animate-on-scroll fade-in-left">
            <i class="fas fa-utensils"></i>
            <h3>Restoran</h3>
            <p>Kelola pesanan, meja, dan stok bahan makanan dengan mudah. Sistem kasir yang cepat dan efisien untuk meningkatkan pelayanan pelanggan.</p>
        </div>
        <div class="business-card animate-on-scroll fade-in-up">
            <i class="fas fa-hamburger"></i>
            <h3>Restoran Cepat Saji</h3>
            <p>Proses pesanan lebih cepat dengan sistem POS yang terintegrasi. Kelola antrian dan stok bahan baku secara real-time.</p>
        </div>
        <div class="business-card animate-on-scroll fade-in-right">
            <i class="fas fa-coffee"></i>
            <h3>Kedai Kopi</h3>
            <p>Manajemen menu, stok biji kopi, dan laporan penjualan harian. Sistem kasir yang ringkas untuk operasional kedai yang efisien.</p>
        </div>
        <div class="business-card animate-on-scroll fade-in-left">
            <i class="fas fa-store"></i>
            <h3>Retail</h3>
            <p>Kelola inventori, stok barang, dan transaksi dengan sistem yang terintegrasi. Laporan penjualan real-time untuk pengambilan keputusan yang lebih baik.</p>
        </div>
        <div class="business-card animate-on-scroll fade-in-up">
            <i class="fas fa-mobile-alt"></i>
            <h3>Toko HP</h3>
            <p>Kelola produk HP dengan fitur khusus IMEI dan Serial Number. Tracking perangkat, garansi, dan riwayat penjualan untuk setiap unit HP yang terjual.</p>
        </div>
        <div class="business-card animate-on-scroll fade-in-right">
            <i class="fas fa-cut"></i>
            <h3>Barbershop & Salon</h3>
            <p>Manajemen jadwal, layanan, dan produk perawatan. Sistem kasir yang memudahkan booking dan pembayaran pelanggan.</p>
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
        <a href="{{ route('business.getRegister') }}" class="btn-cta">
            <span>Ajukan Demo</span>
        </a>
    </div>
</section>
@endsection

