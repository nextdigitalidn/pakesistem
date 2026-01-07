@extends('landing.layout')

@section('title', 'Tentang Kami - PakeSISTEM')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 8rem 2rem 4rem;
        text-align: center;
        color: white;
    }

    .page-header-logo {
        margin-bottom: 2rem;
    }

    .page-header-logo img {
        height: 80px;
        width: auto;
        object-fit: contain;
    }

    .page-header h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .about-section {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .about-content {
        background: white;
        padding: 3rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 3rem;
    }

    .about-content h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
    }

    .about-content p {
        color: #6b7280;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .value-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
    }

    .value-card i {
        font-size: 3rem;
        color: #10b981;
        margin-bottom: 1rem;
    }

    .value-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }

    .value-card p {
        color: #6b7280;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 5rem 2rem;
        text-align: center;
        color: white;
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

    @media (max-width: 768px) {
        .page-header {
            padding: 6rem 1.5rem 3rem;
        }
        .page-header-logo img {
            height: 60px;
        }
        .page-header h1 {
            font-size: 2rem;
        }
        .about-section {
            padding: 3rem 1.5rem;
        }
        .about-content {
            padding: 2rem 1.5rem;
        }
        .about-content h2 {
            font-size: 1.5rem;
        }
        .cta-section {
            padding: 3rem 1.5rem;
        }
        .cta-section h2 {
            font-size: 1.75rem;
        }
        .cta-section p {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .page-header {
            padding: 5rem 1rem 2.5rem;
        }
        .page-header-logo img {
            height: 50px;
        }
        .page-header h1 {
            font-size: 1.75rem;
        }
        .about-section {
            padding: 2rem 1rem;
        }
        .about-content {
            padding: 1.5rem 1rem;
        }
        .about-content h2 {
            font-size: 1.25rem;
        }
        .cta-section {
            padding: 2.5rem 1rem;
        }
        .cta-section h2 {
            font-size: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-logo">
        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
    </div>
    <h1>Tentang Kami</h1>
    <p>Mengenal lebih dekat PakeSISTEM</p>
</div>

<div class="about-section">
    <div class="about-content">
        <h2>Visi Kami</h2>
        <p>Menjadi platform POS terdepan yang membantu ribuan pebisnis di Indonesia untuk mengembangkan usahanya dengan teknologi yang mudah digunakan dan terjangkau. PakeSISTEM hadir sebagai solusi lengkap untuk mengelola bisnis Anda.</p>
    </div>

    <div class="about-content">
        <h2>Misi Kami</h2>
        <p>Kami berkomitmen untuk menyediakan solusi POS yang komprehensif, mudah digunakan, dan dapat diandalkan. Dengan fokus pada inovasi dan kepuasan pelanggan, PakeSISTEM membantu bisnis kecil hingga menengah untuk tumbuh dan berkembang melalui teknologi digital.</p>
    </div>

    <div class="about-content">
        <h2>Mengapa Memilih Kami?</h2>
        <p>PakeSISTEM dibangun dengan teknologi terbaru dan dirancang khusus untuk kebutuhan bisnis Indonesia. Kami memahami tantangan yang dihadapi pebisnis dan menyediakan solusi yang praktis dan efektif.</p>
        
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-rocket"></i>
                <h3>Inovasi</h3>
                <p>Terus berinovasi dengan fitur-fitur terbaru untuk memenuhi kebutuhan bisnis yang berkembang</p>
            </div>
            <div class="value-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Keamanan</h3>
                <p>Data Anda aman dengan sistem keamanan berlapis dan backup otomatis</p>
            </div>
            <div class="value-card">
                <i class="fas fa-headset"></i>
                <h3>Dukungan</h3>
                <p>Tim support siap membantu Anda kapan saja dengan respon yang cepat</p>
            </div>
            <div class="value-card">
                <i class="fas fa-chart-line"></i>
                <h3>Terbukti</h3>
                <p>Dipercaya oleh ribuan pebisnis untuk mengelola bisnis mereka</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Bergabunglah dengan ribuan pebisnis yang sudah mempercayai kami</h2>
        <p>Mulai gunakan PakeSISTEM hari ini</p>
        <a href="{{ route('business.getRegister') }}" class="btn-cta">Daftar Sekarang</a>
    </div>
</section>
@endsection

