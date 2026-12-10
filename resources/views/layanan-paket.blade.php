@extends('layouts.app', [
  'title' => 'Layanan & Paket Pembuatan Website UMKM Jogja mulai Rp 100.000 - Dunia Website',
  'desc'  => 'Daftar lengkap 5 layanan & harga jasa pembuatan website di Yogyakarta: Landing Rp 100rb, Starter Rp 500rb, Medium Rp 1,5jt, Premium Rp 3,5jt, Pro Rp 5jt dengan payment gateway Midtrans & QRIS.',
  'faq'   => true,
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Layanan & Paket', 'url' => url('/layanan-paket')],
  ],
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Layanan &amp; Paket</div>
    <h1>Layanan &amp; Paket <span class="gt">Pembuatan Website</span></h1>
    <p class="lead">Pilih paket sesuai tahap usaha Anda: mulai Rp 100.000 hingga toko online otomatis, lengkap dengan info pengerjaan, revisi, domain, dan garansi.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="layanan">
  <div class="wrap">
    <div class="head"><span class="eyebrow">5 Pilihan Layanan</span><h2>Bandingkan tiap layanan sebelum memilih</h2></div>
    <div>@include('partials.showcase')</div>
  </div>
</section>

<section id="paket" class="dark">
  <i class="wv wt" style="--wc:var(--bg)"></i><i class="wv wb" style="--wc:#fff"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Paket &amp; harga</span><h2>Temukan paket yang <span class="gt">pas</span></h2></div>
    <p class="lead center rv">Klik kebutuhan bisnis Anda di bawah untuk langsung menyorot paket yang paling sesuai.</p>
    <div class="finder rv" data-finder>
      <div class="fch">
        @foreach(config('dunia.packages') as $p)
        <button type="button" data-pkg="{{ $p['name'] }}" aria-pressed="false">{{ $p['finder_label'] }}</button>
        @endforeach
      </div>
      <p class="fres" aria-live="polite">Pilih salah satu kebutuhan di atas untuk melihat rekomendasi paket.</p>
    </div>
    @include('partials.packages')
  </div>
</section>

<section id="faq" class="alt">
  @include('partials.faq', [
    'prefix' => 'pkg',
    'eyebrow' => 'FAQ Paket & Biaya',
    'title' => 'Pertanyaan seputar <span class="gt">paket, domain &amp; bayar</span>',
    'lead' => 'Semua detail mengenai lama pengerjaan, kepemilikan domain atas nama klien, panel admin, hingga payment gateway otomatis.',
  ])
</section>
@endsection
