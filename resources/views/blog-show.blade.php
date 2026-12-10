@php
  use Illuminate\Support\Str;

  $slug = Str::slug($post['title']);
  $canonical = url('/blog/'.$slug);

  $chunks = [$post['title'], $post['lead'] ?? ''];
  foreach ($post['takeaways'] ?? [] as $t) {
    $chunks[] = $t;
  }
  foreach ($post['sections'] ?? [] as $s) {
    $chunks[] = $s['h'] ?? '';
    $chunks[] = $s['p'] ?? '';
    $chunks[] = $s['p2'] ?? '';
    foreach ($s['sub'] ?? [] as $sb) {
      $chunks[] = $sb['h3'] ?? '';
      $chunks[] = $sb['p'] ?? '';
      foreach ($sb['list'] ?? [] as $li) {
        $chunks[] = $li;
      }
    }
    foreach ($s['list'] ?? [] as $li) {
      $chunks[] = $li;
    }
    if (!empty($s['table'])) {
      $chunks[] = $s['table']['caption'] ?? '';
      foreach ($s['table']['headers'] ?? [] as $th) {
        $chunks[] = $th;
      }
      foreach ($s['table']['rows'] ?? [] as $rw) {
        foreach ($rw as $td) {
          $chunks[] = $td;
        }
      }
    }
    if (!empty($s['case'])) {
      $chunks[] = $s['case']['title'] ?? '';
      $chunks[] = $s['case']['body'] ?? '';
    }
    if (!empty($s['link'])) {
      $chunks[] = ($s['link']['before'] ?? '').($s['link']['text'] ?? '').($s['link']['after'] ?? '');
    }
  }
  foreach ($post['faq'] ?? [] as $fq) {
    $chunks[] = $fq['q'] ?? '';
    $chunks[] = $fq['a'] ?? '';
  }
  $plainText = trim(preg_replace('/\s+/u', ' ', implode(' ', $chunks)));
  $wordCount = $plainText === '' ? 0 : count(preg_split('/\s+/u', $plainText));

  $tocItems = [];
  foreach ($post['sections'] ?? [] as $idx => $s) {
    $tocItems[] = [
      'id' => 'bab-'.($idx + 1).'-'.Str::slug($s['h']),
      'label' => $s['h'],
    ];
  }
  if (!empty($post['faq'])) {
    $tocItems[] = [
      'id' => 'faq-artikel',
      'label' => 'Pertanyaan yang Sering Diajukan',
    ];
  }

  $allPosts = collect(config('dunia.blog'));
  $sameCat = $allPosts->filter(fn ($b) => Str::slug($b['title']) !== $slug && $b['cat'] === $post['cat']);
  $otherCat = $allPosts->filter(fn ($b) => Str::slug($b['title']) !== $slug && $b['cat'] !== $post['cat']);
  $relatedPosts = $sameCat->merge($otherCat)->take(3)->values();

  $articleSchema = [
    '@type' => 'BlogPosting',
    '@id' => $canonical.'#article',
    'headline' => $post['title'],
    'description' => $post['text'],
    'image' => [
      '@type' => 'ImageObject',
      'url' => asset($post['img']),
      'width' => 1200,
      'height' => 750,
    ],
    'datePublished' => $post['date'] ?? date('Y-m-d'),
    'dateModified' => $post['date'] ?? date('Y-m-d'),
    'wordCount' => $wordCount,
    'articleSection' => $post['cat'],
    'inLanguage' => 'id-ID',
    'mainEntityOfPage' => [
      '@type' => 'WebPage',
      '@id' => $canonical,
    ],
    'author' => [
      '@type' => 'Organization',
      'name' => $post['author'] ?? config('dunia.brand'),
      'url' => url('/'),
    ],
    'publisher' => ['@id' => url('/').'#organization'],
  ];

  $extraSchemas = [];
  if (!empty($post['faq'])) {
    $extraSchemas[] = [
      '@type' => 'FAQPage',
      '@id' => $canonical.'#faq',
      'mainEntity' => collect($post['faq'])->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text' => $f['a'],
        ],
      ])->values()->all(),
    ];
  }

  $ctaData = $post['cta'] ?? [];
  $waQuery = $ctaData['primary_wa'] ?? ('Halo Dunia Website, saya baru membaca artikel '.$post['title'].' dan ingin berkonsultasi.');
  $waLink = 'https://wa.me/'.config('dunia.wa').'?text='.rawurlencode($waQuery);
