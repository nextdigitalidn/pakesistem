@extends('landing.layout')

@section('title', 'Syarat dan Ketentuan - PakeSISTEM')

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

    .content-section {
        padding: 4rem 2rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .content-card {
        background: white;
        padding: 3rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .content-card h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
        margin-top: 2.5rem;
    }

    .content-card h2:first-child {
        margin-top: 0;
    }

    .content-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 1rem;
        margin-top: 2rem;
    }

    .content-card p {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.8;
        margin-bottom: 1.5rem;
    }

    .content-card ul,
    .content-card ol {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }

    .content-card li {
        margin-bottom: 0.75rem;
    }

    .content-card strong {
        color: #1f2937;
        font-weight: 600;
    }

    .last-updated {
        color: #9ca3af;
        font-size: 0.9rem;
        font-style: italic;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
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
        .content-section {
            padding: 3rem 1.5rem;
        }
        .content-card {
            padding: 2rem 1.5rem;
        }
        .content-card h2 {
            font-size: 1.75rem;
        }
        .content-card h3 {
            font-size: 1.25rem;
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
        .content-section {
            padding: 2rem 1rem;
        }
        .content-card {
            padding: 1.5rem 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-logo">
        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
    </div>
    <h1>Syarat dan Ketentuan</h1>
    <p>Ketentuan penggunaan layanan PakeSISTEM</p>
</div>

<div class="content-section">
    <div class="content-card">
        <h2>1. Penerimaan Syarat</h2>
        <p>Dengan mengakses dan menggunakan layanan PakeSISTEM, Anda menyetujui untuk terikat oleh Syarat dan Ketentuan ini. Jika Anda tidak setuju dengan bagian mana pun dari syarat ini, Anda tidak boleh menggunakan layanan kami.</p>

        <h2>2. Definisi</h2>
        <ul>
            <li><strong>"Layanan"</strong> mengacu pada aplikasi POS, platform, dan semua fitur yang disediakan oleh PakeSISTEM</li>
            <li><strong>"Pengguna"</strong> mengacu pada individu atau entitas yang menggunakan layanan kami</li>
            <li><strong>"Akun"</strong> mengacu pada akun yang dibuat untuk mengakses layanan</li>
            <li><strong>"Konten"</strong> mengacu pada semua data, informasi, dan materi yang diunggah atau dibuat melalui layanan</li>
        </ul>

        <h2>3. Pendaftaran dan Akun</h2>
        <h3>3.1 Persyaratan Pendaftaran</h3>
        <p>Untuk menggunakan layanan kami, Anda harus:</p>
        <ul>
            <li>Berusia minimal 18 tahun atau memiliki persetujuan dari wali yang sah</li>
            <li>Memberikan informasi yang akurat, lengkap, dan terkini</li>
            <li>Mempertahankan keamanan akun dan kata sandi Anda</li>
            <li>Bertanggung jawab atas semua aktivitas yang terjadi di bawah akun Anda</li>
        </ul>

        <h3>3.2 Keamanan Akun</h3>
        <p>Anda bertanggung jawab untuk:</p>
        <ul>
            <li>Menjaga kerahasiaan informasi login Anda</li>
            <li>Segera memberi tahu kami tentang penggunaan akun yang tidak sah</li>
            <li>Menggunakan kata sandi yang kuat dan unik</li>
        </ul>

        <h2>4. Penggunaan Layanan</h2>
        <h3>4.1 Penggunaan yang Diizinkan</h3>
        <p>Anda dapat menggunakan layanan kami untuk:</p>
        <ul>
            <li>Mengelola operasi bisnis Anda secara legal</li>
            <li>Mencatat transaksi dan inventori</li>
            <li>Mengelola data pelanggan dan karyawan</li>
            <li>Mengakses laporan dan analitik bisnis</li>
        </ul>

        <h3>4.2 Penggunaan yang Dilarang</h3>
        <p>Anda dilarang untuk:</p>
        <ul>
            <li>Menggunakan layanan untuk aktivitas ilegal atau tidak sah</li>
            <li>Mencoba mengakses sistem atau data pengguna lain tanpa izin</li>
            <li>Mengganggu atau merusak layanan atau infrastruktur</li>
            <li>Mengunggah konten yang melanggar hak kekayaan intelektual</li>
            <li>Menggunakan layanan untuk spam, phishing, atau aktivitas berbahaya lainnya</li>
            <li>Mencoba membalikkan rekayasa atau mengekstrak kode sumber</li>
        </ul>

        <h2>5. Langganan dan Pembayaran</h2>
        <h3>5.1 Paket Langganan</h3>
        <p>Layanan kami tersedia dalam berbagai paket langganan dengan fitur dan harga yang berbeda. Detail paket dapat dilihat di halaman <a href="{{ route('pricing') }}" style="color: #10b981;">Harga</a>.</p>

        <h3>5.2 Pembayaran</h3>
        <ul>
            <li>Pembayaran dilakukan sesuai dengan paket yang dipilih</li>
            <li>Harga dapat berubah dengan pemberitahuan sebelumnya</li>
            <li>Pembayaran yang sudah dilakukan tidak dapat dikembalikan kecuali diatur lain</li>
            <li>Kami berhak menangguhkan atau menghentikan layanan jika pembayaran gagal</li>
        </ul>

        <h3>5.3 Pembaruan Otomatis</h3>
        <p>Langganan dapat diperpanjang secara otomatis kecuali Anda membatalkannya sebelum periode berakhir.</p>

        <h2>6. Konten Pengguna</h2>
        <h3>6.1 Kepemilikan</h3>
        <p>Anda mempertahankan semua hak kepemilikan atas konten yang Anda unggah atau buat melalui layanan.</p>

        <h3>6.2 Lisensi</h3>
        <p>Dengan mengunggah konten, Anda memberikan kami lisensi non-eksklusif untuk menggunakan, menyimpan, dan memproses konten tersebut untuk menyediakan layanan.</p>

        <h3>6.3 Tanggung Jawab</h3>
        <p>Anda bertanggung jawab untuk memastikan bahwa konten yang Anda unggah tidak melanggar hak pihak ketiga atau hukum yang berlaku.</p>

        <h2>7. Kekayaan Intelektual</h2>
        <p>Semua hak kekayaan intelektual dalam layanan, termasuk tetapi tidak terbatas pada perangkat lunak, desain, logo, dan konten, adalah milik PakeSISTEM atau pemberi lisensinya. Anda tidak diperbolehkan untuk menyalin, memodifikasi, atau mendistribusikan materi tersebut tanpa izin tertulis.</p>

        <h2>8. Batasan Tanggung Jawab</h2>
        <p>Layanan disediakan "sebagaimana adanya" tanpa jaminan apa pun. Kami tidak bertanggung jawab atas:</p>
        <ul>
            <li>Kerugian langsung, tidak langsung, atau konsekuensial</li>
            <li>Kehilangan data atau gangguan bisnis</li>
            <li>Masalah teknis atau downtime yang tidak dapat dihindari</li>
        </ul>

        <h2>9. Penghentian</h2>
        <p>Kami berhak untuk menangguhkan atau menghentikan akses Anda ke layanan jika:</p>
        <ul>
            <li>Anda melanggar Syarat dan Ketentuan ini</li>
            <li>Pembayaran gagal atau tertunda</li>
            <li>Diperlukan oleh hukum atau peraturan</li>
        </ul>

        <h2>10. Perubahan Layanan</h2>
        <p>Kami berhak untuk memodifikasi, menangguhkan, atau menghentikan layanan atau bagian darinya kapan saja dengan atau tanpa pemberitahuan sebelumnya.</p>

        <h2>11. Perubahan Syarat</h2>
        <p>Kami dapat memperbarui Syarat dan Ketentuan ini dari waktu ke waktu. Perubahan material akan diberitahukan melalui email atau pemberitahuan di platform. Penggunaan berkelanjutan setelah perubahan berarti Anda menerima syarat yang diperbarui.</p>

        <h2>12. Hukum yang Berlaku</h2>
        <p>Syarat dan Ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Republik Indonesia. Setiap sengketa akan diselesaikan melalui pengadilan yang berwenang di Indonesia.</p>

        <h2>13. Kontak</h2>
        <p>Jika Anda memiliki pertanyaan tentang Syarat dan Ketentuan ini, silakan hubungi kami:</p>
        <ul>
            <li>Email: legal@pakesistem.com</li>
            <li>Alamat: DKI Jakarta, Indonesia</li>
            <li>WhatsApp: <a href="https://wa.me/62817738880" style="color: #10b981;">0817738880</a></li>
        </ul>

        <div class="last-updated">
            <p><strong>Terakhir Diperbarui:</strong> {{ date('d F Y') }}</p>
        </div>
    </div>
</div>
@endsection

