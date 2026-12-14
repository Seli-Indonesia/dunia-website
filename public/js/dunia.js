(function(){
  var d=document,top=d.querySelector('.top'),lastScrolled=false,scrollRaf=0;
  function onS(){
    scrollRaf=0;
    if(!top)return;
    var next=(window.pageYOffset||d.documentElement.scrollTop||0)>12;
    if(next!==lastScrolled){lastScrolled=next;top.classList.toggle('scrolled',next);}
  }
  function scheduleScroll(){if(!scrollRaf)scrollRaf=requestAnimationFrame(onS);}
  window.addEventListener('scroll',scheduleScroll,{passive:true});

  var bg=d.querySelector('.burger');
  if(bg&&top){
    bg.addEventListener('click',function(){
      var o=top.classList.toggle('open');
      bg.setAttribute('aria-expanded',o?'true':'false');
    });
    d.querySelectorAll('nav ul a').forEach(function(a){
      a.addEventListener('click',function(){
        top.classList.remove('open');
        bg.setAttribute('aria-expanded','false');
      });
    });
    d.addEventListener('keydown',function(e){
      if(e.key==='Escape'&&top.classList.contains('open')){
        top.classList.remove('open');
        bg.setAttribute('aria-expanded','false');
        bg.focus();
      }
    });
  }

  var els=[].slice.call(d.querySelectorAll('.rv'));
  if(!('IntersectionObserver' in window)||(window.matchMedia&&window.matchMedia('(max-width:680px)').matches)){
    els.forEach(function(e){e.classList.add('in');});
  }else{
    var io=new IntersectionObserver(function(es){
      es.forEach(function(e){
        if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}
      });
    },{threshold:.01,rootMargin:'0px 0px 80px 0px'});
    els.forEach(function(e){io.observe(e);});
  }

})();

