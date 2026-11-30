/* ============================================================
   OCEAN ALLIANCE NETWORK: Interactions
   - Scroll depth (backdrop crossfade, header, gauge)
   - Mega menu / mobile drawer
   - Reveal on scroll + animated counters
   - Event gallery lightbox
   ============================================================ */
(function(){
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* How far the deep layer is allowed to cover the photo layer at the
     bottom of a long page. 1 would hide the ocean photo completely. */
  const DEEP_MAX = 0.62;

  /* ---------- 1. SCROLL DEPTH (backdrop + header + gauge) ---------- */
  const header   = document.getElementById('site-header');
  const bg       = document.getElementById('ocean-bg');
  const oceanDeep = bg ? bg.querySelector('.ocean-deep') : null;
  const gauge    = document.getElementById('depth-gauge');
  const gaugeFill= gauge ? gauge.querySelector('.gauge-fill') : null;
  const depthTxt = gauge ? gauge.querySelector('.gauge-depth') : null;
  const zoneTxt  = gauge ? gauge.querySelector('.gauge-zone') : null;

  const ZONES = [
    {max:0.12, name:'SURFACE',  depth:0},
    {max:0.28, name:'SUNLIT',   depth:30},
    {max:0.45, name:'TWILIGHT', depth:200},
    {max:0.65, name:'MIDNIGHT', depth:1000},
    {max:0.85, name:'ABYSSAL',  depth:4000},
    {max:1.01, name:'TRENCH',   depth:10000},
  ];

  let ticking = false;
  function onScroll(){
    if(ticking) return;
    ticking = true;
    requestAnimationFrame(()=>{
      const st = window.scrollY;
      const docH = document.documentElement.scrollHeight - window.innerHeight;
      const p = docH > 0 ? Math.min(st / docH, 1) : 0;

      // Crossfade: the deep layer fades in over the photo layer, but only
      // part way, so the ocean photo stays with the visitor all the way down.
      if(oceanDeep) oceanDeep.style.opacity = Math.min(p * 1.15, 1) * DEEP_MAX;

      // header solidifies after first breath
      if(header) header.classList.toggle('scrolled', st > 60);

      // gauge
      if(gauge){
        gauge.classList.toggle('visible', st > window.innerHeight * 0.4);
        if(gaugeFill) gaugeFill.style.height = (p * 100) + '%';
        const z = ZONES.find(z => p < z.max) || ZONES[ZONES.length-1];
        // interpolate a faux depth reading
        const interp = Math.round(z.depth + (p * 11000));
        if(depthTxt) depthTxt.textContent = interp.toLocaleString() + 'm';
        if(zoneTxt && zoneTxt.textContent !== z.name) zoneTxt.textContent = z.name;
      }
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, {passive:true});
  onScroll();

  /* ---------- 2. MOBILE DRAWER ---------- */
  const toggle = document.getElementById('menu-toggle');
  const drawer = document.getElementById('mobile-drawer');
  if(toggle && drawer){
    toggle.addEventListener('click', ()=>{
      const open = drawer.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    });
    drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', ()=>{
      drawer.classList.remove('open');
      toggle.setAttribute('aria-expanded','false');
      document.body.style.overflow = '';
    }));
  }

  /* ---------- 3. REVEAL ON SCROLL ---------- */
  const reveals = document.querySelectorAll('.reveal');
  if(prefersReduced){
    reveals.forEach(r => r.classList.add('in'));
  } else if('IntersectionObserver' in window){
    const io = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(e.isIntersecting){
          e.target.classList.add('in');
          io.unobserve(e.target);
        }
      });
    }, {threshold:0.15, rootMargin:'0px 0px -8% 0px'});
    reveals.forEach(r => io.observe(r));
  } else {
    reveals.forEach(r => r.classList.add('in'));
  }

  /* ---------- 4. ANIMATED COUNTERS ---------- */
  const counters = document.querySelectorAll('.stat-num');
  if(prefersReduced){
    counters.forEach(c => c.textContent = c.dataset.count + (c.dataset.suffix || ''));
  } else if('IntersectionObserver' in window){
    const cio = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(!e.isIntersecting) return;
        const el = e.target;
        const target = parseFloat(el.dataset.count);
        const suffix = el.dataset.suffix || '';
        const dur = 1800;
        const start = performance.now();
        function step(now){
          const t = Math.min((now - start) / dur, 1);
          const eased = 1 - Math.pow(1 - t, 3);
          const val = Math.floor(target * eased);
          el.textContent = val + (t === 1 ? suffix : '');
          if(t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
        cio.unobserve(el);
      });
    }, {threshold:0.6});
    counters.forEach(c => cio.observe(c));
  }

  /* ---------- 5. FILM PLAY (placeholder modal hook) ---------- */
  document.querySelectorAll('.film-play').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      // In production this opens a lightbox with the actual video.
      // For now, signal the intent.
      btn.style.animation = 'none';
      btn.offsetHeight; // reflow
      btn.style.animation = '';
    });
  });

  /* ---------- 6. CLOSE MEGA ON ESC / CLICK OUT ---------- */
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape' && drawer && drawer.classList.contains('open')){
      drawer.classList.remove('open');
      toggle.setAttribute('aria-expanded','false');
      document.body.style.overflow = '';
    }
  });

  /* ---------- 7. LIGHTBOX GALLERY ---------- */
  var lb = document.getElementById('lightbox');
  var lbImg = document.getElementById('lightbox-img');
  var lbClose = document.getElementById('lightbox-close');
  var lbPrev = document.getElementById('lightbox-prev');
  var lbNext = document.getElementById('lightbox-next');
  var galleryItems = document.querySelectorAll('.event-gallery-item');
  var currentIdx = 0;

  if (lb && galleryItems.length) {
    var images = Array.from(galleryItems).map(function(item) {
      return item.getAttribute('data-full');
    });

    function openLb(idx) {
      currentIdx = idx;
      lbImg.src = images[idx];
      lb.classList.add('open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
    function closeLb() {
      lb.classList.remove('open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
    function navLb(dir) {
      currentIdx = (currentIdx + dir + images.length) % images.length;
      lbImg.src = images[currentIdx];
    }

    galleryItems.forEach(function(item, idx) {
      item.addEventListener('click', function() { openLb(idx); });
    });
    if (lbClose) lbClose.addEventListener('click', closeLb);
    if (lbPrev) lbPrev.addEventListener('click', function() { navLb(-1); });
    if (lbNext) lbNext.addEventListener('click', function() { navLb(1); });
    lb.addEventListener('click', function(e) { if (e.target === lb) closeLb(); });

    document.addEventListener('keydown', function(e) {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') navLb(-1);
      if (e.key === 'ArrowRight') navLb(1);
    });
  }
})();
