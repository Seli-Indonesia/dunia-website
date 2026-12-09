@php
$slug = \Illuminate\Support\Str::slug($post['title']);
$postUrl = route('blog.show', $slug);
$articleSchema = [
  '@type' => 'BlogPosting',
  'headline' => $post['title'],
  'description' => $post['text'],
  'image' => asset($post['img'] ?? 'images/og.png'),
  'datePublished' => $post['date'] ?? date('Y-m-d'),
  'dateModified' => $post['date'] ?? date('Y-m-d'),
  'author' => ['@type' => 'Organization', 'name' => $post['author'] ?? 'Tim Dunia Website'],
  'publisher' => ['@type' => 'Organization', 'name' => config('dunia.brand'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')]],
  'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $postUrl],
];
@endphp
@extends('layouts.app', [
  'title' => $post['title'].' - Blog Dunia Website',
  'desc'  => \Illuminate\Support\Str::limit($post['text'], 155),
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Blog', 'url' => url('/blog')],
    ['name' => $post['title'], 'url' => $postUrl],
  ],
  'articleSchema' => $articleSchema,
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('blog') }}">Blog</a><span>/</span>{{ $post['cat'] }}</div>
    <h1 style="max-width:24ch">{{ $post['title'] }}</h1>
    <div class="art-meta">
      <span class="pbadge pbadge-biz">{{ $post['cat'] }}</span>
      <time datetime="{{ $post['date'] }}">{{ $post['date_label'] }}</time>
      <span>Oleh {{ $post['author'] }}</span>
      <span>{{ $post['read_time'] }}</span>
    </div>
  </div>
  <div class="wave"></div>
</div>
<section class="pull">
  <div class="wrap">
    <article class="card article">
      <a class="back" href="{{ route('blog') }}">← Semua artikel blog</a>
      <div class="art-hero">
        <img src="{{ asset($post['img']) }}" alt="{{ $post['alt'] }}" width="800" height="500" decoding="async">
      </div>
      <p class="art-lead">{{ $post['text'] }}</p>
      @if(!empty($post['sections']))
        @foreach($post['sections'] as $sec)
        <h2>{{ $sec['h'] }}</h2>
        <p>{{ $sec['p'] }}</p>
        @if(!empty($sec['list']))
        <ul class="art-list">
          @foreach($sec['list'] as $li)
          <li>{{ $li }}</li>
          @endforeach
        </ul>
        @endif
        @endforeach
      @endif
      <div class="art-cta">
        <h3>Butuh website yang siap SEO &amp; mudah dikelola untuk usaha Anda?</h3>
        <p>Konsultasikan kebutuhan bisnis Anda secara gratis bersama tim Dunia Website Yogyakarta.</p>
        <div class="cta">
          <a class="btn" href="{{ route('layanan-paket') }}">Lihat 5 Paket Website</a>
          <a class="btn line" href="https://wa.me/{{ config('dunia.wa') }}?text={{ rawurlencode('Halo Dunia Website, saya habis membaca artikel: '.$post['title'].'. Saya ingin konsultasi.') }}" target="_blank" rel="noopener">Konsultasi WhatsApp</a>
        </div>
      </div>
    </article>
  </div>
</section>
@endsection
