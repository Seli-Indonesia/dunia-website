@extends('layouts.app', ['faq' => true])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($allPorts = collect(config('dunia.portfolio')))
@php($bCats = config('dunia.business_categories'))
@php($heroPairs = config('dunia.hero_pairs'))
@php($hero0D = $heroPairs[0]['desktop_img'])
@php($hero0D680 = preg_replace('/\.webp$/', '-680w.webp', $hero0D))
@section('preload')
<link rel="preload" as="image" href="{{ asset($hero0D680) }}" imagesrcset="{{ asset($hero0D680) }} 680w, {{ asset($hero0D) }} 1200w" imagesizes="(max-width: 680px) 86vw, (max-width: 1080px) 48vw, 544px" fetchpriority="high">
@endsection
@section('content')
<div class="hero">
  <div class="wrap">
    <div>
      <div class="badge">Jasa Pembuatan Website UMKM &amp; Bisnis</div>
      <h1>Bisnis Anda layak <span class="gt">dikenal dan dipercaya online<span class="h1-dot">.</span></span></h1>
      <p class="sub">Jasa pembuatan website di Yogyakarta untuk UMKM hingga perusahaan seluruh Indonesia. Dari landing page Rp 100.000 sampai toko online payment gateway otomatis.</p>
      <div class="cta">
        <a class="btn" href="#paket">Lihat 5 paket &amp; harga</a>
        <a class="btn ghost" href="{{ $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi website usaha saya.') }}" target="_blank" rel="noopener">Konsultasi gratis WA</a>
      </div>
      <ul class="chips"><li>Domain milik klien</li><li>Panel admin mudah</li><li>Siap SEO &amp; AI Search (GEO)</li></ul>
    </div>
    <div class="herovis" data-hero-showcase>
      <span class="glow" aria-hidden="true"></span>
      <span class="ring r1" aria-hidden="true"></span><span class="ring r2" aria-hidden="true"></span>
      <div class="laptop">
        <div class="lscreen">
          <div class="bar"><i></i><i></i><i></i><em data-hs-url>{{ \App\Support\DisplayHost::for($heroPairs[0]['url'] ?? 'https://xar.biz.id', $heroPairs[0]['brand'] ?? '') }}</em></div>
          <div class="hs" data-hs="desktop" data-label>
            @foreach($heroPairs as $k => $pair)
            @php($d680 = preg_replace('/\.webp$/', '-680w.webp', $pair['desktop_img']))
            <div class="hs-slide{{ $k === 0 ? ' on' : '' }}" @if($k === 0) style="opacity:1;visibility:visible;transform:none;z-index:1" @else hidden @endif data-pair-idx="{{ $k }}" data-brand="{{ $pair['brand'] }}" data-name="{{ $pair['brand'] }}" data-pkg="Paket {{ $pair['pkg'] }}" data-host="{{ \App\Support\DisplayHost::for($pair['url'], $pair['brand']) }}">
              <img src="{{ asset($k === 0 ? $d680 : $pair['desktop_img']) }}" srcset="{{ asset($d680) }} 680w, {{ asset($pair['desktop_img']) }} 1200w" sizes="(max-width: 680px) 86vw, (max-width: 1080px) 48vw, 544px" alt="{{ $pair['alt_desktop'] }}" width="1200" height="750" decoding="{{ $k === 0 ? 'sync' : 'async' }}" @if($k === 0) loading="eager" fetchpriority="high" style="opacity:1;visibility:visible;transform:none" @else loading="lazy" @endif>
            </div>
            @endforeach
            <div class="hs-cap"><b data-cap-name>{{ $heroPairs[0]['brand'] }}</b><small data-cap-pkg>Paket {{ $heroPairs[0]['pkg'] }}</small></div>
          </div>
        </div>
        <div class="lbase" aria-hidden="true"></div>
      </div>
      <div class="phone">
        <div class="notch" aria-hidden="true"></div>
        <div class="pscr">
          <div class="hs phs" data-hs="mobile">
            @foreach($heroPairs as $k => $pair)
            <div class="hs-slide{{ $k === 0 ? ' on' : '' }}" @if($k === 0) style="opacity:1;visibility:visible;transform:none;z-index:1" @else hidden @endif data-pair-idx="{{ $k }}" data-brand="{{ $pair['brand'] }}">
              <img src="{{ asset($pair['mobile_img']) }}" alt="{{ $pair['alt_mobile'] }}" width="{{ $pair['mobile_w'] ?? 260 }}" height="{{ $pair['mobile_h'] ?? 490 }}" decoding="async" @if($k === 0) loading="eager" style="opacity:1;visibility:visible" @else loading="lazy" @endif>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="wave"></div>
