@extends('layouts.app', [])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="hero">
  <div class="wrap">
    <div>
      <div class="badge rv"><i>BARU</i> Website mulai Rp100.000</div>
      <h1 class="rv" style="--d:.06s">Bisnis Anda layak <span class="gt">dikenal di seluruh dunia.</span></h1>
      <p class="sub rv" style="--d:.12s">Dari satu halaman sampai toko online dengan pembayaran otomatis. Cepat dibuka, rapi di HP, dan mudah ditemukan di Google.</p>
      <div class="cta rv" style="--d:.18s">
        <a class="btn" href="{{ route('layanan-paket') }}">Lihat 5 paket <span class="arr">→</span></a>
        <a class="btn ghost" href="{{ $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi.') }}" target="_blank" rel="noopener">Konsultasi gratis</a>
      </div>
      <ul class="chips rv" style="--d:.24s"><li>Domain &amp; panel admin</li><li>Rapi di HP</li><li>Siap SEO</li></ul>
    </div>
    <div class="herovis" aria-hidden="true">
      <span class="glow"></span>
      <span class="ring r1"></span><span class="ring r2"></span>
      <div class="laptop">
        <div class="lscreen">
          <div class="bar"><i></i><i></i><i></i><em>duniawebsite.com</em></div>
          <div class="site">
            <div class="snav"><span class="sl"></span><span class="sm"></span><span class="sm"></span><span class="sm"></span><span class="sp"></span></div>
            <div class="shero">
              <div class="stx"><b></b><b></b><b class="t"></b><span></span></div>
              <img src="{{ asset('images/logo-icon.png') }}" alt="" width="120" height="134">
            </div>
            <div class="scards"><div></div><div></div><div></div></div>
          </div>
        </div>
        <div class="lbase"></div>
      </div>
      <div class="phone">
        <div class="notch"></div>
        <div class="pscr">
          <div class="ph-hero"><b></b><b></b><span></span></div>
          <div class="ph-cards"><div></div><div></div><div></div><div></div></div>
        </div>
      </div>
      <div class="fcard fc1"><span class="fi"><svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/></svg></span><span>Pesan baru masuk<small>via tombol WhatsApp</small></span></div>
      <div class="fcard fc2"><span class="fi"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></span><span>Pembayaran berhasil<small>otomatis lewat Midtrans</small></span></div>
      <div class="fcard fc3"><span class="fi"><svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg></span><span>Cepat dibuka<small>ringan &amp; responsif</small></span></div>
    </div>
  </div>
  <div class="wave"></div>
</div>

<div class="stats">
  <div class="wrap">
    <div class="box rv">
      <div class="stat"><b data-count="5">5</b><span>Paket pilihan</span></div>
      <div class="stat"><b data-count="100" data-prefix="Rp" data-suffix="rb">Rp100rb</b><span>Harga mulai</span></div>
      <div class="stat"><b data-count="4">4</b><span>Langkah sampai online</span></div>
      <div class="stat"><b data-count="100" data-suffix="%">100%</b><span>Rapi di HP</span></div>
    </div>
  </div>
</div>

<section id="layanan">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Layanan &amp; paket</span><h2>Pilih layanan yang <span class="gt">sesuai usaha Anda</span></h2></div>
    <p class="lead center rv">Klik salah satu untuk melihat isi, fitur, dan harganya. Naik paket kapan saja.</p>
    <div class="rv">@include('partials.showcase')</div>
  </div>
</section>

