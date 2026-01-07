<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $plans = [
            'umkm' => [
                'name' => 'UMKM',
                'price' => 399000,
                'features' => [
                    '1 Lokasi',
                    '100 Produk',
                    'Laporan Dasar',
                    'Support Email',
                    'Integrasi Payment Gateway',
                ],
            ],
            'professional' => [
                'name' => 'Professional',
                'price' => 799000,
                'features' => [
                    '5 Lokasi',
                    'Unlimited Produk',
                    'Laporan Lengkap',
                    'Support Priority',
                    'Integrasi Payment Gateway',
                    'Multi User',
                ],
            ],
            'enterprise' => [
                'name' => 'Enterprise',
                'price' => 1499000,
                'features' => [
                    'Unlimited Lokasi',
                    'Unlimited Produk',
                    'Laporan Advanced',
                    'Support 24/7',
                    'Integrasi Payment Gateway',
                    'Multi User',
                    'Custom Branding',
                ],
            ],
        ];

        return view('pricing.index', compact('plans'));
    }
}
