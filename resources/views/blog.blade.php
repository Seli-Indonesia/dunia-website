@php($bCats = config('dunia.blog_categories'))
@php($posts = \App\Support\BlogRepository::allPublished())
@extends('layouts.app', [
  'title' => 'Blog & Panduan Website UMKM, SEO, GEO & Toko Online - Dunia Website',
  'desc'  => count($posts).' artikel edukasi praktis seputar Website UMKM, SEO & GEO, Toko Online, Strategi Bisnis, dan Panduan Teknis domain, hosting serta panel admin.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Blog', 'url' => url('/blog')],
  ],
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Blog</div>
    <h1>Blog &amp; Panduan <span class="gt">Website Bisnis</span></h1>
    <p class="lead">{{ count($posts) }} panduan praktis untuk pemilik usaha: strategi Website UMKM, SEO &amp; GEO, Toko Online, hingga teknis domain &amp; panel admin.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="blog-list">
  <div class="wrap">
    <h2 class="sr-only">Daftar artikel berdasarkan kategori</h2>
    <div class="pfwrap">
      <div class="tfilter" data-bfilter role="group" aria-label="Filter kategori artikel blog">
        <button type="button" class="on" data-bcat="all" aria-pressed="true">Semua</button>
        @foreach($bCats as $bc)
        <button type="button" data-bcat="{{ $bc }}" aria-pressed="false">{{ $bc }}</button>
        @endforeach
      </div>
    </div>

    <div class="posts" data-bposts>
      @foreach($posts as $i => $b)
      @php($cov = \App\Support\BlogRepository::resolveCoverMedia($b['img'] ?? ''))
      <article class="post" data-bcat="{{ $b['cat'] }}">
        <a class="post-link" href="{{ route('blog.show', $b['slug'] ?? \Illuminate\Support\Str::slug($b['title'])) }}">
          <div class="post-cov">
            <img
              src="{{ $cov['src'] }}"
              @if(!empty($cov['srcset']))
              srcset="{{ $cov['srcset'] }}"
              sizes="(max-width: 680px) 92vw, (max-width: 1080px) 46vw, 376px"
              @endif
              alt="{{ $b['alt'] }}"
              width="1200"
              height="750"
              loading="{{ $i < 3 ? 'eager' : 'lazy' }}"
              @if($i === 0) fetchpriority="high" @endif
              decoding="{{ $i === 0 ? 'auto' : 'async' }}"
            >
          </div>
          <div class="bd">
            <div class="post-meta">
              <span class="pbadge pbadge-biz">{{ $b['cat'] }}</span>
              <time datetime="{{ $b['date'] }}">{{ $b['date_label'] }}</time>
            </div>
            <h3>{{ $b['title'] }}</h3>
            <p class="post-exc">{{ $b['text'] }}</p>
            <div class="post-foot">
              <small>{{ $b['author'] }} ({{ $b['read_time'] }})</small>
              <span class="post-more">Baca Selengkapnya</span>
            </div>
          </div>
        </a>
      </article>
      @endforeach
    </div>

    <nav class="ppag" data-bpag data-per-page="9" aria-label="Navigasi halaman blog" hidden></nav>
  </div>
</section>
@endsection