<section id="kenapa" class="alt">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Kenapa Dunia Website</span><h2>Sederhana, jelas, dan <span class="gt">mudah dipakai</span></h2></div>
    <p class="lead center rv">Empat hal yang kami jaga di setiap website.</p>
    @php($pk = collect(config('dunia.packages')))
    @php($max = $pk->max('price'))
    <div class="bb">
      <div class="bc b1 rv">
        <span class="lbl">Harga jelas</span>
        <h3>Mulai <em class="gt">Rp100rb</em></h3>
        <p>Setiap paket menuliskan apa saja yang Anda dapat.</p>
        <div class="bars">
          @foreach($pk as $p)
          <div><i style="height:{{ max(14, round($p['price'] / $max * 100)) }}%"></i><span>{{ $p['name'] }}</span></div>
          @endforeach
        </div>
      </div>
      <div class="bc b2 rv" style="--d:.08s">
        <span class="lbl">Bisa naik paket</span>
        <h3>Tumbuh bersama usaha</h3>
        <p>Website dikembangkan dari yang sudah ada, cukup bayar selisihnya.</p>
        <div class="ladder">@foreach($pk as $p)<span>{{ $p['name'] }}</span>@if(!$loop->last)<i>→</i>@endif @endforeach</div>
      </div>
      <div class="bc b3 rv" style="--d:.12s">
        <span class="lbl">Ubah isi sendiri</span>
        <h3>Panel admin</h3>
        <p>Tersedia mulai paket Medium.</p>
        <div class="adm"><div><u></u><i class="sw on"></i></div><div><u></u><i class="sw"></i></div><div><u class="s"></u><i class="sw on"></i></div></div>
      </div>
      <div class="bc b4 rv" style="--d:.16s">
        <span class="lbl">Chat langsung</span>
        <h3>Konsultasi via WhatsApp</h3>
        <div class="chat"><p class="in">Halo, saya ingin buat website.</p><p class="out">Siap, ceritakan usaha Anda ya.</p></div>
      </div>
    </div>
  </div>
</section>

@include('partials.tech')

<section id="paket" class="dark">
  <i class="wv wt" style="--wc:#fff"></i><i class="wv wb" style="--wc:var(--bg)"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Paket &amp; harga</span><h2>Temukan paket yang <span class="gt">pas</span></h2></div>
    <p class="lead center rv">Pilih kebutuhan Anda, kami tunjukkan paket yang cocok.</p>
    <div class="finder rv" data-finder>
      <div class="fch">
        <button type="button" data-pkg="Landing">Promo satu penawaran</button>
        <button type="button" data-pkg="Company">Profil usaha + domain</button>
        <button type="button" data-pkg="Medium">Ubah isi sendiri</button>
        <button type="button" data-pkg="Premium">Mulai jualan online</button>
        <button type="button" data-pkg="Pro">Pembayaran otomatis</button>
      </div>
      <p class="fres" aria-live="polite">Pilih salah satu kebutuhan di atas.</p>
    </div>
    @include('partials.packages')
  </div>
</section>

<section id="proses">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Cara kerja</span><h2>Dari ide sampai online</h2></div>
    <p class="lead center rv">Empat langkah, dengan kabar progres di setiap tahap.</p>
    @include('partials.steps')
    <p class="center rv" style="text-align:center;margin-top:34px"><a class="btn" href="{{ route('cara-order') }}">Lihat cara order <span class="arr">→</span></a></p>
  </div>
</section>

<section id="contoh" class="alt">
  <div class="wrap">
    <div class="carhead">
      <div class="head rv"><span class="eyebrow">Portofolio</span><h2>Contoh desain yang bisa kami buat</h2><p class="lead" style="margin-bottom:0">Geser untuk melihat. Proyek klien akan ditampilkan di sini.</p></div>
      <div class="cbtns"><button type="button" class="cbtn" data-dir="-1" aria-label="Sebelumnya">←</button><button type="button" class="cbtn" data-dir="1" aria-label="Berikutnya">→</button></div>
    </div>
    <div class="car" data-car tabindex="0" aria-label="Contoh desain">
      @foreach(config('dunia.portfolio') as $i => $w)
        @include('partials.mock', ['i' => $i, 'w' => $w])
      @endforeach
    </div>
  </div>
</section>

<section id="faq">
  <div class="wrap two-c faqw">
    <div class="rv">
      <span class="eyebrow">FAQ</span>
      <h2>Masih ada <span class="gt">pertanyaan?</span></h2>
      <p class="lead">Jawaban singkat untuk hal yang paling sering ditanyakan.</p>
      <a class="btn" href="{{ $wa.rawurlencode('Halo Dunia Website, saya ingin bertanya.') }}" target="_blank" rel="noopener">Tanya lewat WhatsApp <span class="arr">→</span></a>
    </div>
    <div>
      @foreach(config('dunia.faq') as $f)
      <details class="rv" @if($loop->first) open @endif><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
      @endforeach
    </div>
  </div>
</section>
@endsection
