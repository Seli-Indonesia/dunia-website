<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
  $seo = config('dunia.seo');
  $ct = config('dunia.contact');
  $desc = $desc ?? 'Jasa pembuatan website UMKM Jogja & Indonesia mulai Rp100.000: landing page, Website Starter berdomain, website usaha panel admin, hingga toko online Midtrans.';
  $title = $title ?? config('dunia.brand').' - Jasa Pembuatan Website UMKM Jogja & Indonesia mulai Rp100.000';
  $offers = collect(config('dunia.packages'))->map(fn ($p) => [
    '@type' => 'Offer',
    'name' => 'Paket '.$p['name'].' ('.$p['service_label'].')',
    'priceCurrency' => 'IDR',
    'price' => $p['price'],
    'availability' => 'https://schema.org/InStock',
    'itemOffered' => [
      '@type' => 'Service',
      'name' => $p['service_label'].' - Paket '.$p['name'],
      'description' => implode('. ', $p['features']),
    ],
  ])->all();

  $biz = [
    '@type' => ['LocalBusiness', 'ProfessionalService'],
    '@id' => url('/').'#business',
    'name' => config('dunia.brand'),
    'url' => url('/'),
    'logo' => asset('images/logo.png'),
    'image' => $seo['og_image'] ?: asset('images/og.png'),
    'telephone' => '+'.config('dunia.wa'),
    'email' => $ct['email'],
    'description' => $desc,
    'areaServed' => ['Yogyakarta', 'Indonesia'],
    'priceRange' => 'Rp100.000 - Rp5.000.000',
    'sameAs' => ['https://www.instagram.com/'.$ct['ig']],
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => $ct['street'],
      'addressLocality' => $ct['city'],
      'addressRegion' => $ct['region'],
      'postalCode' => $ct['postal'],
      'addressCountry' => 'ID',
    ],
    'openingHoursSpecification' => [[
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
      'opens' => '09:00',
      'closes' => '20:00',
    ]],
    'hasOfferCatalog' => [
      '@type' => 'OfferCatalog',
      'name' => 'Paket Jasa Pembuatan Website Dunia Website',
      'itemListElement' => $offers,
    ],
  ];

  $graph = [$biz];
  if (!empty($faq)) {
    $graph[] = [
      '@type' => 'FAQPage',
      'mainEntity' => collect(config('dunia.faq'))->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
      ])->all(),
    ];
  }
  if (!empty($breadcrumbs) && is_array($breadcrumbs)) {
    $graph[] = [
      '@type' => 'BreadcrumbList',
      'itemListElement' => collect($breadcrumbs)->values()->map(fn ($bc, $idx) => [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'name' => $bc['name'],
        'item' => $bc['url'],
      ])->all(),
    ];
  }
  if (!empty($articleSchema) && is_array($articleSchema)) {
    $graph[] = $articleSchema;
  }

  $schema = ['@context' => 'https://schema.org', '@graph' => $graph];
  $gid = $seo['ga_id'] ?: $seo['ads_id'];
  $fullAddr = $ct['street'].', '.$ct['city'].', '.$ct['region'].' '.$ct['postal'];
  $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($fullAddr);
  $ogImg = $seo['og_image'] ?: asset('images/og.png');
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $desc }}">
@if(!empty($noindex))
<meta name="robots" content="noindex, nofollow">
@endif
@if(config('dunia.supabase.url') && config('dunia.supabase.anon_key'))
<meta name="dw-sb-url" content="{{ config('dunia.supabase.url') }}">
<meta name="dw-sb-key" content="{{ config('dunia.supabase.anon_key') }}">
@endif
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
<meta name="theme-color" content="#050C2B">
<meta property="og:type" content="{{ !empty($articleSchema) ? 'article' : 'website' }}">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="{{ config('dunia.brand') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $ogImg }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $desc }}">
<meta name="twitter:image" content="{{ $ogImg }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@if($gid)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $gid }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());
@if($seo['ga_id'])gtag('config','{{ $seo['ga_id'] }}');@endif
@if($seo['ads_id'])gtag('config','{{ $seo['ads_id'] }}');@endif</script>
@endif
@if($seo['pixel_id'])
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $seo['pixel_id'] }}');fbq('track','PageView');</script>
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dunia.css') }}?v={{ filemtime(public_path('css/dunia.css')) }}">
<script>document.documentElement.className='js'</script>
</head>
<body>
@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($waHi = $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi pembuatan website.'))
<header class="top">
  <div class="wrap">
    <nav aria-label="Menu utama">
      <a class="logo" href="{{ route('home') }}">
        <img src="{{ asset('images/logo-icon.png') }}" alt="Logo Dunia Website" width="36" height="40">
        <span class="lt"><b>Dunia</b><b class="w">Website</b></span>
      </a>
      <button class="burger" type="button" aria-label="Buka menu navigasi" aria-expanded="false"><span></span></button>
      <ul>
        <li><a href="{{ route('tentang') }}" @if(request()->routeIs('tentang*')) aria-current="page" class="on" @endif>Tentang Kami</a></li>
        <li><a href="{{ route('layanan-paket') }}" @if(request()->routeIs('layanan-paket*')) aria-current="page" class="on" @endif>Layanan &amp; Paket</a></li>
        <li><a href="{{ route('portofolio') }}" @if(request()->routeIs('portofolio*')) aria-current="page" class="on" @endif>Portofolio</a></li>
        <li><a href="{{ route('cara-order') }}" @if(request()->routeIs('cara-order*')) aria-current="page" class="on" @endif>Cara Order</a></li>
        <li><a href="{{ route('blog') }}" @if(request()->routeIs('blog*')) aria-current="page" class="on" @endif>Blog</a></li>
        <li><a href="{{ route('kontak') }}" @if(request()->routeIs('kontak*')) aria-current="page" class="on" @endif>Kontak</a></li>
        <li><a class="btn sm" href="{{ $waHi }}" target="_blank" rel="noopener">Chat WhatsApp</a></li>
      </ul>
    </nav>
  </div>
</header>

<main id="main-content">
@yield('content')
</main>

<footer>
  <div class="wrap">
    <div class="fcta-row">
      <h2 class="fcta-title">Punya rencana buat website usaha? <span>Mari wujudkan.</span></h2>
      <a class="fcta-btn" href="{{ $waHi }}" target="_blank" rel="noopener">
        <span>Chat via WhatsApp</span>
        <span class="fcta-arr" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M9 7h8v8"/></svg>
        </span>
      </a>
    </div>

    <div class="fgrid">
      <div class="fcol fcol-brand">
        <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo-icon.png') }}" alt="Logo Dunia Website" width="36" height="40"><span class="lt"><b>Dunia</b><b class="w">Website</b></span></a>
        <p class="fdesc">Jasa pembuatan website profesional untuk UMKM dan bisnis berkembang di Yogyakarta serta seluruh Indonesia. Dari landing page fokus promo hingga toko online pembayaran otomatis.</p>
        <div class="fsocial" aria-label="Saluran kontak Dunia Website">
          <a class="fsoc" href="{{ $waHi }}" target="_blank" rel="noopener" data-tooltip="Chat WhatsApp" aria-label="Chat WhatsApp Dunia Website (+62 878-1065-6600)">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/></svg>
          </a>
          <a class="fsoc" href="https://www.instagram.com/{{ $ct['ig'] }}" target="_blank" rel="noopener" data-tooltip="{{ '@'.$ct['ig'] }}" aria-label="Instagram resmi {{ '@'.$ct['ig'] }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".8"/></svg>
          </a>
          <a class="fsoc" href="mailto:{{ $ct['email'] }}" data-tooltip="{{ $ct['email'] }}" aria-label="Kirim email ke {{ $ct['email'] }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          </a>
        </div>
      </div>
      <div class="fcol fcol-srv">
        <h3>Layanan</h3>
        <ul class="flist">
          @foreach(config('dunia.packages') as $fp)
          <li><a href="{{ route('layanan-paket') }}#paket-{{ $fp['slug'] }}">{{ $fp['footer_label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="fcol fcol-menu">
        <h3>Menu</h3>
        <ul class="flist">
          <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
          <li><a href="{{ route('layanan-paket') }}">Layanan &amp; Paket</a></li>
          <li><a href="{{ route('portofolio') }}">Portofolio</a></li>
          <li><a href="{{ route('cara-order') }}">Cara Order</a></li>
          <li><a href="{{ route('blog') }}">Blog</a></li>
          <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
      </div>
      <div class="fcol fcol-contact">
        <h3>Lokasi &amp; Jam Kerja</h3>
        <a class="faddr-link" href="{{ $mapsUrl }}" target="_blank" rel="noopener" aria-label="Buka alamat kantor Dunia Website di Google Maps">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
          <span>{{ $fullAddr }}</span>
        </a>
        <p class="fhours">{{ $ct['hours_short'] }}</p>
      </div>
    </div>

    <div class="fmark-wrap" aria-hidden="true">
      <div class="fmark-text">DUNIA WEBSITE</div>
    </div>
  </div>

  <div class="copy-bar">
    <div class="wrap">
      <div class="copy">
        <span>© {{ date('Y') }} {{ config('dunia.brand') }}. Seluruh hak dilindungi.</span>
        <nav class="copy-links" aria-label="Tautan hukum">
          <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a>
          <a href="{{ route('syarat-ketentuan') }}">Syarat &amp; Ketentuan</a>
        </nav>
      </div>
    </div>
  </div>
</footer>

<div id="dw-preview" class="dw-pv" role="dialog" aria-modal="true" aria-labelledby="dw-pv-title" hidden>
  <div class="dw-pv-box">
    <div class="dw-pv-top">
      <div class="dw-pv-meta">
        <span id="dw-pv-badge" class="pv-badge">Paket</span>
        <span id="dw-pv-cat" class="pv-cat">Kategori</span>
        <strong id="dw-pv-title">Pratinjau Website</strong>
      </div>
      <button type="button" id="dw-pv-close" class="dw-lb-btn" aria-label="Tutup jendela pratinjau">&times;</button>
    </div>
    <div class="dw-pv-frame">
      <div class="shot-bar"><i></i><i></i><i></i><em id="dw-pv-url">xar.biz.id</em></div>
      <div class="shot-view">
        <img id="dw-pv-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Pratinjau website proyek klien Dunia Website">
      </div>
    </div>
    <p id="dw-pv-desc" class="dw-pv-desc"></p>
    <div class="dw-pv-act">
      <a id="dw-pv-open" class="btn" href="https://xar.biz.id" target="_blank" rel="noopener noreferrer">Buka Website Langsung</a>
      <a id="dw-pv-wa" class="btn line" href="{{ $waHi }}" target="_blank" rel="noopener noreferrer">Konsultasi Paket Ini</a>
    </div>
  </div>
</div>

<button type="button" class="dw-totop" id="dw-totop" aria-label="Kembali ke atas halaman">
  <svg class="dw-totop-svg" viewBox="0 0 54 54" width="54" height="54" aria-hidden="true">
    <circle class="dw-totop-track" cx="27" cy="27" r="24"/>
    <circle class="dw-totop-ring" id="dw-totop-ring" cx="27" cy="27" r="24"/>
  </svg>
  <svg class="dw-totop-ico" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>
<a class="wafab" href="{{ $waHi }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp Dunia Website"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/></svg></a>
<script src="{{ asset('js/dunia.js') }}?v={{ filemtime(public_path('css/dunia.css')) . '-' . filemtime(public_path('js/dunia.js')) }}" defer></script>
<script>
document.addEventListener('click',function(e){var a=e.target.closest('a[href^="https://wa.me"]');if(!a)return;
if(window.gtag)gtag('event','generate_lead',{method:'whatsapp',link_text:a.textContent.trim()});
if(window.fbq)fbq('track','Contact');});
</script>
</body>
</html>
