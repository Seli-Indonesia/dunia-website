<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::view('/', 'home')->name('home');
Route::view('/tentang-kami', 'tentang')->name('tentang');
Route::view('/layanan-paket', 'layanan-paket')->name('layanan-paket');
Route::redirect('/layanan', '/layanan-paket', 301);
Route::redirect('/paket', '/layanan-paket', 301);
Route::view('/portofolio', 'portofolio')->name('portofolio');
Route::view('/cara-order', 'cara-order')->name('cara-order');
Route::redirect('/testimoni', '/#testimoni', 301);
Route::view('/blog', 'blog')->name('blog');
Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/syarat-ketentuan', 'syarat-ketentuan')->name('syarat-ketentuan');
Route::view('/kebijakan-privasi', 'kebijakan-privasi')->name('kebijakan-privasi');

Route::get('/blog/{slug}', function (string $slug) {
    $post = collect(config('dunia.blog'))->first(fn ($b) => Str::slug($b['title']) === $slug);
    abort_unless($post, 404);
    return view('blog-show', compact('post'));
})->name('blog.show');

Route::get('/sitemap.xml', function () {
    $today = date('Y-m-d');
    $pages = collect([
        ['route' => 'home',               'freq' => 'weekly',  'prio' => '1.0', 'mod' => $today],
        ['route' => 'layanan-paket',      'freq' => 'weekly',  'prio' => '0.9', 'mod' => $today],
        ['route' => 'portofolio',         'freq' => 'weekly',  'prio' => '0.9', 'mod' => $today],
        ['route' => 'cara-order',         'freq' => 'monthly', 'prio' => '0.8', 'mod' => $today],
        ['route' => 'tentang',            'freq' => 'monthly', 'prio' => '0.8', 'mod' => $today],
        ['route' => 'blog',               'freq' => 'weekly',  'prio' => '0.8', 'mod' => $today],
        ['route' => 'kontak',             'freq' => 'monthly', 'prio' => '0.8', 'mod' => $today],
        ['route' => 'syarat-ketentuan',   'freq' => 'yearly',  'prio' => '0.4', 'mod' => $today],
        ['route' => 'kebijakan-privasi',  'freq' => 'yearly',  'prio' => '0.4', 'mod' => $today],
    ])->map(fn ($p) => [
        'loc' => route($p['route']), 'mod' => $p['mod'], 'freq' => $p['freq'], 'prio' => $p['prio'],
    ]);

    $posts = collect(config('dunia.blog'))->map(fn ($b) => [
        'loc'  => route('blog.show', Str::slug($b['title'])),
        'mod'  => $b['date'] ?? $today,
        'freq' => 'monthly',
        'prio' => '0.7',
    ]);

    $items = $pages->merge($posts)->map(fn ($u) =>
        "<url><loc>{$u['loc']}</loc><lastmod>{$u['mod']}</lastmod><changefreq>{$u['freq']}</changefreq><priority>{$u['prio']}</priority></url>"
    )->implode('');

    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$items.'</urlset>';
    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::get('/robots.txt', fn () => response(
    implode("\n", [
        'User-agent: *',
        'Allow: /',
        '',
        'User-agent: OAI-SearchBot',
        'Allow: /',
        '',
        'User-agent: PerplexityBot',
        'Allow: /',
        '',
        'User-agent: Claude-SearchBot',
        'Allow: /',
        '',
        'Sitemap: '.url('/sitemap.xml'),
        'LLMs-Txt: '.url('/llms.txt'),
        '',
    ]),
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8']
));

Route::get('/llms.txt', function () {
    $ct = config('dunia.contact');
    $addr = $ct['street'].', '.$ct['city'].', '.$ct['region'].' '.$ct['postal'];
    $lines = [
        '# '.config('dunia.brand'),
        '',
        '> Jasa pembuatan website profesional untuk UMKM dan bisnis di Yogyakarta serta seluruh Indonesia, mulai Rp 100.000 hingga Rp 5.000.000 dengan dukungan payment gateway Midtrans, Xendit, Duitku, dan Tripay.',
        '',
        '## Fakta Singkat Bisnis',
        '- Lokasi Kantor: '.$addr,
        '- Jam Operasional: '.$ct['hours'],
        '- WhatsApp Resmi: +'.config('dunia.wa'),
        '- Email: '.$ct['email'],
        '- Website: '.url('/'),
        '',
        '## Paket Layanan Resmi',
    ];
    foreach (config('dunia.packages') as $p) {
        $ops = $p['ops'] ?? [];
        $lines[] = '- Paket '.$p['name'].' ('.$p['service_label'].'): Rp '.number_format($p['price'], 0, ',', '.')
            .' | '.$ops['service'].' | '.$ops['timeline'].' | '.$ops['revision'].' | '.$ops['domain'].' | '.$ops['handover'].' | '.$ops['support'];
    }
    $pg = config('dunia.payment_gateways');
    $lines[] = '';
    $lines[] = '## Payment Gateway & Metode Pembayaran';
    $lines[] = '- Provider: '.implode(', ', $pg['providers']);
    $lines[] = '- Metode: '.implode(', ', $pg['methods']);
    $lines[] = '- Ketentuan: '.$pg['note'];
    $lines[] = '';
    $lines[] = '## Halaman Utama';
    $lines[] = '- Beranda: '.url('/');
    $lines[] = '- Layanan & Paket: '.url('/layanan-paket');
    $lines[] = '- Portofolio Klien ('.count(config('dunia.portfolio')).' proyek): '.url('/portofolio');
    $lines[] = '- Cara Order (7 Langkah): '.url('/cara-order');
    $lines[] = '- Tentang Kami: '.url('/tentang-kami');
    $lines[] = '- Blog Edukasi ('.count(config('dunia.blog')).' artikel): '.url('/blog');
    $lines[] = '- Kontak: '.url('/kontak');
    $lines[] = '- Syarat & Ketentuan: '.url('/syarat-ketentuan');
    $lines[] = '- Kebijakan Privasi: '.url('/kebijakan-privasi');

    return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
});

Route::get('/pricing.md', function () {
    $out = ["# Harga Jasa Pembuatan Website - ".config('dunia.brand'), ''];
    foreach (config('dunia.packages') as $p) {
        $ops = $p['ops'] ?? [];
        $out[] = '## Paket '.$p['name'].' ('.$p['service_label'].')';
        $out[] = '- Harga: Rp '.number_format($p['price'], 0, ',', '.');
        $out[] = '- Layanan Utama: '.($ops['service'] ?? $p['desc']);
        $out[] = '- Estimasi: '.($ops['timeline'] ?? '');
        $out[] = '- Revisi: '.($ops['revision'] ?? '');
        $out[] = '- Domain & Hosting: '.($ops['domain'] ?? '');
        $out[] = '- Serah Terima & Garansi: '.($ops['handover'] ?? '').' | '.($ops['support'] ?? '');
        $out[] = '';
    }
    $out[] = '## Add-on Payment Gateway';
    $out[] = config('dunia.payment_gateways.note');
    $out[] = '';
    $out[] = '## Konsultasi & Jam Kerja';
    $out[] = '- Jam Operasional: '.config('dunia.contact.hours');
    $out[] = '- WhatsApp: +'.config('dunia.wa');

    return response(implode("\n", $out)."\n", 200, ['Content-Type' => 'text/markdown; charset=UTF-8']);
});
