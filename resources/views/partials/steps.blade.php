<div class="co7-grid" aria-label="Ringkasan Cara Order 7 langkah">
  @foreach(config('dunia.order_steps_7') as $s)
  <article class="co7-card rv">
    <span class="co7-num" aria-hidden="true">{{ $s['num'] }}</span>
    <h3>{{ $s['title'] }}</h3>
    <p>{{ $s['short'] }}</p>
  </article>
  @endforeach
  <article class="co7-card co7-cta rv">
    <span class="co7-cta-tag">Panduan Lengkap</span>
    <h3>Rincian Materi &amp; Hak Tiap Tahap</h3>
    <p>Ingin lihat rincian materi dan hak Anda di tiap tahap?</p>
    <a class="btn co7-cta-btn" href="{{ route('cara-order') }}">Lihat Rincian Cara Order &rarr;</a>
  </article>
</div>
