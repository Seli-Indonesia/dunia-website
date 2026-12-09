@extends('layouts.app', [
  'title' => 'Cara Order Pembuatan Website UMKM dalam 5 Langkah - Dunia Website',
  'desc'  => 'Alur 5 langkah mudah memesan website di Dunia Website Jogja: konsultasi, pengumpulan materi, pratinjau desain, uji coba perangkat, hingga website tayang bergaransi.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Cara Order', 'url' => url('/cara-order')],
  ],
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Cara Order</div>
    <h1 class="rv">Cara Order <span class="gt">Website dalam 5 Langkah</span></h1>
    <p class="lead rv">Panduan sederhana bagi pemilik usaha: tahu persis apa yang perlu dikirim dan hasil apa yang diterima di setiap tahap.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="cara-order">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">Alur Pengerjaan</span><h2>Dari konsultasi hingga siap jualan</h2></div>
    @include('partials.steps')
  </div>
</section>

<section class="alt" id="siapkan">
  <div class="wrap two-c">
    <div class="rv">
      <span class="eyebrow">Sebelum mulai</span>
      <h2>Materi yang perlu <span class="gt">Anda siapkan</span></h2>
      <p class="lead">Tidak harus menunggu lengkap semua. Materi yang belum ada bisa kami bantu susun bersama saat konsultasi.</p>
      <a class="btn" href="{{ route('layanan-paket') }}">Bandingkan 5 paket</a>
    </div>
    <div class="faq rv">
      <details class="faq-item" open>
        <summary><span class="faq-q">Nama usaha dan logo (bila sudah ada)</span><span class="faq-ind"><span class="faq-lbl-open">Lihat jawaban</span><span class="faq-lbl-close">Tutup</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></span></summary>
        <p>Jika belum memiliki logo atau warna khusus brand, cukup ceritakan konsep usaha Anda agar kami buatkan penyesuaian tampilan yang serasi.</p>
      </details>
      <details class="faq-item" open>
        <summary><span class="faq-q">Foto produk, tempat usaha, dan daftar layanan</span><span class="faq-ind"><span class="faq-lbl-open">Lihat jawaban</span><span class="faq-lbl-close">Tutup</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></span></summary>
        <p>Kirim foto asli usaha Anda lewat WhatsApp beserta daftar jasa atau produk serta harganya. Teks deskripsi dapat kami bantu rapikan agar ramah dibaca pembeli dan Google.</p>
      </details>
      <details class="faq-item">
        <summary><span class="faq-q">Nomor WhatsApp admin, lokasi &amp; media sosial</span><span class="faq-ind"><span class="faq-lbl-open">Lihat jawaban</span><span class="faq-lbl-close">Tutup</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></span></summary>
        <p>Kontak ini dipasang pada tombol WhatsApp langsung, footer, dan peta lokasi usaha agar calon pembeli mudah menghubungi atau mengunjungi toko Anda.</p>
      </details>
      <details class="faq-item">
        <summary><span class="faq-q">Satu contoh website referensi yang Anda sukai</span><span class="faq-ind"><span class="faq-lbl-open">Lihat jawaban</span><span class="faq-lbl-close">Tutup</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></span></summary>
        <p>Anda bisa memilih referensi langsung dari halaman <a href="{{ route('portofolio') }}">Portofolio</a> agar tim kami cepat memahami selera tata letak yang Anda inginkan.</p>
      </details>
    </div>
  </div>
</section>
@endsection
