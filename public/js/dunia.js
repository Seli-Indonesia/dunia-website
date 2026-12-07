(function(){
  var d=document,root=d.documentElement,top=d.querySelector('.top');
  // header: bayangan saat scroll + menu mobile
  function onS(){if(top)top.classList.toggle('scrolled',window.scrollY>12)}
  onS();window.addEventListener('scroll',onS,{passive:true});
  var bg=d.querySelector('.burger');
  if(bg&&top){bg.addEventListener('click',function(){var o=top.classList.toggle('open');bg.setAttribute('aria-expanded',o)});
    d.querySelectorAll('nav ul a').forEach(function(a){a.addEventListener('click',function(){top.classList.remove('open');bg.setAttribute('aria-expanded','false')})})}
  // reveal saat scroll
  var els=[].slice.call(d.querySelectorAll('.rv'));
  if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in')});}
  else{var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12,rootMargin:'0px 0px -6% 0px'});
    els.forEach(function(e){io.observe(e)})}
  // hitung angka
  var reduceMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var cs=[].slice.call(d.querySelectorAll('[data-count]'));
  function run(el){var to=+el.dataset.count,suf=el.dataset.suffix||'',pre=el.dataset.prefix||'',t0=null,dur=1400;
    if(reduceMotion){el.textContent=pre+to+suf;return;}
    function st(t){if(!t0)t0=t;var p=Math.min((t-t0)/dur,1),e=1-Math.pow(1-p,3);el.textContent=pre+Math.round(to*e)+suf;if(p<1)requestAnimationFrame(st)}requestAnimationFrame(st)}
  if('IntersectionObserver' in window){var co=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){run(e.target);co.unobserve(e.target)}})},{threshold:.6});cs.forEach(function(c){co.observe(c)})}
})();
(function(){
  var d=document;
  var reduceMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  // tab layanan (+ navigasi keyboard + jeda otomatis saat disentuh/fokus)
  d.querySelectorAll('[data-tabs]').forEach(function(box){
    var tabs=[].slice.call(box.querySelectorAll('.tab')),ps=[].slice.call(box.querySelectorAll('.panel')),cur=0,t;
    function go(i,moveFocus){
      cur=((i%tabs.length)+tabs.length)%tabs.length;
      tabs.forEach(function(x,k){var on=k===cur;x.classList.toggle('on',on);x.setAttribute('aria-selected',on?'true':'false');x.tabIndex=on?0:-1;});
      ps.forEach(function(x,k){var on=k===cur;x.classList.toggle('on',on);x.hidden=!on;});
      if(moveFocus&&tabs[cur])tabs[cur].focus();
    }
    tabs.forEach(function(x,i){
      x.addEventListener('click',function(){clearInterval(t);go(i,false)});
      x.addEventListener('keydown',function(e){
        if(e.key==='ArrowDown'||e.key==='ArrowRight'){e.preventDefault();clearInterval(t);go(i+1,true);}
        else if(e.key==='ArrowUp'||e.key==='ArrowLeft'){e.preventDefault();clearInterval(t);go(i-1,true);}
        else if(e.key==='Home'){e.preventDefault();clearInterval(t);go(0,true);}
        else if(e.key==='End'){e.preventDefault();clearInterval(t);go(tabs.length-1,true);}
      });
    });
    box.addEventListener('focusin',function(){clearInterval(t)});
    if(!reduceMotion){t=setInterval(function(){go(cur+1,false)},7000);box.addEventListener('pointerenter',function(){clearInterval(t)})}
  });
  // pencari paket
  var f=d.querySelector('[data-finder]');
  if(f){var res=f.querySelector('.fres');
    f.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
      f.querySelectorAll('button').forEach(function(x){x.classList.remove('on');x.setAttribute('aria-pressed','false')});
      b.classList.add('on');b.setAttribute('aria-pressed','true');
      d.querySelectorAll('.pkg').forEach(function(p){p.classList.remove('rec')});
      var p=d.querySelector('.pkg[data-name="'+b.dataset.pkg+'"]');if(!p)return;p.classList.add('rec');
      var price=p.querySelector('.price').textContent.replace(/\s+/g,' ').trim(),href=p.querySelector('.btn').href;
      res.innerHTML='Paket <b>'+b.dataset.pkg+'</b> paling cocok, harga '+price+'. <a href="'+href+'" target="_blank" rel="noopener">Tanya paket ini →</a>';
      p.scrollIntoView({behavior:reduceMotion?'auto':'smooth',block:'nearest',inline:'center'});
    })})}
  // carousel
  d.querySelectorAll('.cbtn').forEach(function(b){b.addEventListener('click',function(){var c=d.querySelector('[data-car]');c.scrollBy({left:(+b.dataset.dir)*(c.firstElementChild.offsetWidth+22)})})});
})();
(function(){
  var f=document.querySelector('[data-tfilter]');if(!f)return;
  var cards=[].slice.call(document.querySelectorAll('.tcard'));
  f.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
    f.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');
    var c=b.dataset.cat;cards.forEach(function(k){var show=c==='all'||k.dataset.cat===c;k.classList.toggle('hide',!show);k.classList.remove('pop');if(show){void k.offsetWidth;k.classList.add('pop')}})
  })});
})();

