@extends('landing.layout')

@section('title', 'Fitur & Layanan - PakeSISTEM')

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

    .page-header p {
        font-size: 1.2rem;
        opacity: 0.95;
        max-width: 700px;
        margin: 0 auto;
    }

    .feature-category {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .category-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .category-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }

    .category-header p {
        font-size: 1.1rem;
        color: #6b7280;
        max-width: 600px;
        margin: 0 auto;
    }

    .features-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .feature-item {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #10b981;
        transition: transform 0.3s;
    }

    .feature-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.15);
    }

    .feature-item i {
        font-size: 2rem;
        color: #10b981;
        margin-bottom: 1rem;
    }

    .feature-item h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1f2937;
    }

    .feature-item p {
        color: #6b7280;
        line-height: 1.7;
    }

    .category-section {
        margin-bottom: 5rem;
    }

    .category-section:nth-child(even) {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 4rem 2rem;
        border-radius: 20px;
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
        .feature-category {
            padding: 3rem 1.5rem;
        }
        .category-section {
            margin-bottom: 2rem;
        }
        .category-header h2 {
            font-size: 1.5rem;
        }
        .features-list {
            gap: 1rem;
        }
        .feature-item {
            padding: 1.25rem;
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
        .feature-category {
            padding: 2rem 1rem;
        }
        .category-header h2 {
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
    <h1>Fitur & Layanan Lengkap</h1>
    <p>Semua yang Anda butuhkan untuk mengelola bisnis Anda dalam satu aplikasi</p>
</div>

<div class="feature-category">
    <div class="category-section">
        <div class="category-header">
            <h2>Jualan Offline</h2>
            <p>Fitur lengkap untuk mengelola penjualan offline Anda</p>
        </div>
        <div class="features-list">
            <div class="feature-item">
                <i class="fas fa-cash-register"></i>
                <h3>Point of Sale</h3>
                <p>Sistem kasir modern dengan tampilan intuitif, mendukung berbagai metode pembayaran, dan integrasi dengan hardware kasir.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-credit-card"></i>
                <h3>Payment</h3>
                <p>Berbagai metode pembayaran: tunai, kartu debit/kredit, e-wallet, transfer bank, dan pembayaran online.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-users"></i>
                <h3>Manajemen Pelanggan</h3>
                <p>Kelola database pelanggan, riwayat transaksi, poin loyalitas, dan segmentasi pelanggan untuk strategi marketing.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-boxes"></i>
                <h3>Manajemen Stok</h3>
                <p>Tracking stok real-time, low stock alert, multi-gudang, transfer stok antar lokasi, dan laporan inventori lengkap.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-table"></i>
                <h3>Manajemen Meja</h3>
                <p>Kelola meja restoran dengan denah interaktif, status meja real-time, dan integrasi dengan kitchen display system.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-user-tie"></i>
                <h3>Manajemen Karyawan</h3>
                <p>Sistem absensi, shift kerja, komisi karyawan, dan manajemen hak akses untuk setiap pengguna.</p>
            </div>
        </div>
    </div>

    <div class="category-section">
        <div class="category-header">
            <h2>Jualan Online</h2>
            <p>Integrasi dengan platform e-commerce dan online ordering</p>
        </div>
        <div class="features-list">
            <div class="feature-item">
                <i class="fas fa-shopping-bag"></i>
                <h3>Online Order Management</h3>
                <p>Kelola pesanan online dari berbagai platform seperti GoFood, GrabFood, dan marketplace lainnya dalam satu dashboard.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-store"></i>
                <h3>E-Commerce Integration</h3>
                <p>Integrasi dengan WooCommerce untuk sinkronisasi produk, stok, dan pesanan secara real-time.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-mobile-alt"></i>
                <h3>Mobile App</h3>
                <p>Akses POS dari smartphone atau tablet, kelola bisnis kapan saja dan di mana saja.</p>
            </div>
        </div>
    </div>

    <div class="category-section">
        <div class="category-header">
            <h2>Modul Tambahan</h2>
            <p>Fitur advanced untuk kebutuhan bisnis yang lebih kompleks</p>
        </div>
        <div class="features-list">
            <div class="feature-item">
                <i class="fas fa-calculator"></i>
                <h3>Accounting</h3>
                <p>Sistem akuntansi lengkap: jurnal umum, buku besar, neraca, laporan laba rugi, dan arus kas. Terintegrasi otomatis dengan transaksi POS.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-tasks"></i>
                <h3>Project Management</h3>
                <p>Kelola proyek, tugas, dan tim dengan sistem project management terintegrasi.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-tools"></i>
                <h3>Repair & Service</h3>
                <p>Sistem perbaikan dan servis untuk service center dengan tracking status perbaikan dan manajemen teknisi.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-building"></i>
                <h3>Asset Management</h3>
                <p>Kelola aset perusahaan, tracking depresiasi, dan maintenance schedule.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-user-check"></i>
                <h3>Essentials (HRM)</h3>
                <p>Manajemen SDM lengkap: absensi, cuti, payroll, dan sistem HR terintegrasi.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-comments"></i>
                <h3>WhatsApp Integration</h3>
                <p>Kirim notifikasi, invoice, dan pesan otomatis melalui WhatsApp untuk komunikasi dengan pelanggan.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Siap menggunakan fitur lengkap ini?</h2>
        <p>Daftar sekarang dan dapatkan akses ke semua fitur premium</p>
        <a href="{{ route('business.getRegister') }}" class="btn-cta">Mulai Sekarang</a>
    </div>
</section>
@endsection

