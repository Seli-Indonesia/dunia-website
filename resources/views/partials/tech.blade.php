@php($tech = collect(config('dunia.tech')))
<section id="teknologi" class="techs">
  <div class="wrap">
    <div class="head center rv">
      <span class="eyebrow">Teknologi</span>
      <h2>Teknologi yang kami <span class="gt">gunakan</span></h2>
      <p class="lead" style="margin-bottom:0">Dibangun di atas teknologi yang matang dan banyak dipakai, supaya website Anda stabil, aman, dan mudah dikembangkan.</p>
    </div>
  </div>
  <div class="tmarq" aria-label="Teknologi: {{ $tech->pluck('name')->implode(', ') }}">
    <div class="ttrack" aria-hidden="true">
      @for($k = 0; $k < 4; $k++)
        @foreach($tech as $t)
        <span><img src="{{ asset('images/tech/'.$t['logo']) }}" alt="" width="34" height="34" decoding="async">{{ $t['name'] }}</span>
        @endforeach
      @endfor
    </div>
  </div>
</section>