</div>

<div class="stats">
  <div class="wrap">
    <div class="box">
      <div class="stat"><b>5</b><span>Paket layanan jelas</span></div>
      <div class="stat"><b>Rp 100.000</b><span>Harga mulai</span></div>
      <div class="stat"><b>7</b><span>Tahap order transparan</span></div>
      <div class="stat"><b>{{ $allPorts->count() }}</b><span>Proyek klien aktif</span></div>
    </div>
  </div>
</div>

<section id="layanan">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Layanan &amp; paket</span><h2>Bandingkan tiap layanan <span class="gt">sebelum memilih</span></h2></div>
    <p class="lead center rv">Pilih layanan sesuai kebutuhan usaha Anda, dari web promo fokus konversi hingga toko online otomatis.</p>
    <div class="rv">@include('partials.showcase')</div>
  </div>
</section>

<section id="paket" class="dark">
  <i class="wv wt" style="--wc:var(--bg)"></i><i class="wv wb" style="--wc:#fff"></i>
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Paket &amp; harga</span><h2>Temukan paket yang <span class="gt">pas</span></h2></div>
    <p class="lead center rv">Pilih kebutuhan usaha Anda untuk menyorot paket yang cocok, lengkap dengan estimasi kerja, revisi, domain, dan garansi.</p>
    <div class="finder rv" data-finder>
      <div class="fch">
        @foreach(config('dunia.packages') as $p)
        <button type="button" data-pkg="{{ $p['name'] }}" aria-pressed="false">{{ $p['finder_label'] }}</button>
        @endforeach
      </div>
      <p class="fres" aria-live="polite">Pilih salah satu kebutuhan di atas untuk melihat rekomendasi paket.</p>
    </div>
    @include('partials.packages')
  </div>
</section>

@include('partials.tech')

<section id="proses">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Cara Order</span><h2>Cara Order Website dalam <span class="gt">7 Langkah</span></h2></div>
    <p class="lead center rv">Proses pemesanan yang mudah, transparan, dan terarah dari konsultasi hingga website siap digunakan.</p>
    @include('partials.steps')
  </div>
</section>

<section id="portofolio" class="alt">
  <div class="wrap">
    <div class="carhead">
      <div class="head rv"><span class="eyebrow">Portofolio</span><h2>Website yang sudah kami bangun</h2><p class="lead" style="margin-bottom:0">Geser untuk melihat hasil pengerjaan proyek klien per kategori bisnis dan paket.</p></div>
      <div class="cbtns">
        <button type="button" class="cbtn" data-dir="-1" aria-label="Geser portofolio ke kiri">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="cbtn" data-dir="1" aria-label="Geser portofolio ke kanan">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>
    <div class="car" role="region" data-car tabindex="0" aria-label="Hasil proyek klien Dunia Website">
      @foreach($allPorts->unique('cat')->values() as $i => $w)
        @include('partials.mock', ['i' => $i, 'w' => $w, 'no_rv' => true])
      @endforeach
    </div>
    <p class="center rv" style="text-align:center;margin-top:8px"><a class="btn" href="{{ route('portofolio') }}">Lihat semua {{ $allPorts->count() }} proyek klien</a></p>
  </div>
</section>