(function(){
  var f=document.querySelector('[data-pfilter]');if(!f)return;
  var items=[].slice.call(document.querySelectorAll('[data-port] figure'));
  var nav=document.querySelector('[data-ppag]');
  var perPage=Math.max(1,parseInt(nav&&nav.dataset.perPage||'6',10)||6);
  var currentCat='all',currentPage=1;

  function pageList(cur,total){
    if(total<=7){var a=[];for(var i=1;i<=total;i++)a.push(i);return a;}
    if(cur<=3)return[1,2,3,4,'...',total];
    if(cur>=total-2)return[1,'...',total-3,total-2,total-1,total];
    return[1,'...',cur-1,cur,cur+1,'...',total];
  }

  function makeBtn(label,page,opts){
    opts=opts||{};
    var b=document.createElement('button');
    b.type='button';
    if(opts.html){b.innerHTML=opts.html;}else{b.textContent=label;}
    if(opts.cls)b.className=opts.cls;
    if(opts.aria)b.setAttribute('aria-label',opts.aria);
    if(opts.current)b.setAttribute('aria-current','page');
    if(opts.disabled)b.disabled=true;
    if(!opts.disabled&&page!==null){
      b.addEventListener('click',function(){
        if(page===currentPage)return;
        currentPage=page;
        render(true);
      });
    }
    return b;
  }

  var prevSvg='<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
  var nextSvg='<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>';

  function render(shouldScroll){
    var matched=items.filter(function(k){return currentCat==='all'||k.dataset.cat===currentCat;});
    var total=matched.length;
    var totalPages=Math.max(1,Math.ceil(total/perPage));
    if(currentPage>totalPages)currentPage=totalPages;
    if(currentPage<1)currentPage=1;
    var start=(currentPage-1)*perPage;
    var end=start+perPage;
    var visibleSet=[];
    matched.forEach(function(k,idx){if(idx>=start&&idx<end)visibleSet.push(k);});

    items.forEach(function(k){
      var show=visibleSet.indexOf(k)!==-1;
      k.hidden=!show;
      k.classList.remove('pop');
      k.classList.add('in');
      if(show){void k.offsetWidth;k.classList.add('pop');}
    });

    if(nav){
      nav.innerHTML='';
      if(totalPages<=1){
        nav.hidden=true;
      }else{
        nav.hidden=false;
        if(currentPage>1){
          nav.appendChild(makeBtn('',currentPage-1,{
            cls:'ppag-nav',
            aria:'Halaman sebelumnya',
            html:prevSvg
          }));
        }
        pageList(currentPage,totalPages).forEach(function(p){
          if(p==='...'){
            var dot=document.createElement('span');
            dot.className='ppag-dots';
            dot.setAttribute('aria-hidden','true');
            dot.textContent='…';
            nav.appendChild(dot);
          }else{
            nav.appendChild(makeBtn(String(p),p,{
              cls:p===currentPage?'on':'',
              aria:'Halaman '+p,
              current:p===currentPage
            }));
          }
        });
        if(currentPage<totalPages){
          nav.appendChild(makeBtn('',currentPage+1,{
            cls:'ppag-nav',
            aria:'Halaman berikutnya',
            html:nextSvg
          }));
        }
        var info=document.createElement('span');
        info.className='ppag-info';
        info.textContent=(start+1)+'–'+Math.min(end,total)+' dari '+total;
        nav.appendChild(info);
      }
    }

    if(shouldScroll){
      var target=document.getElementById('portofolio')||f;
      var top=target.getBoundingClientRect().top+window.pageYOffset-84;
      var rm=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({top:Math.max(0,top),behavior:rm?'auto':'smooth'});
    }
  }

  f.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
    f.querySelectorAll('button').forEach(function(x){x.classList.remove('on');x.setAttribute('aria-pressed','false');});
    b.classList.add('on');b.setAttribute('aria-pressed','true');
    currentCat=b.dataset.cat||'all';
    currentPage=1;
    render(false);
  });});

  render(false);
})();

