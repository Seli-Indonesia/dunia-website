@extends('layouts.app', ['title'=>'Halaman Tidak Ditemukan - Dunia Website','desc'=>'Halaman yang Anda cari tidak tersedia di Dunia Website.','noindex'=>true])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>404</div>
    <h1>Halaman tidak <span class="gt">ditemukan</span></h1>
    <p class="lead">Tautan yang Anda buka mungkin sudah dipindahkan atau salah ketik. Silakan kembali ke beranda atau lihat portofolio kami.</p>
    <div class="cta">
      <a class="btn" href="{{ route('home') }}">Kembali ke beranda</a>
      <a class="btn ghost" href="{{ route('portofolio') }}">Lihat portofolio</a>
    </div>
  </div>
  <div class="wave"></div>
</div>
@endsection
