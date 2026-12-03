<figure class="rv" style="--d:{{ ($i % 3) * .08 }}s">
  <div class="shot s{{ $i % 3 }}">
    <div class="dots"><i></i><i></i><i></i></div>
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
  <figcaption><strong>{{ $w['title'] }}</strong><span>Paket {{ $w['type'] }}</span></figcaption>
</figure>