/* Showcase 5 tabs (user-triggered only) + Package Finder + Package Scroll-Snap Carousel + Hero Carousel */
(function(){
  var d=document;
  var reduceMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  d.querySelectorAll('[data-tabs]').forEach(function(box){
    var tabs=[].slice.call(box.querySelectorAll('.tab'));
    var ps=[].slice.call(box.querySelectorAll('.panel'));
    var cur=0;
    function go(i,moveFocus){
      cur=((i%tabs.length)+tabs.length)%tabs.length;
      tabs.forEach(function(x,k){
        var on=k===cur;
        x.classList.toggle('on',on);
        x.setAttribute('aria-selected',on?'true':'false');
        x.tabIndex=on?0:-1;
      });
      ps.forEach(function(x,k){
        var on=k===cur;
        x.classList.toggle('on',on);
        x.hidden=!on;
      });
      if(moveFocus&&tabs[cur])tabs[cur].focus();
    }
    tabs.forEach(function(x,i){
      x.addEventListener('click',function(){go(i,false);});
      x.addEventListener('keydown',function(e){
        if(e.key==='ArrowDown'||e.key==='ArrowRight'){e.preventDefault();go(i+1,true);}
        else if(e.key==='ArrowUp'||e.key==='ArrowLeft'){e.preventDefault();go(i-1,true);}
        else if(e.key==='Home'){e.preventDefault();go(0,true);}
        else if(e.key==='End'){e.preventDefault();go(tabs.length-1,true);}
      });
    });
  });

  var pkgWrap=d.querySelector('[data-pkg-carousel]');
  if(pkgWrap){
    var track=pkgWrap.querySelector('[data-pkg-track]');
    var cards=[].slice.call(track.querySelectorAll('.pkg'));
    var progFill=pkgWrap.querySelector('[data-pkg-progress]');
    var arrows=[].slice.call(pkgWrap.querySelectorAll('[data-pkg-dir]'));

    var progRaf=0,pkgActive=false;
    function updateProgress(){
      progRaf=0;
      if(!progFill||!track)return;
      var sw=track.scrollWidth,cw=track.clientWidth,sl=track.scrollLeft;
      var maxScroll=sw-cw;
      var visRatio=sw>0?Math.min(1,cw/sw):1;
      var ratio=maxScroll>0?Math.min(1,Math.max(0,sl/maxScroll)):1;
      var scale=visRatio+(1-visRatio)*ratio;
      progFill.style.transform='scaleX('+Math.max(0.18,scale).toFixed(4)+')';
    }
    function scheduleProgress(){pkgActive=true;if(!progRaf)progRaf=requestAnimationFrame(updateProgress);}

    function scrollToCard(idx){
      var card=cards[idx];
      if(!card||!track)return;
      pkgActive=true;
      requestAnimationFrame(function(){
        var left=card.offsetLeft-track.offsetLeft;
        track.scrollTo({left:left,behavior:reduceMotion?'auto':'smooth'});
        scheduleProgress();
      });
    }

    arrows.forEach(function(btn){
      btn.addEventListener('click',function(){
        var dir=parseInt(btn.dataset.pkgDir||'1',10);
        pkgActive=true;
        requestAnimationFrame(function(){
          var cardW=(cards[0]?cards[0].offsetWidth:320)+20;
          track.scrollBy({left:dir*cardW,behavior:reduceMotion?'auto':'smooth'});
        });
      });
    });

    function enablePkgSnap(){pkgActive=true;track.classList.add('is-snap');}
    track.addEventListener('pointerdown',enablePkgSnap,{passive:true,once:true});
    track.addEventListener('touchstart',enablePkgSnap,{passive:true,once:true});
    track.addEventListener('wheel',function(){pkgActive=true;},{passive:true,once:true});
    track.addEventListener('scroll',function(){if(pkgActive)scheduleProgress();},{passive:true});
    window.addEventListener('resize',function(){if(pkgActive)scheduleProgress();},{passive:true});

    var f=d.querySelector('[data-finder]');
    if(f){
      var res=f.querySelector('.fres');
      f.querySelectorAll('button').forEach(function(b){
        b.addEventListener('click',function(){
          f.querySelectorAll('button').forEach(function(x){
            x.classList.remove('on');x.setAttribute('aria-pressed','false');
          });
          b.classList.add('on');b.setAttribute('aria-pressed','true');
          cards.forEach(function(p){p.classList.remove('rec');});
          var targetIdx=cards.findIndex(function(c){return c.dataset.name===b.dataset.pkg;});
          if(targetIdx<0)return;
          var p=cards[targetIdx];
          p.classList.add('rec');
          var price=p.querySelector('.price').textContent.replace(/\s+/g,' ').trim();
          var waBtn=p.querySelector('.pkg-act a');
          var href=waBtn?waBtn.href:'#paket';
          res.innerHTML='Paket <b>'+b.dataset.pkg+'</b> paling cocok, harga '+price+'. <a href="'+href+'" target="_blank" rel="noopener">Konsultasi Paket '+b.dataset.pkg+'</a>';
          scrollToCard(targetIdx);
        });
      });
    }
  }

  var pCar=d.querySelector('[data-car]');
  if(pCar){
    function enableCarSnap(){pCar.classList.add('is-snap');}
    pCar.addEventListener('pointerdown',enableCarSnap,{passive:true,once:true});
    pCar.addEventListener('touchstart',enableCarSnap,{passive:true,once:true});
  }
  d.querySelectorAll('[data-dir]').forEach(function(b){
    b.addEventListener('click',function(){
      var c=d.querySelector('[data-car]');
      if(!c||!c.firstElementChild)return;
      c.scrollBy({left:(+b.dataset.dir)*(c.firstElementChild.offsetWidth+20),behavior:reduceMotion?'auto':'smooth'});
    });
  });

  var showcase=d.querySelector('[data-hero-showcase]');
  if(showcase){
    var dBox=showcase.querySelector('[data-hs="desktop"]'),mBox=showcase.querySelector('[data-hs="mobile"]');
    var dSlides=dBox?[].slice.call(dBox.querySelectorAll('.hs-slide')):[];
    var mSlides=mBox?[].slice.call(mBox.querySelectorAll('.hs-slide')):[];
    var urlEl=showcase.querySelector('[data-hs-url]'),capN=showcase.querySelector('[data-cap-name]'),capP=showcase.querySelector('[data-cap-pkg]'),cap=showcase.querySelector('.hs-cap');
    var total=Math.min(dSlides.length,mSlides.length);
    var idx=0,paused=false,swapT=0,prevT=0,transitioning=false;
    function wakeSlide(slide,onReady){
      if(!slide){if(onReady)onReady();return;}
      if(slide.hidden)slide.hidden=false;
      var img=slide.querySelector('img');
      if(!img){if(onReady)onReady();return;}
      if(img.loading==='lazy')img.loading='eager';
      if(img.complete&&img.naturalWidth>0){if(onReady)onReady();return;}
      if(!onReady){
        if(typeof img.decode==='function')img.decode().catch(function(){});
        return;
      }
      var done=false;
      function finish(){if(!done){done=true;onReady();}}
      if(typeof img.decode==='function')img.decode().then(finish,finish);
      else{img.addEventListener('load',finish,{once:true});img.addEventListener('error',finish,{once:true});}
      setTimeout(finish,1200);
    }
    function applySlideLayer(slides,oldIdx){
      slides.forEach(function(el,k){
        if(k===0){
          el.hidden=false;
          el.removeAttribute('hidden');
          el.style.opacity='1';
          el.style.visibility='visible';
          el.style.transform='none';
          el.style.zIndex='1';
        }
        el.classList.remove('was');
        if(idx!==0&&k===oldIdx&&oldIdx!==0){
          el.classList.add('was');
        }
        el.classList.toggle('on',k===idx);
      });
    }
    function showPair(nextIdx){
      if(!total||transitioning)return;
      var target=((nextIdx%total)+total)%total;
      if(target===idx)return;
      transitioning=true;
      wakeSlide(dSlides[target],function(){
        wakeSlide(mSlides[target],function(){
          transitioning=false;
          var oldIdx=idx;
          idx=target;
          clearTimeout(prevT);
          if(dBox&&!dBox.classList.contains('is-live'))dBox.classList.add('is-live');
          if(mBox&&!mBox.classList.contains('is-live'))mBox.classList.add('is-live');
          applySlideLayer(dSlides,oldIdx);
          applySlideLayer(mSlides,oldIdx);
          if(idx!==0&&oldIdx!==0){
            prevT=setTimeout(function(){
              if(dSlides[oldIdx])dSlides[oldIdx].classList.remove('was');
              if(mSlides[oldIdx])mSlides[oldIdx].classList.remove('was');
            },620);
          }
          var cur=dSlides[idx];
          if(cur){
            if(urlEl&&cur.dataset.host)urlEl.textContent=cur.dataset.host;
            if(cap){
              clearTimeout(swapT);
              cap.classList.add('swap');
              swapT=setTimeout(function(){
                if(capN)capN.textContent=cur.dataset.name||cur.dataset.brand||'';
                if(capP)capP.textContent=cur.dataset.pkg||'';
                cap.classList.remove('swap');
              },180);
            }
          }
          var nxt=(idx+1)%total;
          wakeSlide(dSlides[nxt]);
          wakeSlide(mSlides[nxt]);
        });
      });
    }
    showcase.addEventListener('mouseenter',function(){paused=true;wakeSlide(dSlides[(idx+1)%total]);wakeSlide(mSlides[(idx+1)%total]);});
    showcase.addEventListener('mouseleave',function(){paused=false;});
    showcase.addEventListener('focusin',function(){paused=true;});
    showcase.addEventListener('focusout',function(){paused=false;});
    if(!reduceMotion&&total>1){
      var rotStarted=false,rotTimer=0,rotInt=0;
      function startRotation(delayMs){
        if(rotStarted)return;
        rotStarted=true;
        clearTimeout(rotTimer);
        window.removeEventListener('load',scheduleAfterLoad);
        window.removeEventListener('scroll',onUserScroll);
        window.removeEventListener('pointerdown',onUserInteract);
        window.removeEventListener('touchstart',onUserInteract);
        rotTimer=setTimeout(function(){
          if(!d.hidden&&!paused)showPair(idx+1);
          rotInt=setInterval(function(){
            if(d.hidden||paused)return;
            showPair(idx+1);
          },4500);
        },delayMs);
      }
      function onUserInteract(){startRotation(4500);}
      function onUserScroll(){if((window.scrollY||0)>40)startRotation(4500);}
      function scheduleAfterLoad(){
        clearTimeout(rotTimer);
        rotTimer=setTimeout(function(){startRotation(0);},7000);
      }
      window.addEventListener('scroll',onUserScroll,{passive:true});
      window.addEventListener('pointerdown',onUserInteract,{passive:true,once:true});
      window.addEventListener('touchstart',onUserInteract,{passive:true,once:true});
      if(d.readyState==='complete')scheduleAfterLoad();
      else window.addEventListener('load',scheduleAfterLoad,{once:true});
    }
  }
})();

