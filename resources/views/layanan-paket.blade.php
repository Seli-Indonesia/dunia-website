@extends('layouts.app', [
  'title' => 'Layanan & Paket Pembuatan Website UMKM Jogja mulai Rp100.000 - Dunia Website',
  'desc'  => 'Daftar lengkap 5 layanan & harga jasa pembuatan website di Yogyakarta: Landing Rp100rb, Company Rp500rb, Medium Rp1,5jt, Premium Rp3,5jt, Pro Rp5jt dengan payment gateway Midtrans & QRIS.',
  'faq'   => true,
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Layanan & Paket', 'url' => url('/layanan-paket')],
  ],
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Layanan &amp; Paket</div>
    <h1 class="rv">Layanan &amp; Paket <span class="gt">Pembuatan Website</span></h1>
    <p class="lead rv">Pilih paket sesuai tahap usaha Anda: mulai Rp100.000 hingga toko online otomatis, lengkap dengan info pengerjaan, revisi, domain, dan garansi.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="layanan">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">5 Pilihan Layanan</span><h2>Bandingkan tiap layanan sebelum memilih</h2></div>
    <div class="rv">@include('partials.showcase')</div>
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
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">FAQ Paket &amp; Biaya</span><h2>Pertanyaan seputar paket, domain, dan pembayaran</h2></div>
    <div class="faq">
      @foreach(config('dunia.faq') as $f)
      <details class="rv faq-item" @if($loop->first) open @endif>
        <summary>
          <span class="faq-q">{{ $f['q'] }}</span>
          <span class="faq-ind">
            <span class="faq-lbl-open">Lihat jawaban</span>
            <span class="faq-lbl-close">Tutup</span>
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
          </span>
        </summary>
        <p>{{ $f['a'] }}</p>
      </details>
      @endforeach
    </div>
  </div>
</section>
@endsection
