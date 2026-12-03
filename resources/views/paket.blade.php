@extends('layouts.app', ['title'=>'Paket & Harga Website mulai Rp100.000 – Dunia Website','desc'=>'5 paket pembuatan website: Landing Rp100.000 sampai Pro Rp5.000.000 dengan payment gateway Midtrans.','faq'=>true])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Paket</div>
    <h1 class="rv">Pilih paket yang <span class="gt">pas</span></h1>
    <p class="lead rv">Semakin besar kebutuhan, semakin lengkap fiturnya. Harga bisa disesuaikan setelah konsultasi.</p>
  </div>
</div>
<section id="paket" class="dark" style="padding-top:40px">
  <i class="wv wb" style="--wc:#fff"></i>
  <div class="wrap">
    @include('partials.packages')
  </div>
</section>
<section id="faq" class="alt">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">FAQ</span><h2>Pertanyaan umum</h2></div>
    <div class="faq">
    @foreach(config('dunia.faq') as $f)
    <details class="rv"><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
    @endforeach
    </div>
  </div>
</section>
@endsection
