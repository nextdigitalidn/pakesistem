@extends('landing.layout')

@section('title', 'FAQ - PakeSISTEM')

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

    .faq-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 4rem 2rem;
    }

    .faq-item {
        background: white;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .faq-question {
        padding: 1.5rem 2rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        color: #1f2937;
        transition: background 0.3s;
    }

    .faq-question:hover {
        background: #f9fafb;
    }

    .faq-question i {
        color: #10b981;
        transition: transform 0.3s;
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0 2rem;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, padding 0.3s ease;
        color: #6b7280;
        line-height: 1.7;
    }

    .faq-item.active .faq-answer {
        max-height: 500px;
        padding: 0 2rem 1.5rem 2rem;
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

    /* Mobile Responsive */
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
        .faq-container {
            padding: 3rem 1.5rem;
        }
        .faq-question {
            padding: 1.25rem 1.5rem;
            font-size: 0.95rem;
        }
        .faq-answer {
            padding: 0 1.5rem;
            font-size: 0.9rem;
        }
        .faq-item.active .faq-answer {
            padding: 0 1.5rem 1.25rem 1.5rem;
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
        .btn-cta {
            padding: 0.875rem 2rem;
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
        .faq-container {
            padding: 2rem 1rem;
        }
        .faq-question {
            padding: 1rem;
            font-size: 0.9rem;
        }
        .faq-answer {
            padding: 0 1rem;
            font-size: 0.85rem;
        }
        .faq-item.active .faq-answer {
            padding: 0 1rem 1rem 1rem;
        }
        .cta-section {
            padding: 2.5rem 1rem;
        }
        .cta-section h2 {
            font-size: 1.5rem;
        }
        .cta-section p {
            font-size: 0.95rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-logo">
        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
    </div>
    <h1>Pertanyaan yang Sering Diajukan</h1>
    <p>Temukan jawaban untuk pertanyaan Anda tentang PakeSISTEM</p>
</div>

<div class="faq-container">
    <div class="faq-item">
        <div class="faq-question">
            <span>Apa itu PakeSISTEM?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>PakeSISTEM adalah aplikasi kasir digital berbasis cloud yang membantu Anda mengelola bisnis dengan lebih efisien. Sistem ini memungkinkan Anda mencatat transaksi, mengelola stok, melacak penjualan, dan menghasilkan laporan keuangan secara real-time. Semua data tersimpan di cloud sehingga dapat diakses dari mana saja dan kapan saja.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Bagaimana cara menggunakan aplikasi kasir/POS ini?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Cukup dengan 3 langkah mudah:</p>
            <ol style="margin-left: 1.5rem; margin-top: 0.5rem;">
                <li>Daftar akun melalui halaman registrasi</li>
                <li>Setup bisnis dan lokasi Anda</li>
                <li>Mulai menggunakan aplikasi untuk transaksi pertama Anda</li>
            </ol>
            <p style="margin-top: 1rem;">Kami juga menyediakan panduan lengkap dan dukungan tim untuk membantu Anda memulai.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Berapa biaya berlangganan POS System?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Kami menawarkan berbagai paket berlangganan yang dapat disesuaikan dengan kebutuhan bisnis Anda. Harga mulai dari paket dasar hingga paket enterprise dengan fitur lengkap. Silakan kunjungi halaman <a href="{{ route('pricing') }}" style="color: #10b981;">Harga</a> untuk informasi lengkap tentang paket dan harga PakeSISTEM.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Apakah data saya aman?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Ya, keamanan data adalah prioritas utama kami. Semua data disimpan di server cloud yang aman dengan enkripsi SSL. Kami juga melakukan backup data secara berkala dan memiliki sistem keamanan berlapis untuk melindungi informasi bisnis Anda.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Apakah bisa digunakan untuk multi-lokasi?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Ya, PakeSISTEM mendukung multi-lokasi. Anda dapat mengelola beberapa outlet atau cabang dalam satu akun. Setiap lokasi dapat memiliki stok sendiri, laporan terpisah, dan tetap terintegrasi dalam satu dashboard utama untuk monitoring keseluruhan.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Apakah ada aplikasi mobile?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Ya, PakeSISTEM dapat diakses melalui browser di smartphone atau tablet. Aplikasi ini responsive dan dapat digunakan dengan baik di perangkat mobile. Anda dapat melakukan transaksi, melihat laporan, dan mengelola bisnis dari mana saja.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Bagaimana cara backup data?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Data Anda otomatis tersimpan di cloud dan di-backup secara berkala oleh sistem. Anda juga dapat melakukan export data manual ke Excel atau PDF melalui fitur laporan. Untuk backup lengkap, Anda dapat menggunakan fitur backup yang tersedia di dashboard.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <span>Apakah ada dukungan pelanggan?</span>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Ya, kami menyediakan dukungan pelanggan melalui berbagai channel: email, chat, dan telepon. Tim support kami siap membantu Anda selama jam kerja. Kami juga menyediakan dokumentasi lengkap dan video tutorial untuk membantu Anda menggunakan sistem dengan maksimal.</p>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Masih ada pertanyaan?</h2>
        <p>Hubungi tim kami untuk mendapatkan jawaban lebih lengkap</p>
        <a href="{{ route('contact') }}" class="btn-cta">Hubungi Kami</a>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const isActive = faqItem.classList.contains('active');
            
            // Close all other items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Toggle current item
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });
</script>
@endsection

