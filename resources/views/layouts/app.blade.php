<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
  $seo = config('dunia.seo');
  $desc = $desc ?? 'Jasa pembuatan website mulai Rp100.000: landing page, website usaha dengan panel admin, online shop, hingga payment gateway Midtrans.';
  $title = $title ?? config('dunia.brand').' – Jasa Pembuatan Website'.($seo['city'] ? ' '.$seo['city'] : '').' mulai Rp100.000';
  $offers = collect(config('dunia.packages'))->map(fn ($p) => [
    '@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => $p['price'],
    'itemOffered' => ['@type' => 'Service', 'name' => 'Website paket '.$p['name'], 'description' => implode(', ', $p['features'])],
  ])->all();
  $biz = [
    '@type' => 'ProfessionalService', 'name' => config('dunia.brand'), 'url' => url('/'), 'logo' => asset('images/logo.png'),
    'telephone' => '+'.config('dunia.wa'), 'description' => $desc, 'areaServed' => $seo['area'],
    'priceRange' => 'Rp100.000 - Rp5.000.000', 'makesOffer' => $offers,
  ];
  $ct = config('dunia.contact');
  $biz['email'] = $ct['email'];
  $biz['sameAs'] = ['https://www.instagram.com/'.$ct['ig']];
  $biz['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $ct['street'], 'addressLocality' => $ct['city'], 'addressRegion' => $ct['region'], 'postalCode' => $ct['postal'], 'addressCountry' => 'ID'];
  $schema = ['@context' => 'https://schema.org', '@graph' => [$biz, [
    '@type' => 'FAQPage',
    'mainEntity' => collect(config('dunia.faq'))->map(fn ($f) => [
      '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ])->all(),
  ]]];
  if (empty($faq)) { array_pop($schema['@graph']); }
  $gid = $seo['ga_id'] ?: $seo['ads_id'];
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
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="{{ config('dunia.brand') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $seo['og_image'] ?: asset('images/og.png') }}">
<meta name="twitter:card" content="summary_large_image">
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
@php($waHi = $wa.rawurlencode('Halo Dunia Website, saya ingin konsultasi.'))
<header class="top">
  <div class="wrap">
    <nav aria-label="Menu utama">
      <a class="logo" href="{{ route('home') }}" aria-label="{{ config('dunia.brand') }}">
        <img src="{{ asset('images/logo-icon.png') }}" alt="" width="36" height="40">
        <span class="lt"><b>Dunia</b><b class="w">Website</b></span>
      </a>
      <button class="burger" type="button" aria-label="Buka menu" aria-expanded="false"><span></span></button>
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

<main>
@yield('content')
</main>

@unless(!empty($hideCta) || request()->routeIs('kontak', 'admin'))
<section class="contact">
  <div class="wrap rv">
    <span class="eyebrow">Mulai sekarang</span>
    <h2>Siap membawa usaha Anda <span class="gt">go online?</span></h2>
    <p>Ceritakan usaha Anda, kami bantu pilih paket yang paling sesuai. Konsultasi gratis, tanpa komitmen.</p>
    <div class="cta">
      <a class="btn light" href="{{ $waHi }}" target="_blank" rel="noopener">Chat WhatsApp <span class="arr">→</span></a>
      <a class="btn ghost" href="{{ route('layanan-paket') }}">Lihat paket &amp; harga</a>
    </div>
  </div>
</section>
@endunless

<footer>
  <div class="wrap">
    <div class="fgrid">
      <div>
        <a class="logo" href="{{ route('home') }}"><img src="{{ asset('images/logo-icon.png') }}" alt="" width="36" height="40"><span class="lt"><b>Dunia</b><b class="w">Website</b></span></a>
        <p>Jasa pembuatan website untuk usaha kecil dan menengah. Dari landing page sampai toko online dengan pembayaran otomatis.</p>
      </div>
      <div>
        <h4>Menu</h4>
        <ul>
          <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
          <li><a href="{{ route('layanan-paket') }}">Layanan &amp; Paket</a></li>
          <li><a href="{{ route('portofolio') }}">Portofolio</a></li>
          <li><a href="{{ route('cara-order') }}">Cara Order</a></li>
          <li><a href="{{ route('blog') }}">Blog</a></li>
        </ul>
      </div>
      <div>
        <h4>Hubungi kami</h4>
        <ul>
          <li><a href="{{ $waHi }}" target="_blank" rel="noopener">WhatsApp +62 878-1065-6600</a></li>
          <li><a href="https://www.instagram.com/{{ config('dunia.contact.ig') }}" target="_blank" rel="noopener">Instagram {{ '@'.config('dunia.contact.ig') }}</a></li>
          <li><a href="mailto:{{ config('dunia.contact.email') }}">{{ config('dunia.contact.email') }}</a></li>
          <li>{{ config('dunia.contact.street') }}, {{ config('dunia.contact.city') }}, {{ config('dunia.contact.region') }} {{ config('dunia.contact.postal') }}</li>
        </ul>
      </div>
    </div>
    <div class="copy"><span>© {{ date('Y') }} {{ config('dunia.brand') }}. Seluruh hak dilindungi.</span><span>Dibuat dengan Laravel</span></div>
  </div>
</footer>
<a class="wafab" href="{{ $waHi }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/></svg></a>
<script src="{{ asset('js/dunia.js') }}?v={{ filemtime(public_path('js/dunia.js')) }}" defer></script>
<script>
document.addEventListener('click',function(e){var a=e.target.closest('a[href^="https://wa.me"]');if(!a)return;
if(window.gtag)gtag('event','generate_lead',{method:'whatsapp',link_text:a.textContent.trim()});
if(window.fbq)fbq('track','Contact');});
</script>
</body>
</html>
