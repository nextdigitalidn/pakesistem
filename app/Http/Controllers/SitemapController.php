<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function index()
    {
        $baseUrl = config('app.url');
        $currentDate = now()->format('Y-m-d');
        
        $pages = [
            [
                'url' => route('landing'),
                'lastmod' => $currentDate,
                'changefreq' => 'daily',
                'priority' => '1.0'
            ],
            [
                'url' => route('features'),
                'lastmod' => $currentDate,
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => route('business-solutions'),
                'lastmod' => $currentDate,
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => route('pricing'),
                'lastmod' => $currentDate,
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => route('faq'),
                'lastmod' => $currentDate,
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'url' => route('about'),
                'lastmod' => $currentDate,
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'url' => route('contact'),
                'lastmod' => $currentDate,
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'url' => route('privacy'),
                'lastmod' => $currentDate,
                'changefreq' => 'yearly',
                'priority' => '0.5'
            ],
            [
                'url' => route('terms'),
                'lastmod' => $currentDate,
                'changefreq' => 'yearly',
                'priority' => '0.5'
            ],
            [
                'url' => route('cookie'),
                'lastmod' => $currentDate,
                'changefreq' => 'yearly',
                'priority' => '0.5'
            ],
        ];
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
        $xml .= '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9' . "\n";
        $xml .= '        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";
        
        foreach ($pages as $page) {
            $xml .= '    <url>' . "\n";
            $xml .= '        <loc>' . htmlspecialchars($page['url'], ENT_XML1, 'UTF-8') . '</loc>' . "\n";
            $xml .= '        <lastmod>' . $page['lastmod'] . '</lastmod>' . "\n";
            $xml .= '        <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
            $xml .= '        <priority>' . $page['priority'] . '</priority>' . "\n";
            $xml .= '    </url>' . "\n";
        }
        
        $xml .= '</urlset>';
        
        return response($xml)->header('Content-Type', 'text/xml');
    }
}