@endphp
@extends('layouts.app', [
  'title' => $post['title'].' - Blog Dunia Website',
  'desc'  => $post['text'],
  'canonical' => $canonical,
  'ogImage' => asset($post['img']),
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Blog', 'url' => url('/blog')],
    ['name' => $post['title'], 'url' => $canonical],
  ],
  'articleSchema' => $articleSchema,
  'extraSchemas' => $extraSchemas,
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('blog') }}">Blog</a><span>/</span>{{ $post['cat'] }}</div>
    <span class="eyebrow">{{ $post['cat'] }}</span>
    <h1>{{ $post['title'] }}</h1>
    <div class="art-meta">
      <time datetime="{{ $post['date'] ?? date('Y-m-d') }}">{{ $post['date_label'] ?? '' }}</time>
      <span aria-hidden="true">&middot;</span>
      <span>{{ $post['author'] ?? 'Tim Dunia Website' }}</span>
      <span aria-hidden="true">&middot;</span>
      <span>{{ $post['read_time'] ?? '6 menit baca' }}</span>
      <span aria-hidden="true">&middot;</span>
      <span>{{ number_format($wordCount, 0, ',', '.') }} kata</span>
    </div>
  </div>
  <div class="wave"></div>
</div>

<section class="pull">
  <div class="wrap art-wrap">
    <a class="art-back" href="{{ route('blog') }}">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      <span>Kembali ke Semua Artikel</span>
    </a>

    <figure class="art-hero-fig">
      <div class="art-hero">
        <img
          src="{{ asset($post['img']) }}"
          alt="{{ $post['alt'] }}"
          width="1200"
          height="750"
          loading="eager"
          fetchpriority="high"
          decoding="async"
        >
      </div>
      @if(!empty($post['photo_credit']))
      <figcaption class="art-cap">{{ $post['alt'] }} &middot; {{ $post['photo_credit'] }}</figcaption>
      @endif
    </figure>

    <div class="art-shell">
      <article class="article">
        @if(!empty($post['takeaways']))
        <section class="art-takeaways" aria-label="Ringkasan inti artikel">
          <div class="art-take-head">
            <span class="art-take-ico" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>
            </span>
            <h2>Ringkasan Inti</h2>
          </div>
          <ul class="art-take-list">
            @foreach($post['takeaways'] as $take)
            <li>{{ $take }}</li>
            @endforeach
          </ul>
        </section>
        @endif

        <p class="art-lead">{{ $post['lead'] }}</p>

        @foreach($post['sections'] ?? [] as $idx => $s)
          @php($secId = 'bab-'.($idx + 1).'-'.Str::slug($s['h']))
          <section class="art-sec" id="{{ $secId }}">
            <h2>{{ $s['h'] }}</h2>
            <p>{{ $s['p'] }}</p>
            @if(!empty($s['p2']))
              <p>{{ $s['p2'] }}</p>
            @endif

            @foreach($s['sub'] ?? [] as $sb)
              <div class="art-sub">
                <h3>{{ $sb['h3'] }}</h3>
                <p>{{ $sb['p'] }}</p>
                @if(!empty($sb['list']))
                  <ul class="art-list">
                    @foreach($sb['list'] as $li)
                      <li>{{ $li }}</li>
                    @endforeach
                  </ul>
                @endif
              </div>
            @endforeach

            @if(!empty($s['table']))
              <div class="art-table-wrap" role="region" aria-label="{{ $s['table']['caption'] ?? $s['h'] }}" tabindex="0">
                <table class="art-table">
                  @if(!empty($s['table']['caption']))
                    <caption>{{ $s['table']['caption'] }}</caption>
                  @endif
                  <thead>
                    <tr>
                      @foreach($s['table']['headers'] as $th)
                        <th scope="col">{{ $th }}</th>
                      @endforeach
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($s['table']['rows'] as $row)
                      <tr>
                        @foreach($row as $cIdx => $cell)
                          @if($cIdx === 0)
                            <th scope="row">{{ $cell }}</th>
                          @else
                            <td>{{ $cell }}</td>
                          @endif
                        @endforeach
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif

            @if(!empty($s['list']))
              <ul class="art-list">
                @foreach($s['list'] as $li)
                  <li>{{ $li }}</li>
                @endforeach
              </ul>
            @endif

            @if(!empty($s['case']))
              <aside class="art-case" aria-label="{{ $s['case']['title'] }}">
                <h3>{{ $s['case']['title'] }}</h3>
                <p>{{ $s['case']['body'] }}</p>
              </aside>
            @endif

            @if(!empty($s['link']))
              <p class="art-inline-link">{{ $s['link']['before'] }}<a href="{{ url($s['link']['path']) }}">{{ $s['link']['text'] }}</a>{{ $s['link']['after'] }}</p>
            @endif
          </section>
        @endforeach

        @if(!empty($post['faq']))
        <section class="art-faq" id="faq-artikel">
          <h2>Pertanyaan yang Sering Diajukan</h2>
          <p class="art-faq-intro">Jawaban singkat atas pertanyaan praktis terkait topik di atas sebelum Anda berkonsultasi.</p>
          <div class="dw-faq-stack" data-faq>
            @foreach($post['faq'] as $fIdx => $fq)
              @php($qid = 'art-faq-q-'.$fIdx)
              @php($aid = 'art-faq-a-'.$fIdx)
              <article class="dw-faq-item {{ $fIdx === 0 ? 'is-open' : '' }}">
                <h3 class="dw-faq-heading">
                  <button
                    type="button"
                    id="{{ $qid }}"
                    class="dw-faq-btn"
                    aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}"
                    aria-controls="{{ $aid }}"
                  >
                    <span class="dw-faq-q">{{ $fq['q'] }}</span>
                    <span class="dw-faq-plus" aria-hidden="true">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                  </button>
                </h3>
                <div id="{{ $aid }}" class="dw-faq-panel" role="region" aria-labelledby="{{ $qid }}">
                  <div class="dw-faq-inner">
                    <p>{{ $fq['a'] }}</p>
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </section>
        @endif

        <section class="art-cta" aria-label="Ajakan konsultasi layanan Dunia Website">
          <h2>{{ $ctaData['title'] ?? 'Ingin menerapkan solusi ini di website usaha Anda?' }}</h2>
          <p>{{ $ctaData['body'] ?? 'Konsultasikan tujuan bisnis Anda dan pilih paket website resmi yang paling efisien bersama tim Dunia Website.' }}</p>
          <div class="cta">
            <a class="btn" href="{{ $waLink }}" target="_blank" rel="noopener">{{ $ctaData['primary_text'] ?? 'Konsultasi via WhatsApp' }}</a>
            <a class="btn ghost" href="{{ url($ctaData['secondary_path'] ?? '/layanan-paket') }}">{{ $ctaData['secondary_text'] ?? 'Lihat Layanan & Paket' }}</a>
          </div>
        </section>
      </article>

      <aside class="art-aside">
        <nav class="art-toc" aria-labelledby="art-toc-heading" data-toc>
          <div class="art-toc-bar">
            <p class="art-toc-title" id="art-toc-heading">Daftar Isi Artikel</p>
            <button type="button" class="art-toc-toggle" aria-expanded="true" aria-controls="art-toc-list" data-toc-toggle>
              <span>Tutup</span>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </button>
          </div>
          <ol class="art-toc-list" id="art-toc-list">
            @foreach($tocItems as $tIdx => $item)
            <li>
              <a href="#{{ $item['id'] }}" data-toc-link="{{ $item['id'] }}">
                <span class="art-toc-num">{{ sprintf('%02d', $tIdx + 1) }}</span>
                <span>{{ $item['label'] }}</span>
              </a>
            </li>
            @endforeach
          </ol>
        </nav>

        <div class="art-side-cta">
          <span class="eyebrow">Konsultasi Gratis</span>
          <p class="art-side-title">Butuh bantuan memilih paket website?</p>
          <p class="art-side-desc">Kami bantu rekomendasikan paket mulai Landing Rp 100rb hingga Pro Rp 5jt sesuai kondisi usaha Anda.</p>
          <p class="art-side-hours">{{ config('dunia.contact.hours_short') }}</p>
          <a class="btn sm" href="{{ $waLink }}" target="_blank" rel="noopener">Chat via WhatsApp</a>
        </div>
      </aside>
    </div>

    @if($relatedPosts->count() > 0)
    <section class="art-related-sec" aria-labelledby="art-related-title">
      <div class="art-related-head">
        <div>
          <span class="eyebrow">Baca Juga</span>
          <h2 id="art-related-title">Artikel Terkait</h2>
        </div>
        <a class="btn ghost sm" href="{{ route('blog') }}">Lihat Semua {{ $allPosts->count() }} Artikel</a>
      </div>
      <div class="posts">
        @foreach($relatedPosts as $rel)
        <article class="post">
          <a class="post-link" href="{{ route('blog.show', Str::slug($rel['title'])) }}">
            <div class="post-cov">
              <img
                src="{{ asset($rel['img']) }}"
                alt="{{ $rel['alt'] }}"
                width="1200"
                height="750"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="bd">
              <div class="post-meta">
                <span class="pbadge pbadge-biz">{{ $rel['cat'] }}</span>
                <time datetime="{{ $rel['date'] ?? '' }}">{{ $rel['date_label'] ?? '' }}</time>
              </div>
              <h3>{{ $rel['title'] }}</h3>
              <p class="post-exc">{{ $rel['text'] }}</p>
              <div class="post-foot">
                <small>{{ $rel['author'] ?? 'Tim Dunia Website' }} ({{ $rel['read_time'] ?? '6 menit baca' }})</small>
                <span class="post-more">Baca Selengkapnya</span>
              </div>
            </div>
          </a>
        </article>
        @endforeach
      </div>
    </section>
    @endif
  </div>
</section>
@endsection
