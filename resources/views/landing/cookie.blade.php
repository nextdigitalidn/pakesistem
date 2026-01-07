@extends('landing.layout')

@section('title', 'Pengaturan Cookie - PakeSISTEM')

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

    .cookie-settings {
        background: #f9fafb;
        padding: 2rem;
        border-radius: 12px;
        margin: 2rem 0;
    }

    .cookie-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: white;
        border-radius: 8px;
        margin-bottom: 1rem;
        border: 1px solid #e5e7eb;
    }

    .cookie-item:last-child {
        margin-bottom: 0;
    }

    .cookie-info {
        flex: 1;
    }

    .cookie-info h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .cookie-info p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.6;
    }

    .cookie-toggle {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
        margin-left: 1rem;
    }

    .cookie-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .cookie-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.3s;
        border-radius: 26px;
    }

    .cookie-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    .cookie-toggle input:checked + .cookie-slider {
        background-color: #10b981;
    }

    .cookie-toggle input:checked + .cookie-slider:before {
        transform: translateX(24px);
    }

    .save-button {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        border: none;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 2rem;
        width: 100%;
    }

    .save-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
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
        .cookie-item {
            flex-direction: column;
            align-items: flex-start;
        }
        .cookie-toggle {
            margin-left: 0;
            margin-top: 1rem;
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
        .cookie-settings {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-logo">
        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
    </div>
    <h1>Pengaturan Cookie</h1>
    <p>Kelola preferensi cookie Anda untuk pengalaman yang lebih baik</p>
</div>

<div class="content-section">
    <div class="content-card">
        <h2>Apa itu Cookie?</h2>
        <p>Cookie adalah file teks kecil yang ditempatkan di perangkat Anda ketika Anda mengunjungi situs web. Cookie membantu kami memberikan pengalaman yang lebih baik dengan mengingat preferensi Anda dan memahami bagaimana Anda menggunakan layanan kami.</p>

        <h2>Jenis Cookie yang Kami Gunakan</h2>
        
        <div class="cookie-settings">
            <div class="cookie-item">
                <div class="cookie-info">
                    <h4>Cookie Esensial</h4>
                    <p>Cookie ini diperlukan untuk fungsi dasar situs web dan tidak dapat dinonaktifkan. Mereka biasanya hanya disetel sebagai respons terhadap tindakan yang Anda lakukan seperti mengatur preferensi privasi, masuk, atau mengisi formulir.</p>
                </div>
                <label class="cookie-toggle">
                    <input type="checkbox" checked disabled>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-item">
                <div class="cookie-info">
                    <h4>Cookie Fungsional</h4>
                    <p>Cookie ini memungkinkan situs web untuk mengingat pilihan yang Anda buat (seperti nama pengguna, bahasa, atau wilayah) dan menyediakan fitur yang ditingkatkan dan lebih personal.</p>
                </div>
                <label class="cookie-toggle">
                    <input type="checkbox" id="functional" checked>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-item">
                <div class="cookie-info">
                    <h4>Cookie Analitik</h4>
                    <p>Cookie ini membantu kami memahami bagaimana pengunjung berinteraksi dengan situs web kami dengan mengumpulkan dan melaporkan informasi secara anonim. Ini membantu kami meningkatkan cara kerja situs web kami.</p>
                </div>
                <label class="cookie-toggle">
                    <input type="checkbox" id="analytics" checked>
                    <span class="cookie-slider"></span>
                </label>
            </div>

            <div class="cookie-item">
                <div class="cookie-info">
                    <h4>Cookie Pemasaran</h4>
                    <p>Cookie ini digunakan untuk melacak pengunjung di berbagai situs web. Tujuannya adalah menampilkan iklan yang relevan dan menarik bagi pengguna individu dan karenanya lebih berharga bagi penerbit dan pengiklan pihak ketiga.</p>
                </div>
                <label class="cookie-toggle">
                    <input type="checkbox" id="marketing">
                    <span class="cookie-slider"></span>
                </label>
            </div>
        </div>

        <button class="save-button" onclick="saveCookiePreferences()">Simpan Preferensi</button>

        <h2>Mengelola Cookie di Browser Anda</h2>
        <p>Anda dapat mengontrol dan/atau menghapus cookie kapan saja. Anda dapat menghapus semua cookie yang sudah ada di komputer Anda dan mengatur sebagian besar browser untuk mencegah penempatannya. Namun, jika Anda melakukan ini, Anda mungkin harus menyesuaikan beberapa preferensi setiap kali Anda mengunjungi situs.</p>
        
        <p>Berikut adalah cara mengelola cookie di browser populer:</p>
        <ul>
            <li><strong>Google Chrome:</strong> Pengaturan > Privasi dan Keamanan > Cookie dan data situs lainnya</li>
            <li><strong>Mozilla Firefox:</strong> Opsi > Privasi & Keamanan > Cookie dan Data Situs</li>
            <li><strong>Safari:</strong> Preferensi > Privasi > Kelola Data Situs Web</li>
            <li><strong>Microsoft Edge:</strong> Pengaturan > Privasi, Pencarian, dan Layanan > Cookie dan Izin Situs</li>
        </ul>

        <h2>Cookie Pihak Ketiga</h2>
        <p>Beberapa cookie ditempatkan oleh layanan pihak ketiga yang muncul di halaman kami. Kami tidak memiliki kendali atas cookie ini. Silakan periksa situs web pihak ketiga untuk informasi lebih lanjut tentang cookie mereka.</p>

        <h2>Perubahan Kebijakan Cookie</h2>
        <p>Kami dapat memperbarui Kebijakan Cookie ini dari waktu ke waktu untuk mencerminkan perubahan dalam praktik kami atau karena alasan operasional, hukum, atau peraturan lainnya. Kami akan memberi tahu Anda tentang perubahan material dengan memposting kebijakan baru di halaman ini.</p>

        <h2>Kontak</h2>
        <p>Jika Anda memiliki pertanyaan tentang penggunaan cookie kami, silakan hubungi kami:</p>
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

<script>
function saveCookiePreferences() {
    const functional = document.getElementById('functional').checked;
    const analytics = document.getElementById('analytics').checked;
    const marketing = document.getElementById('marketing').checked;
    
    // Simpan preferensi ke localStorage
    localStorage.setItem('cookiePreferences', JSON.stringify({
        functional: functional,
        analytics: analytics,
        marketing: marketing,
        timestamp: new Date().toISOString()
    }));
    
    // Tampilkan notifikasi
    alert('Preferensi cookie Anda telah disimpan!');
    
    // Reload halaman untuk menerapkan perubahan
    window.location.reload();
}

// Muat preferensi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem('cookiePreferences');
    if (saved) {
        const preferences = JSON.parse(saved);
        document.getElementById('functional').checked = preferences.functional;
        document.getElementById('analytics').checked = preferences.analytics;
        document.getElementById('marketing').checked = preferences.marketing;
    }
});
</script>
@endsection

