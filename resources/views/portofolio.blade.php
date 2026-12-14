@php($activePorts = config('dunia.portfolio'))
@extends('layouts.app', [
  'title' => 'Portofolio Website UMKM & Bisnis Indonesia - Dunia Website',
  'desc'  => 'Jelajahi '.count($activePorts).' proyek website klien Dunia Website di kategori Kuliner, Klinik, Fitness, Konstruksi, SaaS, dan Company Profile dari Paket Landing hingga Pro.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Portofolio', 'url' => url('/portofolio')],
  ],
  'extraSchemas' => [[
    '@type' => 'CollectionPage',
    'name' => 'Portofolio Website Klien Dunia Website',
    'url' => url('/portofolio'),
    'mainEntity' => [
      '@type' => 'ItemList',
      'numberOfItems' => count($activePorts),
      'itemListElement' => collect($activePorts)->values()->map(fn ($w, $idx) => [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'name' => $w['title'],
        'url' => $w['url'],
      ])->all(),
    ],
  ]],
])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($pkgCats = config('dunia.portfolio_categories'))
@php($bizCats = config('dunia.business_categories'))
@php($all = collect(config('dunia.portfolio'))->values())
@php($firstImg = $all[0]['img'] ?? '')
@php($first680 = $firstImg ? preg_replace('/\.webp$/', '-680w.webp', $firstImg) : '')
@section('preload')
@if($firstImg && $first680 && file_exists(public_path($first680)))
<link rel="preload" as="image" href="{{ asset($first680) }}" imagesrcset="{{ asset($first680) }} 680w, {{ asset($firstImg) }} 1200w" imagesizes="(max-width: 680px) 92vw, (max-width: 1080px) 46vw, 376px" fetchpriority="high">
@elseif($firstImg)
<link rel="preload" as="image" href="{{ asset($firstImg) }}" fetchpriority="high">
@endif
@endsection
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Portofolio</div>
    <h1>Portofolio <span class="gt">Proyek Klien</span></h1>
    <p class="lead">{{ $all->count() }} website aktif hasil pengerjaan tim Dunia Website untuk berbagai bidang usaha UMKM hingga perusahaan.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="port-sec" id="portofolio">
  <div class="wrap">
    <h2 class="sr-only">Filter proyek berdasarkan kelas paket dan bidang usaha</h2>
    <div class="ptoolbar">
      <div class="ptabs" data-ppkg-tabs role="group" aria-label="Filter kelas paket">
        <button type="button" class="on" data-pkg="all" aria-pressed="true">Semua</button>
        @foreach($pkgCats as $pSlug => $pLabel)
        <button type="button" data-pkg="{{ $pSlug }}" aria-pressed="false">{{ $pLabel }}</button>
        @endforeach
      </div>

      <div class="ptools">
        <div class="pfield psearch-wrap">
          <label class="sr-only" for="psearch-input">Cari proyek portofolio</label>
          <svg class="psearch-ico" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
          <input id="psearch-input" class="psearch" type="search" data-psearch placeholder="Cari proyek..." autocomplete="off">
        </div>
        <div class="pfield pbiz-wrap">
          <label for="pbiz-select">Bidang Usaha</label>
          <select id="pbiz-select" data-pbiz-select>
            <option value="all">Semua Bidang</option>
            @foreach($bizCats as $bSlug => $bLabel)
            <option value="{{ $bSlug }}">{{ $bLabel }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <p class="pcount sr-only" data-pcount aria-live="polite">Menampilkan 1–{{ min(9, $all->count()) }} dari {{ $all->count() }} proyek klien</p>

    <div class="port" data-port>
      @foreach($all as $i => $w)
        @include('partials.mock', ['i' => $i, 'w' => $w, 'eager' => true, 'no_rv' => true])
      @endforeach
    </div>

    <div class="rempty" data-port-empty hidden>
      <p>Belum ada proyek publik pada kombinasi kategori dan paket ini. Sedang mencari referensi untuk bidang usaha tersebut?</p>
      <div class="cta" style="justify-content:center;margin-top:16px">
        <button type="button" class="btn line" data-preset>Tampilkan Semua Proyek</button>
        <a class="btn" href="{{ $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi pembuatan website untuk bidang usaha saya.') }}" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
      </div>
    </div>

    <nav class="ppag" data-ppag data-per-page="9" aria-label="Navigasi halaman portofolio" hidden></nav>
    <p class="note" data-pnote>Seluruh website di atas adalah hasil pengerjaan tim kami untuk proyek klien yang sudah online. Klik "Lihat Live Preview" untuk melihat pratinjau atau membuka situs langsung.</p>
  </div>
</section>
@endsection
