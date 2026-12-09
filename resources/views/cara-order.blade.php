@extends('layouts.app', [
  'title' => 'Cara Order Website dalam 7 Langkah Lengkap & Transparan - Dunia Website',
  'desc'  => 'Panduan lengkap cara order website di Dunia Website Yogyakarta dalam 7 langkah: konsultasi, pembayaran DP, pengumpulan materi, pratinjau, uji coba, pelunasan, hingga garansi.',
  'hideCta' => true,
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Cara Order', 'url' => url('/cara-order')],
  ],
])
@php($waHi = 'https://wa.me/'.config('dunia.wa').'?text='.rawurlencode('Halo Dunia Website, saya ingin memesan pembuatan website untuk usaha saya.'))
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Cara Order</div>
    <h1>Cara Order <span class="gt">Website dalam 7 Langkah</span></h1>
    <p class="lead">Proses pemesanan website yang mudah, transparan, dan terarah. Kami membantu bisnis Anda memiliki website profesional mulai dari konsultasi hingga website siap digunakan untuk mengembangkan usaha.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="cara-order">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Alur Pemesanan Resmi</span><h2>Rincian 7 Tahap Pengerjaan &amp; Serah Terima</h2></div>
    <div class="order7-grid">
      @foreach(config('dunia.order_steps_7') as $step)
      <article class="o7-card">
        <div class="o7-top">
          <span class="o7-num" aria-hidden="true">{{ $step['num'] }}</span>
          <div class="o7-title-wrap">
            <h3>{{ $step['title'] }}</h3>
          </div>
        </div>
        <p class="o7-desc">{{ $step['desc'] }}</p>
        <div class="o7-io">
          <div class="o7-box o7-from">
            <span class="o7-lbl">Dari Anda</span>
            <ul>
              @foreach($step['from'] as $fItem)
              <li>{{ $fItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="o7-box o7-get">
            <span class="o7-lbl">Yang Anda Dapat</span>
            <ul>
              @foreach($step['deliver'] as $dItem)
              <li>{{ $dItem }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </article>
      @endforeach

      <article class="o7-card o7-cta">
        <div class="o7-cta-inner">
          <span class="o7-cta-tag">Langkah ke-8 · Mulai Proyek</span>
          <h3>Siap Memiliki Website Profesional?</h3>
          <p>Wujudkan website impian bisnis Anda bersama kami. Konsultasikan kebutuhan website sekarang dan dapatkan rekomendasi paket yang sesuai dengan usaha Anda.</p>
        </div>
        <div class="o7-cta-act">
          <a class="btn light o7-cta-btn" href="{{ $waHi }}" target="_blank" rel="noopener">Pesan Website Sekarang melalui WhatsApp</a>
          <a class="btn ghost o7-cta-sec" href="{{ route('layanan-paket') }}">Bandingkan 5 Paket Website</a>
        </div>
      </article>
    </div>
  </div>
</section>
@endsection
