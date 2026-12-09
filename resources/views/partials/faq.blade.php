@php
  $faqEyebrow = $eyebrow ?? 'FAQ';
  $faqTitle = $title ?? 'Pertanyaan yang <span class="gt">sering diajukan</span>';
  $faqLead = $lead ?? 'Jawaban langsung seputar lama pengerjaan, biaya perpanjangan domain, panel admin, hingga add-on payment gateway.';
  $faqWa = 'https://wa.me/'.config('dunia.wa').'?text='.rawurlencode('Halo Dunia Website, saya ingin bertanya soal pembuatan website.');
  $faqHours = config('dunia.contact.hours_short');
@endphp
<div class="wrap two-c faqw">
  <div class="faq-side rv">
    <span class="eyebrow">{{ $faqEyebrow }}</span>
    <h2>{!! $faqTitle !!}</h2>
    <p class="lead">{{ $faqLead }}</p>
    <a class="btn" href="{{ $faqWa }}" target="_blank" rel="noopener">Tanya lewat WhatsApp</a>

    <div class="faq-info-card">
      <div class="faq-info-head">
        <span class="faq-info-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>
        </span>
        <strong>Konsultasi langsung dengan tim</strong>
      </div>
      <p class="faq-info-hours">{{ $faqHours }}</p>
      <p class="faq-info-note">Ceritakan kebutuhan bisnis Anda. Rekomendasi paket, estimasi biaya, dan jadwal kerja dijelaskan terbuka di awal.</p>
      <div class="faq-wm" aria-hidden="true">DW &middot; DUNIA WEBSITE</div>
    </div>
  </div>

  <div class="dw-faq-stack" data-faq>
    @foreach(config('dunia.faq') as $idx => $f)
    @php($qid = 'faq-q-'.($prefix ?? 'main').'-'.$idx)
    @php($aid = 'faq-a-'.($prefix ?? 'main').'-'.$idx)
    <article class="dw-faq-item {{ $idx === 0 ? 'is-open' : '' }}">
      <h3 class="dw-faq-heading">
        <button
          type="button"
          id="{{ $qid }}"
          class="dw-faq-btn"
          aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
          aria-controls="{{ $aid }}"
        >
          <span class="dw-faq-q">{{ $f['q'] }}</span>
          <span class="dw-faq-plus" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
          </span>
        </button>
      </h3>
      <div id="{{ $aid }}" class="dw-faq-panel" role="region" aria-labelledby="{{ $qid }}">
        <div class="dw-faq-inner">
          <p>{{ $f['a'] }}</p>
        </div>
      </div>
    </article>
    @endforeach
  </div>
</div>
