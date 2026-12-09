@extends('layouts.app', [
  'title' => 'Kebijakan Privasi & Perlindungan Data Klien - Dunia Website',
  'desc'  => 'Kebijakan pengelolaan data kontak, materi usaha, kredensial akun domain/hosting, serta keamanan privasi klien di website Dunia Website.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Kebijakan Privasi', 'url' => url('/kebijakan-privasi')],
  ],
])
@php($ct = config('dunia.contact'))
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Kebijakan Privasi</div>
    <h1>Kebijakan <span class="gt">Privasi</span></h1>
    <p class="lead">Komitmen Dunia Website dalam menjaga kerahasiaan data kontak, materi bisnis, dan kredensial akun pelanggan.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull">
  <div class="wrap">
    <article class="card article legal-card">
      <h2>1. Data yang Kami Kumpulkan</h2>
      <p>Saat Anda berkonsultasi melalui WhatsApp, email, atau formulir halaman Kontak, kami hanya mencatat informasi yang Anda kirimkan secara sukarela, meliputi nama, nama usaha, nomor kontak, serta kebutuhan website.</p>

      <h2>2. Tujuan Penggunaan Data</h2>
      <p>Seluruh materi usaha, foto produk, informasi harga, dan akun domain atau panel admin digunakan khusus untuk membangun, menguji, dan mempublikasikan website pesanan Anda. Kami tidak menjual maupun membagikan data kontak klien kepada pihak ketiga di luar kebutuhan pendaftaran domain dan infrastruktur hosting resmi.</p>

      <h2>3. Keamanan Akses &amp; Serah Terima</h2>
      <p>Setelah website selesai dan lunas, kredensial akses diserahkan kepada klien dengan rekomendasi pembaruan kata sandi berkala. Untuk permintaan penghapusan atau pembaruan data komunikasi, Anda dapat menghubungi kami lewat email <a href="mailto:{{ $ct['email'] }}">{{ $ct['email'] }}</a>.</p>
    </article>
  </div>
</section>
@endsection
