@php($catLabel = config('dunia.portfolio_categories.'.$w['cat'], $w['cat']))
<figure class="rv" data-cat="{{ $w['cat'] }}" style="--d:{{ ($i % 3) * .08 }}s">
  <a class="plink" href="{{ $w['url'] }}" target="_blank" rel="noopener" aria-label="Buka website {{ $w['title'] }} di tab baru">
    <div class="shot s{{ $i % 3 }}">
      <div class="dots"><i></i><i></i><i></i></div>
      <img class="snap" loading="lazy" decoding="async" width="900" height="560" src="{{ !empty($w['img']) ? asset($w['img']) : 'https://s0.wp.com/mshots/v1/'.rawurlencode($w['url']).'?w=900&h=560' }}" alt="Tampilan halaman utama {{ $w['title'] }}" onerror="this.remove()">
      <div class="m">
        @if($i % 3 === 0)
          <b></b><u></u><u class="s"></u><em></em>
        @elseif($i % 3 === 1)
          <b></b><u></u><div class="g"><s></s><s></s><s></s></div>
        @else
          <b></b><div class="g"><s></s><s></s><s></s></div><u class="s"></u>
        @endif
      </div>
    </div>
    <figcaption><div><strong>{{ $w['title'] }}</strong><small>Buka website ↗</small></div><span>Paket {{ $catLabel }}</span></figcaption>
  </a>
</figure>
