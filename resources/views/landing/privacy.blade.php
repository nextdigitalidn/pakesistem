@extends('landing.layout')

@section('title', 'Kebijakan Privasi - PakeSISTEM')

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
    <h1>Kebijakan Privasi</h1>
    <p>Kami menghormati privasi Anda dan berkomitmen untuk melindungi data pribadi Anda</p>
</div>

<div class="content-section">
    <div class="content-card">
        <h2>1. Pengenalan</h2>
        <p>Kebijakan Privasi ini menjelaskan bagaimana PakeSISTEM ("kami", "kita", atau "perusahaan kami") mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi pribadi Anda ketika Anda menggunakan layanan kami, termasuk aplikasi POS dan situs web kami.</p>
        <p>Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi sesuai dengan kebijakan ini.</p>

        <h2>2. Informasi yang Kami Kumpulkan</h2>
        <h3>2.1 Informasi yang Anda Berikan</h3>
        <p>Kami dapat mengumpulkan informasi berikut ketika Anda mendaftar atau menggunakan layanan kami:</p>
        <ul>
            <li>Nama lengkap dan informasi kontak (email, nomor telepon)</li>
            <li>Informasi bisnis (nama bisnis, alamat, jenis usaha)</li>
            <li>Informasi pembayaran dan transaksi</li>
            <li>Data produk, inventori, dan penjualan</li>
            <li>Informasi karyawan dan pelanggan (jika relevan)</li>
        </ul>

        <h3>2.2 Informasi yang Dikumpulkan Secara Otomatis</h3>
        <p>Ketika Anda menggunakan layanan kami, kami dapat secara otomatis mengumpulkan:</p>
        <ul>
            <li>Informasi perangkat (tipe perangkat, sistem operasi, browser)</li>
            <li>Alamat IP dan informasi lokasi</li>
            <li>Data penggunaan dan aktivitas di platform</li>
            <li>Cookies dan teknologi pelacakan serupa</li>
        </ul>

        <h2>3. Cara Kami Menggunakan Informasi</h2>
        <p>Kami menggunakan informasi yang dikumpulkan untuk:</p>
        <ul>
            <li>Menyediakan, memelihara, dan meningkatkan layanan kami</li>
            <li>Memproses transaksi dan mengelola akun Anda</li>
            <li>Mengirimkan notifikasi penting tentang layanan</li>
            <li>Memberikan dukungan pelanggan dan menanggapi pertanyaan</li>
            <li>Menganalisis penggunaan layanan untuk meningkatkan pengalaman pengguna</li>
            <li>Mendeteksi, mencegah, dan mengatasi masalah teknis atau keamanan</li>
            <li>Mematuhi kewajiban hukum dan peraturan</li>
        </ul>

        <h2>4. Berbagi Informasi</h2>
        <p>Kami tidak menjual, menyewakan, atau memperdagangkan informasi pribadi Anda kepada pihak ketiga. Kami dapat membagikan informasi Anda dalam situasi berikut:</p>
        <ul>
            <li><strong>Penyedia Layanan:</strong> Dengan penyedia layanan pihak ketiga yang membantu kami mengoperasikan platform (hosting, pembayaran, analitik)</li>
            <li><strong>Kewajiban Hukum:</strong> Ketika diwajibkan oleh hukum atau untuk melindungi hak, properti, atau keamanan kami dan pengguna lain</li>
            <li><strong>Persetujuan:</strong> Dengan persetujuan eksplisit Anda</li>
        </ul>

        <h2>5. Keamanan Data</h2>
        <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang sesuai untuk melindungi informasi pribadi Anda dari akses, penggunaan, atau pengungkapan yang tidak sah. Ini termasuk:</p>
        <ul>
            <li>Enkripsi data dalam transmisi dan saat istirahat</li>
            <li>Kontrol akses yang ketat dan autentikasi</li>
            <li>Pemantauan keamanan secara teratur</li>
            <li>Backup data secara berkala</li>
        </ul>

        <h2>6. Retensi Data</h2>
        <p>Kami menyimpan informasi pribadi Anda selama diperlukan untuk memenuhi tujuan yang dijelaskan dalam kebijakan ini, kecuali periode retensi yang lebih lama diperlukan atau diizinkan oleh hukum.</p>

        <h2>7. Hak Anda</h2>
        <p>Anda memiliki hak berikut terkait informasi pribadi Anda:</p>
        <ul>
            <li><strong>Akses:</strong> Meminta akses ke informasi pribadi yang kami simpan tentang Anda</li>
            <li><strong>Koreksi:</strong> Meminta koreksi informasi yang tidak akurat atau tidak lengkap</li>
            <li><strong>Penghapusan:</strong> Meminta penghapusan informasi pribadi Anda</li>
            <li><strong>Pembatasan:</strong> Meminta pembatasan pemrosesan informasi Anda</li>
            <li><strong>Portabilitas:</strong> Meminta transfer data Anda ke penyedia layanan lain</li>
            <li><strong>Keberatan:</strong> Menolak pemrosesan informasi Anda untuk tujuan tertentu</li>
        </ul>

        <h2>8. Cookies</h2>
        <p>Kami menggunakan cookies dan teknologi pelacakan serupa untuk meningkatkan pengalaman Anda. Anda dapat mengelola preferensi cookie melalui <a href="{{ route('cookie') }}" style="color: #10b981;">Pengaturan Cookie</a>.</p>

        <h2>9. Perubahan Kebijakan</h2>
        <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Kami akan memberi tahu Anda tentang perubahan material dengan memposting kebijakan baru di halaman ini dan memperbarui tanggal "Terakhir Diperbarui".</p>

        <h2>10. Kontak</h2>
        <p>Jika Anda memiliki pertanyaan tentang Kebijakan Privasi ini, silakan hubungi kami:</p>
        <ul>
            <li>Email: privacy@pakesistem.com</li>
            <li>Alamat: DKI Jakarta, Indonesia</li>
            <li>WhatsApp: <a href="https://wa.me/62817738880" style="color: #10b981;">0817738880</a></li>
        </ul>

        <div class="last-updated">
            <p><strong>Terakhir Diperbarui:</strong> {{ date('d F Y') }}</p>
        </div>
    </div>
</div>
@endsection

