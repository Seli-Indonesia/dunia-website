@php
$catLabel = config('dunia.portfolio_categories.'.$w['cat'], $w['cat']);
$bSlug = $w['bcat'] ?? 'company-profile';
$bLabel = config('dunia.business_categories.'.$bSlug, 'Company Profile');
$host = parse_url($w['url'], PHP_URL_HOST) ?: 'xar.biz.id';
$imgUrl = !empty($w['img']) ? asset($w['img']) : 'https://s0.wp.com/mshots/v1/'.rawurlencode($w['url']).'?w=1000&h=625';
$descLine = $w['desc'] ?? ('Website '.$bLabel.' dibangun dengan Paket '.$catLabel.'.');
$waUrl = 'https://wa.me/'.config('dunia.wa').'?text='.rawurlencode('Halo Dunia Website, saya tertarik website seperti '.$w['title'].' (Paket '.$catLabel.').');
@endphp
<article class="pcard rv" data-cat="{{ $w['cat'] }}" data-bcat="{{ $bSlug }}" style="--d:{{ ($i % 3) * .06 }}s">
  <div class="shot s{{ $i % 3 }}">
    <div class="shot-bar" aria-hidden="true"><i></i><i></i><i></i><em>{{ $host }}</em></div>
    <div class="shot-view">
      <img
        class="snap"
        loading="lazy"
        decoding="async"
        width="1000"
        height="625"
        src="{{ $imgUrl }}"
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
        data-pv-img="{{ $imgUrl }}"
        data-pv-desc="{{ $descLine }}"
        data-pv-wa="{{ $waUrl }}"
      >Lihat Live Preview</button>
    </div>
  </div>
</article>
