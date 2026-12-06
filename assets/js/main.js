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

  /* ---------- 2. MOBILE DRAWER + MEGA MENU ---------- */
  const toggle = document.getElementById('menu-toggle');
  const drawer = document.getElementById('mobile-drawer');
  if(toggle && drawer){
    const setDrawer = (open) => {
      drawer.classList.toggle('open', open);
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.style.overflow = open ? 'hidden' : '';
      if(header) header.classList.toggle('menu-open', open);
    };
    toggle.addEventListener('click', ()=>{
      setDrawer(!drawer.classList.contains('open'));
    });
    drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', ()=> setDrawer(false)));

    // Mega menus open on hover. On a touch screen the first tap opens the
    // panel and the second tap follows the link.
    const megas = Array.from(document.querySelectorAll('.has-mega'));
    const coarse = window.matchMedia('(hover: none)').matches;
    megas.forEach(li => {
      const link = li.querySelector(':scope > a');
      if(!link) return;
      link.addEventListener('click', (e) => {
        if(!coarse || li.classList.contains('open')) return;
        e.preventDefault();
        megas.forEach(other => other.classList.toggle('open', other === li));
      });
      li.addEventListener('focusout', () => {
        // closing the panel with the keyboard (tab past it) must not leave it stuck
        setTimeout(() => { if(!li.contains(document.activeElement)) li.classList.remove('open'); }, 0);
      });
    });
    document.addEventListener('click', (e) => {
      if(e.target.closest('.has-mega')) return;
      megas.forEach(li => li.classList.remove('open'));
    });
    document.addEventListener('keydown', (e) => {
      if(e.key !== 'Escape') return;
      megas.forEach(li => li.classList.remove('open'));
      if(drawer.classList.contains('open')) setDrawer(false);
    });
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

  /* ---------- 6. LIGHTBOX GALLERY ---------- */
  /* Any element with the class event-gallery-item opens the lightbox.
     data-full is the large image, data-caption is the line under it. */
  var lb = document.getElementById('lightbox');
  var lbImg = document.getElementById('lightbox-img');
  var lbCap = document.getElementById('lightbox-cap');
  var lbClose = document.getElementById('lightbox-close');
  var lbPrev = document.getElementById('lightbox-prev');
  var lbNext = document.getElementById('lightbox-next');
  var galleryItems = document.querySelectorAll('.event-gallery-item');
  var currentIdx = 0;
  var lastTrigger = null;

  if (lb && galleryItems.length) {
    var images = Array.from(galleryItems).map(function(item) {
      return { src: item.getAttribute('data-full'), cap: item.getAttribute('data-caption') || '' };
    });

    function showLb(idx) {
      currentIdx = idx;
      lbImg.src = images[idx].src;
      lbImg.alt = images[idx].cap || '';
      if (lbCap) lbCap.textContent = images[idx].cap;
      // restart the small zoom-in on every change
      lbImg.style.animation = 'none';
      void lbImg.offsetWidth;
      lbImg.style.animation = '';
    }
    function openLb(idx, trigger) {
      lastTrigger = trigger || null;
      showLb(idx);
      lb.classList.add('open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (lbClose) lbClose.focus();
    }
    function closeLb() {
      lb.classList.remove('open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (lastTrigger) lastTrigger.focus();
    }
    function navLb(dir) {
      showLb((currentIdx + dir + images.length) % images.length);
    }

    galleryItems.forEach(function(item, idx) {
      item.addEventListener('click', function() { openLb(idx, item); });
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

  /* ---------- 7. FORMS: A FRESH NONCE BEFORE SENDING ---------- */
  /* A cached page can be older than a form nonce lives (12 to 24 hours), and
     the server then turns the form away as expired. Right before a form goes
     out, a fresh nonce is fetched and put into it. If that ask fails, the form
     is sent as it is. */
  const nonceUrl = window.OAN_FORMS && window.OAN_FORMS.nonceUrl;
  if (nonceUrl && window.fetch) {
    ['oan_entry_nonce', 'oan_message_nonce', 'oan_contact_nonce'].forEach(name => {
      const field = document.getElementById(name);
      const form  = field ? field.closest('form') : null;
      if (!form) return;
      form.addEventListener('submit', e => {
        const state = form.getAttribute('data-nonce');
        if (state === 'fresh') return;   // the nonce is renewed: let it go
        e.preventDefault();
        if (state === 'busy') return;    // already asking for one
        form.setAttribute('data-nonce', 'busy');
        const button = form.querySelector('button[type="submit"], input[type="submit"]');
        if (button) button.disabled = true;
        const go = () => {
          form.setAttribute('data-nonce', 'fresh');
          if (button) button.disabled = false;
          // requestSubmit runs the browser's own checks again. form.submit is the
          // older way and skips them, which is safe here because they just passed.
          if (form.requestSubmit) form.requestSubmit(); else form.submit();
        };
        // The stamp in the address keeps every ask out of the cache.
        const abort = window.AbortController ? new AbortController() : null;
        const timer = abort ? setTimeout(() => abort.abort(), 6000) : 0;
        fetch(nonceUrl + '?action=oan_nonce&_=' + Date.now(), { credentials: 'same-origin', signal: abort ? abort.signal : undefined })
          .then(r => (r.ok ? r.json() : null))
          .then(data => { clearTimeout(timer); if (data && data[name]) field.value = data[name]; go(); })
          .catch(() => { clearTimeout(timer); go(); });
      });
    });
  }
})();
