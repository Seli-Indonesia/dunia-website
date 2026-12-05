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
Route::redirect('/testimoni', '/cara-order', 301);
Route::view('/blog', 'blog')->name('blog');
Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/admin', 'admin')->name('admin');

Route::get('/blog/{slug}', function (string $slug) {
    $post = collect(config('dunia.blog'))->first(fn ($b) => Str::slug($b['title']) === $slug);
    abort_unless($post, 404);
    return view('blog-show', compact('post'));
})->name('blog.show');

Route::get('/sitemap.xml', function () {
    $urls = collect(['home', 'tentang', 'layanan-paket', 'portofolio', 'cara-order', 'blog', 'kontak'])
        ->map(fn ($r) => route($r))
        ->merge(collect(config('dunia.blog'))->map(fn ($b) => route('blog.show', Str::slug($b['title']))));
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        .$urls->map(fn ($u) => "<url><loc>{$u}</loc></url>")->implode('').'</urlset>';
    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::get('/robots.txt', fn () => response(
    "User-agent: *\nAllow: /\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']));
