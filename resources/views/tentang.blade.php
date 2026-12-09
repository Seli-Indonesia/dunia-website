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
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Tentang Kami</div>
    <h1 class="rv">Tentang <span class="gt">Dunia Website</span></h1>
    <p class="lead rv">Partner pembuatan website untuk UMKM dan bisnis berkembang di Yogyakarta serta seluruh Indonesia.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="tentang">
  <div class="wrap">
    <div class="two">
      <article class="card rv">
        <h2>Siapa kami</h2>
        <p>Dunia Website adalah agensi pembuatan website berbasis di Mantrijeron, Kota Yogyakarta. Kami mengerjakan website dari satu halaman promosi hingga toko online dengan pembayaran otomatis untuk pemilik usaha di seluruh Indonesia.</p>
      </article>
      <article class="card rv" style="--d:.08s">
        <h2>Standar pengerjaan kami</h2>
        <p>Setiap website dibangun menggunakan kode yang ringan dan terstruktur (bukan template berat), nyaman diakses lewat jaringan seluler, dan dilengkapi struktur heading, metadata, serta schema JSON-LD agar siap untuk SEO dan AI Search (GEO).</p>
      </article>
    </div>

    <div class="ops-grid">
      <article class="ops-card rv">
        <i class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></i>
        <h3>Transparansi Aset &amp; Biaya</h3>
        <p>Domain didaftarkan atas nama klien agar aset usaha menjadi milik Anda sepenuhnya. Mulai Paket Company ke atas sudah termasuk domain dan hosting tahun pertama, dan biaya perpanjangan tahun ke-2 dijelaskan sejak awal tanpa biaya tersembunyi.</p>
      </article>
      <article class="ops-card rv" style="--d:.08s">
        <i class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></i>
        <h3>Jam Operasional &amp; Support</h3>
        <p>Tim kami aktif melayani konsultasi, revisi, dan kendala teknis pada hari <strong>{{ $ct['hours'] }}</strong>. Setelah website tayang, Anda didampingi panduan penggunaan panel admin serta garansi perbaikan bug 7 hingga 60 hari sesuai kelas paket.</p>
      </article>
      <article class="ops-card rv" style="--d:.16s">
        <i class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg></i>
        <h3>Siap Berkembang Bertahap</h3>
        <p>Usaha boleh mulai dari Paket Landing Rp100.000 atau Company Rp500.000, lalu naik ke panel admin atau toko online payment gateway kapan pun dibutuhkan tanpa membuang fondasi yang sudah jadi.</p>
      </article>
    </div>
  </div>
</section>

<section id="visi-misi" class="dark">
  <i class="wv wt" style="--wc:var(--bg)"></i><i class="wv wb" style="--wc:#fff"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Visi</span><h2>Menjadi partner website tepercaya <span class="gt">untuk bisnis UMKM</span></h2></div>
    <p class="lead center rv">Membantu pemilik usaha tampil meyakinkan di mesin pencari dan siap menerima pelanggan online setiap hari.</p>
    <div class="head center rv" style="margin-top:56px"><span class="eyebrow">Misi</span><h2>Empat komitmen kerja kami</h2></div>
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
