@extends('layouts.app', ['title'=>'Portofolio – Dunia Website','desc'=>'Contoh desain website dari Dunia Website.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Portofolio</div>
    <h1 class="rv">Portofolio</h1>
    <p class="lead rv">Contoh desain yang bisa kami buat. Proyek klien akan ditampilkan di sini.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="portofolio">
  <div class="wrap">
    <div class="port">
      @foreach(config('dunia.portfolio') as $i => $w)
        @include('partials.mock', ['i' => $i, 'w' => $w])
      @endforeach
    </div>
    <p class="note">Ini contoh desain, bukan proyek klien.</p>
  </div>
</section>
@endsection
