@extends('layouts.app', [
  'title' => 'Syarat & Ketentuan Layanan Pembuatan Website - Dunia Website',
  'desc'  => 'Ketentuan pemesanan, pembayaran DP & pelunasan, kuota revisi, pendaftaran domain, dan garansi bug layanan pembuatan website Dunia Website.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Syarat & Ketentuan', 'url' => url('/syarat-ketentuan')],
  ],
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Syarat &amp; Ketentuan</div>
    <h1>Syarat &amp; <span class="gt">Ketentuan</span></h1>
    <p class="lead">Ketentuan kerja sama, jadwal pengerjaan, kuota revisi, kepemilikan domain, serta garansi layanan di Dunia Website.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull">
  <div class="wrap">
    <article class="card article legal-card">
      <h2>1. Pemesanan &amp; Pembayaran</h2>
      <p>Pengerjaan dimulai setelah paket layanan disepakati dan uang muka (DP) diterima sesuai kesepakatan tertulis melalui WhatsApp resmi Dunia Website. Pelunasan dilakukan setelah pratinjau website disetujui dan sebelum publikasi akhir ke domain aktif.</p>

      <h2>2. Pengumpulan Materi &amp; Kuota Revisi</h2>
      <p>Klien mengirimkan materi inti (nama usaha, logo bila ada, foto produk atau layanan, deskripsi, dan kontak). Apabila materi belum lengkap, tim Dunia Website membantu menyusun struktur teks agar siap tayang. Setiap paket memiliki kuota revisi tertera: Landing 1x revisi minor, Starter 2x revisi, Medium 3x revisi, Premium 3x revisi, dan Pro 4x revisi.</p>

      <h2>3. Kepemilikan Domain &amp; Biaya Tahunan</h2>
      <p>Paket Starter, Medium, Premium, dan Pro sudah termasuk pendaftaran domain (.com/.id/.my.id) dan hosting untuk tahun pertama atas nama atau identitas resmi usaha klien. Biaya perpanjangan domain dan hosting untuk tahun kedua dan seterusnya diinformasikan secara terbuka sejak awal.</p>

      <h2>4. Garansi &amp; Dukungan Setelah Tayang</h2>
      <p>Setelah website online dan diserahterimakan, klien memperoleh panduan pengelolaan serta garansi perbaikan bug teknis selama 7 hingga 60 hari sesuai kelas paket yang dibeli. Permintaan fitur baru di luar lingkup paket yang disepakati akan dihitung sebagai penambahan fitur terpisah secara transparan.</p>
    </article>
  </div>
</section>
@endsection
