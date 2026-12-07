@extends('layouts.app', ['title'=>'Layanan & Paket Pembuatan Website mulai Rp100.000 – Dunia Website','desc'=>'Layanan pembuatan website dan 5 paket harga: Landing Rp100.000 sampai Pro Rp5.000.000 dengan payment gateway Midtrans.','faq'=>true])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Layanan &amp; Paket</div>
    <h1 class="rv">Layanan &amp; paket yang <span class="gt">pas</span></h1>
    <p class="lead rv">Pilih sesuai tahap usaha Anda, dan naik paket kapan saja. Harga bisa disesuaikan setelah konsultasi.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="layanan">
  <div class="wrap">
    <div class="rv">@include('partials.showcase')</div>
  </div>
</section>
<section id="paket" class="dark">
  <i class="wv wt" style="--wc:#fff"></i><i class="wv wb" style="--wc:var(--bg)"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Paket &amp; harga</span><h2>Temukan paket yang <span class="gt">pas</span></h2></div>
    <p class="lead center rv">Pilih kebutuhan Anda, kami tunjukkan paket yang cocok.</p>
    <div class="finder rv" data-finder>
      <div class="fch">
        <button type="button" data-pkg="Landing" aria-pressed="false">Promo satu penawaran</button>
        <button type="button" data-pkg="Company" aria-pressed="false">Profil usaha + domain</button>
        <button type="button" data-pkg="Medium" aria-pressed="false">Ubah isi sendiri</button>
        <button type="button" data-pkg="Premium" aria-pressed="false">Mulai jualan online</button>
        <button type="button" data-pkg="Pro" aria-pressed="false">Pembayaran otomatis</button>
      </div>
      <p class="fres" aria-live="polite">Pilih salah satu kebutuhan di atas.</p>
    </div>
    @include('partials.packages')
  </div>
</section>
<section id="faq" class="alt">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">FAQ</span><h2>Pertanyaan umum</h2></div>
    <div class="faq">
    @foreach(config('dunia.faq') as $f)
    <details class="rv"><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
    @endforeach
    </div>
  </div>
</section>
@endsection
