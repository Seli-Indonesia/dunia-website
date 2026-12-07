@php
$pk = collect(config('dunia.packages'));
$svcs = [
 ['t'=>'Landing page','pkg'=>'Landing','d'=>'Satu halaman yang fokus mengubah pengunjung jadi pelanggan. Cocok untuk promo atau satu jenis jasa.','s'=>'Satu halaman, satu tujuan','v'=>0,'c'=>'#0F6BFF,#38BDF8','i'=>'<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>'],
 ['t'=>'Website usaha','pkg'=>'Medium','d'=>'Hingga 5 halaman bebas dengan domain dan panel admin. Isi website bisa Anda ubah sendiri kapan saja.','s'=>'5 halaman + panel admin','v'=>1,'c'=>'#14B8A6,#5EEAD4','i'=>'<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/>'],
 ['t'=>'Online shop','pkg'=>'Premium','d'=>'Katalog produk dan pemesanan langsung di website, supaya Anda bisa mulai berjualan online.','s'=>'Katalog & pemesanan','v'=>2,'c'=>'#F59E0B,#F97316','i'=>'<path d="M5 8h14l-1 12H6z"/><path d="M9 8a3 3 0 016 0"/>'],
 ['t'=>'Pembayaran & pengiriman','pkg'=>'Pro','d'=>'Terima pembayaran otomatis lewat Midtrans, integrasi pengiriman, dan live chat, tanpa konfirmasi manual.','s'=>'Midtrans, ongkir, live chat','v'=>3,'c'=>'#8B5CF6,#6366F1','i'=>'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>'],
];
@endphp
<div class="show" data-tabs>
  <div class="tabs" role="tablist" aria-label="Pilih layanan">
    @foreach($svcs as $i => $sv)
    <button type="button" id="tab-{{ $i }}" class="tab {{ $i === 0 ? 'on' : '' }}" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="panel-{{ $i }}" tabindex="{{ $i === 0 ? '0' : '-1' }}" data-i="{{ $i }}">
      <i class="ic" style="background:linear-gradient(135deg,{{ $sv['c'] }})"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $sv['i'] !!}</svg></i>
      <span><b>{{ $sv['t'] }}</b><small>{{ $sv['s'] }}</small></span>
    </button>
    @endforeach
  </div>
  <div class="panels">
    @foreach($svcs as $i => $sv)
    @php($p = $pk->firstWhere('name', $sv['pkg']))
    <article id="panel-{{ $i }}" class="panel {{ $i === 0 ? 'on' : '' }}" role="tabpanel" aria-labelledby="tab-{{ $i }}" @if($i !== 0) hidden @endif data-i="{{ $i }}">
      <div class="pl">
        <span class="pill">Paket {{ $sv['pkg'] }}</span>
        <h3>{{ $sv['t'] }}</h3>
        <p>{{ $sv['d'] }}</p>
        <ul>@foreach($p['features'] as $f)<li>{{ $f }}</li>@endforeach</ul>
        <div class="pr"><small>mulai dari</small><b>Rp {{ number_format($p['price'], 0, ',', '.') }}</b></div>
        <a class="btn light" href="https://wa.me/{{ config('dunia.wa') }}?text={{ rawurlencode('Halo Dunia Website, saya tertarik paket '.$sv['pkg'].'.') }}" target="_blank" rel="noopener">Tanya paket ini</a>
      </div>
      <div class="pv" aria-hidden="true">
        <div class="vm">
          <div class="bar"><i></i><i></i><i></i><em>xar.biz.id</em></div>
          @if($sv['v'] === 0)
            <div class="v0"><div class="h"><b></b><b></b><span></span></div><div class="r"><i></i><i></i><i></i></div></div>
          @elseif($sv['v'] === 1)
            <div class="v1"><aside><span></span><span class="a"></span><span></span><span></span><span></span></aside><main><b></b><u></u><u class="s"></u><div class="g"><s></s><s></s></div><em>Simpan</em></main></div>
          @elseif($sv['v'] === 2)
            <div class="v2"><div class="top"><b></b><span class="cart">2</span></div><div class="g"><div><s></s><u></u><em>Rp 89rb</em></div><div><s></s><u></u><em>Rp 120rb</em></div><div><s></s><u></u><em>Rp 65rb</em></div><div><s></s><u></u><em>Rp 150rb</em></div></div></div>
          @else
            <div class="v3"><h4>Pembayaran</h4><div class="o on"><i></i>Transfer bank</div><div class="o"><i></i>E-wallet</div><div class="o"><i></i>Kartu kredit</div><div class="ok">✓ Pembayaran berhasil</div></div>
          @endif
        </div>
      </div>
    </article>
    @endforeach
  </div>
</div>