@php($tlist = collect(config('dunia.testimonials')))
@if($tlist->count())
<section id="testimoni">
  <div class="wrap">
    <div class="head center rv"><span class="eyebrow">Ulasan &amp; bukti proyek</span><h2>Testimoni Klien &amp; Hasil Proyek <span class="gt">Jasa Pembuatan Website UMKM</span></h2></div>
    <p class="lead center rv">Dipercaya puluhan pemilik usaha di Yogyakarta dan seluruh Indonesia, dilengkapi bukti transaksi, percakapan WhatsApp, dan website yang sudah aktif.</p>

    <div class="rsummary rv" data-rv-summary>
      <div class="rscore">
        <strong class="rscore-num" data-rv-avg>5.0</strong>
        <div class="rscore-meta">
          <span class="rstars" role="img" aria-label="Rating 5 dari 5 bintang" data-rv-stars>★★★★★</span>
          <small data-rv-count>{{ $tlist->count() }} ulasan terverifikasi</small>
        </div>
      </div>
      <div class="rfilter" role="group" aria-label="Filter bukti testimoni">
        <button type="button" class="on" data-rfilter="all" aria-pressed="true">Semua</button>
        <button type="button" data-rfilter="tf" aria-pressed="false">Bukti TF</button>
        <button type="button" data-rfilter="wa" aria-pressed="false">Chat WA</button>
        <button type="button" data-rfilter="web" aria-pressed="false">Web Jadi</button>
      </div>
    </div>

    <p class="fstatus err" data-rv-status role="status" aria-live="polite" hidden></p>

    <div class="rv-car-wrap" data-rv-carousel>
      <div class="rv-car-bar">
        <p class="rv-hint">Geser atau gunakan tombol panah untuk membaca seluruh testimoni klien.</p>
        <div class="cbtns">
          <button type="button" class="cbtn" data-rv-dir="-1" aria-label="Geser testimoni ke kiri">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
          </button>
          <button type="button" class="cbtn" data-rv-dir="1" aria-label="Geser testimoni ke kanan">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
          </button>
        </div>
      </div>

      <div class="rtrack" role="region" data-sb-testimonials tabindex="0" aria-label="Daftar testimoni klien Dunia Website">
        @foreach($tlist as $i => $t)
        @php($pt = $t['proof_type'] ?? 'review')
        @php($bmap = ['tf' => ['Bukti TF', 'rbadge-tf'], 'wa' => ['Chat WA', 'rbadge-wa'], 'web' => ['Web Jadi', 'rbadge-web'], 'review' => ['Ulasan', 'rbadge-review']])
        @php($binfo = $bmap[$pt] ?? $bmap['review'])
        <article class="qcard grev" data-cat="{{ $pt }}">
          <header class="rhead">
            <span class="qav" aria-hidden="true">{{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
            <div class="rmeta">
              <b>{{ $t['name'] }}</b>
              <small>{{ $t['role'] }}</small>
            </div>
            <span class="rbadge {{ $binfo[1] }}">{{ $binfo[0] }}</span>
          </header>
          <div class="rrating-row">
            <span class="rstars" role="img" aria-label="Rating 5 dari 5 bintang">★★★★★</span>
            <span class="rdate">{{ $t['review_date'] ?? 'Klien Terverifikasi' }}</span>
          </div>
          <blockquote class="rquote">{{ $t['text'] }}</blockquote>
          <div class="qcard-foot">
            @if(!empty($t['project_label']) || !empty($t['project_url']))
            <div class="rproj">
              <span class="rproj-label">{{ $t['project_label'] ?? 'Proyek Website' }}</span>
              @if(!empty($t['project_url']))
              <a class="rlink" href="{{ $t['project_url'] }}" target="_blank" rel="noopener noreferrer">Lihat web</a>
              @endif
            </div>
            @endif
          </div>
        </article>
        @endforeach
      </div>

      <div class="rv-progress" aria-hidden="true">
        <div class="rv-progress-track">
          <span class="rv-progress-fill" data-rv-progress></span>
        </div>
      </div>
    </div>

    <div class="rempty" data-rv-empty hidden>
      <p>Belum ada testimoni di kategori ini.</p>
      <button type="button" class="btn line" data-rreset>Lihat semua ulasan</button>
    </div>
  </div>
</section>
@endif

<section id="faq" class="alt">
  @include('partials.faq', ['prefix' => 'home'])
</section>
@endsection

@section('modals')
@if($tlist->count())
<div id="dw-lightbox" class="dw-lb" role="dialog" aria-modal="true" aria-labelledby="dw-lb-title" hidden>
  <div class="dw-lb-top">
    <div class="dw-lb-meta">
      <span id="dw-lb-badge" class="rbadge rbadge-review">Bukti</span>
      <span id="dw-lb-title" class="dw-lb-count">1 / 1</span>
    </div>
    <button type="button" id="dw-lb-close" class="dw-lb-btn" aria-label="Tutup pratinjau">&times;</button>
  </div>
  <div class="dw-lb-stage">
    <button type="button" id="dw-lb-prev" class="dw-lb-btn dw-lb-nav dw-lb-prev" aria-label="Foto sebelumnya">&#8249;</button>
    <img id="dw-lb-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Bukti proyek klien Dunia Website">
    <button type="button" id="dw-lb-next" class="dw-lb-btn dw-lb-nav dw-lb-next" aria-label="Foto berikutnya">&#8250;</button>
  </div>
  <p id="dw-lb-cap" class="dw-lb-cap"></p>
</div>
@endif
@endsection
