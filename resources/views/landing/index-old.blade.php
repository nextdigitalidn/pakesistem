<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Point of Sale - Sistem Kasir Modern untuk Kembangkan Usaha</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Header & Navigation */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #10b981;
        }

        .btn-nav {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 8rem 2rem 4rem;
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
            max-width: 800px;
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
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeInUp 1s ease;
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
            animation: fadeInUp 1.2s ease;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        /* Section Styles */
        .section {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #6b7280;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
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

        .feature-card h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #1f2937;
        }

        .feature-card p {
            color: #6b7280;
            line-height: 1.7;
        }

        /* Solutions Section */
        .solutions {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            padding: 5rem 2rem;
        }

        .solutions-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .solution-category {
            margin-bottom: 4rem;
        }

        .solution-category h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: #059669;
            text-align: center;
        }

        .solution-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .solution-item {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .solution-item:hover {
            transform: translateY(-3px);
        }

        .solution-item h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .solution-item p {
            font-size: 0.9rem;
            color: #6b7280;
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

        /* Footer */
        .footer {
            background: #1f2937;
            color: white;
            padding: 3rem 2rem 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h4 {
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #10b981;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #374151;
            color: #9ca3af;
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

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .nav-links {
                display: none;
            }

            .section-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">POS System</div>
            <ul class="nav-links">
                <li><a href="#features">Fitur</a></li>
                <li><a href="#solutions">Solusi</a></li>
                <li><a href="#testimonials">Testimoni</a></li>
                <li><a href="{{ route('login') }}" class="btn-nav">Masuk</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Aplikasi Point of Sale untuk Kembangkan Usaha tanpa Kenal Batas</h1>
            <p>Dengan sistem POS modern, semua bisa terwujud. Kelola penjualan, stok, dan operasional usaha Anda dengan mudah.</p>
            <a href="{{ route('business.getRegister') }}" class="btn-hero">Mulai Sekarang</a>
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

    <!-- Solutions Section -->
    <section class="solutions" id="solutions">
        <div class="solutions-container">
            <h2 class="section-title" style="color: #059669;">Solusi Operasional</h2>
            
            <div class="solution-category">
                <h3>Solusi Operasional</h3>
                <div class="solution-grid">
                    <div class="solution-item">
                        <h4>Manajemen Pesanan</h4>
                        <p>Kesulitan mengelola transaksi? Tidak lagi dengan tampilan kasir yang intuitif.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Pembayaran Digital</h4>
                        <p>Berikan pelanggan berbagai pilihan pembayaran digital yang aman dan cepat.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Manajemen Meja</h4>
                        <p>Rencana denah ciptakan suasana terbaik untuk pelanggan Anda.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Save Bill/Split Bill</h4>
                        <p>Pelanggan makan dengan rombongan? Pisah tagihan atau orderan lebih mudah.</p>
                    </div>
                </div>
            </div>

            <div class="solution-category">
                <h3>Solusi Administratif</h3>
                <div class="solution-grid">
                    <div class="solution-item">
                        <h4>Laporan Penjualan Harian</h4>
                        <p>Laporan penjualan harian, transaksi, dan sif karyawan lebih mudah dicerna.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Laporan Stok Barang</h4>
                        <p>Pertahankan inventaris yang sehat dan ketersediaan stok untuk menjaga bisnis Anda.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Perhitungan Pajak</h4>
                        <p>Mempermudah cara menghitung pajak lokal dan persentase uang tip karyawan.</p>
                    </div>
                </div>
            </div>

            <div class="solution-category">
                <h3>Solusi Pengembangan Bisnis</h3>
                <div class="solution-grid">
                    <div class="solution-item">
                        <h4>Dashboard</h4>
                        <p>Jangan lewatkan kesempatan meningkatkan strategi penjualan dengan terus menganalisis aktivitas usaha.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Manajemen Banyak Cabang</h4>
                        <p>Punya lebih dari satu cabang? Akses laporan penjualan untuk semua cabang di satu dasbor.</p>
                    </div>
                    <div class="solution-item">
                        <h4>Survey Pelanggan</h4>
                        <p>Kumpulkan testimoni pelanggan dan lihat apa yang bisa ditingkatkan dari usaha Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section testimonials" id="testimonials">
        <h2 class="section-title">Mereka sudah Percaya untuk kembangkan bisnisnya</h2>
        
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

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="#features">Point of Sale</a></li>
                    <li><a href="#solutions">Manajemen Stok</a></li>
                    <li><a href="#solutions">Manajemen Meja</a></li>
                    <li><a href="#solutions">Manajemen Karyawan</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Solusi Bisnis</h4>
                <ul>
                    <li><a href="#">Kedai Kopi</a></li>
                    <li><a href="#">Restoran</a></li>
                    <li><a href="#">Restoran Cepat Saji</a></li>
                    <li><a href="#">Retail</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Informasi</h4>
                <ul>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Karir</a></li>
                    <li><a href="#">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; Copyright 2025 POS System. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.15)';
            } else {
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>
</body>
</html>