/* Global accessible Live Preview modal */
(function(){
  var pv=document.getElementById('dw-preview');
  if(!pv)return;
  if(pv.parentElement!==document.body)document.body.appendChild(pv);
  var pvClose=document.getElementById('dw-pv-close');
  var pvBadge=document.getElementById('dw-pv-badge');
  var pvCat=document.getElementById('dw-pv-cat');
  var pvTitle=document.getElementById('dw-pv-title');
  var pvUrl=document.getElementById('dw-pv-url');
  var pvImg=document.getElementById('dw-pv-img');
  var pvDesc=document.getElementById('dw-pv-desc');
  var pvOpen=document.getElementById('dw-pv-open');
  var pvWa=document.getElementById('dw-pv-wa');
  var triggerEl=null,prevOverflow='',blankPx='data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

  function closeModal(){
    if(pv.hidden)return;
    pv.hidden=true;
    document.body.style.overflow=prevOverflow;
    if(pvImg)pvImg.src=blankPx;
    if(triggerEl&&typeof triggerEl.focus==='function'&&document.body.contains(triggerEl))triggerEl.focus();
    triggerEl=null;
  }

  document.addEventListener('click',function(e){
    var btn=e.target.closest('[data-preview-open]');
    if(!btn)return;
    triggerEl=btn;
    var title=btn.getAttribute('data-pv-title')||'Contoh Website';
    var pkg=btn.getAttribute('data-pv-pkg')||'Paket Website';
    var cat=btn.getAttribute('data-pv-cat')||'Website Bisnis';
    var url=btn.getAttribute('data-pv-url')||'https://xar.biz.id';
    var displayHost=btn.getAttribute('data-pv-display')||'';
    var img=btn.getAttribute('data-pv-img')||'';
    var desc=btn.getAttribute('data-pv-desc')||'';
    var wa=btn.getAttribute('data-pv-wa')||'#';
    var host=url;
    try{host=new URL(url).host||url;}catch(err){}

    pvTitle.textContent=title;
    pvBadge.textContent=pkg;
    pvCat.textContent=cat;
    pvUrl.textContent=displayHost||host;
    pvDesc.textContent=desc;
    pvImg.src=img;
    pvImg.alt='Pratinjau website '+title+' ('+cat+', '+pkg+')';
    pvOpen.href=url;
    pvWa.href=wa;

    prevOverflow=document.body.style.overflow;
    document.body.style.overflow='hidden';
    pv.hidden=false;
    if(pvClose)pvClose.focus();
  });

  if(pvClose)pvClose.addEventListener('click',closeModal);
  pv.addEventListener('click',function(e){if(e.target===pv)closeModal();});
  document.addEventListener('keydown',function(e){
    if(pv.hidden)return;
    if(e.key==='Escape'){e.preventDefault();closeModal();}
    else if(e.key==='Tab'){
      var foc=[pvClose,pvOpen,pvWa].filter(function(x){return x&&!x.hidden&&x.offsetParent!==null;});
      if(!foc.length)return;
      var first=foc[0],last=foc[foc.length-1];
      if(e.shiftKey&&document.activeElement===first){e.preventDefault();last.focus();}
      else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first.focus();}
    }
  });
})();

