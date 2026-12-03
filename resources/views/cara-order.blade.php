@extends('layouts.app', ['title'=>'Cara Order Website – Dunia Website','desc'=>'Cara memesan website di Dunia Website: pilih paket, konsultasi, desain, pembuatan, dan peluncuran.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Cara Order</div>
    <h1 class="rv">Cara <span class="gt">order</span></h1>
    <p class="lead rv">Empat langkah dari ide sampai website Anda online, dengan kabar progres di setiap tahap.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="cara-order">
  <div class="wrap">
    <div class="rv">@include('partials.steps')</div>
  </div>
</section>
<section class="alt" id="siapkan">
  <div class="wrap two-c">
    <div class="rv">
      <span class="eyebrow">Sebelum mulai</span>
      <h2>Yang perlu <span class="gt">Anda siapkan</span></h2>
      <p class="lead">Tidak harus lengkap. Kekurangannya bisa kita bahas saat konsultasi.</p>
    </div>
    <div class="faq rv">
      <details open><summary>Nama usaha dan logo</summary><p>Jika belum punya logo, sampaikan saja saat konsultasi.</p></details>
      <details open><summary>Jenis website yang dibutuhkan</summary><p>Landing page, profil usaha, atau toko online. Bingung memilih? Lihat <a href="{{ route('layanan-paket') }}">Layanan &amp; Paket</a>.</p></details>
      <details open><summary>Foto dan isi website</summary><p>Foto produk atau usaha, deskripsi singkat, dan kontak yang ingin ditampilkan.</p></details>
      <details open><summary>Contoh website yang Anda suka</summary><p>Bukan untuk ditiru, hanya sebagai gambaran selera tampilan.</p></details>
    </div>
  </div>
</section>
@endsection
