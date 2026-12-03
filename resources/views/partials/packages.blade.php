@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
<div class="pkgs">
  @foreach(config('dunia.packages') as $p)
  @php($pop = $p['popular'] ?? false)
  <article data-name="{{ $p['name'] }}" class="pkg rv {{ $pop ? 'best' : '' }}" style="--d:{{ $loop->index * .08 }}s">
    @if($pop)<span class="tag">★ Paling dipilih</span>@endif
    <h3>{{ $p['name'] }}</h3>
    <p class="desc">{{ $p['desc'] }}</p>
    <p class="price"><small>Rp</small>{{ number_format($p['price'], 0, ',', '.') }}</p>
    <ul>
      @foreach($p['features'] as $f)<li>{{ $f }}</li>@endforeach
    </ul>
    <a class="btn {{ $pop ? 'light' : 'ghost' }}" href="{{ $wa.rawurlencode('Halo Dunia Website, saya tertarik paket '.$p['name'].'.') }}" target="_blank" rel="noopener">Pilih {{ $p['name'] }}</a>
  </article>
  @endforeach
</div>
