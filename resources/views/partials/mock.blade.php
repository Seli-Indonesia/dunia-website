@php
$catLabel = config('dunia.portfolio_categories.'.$w['cat'], $w['cat']);
$bSlug = $w['bcat'] ?? 'company-profile';
$bLabel = config('dunia.business_categories.'.$bSlug, 'Company Profile');
$host = \App\Support\DisplayHost::for($w['url'], $w['title'], $w['display_host'] ?? null);
$imgUrl = !empty($w['img']) ? asset($w['img']) : 'https://s0.wp.com/mshots/v1/'.rawurlencode($w['url']).'?w=1200&h=750';
$img680Rel = !empty($w['img']) ? preg_replace('/\.webp$/', '-680w.webp', $w['img']) : '';
$img680Url = ($img680Rel !== '' && file_exists(public_path($img680Rel))) ? asset($img680Rel) : '';
$descLine = $w['desc'] ?? ('Website '.$bLabel.' dibangun dengan Paket '.$catLabel.'.');
$waUrl = 'https://wa.me/'.config('dunia.wa').'?text='.rawurlencode('Halo Dunia Website, saya tertarik website seperti '.$w['title'].' (Paket '.$catLabel.').');
$isEager = !empty($eager) && $i < 3;
$isLcp = !empty($eager) && $i === 0;
$cardClass = !empty($no_rv) ? 'pcard' : 'pcard rv';
@endphp
<article class="{{ $cardClass }}" data-cat="{{ $w['cat'] }}" data-bcat="{{ $bSlug }}" @if(empty($no_rv))style="--d:{{ ($i % 3) * .06 }}s"@endif>
  <div class="shot s{{ $i % 3 }}">
    <div class="shot-bar" aria-hidden="true"><i></i><i></i><i></i><em>{{ $host }}</em></div>
    <div class="shot-view">
      <img
        class="snap"
        loading="{{ $isEager ? 'eager' : 'lazy' }}"
        @if($isLcp) fetchpriority="high" @endif
        decoding="{{ $isLcp ? 'auto' : 'async' }}"
        width="1200"
        height="750"
        src="{{ $imgUrl }}"
        @if($img680Url) srcset="{{ $img680Url }} 680w, {{ $imgUrl }} 1200w" sizes="(max-width: 680px) 92vw, (max-width: 1080px) 46vw, 376px" @endif
        alt="Preview website {{ $w['title'] }} kategori {{ $bLabel }} Paket {{ $catLabel }}"
      >
    </div>
  </div>
  <div class="pcard-bd">
    <div class="pcard-badges">
      <span class="pbadge pbadge-biz">{{ $bLabel }}</span>
      <span class="pbadge pbadge-pkg">Paket {{ $catLabel }}</span>
    </div>
    <h3>{{ $w['title'] }}</h3>
    <p class="pcard-desc">{{ $descLine }}</p>
    <div class="pcard-act">
      <button
        type="button"
        class="btn line sm"
        data-preview-open
        data-pv-title="{{ $w['title'] }}"
        data-pv-pkg="Paket {{ $catLabel }}"
        data-pv-cat="{{ $bLabel }}"
        data-pv-url="{{ $w['url'] }}"
        data-pv-display="{{ $host }}"
        data-pv-img="{{ $imgUrl }}"
        data-pv-desc="{{ $descLine }}"
        data-pv-wa="{{ $waUrl }}"
      ><span>Lihat Live Preview</span><svg class="ico-ext" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg></button>
    </div>
  </div>
</article>