/* Shared pagination + Dual Portfolio Filter + Blog Category Filter */
(function(){
  var prevSvg='<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
  var nextSvg='<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>';

  function pageList(cur,total){
    if(total<=7){var a=[];for(var i=1;i<=total;i++)a.push(i);return a;}
    if(cur<=3)return[1,2,3,4,'...',total];
    if(cur>=total-2)return[1,'...',total-3,total-2,total-1,total];
    return[1,'...',cur-1,cur,cur+1,'...',total];
  }

  function renderPagination(nav,cur,total,perPage,onSelect){
    if(!nav)return;
    var totalPages=Math.max(1,Math.ceil(total/perPage));
    nav.innerHTML='';
    if(totalPages<=1){nav.hidden=true;return;}
    nav.hidden=false;

    function mk(label,page,opts){
      opts=opts||{};
      var b=document.createElement('button');
      b.type='button';
      if(opts.html)b.innerHTML=opts.html; else b.textContent=label;
      if(opts.cls)b.className=opts.cls;
      if(opts.aria)b.setAttribute('aria-label',opts.aria);
      if(opts.current)b.setAttribute('aria-current','page');
      if(opts.disabled)b.disabled=true;
      if(!opts.disabled&&page!==null)b.addEventListener('click',function(){if(page!==cur)onSelect(page);});
      return b;
    }

    if(cur>1)nav.appendChild(mk('',cur-1,{cls:'ppag-nav',aria:'Halaman sebelumnya',html:prevSvg}));
    pageList(cur,totalPages).forEach(function(p){
      if(p==='...'){
        var s=document.createElement('span');s.className='ppag-dots';s.setAttribute('aria-hidden','true');s.textContent='...';
        nav.appendChild(s);
      }else{
        nav.appendChild(mk(String(p),p,{cls:p===cur?'on':'',aria:'Halaman '+p,current:p===cur}));
      }
    });
    if(cur<totalPages)nav.appendChild(mk('',cur+1,{cls:'ppag-nav',aria:'Halaman berikutnya',html:nextSvg}));

    var start=(cur-1)*perPage+1,end=Math.min(cur*perPage,total);
    var info=document.createElement('span');info.className='ppag-info';info.textContent=start+'-'+end+' dari '+total;
    nav.appendChild(info);
  }

  function scrollTarget(el){
    if(!el)return;
    var rm=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if(typeof el.scrollIntoView==='function'){
      el.scrollIntoView({behavior:rm?'auto':'smooth',block:'start'});
    }else{
      var top=el.getBoundingClientRect().top+window.pageYOffset-84;
      window.scrollTo({top:Math.max(0,top),behavior:rm?'auto':'smooth'});
    }
  }

  // Portofolio Unified Toolbar Filter (Paket Pill Tabs + Bidang Usaha Select + Search)
  var pPkgTabs=document.querySelector('[data-ppkg-tabs]');
  if(pPkgTabs){
    var pBizSel=document.querySelector('[data-pbiz-select]');
    var pSearch=document.querySelector('[data-psearch]');
    var items=[].slice.call(document.querySelectorAll('[data-port] .pcard'));
    var itemIndex=items.map(function(k){
      return {
        el:k,
        pkg:k.dataset.cat||'',
        biz:k.dataset.bcat||'',
        hay:(k.textContent||'').toLowerCase()
      };
    });
    var nav=document.querySelector('[data-ppag]');
    var countEl=document.querySelector('[data-pcount]');
    var emptyEl=document.querySelector('[data-port-empty]');
    var noteEl=document.querySelector('[data-pnote]');
    var resetBtn=document.querySelector('[data-preset]');
    var perPage=Math.max(1,parseInt(nav&&nav.dataset.perPage||'9',10)||9);
    var curPkg='all',curBiz='all',curQ='',curPage=1;

    function renderPort(doScroll){
      var q=curQ.trim().toLowerCase();
      var baseMatched=itemIndex.filter(function(it){
        var okB=curBiz==='all'||it.biz===curBiz;
        var okQ=!q||it.hay.indexOf(q)!==-1;
        return okB&&okQ;
      });

      var matched=baseMatched.filter(function(it){
        return curPkg==='all'||it.pkg===curPkg;
      }).map(function(it){return it.el;});

      var total=matched.length;
      var activePerPage=curBiz==='all'?perPage:6;
      var totalPages=Math.max(1,Math.ceil(total/activePerPage));
      if(curPage>totalPages)curPage=totalPages;
      if(curPage<1)curPage=1;
      var start=(curPage-1)*activePerPage,end=start+activePerPage;
      var visible=matched.slice(start,end);

      items.forEach(function(k){
        var idx=visible.indexOf(k);
        var show=idx!==-1;
        k.hidden=!show;
        k.classList.remove('pop');
        k.classList.add('in');
        if(show&&idx<3){
          var im=k.querySelector('img');
          if(im){
            im.loading='eager';
            im.decoding='sync';
            if(typeof im.decode==='function')im.decode().catch(function(){});
          }
        }
      });
      requestAnimationFrame(function(){
        visible.forEach(function(k){k.classList.add('pop');});
      });

      if(countEl){
        countEl.textContent=total===0?'0 proyek cocok dengan filter saat ini':'Menampilkan '+(start+1)+'\u2013'+Math.min(end,total)+' dari '+total+' proyek klien';
      }
      if(emptyEl)emptyEl.hidden=total>0;
      if(noteEl)noteEl.hidden=total===0;

      renderPagination(nav,curPage,total,activePerPage,function(p){curPage=p;renderPort(true);});
      if(doScroll)scrollTarget(document.querySelector('.ptoolbar')||document.getElementById('portofolio'));
    }

    pPkgTabs.querySelectorAll('button').forEach(function(b){
      b.addEventListener('click',function(){
        pPkgTabs.querySelectorAll('button').forEach(function(x){x.classList.remove('on');x.setAttribute('aria-pressed','false');});
        b.classList.add('on');b.setAttribute('aria-pressed','true');
        curPkg=b.dataset.pkg||'all';curPage=1;renderPort(false);
      });
    });
    if(pBizSel){
      pBizSel.addEventListener('change',function(){
        curBiz=pBizSel.value||'all';curPage=1;renderPort(false);
      });
    }
    if(pSearch){
      pSearch.addEventListener('input',function(){
        curQ=pSearch.value||'';curPage=1;renderPort(false);
      });
    }
    if(resetBtn){
      resetBtn.addEventListener('click',function(){
        curPkg='all';curBiz='all';curQ='';curPage=1;
        pPkgTabs.querySelectorAll('button').forEach(function(x){
          var isAll=x.dataset.pkg==='all';
          x.classList.toggle('on',isAll);x.setAttribute('aria-pressed',isAll?'true':'false');
        });
        if(pBizSel)pBizSel.value='all';
        if(pSearch)pSearch.value='';
        renderPort(false);
      });
    }
    renderPort(false);
  }

  // Blog Filter + Pagination (9 per page on all, exact 3 per category)
  var bFilter=document.querySelector('[data-bfilter]');
  if(bFilter){
    var bPosts=[].slice.call(document.querySelectorAll('[data-bposts] .post'));
    var bNav=document.querySelector('[data-bpag]');
    var bPer=Math.max(1,parseInt(bNav&&bNav.dataset.perPage||'9',10)||9);
    var curBCat='all',curBPage=1;

    function renderBlog(doScroll){
      var matched=bPosts.filter(function(k){return curBCat==='all'||k.dataset.bcat===curBCat;});
      var total=matched.length;
      var totalPages=Math.max(1,Math.ceil(total/bPer));
      if(curBPage>totalPages)curBPage=totalPages;
      if(curBPage<1)curBPage=1;
      var start=(curBPage-1)*bPer,visible=matched.slice(start,start+bPer);

      bPosts.forEach(function(k){
        var idx=visible.indexOf(k);
        var show=idx!==-1;
        k.hidden=!show;
        k.classList.remove('pop');
        k.classList.add('in');
        if(show&&idx<3){
          var im=k.querySelector('img');
          if(im){
            im.loading='eager';
            im.decoding='sync';
            if(typeof im.decode==='function')im.decode().catch(function(){});
          }
        }
      });
      requestAnimationFrame(function(){
        visible.forEach(function(k){k.classList.add('pop');});
      });

      renderPagination(bNav,curBPage,total,bPer,function(p){curBPage=p;renderBlog(true);});
      if(doScroll)scrollTarget(document.querySelector('#blog-list .pfwrap')||document.getElementById('blog-list'));
    }

    bFilter.querySelectorAll('button').forEach(function(b){
      b.addEventListener('click',function(){
        bFilter.querySelectorAll('button').forEach(function(x){x.classList.remove('on');x.setAttribute('aria-pressed','false');});
        b.classList.add('on');b.setAttribute('aria-pressed','true');
        curBCat=b.dataset.bcat||'all';curBPage=1;renderBlog(false);
      });
    });
    renderBlog(false);
  }
})();

