@extends('layouts.app', ['title'=>'Layanan Pembuatan Website – Dunia Website','desc'=>'Landing page, website usaha, online shop, hingga payment gateway dan pengiriman.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Layanan</div>
    <h1 class="rv">Layanan <span class="gt">kami</span></h1>
    <p class="lead rv">Pilih sesuai tahap usaha Anda, dan naik kapan saja.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="layanan">
  <div class="wrap">
    <div class="rv">@include('partials.showcase')</div>
  </div>
</section>
@endsection
