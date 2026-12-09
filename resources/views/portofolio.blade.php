@extends('layouts.app', [
  'title' => 'Portofolio Website UMKM & Bisnis Indonesia - Dunia Website',
  'desc'  => 'Jelajahi 42 proyek website klien Dunia Website di kategori Kuliner, Klinik, Fitness, Konstruksi, SaaS, dan Company Profile dari Paket Landing hingga Pro.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Portofolio', 'url' => url('/portofolio')],
  ],
])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($pkgCats = config('dunia.portfolio_categories'))
@php($bizCats = config('dunia.business_categories'))
@php($all = collect(config('dunia.portfolio'))->values())
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Portofolio</div>
    <h1>Portofolio <span class="gt">Proyek Klien</span></h1>
    <p class="lead">{{ $all->count() }} website aktif hasil pengerjaan tim Dunia Website untuk berbagai bidang usaha UMKM hingga perusahaan.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="portofolio">
  <div class="wrap">
    <h2 class="sr-only">Filter proyek berdasarkan kategori bisnis dan kelas paket</h2>
    <div class="pcontrols">
      <div class="tfilter" data-pbiz role="group" aria-label="Filter kategori bisnis">
        <button type="button" class="on" data-bcat="all" aria-pressed="true">Semua <em>{{ $all->count() }}</em></button>
        @foreach($bizCats as $bSlug => $bLabel)
        @php($cnt = $all->where('bcat', $bSlug)->count())
        <button type="button" data-bcat="{{ $bSlug }}" aria-pressed="false">{{ $bLabel }} <em>{{ $cnt }}</em></button>
        @endforeach
      </div>

      <div class="ppkg-filter">
        <label for="ppkg-select">Kelas Paket:</label>
        <select id="ppkg-select" data-ppkg>
          <option value="all">Semua Paket</option>
          @foreach($pkgCats as $pSlug => $pLabel)
          <option value="{{ $pSlug }}">Paket {{ $pLabel }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <p class="pcount" data-pcount aria-live="polite">Menampilkan {{ $all->count() }} proyek klien</p>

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
