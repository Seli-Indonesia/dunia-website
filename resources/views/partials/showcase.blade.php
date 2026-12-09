@php
$pk = collect(config('dunia.packages'))->values();
$wa = 'https://wa.me/'.config('dunia.wa').'?text=';
$icons = [
  'Landing' => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
  'Starter' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h4M7 12h10M7 16h6"/>',
  'Medium'  => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/>',
  'Premium' => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8a3 3 0 016 0"/>',
  'Pro'     => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
];
@endphp
<div class="show" data-tabs>
  <div class="tabs" role="tablist" aria-label="Pilih layanan website">
    @foreach($pk as $i => $p)
    <button type="button" id="tab-{{ $i }}" class="tab {{ $i === 0 ? 'on' : '' }}" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="panel-{{ $i }}" tabindex="{{ $i === 0 ? '0' : '-1' }}" data-i="{{ $i }}">
      <i class="ic" aria-hidden="true"><svg viewBox="0 0 24 24">{!! $icons[$p['name']] ?? $icons['Landing'] !!}</svg></i>
      <span>
        <b>{{ $p['service_label'] }}</b>
        <small>Paket {{ $p['name'] }} (Rp {{ number_format($p['price'], 0, ',', '.') }})</small>
      </span>
    </button>
    @endforeach
  </div>
  <div class="panels">
    @foreach($pk as $i => $p)
    @php($pv = $p['preview'] ?? [])
    @php($pvHost = !empty($pv['url']) ? (parse_url($pv['url'], PHP_URL_HOST) ?: 'xar.biz.id') : 'xar.biz.id')
    @php($waMsg = rawurlencode('Halo Dunia Website, saya ingin konsultasi Paket '.$p['name'].' ('.$p['service_label'].').'))
    <article id="panel-{{ $i }}" class="panel {{ $i === 0 ? 'on' : '' }}" role="tabpanel" aria-labelledby="tab-{{ $i }}" @if($i !== 0) hidden @endif data-i="{{ $i }}">
      <div class="pl">
        <div class="pl-head">
          <span class="pill">Paket {{ $p['name'] }}</span>
          <span class="pl-sub">{{ $p['service_short'] }}</span>
        </div>
        <h3>{{ $p['service_label'] }}</h3>
        <p>{{ $p['service_desc'] }}</p>
        <ul>
          @foreach($p['features'] as $f)
          <li>{{ $f }}</li>
          @endforeach
        </ul>
        <div class="pr"><small>Harga paket</small><b>Rp {{ number_format($p['price'], 0, ',', '.') }}</b></div>
        <div class="pl-act">
          <button
            type="button"
            class="btn light sm"
            data-preview-open
            data-pv-title="{{ $pv['title'] ?? $p['service_label'] }}"
            data-pv-pkg="Paket {{ $p['name'] }}"
            data-pv-cat="{{ $pv['cat'] ?? $p['service_label'] }}"
            data-pv-url="{{ $pv['url'] ?? url('/portofolio') }}"
            data-pv-img="{{ asset($pv['img'] ?? 'images/portofolio/kala-roastery.webp') }}"
            data-pv-desc="{{ $pv['desc'] ?? $p['service_desc'] }}"
            data-pv-wa="{{ $wa.$waMsg }}"
          >Lihat Contoh Web (Live Preview)</button>
          <a class="btn ghost sm" href="{{ $wa.$waMsg }}" target="_blank" rel="noopener">Konsultasi Paket</a>
        </div>
      </div>
      <div class="pv">
        <div class="pv-diff">
          <div class="pv-diff-top">
            <span class="pv-diff-badge">{{ $p['tier_highlight'] }}</span>
          </div>
          @if(!empty($p['tier_pillars']))
          <ul class="pv-pillars" aria-label="Pembeda kelas {{ $p['service_label'] }}">
            @foreach($p['tier_pillars'] as $pil)
            <li>{{ $pil }}</li>
            @endforeach
          </ul>
          @endif
        </div>
        <div class="vm">
          <div class="shot-bar"><i></i><i></i><i></i><em>{{ $pvHost }}</em></div>
          <div class="shot-view">
            <img
              class="snap"
              src="{{ asset($pv['img'] ?? 'images/portofolio/kala-roastery.webp') }}"
              alt="Preview website {{ $pv['title'] ?? $p['service_label'] }} untuk {{ $p['service_label'] }} Paket {{ $p['name'] }}"
              width="1200"
              height="750"
              loading="eager"
              @if($i === 0) fetchpriority="high" @endif
              decoding="async"
            >
          </div>
          <div class="vm-foot">
            <div>
              <strong>{{ $pv['title'] ?? $p['service_label'] }}</strong>
              <small>{{ $pv['cat'] ?? $p['service_label'] }}</small>
            </div>
            <span>{{ $p['ops']['timeline'] ?? 'Siap online' }}</span>
          </div>
        </div>
      </div>
    </article>
    @endforeach
  </div>
</div>
