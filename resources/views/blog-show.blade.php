@extends('layouts.app', ['title'=>$post['title'].' – Dunia Website','desc'=>\Illuminate\Support\Str::limit($post['text'],150)])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('blog') }}">Blog</a></div>
    <h1 style="max-width:20ch">{{ $post['title'] }}</h1>
  </div>
  <div class="wave"></div>
</div>
<section class="pull">
  <div class="wrap">
    <div class="card article">
      <a class="back" href="{{ route('blog') }}">← Semua artikel</a>
      <p>{{ $post['text'] }}</p>
    </div>
  </div>
</section>
@endsection
