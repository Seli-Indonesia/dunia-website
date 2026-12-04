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
  var cs=[].slice.call(d.querySelectorAll('[data-count]'));
  function run(el){var to=+el.dataset.count,suf=el.dataset.suffix||'',pre=el.dataset.prefix||'',t0=null,dur=1400;
    function st(t){if(!t0)t0=t;var p=Math.min((t-t0)/dur,1),e=1-Math.pow(1-p,3);el.textContent=pre+Math.round(to*e)+suf;if(p<1)requestAnimationFrame(st)}requestAnimationFrame(st)}
  if('IntersectionObserver' in window){var co=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){run(e.target);co.unobserve(e.target)}})},{threshold:.6});cs.forEach(function(c){co.observe(c)})}
})();
(function(){
  var d=document;
  // tab layanan (+ rotasi otomatis sampai disentuh)
  d.querySelectorAll('[data-tabs]').forEach(function(box){
    var tabs=[].slice.call(box.querySelectorAll('.tab')),ps=[].slice.call(box.querySelectorAll('.panel')),cur=0,t;
    function go(i){cur=i;tabs.forEach(function(x,k){x.classList.toggle('on',k===i);x.setAttribute('aria-selected',k===i)});ps.forEach(function(x,k){x.classList.toggle('on',k===i)})}
    tabs.forEach(function(x,i){x.addEventListener('click',function(){clearInterval(t);go(i)})});
    if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){t=setInterval(function(){go((cur+1)%tabs.length)},7000);box.addEventListener('pointerenter',function(){clearInterval(t)})}
  });
  // pencari paket
  var f=d.querySelector('[data-finder]');
  if(f){var res=f.querySelector('.fres');
    f.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
      f.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');
      d.querySelectorAll('.pkg').forEach(function(p){p.classList.remove('rec')});
      var p=d.querySelector('.pkg[data-name="'+b.dataset.pkg+'"]');if(!p)return;p.classList.add('rec');
      var price=p.querySelector('.price').textContent.replace(/\s+/g,' ').trim(),href=p.querySelector('.btn').href;
      res.innerHTML='Paket <b>'+b.dataset.pkg+'</b> paling cocok, harga '+price+'. <a href="'+href+'" target="_blank" rel="noopener">Tanya paket ini →</a>';
      p.scrollIntoView({behavior:'smooth',block:'nearest',inline:'center'});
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
  f.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
    f.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');
    var c=b.dataset.cat;
    items.forEach(function(k){var show=c==='all'||k.dataset.cat===c;k.hidden=!show;k.classList.remove('pop');k.classList.add('in');if(show){void k.offsetWidth;k.classList.add('pop')}})
  })});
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
