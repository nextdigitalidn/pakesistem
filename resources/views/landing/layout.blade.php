<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'PakeSISTEM - Sistem POS dan Aplikasi Kasir Modern untuk Bisnis di Indonesia. Kelola penjualan, stok, dan operasional usaha Anda dengan mudah. Cocok untuk Restoran, Kedai Kopi, Retail, dan berbagai jenis bisnis.')">
    <meta name="keywords" content="sistem pos, aplikasi kasir, software kasir, pos indonesia, kasir online, manajemen toko, sistem kasir restoran, aplikasi kasir kedai kopi, software retail, pos system indonesia">
    <meta name="author" content="PakeSISTEM">
    <meta name="language" content="Indonesian">
    <meta name="geo.region" content="ID">
    <meta name="geo.placename" content="Jakarta, Indonesia">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <title>@yield('title', 'PakeSISTEM - Sistem POS dan Aplikasi Kasir Modern untuk Bisnis Indonesia')</title>
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'PakeSISTEM - Sistem POS dan Aplikasi Kasir Modern')">
    <meta property="og:description" content="@yield('description', 'Sistem POS dan Aplikasi Kasir Modern untuk Bisnis di Indonesia. Kelola penjualan, stok, dan operasional usaha Anda dengan mudah.')">
    <meta property="og:image" content="{{ asset('img/logo.svg') }}">
    <meta property="og:locale" content="id_ID">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'PakeSISTEM - Sistem POS dan Aplikasi Kasir Modern')">
    <meta property="twitter:description" content="@yield('description', 'Sistem POS dan Aplikasi Kasir Modern untuk Bisnis di Indonesia.')">
    <meta property="twitter:image" content="{{ asset('img/logo.svg') }}">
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
            width: 100%;
            max-width: 100vw;
        }
        
        html {
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
        }
        
        * {
            max-width: 100%;
        }
        
        img, video, iframe {
            max-width: 100%;
            height: auto;
        }

        /* Header & Navigation - Simple Layout */
        .navbar {
            position: relative;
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
            display: flex;
            align-items: center;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }
        
        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 0;
            transition: color 0.3s;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #10b981;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover {
            color: #10b981;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .btn-nav {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }
        
        .btn-nav-secondary {
            background: transparent;
            color: #333;
            border: 1px solid #e5e7eb;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .btn-nav-secondary:hover {
            border-color: #10b981;
            color: #10b981;
        }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
            padding: 0.5rem;
        }
        
        /* Mobile Layout */
        @media (max-width: 968px) {
            .nav-menu {
                display: none;
            }
            
            .nav-actions {
                display: none;
            }
            
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .logo img {
                height: 40px;
            }
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }

        /* Mobile: Logo lebih kecil */
        @media (max-width: 768px) {
            .logo img {
                height: 45px;
            }
            .nav-container {
                padding: 0.75rem 1rem;
            }
            .navbar {
                padding: 0.5rem 0;
            }
        }

        .nav-menu {
            display: flex;
            gap: 0.5rem;
            list-style: none;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
            transition: color 0.3s;
            border-radius: 6px;
        }

        .nav-link:hover {
            color: #10b981;
            background: rgba(16, 185, 129, 0.1);
        }

        .nav-link.has-dropdown::after {
            content: '▼';
            font-size: 0.7rem;
            margin-left: 0.25rem;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 250px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 1rem 0;
            margin-top: 0.5rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .nav-item:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-section {
            padding: 0.5rem 0;
        }

        .dropdown-section-title {
            font-weight: 700;
            font-size: 0.85rem;
            color: #6b7280;
            text-transform: uppercase;
            padding: 0.5rem 1.5rem;
            margin-bottom: 0.5rem;
        }

        .dropdown-link {
            display: block;
            padding: 0.75rem 1.5rem;
            color: #333;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .dropdown-link:hover {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.1) 0%, transparent 100%);
            color: #10b981;
            padding-left: 2rem;
        }

        .btn-nav {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-left: 1rem;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-nav-secondary {
            background: transparent;
            color: #333;
            border: 1px solid #e5e7eb;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-nav-secondary:hover {
            border-color: #10b981;
            color: #10b981;
        }

        /* Mobile Menu - Hidden by default */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
            padding: 0.5rem;
            z-index: 1001;
            position: relative;
        }
        
        .mobile-menu-container {
            display: none;
        }
        
        .mobile-menu-overlay {
            display: none;
        }

        @media (max-width: 968px) {
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            /* Mobile Menu Container */
            .mobile-menu-container {
                position: fixed;
                top: 0;
                right: -100%;
                width: 85%;
                max-width: 400px;
                height: 100vh;
                background: white;
                box-shadow: -5px 0 20px rgba(0, 0, 0, 0.2);
                display: flex;
                flex-direction: column;
                transition: right 0.3s ease;
                z-index: 1000;
                overflow: hidden;
            }
            
            .mobile-menu-container.active {
                right: 0;
            }
            
            .mobile-menu-overlay {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }
            
            .mobile-menu-overlay.active {
                opacity: 1;
                visibility: visible;
            }
            
            /* Mobile menu width adjustments */
            @media (max-width: 480px) {
                .mobile-menu-container {
                    width: 90%;
                }
            }
            
            /* Hide desktop nav items in mobile */
            @media (max-width: 968px) {
                .nav-menu {
                    display: none;
                }
            }

            .nav-menu.active {
                right: 0;
            }


            /* Mobile Menu Content */
            .mobile-menu-content {
                flex: 1;
                padding: 1.5rem 0;
                overflow-y: auto;
                display: block;
                background: white;
            }

            .mobile-menu-content ul {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .nav-item {
                width: 100%;
                border-bottom: 1px solid #f3f4f6;
            }

            .nav-item:last-child {
                border-bottom: none;
            }

            .nav-link {
                width: 100%;
                padding: 1rem 1.5rem;
                border-radius: 0;
                justify-content: space-between;
                font-size: 1rem;
                font-weight: 500;
                color: #1f2937;
                display: flex;
                align-items: center;
                transition: background 0.2s, color 0.2s;
            }

            .nav-link:hover {
                background: #f9fafb;
                color: #10b981;
            }

            .nav-link.has-dropdown {
                position: relative;
            }

            .nav-link.has-dropdown::after {
                content: '▼';
                font-size: 0.7rem;
                color: #6b7280;
                margin-left: auto;
                transition: transform 0.3s;
                font-weight: normal;
            }

            .nav-item.active .nav-link.has-dropdown::after {
                transform: rotate(180deg);
            }

            .dropdown-menu {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: #f9fafb;
                margin: 0;
                padding: 0.5rem 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease, padding 0.3s ease;
            }

            .nav-item.active .dropdown-menu {
                max-height: 1000px;
                padding: 0.5rem 0;
            }

            .dropdown-section {
                padding: 0;
            }

            .dropdown-section-title {
                padding: 0.75rem 1.5rem 0.5rem;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: #6b7280;
            }

            .dropdown-link {
                padding: 0.75rem 1.5rem 0.75rem 2rem;
                font-size: 0.95rem;
                color: #4b5563;
                display: block;
                transition: background 0.2s, color 0.2s, padding-left 0.2s;
            }

            .dropdown-link:hover {
                background: #f3f4f6;
                color: #10b981;
                padding-left: 2.5rem;
            }


            /* Mobile Menu Actions */
            .mobile-menu-actions {
                padding: 1.5rem 1.5rem;
                background: white;
                display: flex !important;
                flex-direction: column;
                gap: 0.75rem;
                position: sticky;
                bottom: 0;
                flex-shrink: 0;
            }

            .btn-nav,
            .btn-nav-secondary {
                width: 100%;
                margin: 0;
                text-align: center;
                padding: 0.875rem 1.5rem;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.2s;
            }

            .btn-nav-secondary {
                order: 1;
                background: white;
                color: #10b981;
                border: 2px solid #10b981;
            }

            .btn-nav-secondary:hover {
                background: #f0fdf4;
                transform: translateY(-1px);
            }

            .btn-nav {
                order: 2;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
                border: none;
                box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
            }

            .btn-nav:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            }

            /* Mobile menu overlay */
            .mobile-menu-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .mobile-menu-overlay.active {
                display: block;
                opacity: 1;
            }
        }

        @media (max-width: 480px) {
            .nav-container {
                padding: 0.5rem 0.75rem;
            }
            .logo img {
                height: 40px;
            }
            .nav-menu {
                width: 90%;
                padding: 4rem 1.5rem 2rem;
            }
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

        /* Mobile: Section adjustments */
        @media (max-width: 768px) {
            .section {
                padding: 3rem 1.5rem;
            }
            .section-title {
                font-size: 1.75rem;
                margin-bottom: 0.75rem;
            }
            .section-subtitle {
                font-size: 1rem;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 480px) {
            .section {
                padding: 2rem 1rem;
            }
            .section-title {
                font-size: 1.5rem;
            }
            .section-subtitle {
                font-size: 0.95rem;
            }
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: white;
            padding: 4rem 2rem 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        @media (max-width: 968px) {
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        .footer-section {
            display: flex;
            flex-direction: column;
        }

        .footer-section h4 {
            margin-bottom: 1rem;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            letter-spacing: 0.5px;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.625rem;
        }

        .footer-section ul li:last-child {
            margin-bottom: 0;
        }

        .footer-section a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.3s;
            font-size: 0.875rem;
            line-height: 1.5;
            display: inline-block;
        }

        .footer-section a:hover {
            color: #10b981;
        }

        .footer-bottom {
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 2.5rem;
            border-top: 1px solid #374151;
        }

        .footer-bottom-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            align-items: center;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s;
            white-space: nowrap;
        }

        .footer-links a:hover {
            color: #10b981;
        }

        .footer-links span {
            color: #4b5563;
            font-size: 0.875rem;
        }

        .footer-copyright {
            text-align: center;
            color: #9ca3af;
            font-size: 0.875rem;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .social-links a {
            width: 44px;
            height: 44px;
            background: #374151;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
            font-size: 1.1rem;
        }

        .social-links a:hover {
            background: #10b981;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        /* Footer Logo Mobile */
        .footer-logo-mobile {
            display: none;
        }
        
        .footer-logo-link {
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .footer-logo-img {
            height: 60px;
            width: auto;
            filter: brightness(0) invert(1);
        }

        /* Mobile: Footer adjustments - MokaPOS Style */
        @media (max-width: 768px) {
            .footer {
                padding: 3rem 1.5rem 2rem;
            }
            .footer-content {
                grid-template-columns: 1fr;
                gap: 0;
                margin-bottom: 2rem;
            }
            .footer-logo-mobile {
                display: block;
                text-align: center;
                margin-bottom: 2rem;
            }
            .footer-section {
                text-align: center;
                margin-bottom: 2rem;
            }
            .footer-section:last-of-type {
                margin-bottom: 0;
            }
            .footer-section h4 {
                margin-bottom: 1rem;
                font-size: 0.9rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-weight: 600;
            }
            .footer-section ul {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
            }
            .footer-section ul li {
                margin-bottom: 0;
            }
            .footer-section a {
                font-size: 0.875rem;
                color: #9ca3af;
            }
            .social-links {
                justify-content: center;
                margin-top: 1rem;
            }
            .footer-bottom {
                padding-top: 2rem;
                border-top: 1px solid #374151;
            }
            .footer-bottom-content {
                gap: 1.5rem;
            }
            .footer-links {
                flex-direction: column;
                gap: 0.75rem;
                align-items: center;
            }
            .footer-links a {
                font-size: 0.875rem;
            }
            .footer-links span {
                display: none;
            }
            .footer-copyright {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .footer {
                padding: 2.5rem 1rem 1.5rem;
            }
            .footer-content {
                gap: 0;
            }
            .footer-section {
                margin-bottom: 1.5rem;
            }
            .footer-section h4 {
                font-size: 0.85rem;
            }
            .footer-section a {
                font-size: 0.8rem;
            }
            .social-links {
                gap: 0.5rem;
            }
            .social-links a {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }
            .footer-links {
                gap: 0.5rem;
            }
            .footer-links a {
                font-size: 0.8rem;
            }
            .footer-copyright {
                font-size: 0.75rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <!-- Logo - Grid Column 1 -->
            <a href="{{ route('landing') }}" class="logo">
                <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
            </a>
            
            <!-- Mobile Menu Button - Hidden on Desktop -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
                <i class="fas fa-bars" id="menuIcon"></i>
            </button>
            
            <!-- Navigation Menu - Grid Column 2 (Centered) -->
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="{{ route('features') }}" class="nav-link">Fitur</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('business-solutions') }}" class="nav-link">Solusi Bisnis</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pricing') }}" class="nav-link">Harga</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link">Hubungi Kami</a>
                </li>
            </ul>
            
            <!-- Navigation Actions - Grid Column 3 (Right Aligned) -->
            <div class="nav-actions">
                @auth
                    <a href="{{ route('home') }}" class="btn-nav-secondary">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn-nav-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-secondary">Log in</a>
                    <a href="{{ route('business.getRegister') }}" class="btn-nav">Coba Gratis</a>
                @endauth
            </div>
            
            <!-- Mobile Menu Container -->
            <div class="mobile-menu-container" id="mobileMenuContainer">
                <!-- Mobile Menu Content -->
                <div class="mobile-menu-content">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li class="nav-item">
                            <a href="{{ route('features') }}" class="nav-link">Fitur</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('business-solutions') }}" class="nav-link">Solusi Bisnis</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pricing') }}" class="nav-link">Harga</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('faq') }}" class="nav-link">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('contact') }}" class="nav-link">Hubungi Kami</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Mobile Menu Actions -->
                <div class="mobile-menu-actions">
                    <a href="{{ route('login') }}" class="btn-nav-secondary">Log in</a>
                    <a href="{{ route('business.getRegister') }}" class="btn-nav">Coba Gratis</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer" itemscope itemtype="https://schema.org/Organization">
        <div class="footer-content">
            <!-- Company Info Section -->
            <div class="footer-section">
                <h4>PakeSISTEM</h4>
                <p style="color: #9ca3af; font-size: 0.875rem; line-height: 1.6; margin-bottom: 1rem;">
                    Sistem POS dan Aplikasi Kasir Modern untuk mengembangkan bisnis Anda di Indonesia. 
                    Solusi terintegrasi untuk manajemen penjualan, stok, dan operasional usaha.
                </p>
                <div itemscope itemtype="https://schema.org/ContactPoint">
                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0.5rem 0;">
                        <strong style="color: white;">Alamat:</strong><br>
                        <span itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                            <span itemprop="addressLocality">DKI Jakarta</span>, 
                            <span itemprop="addressCountry">Indonesia</span>
                        </span>
                    </p>
                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0.5rem 0;">
                        <strong style="color: white;">WhatsApp:</strong><br>
                        <a href="https://wa.me/62817738880" style="color: #10b981; text-decoration: none;" itemprop="telephone">0817 7388 880</a>
                    </p>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="{{ route('landing') }}#features" title="Sistem Point of Sale untuk Bisnis">Point of Sale (POS)</a></li>
                    <li><a href="{{ route('features') }}" title="Manajemen Stok dan Inventori">Manajemen Stok</a></li>
                    <li><a href="{{ route('features') }}" title="Manajemen Meja untuk Restoran">Manajemen Meja</a></li>
                    <li><a href="{{ route('features') }}" title="Manajemen Karyawan dan Shift">Manajemen Karyawan</a></li>
                    <li><a href="{{ route('features') }}" title="Sistem Akuntansi Terintegrasi">Akuntansi & Laporan</a></li>
                    <li><a href="{{ route('pricing') }}" title="Paket dan Harga PakeSISTEM">Paket & Harga</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Solusi Bisnis</h4>
                <ul>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem Kasir untuk Kedai Kopi">Kedai Kopi</a></li>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem POS untuk Restoran">Restoran</a></li>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem Kasir Restoran Cepat Saji">Restoran Cepat Saji</a></li>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem POS untuk Toko Retail">Retail & Toko</a></li>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem Kasir Barbershop & Salon">Barbershop & Salon</a></li>
                    <li><a href="{{ route('business-solutions') }}" title="Sistem Kasir untuk Toko HP">Toko HP & Elektronik</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Perusahaan</h4>
                <ul>
                    <li><a href="{{ route('about') }}" title="Tentang PakeSISTEM">Tentang Kami</a></li>
                    <li><a href="{{ route('faq') }}" title="Pertanyaan Umum PakeSISTEM">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" title="Hubungi Tim PakeSISTEM">Hubungi Kami</a></li>
                    <li><a href="{{ route('pricing') }}" title="Harga dan Paket PakeSISTEM">Harga</a></li>
                </ul>
                <div class="social-links" style="margin-top: 1.5rem;">
                    <a href="#" aria-label="Facebook PakeSISTEM" target="_blank" rel="noopener noreferrer" itemprop="sameAs"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram PakeSISTEM" target="_blank" rel="noopener noreferrer" itemprop="sameAs"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube PakeSISTEM" target="_blank" rel="noopener noreferrer" itemprop="sameAs"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="LinkedIn PakeSISTEM" target="_blank" rel="noopener noreferrer" itemprop="sameAs"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="footer-links">
                    <a href="{{ route('privacy') }}" title="Kebijakan Privasi PakeSISTEM">Kebijakan Privasi</a>
                    <span>•</span>
                    <a href="{{ route('terms') }}" title="Syarat dan Ketentuan PakeSISTEM">Syarat dan Ketentuan</a>
                    <span>•</span>
                    <a href="{{ route('cookie') }}" title="Pengaturan Cookie PakeSISTEM">Pengaturan Cookie</a>
                    <span>•</span>
                    <a href="{{ route('sitemap') }}" title="Sitemap PakeSISTEM">Sitemap</a>
                </div>
                <div class="footer-copyright">
                    <p>&copy; {{ date('Y') }} <span itemprop="name">PakeSISTEM</span>. All Rights Reserved. | Sistem POS Indonesia</p>
                </div>
            </div>
        </div>
        
        <!-- Structured Data for SEO -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "PakeSISTEM",
            "url": "{{ config('app.url') }}",
            "logo": "{{ asset('img/logo.svg') }}",
            "description": "Sistem POS dan Aplikasi Kasir Modern untuk Bisnis di Indonesia",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Jakarta",
                "addressRegion": "DKI Jakarta",
                "addressCountry": "ID"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "+62-817-7388-880",
                "contactType": "Customer Service",
                "availableLanguage": "Indonesian"
            },
            "sameAs": [
                "#",
                "#",
                "#",
                "#"
            ],
            "areaServed": {
                "@type": "Country",
                "name": "Indonesia"
            },
            "knowsAbout": [
                "Sistem POS",
                "Aplikasi Kasir",
                "Manajemen Stok",
                "Sistem Kasir Restoran",
                "Software Kasir Indonesia"
            ]
        }
        </script>
        
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "PakeSISTEM",
            "url": "{{ config('app.url') }}",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "{{ config('app.url') }}/search?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
        </script>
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
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.15)';
                    navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                } else {
                    navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
                    navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                }
            }
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const mobileMenuContainer = document.getElementById('mobileMenuContainer');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const menuIcon = document.getElementById('menuIcon');
        
        function toggleMobileMenu() {
            if (mobileMenuContainer) {
                const isActive = mobileMenuContainer.classList.contains('active');
                
                if (isActive) {
                    // Close menu
                    mobileMenuContainer.classList.remove('active');
                    if (mobileMenuOverlay) {
                        mobileMenuOverlay.classList.remove('active');
                    }
                    if (menuIcon) {
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                    }
                    document.body.style.overflow = '';
                } else {
                    // Open menu
                    mobileMenuContainer.classList.add('active');
                    if (mobileMenuOverlay) {
                        mobileMenuOverlay.classList.add('active');
                    }
                    if (menuIcon) {
                        menuIcon.classList.remove('fa-bars');
                        menuIcon.classList.add('fa-times');
                    }
                    document.body.style.overflow = 'hidden';
                }
            }
        }
        
        function closeMobileMenu() {
            if (mobileMenuContainer) {
                mobileMenuContainer.classList.remove('active');
                if (mobileMenuOverlay) {
                    mobileMenuOverlay.classList.remove('active');
                }
                if (menuIcon) {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                }
                document.body.style.overflow = '';
            }
        }
        
        if (mobileMenuBtn && mobileMenuContainer) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);

            // Close menu when clicking overlay
            if (mobileMenuOverlay) {
                mobileMenuOverlay.addEventListener('click', closeMobileMenu);
            }
            
            // Close menu when clicking on nav links
            const mobileNavLinks = mobileMenuContainer.querySelectorAll('.nav-link');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });

            // Handle dropdown toggle on mobile
            const dropdownItems = mobileMenuContainer.querySelectorAll('.nav-item .has-dropdown');
            dropdownItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (window.innerWidth <= 968) {
                        e.preventDefault();
                        const navItem = this.closest('.nav-item');
                        navItem.classList.toggle('active');
                    }
                });
            });

            // Close menu when clicking a link (except dropdown)
            const navLinks = mobileMenuContainer.querySelectorAll('.nav-link:not(.has-dropdown), .dropdown-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 968) {
                        closeMobileMenu();
                    }
                });
            });
        }

    </script>
    @yield('scripts')
</body>
</html>

