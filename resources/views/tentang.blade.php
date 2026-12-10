@extends('layouts.app', [
  'title' => 'Tentang Dunia Website Jogja - Standar Kerja, Transparansi & Support',
  'desc'  => 'Kenali Dunia Website di Mantrijeron Yogyakarta: jasa pembuatan website UMKM dengan kode rapi, domain atas nama klien, biaya transparan, dan support penuh.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Tentang Kami', 'url' => url('/tentang-kami')],
  ],
])
@php($ct = config('dunia.contact'))
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Tentang Kami</div>
    <h1>Tentang <span class="gt">Dunia Website</span></h1>
    <p class="lead">Partner pembuatan website untuk UMKM dan bisnis berkembang di Yogyakarta serta seluruh Indonesia.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="tentang">
  <div class="wrap">
    <div class="about-grid">
      <div class="about-copy">
        <h2>Partner web UMKM dengan kode bersih dan biaya transparan</h2>
        <p class="about-lead">Berbasis di Mantrijeron, Kota Yogyakarta, Dunia Website merancang website cepat di HP, rapi secara teknis, dan siap bersaing di Google maupun AI Search untuk pelaku usaha di seluruh Indonesia.</p>
        <ul class="about-points">
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span><strong>Aset domain atas nama klien:</strong> Tanpa biaya tersembunyi, termasuk rincian perpanjangan tahun berikutnya sejak awal.</span>
          </li>
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span><strong>Fleksibel naik kelas:</strong> Bisa mulai dari Paket Landing Rp 100.000 lalu berkembang ke Panel Admin atau Payment Gateway otomatis kapan saja.</span>
          </li>
          <li>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span><strong>Konsultasi &amp; support langsung:</strong> Tim aktif {{ $ct['hours'] }} lengkap dengan panduan pakai dan garansi perbaikan bug.</span>
          </li>
        </ul>
        <div class="about-act">
          <a class="btn" href="{{ route('portofolio') }}">Lihat Hasil Proyek</a>
          <a class="btn line" href="{{ route('kontak') }}">Hubungi Tim Kami</a>
        </div>
      </div>
      <figure class="about-media">
        <img src="{{ asset('images/tentang-tim.webp') }}" alt="Tim Dunia Website berdiskusi meninjau antarmuka website klien di ruang kerja Mantrijeron Yogyakarta" width="1200" height="800" loading="eager" decoding="async">
        <figcaption class="about-cap">
          <strong>Studio Dunia Website</strong>
          <span>{{ $ct['street'] }}, {{ $ct['city'] }}</span>
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<section id="visi-misi" class="dark">
  <i class="wv wt" style="--wc:var(--bg)"></i><i class="wv wb" style="--wc:#fff"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Visi</span><h2>Menjadi partner website tepercaya <span class="gt">untuk bisnis UMKM</span></h2></div>
    <p class="lead center rv">Membantu pemilik usaha tampil meyakinkan di mesin pencari dan siap menerima pelanggan online setiap hari.</p>
    <div class="head center rv" style="margin-top:40px"><span class="eyebrow">Misi</span><h2>Empat komitmen kerja kami</h2></div>
    <ol class="steps">
      <li class="rv"><h3>Ringan &amp; ramah HP</h3><p>Website dibuka cepat di ponsel pengunjung dengan tata letak rapi tanpa zoom manual.</p></li>
      <li class="rv" style="--d:.08s"><h3>Harga terbuka</h3><p>Rincian fitur, estimasi hari kerja, revisi, dan ketentuan domain ditulis jelas di halaman paket.</p></li>
      <li class="rv" style="--d:.16s"><h3>Siap SEO &amp; GEO</h3><p>Semantic HTML, metadata unik, dan schema bisnis disiapkan supaya mudah dikutip Google dan AI Search.</p></li>
      <li class="rv" style="--d:.24s"><h3>Pendampingan penuh</h3><p>Dari diskusi awal hingga website aktif dan dikelola oleh tim usaha Anda sendiri.</p></li>
    </ol>
  </div>
</section>

@include('partials.tech')
@endsection
