@extends('landing.layout')

@section('title', 'Solusi Bisnis - PakeSISTEM')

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

    .solution-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 3rem;
        transition: transform 0.3s;
    }

    .solution-card:hover {
        transform: translateY(-5px);
    }

    .section {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .solution-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 3rem 2rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 2rem;
    }
    
    @media (max-width: 768px) {
        .solution-header {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }
        .solution-icon {
            font-size: 3rem;
        }
    }

    .solution-icon {
        font-size: 4rem;
        opacity: 0.9;
    }

    .solution-content {
        padding: 3rem 2rem;
    }

    .solution-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .solution-feature {
        display: flex;
        align-items: start;
        gap: 1rem;
    }

    .solution-feature i {
        color: #10b981;
        font-size: 1.5rem;
        margin-top: 0.25rem;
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
        .section {
            padding: 3rem 1.5rem;
        }
        .solution-card {
            padding: 2rem 1.5rem;
        }
        .solution-header h2 {
            font-size: 1.5rem;
        }
        .solution-features {
            grid-template-columns: 1fr;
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
        .section {
            padding: 2rem 1rem;
        }
        .solution-card {
            padding: 1.5rem 1rem;
        }
        .solution-header h2 {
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
    <h1>Solusi untuk Setiap Jenis Bisnis</h1>
    <p>Kami memahami kebutuhan bisnis yang berbeda dan menyediakan solusi yang tepat</p>
</div>

<div class="section">
    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Restoran</h2>
                <p style="opacity: 0.9;">Solusi lengkap untuk restoran dengan manajemen meja, kitchen display, dan integrasi online order</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Restoran:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Manajemen Meja</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola reservasi dan status meja secara real-time</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Kitchen Display System</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tampilkan pesanan langsung ke dapur</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Split Bill</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Pisah tagihan untuk rombongan dengan mudah</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Online Order Integration</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Terima pesanan dari GoFood, GrabFood, dll</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-hamburger"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Restoran Cepat Saji</h2>
                <p style="opacity: 0.9;">Sistem kasir cepat untuk restoran cepat saji dengan drive-thru dan takeaway</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Restoran Cepat Saji:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Quick Order</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Proses pesanan dengan cepat dan efisien</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Drive-Thru Support</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola pesanan drive-thru dengan mudah</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Combo Menu</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Buat paket combo dengan harga spesial</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-coffee"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Kedai Kopi</h2>
                <p style="opacity: 0.9;">Solusi untuk kedai kopi dengan manajemen menu minuman dan pastry</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Kedai Kopi:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Custom Order</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Pesanan custom dengan berbagai pilihan topping</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Loyalty Program</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Program poin untuk pelanggan setia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Retail</h2>
                <p style="opacity: 0.9;">Sistem POS untuk toko retail dengan manajemen stok dan multi-lokasi</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Retail:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Multi-Lokasi</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola beberapa outlet dalam satu sistem</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Barcode Scanner</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Scan barcode untuk input produk cepat</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Inventory Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tracking stok real-time dan low stock alert</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-cut"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Barbershop & Salon</h2>
                <p style="opacity: 0.9;">Sistem booking dan manajemen layanan untuk barbershop dan salon</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Barbershop & Salon:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Booking System</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Sistem reservasi untuk layanan dengan jadwal terintegrasi</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Service Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola paket layanan, harga, dan durasi perawatan</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Staff Scheduling</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Atur jadwal dan komisi untuk setiap staff</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Product Sales</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Jual produk perawatan dan aksesoris</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Toko HP</h2>
                <p style="opacity: 0.9;">Sistem POS khusus untuk toko HP dengan tracking IMEI dan Serial Number</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Toko HP:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>IMEI & Serial Number Tracking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Catat dan lacak IMEI serta Serial Number setiap unit HP yang terjual</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Warranty Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola garansi dan riwayat perbaikan untuk setiap unit</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Accessories Inventory</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola stok aksesoris seperti case, charger, earphone, dll</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Trade-In Program</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola program tukar tambah HP dengan tracking kondisi unit</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Brand & Model Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola berbagai brand dan model HP dengan spesifikasi lengkap</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Service HP & Gadget</h2>
                <p style="opacity: 0.9;">Sistem manajemen service center untuk perbaikan HP dan gadget</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Service HP:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Service Ticket System</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Buat tiket service dengan tracking status perbaikan</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Diagnostic & Repair Tracking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Catat hasil diagnosa, kerusakan, dan biaya perbaikan</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Spare Parts Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola stok spare part seperti LCD, battery, IC, dll</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Customer Notification</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Notifikasi otomatis via SMS/WA saat HP siap diambil</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Warranty Tracking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tracking garansi service dan klaim warranty</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-car"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Bengkel Mobil & Motor</h2>
                <p style="opacity: 0.9;">Sistem manajemen bengkel untuk service kendaraan bermotor</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Bengkel:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Service Booking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Sistem booking untuk service berkala dan perbaikan</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Vehicle History</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Riwayat service lengkap untuk setiap kendaraan</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Spare Parts Inventory</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola stok spare part seperti oli, filter, ban, dll</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Service Package</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Paket service seperti tune-up, ganti oli, dll</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Mechanic Assignment</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Assign mekanik untuk setiap job service</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-pills"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Apotek & Toko Obat</h2>
                <p style="opacity: 0.9;">Sistem POS untuk apotek dengan tracking obat dan resep</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Apotek:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Prescription Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola resep dokter dan validasi obat</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Expiry Date Tracking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Alert untuk obat yang mendekati tanggal kadaluarsa</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Drug Category Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kategorisasi obat berdasarkan jenis dan fungsi</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>BPOM & Batch Number</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tracking nomor BPOM dan batch untuk setiap obat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-tshirt"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Fashion & Clothing</h2>
                <p style="opacity: 0.9;">Sistem POS untuk toko fashion dengan manajemen size dan variant</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Fashion:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Size & Variant Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola ukuran (S, M, L, XL) dan variant warna</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Seasonal Collection</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola koleksi berdasarkan musim dan kategori</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Return & Exchange</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Sistem return dan tukar barang dengan mudah</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Lookbook Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola foto produk dan styling untuk display</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-laptop"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Toko Elektronik</h2>
                <p style="opacity: 0.9;">Sistem POS untuk toko elektronik dengan tracking garansi dan service</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Toko Elektronik:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Warranty Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tracking garansi untuk setiap produk elektronik</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Serial Number Tracking</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Catat serial number untuk tracking produk</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Installation Service</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola layanan instalasi dan setup produk</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Brand & Category</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola berbagai brand dan kategori elektronik</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="solution-card">
        <div class="solution-header">
            <div class="solution-icon">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">Toko Buku & Alat Tulis</h2>
                <p style="opacity: 0.9;">Sistem POS untuk toko buku dengan manajemen kategori dan penerbit</p>
            </div>
        </div>
        <div class="solution-content">
            <h3 style="margin-bottom: 1rem; color: #1f2937;">Fitur Khusus Toko Buku:</h3>
            <div class="solution-features">
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>ISBN Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Tracking ISBN untuk setiap buku</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Publisher & Author</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola data penerbit dan penulis</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Category Management</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kategorisasi buku berdasarkan genre dan subjek</p>
                    </div>
                </div>
                <div class="solution-feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Stationery Inventory</strong>
                        <p style="color: #6b7280; margin-top: 0.25rem;">Kelola stok alat tulis dan perlengkapan sekolah</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Temukan solusi yang tepat untuk bisnis Anda</h2>
        <p>Hubungi kami untuk konsultasi gratis</p>
        <a href="{{ route('contact') }}" class="btn-cta">Hubungi Kami</a>
    </div>
</section>
@endsection

