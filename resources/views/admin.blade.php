@extends('layouts.app', [
  'title' => 'Panel Admin – Dunia Website',
  'desc' => 'Panel internal Dunia Website untuk mengelola pesan masuk, harga paket, dan testimoni via Supabase.',
  'noindex' => true,
  'hideCta' => true,
])
@section('content')
<div class="phero">
  <div class="wrap">
    <div class="crumb rv"><a href="{{ route('home') }}">Beranda</a><span>/</span>Admin</div>
    <h1 class="rv">Panel <span class="gt">Admin</span></h1>
    <p class="lead rv">Kelola pesan masuk calon klien, harga paket, dan testimoni langsung di Supabase.</p>
  </div>
  <div class="wave"></div>
</div>

<section class="adm-wrap">
  <div class="wrap">
    <div id="adm-nosb" class="adm-empty" hidden>Konfigurasi Supabase (`SUPABASE_URL` / `SUPABASE_ANON_KEY`) belum disetel di environment.</div>

    <form id="adm-login" class="adm-login" novalidate hidden>
      <h2>Masuk Admin</h2>
      <p class="adm-sub">Gunakan akun admin Supabase yang terdaftar pada `dw_profiles`.</p>
      <div class="adm-field">
        <label for="adm-email">Email admin</label>
        <input id="adm-email" class="adm-input" name="email" type="email" autocomplete="username" required placeholder="admin@example.com">
      </div>
      <div class="adm-field">
        <label for="adm-pass">Kata sandi</label>
        <input id="adm-pass" class="adm-input" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">
      </div>
      <p id="adm-login-status" class="fstatus" role="status" aria-live="polite" hidden></p>
      <button id="adm-login-btn" class="btn" type="submit" style="width:100%;margin-top:16px">Masuk panel</button>
    </form>

    <div id="adm-app" hidden>
      <div class="adm-head">
        <div>
          <h2>Ringkasan Operasional</h2>
        </div>
        <div class="adm-actions">
          <span id="adm-whoami" class="adm-user">admin</span>
          <button id="adm-refresh" type="button" class="btn line sm">Muat ulang</button>
          <button id="adm-logout" type="button" class="adm-act">Keluar</button>
        </div>
      </div>

      <div class="adm-kpis">
        <div class="adm-kpi"><span>Pesan Status Baru</span><strong id="kpi-baru">0</strong></div>
        <div class="adm-kpi"><span>Total Pesan Masuk</span><strong id="kpi-total">0</strong></div>
        <div class="adm-kpi"><span>Paket Aktif</span><strong id="kpi-pkgs">0</strong></div>
        <div class="adm-kpi"><span>Testimoni Aktif</span><strong id="kpi-testi">0</strong></div>
      </div>

      <div class="adm-tabs" role="tablist" aria-label="Menu admin">
        <button type="button" class="adm-tab on" role="tab" aria-selected="true" data-adm-tab="inquiries">Pesan Masuk</button>
        <button type="button" class="adm-tab" role="tab" aria-selected="false" data-adm-tab="packages">Paket Harga</button>
        <button type="button" class="adm-tab" role="tab" aria-selected="false" data-adm-tab="testimonials">Testimoni</button>
      </div>

      <p id="adm-op-status" class="fstatus" role="status" aria-live="polite" hidden></p>

      <div id="tab-inquiries" class="adm-panel">
        <div class="adm-toolbar">
          <div class="adm-pills" role="group" aria-label="Filter status pesan">
            <button type="button" class="adm-pill on" data-inq-filter="all">Semua</button>
            <button type="button" class="adm-pill" data-inq-filter="baru">Baru</button>
            <button type="button" class="adm-pill" data-inq-filter="dihubungi">Dihubungi</button>
            <button type="button" class="adm-pill" data-inq-filter="diproses">Diproses</button>
            <button type="button" class="adm-pill" data-inq-filter="selesai">Selesai</button>
            <button type="button" class="adm-pill" data-inq-filter="arsip">Arsip</button>
          </div>
        </div>
        <div id="inq-loading" class="adm-empty">Memuat pesan masuk dari Supabase...</div>
        <div id="inq-error" class="adm-empty" hidden>Gagal memuat data dari Supabase. <button id="inq-retry" type="button" class="adm-save" style="margin-left:8px">Coba lagi</button></div>
        <div id="inq-empty" class="adm-empty" hidden>Belum ada pesan untuk filter ini.</div>
        <div id="inq-table-box" hidden>
          <p class="table-hint">Geser tabel ke kanan untuk melihat semua kolom</p>
          <div class="tablewrap">
            <table class="adm-table">
              <thead>
                <tr>
                  <th>Waktu</th>
                  <th>Klien</th>
                  <th>Paket</th>
                  <th>Saluran</th>
                  <th>Pesan</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody id="inq-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <div id="tab-packages" class="adm-panel" hidden>
        <p class="table-hint">Geser tabel ke kanan untuk melihat semua kolom</p>
        <div class="tablewrap">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Paket</th>
                <th>Harga (Rp)</th>
                <th>Deskripsi Singkat</th>
                <th>Aktif</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="pkg-tbody"></tbody>
          </table>
        </div>
      </div>

      <div id="tab-testimonials" class="adm-panel" hidden>
        <form id="testi-form" class="adm-tform" novalidate>
          <div class="adm-field" style="margin:0">
            <label for="tf-name">Nama klien</label>
            <input id="tf-name" class="adm-input" name="name" type="text" required placeholder="Contoh: Raka">
          </div>
          <div class="adm-field" style="margin:0">
            <label for="tf-role">Bidang usaha</label>
            <input id="tf-role" class="adm-input" name="role" type="text" required placeholder="Contoh: Kafe &amp; Roastery">
          </div>
          <div class="adm-field" style="margin:0">
            <label for="tf-quote">Kutipan</label>
            <input id="tf-quote" class="adm-input" name="quote" type="text" required placeholder="Tulis pengalaman klien">
          </div>
          <button class="adm-save" type="submit" style="height:44px">Tambah testimoni</button>
        </form>
        <div id="testi-empty" class="adm-empty" hidden>Belum ada testimoni aktif.</div>
        <div id="testi-table-box" class="tablewrap" hidden>
          <table class="adm-table">
            <thead>
              <tr>
                <th>Klien</th>
                <th>Bidang</th>
                <th>Kutipan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="testi-tbody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  if(!window.DuniaSB){
    document.addEventListener('DOMContentLoaded', boot);
  }else{
    boot();
  }

  function boot(){
    if(!window.DuniaSB||!window.DuniaSB.ready()){
      document.getElementById('adm-nosb').hidden=false;
      return;
    }
    var SB_URL=window.DuniaSB.url();
    var SB_KEY=window.DuniaSB.anonKey();
    var loginForm=document.getElementById('adm-login');
    var appBox=document.getElementById('adm-app');
    var loginStatus=document.getElementById('adm-login-status');
    var opStatus=document.getElementById('adm-op-status');
    var curFilter='all';
    var state={inquiries:[],packages:[],testimonials:[]};

    function showNotice(el,kind,txt){
      el.className='fstatus '+kind;
      el.textContent=txt;
      el.hidden=!txt;
    }

    function clearSession(){
      localStorage.removeItem('dw_access_token');
      localStorage.removeItem('dw_refresh_token');
      localStorage.removeItem('dw_user');
    }

    function refreshSession(){
      var rt=localStorage.getItem('dw_refresh_token');
      if(!rt)return Promise.resolve(null);
      return fetch(SB_URL+'/auth/v1/token?grant_type=refresh_token',{
        method:'POST',
        headers:{'apikey':SB_KEY,'Authorization':'Bearer '+SB_KEY,'Content-Type':'application/json'},
        body:JSON.stringify({refresh_token:rt})
      }).then(function(r){return r.ok?r.json():null;}).then(function(d){
        if(!d||!d.access_token)return null;
        localStorage.setItem('dw_access_token',d.access_token);
        if(d.refresh_token)localStorage.setItem('dw_refresh_token',d.refresh_token);
        if(d.user)localStorage.setItem('dw_user',JSON.stringify(d.user));
        return d.access_token;
      }).catch(function(){return null;});
    }

    function api(path,opts){
      opts=opts||{};
      function exec(tok){
        var h=Object.assign({'apikey':SB_KEY,'Authorization':'Bearer '+(tok||SB_KEY)},opts.headers||{});
        if(opts.body&&!h['Content-Type'])h['Content-Type']='application/json';
        return fetch(SB_URL+path,{method:opts.method||'GET',headers:h,body:opts.body});
      }
      var token=localStorage.getItem('dw_access_token');
      return exec(token).then(function(r){
        if(r.status===401||r.status===406){
          return refreshSession().then(function(newTok){
            if(!newTok){
              clearSession();
              showLogin('err','Sesi berakhir. Silakan masuk ulang.');
              throw new Error('Unauthorized');
            }
            return exec(newTok);
          });
        }
        return r;
      }).then(function(r){
        if(!r.ok)return r.text().then(function(t){throw new Error(t||'HTTP '+r.status);});
        var ct=r.headers.get('content-type')||'';
        return ct.indexOf('json')!==-1?r.json():r.text();
      });
    }

    function showLogin(kind,msg){
      appBox.hidden=true;
      loginForm.hidden=false;
      if(msg)showNotice(loginStatus,kind,msg);else loginStatus.hidden=true;
    }

    function showApp(){
      loginForm.hidden=true;
      appBox.hidden=false;
      var u=JSON.parse(localStorage.getItem('dw_user')||'{}');
      document.getElementById('adm-whoami').textContent=u.email||'admin';
      loadAll();
    }

    function loadAll(){
      document.getElementById('inq-loading').hidden=false;
      document.getElementById('inq-error').hidden=true;
      document.getElementById('inq-empty').hidden=true;
      document.getElementById('inq-table-box').hidden=true;
      Promise.all([
        api('/rest/v1/dw_inquiries?select=*&order=created_at.desc&limit=100'),
        api('/rest/v1/dw_packages?select=*&order=sort_order.asc'),
        api('/rest/v1/dw_testimonials?select=*&order=sort_order.asc')
      ]).then(function(res){
        state.inquiries=Array.isArray(res[0])?res[0]:[];
        state.packages=Array.isArray(res[1])?res[1]:[];
        state.testimonials=Array.isArray(res[2])?res[2]:[];
        document.getElementById('inq-loading').hidden=true;
        renderKpis();
        renderInquiries();
        renderPackages();
        renderTestimonials();
      }).catch(function(err){
        document.getElementById('inq-loading').hidden=true;
        document.getElementById('inq-error').hidden=false;
        showNotice(opStatus,'err','Gagal memuat data: '+err.message);
      });
    }

    function renderKpis(){
      var baru=state.inquiries.filter(function(x){return x.status==='baru';}).length;
      var pkgs=state.packages.filter(function(x){return x.active;}).length;
      var testi=state.testimonials.filter(function(x){return x.active;}).length;
      document.getElementById('kpi-baru').textContent=String(baru);
      document.getElementById('kpi-total').textContent=String(state.inquiries.length);
      document.getElementById('kpi-pkgs').textContent=String(pkgs);
      document.getElementById('kpi-testi').textContent=String(testi);
    }

    function renderInquiries(){
      var list=curFilter==='all'?state.inquiries:state.inquiries.filter(function(x){return x.status===curFilter;});
      var tbody=document.getElementById('inq-tbody');
      tbody.innerHTML='';
      document.getElementById('inq-empty').hidden=list.length>0;
      document.getElementById('inq-table-box').hidden=list.length===0;
      list.forEach(function(item){
        var tr=document.createElement('tr');
        var tdTime=document.createElement('td');
        tdTime.textContent=item.created_at?new Date(item.created_at).toLocaleString('id-ID',{dateStyle:'short',timeStyle:'short'}):'-';
        var tdClient=document.createElement('td');
        var bName=document.createElement('strong');bName.textContent=item.nama||'';
        tdClient.appendChild(bName);
        if(item.usaha){
          tdClient.appendChild(document.createElement('br'));
          var smU=document.createElement('small');smU.textContent=item.usaha;
          tdClient.appendChild(smU);
        }
        var tdPkg=document.createElement('td');tdPkg.textContent=item.paket||'Belum pilih';
        var tdChan=document.createElement('td');tdChan.textContent=item.channel||'web';
        var tdMsg=document.createElement('td');tdMsg.className='adm-msg';tdMsg.textContent=item.pesan||'';
        var tdStat=document.createElement('td');
        var sel=document.createElement('select');sel.className='adm-select';sel.setAttribute('aria-label','Status untuk '+item.nama);
        ['baru','dihubungi','diproses','selesai','arsip'].forEach(function(s){
          var op=document.createElement('option');op.value=s;op.textContent=s;if(item.status===s)op.selected=true;sel.appendChild(op);
        });
        sel.addEventListener('change',function(){
          var nextStatus=sel.value;
          api('/rest/v1/dw_inquiries?id=eq.'+encodeURIComponent(item.id),{
            method:'PATCH',
            headers:{'Prefer':'return=minimal'},
            body:JSON.stringify({status:nextStatus,updated_at:new Date().toISOString()})
          }).then(function(){
            item.status=nextStatus;
            renderKpis();
            showNotice(opStatus,'ok','Status pesan '+item.nama+' diperbarui ke '+nextStatus+'.');
          }).catch(function(e){
            sel.value=item.status;
            showNotice(opStatus,'err','Gagal ubah status: '+e.message);
          });
        });
        tdStat.appendChild(sel);
        var tdAct=document.createElement('td');
        var del=document.createElement('button');del.type='button';del.className='adm-act';del.textContent='Hapus';
        var armed=false;
        del.addEventListener('click',function(){
          if(!armed){armed=true;del.textContent='Yakin?';setTimeout(function(){armed=false;del.textContent='Hapus';},3000);return;}
          api('/rest/v1/dw_inquiries?id=eq.'+encodeURIComponent(item.id),{method:'DELETE'}).then(function(){
            state.inquiries=state.inquiries.filter(function(x){return x.id!==item.id;});
            renderKpis();renderInquiries();
            showNotice(opStatus,'ok','Pesan dihapus dari database.');
          }).catch(function(e){showNotice(opStatus,'err','Gagal hapus: '+e.message);});
        });
        tdAct.appendChild(del);
        tr.appendChild(tdTime);tr.appendChild(tdClient);tr.appendChild(tdPkg);tr.appendChild(tdChan);tr.appendChild(tdMsg);tr.appendChild(tdStat);tr.appendChild(tdAct);
        tbody.appendChild(tr);
      });
    }

    function renderPackages(){
      var tbody=document.getElementById('pkg-tbody');
      tbody.innerHTML='';
      state.packages.forEach(function(pkg){
        var tr=document.createElement('tr');
        var tdN=document.createElement('td');var bn=document.createElement('strong');bn.textContent=pkg.name;tdN.appendChild(bn);
        var tdP=document.createElement('td');
        var inpP=document.createElement('input');inpP.type='number';inpP.className='adm-input';inpP.value=pkg.price;inpP.style.minWidth='130px';
        tdP.appendChild(inpP);
        var tdS=document.createElement('td');
        var inpS=document.createElement('input');inpS.type='text';inpS.className='adm-input';inpS.value=pkg.subtitle||'';inpS.style.minWidth='240px';
        tdS.appendChild(inpS);
        var tdA=document.createElement('td');
        var chk=document.createElement('input');chk.type='checkbox';chk.checked=!!pkg.active;chk.style.width='22px';chk.style.height='22px';
        tdA.appendChild(chk);
        var tdAct=document.createElement('td');
        var btn=document.createElement('button');btn.type='button';btn.className='adm-save';btn.textContent='Simpan';
        btn.addEventListener('click',function(){
          var priceNum=parseInt(inpP.value,10);
          if(isNaN(priceNum)||priceNum<0){showNotice(opStatus,'err','Harga tidak valid.');return;}
          btn.disabled=true;
          api('/rest/v1/dw_packages?id=eq.'+encodeURIComponent(pkg.id),{
            method:'PATCH',
            headers:{'Prefer':'return=minimal'},
            body:JSON.stringify({price:priceNum,subtitle:inpS.value.trim(),active:chk.checked,updated_at:new Date().toISOString()})
          }).then(function(){
            btn.disabled=false;
            pkg.price=priceNum;pkg.subtitle=inpS.value.trim();pkg.active=chk.checked;
            renderKpis();
            showNotice(opStatus,'ok','Paket '+pkg.name+' berhasil disimpan.');
          }).catch(function(e){btn.disabled=false;showNotice(opStatus,'err','Gagal simpan paket: '+e.message);});
        });
        tdAct.appendChild(btn);
        tr.appendChild(tdN);tr.appendChild(tdP);tr.appendChild(tdS);tr.appendChild(tdA);tr.appendChild(tdAct);
        tbody.appendChild(tr);
      });
    }

    function renderTestimonials(){
      var tbody=document.getElementById('testi-tbody');
      tbody.innerHTML='';
      var list=state.testimonials;
      document.getElementById('testi-empty').hidden=list.length>0;
      document.getElementById('testi-table-box').hidden=list.length===0;
      list.forEach(function(t){
        var tr=document.createElement('tr');
        var tdN=document.createElement('td');var bn=document.createElement('strong');bn.textContent=t.name;tdN.appendChild(bn);
        var tdR=document.createElement('td');tdR.textContent=t.role;
        var tdQ=document.createElement('td');tdQ.className='adm-msg';tdQ.textContent=t.quote;
        var tdA=document.createElement('td');
        var del=document.createElement('button');del.type='button';del.className='adm-act';del.textContent='Hapus';
        var armed=false;
        del.addEventListener('click',function(){
          if(!armed){armed=true;del.textContent='Yakin?';setTimeout(function(){armed=false;del.textContent='Hapus';},3000);return;}
          api('/rest/v1/dw_testimonials?id=eq.'+encodeURIComponent(t.id),{method:'DELETE'}).then(function(){
            state.testimonials=state.testimonials.filter(function(x){return x.id!==t.id;});
            renderKpis();renderTestimonials();
            showNotice(opStatus,'ok','Testimoni dihapus.');
          }).catch(function(e){showNotice(opStatus,'err','Gagal hapus testimoni: '+e.message);});
        });
        tdA.appendChild(del);
        tr.appendChild(tdN);tr.appendChild(tdR);tr.appendChild(tdQ);tr.appendChild(tdA);
        tbody.appendChild(tr);
      });
    }

    loginForm.addEventListener('submit',function(e){
      e.preventDefault();
      var email=document.getElementById('adm-email').value.trim();
      var pass=document.getElementById('adm-pass').value;
      if(!email||!pass){showNotice(loginStatus,'err','Isi email dan kata sandi terlebih dahulu.');return;}
      var btn=document.getElementById('adm-login-btn');
      btn.disabled=true;
      showNotice(loginStatus,'wait','Memverifikasi akun ke Supabase...');
      fetch(SB_URL+'/auth/v1/token?grant_type=password',{
        method:'POST',
        headers:{'apikey':SB_KEY,'Authorization':'Bearer '+SB_KEY,'Content-Type':'application/json'},
        body:JSON.stringify({email:email,password:pass})
      }).then(function(r){return r.json().then(function(d){return {ok:r.ok,d:d};});}).then(function(res){
        btn.disabled=false;
        if(!res.ok||!res.d.access_token){
          showNotice(loginStatus,'err',(res.d&&res.d.error_description)||'Email atau kata sandi salah.');
          return;
        }
        localStorage.setItem('dw_access_token',res.d.access_token);
        localStorage.setItem('dw_refresh_token',res.d.refresh_token||'');
        localStorage.setItem('dw_user',JSON.stringify(res.d.user||{}));
        showApp();
      }).catch(function(){btn.disabled=false;showNotice(loginStatus,'err','Gagal terhubung ke Supabase Auth.');});
    });

    document.getElementById('adm-logout').addEventListener('click',function(){clearSession();showLogin('','');});
    document.getElementById('adm-refresh').addEventListener('click',loadAll);
    document.getElementById('inq-retry').addEventListener('click',loadAll);

    document.querySelectorAll('[data-adm-tab]').forEach(function(tab){
      tab.addEventListener('click',function(){
        var target=tab.dataset.admTab;
        document.querySelectorAll('[data-adm-tab]').forEach(function(x){
          var active=x===tab;
          x.classList.toggle('on',active);
          x.setAttribute('aria-selected',active?'true':'false');
        });
        document.getElementById('tab-inquiries').hidden=target!=='inquiries';
        document.getElementById('tab-packages').hidden=target!=='packages';
        document.getElementById('tab-testimonials').hidden=target!=='testimonials';
      });
    });

    document.querySelectorAll('[data-inq-filter]').forEach(function(pill){
      pill.addEventListener('click',function(){
        document.querySelectorAll('[data-inq-filter]').forEach(function(x){x.classList.remove('on');});
        pill.classList.add('on');
        curFilter=pill.dataset.inqFilter;
        renderInquiries();
      });
    });

    document.getElementById('testi-form').addEventListener('submit',function(e){
      e.preventDefault();
      var name=document.getElementById('tf-name').value.trim();
      var role=document.getElementById('tf-role').value.trim();
      var quote=document.getElementById('tf-quote').value.trim();
      if(!name||!role||!quote){showNotice(opStatus,'err','Lengkapi nama, bidang usaha, dan kutipan.');return;}
      api('/rest/v1/dw_testimonials',{
        method:'POST',
        headers:{'Prefer':'return=representation'},
        body:JSON.stringify({name:name,role:role,quote:quote,sort_order:state.testimonials.length+1,active:true})
      }).then(function(rows){
        if(Array.isArray(rows)&&rows[0])state.testimonials.push(rows[0]);
        document.getElementById('testi-form').reset();
        renderKpis();renderTestimonials();
        showNotice(opStatus,'ok','Testimoni berhasil ditambahkan.');
      }).catch(function(err){showNotice(opStatus,'err','Gagal tambah testimoni: '+err.message);});
    });

    if(localStorage.getItem('dw_access_token')){showApp();}else{showLogin('','');}
  }
})();
</script>
@endsection