(function(){
  var hs=[].slice.call(document.querySelectorAll('[data-hs]'));if(!hs.length)return;
  var url=document.querySelector('[data-hs-url]'),capN=document.querySelector('[data-cap-name]'),capP=document.querySelector('[data-cap-pkg]');
  var cap=document.querySelector('.hs-cap');
  var tick=0;
  function show(box,i,main){
    var sl=box.querySelectorAll('.hs-slide');if(!sl.length)return;i=((i%sl.length)+sl.length)%sl.length;
    sl.forEach(function(x,k){x.classList.toggle('on',k===i)});
    if(main){
      var cur=sl[i];if(cap){cap.classList.add('swap')}
      setTimeout(function(){
        if(capN)capN.textContent=cur.dataset.name||'';if(capP)capP.textContent=cur.dataset.pkg||'';
        if(url&&cur.dataset.host)url.textContent=cur.dataset.host;
        if(cap)cap.classList.remove('swap');
      },260);
      box.classList.remove('flash');void box.offsetWidth;box.classList.add('flash');
    }
  }
  if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  setInterval(function(){
    if(document.hidden)return;
    tick++;
    hs.forEach(function(b,k){show(b,(parseInt(b.dataset.step||0,10)+tick),b.hasAttribute('data-label'))});
  },3600);
})();

