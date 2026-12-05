@extends('layouts.app', ['title'=>'Kontak – Dunia Website','desc'=>'Hubungi Dunia Website lewat WhatsApp, Instagram, atau email untuk konsultasi gratis pembuatan website.'])
@php($ct = config('dunia.contact'))
@php($full = $ct['street'].', '.$ct['city'].', '.$ct['region'].' '.$ct['postal'])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Kontak</div>
    <h1 class="rv">Ayo <span class="gt">ngobrol</span> soal website Anda</h1>
    <p class="lead rv">Isi formulir singkat atau hubungi langsung. Konsultasi gratis, tanpa komitmen.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="pull cpage">
  <div class="wrap">
    <div class="cwrap rv">
      <aside class="cinfo">
        <h2>Informasi kontak</h2>
        <p>Pilih cara yang paling nyaman untuk Anda.</p>
        <ul class="clist">
          <li><a href="https://wa.me/{{ config('dunia.wa') }}?text={{ rawurlencode('Halo Dunia Website, saya ingin konsultasi.') }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/></svg></i>
            <span><small>WhatsApp</small><b>+62 878-1065-6600</b></span></a></li>
          <li><a href="https://www.instagram.com/{{ $ct['ig'] }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg></i>
            <span><small>Instagram</small><b>{{ '@'.$ct['ig'] }}</b></span></a></li>
          <li><a href="mailto:{{ $ct['email'] }}">
            <i><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></i>
            <span><small>Email</small><b>{{ $ct['email'] }}</b></span></a></li>
          <li><a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($full) }}" target="_blank" rel="noopener">
            <i><svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></i>
            <span><small>Alamat</small><b>{{ $full }}</b></span></a></li>
        </ul>
      </aside>

      <form class="cform" id="kform" novalidate>
        <h2>Kirim pesan</h2>
        <p class="fnote">Pesan Anda akan terbuka di WhatsApp, tinggal tekan kirim.</p>
        <div class="fgrid2">
          <label><em class="lb">Nama <span>*</span></em><input name="nama" type="text" autocomplete="name" placeholder="Nama Anda" required></label>
          <label>Nama usaha<input name="usaha" type="text" placeholder="Contoh: Toko Maju Jaya"></label>
          <label class="full">Paket yang diminati
            <select name="paket">
              <option value="">Belum tahu, mohon dibantu</option>
              @foreach(config('dunia.packages') as $p)
              <option value="{{ $p['name'] }}">{{ $p['name'] }} (Rp {{ number_format($p['price'], 0, ',', '.') }})</option>
              @endforeach
            </select>
          </label>
          <label class="full"><em class="lb">Pesan <span>*</span></em><textarea name="pesan" rows="5" placeholder="Ceritakan usaha dan website yang Anda butuhkan" required></textarea></label>
        </div>
        <p class="ferr" role="alert" hidden>Mohon isi nama dan pesan dulu ya.</p>
        <p class="fstatus" id="kstatus" role="status" aria-live="polite" hidden></p>
        <div class="fact">
          <button class="btn" type="submit">Kirim lewat WhatsApp <span class="arr">→</span></button>
          <button class="btn line" type="button" id="kweb">Kirim pesan di web</button>
          <button class="btn line" type="button" id="kmail">Kirim lewat email</button>
        </div>
      </form>
    </div>

    <div class="cmap rv">
      <iframe title="Lokasi Dunia Website" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q={{ rawurlencode($full) }}&output=embed"></iframe>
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
  function payload(){
    var d=new FormData(f),n=(d.get('nama')||'').trim(),u=(d.get('usaha')||'').trim(),p=(d.get('paket')||'').trim(),m=(d.get('pesan')||'').trim();
    if(!n||!m){err.hidden=false;setStatus('','');return null}
    err.hidden=true;
    var t='Halo Dunia Website, saya '+n+(u?' dari '+u:'')+'.';
    if(p)t+=' Saya tertarik dengan paket '+p+'.';
    return {text:t+'\n\n'+m,data:{nama:n,usaha:u,paket:p,pesan:m,page_url:location.href}};
  }
  function saveLead(data,channel,keep){
    if(!window.DuniaSB||!window.DuniaSB.ready())return Promise.resolve(false);
    return window.DuniaSB.insertInquiry({
      nama:data.nama,usaha:data.usaha,paket:data.paket,pesan:data.pesan,channel:channel,page_url:data.page_url
    },keep);
  }
  f.addEventListener('submit',function(e){
    e.preventDefault();var res=payload();if(!res)return;
    if(window.gtag)gtag('event','generate_lead',{method:'whatsapp_form'});
    saveLead(res.data,'whatsapp',true);
    setStatus('ok','Pesan dicatat ke sistem dan WhatsApp sedang dibuka.');
    window.open('https://wa.me/'+wa+'?text='+encodeURIComponent(res.text),'_blank','noopener');
  });
  document.getElementById('kmail').addEventListener('click',function(){
    var res=payload();if(!res)return;
    saveLead(res.data,'email',true);
    setStatus('ok','Pesan dicatat ke sistem dan aplikasi email dibuka.');
    location.href='mailto:{{ $ct['email'] }}?subject='+encodeURIComponent('Konsultasi website')+'&body='+encodeURIComponent(res.text);
  });
  var kw=document.getElementById('kweb');
  if(kw){kw.addEventListener('click',function(){
    var res=payload();if(!res)return;
    kw.disabled=true;
    setStatus('wait','Mengirim pesan ke database...');
    saveLead(res.data,'web',false).then(function(ok){
      kw.disabled=false;
      if(ok){f.reset();setStatus('ok','Pesan berhasil tersimpan! Tim kami akan segera menghubungi Anda.');}
      else{setStatus('err','Gagal menyimpan pesan ke database. Silakan coba lagi atau chat WhatsApp.');}
    }).catch(function(){
      kw.disabled=false;
      setStatus('err','Terjadi gangguan koneksi. Silakan coba lagi atau chat WhatsApp.');
    });
  });}
})();
</script>
@endsection
