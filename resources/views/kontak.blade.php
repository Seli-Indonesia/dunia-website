@extends('layouts.app', [
  'title' => 'Kontak Dunia Website Jogja - Konsultasi Pembuatan Website UMKM',
  'desc'  => 'Hubungi Dunia Website Yogyakarta lewat WhatsApp (+62 878-1065-6600), Instagram, email, atau kunjungi kantor kami di Mantrijeron untuk konsultasi gratis.',
  'breadcrumbs' => [
    ['name' => 'Beranda', 'url' => url('/')],
    ['name' => 'Kontak', 'url' => url('/kontak')],
  ],
])
@php($ct = config('dunia.contact'))
@php($full = $ct['street'].', '.$ct['city'].', '.$ct['region'].' '.$ct['postal'])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a><span>/</span>Kontak</div>
    <h1>Konsultasi Website <span class="gt">Gratis</span></h1>
    <p class="lead">Isi formulir singkat atau hubungi kami langsung. Jam layanan: {{ $ct['hours'] }}.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull cpage">
  <div class="wrap">
    <div class="cwrap">
      <aside class="cinfo">
        <h2>Informasi kontak</h2>
        <p>Pilih jalur komunikasi yang paling nyaman untuk usaha Anda.</p>
        <ul class="clist">
          <li><a href="https://wa.me/{{ config('dunia.wa') }}?text={{ rawurlencode('Halo Dunia Website, saya ingin konsultasi.') }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/></svg></i>
            <span><small>WhatsApp</small><b>+62 878-1065-6600</b></span></a></li>
          <li><a href="https://www.instagram.com/{{ $ct['ig'] }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg></i>
            <span><small>Instagram</small><b>{{ '@'.$ct['ig'] }}</b></span></a></li>
          <li><a href="mailto:{{ $ct['email'] }}">
            <i><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></i>
            <span><small>Email</small><b>{{ $ct['email'] }}</b></span></a></li>
          <li><a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($full) }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></i>
            <span><small>Alamat &amp; Jam Layanan</small><b>{{ $full }}</b><em class="clist-sub">{{ $ct['hours_short'] }}</em></span></a></li>
        </ul>
      </aside>

      <form class="cform" id="kform" novalidate>
        <h2>Kirim pesan</h2>
        <p class="fnote">Lengkapi detail singkat usaha Anda, lalu kirim langsung lewat WhatsApp atau email.</p>
        <div class="fgrid2">
          <label><em class="lb">Nama <span>*</span></em><input name="nama" type="text" autocomplete="name" placeholder="Nama Anda" required></label>
          <label>Nama usaha<input name="usaha" type="text" placeholder="Contoh: Klinik Sehat / Toko Maju"></label>
          <label class="full">Paket yang diminati
            <select name="paket">
              <option value="">Belum tahu, mohon dibantu rekomendasinya</option>
              @foreach(config('dunia.packages') as $p)
              <option value="{{ $p['name'] }}">Paket {{ $p['name'] }} - {{ $p['service_label'] }} (Rp {{ number_format($p['price'], 0, ',', '.') }})</option>
              @endforeach
            </select>
          </label>
          <label class="full"><em class="lb">Pesan <span>*</span></em><textarea name="pesan" rows="5" placeholder="Ceritakan usaha dan website yang Anda butuhkan" required></textarea></label>
        </div>
        <p class="ferr" role="alert" hidden>Mohon isi nama dan pesan terlebih dahulu.</p>
        <p class="fstatus" id="kstatus" role="status" aria-live="polite" hidden></p>
        <div class="fact">
          <button class="btn" type="submit">Kirim lewat WhatsApp</button>
          <button class="btn line" type="button" id="kmail">Kirim lewat email</button>
        </div>
      </form>
    </div>

    <div class="cmap rv">
      <iframe title="Lokasi Kantor Dunia Website di Yogyakarta" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q={{ rawurlencode($full) }}&output=embed"></iframe>
      <div class="mcard">
        <span class="eyebrow">Kunjungi kami</span>
        <h3>Kantor Dunia Website</h3>
        <p>{{ $full }}</p>
        <a class="btn sm" href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($full) }}" target="_blank" rel="noopener">Buka di Google Maps</a>
      </div>
    </div>
  </div>
</section>
<script>
(function(){
  var f=document.getElementById('kform');if(!f)return;
  var wa='{{ config('dunia.wa') }}',err=f.querySelector('.ferr'),st=document.getElementById('kstatus');
  function setStatus(kind,text){
    if(!st)return;
    st.className='fstatus '+kind;
    st.textContent=text;
    st.hidden=!text;
  }
  function buildText(){
    var d=new FormData(f),n=(d.get('nama')||'').trim(),u=(d.get('usaha')||'').trim(),p=(d.get('paket')||'').trim(),m=(d.get('pesan')||'').trim();
    if(!n||!m){err.hidden=false;setStatus('','');return null;}
    err.hidden=true;
    var t='Halo Dunia Website, saya '+n+(u?' dari '+u:'')+'.';
    if(p)t+=' Saya tertarik dengan Paket '+p+'.';
    return t+'\n\n'+m;
  }
  f.addEventListener('submit',function(e){
    e.preventDefault();var text=buildText();if(!text)return;
    if(window.gtag)gtag('event','generate_lead',{method:'whatsapp_form'});
    setStatus('ok','WhatsApp sedang dibuka...');
    window.open('https://wa.me/'+wa+'?text='+encodeURIComponent(text),'_blank','noopener');
  });
  document.getElementById('kmail').addEventListener('click',function(){
    var text=buildText();if(!text)return;
    setStatus('ok','Aplikasi email sedang dibuka...');
    location.href='mailto:{{ $ct['email'] }}?subject='+encodeURIComponent('Konsultasi website')+'&body='+encodeURIComponent(text);
  });
})();
</script>
@endsection
