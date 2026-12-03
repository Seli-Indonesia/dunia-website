@extends('layouts.app', ['title'=>'Testimoni – Dunia Website','desc'=>'Testimoni klien Dunia Website.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Testimoni</div>
    <h1 class="rv">Testimoni</h1>
    <p class="lead rv">Cerita dari klien yang sudah online bersama kami.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull" id="testimoni">
  <div class="wrap">
    @forelse(config('dunia.testimonials') as $t)
      <blockquote class="quote rv"><p>{{ $t['text'] }}</p><cite>{{ $t['name'] }}, {{ $t['role'] }}</cite></blockquote>
    @empty
      <div class="empty rv">
        <i class="ic"><svg viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/></svg></i>
        <h2>Jadilah klien pertama kami</h2>
        <p>Belum ada testimoni. Mulai konsultasi dan ceritakan hasilnya di sini.</p>
        <a class="btn" href="{{ $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi.') }}" target="_blank" rel="noopener">Mulai konsultasi <span class="arr">→</span></a>
      </div>
    @endforelse
  </div>
</section>
@endsection
