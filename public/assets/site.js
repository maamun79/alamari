
(function(){
  var d=document, b=d.body;
  var hdr=d.querySelector('[data-header]');
  function onScroll(){ if(hdr){ hdr.classList.toggle('is-scrolled', window.scrollY>24); } }
  window.addEventListener('scroll',onScroll,{passive:true}); onScroll();
  var tog=d.querySelectorAll('[data-menu-toggle]');
  tog.forEach(function(t){ t.addEventListener('click',function(){
    var open=!b.classList.contains('menu-open'); b.classList.toggle('menu-open',open);
    tog.forEach(function(x){x.setAttribute('aria-expanded',open?'true':'false');});
  });});
  d.querySelectorAll('[data-menu] a').forEach(function(a){a.addEventListener('click',function(){b.classList.remove('menu-open');});});
  // tabs / hover-preview lists
  d.querySelectorAll('[data-tabs]').forEach(function(w){
    var btns=w.querySelectorAll('[data-tab]'), panes=w.querySelectorAll('[data-pane]');
    function act(id){ btns.forEach(function(x){x.classList.toggle('is-active',x.dataset.tab===id); x.setAttribute('aria-selected', x.dataset.tab===id);});
                      panes.forEach(function(p){p.classList.toggle('is-active',p.dataset.pane===id);}); }
    btns.forEach(function(x){ x.addEventListener('click',function(){act(x.dataset.tab);}); if(w.hasAttribute('data-hover')) x.addEventListener('mouseenter',function(){act(x.dataset.tab);}); });
  });
  // accordions
  d.querySelectorAll('[data-acc]').forEach(function(btn){ btn.addEventListener('click',function(){
    var item=btn.closest('[data-acc-item]'); var open=!item.classList.contains('is-open');
    var grp=item.parentElement; if(grp.hasAttribute('data-acc-single')) grp.querySelectorAll('[data-acc-item]').forEach(function(i){i.classList.remove('is-open'); var bb=i.querySelector('[data-acc]'); if(bb) bb.setAttribute('aria-expanded','false');});
    item.classList.toggle('is-open',open); btn.setAttribute('aria-expanded',open);
  });});
  // hero carousel: progress bar animation drives autoplay; reduced motion => manual only
  d.querySelectorAll('[data-carousel]').forEach(function(c){
    var sl=c.querySelectorAll('[data-slide]'), bg=c.querySelectorAll('[data-slide-bg]'), tb=c.querySelectorAll('[data-goto]'),
        cur=c.querySelector('[data-cur]'), pp=c.querySelector('[data-pause]'), live=c.querySelector('[data-live]'), i=0, user=false;
    function go(n,focus){ i=(n+sl.length)%sl.length;
      sl.forEach(function(s,k){ s.classList.toggle('is-active',k===i); s.setAttribute('aria-hidden',k===i?'false':'true'); s.inert=k!==i; });
      bg.forEach(function(s,k){ s.classList.toggle('is-active',k===i); if(k===i) s.loading='eager'; });
      tb.forEach(function(t,k){ t.classList.toggle('is-active',k===i); t.setAttribute('aria-selected',k===i); t.tabIndex=k===i?0:-1; if(k===i&&focus) t.focus(); });
      if(cur) cur.textContent=('0'+(i+1)).slice(-2);
    }
    function hold(on){ c.classList.toggle('is-paused', on||user); }
    tb.forEach(function(t,k){
      t.addEventListener('click',function(){ go(k); });
      t.addEventListener('keydown',function(e){ var rtl=d.dir==='rtl', f=rtl?'ArrowLeft':'ArrowRight', bk=rtl?'ArrowRight':'ArrowLeft';
        if(e.key===f){e.preventDefault();go(i+1,true);} else if(e.key===bk){e.preventDefault();go(i-1,true);} });
      var pr=t.querySelector('.hero__prog'); if(pr) pr.addEventListener('animationend',function(){ if(t.classList.contains('is-active')) go(i+1); });
    });
    var nx=c.querySelector('[data-next]'), pv=c.querySelector('[data-prev]');
    if(nx) nx.addEventListener('click',function(){go(i+1);}); if(pv) pv.addEventListener('click',function(){go(i-1);});
    if(pp) pp.addEventListener('click',function(){ user=!user; pp.setAttribute('aria-label',user?'Play slideshow':'Pause slideshow'); pp.classList.toggle('is-play',user); if(live) live.setAttribute('aria-live',user?'polite':'off'); hold(false); });
    c.addEventListener('mouseenter',function(){hold(true);}); c.addEventListener('mouseleave',function(){hold(false);});
    c.addEventListener('focusin',function(){hold(true);}); c.addEventListener('focusout',function(e){ if(!c.contains(e.relatedTarget)) hold(false); });
    var x0=null; c.addEventListener('touchstart',function(e){x0=e.touches[0].clientX;},{passive:true});
    c.addEventListener('touchend',function(e){ if(x0===null) return; var dx=e.changedTouches[0].clientX-x0; if(Math.abs(dx)>50){ var fwd=dx<0; if(d.dir==='rtl') fwd=!fwd; go(i+(fwd?1:-1)); } x0=null; },{passive:true});
    go(0);
  });
  // demo form
  d.querySelectorAll('form[data-demo]').forEach(function(f){ f.addEventListener('submit',function(e){ e.preventDefault(); var n=f.querySelector('[data-note]'); if(n){ n.hidden=false; } }); });
  // reveal (skipped for reduced motion / screenshot mode)
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches || /[?&]static/.test(location.search);
  if(!reduce && 'IntersectionObserver' in window){
    b.classList.add('anim');
    var io=new IntersectionObserver(function(es){ es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target);} }); },{rootMargin:'0px 0px -8% 0px'});
    d.querySelectorAll('.rv').forEach(function(el){ io.observe(el); });
  }
})();