/* Testimonials Scroll-Snap Carousel + Supabase Dynamic Hydration */
(function(){
  var uMeta=document.querySelector('meta[name="dw-sb-url"]');
  var kMeta=document.querySelector('meta[name="dw-sb-key"]');
  var SB_URL=uMeta?(uMeta.getAttribute('content')||'').replace(/\/+$/,''):'';
  var SB_KEY=kMeta?(kMeta.getAttribute('content')||''):'';
  var reduceMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function ready(){return !!(SB_URL&&SB_KEY);}
  function formatIdr(n){return String(Math.round(+n||0)).replace(/\B(?=(\d{3})+(?!\d))/g,'.');}

  // Keep Package names accurate ("Company" in DB maps seamlessly to "Starter" UI)
  function hydratePackages(){
    var cards=document.querySelectorAll('.pkg[data-name]');
    if(!cards.length||!ready())return;
    fetch(SB_URL+'/rest/v1/dw_packages?select=slug,name,price,active&order=sort_order.asc',{
      headers:{'apikey':SB_KEY,'Authorization':'Bearer '+SB_KEY}
    }).then(function(r){return r.ok?r.json():[];}).then(function(rows){
      if(!Array.isArray(rows)||!rows.length)return;
      var byKey={};
      rows.forEach(function(x){
        if(x.name)byKey[x.name.toLowerCase()]=x;
        if(x.slug)byKey[x.slug.toLowerCase()]=x;
      });
      if(byKey.company&&!byKey.starter)byKey.starter=byKey.company;
      cards.forEach(function(el){
        var nm=(el.dataset.name||'').toLowerCase();
        var sg=(el.dataset.slug||'').toLowerCase();
        var item=byKey[sg]||byKey[nm];
        if(!item)return;
        if(el.hidden!==!item.active)el.hidden=!item.active;
        var pr=el.querySelector('.price');
        if(pr&&item.price){
          var fPrice='Rp '+formatIdr(item.price);
          if(pr.textContent.replace(/\s+/g,' ').trim()!==fPrice){
            pr.innerHTML='';
            var sm=document.createElement('small');sm.textContent='Rp';
            pr.appendChild(sm);
            pr.appendChild(document.createTextNode(' '+formatIdr(item.price)));
          }
        }
      });
    }).catch(function(){});
  }

  function safeHttpUrl(u){
    if(!u||typeof u!=='string')return '';
    var s=u.trim();if(!s)return '';
    try{var p=new URL(s,window.location.origin);if(p.protocol==='https:'||p.protocol==='http:')return p.href;}catch(e){}
    return '';
  }

  function proofMeta(kind){
    if(kind==='tf')return {key:'tf',label:'Bukti TF',cls:'rbadge-tf'};
    if(kind==='wa')return {key:'wa',label:'Chat WA',cls:'rbadge-wa'};
    if(kind==='web')return {key:'web',label:'Web Jadi',cls:'rbadge-web'};
    return {key:'review',label:'Ulasan',cls:'rbadge-review'};
  }

  function starsLabel(n){
    var v=Math.max(1,Math.min(5,parseInt(n,10)||5)),out='';
    for(var i=0;i<5;i++)out+=(i<v)?'★':'☆';
    return {text:out,val:v};
  }

  function setupReviewCarousel(track,progFill,carWrap){
    if(!track)return {refresh:function(){}};
    var arrows=[].slice.call((carWrap||document).querySelectorAll('[data-rv-dir]'));
    var prevBtn=arrows.find(function(b){return parseInt(b.dataset.rvDir,10)<0;});
    var nextBtn=arrows.find(function(b){return parseInt(b.dataset.rvDir,10)>0;});
    var progWrap=carWrap?carWrap.querySelector('.rv-progress'):null;
    var bar=carWrap?carWrap.querySelector('.rv-car-bar'):null;

    function visibleCards(){
      return [].slice.call(track.querySelectorAll('.qcard')).filter(function(c){return !c.hidden;});
    }

    var rvRaf=0,rvActive=false;
    function updateProgress(){
      rvRaf=0;
      if(!track)return;
      var cards=visibleCards();
      var sw=track.scrollWidth,cw=track.clientWidth,sl=track.scrollLeft;
      var maxScroll=Math.max(0,Math.round(sw-cw));
      var canScroll=cards.length>1&&maxScroll>4;
      if(bar)bar.hidden=!canScroll;
      if(progWrap)progWrap.hidden=!canScroll;
      if(prevBtn)prevBtn.disabled=!canScroll||sl<=2;
      if(nextBtn)nextBtn.disabled=!canScroll||sl>=maxScroll-2;
      if(!progFill)return;
      var visRatio=sw>0?Math.min(1,cw/sw):1;
      var ratio=maxScroll>0?Math.min(1,Math.max(0,sl/maxScroll)):1;
      var scale=visRatio+(1-visRatio)*ratio;
      progFill.style.transform='scaleX('+Math.max(0.18,scale).toFixed(4)+')';
    }
    function scheduleProgress(){rvActive=true;if(!rvRaf)rvRaf=requestAnimationFrame(updateProgress);}

    function refreshCarousel(){
      rvActive=true;
      requestAnimationFrame(function(){
        if(track.scrollLeft>0)track.scrollLeft=0;
        scheduleProgress();
      });
    }

    if(!track.dataset.rvWired){
      track.dataset.rvWired='1';
      arrows.forEach(function(btn){
        btn.addEventListener('click',function(){
          var cards=visibleCards();
          if(!cards.length)return;
          rvActive=true;
          var dir=parseInt(btn.dataset.rvDir||'1',10);
          var maxScroll=Math.max(0,track.scrollWidth-track.clientWidth);
          var baseLeft=cards[0]?cards[0].offsetLeft:0;
          var curIdx=0,bestDist=Infinity;
          for(var i=0;i<cards.length;i++){
            var off=cards[i].offsetLeft-baseLeft;
            var dist=Math.abs(off-track.scrollLeft);
            if(dist<bestDist){bestDist=dist;curIdx=i;}
          }
          var nextIdx=Math.max(0,Math.min(cards.length-1,curIdx+dir));
          var targetLeft=Math.min(maxScroll,Math.max(0,cards[nextIdx].offsetLeft-baseLeft));
          track.scrollTo({left:targetLeft,behavior:reduceMotion?'auto':'smooth'});
          setTimeout(scheduleProgress,340);
        });
      });
      function enableRvSnap(){rvActive=true;track.classList.add('is-snap');}
      track.addEventListener('pointerdown',enableRvSnap,{passive:true,once:true});
      track.addEventListener('touchstart',enableRvSnap,{passive:true,once:true});
      track.addEventListener('wheel',function(){rvActive=true;},{passive:true,once:true});
      track.addEventListener('scroll',function(){if(rvActive)scheduleProgress();},{passive:true});
      window.addEventListener('resize',function(){if(rvActive)scheduleProgress();},{passive:true});
    }

    return {refresh:refreshCarousel};
  }

  function hydrateTestimonials(){
    var grid=document.querySelector('[data-sb-testimonials]');
    if(!grid)return;
    var carWrap=document.querySelector('[data-rv-carousel]');
    var progFill=document.querySelector('[data-rv-progress]');
    var emptyBox=document.querySelector('[data-rv-empty]');
    var statusBox=document.querySelector('[data-rv-status]');
    var avgEl=document.querySelector('[data-rv-avg]');
    var starsEl=document.querySelector('[data-rv-stars]');
    var countEl=document.querySelector('[data-rv-count]');
    var filterBtns=Array.prototype.slice.call(document.querySelectorAll('[data-rfilter]'));
    var resetBtn=document.querySelector('[data-rreset]');

    var rvCar=setupReviewCarousel(grid,progFill,carWrap);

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

    function renderLightbox(){
      if(!lb||!lbItems.length)return;
      var item=lbItems[lbIndex],m=proofMeta(item.kind);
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
      lbItems=items;lbIndex=Math.max(0,Math.min(idx||0,items.length-1));
      lbAuthor=author||'Klien';lbTrigger=trigger||document.activeElement;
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
      if(lbTrigger&&typeof lbTrigger.focus==='function'&&document.body.contains(lbTrigger))lbTrigger.focus();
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
      lb.addEventListener('touchstart',function(e){if(e.touches&&e.touches[0])touchX=e.touches[0].clientX;},{passive:true});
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

    var allItems=[],activeFilter='all';
    function matchesFilter(item,filter){
      if(filter==='all')return true;
      if(item.proof_type===filter)return true;
      return item.imgs.some(function(img){return img.kind===filter;});
    }
    function updateFilterUI(){
      filterBtns.forEach(function(btn){
        var k=btn.getAttribute('data-rfilter')||'all',on=k===activeFilter;
        btn.classList.toggle('on',on);btn.setAttribute('aria-pressed',on?'true':'false');
      });
    }

    function renderGrid(){
      var shown=allItems.filter(function(item){return matchesFilter(item,activeFilter);});
      grid.innerHTML='';
      if(emptyBox)emptyBox.hidden=shown.length>0;
      shown.forEach(function(item){
        var card=document.createElement('article');
        card.className='qcard grev';

        var head=document.createElement('header');head.className='rhead';
        var av=document.createElement('span');av.className='qav';av.setAttribute('aria-hidden','true');
        av.textContent=((item.name||'?').trim().charAt(0)||'?').toUpperCase();
        var meta=document.createElement('div');meta.className='rmeta';
        var b=document.createElement('b');b.textContent=item.name||'';
        var sm=document.createElement('small');sm.textContent=item.role||'';
        meta.appendChild(b);meta.appendChild(sm);
        var pm=proofMeta(item.proof_type);
        var badge=document.createElement('span');badge.className='rbadge '+pm.cls;badge.textContent=pm.label;
        head.appendChild(av);head.appendChild(meta);head.appendChild(badge);
        card.appendChild(head);

        var rrow=document.createElement('div');rrow.className='rrating-row';
        var st=starsLabel(item.rating);
        var stars=document.createElement('span');stars.className='rstars';stars.setAttribute('role','img');
        stars.setAttribute('aria-label','Rating '+st.val+' dari 5 bintang');stars.textContent=st.text;
        var dt=document.createElement('span');dt.className='rdate';dt.textContent='Klien Terverifikasi';
        rrow.appendChild(stars);rrow.appendChild(dt);card.appendChild(rrow);

        var bq=document.createElement('blockquote');bq.className='rquote';bq.textContent=item.quote||'';
        card.appendChild(bq);

        var foot=document.createElement('div');foot.className='qcard-foot';

        if(item.imgs.length){
          var proofs=document.createElement('div');proofs.className='rproof-strip';
          for(var idx=0;idx<item.imgs.length;idx++){
            (function(thumbIdx){
              var imgObj=item.imgs[thumbIdx],imMeta=proofMeta(imgObj.kind);
              var chipLabel=imMeta.label;
              if(imMeta.key==='web'&&/qr/i.test(imgObj.caption||''))chipLabel='Panel QR';
              var btn=document.createElement('button');btn.type='button';btn.className='rproof-btn';
              btn.setAttribute('aria-label','Lihat '+chipLabel+' dari '+item.name);
              var thumb=document.createElement('span');thumb.className='rproof-thumb';
              var imEl=document.createElement('img');imEl.src=imgObj.url;
              imEl.alt=imgObj.caption||(chipLabel+' proyek '+item.name);imEl.loading='eager';
              thumb.appendChild(imEl);
              btn.appendChild(thumb);
              var tag=document.createElement('span');tag.textContent=chipLabel;
              btn.appendChild(tag);
              btn.addEventListener('click',function(){openLightbox(item.imgs,thumbIdx,item.name,btn);});
              proofs.appendChild(btn);
            })(idx);
          }
          foot.appendChild(proofs);
        }

        var safeProj=safeHttpUrl(item.project_url);
        var projLabel=(item.project_label||'').trim()||(item.role?'Website '+item.role:'Proyek Website');
        var proj=document.createElement('div');proj.className='rproj';
        var plab=document.createElement('span');plab.className='rproj-label';plab.textContent=projLabel.replace(/Paket Company/gi,'Paket Starter');
        proj.appendChild(plab);
        if(safeProj){
          var a=document.createElement('a');a.className='rlink';a.href=safeProj;a.target='_blank';a.rel='noopener noreferrer';a.textContent='Lihat web';
          proj.appendChild(a);
        }
        foot.appendChild(proj);
        card.appendChild(foot);

        grid.appendChild(card);
      });
      rvCar.refresh();
    }

    function filterSsrCards(){
      var ssr=[].slice.call(grid.querySelectorAll('.qcard[data-cat]')),vis=0;
      ssr.forEach(function(k){
        var show=activeFilter==='all'||k.dataset.cat===activeFilter;
        k.hidden=!show;if(show)vis++;
      });
      if(emptyBox)emptyBox.hidden=vis>0;
      rvCar.refresh();
    }

    filterBtns.forEach(function(btn){
      btn.addEventListener('click',function(){
        activeFilter=btn.getAttribute('data-rfilter')||'all';updateFilterUI();
        if(allItems.length)renderGrid();else filterSsrCards();
      });
    });
    if(resetBtn){
      resetBtn.addEventListener('click',function(){
        activeFilter='all';updateFilterUI();
        if(allItems.length)renderGrid();else filterSsrCards();
      });
    }

    if(!ready())return;

    function fetchLiveTestimonials(){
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
          var url=safeHttpUrl(it&&it.url);if(!url)return null;
          var cap=(it.caption||'').trim();
          if(/demo/i.test(url)||/^contoh\b/i.test(cap))return null;
          var k=(it.kind==='tf'||it.kind==='wa'||it.kind==='web')?it.kind:'web';
          return {url:url,kind:k,caption:cap};
        }).filter(Boolean);
        var pt=(r.proof_type==='tf'||r.proof_type==='wa'||r.proof_type==='web')?r.proof_type:'review';
        if(pt!=='review'&&!imgs.length)pt='review';
        return {
          id:r.id,name:r.name||'',role:r.role||'',quote:r.quote||'',
          rating:Math.max(1,Math.min(5,parseInt(r.rating,10)||5)),
          project_label:r.project_label||'',project_url:r.project_url||'',
          review_date:'Klien Terverifikasi',proof_type:pt,imgs:imgs
        };
      });

      var sum=allItems.reduce(function(acc,it){return acc+it.rating;},0),avg=(sum/allItems.length);
      if(avgEl)avgEl.textContent=avg.toFixed(1);
      if(starsEl){var st=starsLabel(Math.round(avg));starsEl.textContent=st.text;starsEl.setAttribute('aria-label','Rating '+avg.toFixed(1)+' dari 5 bintang');}
      if(countEl)countEl.textContent=allItems.length+' ulasan terverifikasi';

      var counts={all:allItems.length,tf:0,wa:0,web:0};
      allItems.forEach(function(it){
        if(matchesFilter(it,'tf'))counts.tf++;
        if(matchesFilter(it,'wa'))counts.wa++;
        if(matchesFilter(it,'web'))counts.web++;
      });
      Object.keys(counts).forEach(function(k){var cEl=document.querySelector('[data-rcount="'+k+'"]');if(cEl)cEl.textContent=String(counts[k]);});
      renderGrid();
    }).catch(function(){
      if(statusBox){
        statusBox.textContent='Gagal memuat pembaruan galeri bukti langsung. Menampilkan arsip ulasan tersimpan.';
        statusBox.hidden=false;
      }
    });
    }
    var sbFetched=false;
    function runTestimonialFetch(){
      if(sbFetched)return;
      sbFetched=true;
      fetchLiveTestimonials();
    }
    if('IntersectionObserver' in window){
      var sbIo=new IntersectionObserver(function(es){
        if(!sbFetched&&es.some(function(e){return e.isIntersecting;})){
          sbIo.disconnect();
          afterLoadIdle(runTestimonialFetch);
        }
      },{rootMargin:'500px 0px'});
      sbIo.observe(grid);
    }else{
      afterLoadIdle(runTestimonialFetch);
    }
  }

  function afterLoadIdle(fn){
    function schedule(){
      if(typeof window.requestIdleCallback==='function'){
        setTimeout(function(){window.requestIdleCallback(fn,{timeout:2000});},3000);
      }else{
        setTimeout(fn,3000);
      }
    }
    if(document.readyState==='complete')schedule();
    else window.addEventListener('load',schedule,{once:true});
  }

  window.DuniaSB={ready:ready,url:function(){return SB_URL;},anonKey:function(){return SB_KEY;}};
  function bootSB(){
    hydrateTestimonials();
    if(!ready())return;
    afterLoadIdle(function(){
      if((window.pageYOffset||0)>200){hydratePackages();return;}
      window.addEventListener('scroll',function onScPkg(){
        if((window.pageYOffset||0)>200){window.removeEventListener('scroll',onScPkg);hydratePackages();}
      },{passive:true});
    });
  }
  if(document.readyState==='loading'){
    document.addEventListener('DOMContentLoaded',bootSB);
  }else{
    bootSB();
  }
})();

