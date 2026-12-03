@extends('layouts.app', ['title'=>'Tentang Kami – Dunia Website','desc'=>'Kenali Dunia Website, jasa pembuatan website untuk usaha kecil dan menengah.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Tentang Kami</div>
    <h1 class="rv">Tentang <span class="gt">Kami</span></h1>
    <p class="lead rv">Jasa pembuatan website untuk usaha kecil dan menengah.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="tentang">
  <div class="wrap">
    <div class="two">
      <div class="card rv"><h2>Siapa kami</h2><p>Dunia Website adalah jasa pembuatan website untuk usaha kecil dan menengah. Kami membangun website dengan Laravel, dari satu halaman sederhana sampai toko online dengan pembayaran otomatis.</p></div>
      <div class="card rv" style="--d:.1s"><h2>Cara kami bekerja</h2><p>Setiap website dibuat agar cepat dibuka, nyaman dilihat di HP, dan mudah dikelola. Anda cukup ceritakan kebutuhan usaha, kami yang menyiapkan sisanya.</p></div>
    </div>
    <div class="vals">
      <div class="rv"><i class="ic"><svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg></i><h3>Cepat</h3><p>Website ringan yang cepat dibuka di jaringan seluler.</p></div>
      <div class="rv" style="--d:.08s"><i class="ic"><svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/></svg></i><h3>Rapi di HP</h3><p>Tampilan menyesuaikan layar apa pun.</p></div>
      <div class="rv" style="--d:.16s"><i class="ic"><svg viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></i><h3>Jelas &amp; terbuka</h3><p>Paket dan harga ditulis jelas sebelum Anda memutuskan.</p></div>
      <div class="rv" style="--d:.24s"><i class="ic"><svg viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/></svg></i><h3>Mudah dihubungi</h3><p>Konsultasi langsung lewat WhatsApp.</p></div>
    </div>
  </div>
</section>
<section id="visi-misi" class="dark">
  <i class="wv wt" style="--wc:var(--bg)"></i><i class="wv wb" style="--wc:var(--bg)"></i>
  <div class="wrap">
    <div class="head center rv"><i class="ic" style="margin:0 auto 18px"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></i><span class="eyebrow">Visi</span><h2>Menjadi mitra website yang dipercaya <span class="gt">usaha kecil dan menengah</span></h2></div>
    <p class="lead center rv">Agar setiap usaha bisa tumbuh dan dikenal lebih luas lewat internet.</p>
    <div class="head center rv" style="margin-top:64px"><i class="ic" style="margin:0 auto 18px"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg></i><span class="eyebrow">Misi</span><h2>Cara kami <span class="gt">mewujudkannya</span></h2></div>
    <ol class="steps">
      <li class="rv"><h3>Cepat &amp; rapi</h3><p>Website yang cepat dibuka, rapi di HP, dan mudah ditemukan di Google.</p></li>
      <li class="rv" style="--d:.08s"><h3>Harga jelas</h3><p>Paket dan harga yang transparan, sesuai tahap usaha Anda.</p></li>
      <li class="rv" style="--d:.16s"><h3>Didampingi</h3><p>Menemani Anda dari konsultasi sampai website online.</p></li>
      <li class="rv" style="--d:.24s"><h3>Tumbuh bersama</h3><p>Membantu usaha naik ke paket berikutnya seiring berkembang.</p></li>
    </ol>
  </div>
</section>
@include('partials.tech')
@endsection
