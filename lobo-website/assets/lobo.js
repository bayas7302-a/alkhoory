/* LOBO TAILORS — site behaviour (shared by every page). No dependencies. */
(function () {
  if (window.__lobo) return; window.__lobo = 1;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  function ready(fn) { document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

  ready(function () {
    var editor = document.body.classList.contains('elementor-editor-active');

    /* ---------- header: scrolled state, mega menu, full-screen menu, active links ---------- */
    var hd = $('.lb-hd'), docEl = document.documentElement;
    if (hd) {
      var onScroll = function () { hd.classList.toggle('is-scrolled', window.scrollY > 60); };
      onScroll(); window.addEventListener('scroll', onScroll, { passive: true });

      // active link (header, overlay, footer)
      var here = location.pathname.replace(/\/+$/, '');
      $$('.lb-hd__nav a, .lb-ov__nav a, .lb-ft__nav a').forEach(function (a) {
        if (a.pathname.replace(/\/+$/, '') === here && !a.hash) a.classList.add('is-active');
      });

      // full-screen menu
      var burger = $('.lb-hd__burger', hd), ov = $('#lb-ov');
      var setMenu = function (open) {
        docEl.classList.toggle('lb-menu-open', open);
        if (burger) { burger.setAttribute('aria-expanded', open ? 'true' : 'false'); burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu'); }
        if (ov) ov.setAttribute('aria-hidden', open ? 'false' : 'true');
      };
      if (burger) burger.addEventListener('click', function () { setMenu(!docEl.classList.contains('lb-menu-open')); });
      if (ov) $$('a', ov).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setMenu(false); hd.classList.remove('mega-open'); } });

      // services mega menu: attach to the header link that points at /services/
      var mega = $('#lb-mega'), svcLink = $$('.lb-hd__nav a').filter(function (a) { return /\/services\/?$/.test(a.pathname) && !a.hash; })[0];
      if (mega && svcLink && window.matchMedia('(hover: hover)').matches) {
        svcLink.classList.add('lb-has-mega');
        svcLink.setAttribute('aria-haspopup', 'true'); svcLink.setAttribute('aria-controls', 'lb-mega');
        var caret = document.createElement('span'); caret.className = 'lb-caret'; caret.setAttribute('aria-hidden', 'true'); svcLink.appendChild(caret);
        var t; var open = function () { clearTimeout(t); hd.classList.add('mega-open'); mega.setAttribute('aria-hidden', 'false'); svcLink.setAttribute('aria-expanded', 'true'); };
        var close = function () { t = setTimeout(function () { hd.classList.remove('mega-open'); mega.setAttribute('aria-hidden', 'true'); svcLink.setAttribute('aria-expanded', 'false'); }, 160); };
        svcLink.addEventListener('mouseenter', open); svcLink.addEventListener('focus', open);
        svcLink.addEventListener('mouseleave', close); mega.addEventListener('mouseenter', open); mega.addEventListener('mouseleave', close);
        mega.addEventListener('focusout', function (e) { if (!mega.contains(e.relatedTarget)) close(); });
        $$('.lb-hd__nav a').forEach(function (a) { if (a !== svcLink) a.addEventListener('mouseenter', function () { clearTimeout(t); hd.classList.remove('mega-open'); }); });
        var imgs = $$('.lb-mega__media img', mega), cnt = $('.lb-mega__count b', mega), items = $$('.lb-mega__list a', mega);
        items.forEach(function (a) {
          var show = function () {
            var i = +a.getAttribute('data-i');
            imgs.forEach(function (im, k) { im.classList.toggle('is-on', k === i); });
            items.forEach(function (x) { x.classList.toggle('is-on', x === a); });
            if (cnt) cnt.textContent = ('0' + (i + 1)).slice(-2);
          };
          a.addEventListener('mouseenter', show); a.addEventListener('focus', show);
        });
      }
    }

    /* ---------- links to the enquiry form: scroll on the same page when the form is here ---------- */
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[href*="#enquiry"]'); if (!a) return;
      var target = document.getElementById('enquiry'); if (!target) return;
      e.preventDefault();
      document.documentElement.classList.remove('lb-menu-open');
      var y = target.getBoundingClientRect().top + window.scrollY - (hd ? hd.querySelector('.lb-hd__bar').offsetHeight : 0) - 10;
      window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
      setTimeout(function () { var f = target.querySelector('input,textarea'); if (f) f.focus({ preventScroll: true }); }, 900);
    });

    /* ---------- language switcher (GTranslate plugin): English + Arabic, Cairo font for Arabic ---------- */
    (function () {
      var home = (document.querySelector('.lb-hd__logo') || {}).href; if (!home || editor) return;
      var spots = [$('.lb-hd__util'), $('.lb-ov__side')].filter(Boolean); if (!spots.length) return;
      spots.forEach(function (s, k) {
        var w = document.createElement('div'); w.className = 'gtranslate_wrapper lb-lang notranslate'; w.setAttribute('aria-label', 'Language');
        if (k === 0) s.insertBefore(w, s.firstChild); else { var lbl = document.createElement('p'); lbl.className = 'lb-ov__label'; lbl.textContent = 'Language'; s.appendChild(lbl); s.appendChild(w); }
      });
      var cairo = function () {
        if (document.getElementById('lb-cairo')) return;
        var l = document.createElement('link'); l.id = 'lb-cairo'; l.rel = 'stylesheet';
        l.href = 'https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap'; document.head.appendChild(l);
      };
      // The Arabic layout follows GTranslate's own signal: it adds "translated-rtl" to <html> only once
      // a translation is actually applied, and removes it when the page returns to English.
      var apply = function () {
        var ar = docEl.classList.contains('translated-rtl');
        if (ar) cairo();
        if (docEl.classList.contains('lb-ar') !== ar) docEl.classList.toggle('lb-ar', ar);
        $$('.lb-lang a[data-gt-lang]').forEach(function (x) { x.classList.toggle('gt-current-lang', (x.getAttribute('data-gt-lang') === 'ar') === ar); });
      };
      var stored = function () { try { var s = JSON.parse(localStorage.getItem('__GT_TRANSLATE_LANGS')); return s && s.tgtLang; } catch (e) { return null; } };
      if (stored() === 'ar') cairo();   // preload the font while the translation starts
      document.addEventListener('click', function (e) { var a = e.target.closest && e.target.closest('.lb-lang a[data-gt-lang="ar"]'); if (a) cairo(); }, true);
      new MutationObserver(apply).observe(docEl, { attributes: true, attributeFilter: ['class'] });
      setTimeout(apply, 1500); setTimeout(apply, 8000);
      window.gtranslateSettings = { default_language: 'en', languages: ['en', 'ar'], native_language_names: true, wrapper_selector: '.gtranslate_wrapper', detect_browser_language: false };
      var s = document.createElement('script'); s.src = home.replace(/\/?$/, '/') + 'wp-content/plugins/gtranslate/js/ln.js'; s.defer = true; document.body.appendChild(s);
    })();

    /* ---------- back to top ---------- */
    var top = $('.lb-top');
    if (top) {
      window.addEventListener('scroll', function () { top.classList.toggle('is-on', window.scrollY > 700); }, { passive: true });
      top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    }

    /* ---------- marquees: duplicate the track content for a seamless loop ---------- */
    $$('.lb-site .lb-track').forEach(function (t) {
      if (t.dataset.dup) return; t.dataset.dup = 1;
      // marquee items start off-screen sideways, so lazy-loading would make them pop in late
      t.querySelectorAll('img').forEach(function (im) { im.loading = 'eager'; });
      var kids = Array.prototype.slice.call(t.children);
      var w = 0; kids.forEach(function (k) { w += k.getBoundingClientRect().width; });
      var reps = Math.max(1, Math.ceil((window.innerWidth * 1.2) / Math.max(w, 1)));
      for (var r = 0; r < reps; r++) kids.forEach(function (k) { var c = k.cloneNode(true); c.setAttribute('aria-hidden', 'true'); t.appendChild(c); });
      // keep a constant speed whatever the number of items
      var total = t.scrollWidth / 2; t.style.setProperty('--lb-marq', Math.max(25, total / 55) + 's');
    });

    /* ---------- scroll reveal ---------- */
    var rv = $$('.lb-site .lb-rv, .lb-site .lb-rv-l, .lb-site .lb-rv-r, .lb-site .lb-img, .lb-site .lb-stitch, .lb-site .lb-steps, .lb-site .lb-title-rule, .lb-site .lb-eyebrow');
    // stagger children of groups
    $$('.lb-site [data-stagger], .lb-site .lb-cards, .lb-site .lb-svc-grid, .lb-site .lb-stat-grid, .lb-site .lb-band-grid, .lb-site .lb-steps, .lb-site .lb-mvv, .lb-site .lb-values, .lb-site .lb-mosaic').forEach(function (g) {
      Array.prototype.slice.call(g.children).forEach(function (c, i) {
        var step = g.classList.contains('lb-mosaic') ? 0.22 : 0.09;
        c.style.setProperty('--d', (i * step).toFixed(2) + 's');
        c.querySelectorAll('.lb-img').forEach(function (im) { im.style.setProperty('--d', (i * step).toFixed(2) + 's'); });
      });
    });
    if ('IntersectionObserver' in window && !reduce && !editor) {
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
      rv.forEach(function (el) { io.observe(el); });
    } else rv.forEach(function (el) { el.classList.add('is-in'); });

    /* ---------- counters (text like "1978", "40+", "100+") ---------- */
    var counters = $$('.lb-site .lb-count .elementor-heading-title');
    function runCount(el) {
      var raw = el.textContent.trim(), m = raw.match(/^([^\d]*)([\d,]+)(.*)$/);
      if (!m) return; var end = parseInt(m[2].replace(/,/g, ''), 10), start = end > 1000 && end < 2100 ? end - 60 : 0;
      var t0 = null, dur = 2000, comma = m[2].indexOf(',') > -1;
      function f(t) { if (!t0) t0 = t; var p = Math.min(1, (t - t0) / dur), v = Math.round(start + (end - start) * (1 - Math.pow(1 - p, 3)));
        el.textContent = m[1] + (comma ? v.toLocaleString('en-US') : v) + m[3]; if (p < 1) requestAnimationFrame(f); }
      requestAnimationFrame(f);
    }
    if ('IntersectionObserver' in window && !reduce && !editor) {
      var co = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { runCount(e.target); co.unobserve(e.target); } }); }, { threshold: 0.6 });
      counters.forEach(function (c) { co.observe(c); });
    }

    /* ---------- parallax (eased, and never moves an image further than its own overflow) ---------- */
    var px = $$('.lb-site .lb-parallax img, .lb-site .lb-parallax-s img').map(function (im) {
      return { im: im, box: im.closest('.lb-cta, .lb-banner, .e-con') || im.parentElement, cur: 0, tgt: 0 };
    });
    if (px.length && !reduce && !editor) {
      var running = false;
      var measure = function () {
        var vh = window.innerHeight;
        px.forEach(function (o) {
          var r = o.box.getBoundingClientRect();
          var room = Math.max(0, (o.im.offsetHeight - o.box.offsetHeight) / 2) - 2;
          var p = (r.top + r.height / 2 - vh / 2) / (vh / 2 + r.height / 2);
          p = Math.max(-1, Math.min(1, p));
          o.tgt = -p * room;
        });
      };
      var frame = function () {
        var moving = false;
        px.forEach(function (o) {
          var d = o.tgt - o.cur;
          if (Math.abs(d) > 0.1) { o.cur += d * 0.09; moving = true; } else o.cur = o.tgt;
          o.im.style.transform = 'translate3d(0,' + o.cur.toFixed(2) + 'px,0)';
        });
        if (moving) requestAnimationFrame(frame); else running = false;
      };
      var kick = function () { measure(); if (!running) { running = true; requestAnimationFrame(frame); } };
      window.addEventListener('scroll', kick, { passive: true });
      window.addEventListener('resize', kick);
      measure(); px.forEach(function (o) { o.cur = o.tgt; }); kick();
    }

    /* ---------- hero slider ---------- */
    $$('.lb-site .lb-hero').forEach(function (hero) {
      var slides = $$('.lb-slide', hero); if (!slides.length) return;
      var ms = parseInt(hero.getAttribute('data-ms') || 7000, 10), i = 0, timer;
      hero.style.setProperty('--lb-slide-ms', ms + 'ms');
      var ui = document.createElement('div'); ui.className = 'lb-hero-ui';
      var arrow = function (d) { return '<svg viewBox="0 0 24 24"><path d="' + (d ? 'M4 12h16M14 6l6 6-6 6' : 'M20 12H4M10 6l-6 6 6 6') + '"/></svg>'; };
      ui.innerHTML = '<button class="lb-hero-arrow prev" aria-label="Previous slide">' + arrow(0) + '</button><button class="lb-hero-arrow next" aria-label="Next slide">' + arrow(1) +
        '</button><div class="lb-hero-dots">' + slides.map(function (_, k) { return '<button aria-label="Slide ' + (k + 1) + '"><i></i></button>'; }).join('') +
        '<span class="lb-hero-count"></span></div><div class="lb-hero-scroll"></div>';
      hero.appendChild(ui);
      var dots = $$('.lb-hero-dots button', ui), count = $('.lb-hero-count', ui);
      function go(n) {
        slides[i].classList.remove('is-active'); dots[i].classList.remove('is-active');
        i = (n + slides.length) % slides.length;
        slides[i].classList.add('is-active'); void dots[i].offsetWidth; dots[i].classList.add('is-active');
        count.textContent = ('0' + (i + 1)).slice(-2) + ' / ' + ('0' + slides.length).slice(-2);
        clearTimeout(timer); if (!editor) timer = setTimeout(function () { go(i + 1); }, ms);
      }
      $('.prev', ui).addEventListener('click', function () { go(i - 1); });
      $('.next', ui).addEventListener('click', function () { go(i + 1); });
      dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); }); });
      var sx = null; hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
      hero.addEventListener('touchend', function (e) { if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(i + (dx < 0 ? 1 : -1)); sx = null; });
      go(0);
    });

    /* ---------- contact page: switch the map between showrooms ---------- */
    var cmap = document.getElementById('lb-cmap');
    if (cmap) {
      var shops = $$('.lb-shop');
      shops.forEach(function (s) {
        var b = s.querySelector('.lb-shop__map');
        if (b) b.addEventListener('click', function () {
          shops.forEach(function (x) { x.classList.toggle('is-on', x === s); });
          cmap.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(s.getAttribute('data-map')) + '&z=15&output=embed';
        });
      });
    }

    /* ---------- process stepper ---------- */
    $$('.lb-pr').forEach(function (pr) {
      var dots = $$('.lb-pr__dot', pr), panels = $$('.lb-pr__panel', pr), pics = $$('.lb-pr__media img', pr);
      var line = $('.lb-pr__line', pr), bar = $('.lb-pr__bar i', pr), rail = $('.lb-pr__rail', pr);
      var ms = parseInt(pr.getAttribute('data-ms') || 6000, 10), i = 0, timer = null, visible = false, hover = false;
      pr.style.setProperty('--ms', ms + 'ms');
      pics.forEach(function (im) { im.loading = 'eager'; });
      function restartBar() { pr.classList.remove('is-playing'); void bar.offsetWidth; if (visible && !reduce && !editor) pr.classList.add('is-playing'); }
      function schedule() { clearTimeout(timer); if (visible && !hover && !reduce && !editor) timer = setTimeout(function () { go(i + 1); }, ms); }
      function go(n, user) {
        i = (n + dots.length) % dots.length;
        dots.forEach(function (d, k) { d.classList.toggle('is-on', k === i); d.classList.toggle('is-done', k < i); d.setAttribute('aria-selected', k === i ? 'true' : 'false'); d.tabIndex = k === i ? 0 : -1; });
        panels.forEach(function (p, k) { p.classList.toggle('is-on', k === i); });
        pics.forEach(function (p, k) { p.classList.toggle('is-on', k === i); });
        if (line) line.style.setProperty('--p', dots.length > 1 ? i / (dots.length - 1) : 0);
        if (rail && rail.scrollWidth > rail.clientWidth) rail.scrollTo({ left: dots[i].offsetLeft - rail.clientWidth / 2 + dots[i].offsetWidth / 2, behavior: 'smooth' });
        if (user) dots[i].focus({ preventScroll: true });
        restartBar(); schedule();
      }
      dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); }); });
      rail.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') { e.preventDefault(); go(i + 1, true); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); go(i - 1, true); }
      });
      $('.lb-pr__prev', pr).addEventListener('click', function () { go(i - 1); });
      $('.lb-pr__next', pr).addEventListener('click', function () { go(i + 1); });
      var stage = $('.lb-pr__stage', pr);
      stage.addEventListener('mouseenter', function () { hover = true; clearTimeout(timer); pr.classList.add('is-paused'); });
      stage.addEventListener('mouseleave', function () { hover = false; pr.classList.remove('is-paused'); go(i); });
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (es) { es.forEach(function (e) { visible = e.isIntersecting; if (visible) go(i); else { clearTimeout(timer); pr.classList.remove('is-playing'); } }); }, { threshold: 0.35 }).observe(pr);
      }
      go(0);
    });

    /* ---------- services index: hover/tap preview + category tabs ---------- */
    var svx = $('.lb-site .lb-svx');
    if (svx) {
      var rows = $$('.lb-svx-row', svx), pics = $$('.lb-svx-pic', svx);
      var cur = $('.lb-svx-cur', svx), name = $('.lb-svx-name', svx);
      var activate = function (row) {
        var i = rows.indexOf(row);
        rows.forEach(function (r) { r.classList.toggle('is-on', r === row); });
        pics.forEach(function (pc, k) { pc.classList.toggle('is-on', k === i); });
        if (cur) cur.textContent = ('0' + (i + 1)).slice(-2);
        var t = row.querySelector('.lb-svx-title .elementor-heading-title'); if (name && t) name.textContent = t.textContent;
      };
      rows.forEach(function (r) { r.addEventListener('mouseenter', function () { activate(r); }); r.addEventListener('click', function () { activate(r); }); });
      if (rows[0]) activate(rows[0]);
      if (location.hash) { var target = rows.filter(function (r) { return '#' + r.id === location.hash; })[0]; if (target) activate(target); }
      var tabs = $('.lb-tabs');
      if (tabs) tabs.addEventListener('click', function (e) {
        var b = e.target.closest('button'); if (!b) return;
        $$('button', tabs).forEach(function (x) { x.classList.toggle('is-on', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
        var f = b.getAttribute('data-f'), first = null, n = 0;
        rows.forEach(function (r) {
          var show = f === 'all' || r.classList.contains('lb-cat-' + f);
          r.classList.toggle('is-hidden', !show); r.classList.remove('is-pop');
          if (show) { if (!first) first = r; r.style.animationDelay = (n++ * 0.06) + 's'; void r.offsetWidth; r.classList.add('is-pop'); }
        });
        if (first) activate(first);
      });
    }

    /* ---------- enquiry forms (no Elementor Pro): open the visitor's mail app with the message ---------- */
    $$('form.lb-form').forEach(function (f) {
      f.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!f.reportValidity()) return;
        var v = function (n) { var el = f.querySelector('[name="' + n + '"]'); return el ? el.value.trim() : ''; };
        var to = f.getAttribute('data-to') || 'info@lobotailor.ae';
        var subject = 'Website enquiry from ' + v('name');
        var body = 'Name: ' + v('name') + '\nEmail: ' + v('email') + '\nPhone: ' + v('phone') + (v('company') ? '\nCompany: ' + v('company') : '') + '\n\n' + v('query');
        window.location.href = 'mailto:' + to + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
        f.classList.add('is-sent');
      });
    });
  });
})();