(function(){
  var uMeta=document.querySelector('meta[name="dw-sb-url"]');
  var kMeta=document.querySelector('meta[name="dw-sb-key"]');
  var SB_URL=uMeta?(uMeta.getAttribute('content')||'').replace(/\/+$/,''):'';
  var SB_KEY=kMeta?(kMeta.getAttribute('content')||''):'';

  function ready(){return !!(SB_URL&&SB_KEY);}

  function formatIdr(n){
    return String(Math.round(+n||0)).replace(/\B(?=(\d{3})+(?!\d))/g,'.');
  }

  function hydratePackages(){
    var cards=document.querySelectorAll('.pkg[data-name]');
    if(!cards.length||!ready())return;
    fetch(SB_URL+'/rest/v1/dw_packages?select=name,price,subtitle,active&order=sort_order.asc',{
      headers:{'apikey':SB_KEY,'Authorization':'Bearer '+SB_KEY}
    }).then(function(r){return r.ok?r.json():[];}).then(function(rows){
      if(!Array.isArray(rows)||!rows.length)return;
      var byName={};
      rows.forEach(function(x){byName[x.name]=x;});
      cards.forEach(function(el){
        var item=byName[el.dataset.name];
        if(!item)return;
        el.hidden=!item.active;
        var pr=el.querySelector('.price');
        if(pr){
          pr.innerHTML='';
          var sm=document.createElement('small');sm.textContent='Rp';
          pr.appendChild(sm);
          pr.appendChild(document.createTextNode(formatIdr(item.price)));
        }
        var ds=el.querySelector('.desc');
        if(ds&&item.subtitle)ds.textContent=item.subtitle;
      });
    }).catch(function(){});
  }

  function safeHttpUrl(u){
    if(!u||typeof u!=='string')return '';
    var s=u.trim();
    if(!s)return '';
    try{
      var p=new URL(s,window.location.origin);
      if(p.protocol==='https:'||p.protocol==='http:')return p.href;
    }catch(e){}
    return '';
  }

  function proofMeta(kind){
    if(kind==='tf')return {key:'tf',label:'Bukti TF',cls:'rbadge-tf'};
    if(kind==='wa')return {key:'wa',label:'Chat WA',cls:'rbadge-wa'};
    if(kind==='web')return {key:'web',label:'Web Jadi',cls:'rbadge-web'};
    return {key:'review',label:'Ulasan',cls:'rbadge-review'};
  }

  function starsLabel(n){
    var v=Math.max(1,Math.min(5,parseInt(n,10)||5));
    var out='';
    for(var i=0;i<5;i++)out+=(i<v)?'★':'☆';
    return {text:out,val:v};
  }

  function hydrateTestimonials(){
    var grid=document.querySelector('[data-sb-testimonials]');
    if(!grid||!ready())return;
    var emptyBox=document.querySelector('[data-rv-empty]');
    var statusBox=document.querySelector('[data-rv-status]');
    var avgEl=document.querySelector('[data-rv-avg]');
    var starsEl=document.querySelector('[data-rv-stars]');
    var countEl=document.querySelector('[data-rv-count]');
    var filterBtns=Array.prototype.slice.call(document.querySelectorAll('[data-rfilter]'));
    var resetBtn=document.querySelector('[data-rreset]');

    var lb=document.getElementById('dw-lightbox');
    var lbImg=document.getElementById('dw-lb-img');
    var lbBadge=document.getElementById('dw-lb-badge');
    var lbTitle=document.getElementById('dw-lb-title');
    var lbCap=document.getElementById('dw-lb-cap');
    var lbClose=document.getElementById('dw-lb-close');
    var lbPrev=document.getElementById('dw-lb-prev');
    var lbNext=document.getElementById('dw-lb-next');
    var lbItems=[],lbIndex=0,lbAuthor='',lbTrigger=null,touchX=0,prevOverflow='';
    var blankPx='data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

    if(lb&&lb.parentElement!==document.body){document.body.appendChild(lb);}

    function renderLightbox(){
      if(!lb||!lbItems.length)return;
      var item=lbItems[lbIndex];
      var m=proofMeta(item.kind);
      lbImg.src=item.url;
      lbImg.alt=item.caption||(m.label+' - '+lbAuthor);
      lbBadge.textContent=m.label;
      lbBadge.className='rbadge '+m.cls;
      lbTitle.textContent=(lbIndex+1)+' / '+lbItems.length;
      lbCap.textContent=item.caption||(lbAuthor+' ('+m.label+')');
      var single=lbItems.length<=1;
      if(lbPrev)lbPrev.hidden=single;
      if(lbNext)lbNext.hidden=single;
    }

    function openLightbox(items,idx,author,trigger){
      if(!lb||!items.length)return;
      lbItems=items;
      lbIndex=Math.max(0,Math.min(idx||0,items.length-1));
      lbAuthor=author||'Klien';
      lbTrigger=trigger||document.activeElement;
      renderLightbox();
      prevOverflow=document.body.style.overflow;
      document.body.style.overflow='hidden';
      lb.hidden=false;
      if(lbClose)lbClose.focus();
    }

    function closeLightbox(){
      if(!lb||lb.hidden)return;
      lb.hidden=true;
      document.body.style.overflow=prevOverflow;
      if(lbImg)lbImg.src=blankPx;
      if(lbTrigger&&typeof lbTrigger.focus==='function'&&document.body.contains(lbTrigger)){
        lbTrigger.focus();
      }
      lbTrigger=null;
    }

    function stepLightbox(delta){
      if(!lbItems.length)return;
      lbIndex=(lbIndex+delta+lbItems.length)%lbItems.length;
      renderLightbox();
    }

    if(lb&&!lb.dataset.wired){
      lb.dataset.wired='1';
      if(lbClose)lbClose.addEventListener('click',closeLightbox);
      if(lbPrev)lbPrev.addEventListener('click',function(){stepLightbox(-1);});
      if(lbNext)lbNext.addEventListener('click',function(){stepLightbox(1);});
      lb.addEventListener('click',function(e){if(e.target===lb)closeLightbox();});
      lb.addEventListener('touchstart',function(e){
        if(e.touches&&e.touches[0])touchX=e.touches[0].clientX;
      },{passive:true});
      lb.addEventListener('touchend',function(e){
        if(!e.changedTouches||!e.changedTouches[0])return;
        var dx=e.changedTouches[0].clientX-touchX;
        if(Math.abs(dx)>45)stepLightbox(dx<0?1:-1);
      },{passive:true});
      document.addEventListener('keydown',function(e){
        if(!lb||lb.hidden)return;
        if(e.key==='Escape')closeLightbox();
        else if(e.key==='ArrowLeft')stepLightbox(-1);
        else if(e.key==='ArrowRight')stepLightbox(1);
        else if(e.key==='Tab'){
          var foc=[lbClose,lbPrev,lbNext].filter(function(x){return x&&!x.hidden&&!x.disabled&&x.offsetParent!==null;});
          if(!foc.length)return;
          var first=foc[0],last=foc[foc.length-1];
          if(e.shiftKey&&document.activeElement===first){e.preventDefault();last.focus();}
          else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first.focus();}
        }
      });
    }

    var allItems=[];
    var activeFilter='all';

    function matchesFilter(item,filter){
      if(filter==='all')return true;
      if(item.proof_type===filter)return true;
      return item.imgs.some(function(img){return img.kind===filter;});
    }

    function updateFilterUI(){
      filterBtns.forEach(function(btn){
        var k=btn.getAttribute('data-rfilter')||'all';
        var on=k===activeFilter;
        btn.classList.toggle('on',on);
        btn.setAttribute('aria-pressed',on?'true':'false');
      });
    }

    function renderGrid(){
      var shown=allItems.filter(function(item){return matchesFilter(item,activeFilter);});
      grid.innerHTML='';
      if(emptyBox)emptyBox.hidden=shown.length>0;
      shown.forEach(function(item,i){
        var card=document.createElement('article');
        card.className='qcard grev rv in';
        card.style.setProperty('--d',(i*.06)+'s');

        var head=document.createElement('header');
        head.className='rhead';
        var av=document.createElement('span');
        av.className='qav';
        av.setAttribute('aria-hidden','true');
        av.textContent=((item.name||'?').trim().charAt(0)||'?').toUpperCase();
        var meta=document.createElement('div');
        meta.className='rmeta';
        var b=document.createElement('b');b.textContent=item.name||'';
        var sm=document.createElement('small');sm.textContent=item.role||'';
        meta.appendChild(b);meta.appendChild(sm);
        var pm=proofMeta(item.proof_type);
        var badge=document.createElement('span');
        badge.className='rbadge '+pm.cls;
        badge.textContent=pm.label;
        head.appendChild(av);head.appendChild(meta);head.appendChild(badge);
        card.appendChild(head);

        var rrow=document.createElement('div');
        rrow.className='rrating-row';
        var st=starsLabel(item.rating);
        var stars=document.createElement('span');
        stars.className='rstars';
        stars.setAttribute('aria-label','Rating '+st.val+' dari 5 bintang');
        stars.textContent=st.text;
        var dt=document.createElement('span');
        dt.className='rdate';
        dt.textContent=item.review_date||'Klien Terverifikasi';
        rrow.appendChild(stars);rrow.appendChild(dt);
        card.appendChild(rrow);

        var bq=document.createElement('blockquote');
        bq.className='rquote';
        bq.textContent=item.quote||'';
        card.appendChild(bq);

        if(item.imgs.length){
          var proofs=document.createElement('div');
          proofs.className='rproofs';
          var maxShow=Math.min(3,item.imgs.length);
          for(var idx=0;idx<maxShow;idx++){
            (function(thumbIdx){
              var imgObj=item.imgs[thumbIdx];
              var imMeta=proofMeta(imgObj.kind);
              var btn=document.createElement('button');
              btn.type='button';
              btn.className='rthumb';
              btn.setAttribute('aria-label','Lihat '+imMeta.label+' dari '+item.name);
              var imEl=document.createElement('img');
              imEl.src=imgObj.url;
              imEl.alt=imgObj.caption||(imMeta.label+' - '+item.name);
              imEl.loading='lazy';
              btn.appendChild(imEl);
              var tag=document.createElement('span');
              tag.className='rthumb-tag';
              tag.textContent=imMeta.label;
              btn.appendChild(tag);
              if(thumbIdx===2&&item.imgs.length>3){
                var more=document.createElement('span');
                more.className='rthumb-more';
                more.textContent='+'+(item.imgs.length-3);
                btn.appendChild(more);
              }
              btn.addEventListener('click',function(){
                openLightbox(item.imgs,thumbIdx,item.name,btn);
              });
              proofs.appendChild(btn);
            })(idx);
          }
          card.appendChild(proofs);
        }

        var safeProj=safeHttpUrl(item.project_url);
        if(item.project_label||safeProj){
          var proj=document.createElement('div');
          proj.className='rproj';
          var plab=document.createElement('span');
          plab.className='rproj-label';
          plab.textContent=item.project_label||'Proyek Website';
          proj.appendChild(plab);
          if(safeProj){
            var a=document.createElement('a');
            a.className='rlink';
            a.href=safeProj;
            a.target='_blank';
            a.rel='noopener noreferrer';
            a.textContent='Lihat web \u2197';
            proj.appendChild(a);
          }
          card.appendChild(proj);
        }

        grid.appendChild(card);
      });
    }

    function filterSsrCards(){
      var ssr=[].slice.call(grid.querySelectorAll('.qcard[data-cat]'));
      var vis=0;
      ssr.forEach(function(k){
        var show=activeFilter==='all'||k.dataset.cat===activeFilter;
        k.hidden=!show;
        k.classList.add('in');
        if(show)vis++;
      });
      if(emptyBox)emptyBox.hidden=vis>0;
    }

    filterBtns.forEach(function(btn){
      btn.addEventListener('click',function(){
        activeFilter=btn.getAttribute('data-rfilter')||'all';
        updateFilterUI();
        if(allItems.length)renderGrid();
        else filterSsrCards();
      });
    });
    if(resetBtn){
      resetBtn.addEventListener('click',function(){
        activeFilter='all';
        updateFilterUI();
        if(allItems.length)renderGrid();
        else filterSsrCards();
      });
    }

    fetch(SB_URL+'/rest/v1/dw_testimonials?select=id,name,role,quote,rating,project_label,project_url,review_date,proof_type,proof_images&active=eq.true&order=sort_order.asc',{
      headers:{'apikey':SB_KEY,'Authorization':'Bearer '+SB_KEY}
    }).then(function(r){
      if(!r.ok)throw new Error('HTTP '+r.status);
      return r.json();
    }).then(function(rows){
      if(!Array.isArray(rows)||!rows.length)return;
      if(statusBox)statusBox.hidden=true;
      allItems=rows.map(function(r){
        var rawImgs=Array.isArray(r.proof_images)?r.proof_images:[];
        var imgs=rawImgs.map(function(it){
          var url=safeHttpUrl(it&&it.url);
          if(!url)return null;
          var k=(it.kind==='tf'||it.kind==='wa'||it.kind==='web')?it.kind:'web';
          return {url:url,kind:k,caption:(it.caption||'').trim()};
        }).filter(Boolean);
        var pt=(r.proof_type==='tf'||r.proof_type==='wa'||r.proof_type==='web')?r.proof_type:'review';
        return {
          id:r.id,
          name:r.name||'',
          role:r.role||'',
          quote:r.quote||'',
          rating:Math.max(1,Math.min(5,parseInt(r.rating,10)||5)),
          project_label:r.project_label||'',
          project_url:r.project_url||'',
          review_date:r.review_date||'',
          proof_type:pt,
          imgs:imgs
        };
      });

      var sum=allItems.reduce(function(acc,it){return acc+it.rating;},0);
      var avg=(sum/allItems.length);
      if(avgEl)avgEl.textContent=avg.toFixed(1);
      if(starsEl){
        var st=starsLabel(Math.round(avg));
        starsEl.textContent=st.text;
        starsEl.setAttribute('aria-label','Rating '+avg.toFixed(1)+' dari 5 bintang');
      }
      if(countEl)countEl.textContent=allItems.length+' ulasan terverifikasi';

      var counts={all:allItems.length,tf:0,wa:0,web:0};
      allItems.forEach(function(it){
        if(matchesFilter(it,'tf'))counts.tf++;
        if(matchesFilter(it,'wa'))counts.wa++;
        if(matchesFilter(it,'web'))counts.web++;
      });
      Object.keys(counts).forEach(function(k){
        var cEl=document.querySelector('[data-rcount="'+k+'"]');
        if(cEl)cEl.textContent=String(counts[k]);
      });

      renderGrid();
    }).catch(function(){
      if(statusBox){
        statusBox.textContent='Gagal memuat pembaruan galeri bukti langsung. Menampilkan arsip ulasan tersimpan.';
        statusBox.hidden=false;
      }
    });
  }

  window.DuniaSB={
    ready:ready,
    url:function(){return SB_URL;},
    anonKey:function(){return SB_KEY;}
  };

  if(document.readyState==='loading'){
    document.addEventListener('DOMContentLoaded',function(){hydratePackages();hydrateTestimonials();});
  }else{
    hydratePackages();hydrateTestimonials();
  }
})();