/* Smooth FAQ grid-row accordion & silky desktop wheel inertia */
(function(){
  var reduceMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.dw-faq-btn').forEach(function(btn){
    btn.addEventListener('click',function(){
      var item=btn.closest('.dw-faq-item');
      var stack=btn.closest('[data-faq]');
      if(!item)return;
      var wasOpen=item.classList.contains('is-open');
      if(stack){
        stack.querySelectorAll('.dw-faq-item.is-open').forEach(function(other){
          if(other!==item){
            other.classList.remove('is-open');
            var ob=other.querySelector('.dw-faq-btn');
            if(ob)ob.setAttribute('aria-expanded','false');
          }
        });
      }
      item.classList.toggle('is-open',!wasOpen);
      btn.setAttribute('aria-expanded',!wasOpen?'true':'false');
    });
  });

  var smoothY=0,targetY=0,animRaf=0,wheelActive=false;
  function clampScroll(v){
    var max=Math.max(0,document.documentElement.scrollHeight-window.innerHeight);
    return Math.min(max,Math.max(0,v));
  }
  function stepSmooth(){
    var diff=targetY-smoothY;
    if(Math.abs(diff)<0.6){
      window.scrollTo(0,targetY);
      smoothY=targetY;
      wheelActive=false;
      animRaf=0;
      return;
    }
    smoothY+=diff*0.14;
    window.scrollTo(0,smoothY);
    animRaf=requestAnimationFrame(stepSmooth);
  }
  function smoothScrollTo(y){
    if(reduceMotion){window.scrollTo(0,clampScroll(y));return;}
    smoothY=window.scrollY||window.pageYOffset||0;
    targetY=clampScroll(y);
    wheelActive=true;
    if(!animRaf)animRaf=requestAnimationFrame(stepSmooth);
  }

  if(!reduceMotion&&window.matchMedia&&window.matchMedia('(pointer: fine)').matches){
    window.addEventListener('scroll',function(){
      if(!wheelActive){smoothY=window.scrollY||0;targetY=smoothY;}
    },{passive:true});

    window.addEventListener('wheel',function(e){
      if(e.ctrlKey||e.metaKey||e.shiftKey)return;
      if(Math.abs(e.deltaY)<Math.abs(e.deltaX))return;
      var t=e.target;
      if(t&&t.closest&&t.closest('.dw-pv,.dw-lb,select,textarea'))return;
      var cur=t;
      while(cur&&cur!==document.body&&cur!==document.documentElement){
        if(cur.scrollHeight>cur.clientHeight+1){
          var oy=getComputedStyle(cur).overflowY;
          if(oy==='auto'||oy==='scroll')return;
        }
        cur=cur.parentElement;
      }
      e.preventDefault();
      if(!wheelActive){smoothY=window.scrollY||window.pageYOffset||0;targetY=smoothY;wheelActive=true;}
      targetY=clampScroll(targetY+e.deltaY);
      if(!animRaf)animRaf=requestAnimationFrame(stepSmooth);
    },{passive:false});

    document.addEventListener('click',function(e){
      var a=e.target.closest&&e.target.closest('a[href^="#"]');
      if(!a)return;
      var h=a.getAttribute('href');
      if(!h||h.length<2)return;
      var dest=document.querySelector(h);
      if(dest){
        e.preventDefault();
        var top=dest.getBoundingClientRect().top+(window.scrollY||0)-84;
        smoothScrollTo(top);
      }
    });
  }

  /* Article Table of Contents: mobile collapse + active heading indicator */
  var tocNav=document.querySelector('[data-toc]');
  if(tocNav){
    var tocBtn=tocNav.querySelector('[data-toc-toggle]');
    var tocLbl=tocBtn?tocBtn.querySelector('span'):null;
    if(tocBtn){
      if(window.innerWidth<=980){
        tocNav.classList.add('is-collapsed');
        tocBtn.setAttribute('aria-expanded','false');
        if(tocLbl)tocLbl.textContent='Lihat';
      }
      tocBtn.addEventListener('click',function(){
        var collapsed=tocNav.classList.toggle('is-collapsed');
        tocBtn.setAttribute('aria-expanded',collapsed?'false':'true');
        if(tocLbl)tocLbl.textContent=collapsed?'Lihat':'Tutup';
      });
    }
    var tocLinks=[].slice.call(tocNav.querySelectorAll('[data-toc-link]'));
    var targets=tocLinks.map(function(a){return document.getElementById(a.dataset.tocLink);}).filter(Boolean);
    function setActiveToc(id){
      tocLinks.forEach(function(a){a.classList.toggle('is-active',a.dataset.tocLink===id);});
    }
    if(targets.length){setActiveToc(targets[0].id);}
    if('IntersectionObserver' in window&&targets.length){
      var tocIo=new IntersectionObserver(function(es){
        es.forEach(function(e){if(e.isIntersecting){setActiveToc(e.target.id);}});
      },{rootMargin:'-96px 0px -65% 0px',threshold:0});
      targets.forEach(function(el){tocIo.observe(el);});
    }
  }
})();
