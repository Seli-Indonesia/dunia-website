@extends('layouts.app', [
  'title' => 'Blog & Panduan Website UMKM, SEO, GEO & Toko Online - Dunia Website',
  'desc'  => 'Artikel praktis seputar pembuatan website UMKM, optimasi SEO & AI Search (GEO), pilihan payment gateway Indonesia, serta manajemen domain dan hosting.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Blog', 'url' => url('/blog')],
  ],
])
@php($bCats = config('dunia.blog_categories'))
@php($posts = config('dunia.blog'))
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Blog</div>
    <h1 class="rv">Blog &amp; Panduan <span class="gt">Website Bisnis</span></h1>
    <p class="lead rv">Panduan ringkas dan aplikatif bagi pemilik usaha soal pembuatan website, SEO, GEO, dan transaksi toko online.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull" id="blog-list">
  <div class="wrap">
    <h2 class="sr-only">Daftar artikel berdasarkan kategori</h2>
    <div class="pfwrap rv">
      <div class="tfilter" data-bfilter role="group" aria-label="Filter kategori artikel blog">
        <button type="button" class="on" data-bcat="all" aria-pressed="true">Semua <em>{{ count($posts) }}</em></button>
        @foreach($bCats as $bc)
        @php($cnt = collect($posts)->where('cat', $bc)->count())
        <button type="button" data-bcat="{{ $bc }}" aria-pressed="false">{{ $bc }} <em>{{ $cnt }}</em></button>
        @endforeach
      </div>
    </div>

    <div class="posts" data-bposts>
      @foreach($posts as $i => $b)
      <article class="post rv" data-bcat="{{ $b['cat'] }}" style="--d:{{ ($i % 3) * .06 }}s">
        <a class="post-link" href="{{ route('blog.show', \Illuminate\Support\Str::slug($b['title'])) }}">
          <div class="post-cov">
            <img
              src="{{ asset($b['img']) }}"
              alt="{{ $b['alt'] }}"
              width="800"
              height="500"
              loading="lazy"
              decoding="async"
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

    <nav class="ppag" data-bpag data-per-page="6" aria-label="Navigasi halaman blog" hidden></nav>
  </div>
</section>
@endsection
