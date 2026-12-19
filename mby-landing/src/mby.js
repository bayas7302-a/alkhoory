/* MBY Scaffolding – page interactions (vanilla JS, no dependencies) */
(function () {
  if (window.__mbyInit) return; window.__mbyInit = true;
  var d = document, reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, c) { return (c || d).querySelector(s); }
  function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }

  function init() {
    var hero = $('.mby-hero');
    if (!hero) return;
    requestAnimationFrame(function () { hero.classList.add('is-in'); });

    /* ---- reveal on scroll (stagger siblings) ---- */
    var revealSel = '.mby-up,.mby-slide-l,.mby-about__h,.mby-stairs';
    if ('IntersectionObserver' in window && !reduce) {
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) {
          if (!e.isIntersecting) return;
          var el = e.target, sib = el.parentNode ? $$(':scope > .mby-up', el.parentNode) : [];
          var i = sib.indexOf(el);
          el.style.transitionDelay = (i > 0 ? Math.min(i, 6) * 0.09 : 0) + 's';
          el.classList.add('is-in');
          io.unobserve(el);
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
      $$(revealSel).forEach(function (el) { io.observe(el); });
      // headline words
      $$('.mby-about__h .mby-w').forEach(function (w, i) { w.style.transitionDelay = (i * 0.07) + 's'; });
    } else {
      d.documentElement.classList.add('mby-no-js');
      $$(revealSel).forEach(function (el) { el.classList.add('is-in'); });
    }
    // clear stagger delay after reveal so hover transitions stay snappy
    d.addEventListener('transitionend', function (e) { if (e.target.classList && e.target.classList.contains('is-in')) e.target.style.transitionDelay = ''; });

    /* ---- count-up ---- */
    function countUp(el) {
      var to = +el.getAttribute('data-count'), suf = el.getAttribute('data-suffix') || '', t0 = null;
      if (reduce) return;
      function step(t) { if (!t0) t0 = t; var p = Math.min((t - t0) / 1400, 1), v = Math.round(to * (1 - Math.pow(1 - p, 3))); el.textContent = v + suf; if (p < 1) requestAnimationFrame(step); }
      el.textContent = '0' + suf; requestAnimationFrame(step);
    }
    if ('IntersectionObserver' in window) {
      var co = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { countUp(e.target); co.unobserve(e.target); } }); }, { threshold: 0.6 });
      $$('[data-count]').forEach(function (el) { co.observe(el); });
    }

    /* ---- nav: sticky glass, sliding active pill, scrollspy, burger ---- */
    var nav = $('#mbyNav'), navTop = nav ? parseFloat(getComputedStyle(nav).top) || 58 : 58, links = $$('.mby-nav__links a'), pill = $('.mby-nav__pill'), bar = $('.mby-progress');
    function movePill(a) { if (!pill || !a) return; pill.style.left = a.offsetLeft + 'px'; pill.style.width = a.offsetWidth + 'px'; }
    function setActive(id) { links.forEach(function (a) { var on = a.getAttribute('href') === '#' + id; a.classList.toggle('is-active', on); if (on) movePill(a); }); }
    setActive('home');
    var sections = links.map(function (a) { return d.getElementById(a.getAttribute('href').slice(1)); }).filter(Boolean);
    function onScroll() {
      var y = window.scrollY || window.pageYOffset;
      if (nav) {
        var lift = Math.max(0, Math.min(y, navTop - 14));
        nav.style.transform = 'translate3d(-50%,' + (-lift) + 'px,0)';
        nav.classList.toggle('is-stuck', y > navTop - 14);
      }
      if (bar) { var h = d.documentElement.scrollHeight - window.innerHeight; bar.style.transform = 'scaleX(' + (h > 0 ? y / h : 0) + ')'; }
      var cur = 'home';
      sections.forEach(function (s) { if (s.getBoundingClientRect().top < window.innerHeight * 0.35) cur = s.id; });
      setActive(cur);
      parallax();
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function () { navTop = nav ? parseFloat(getComputedStyle(nav).top) || 58 : 58; movePill($('.mby-nav__links a.is-active')); onScroll(); });
    var burger = $('.mby-nav__burger');
    if (burger) burger.addEventListener('click', function () { var o = nav.classList.toggle('is-open'); burger.setAttribute('aria-expanded', o); });
    links.forEach(function (a) { a.addEventListener('click', function () { nav.classList.remove('is-open'); }); });

    /* ---- parallax on bento photos ---- */
    var par = $$('.mby-par');
    function parallax() {
      if (reduce) return;
      par.forEach(function (img) {
        var r = img.parentNode.getBoundingClientRect(), vh = window.innerHeight;
        if (r.bottom < 0 || r.top > vh) return;
        var p = (r.top + r.height / 2 - vh / 2) / (vh / 2 + r.height / 2);
        img.style.transform = 'translateY(' + (-p * 30).toFixed(1) + 'px)';
      });
    }

    /* ---- services: one row is open; hovering (desktop) or tapping a row opens it.
       While a row is animating, further hovers wait, so rows never chain-open as the layout moves. ---- */
    var rows = $$('.mby-srow'), lockUntil = 0, lockT;
    function openRow(r) {
      if (r.classList.contains('is-open')) return;
      rows.forEach(function (x) {
        var on = x === r; x.classList.toggle('is-open', on);
        var b = $('.mby-srow__sum', x); if (b) b.setAttribute('aria-expanded', on ? 'true' : 'false');
      });
      lockUntil = Date.now() + 900;
      clearTimeout(lockT);
      lockT = setTimeout(function () { var h = rows.filter(function (x) { return x.matches(':hover'); })[0]; if (h && canHover()) openRow(h); }, 920);
    }
    function canHover() { return window.matchMedia('(hover:hover) and (min-width:1025px)').matches; }
    rows.forEach(function (r) {
      var t;
      r.addEventListener('mouseenter', function () {
        if (!canHover()) return; clearTimeout(t);
        t = setTimeout(function () { if (Date.now() >= lockUntil) openRow(r); }, 180);
      });
      r.addEventListener('mouseleave', function () { clearTimeout(t); });
      var b = $('.mby-srow__sum', r); if (b) b.addEventListener('click', function () { openRow(r); });
    });

    /* ---- systems: meters fill when visible ---- */
    if ('IntersectionObserver' in window) {
      var mo = new IntersectionObserver(function (es) {
        es.forEach(function (e) {
          if (!e.isIntersecting) return;
          $$('.mby-meter', e.target).forEach(function (m, mi) {
            var v = +m.getAttribute('data-v');
            $$('i', m).forEach(function (seg, i) { if (i < v) setTimeout(function () { seg.classList.add('on'); }, reduce ? 0 : 300 + mi * 120 + i * 90); });
          });
          mo.unobserve(e.target);
        });
      }, { threshold: 0.4 });
      $$('.mby-meters').forEach(function (m) { mo.observe(m); });
    } else $$('.mby-meter').forEach(function (m) { $$('i', m).forEach(function (s, i) { if (i < +m.getAttribute('data-v')) s.classList.add('on'); }); });

    /* ---- systems: one card is highlighted (navy); hover moves it ---- */
    var sys = $$('.mby-sys');
    if (sys[0]) sys[0].classList.add('is-hot');
    sys.forEach(function (c) { c.addEventListener('mouseenter', function () { sys.forEach(function (x) { x.classList.toggle('is-hot', x === c); }); }); });

    /* ---- process: hovering a step makes it the highlighted one ---- */
    var steps = $$('.mby-step');
    steps.forEach(function (s) { s.addEventListener('mouseenter', function () { steps.forEach(function (x) { x.classList.toggle('is-active', x === s); }); }); });

    /* ---- projects carousel: drag, arrows, filters, progress, active card ---- */
    var track = $('.mby-track');
    if (track) {
      var cards = $$('.mby-prj', track), fill = $('.mby-prog span i'), cur = $('.mby-prog .cur'), tot = $('.mby-prog .tot');
      var vis = function () { return cards.filter(function (c) { return !c.classList.contains('is-hide'); }); };
      var pad = function (n) { return (n < 10 ? '0' : '') + n; };
      function activate(c) { cards.forEach(function (x) { x.classList.toggle('is-active', x === c); }); }
      function update() {
        var v = vis(), max = track.scrollWidth - track.clientWidth, p = max > 0 ? track.scrollLeft / max : 0;
        var idx = Math.round(p * (v.length - 1));
        if (cur) cur.textContent = pad(idx + 1); if (tot) tot.textContent = pad(v.length);
        if (fill) { fill.style.width = (100 / Math.max(v.length, 1)) + '%'; fill.style.transform = 'translateX(' + (idx * 100) + '%)'; }
      }
      track.addEventListener('scroll', update, { passive: true });
      cards.forEach(function (c) { c.addEventListener('mouseenter', function () { activate(c); }); });
      $$('.mby-arw').forEach(function (b) {
        b.addEventListener('click', function () {
          var v = vis(), a = v.indexOf($('.mby-prj.is-active', track)), n = Math.max(0, Math.min(v.length - 1, a + (+b.getAttribute('data-dir'))));
          activate(v[n]); track.scrollTo({ left: v[n].offsetLeft - track.firstElementChild.offsetLeft, behavior: 'smooth' });
        });
      });
      $$('.mby-filters button').forEach(function (b) {
        b.addEventListener('click', function () {
          var f = b.getAttribute('data-f');
          $$('.mby-filters button').forEach(function (x) { x.classList.toggle('is-on', x === b); });
          var bar = b.parentNode; if (bar.scrollWidth > bar.clientWidth) bar.scrollLeft += b.getBoundingClientRect().left - bar.getBoundingClientRect().left - (bar.clientWidth - b.offsetWidth) / 2;
          cards.forEach(function (c) { c.classList.toggle('is-hide', f !== 'all' && c.getAttribute('data-cat') !== f); });
          var v = vis(); if (v[0]) activate(v[0]); track.scrollLeft = 0; update();
        });
      });
      // mouse drag
      var down = false, sx = 0, sl = 0, moved = false;
      track.addEventListener('mousedown', function (e) { down = true; moved = false; sx = e.pageX; sl = track.scrollLeft; track.classList.add('is-drag'); });
      window.addEventListener('mouseup', function () { down = false; track.classList.remove('is-drag'); });
      track.addEventListener('mousemove', function (e) { if (!down) return; var dx = e.pageX - sx; if (Math.abs(dx) > 4) moved = true; track.scrollLeft = sl - dx; });
      track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
      track.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { e.preventDefault(); $('.mby-arw[data-dir="' + (e.key === 'ArrowRight' ? 1 : -1) + '"]').click(); } });
      update();
    }

    /* ---- magnetic buttons (desktop) ---- */
    if (window.matchMedia('(hover:hover) and (pointer:fine)').matches && !reduce) {
      $$('.mby-mag, .mby-hero__ctas .mby-btn').forEach(function (b) {
        b.addEventListener('mousemove', function (e) { var r = b.getBoundingClientRect(); b.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) / r.width * 12).toFixed(1) + 'px,' + ((e.clientY - r.top - r.height / 2) / r.height * 12).toFixed(1) + 'px)'; });
        b.addEventListener('mouseleave', function () { b.style.transform = ''; });
      });
    }

    /* ---- enquiry form: move the Contact Form 7 form (Elementor shortcode widget) into the quote card ---- */
    var slot = $('#mbyFormSlot'), cf = $('.mby-cf7-src .wpcf7');
    if (slot && cf) {
      slot.innerHTML = '';
      slot.appendChild(cf);
      var src = cf && $('.mby-cf7-src'); if (src) src.style.display = 'none';
    }
    // "Enquire" links preselect the service in the form
    $$('[data-svc]').forEach(function (a) {
      a.addEventListener('click', function () {
        var sel = $('#quote select'); if (!sel) return;
        var v = a.getAttribute('data-svc');
        for (var i = 0; i < sel.options.length; i++) if (sel.options[i].value === v || sel.options[i].text === v) { sel.selectedIndex = i; sel.dispatchEvent(new Event('change', { bubbles: true })); break; }
      });
    });

    onScroll();
  }
  if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', init); else init();
})();
