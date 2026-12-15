<?php

use App\Support\BlogRepository;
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
Route::view('/admin', 'admin')->name('admin');
Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/syarat-ketentuan', 'syarat-ketentuan')->name('syarat-ketentuan');
Route::view('/kebijakan-privasi', 'kebijakan-privasi')->name('kebijakan-privasi');

Route::get('/blog/{slug}', function (string $slug) {
    $post = BlogRepository::findBySlug($slug);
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

    $posts = collect(BlogRepository::allPublished())->map(fn ($b) => [
        'loc'  => route('blog.show', $b['slug'] ?? Str::slug($b['title'])),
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
        'Disallow: /admin',
        '',
        'User-agent: OAI-SearchBot',
        'Allow: /',
        'Disallow: /admin',
        '',
        'User-agent: PerplexityBot',
        'Allow: /',
        'Disallow: /admin',
        '',
        'User-agent: Claude-SearchBot',
        'Allow: /',
        'Disallow: /admin',
        '',
        'Sitemap: '.url('/sitemap.xml'),
        '',
    ]),
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8']
));

Route::get('/llms.txt', function () {
    $ct = config('dunia.contact');
    $addr = $ct['street'].', '.$ct['city'].', '.$ct['region'].' '.$ct['postal'];
    $pg = config('dunia.payment_gateways');
    $lines = [
        '# '.config('dunia.brand'),
        '',
        '> Jasa pembuatan website profesional untuk UMKM dan bisnis di Yogyakarta serta seluruh Indonesia, mulai Rp 100.000 hingga Rp 5.000.000 dengan dukungan payment gateway Midtrans, Xendit, Duitku, dan Tripay.',
        '',
        'Kantor resmi berlokasi di '.$addr.' ('.$ct['hours'].'). WhatsApp +'.config('dunia.wa').', email '.$ct['email'].'.',
        '',
        '## Halaman Utama',
        '- [Beranda Dunia Website]('.url('/').'): Ringkasan layanan jasa pembuatan website UMKM, perbandingan 5 paket, dan portofolio live.',
        '- [Layanan & Paket Harga]('.url('/layanan-paket').'): Detail spesifikasi, estimasi pengerjaan, revisi, dan garansi untuk 5 paket (Rp 100.000 - Rp 5.000.000).',
        '- [Portofolio Klien]('.url('/portofolio').'): Etalase '.count(config('dunia.portfolio')).' proyek website aktif berbagai kategori usaha dan kelas paket.',
        '- [Cara Order (7 Langkah)]('.url('/cara-order').'): Alur pemesanan transparan mulai dari konsultasi kebutuhan hingga serah terima dan garansi.',
        '- [Tentang Kami]('.url('/tentang-kami').'): Profil Dunia Website, standar kualitas kode, transparansi kepemilikan domain, dan jam dukungan.',
        '- [Blog & Panduan Website]('.url('/blog').'): '.count(BlogRepository::allPublished()).' artikel edukasi seputar Website UMKM, SEO, GEO, dan Toko Online.',
        '- [Kontak & Lokasi]('.url('/kontak').'): Formulir konsultasi, alamat kantor Yogyakarta, dan kanal WhatsApp resmi.',
        '',
        '## Paket Layanan & Integrasi Pembayaran',
    ];
    foreach (config('dunia.packages') as $p) {
        $ops = $p['ops'] ?? [];
        $lines[] = '- [Paket '.$p['name'].' - '.$p['service_label'].' (Rp '.number_format($p['price'], 0, ',', '.').')]('.url('/layanan-paket#paket-'.$p['slug']).'): '
            .$ops['service'].' | '.$ops['timeline'].' | '.$ops['revision'].' | '.$ops['domain'].' | '.$ops['handover'].' | '.$ops['support'].'.';
    }
    $lines[] = '- [Integrasi Payment Gateway ('.implode(', ', $pg['providers']).')]('.url('/layanan-paket#paket-pro').'): '.$pg['note'].' Mendukung '.implode(', ', $pg['methods']).'.';
    $lines[] = '';
    $lines[] = '## Referensi Terstruktur & Dokumentasi';
    $lines[] = '- [Ringkasan Harga Markdown (pricing.md)]('.url('/pricing.md').'): Tabel harga terstruktur ramah LLM untuk ke-5 paket layanan.';
    $lines[] = '- [Peta Situs XML (sitemap.xml)]('.url('/sitemap.xml').'): Daftar URL halaman layanan dan seluruh artikel blog.';
    $lines[] = '- [Syarat & Ketentuan]('.url('/syarat-ketentuan').'): Ketentuan pengerjaan, revisi, domain, hosting, dan garansi layanan.';
    $lines[] = '- [Kebijakan Privasi]('.url('/kebijakan-privasi').'): Kebijakan pengelolaan data formulir konsultasi dan materi proyek klien.';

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
