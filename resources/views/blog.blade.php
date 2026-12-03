@extends('layouts.app', ['title'=>'Blog – Tips Website untuk Usaha | Dunia Website','desc'=>'Tips singkat seputar website untuk usaha kecil dan menengah.'])
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Blog</div>
    <h1 class="rv">Blog</h1>
    <p class="lead rv">Tips singkat seputar website untuk usaha Anda.</p>
  </div>
  <div class="wave"></div>
</div>
<section class="pull">
  <div class="wrap">
    <div class="posts">
      @foreach(config('dunia.blog') as $b)
      <a class="post rv" style="--d:{{ $loop->index * .08 }}s" href="{{ route('blog.show', Str::slug($b['title'])) }}">
        <div class="cov"></div>
        <div class="bd">
          <h3>{{ $b['title'] }}</h3>
          <p>{{ \Illuminate\Support\Str::limit($b['text'], 110) }}</p>
          <span>Baca selengkapnya →</span>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endsection
