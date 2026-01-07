<?php

/**
 * Informasi lengkap fitur-fitur untuk setiap modul
 * Digunakan untuk landing page detail modul
 */

return [
    'Essentials' => [
        'name' => 'Essentials',
        'display_name' => 'Modul Essentials',
        'tagline' => 'Fitur penting untuk manajemen bisnis harian dan sumber daya manusia',
        'description' => 'Modul Essentials menyediakan fitur-fitur penting untuk mengelola operasional bisnis harian dan sumber daya manusia. Dengan modul ini, Anda dapat mengelola absensi karyawan, shift kerja, cuti, payroll, dan berbagai fitur HR lainnya secara terintegrasi dengan sistem POS Anda.',
        'icon' => 'fa-check-circle',
        'color' => '#43e97b',
        'features' => [
            [
                'title' => 'Manajemen Absensi Karyawan',
                'description' => 'Sistem absensi lengkap dengan clock in/clock out, tracking jam kerja, dan laporan kehadiran. Mendukung shift kerja, lokasi absensi, dan integrasi dengan fingerprint/face recognition.',
                'icon' => 'fa-clock'
            ],
            [
                'title' => 'Manajemen Cuti & Izin',
                'description' => 'Kelola cuti karyawan dengan berbagai jenis cuti (tahunan, sakit, izin, dll). Sistem approval cuti, tracking sisa cuti, dan notifikasi otomatis untuk manajer.',
                'icon' => 'fa-calendar-alt'
            ],
            [
                'title' => 'Sistem Payroll',
                'description' => 'Hitung gaji karyawan secara otomatis dengan berbagai komponen (gaji pokok, tunjangan, potongan). Generate slip gaji, laporan payroll, dan integrasi dengan sistem akuntansi.',
                'icon' => 'fa-money-bill-wave'
            ],
            [
                'title' => 'Manajemen Departemen & Jabatan',
                'description' => 'Organisasi struktur perusahaan dengan departemen dan jabatan. Assign karyawan ke departemen, tracking hierarki organisasi, dan laporan per departemen.',
                'icon' => 'fa-sitemap'
            ],
            [
                'title' => 'To-Do List & Task Management',
                'description' => 'Kelola tugas dan proyek tim dengan sistem to-do list. Assign tugas ke karyawan, tracking progress, komentar, dan notifikasi deadline.',
                'icon' => 'fa-tasks'
            ],
            [
                'title' => 'Dokumen & Memo',
                'description' => 'Manajemen dokumen internal perusahaan, memo, dan file sharing. Upload, share, dan organize dokumen dengan kategori dan akses kontrol.',
                'icon' => 'fa-file-alt'
            ],
            [
                'title' => 'Pesan Internal',
                'description' => 'Sistem messaging internal untuk komunikasi antar karyawan. Chat real-time, group chat, dan notifikasi pesan baru.',
                'icon' => 'fa-comments'
            ],
            [
                'title' => 'Reminder & Notifikasi',
                'description' => 'Sistem reminder untuk tugas, meeting, dan event penting. Notifikasi email dan in-app untuk memastikan tidak ada yang terlewat.',
                'icon' => 'fa-bell'
            ],
            [
                'title' => 'Laporan HR Lengkap',
                'description' => 'Berbagai laporan HR seperti laporan absensi, laporan cuti, laporan payroll, dan analisis produktivitas karyawan.',
                'icon' => 'fa-chart-bar'
            ],
            [
                'title' => 'Dashboard HRM',
                'description' => 'Dashboard khusus untuk HR dengan overview kehadiran, cuti, payroll, dan statistik karyawan secara real-time.',
                'icon' => 'fa-tachometer-alt'
            ]
        ],
        'benefits' => [
            'Meningkatkan efisiensi manajemen SDM',
            'Mengurangi kesalahan perhitungan payroll',
            'Meningkatkan transparansi absensi dan cuti',
            'Memudahkan tracking produktivitas karyawan',
            'Terintegrasi penuh dengan sistem POS'
        ],
        'use_cases' => [
            'Bisnis retail yang memiliki banyak karyawan',
            'Perusahaan yang membutuhkan sistem absensi terstruktur',
            'Bisnis yang ingin mengotomatisasi payroll',
            'Perusahaan yang membutuhkan manajemen cuti yang baik'
        ]
    ],
    
    'Accounting' => [
        'name' => 'Accounting',
        'display_name' => 'Modul Akuntansi',
        'tagline' => 'Sistem akuntansi lengkap terintegrasi dengan POS',
        'description' => 'Modul Akuntansi menyediakan sistem akuntansi lengkap yang terintegrasi dengan POS Anda. Dengan modul ini, Anda dapat mengelola jurnal umum, buku besar, laporan keuangan, neraca, dan laporan laba rugi secara otomatis dari transaksi POS.',
        'icon' => 'fa-calculator',
        'color' => '#667eea',
        'features' => [
            [
                'title' => 'Jurnal Umum',
                'description' => 'Pencatatan transaksi keuangan dengan sistem double-entry bookkeeping. Input jurnal manual, jurnal otomatis dari transaksi POS, dan posting ke buku besar.',
                'icon' => 'fa-book'
            ],
            [
                'title' => 'Buku Besar',
                'description' => 'Buku besar untuk semua akun dengan detail transaksi. Filter berdasarkan periode, akun, dan kategori. Export ke Excel untuk analisis lebih lanjut.',
                'icon' => 'fa-book-open'
            ],
            [
                'title' => 'Chart of Accounts',
                'description' => 'Manajemen chart of accounts yang fleksibel dengan hierarki akun. Kategori akun aset, kewajiban, ekuitas, pendapatan, dan beban.',
                'icon' => 'fa-list-ul'
            ],
            [
                'title' => 'Neraca (Balance Sheet)',
                'description' => 'Laporan neraca keuangan dengan posisi aset, kewajiban, dan ekuitas. Tersedia untuk periode tertentu dengan perbandingan periode sebelumnya.',
                'icon' => 'fa-balance-scale'
            ],
            [
                'title' => 'Laporan Laba Rugi',
                'description' => 'Laporan laba rugi komprehensif dengan detail pendapatan dan beban. Analisis profitabilitas bisnis dengan berbagai periode dan perbandingan.',
                'icon' => 'fa-chart-line'
            ],
            [
                'title' => 'Laporan Arus Kas',
                'description' => 'Tracking arus kas masuk dan keluar dengan kategori operasi, investasi, dan pendanaan. Identifikasi pola cash flow bisnis Anda.',
                'icon' => 'fa-money-bill-wave'
            ],
            [
                'title' => 'Integrasi Otomatis dengan POS',
                'description' => 'Semua transaksi penjualan, pembelian, dan pengeluaran otomatis tercatat dalam sistem akuntansi. Tidak perlu input manual untuk transaksi POS.',
                'icon' => 'fa-sync'
            ],
            [
                'title' => 'Rekonsiliasi Bank',
                'description' => 'Fitur rekonsiliasi bank untuk mencocokkan transaksi bank dengan catatan akuntansi. Identifikasi perbedaan dan lakukan penyesuaian.',
                'icon' => 'fa-university'
            ],
            [
                'title' => 'Laporan Keuangan Lainnya',
                'description' => 'Berbagai laporan keuangan seperti trial balance, perubahan ekuitas, dan laporan keuangan konsolidasi untuk multi-lokasi.',
                'icon' => 'fa-file-invoice-dollar'
            ],
            [
                'title' => 'Export & Print Laporan',
                'description' => 'Export semua laporan ke Excel, PDF, atau format lainnya. Print laporan dengan format profesional untuk keperluan audit dan pelaporan.',
                'icon' => 'fa-file-export'
            ]
        ],
        'benefits' => [
            'Akuntansi otomatis dari transaksi POS',
            'Laporan keuangan real-time dan akurat',
            'Memenuhi standar akuntansi yang berlaku',
            'Memudahkan proses audit dan pelaporan',
            'Analisis keuangan yang lebih mendalam'
        ],
        'use_cases' => [
            'Bisnis yang membutuhkan laporan keuangan formal',
            'Perusahaan yang akan diaudit',
            'Bisnis yang ingin tracking keuangan lebih detail',
            'Perusahaan multi-lokasi yang butuh konsolidasi'
        ]
    ],
    
    'Project' => [
        'name' => 'Project',
        'display_name' => 'Modul Manajemen Proyek',
        'tagline' => 'Kelola proyek dan tugas tim dengan mudah',
        'description' => 'Modul Project membantu Anda mengelola proyek bisnis dari awal hingga selesai. Dengan fitur perencanaan proyek, penugasan tugas, tracking progress, dan laporan proyek yang komprehensif.',
        'icon' => 'fa-project-diagram',
        'color' => '#764ba2',
        'features' => [
            [
                'title' => 'Manajemen Proyek',
                'description' => 'Buat dan kelola proyek dengan informasi lengkap seperti nama, deskripsi, tanggal mulai/akhir, budget, dan status. Kategorikan proyek berdasarkan jenis atau klien.',
                'icon' => 'fa-folder-open'
            ],
            [
                'title' => 'Task Management',
                'description' => 'Buat tugas dalam proyek dengan assign ke anggota tim. Set priority, deadline, dan tracking progress. Sistem kanban board untuk visualisasi tugas.',
                'icon' => 'fa-tasks'
            ],
            [
                'title' => 'Time Tracking',
                'description' => 'Tracking waktu yang dihabiskan untuk setiap tugas atau proyek. Clock in/out untuk tugas, laporan waktu kerja, dan analisis produktivitas.',
                'icon' => 'fa-stopwatch'
            ],
            [
                'title' => 'Team Collaboration',
                'description' => 'Kolaborasi tim dengan komentar pada tugas, file sharing, dan notifikasi real-time. Diskusi proyek dan update progress secara transparan.',
                'icon' => 'fa-users'
            ],
            [
                'title' => 'Budget & Cost Tracking',
                'description' => 'Tracking budget proyek dan biaya aktual. Bandingkan budget vs actual, identifikasi over-budget, dan laporan keuangan proyek.',
                'icon' => 'fa-dollar-sign'
            ],
            [
                'title' => 'Gantt Chart',
                'description' => 'Visualisasi timeline proyek dengan Gantt chart. Lihat dependencies antar tugas, timeline proyek, dan identifikasi bottleneck.',
                'icon' => 'fa-calendar-alt'
            ],
            [
                'title' => 'Milestone Tracking',
                'description' => 'Set milestone penting dalam proyek dan tracking pencapaiannya. Notifikasi saat milestone tercapai atau terlewat deadline.',
                'icon' => 'fa-flag-checkered'
            ],
            [
                'title' => 'Laporan Proyek',
                'description' => 'Berbagai laporan proyek seperti progress report, budget report, time report, dan performance report. Export untuk presentasi ke klien.',
                'icon' => 'fa-chart-pie'
            ],
            [
                'title' => 'File & Document Management',
                'description' => 'Upload dan kelola dokumen proyek seperti proposal, kontrak, design, dan file lainnya. Version control dan akses kontrol.',
                'icon' => 'fa-file-upload'
            ],
            [
                'title' => 'Dashboard Proyek',
                'description' => 'Dashboard overview semua proyek dengan status, progress, budget, dan timeline. Quick access ke proyek aktif dan prioritas.',
                'icon' => 'fa-tachometer-alt'
            ]
        ],
        'benefits' => [
            'Meningkatkan efisiensi manajemen proyek',
            'Tracking progress proyek secara real-time',
            'Meningkatkan kolaborasi tim',
            'Kontrol budget dan biaya proyek',
            'Laporan proyek yang profesional'
        ],
        'use_cases' => [
            'Agency yang mengelola multiple proyek klien',
            'Perusahaan konstruksi atau development',
            'Tim yang bekerja dengan deadline ketat',
            'Bisnis yang perlu tracking ROI proyek'
        ]
    ],
    
    'Repair' => [
        'name' => 'Repair',
        'display_name' => 'Modul Service Center',
        'tagline' => 'Sistem lengkap untuk bisnis service center dan perbaikan',
        'description' => 'Modul Repair dirancang khusus untuk bisnis service center yang menawarkan layanan perbaikan dan maintenance. Kelola job sheet perbaikan, tracking status, manajemen teknisi, dan laporan servis secara profesional.',
        'icon' => 'fa-tools',
        'color' => '#f093fb',
        'features' => [
            [
                'title' => 'Job Sheet Management',
                'description' => 'Buat dan kelola job sheet perbaikan dengan informasi lengkap seperti customer, device, masalah, teknisi, dan estimasi biaya. Tracking status dari masuk hingga selesai.',
                'icon' => 'fa-clipboard-list'
            ],
            [
                'title' => 'Status Tracking',
                'description' => 'Tracking status perbaikan real-time: Pending, In Progress, Waiting Parts, Testing, Completed, Delivered. Notifikasi otomatis ke customer saat status berubah.',
                'icon' => 'fa-sync-alt'
            ],
            [
                'title' => 'Technician Management',
                'description' => 'Assign teknisi ke job sheet, tracking workload teknisi, rating performance, dan laporan produktivitas teknisi per periode.',
                'icon' => 'fa-user-cog'
            ],
            [
                'title' => 'Parts & Inventory',
                'description' => 'Kelola spare parts dan inventory untuk perbaikan. Tracking penggunaan parts, stok parts, dan auto-deduct dari inventory saat perbaikan selesai.',
                'icon' => 'fa-boxes'
            ],
            [
                'title' => 'Cost Estimation',
                'description' => 'Buat estimasi biaya perbaikan dengan breakdown biaya service, parts, dan lainnya. Approval dari customer sebelum mulai perbaikan.',
                'icon' => 'fa-calculator'
            ],
            [
                'title' => 'Invoice & Payment',
                'description' => 'Generate invoice perbaikan dengan detail biaya. Tracking pembayaran, deposit, dan outstanding. Integrasi dengan sistem POS untuk pembayaran.',
                'icon' => 'fa-file-invoice-dollar'
            ],
            [
                'title' => 'Warranty Management',
                'description' => 'Kelola garansi perbaikan dengan tracking periode garansi, jenis garansi, dan history perbaikan sebelumnya. Notifikasi saat garansi akan habis.',
                'icon' => 'fa-shield-alt'
            ],
            [
                'title' => 'Customer Communication',
                'description' => 'Komunikasi dengan customer melalui SMS/WhatsApp untuk update status perbaikan, notifikasi selesai, dan reminder untuk mengambil device.',
                'icon' => 'fa-comments'
            ],
            [
                'title' => 'Reports & Analytics',
                'description' => 'Laporan lengkap seperti laporan perbaikan per periode, revenue per teknisi, most repaired devices, customer history, dan profit analysis.',
                'icon' => 'fa-chart-bar'
            ],
            [
                'title' => 'Multi-Location Support',
                'description' => 'Support untuk multiple service center dengan tracking perbaikan per lokasi, transfer job antar lokasi, dan laporan konsolidasi.',
                'icon' => 'fa-map-marker-alt'
            ]
        ],
        'benefits' => [
            'Meningkatkan efisiensi operasional service center',
            'Tracking status perbaikan yang transparan',
            'Meningkatkan kepuasan customer',
            'Kontrol inventory spare parts yang lebih baik',
            'Analisis profitabilitas per jenis perbaikan'
        ],
        'use_cases' => [
            'Service center handphone dan gadget',
            'Bengkel motor dan mobil',
            'Service center elektronik',
            'Workshop perbaikan umum'
        ]
    ],
    
    'AssetManagement' => [
        'name' => 'AssetManagement',
        'display_name' => 'Modul Manajemen Aset',
        'tagline' => 'Kelola semua aset perusahaan dengan mudah dan terstruktur',
        'description' => 'Modul Asset Management membantu Anda melacak, memantau, dan mengelola semua aset perusahaan termasuk inventaris, peralatan, kendaraan, dan properti. Dilengkapi dengan fitur depresiasi, maintenance schedule, dan laporan aset lengkap.',
        'icon' => 'fa-building',
        'color' => '#4facfe',
        'features' => [
            [
                'title' => 'Asset Registration',
                'description' => 'Registrasi aset dengan informasi lengkap seperti nama, kategori, lokasi, nilai, tanggal pembelian, dan foto. Barcode/QR code untuk tracking mudah.',
                'icon' => 'fa-plus-circle'
            ],
            [
                'title' => 'Asset Categories',
                'description' => 'Kategorikan aset berdasarkan jenis seperti IT Equipment, Furniture, Vehicle, Machinery, dll. Hierarki kategori untuk organisasi yang lebih baik.',
                'icon' => 'fa-tags'
            ],
            [
                'title' => 'Depreciation Management',
                'description' => 'Hitung depresiasi aset otomatis dengan berbagai metode (straight-line, declining balance, dll). Tracking nilai buku aset dan laporan depresiasi.',
                'icon' => 'fa-chart-line-down'
            ],
            [
                'title' => 'Maintenance Schedule',
                'description' => 'Jadwalkan maintenance rutin untuk aset dengan reminder otomatis. Tracking history maintenance, biaya maintenance, dan next service date.',
                'icon' => 'fa-calendar-check'
            ],
            [
                'title' => 'Asset Transfer',
                'description' => 'Transfer aset antar lokasi atau departemen dengan approval workflow. Tracking history transfer dan current location aset.',
                'icon' => 'fa-exchange-alt'
            ],
            [
                'title' => 'Asset Disposal',
                'description' => 'Kelola disposal aset dengan alasan, approval, dan dokumentasi. Tracking gain/loss dari disposal dan update status aset.',
                'icon' => 'fa-trash-alt'
            ],
            [
                'title' => 'Asset Valuation',
                'description' => 'Valuasi aset dengan berbagai metode dan tracking perubahan nilai. Laporan nilai aset per kategori, lokasi, atau periode.',
                'icon' => 'fa-dollar-sign'
            ],
            [
                'title' => 'Barcode/QR Code',
                'description' => 'Generate barcode atau QR code untuk setiap aset. Scan untuk quick access informasi aset, update status, atau transfer.',
                'icon' => 'fa-barcode'
            ],
            [
                'title' => 'Asset Reports',
                'description' => 'Berbagai laporan aset seperti asset register, depreciation report, maintenance report, disposal report, dan asset valuation report.',
                'icon' => 'fa-file-alt'
            ],
            [
                'title' => 'Dashboard & Analytics',
                'description' => 'Dashboard overview aset dengan total nilai, jumlah aset per kategori, maintenance due, dan statistik lainnya. Visualisasi dengan charts.',
                'icon' => 'fa-tachometer-alt'
            ]
        ],
        'benefits' => [
            'Tracking aset yang akurat dan real-time',
            'Mengurangi kehilangan aset',
            'Optimasi penggunaan aset',
            'Compliance dengan standar akuntansi',
            'Perencanaan maintenance yang lebih baik'
        ],
        'use_cases' => [
            'Perusahaan dengan banyak aset tetap',
            'Bisnis yang perlu tracking IT equipment',
            'Perusahaan dengan multiple lokasi',
            'Organisasi yang perlu audit aset rutin'
        ]
    ],
    
    'ProductCatalogue' => [
        'name' => 'ProductCatalogue',
        'display_name' => 'Modul Katalog Produk Digital',
        'tagline' => 'Tampilkan produk Anda secara profesional dengan katalog digital',
        'description' => 'Modul Product Catalogue memungkinkan Anda membuat katalog produk digital yang menarik dengan gambar, deskripsi, dan informasi lengkap. Cocok untuk menampilkan produk kepada pelanggan secara digital, baik melalui tablet di toko maupun website.',
        'icon' => 'fa-book',
        'color' => '#fa709a',
        'features' => [
            [
                'title' => 'Digital Catalog Creation',
                'description' => 'Buat katalog produk digital dengan layout yang menarik. Upload gambar produk, tambahkan deskripsi, spesifikasi, dan informasi harga. Multiple kategori dan sub-kategori.',
                'icon' => 'fa-images'
            ],
            [
                'title' => 'Product Showcase',
                'description' => 'Tampilkan produk dengan galeri foto, zoom image, dan multiple views. Highlight produk bestseller, new arrival, atau produk promo.',
                'icon' => 'fa-star'
            ],
            [
                'title' => 'Search & Filter',
                'description' => 'Fitur pencarian produk yang powerful dengan filter berdasarkan kategori, harga, brand, atau atribut lainnya. Quick search untuk customer.',
                'icon' => 'fa-search'
            ],
            [
                'title' => 'Multi-Language Support',
                'description' => 'Support multiple bahasa untuk katalog. Tampilkan produk dalam bahasa yang berbeda sesuai preferensi customer atau lokasi.',
                'icon' => 'fa-language'
            ],
            [
                'title' => 'QR Code Integration',
                'description' => 'Generate QR code untuk setiap produk. Customer scan QR code untuk melihat detail produk, spesifikasi, atau langsung order.',
                'icon' => 'fa-qrcode'
            ],
            [
                'title' => 'Mobile Responsive',
                'description' => 'Katalog yang responsive untuk mobile, tablet, dan desktop. Optimal viewing experience di semua device.',
                'icon' => 'fa-mobile-alt'
            ],
            [
                'title' => 'Integration with POS',
                'description' => 'Integrasi langsung dengan produk di POS. Update harga, stok, dan informasi produk otomatis tersinkronisasi.',
                'icon' => 'fa-sync'
            ],
            [
                'title' => 'Customizable Templates',
                'description' => 'Berbagai template katalog yang dapat disesuaikan. Customize warna, font, layout sesuai brand identity bisnis Anda.',
                'icon' => 'fa-palette'
            ],
            [
                'title' => 'Print Catalog',
                'description' => 'Export katalog ke PDF untuk print atau share. Generate catalog booklet dengan layout profesional.',
                'icon' => 'fa-print'
            ],
            [
                'title' => 'Analytics & Insights',
                'description' => 'Tracking view produk, popular products, dan customer behavior. Analisis produk mana yang paling banyak dilihat.',
                'icon' => 'fa-chart-line'
            ]
        ],
        'benefits' => [
            'Meningkatkan customer experience',
            'Mengurangi kebutuhan katalog fisik',
            'Update produk lebih mudah dan cepat',
            'Meningkatkan penjualan dengan visualisasi yang menarik',
            'Eco-friendly dengan mengurangi kertas'
        ],
        'use_cases' => [
            'Retail dengan banyak produk',
            'Showroom furniture atau elektronik',
            'Restaurant dengan menu digital',
            'Bisnis yang ingin go digital'
        ]
    ],
    
    'Connector' => [
        'name' => 'Connector',
        'display_name' => 'Modul API & Integrasi',
        'tagline' => 'Integrasikan POS dengan sistem eksternal melalui REST API',
        'description' => 'Modul Connector menyediakan REST API yang lengkap untuk mengintegrasikan POS Anda dengan aplikasi lain, website, atau sistem pihak ketiga. Dengan modul ini, Anda dapat melakukan sinkronisasi data, integrasi payment gateway, atau membangun aplikasi custom.',
        'icon' => 'fa-plug',
        'color' => '#30cfd0',
        'features' => [
            [
                'title' => 'REST API Endpoints',
                'description' => 'Lengkap REST API endpoints untuk semua fitur POS seperti products, sales, purchases, customers, inventory, dan lainnya. Dokumentasi API yang lengkap.',
                'icon' => 'fa-code'
            ],
            [
                'title' => 'API Authentication',
                'description' => 'Sistem autentikasi API yang aman dengan API keys, OAuth, atau token-based authentication. Rate limiting dan security best practices.',
                'icon' => 'fa-key'
            ],
            [
                'title' => 'Webhook Support',
                'description' => 'Webhook untuk real-time notifications saat ada event penting seperti new sale, low stock, atau payment received. Integrasi dengan sistem eksternal.',
                'icon' => 'fa-bell'
            ],
            [
                'title' => 'Data Synchronization',
                'description' => 'Sinkronisasi data dua arah dengan sistem eksternal. Sync products, customers, sales, dan inventory secara real-time atau scheduled.',
                'icon' => 'fa-sync'
            ],
            [
                'title' => 'Third-Party Integration',
                'description' => 'Pre-built integration dengan platform populer seperti WooCommerce, Shopify, accounting software, atau payment gateway. Easy setup dan configuration.',
                'icon' => 'fa-link'
            ],
            [
                'title' => 'Custom API Development',
                'description' => 'Fleksibilitas untuk develop custom API endpoints sesuai kebutuhan bisnis. Support untuk custom business logic dan data transformation.',
                'icon' => 'fa-cogs'
            ],
            [
                'title' => 'API Documentation',
                'description' => 'Dokumentasi API yang lengkap dengan examples, code samples, dan testing tools. Swagger/OpenAPI documentation untuk developer-friendly.',
                'icon' => 'fa-book'
            ],
            [
                'title' => 'API Monitoring',
                'description' => 'Monitoring API usage, performance, dan error tracking. Analytics untuk melihat API calls, response time, dan usage patterns.',
                'icon' => 'fa-chart-area'
            ],
            [
                'title' => 'Rate Limiting & Security',
                'description' => 'Rate limiting untuk mencegah abuse, IP whitelisting, dan security features seperti CORS, encryption, dan request validation.',
                'icon' => 'fa-shield-alt'
            ],
            [
                'title' => 'Developer Tools',
                'description' => 'Tools untuk developer seperti API testing interface, request/response logging, dan sandbox environment untuk testing.',
                'icon' => 'fa-tools'
            ]
        ],
        'benefits' => [
            'Integrasi dengan sistem eksternal',
            'Membangun aplikasi custom',
            'Automasi workflow bisnis',
            'Sinkronisasi data real-time',
            'Scalability untuk growth bisnis'
        ],
        'use_cases' => [
            'Bisnis yang perlu integrasi dengan website',
            'Perusahaan dengan multiple systems',
            'Developer yang ingin build custom app',
            'Bisnis yang perlu automasi workflow'
        ]
    ],
    
    'Commissions' => [
        'name' => 'Commissions',
        'display_name' => 'Modul Komisi Penjualan',
        'tagline' => 'Hitung dan kelola komisi penjualan secara otomatis',
        'description' => 'Modul Commissions membantu Anda menghitung dan mengelola komisi penjualan secara otomatis berdasarkan target, penjualan aktual, atau kriteria lainnya. Modul ini membantu meningkatkan motivasi tim penjualan dan transparansi komisi.',
        'icon' => 'fa-hand-holding-usd',
        'color' => '#fad961',
        'features' => [
            [
                'title' => 'Commission Rules',
                'description' => 'Setup rules komisi yang fleksibel berdasarkan persentase penjualan, target achievement, tier system, atau fixed amount. Multiple rules untuk berbagai skenario.',
                'icon' => 'fa-sliders-h'
            ],
            [
                'title' => 'Sales Target Setting',
                'description' => 'Set target penjualan untuk salesperson per periode (harian, mingguan, bulanan). Tracking achievement vs target dan auto-calculate bonus.',
                'icon' => 'fa-bullseye'
            ],
            [
                'title' => 'Automatic Calculation',
                'description' => 'Hitung komisi otomatis dari setiap transaksi penjualan. Real-time calculation berdasarkan rules yang sudah ditetapkan.',
                'icon' => 'fa-calculator'
            ],
            [
                'title' => 'Tier Commission System',
                'description' => 'Sistem komisi tier dengan rate berbeda berdasarkan volume penjualan. Semakin tinggi penjualan, semakin tinggi rate komisi.',
                'icon' => 'fa-layer-group'
            ],
            [
                'title' => 'Product-Based Commission',
                'description' => 'Set komisi berbeda per produk atau kategori produk. Prioritaskan produk tertentu dengan komisi lebih tinggi.',
                'icon' => 'fa-box'
            ],
            [
                'title' => 'Team Commission',
                'description' => 'Komisi untuk tim dengan distribusi ke anggota tim. Calculate komisi berdasarkan kontribusi masing-masing anggota.',
                'icon' => 'fa-users'
            ],
            [
                'title' => 'Commission Reports',
                'description' => 'Laporan komisi lengkap per salesperson, periode, atau produk. Detail breakdown komisi dan export untuk payroll.',
                'icon' => 'fa-file-invoice-dollar'
            ],
            [
                'title' => 'Approval Workflow',
                'description' => 'Workflow approval untuk komisi sebelum dibayar. Multi-level approval untuk komisi besar atau special cases.',
                'icon' => 'fa-check-circle'
            ],
            [
                'title' => 'Payment Tracking',
                'description' => 'Tracking pembayaran komisi dengan status paid, pending, atau overdue. Integration dengan payroll system.',
                'icon' => 'fa-money-check-alt'
            ],
            [
                'title' => 'Dashboard & Analytics',
                'description' => 'Dashboard komisi dengan overview total komisi, top performers, dan trends. Analytics untuk optimasi commission structure.',
                'icon' => 'fa-chart-pie'
            ]
        ],
        'benefits' => [
            'Meningkatkan motivasi sales team',
            'Transparansi perhitungan komisi',
            'Mengurangi kesalahan manual',
            'Fair distribution komisi',
            'Analisis performance sales yang lebih baik'
        ],
        'use_cases' => [
            'Bisnis dengan sales team besar',
            'Perusahaan yang perlu tracking komisi',
            'Bisnis dengan multiple sales channels',
            'Perusahaan yang ingin meningkatkan sales'
        ]
    ]
];

