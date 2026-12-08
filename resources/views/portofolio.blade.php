@extends('layouts.app', ['title'=>'Portofolio – Dunia Website','desc'=>'Hasil pengerjaan website dan proyek klien Dunia Website untuk paket Landing, Company, Medium, Premium, dan Pro.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($cats = config('dunia.portfolio_categories'))
@php($order = array_keys($cats))
@php($all = collect(config('dunia.portfolio'))->sortBy(fn($w) => array_search($w['cat'], $order))->values()->all())
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Portofolio</div>
    <h1 class="rv">Portofolio</h1>
    <p class="lead rv">{{ count($all) }} website proyek klien dari {{ count($cats) }} paket, mulai Landing sampai Pro. Klik salah satu untuk membuka webnya langsung.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="portofolio">
  <div class="wrap">
    <div class="pfwrap rv">
      <div class="tfilter" data-pfilter role="group" aria-label="Filter paket">
        <button type="button" class="on" data-cat="all" aria-pressed="true">Semua <em>{{ count($all) }}</em></button>
        @foreach($cats as $slug => $label)
        <button type="button" data-cat="{{ $slug }}" aria-pressed="false">{{ $label }} <em>{{ collect($all)->where('cat', $slug)->count() }}</em></button>
        @endforeach
      </div>
    </div>
    <div class="port" data-port>
      @foreach($all as $i => $w)
        @include('partials.mock', ['i' => $i, 'w' => $w])
      @endforeach
    </div>
    <nav class="ppag" data-ppag data-per-page="6" aria-label="Navigasi halaman portofolio" hidden></nav>
    <p class="note">Seluruh website di atas merupakan hasil pengerjaan tim kami untuk proyek klien yang sudah online. Setiap proyek dibuka di tab baru.</p>
  </div>
</section>
@endsection
