@extends('landing.layout')

@section('title', 'Hubungi Kami - PakeSISTEM')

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

    .contact-section {
        padding: 4rem 2rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .contact-info {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 3rem;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }


    .contact-item {
        margin-bottom: 2.5rem;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .contact-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .contact-item h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .contact-item p {
        color: #6b7280;
        font-size: 1rem;
        line-height: 1.6;
    }

    .contact-item a {
        color: #10b981;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        display: inline-block;
        margin-top: 0.5rem;
        transition: color 0.3s;
    }

    .contact-item a:hover {
        color: #059669;
        text-decoration: underline;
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
        .contact-section {
            padding: 3rem 1.5rem;
        }
        .contact-info {
            padding: 2rem 1.5rem;
        }
        .contact-item {
            padding: 1.5rem;
            text-align: center;
        }
        .whatsapp-link {
            width: 100%;
            justify-content: center;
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
        .contact-section {
            padding: 2rem 1rem;
        }
        .contact-info {
            padding: 1.5rem 1rem;
        }
        .contact-item {
            padding: 1.25rem;
        }
    }

    .whatsapp-link {
        display: inline-block;
        background: #25D366;
        color: white !important;
        padding: 1rem 2rem;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin-top: 1rem;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
        border: 2px solid #25D366;
    }

    .whatsapp-link:hover {
        background: #20BA5A;
        border-color: #20BA5A;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.5);
        text-decoration: none;
        color: white !important;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-logo">
        <img src="{{ asset('img/logo.svg') }}" alt="PakeSISTEM Logo">
    </div>
    <h1>Hubungi Kami</h1>
    <p>Kami siap membantu menjawab pertanyaan Anda</p>
</div>

<div class="contact-section">
    <div class="contact-info">
        <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 3rem; color: #1f2937; text-align: center;">Hubungi Kami</h2>
        <p style="text-align: center; font-size: 1.1rem; color: #6b7280; margin-bottom: 3rem;">Kami siap membantu menjawab pertanyaan dan kebutuhan bisnis Anda</p>
        
        <div class="contact-item">
            <h3>WhatsApp</h3>
            <p>Hubungi kami melalui WhatsApp untuk respon cepat dan konsultasi langsung</p>
            <a href="https://wa.me/62817738880" target="_blank" class="whatsapp-link">
                0817738880
            </a>
        </div>

        <div class="contact-item">
            <h3>Alamat</h3>
            <p>DKI Jakarta, Indonesia</p>
        </div>

        <div class="contact-item">
            <h3>Email</h3>
            <p>info@pakesistem.com</p>
            <p>support@pakesistem.com</p>
        </div>
    </div>
</div>
@endsection

