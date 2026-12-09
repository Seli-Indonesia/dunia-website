@php($wa = 'https://wa.me/'.config('dunia.wa').'?text=')
@php($packages = config('dunia.packages'))
@php($pg = config('dunia.payment_gateways'))
<div class="pkg-car-wrap" data-pkg-carousel>
  <div class="pkg-car-bar">
    <p class="pkg-hint">Geser atau pakai tombol panah untuk membandingkan layanan, estimasi, dan garansi tiap paket.</p>
    <div class="pkg-arrows">
      <button type="button" class="pkg-arrow" data-pkg-dir="-1" aria-label="Geser paket ke kiri">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <button type="button" class="pkg-arrow" data-pkg-dir="1" aria-label="Geser paket ke kanan">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    </div>
  </div>

  <div class="pkgs" data-pkg-track tabindex="0" aria-label="Daftar 5 paket pembuatan website">
    @foreach($packages as $idx => $p)
    @php($pop = $p['popular'] ?? false)
    @php($pv = $p['preview'] ?? [])
    @php($ops = $p['ops'] ?? [])
    @php($waMsg = rawurlencode('Halo Dunia Website, saya tertarik memesan Paket '.$p['name'].' (Rp '.number_format($p['price'], 0, ',', '.').').'))
    <article id="paket-{{ $p['slug'] }}" data-name="{{ $p['name'] }}" data-slug="{{ $p['slug'] }}" class="pkg rv {{ $pop ? 'best' : '' }}" style="--d:{{ $idx * .06 }}s">
      <div class="pkg-top">
        <div class="pkg-badges">
          <span class="pkg-tier">{{ $p['service_label'] }}</span>
          @if($pop)<span class="tag">★ Paling Dipilih</span>@endif
        </div>
        <h3>Paket {{ $p['name'] }}</h3>
        <p class="desc">{{ $p['desc'] }}</p>
        <p class="price"><small>Rp</small>{{ number_format($p['price'], 0, ',', '.') }}</p>
      </div>

      <dl class="pkg-ops">
        <div><dt>Layanan Utama</dt><dd>{{ $ops['service'] ?? '' }}</dd></div>
        <div><dt>Estimasi</dt><dd>{{ $ops['timeline'] ?? '' }}</dd></div>
        <div><dt>Revisi</dt><dd>{{ $ops['revision'] ?? '' }}</dd></div>
        <div><dt>Domain &amp; Hosting</dt><dd>{{ $ops['domain'] ?? '' }}</dd></div>
        <div><dt>Serah Terima</dt><dd>{{ $ops['handover'] ?? '' }}</dd></div>
        <div><dt>Garansi &amp; Support</dt><dd>{{ $ops['support'] ?? '' }}</dd></div>
      </dl>

      <div class="pkg-act">
        <button
          type="button"
          class="btn ghost sm"
          data-preview-open
          data-pv-title="{{ $pv['title'] ?? 'Contoh Paket '.$p['name'] }}"
          data-pv-pkg="Paket {{ $p['name'] }}"
          data-pv-cat="{{ $pv['cat'] ?? $p['service_label'] }}"
          data-pv-url="{{ $pv['url'] ?? url('/portofolio') }}"
          data-pv-img="{{ asset($pv['img'] ?? 'images/portofolio/kala-roastery.webp') }}"
          data-pv-desc="{{ $pv['desc'] ?? $p['desc'] }}"
          data-pv-wa="{{ $wa.$waMsg }}"
        >Lihat Live Preview</button>
        <a class="btn {{ $pop ? 'light' : 'primary' }} sm" href="{{ $wa.$waMsg }}" target="_blank" rel="noopener">Pilih Paket {{ $p['name'] }}</a>
      </div>
    </article>
    @endforeach
  </div>

  <div class="pkg-progress" aria-hidden="true">
    <div class="pkg-progress-track">
      <span class="pkg-progress-fill" data-pkg-progress></span>
    </div>
  </div>

  <ul class="pkg-trust" aria-label="Jaminan layanan Dunia Website">
    <li>
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
      <span>Domain terdaftar atas nama klien</span>
    </li>
    <li>
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
      <span>Tanpa biaya tersembunyi</span>
    </li>
    <li>
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
      <span>Bisa naik paket kapan saja (cukup bayar selisih)</span>
    </li>
  </ul>
</div>

<div class="pg-box rv">
  <div class="pg-head">
    <span class="pg-eyebrow">Integrasi Pembayaran Otomatis</span>
    <h3>Dukungan Payment Gateway &amp; Metode Pembayaran</h3>
    <p>{{ $pg['note'] }}</p>
  </div>
  <div class="pg-groups">
    <div class="pg-group">
      <h4>Payment Gateway</h4>
      <div class="pg-badges">
        @foreach($pg['providers'] as $prov)
        <span class="pg-pill">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
          {{ $prov }}
        </span>
        @endforeach
      </div>
    </div>
    <div class="pg-group">
      <h4>Metode Pembayaran Didukung</h4>
      <div class="pg-badges">
        @foreach($pg['methods'] as $m)
        <span class="pg-pill pg-pill-soft">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
          {{ $m }}
        </span>
        @endforeach
      </div>
    </div>
  </div>
</div>
