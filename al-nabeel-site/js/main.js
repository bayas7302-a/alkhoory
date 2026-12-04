/* Al Nabeel Group — interactions & animations (no dependencies) */
(() => {
  'use strict';

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const lerp = (a, b, t) => a + (b - a) * t;

  /* ---------- Preloader → hero intro ---------- */
  const start = () => {
    document.body.classList.remove('is-loading');
    requestAnimationFrame(() => document.body.classList.add('is-ready'));
  };
  const heroImg = $('.hero__image img');
  const minDelay = new Promise(r => setTimeout(r, reduceMotion ? 0 : 900));
  const imgReady = new Promise(r => {
    if (heroImg.complete) r(); else { heroImg.addEventListener('load', r, { once: true }); heroImg.addEventListener('error', r, { once: true }); }
  });
  Promise.all([minDelay, imgReady]).then(start);
  setTimeout(start, 4000); // safety net

  /* ---------- Header: scrolled state, hide on scroll down ---------- */
  const header = $('.header');
  const progress = $('.scroll-progress');
  const toTop = $('.to-top');
  let lastY = window.scrollY;
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 40);
    header.classList.toggle('is-hidden', y > 600 && y > lastY && !document.body.classList.contains('menu-open'));
    lastY = y;
    const max = document.documentElement.scrollHeight - innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? y / max : 0})`;
    toTop.classList.toggle('is-visible', y > innerHeight);
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Nav indicator + scrollspy ---------- */
  const navLinks = $$('.nav__link');
  const indicator = $('.nav__indicator');
  const moveIndicator = (link) => {
    if (!link || !indicator) return;
    const navBox = link.closest('.nav').getBoundingClientRect();
    const b = link.getBoundingClientRect();
    indicator.style.transform = `translateX(${b.left - navBox.left + b.width / 2 - 9}px)`;
  };
  const setActive = (id) => {
    navLinks.forEach(l => l.classList.toggle('is-active', l.getAttribute('href') === `#${id}`));
    moveIndicator($('.nav__link.is-active'));
  };
  navLinks.forEach(l => {
    l.addEventListener('mouseenter', () => moveIndicator(l));
    l.addEventListener('mouseleave', () => moveIndicator($('.nav__link.is-active')));
  });
  addEventListener('resize', () => moveIndicator($('.nav__link.is-active')));
  document.fonts && document.fonts.ready.then(() => moveIndicator($('.nav__link.is-active')));
  moveIndicator($('.nav__link.is-active'));

  const spySections = ['home', 'about', 'laboratory', 'services', 'gallery', 'contact'].map(id => document.getElementById(id));
  const spy = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) setActive(e.target.id); });
  }, { rootMargin: '-45% 0px -50% 0px' });
  spySections.forEach(s => s && spy.observe(s));

  /* ---------- Mobile menu ---------- */
  const burger = $('.burger');
  const menu = $('#mobile-menu');
  const toggleMenu = (open) => {
    document.body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menu.setAttribute('aria-hidden', !open);
  };
  burger.addEventListener('click', () => toggleMenu(!document.body.classList.contains('menu-open')));
  $$('a', menu).forEach(a => a.addEventListener('click', () => toggleMenu(false)));

  /* ---------- Scroll reveal ---------- */
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('is-in'); revealObserver.unobserve(e.target); }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
  $$('.reveal, .img-reveal').forEach(el => revealObserver.observe(el));

  /* ---------- Counter ---------- */
  const counterObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target, end = +el.dataset.count, dur = reduceMotion ? 0 : 1800, t0 = performance.now();
      const tick = (t) => {
        const p = dur ? Math.min((t - t0) / dur, 1) : 1;
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 4)));
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      counterObserver.unobserve(el);
    });
  }, { threshold: 0.6 });
  $$('[data-count]').forEach(el => counterObserver.observe(el));

  /* ---------- Quote: light up words on scroll ---------- */
  const words = $('.words');
  if (words) {
    const wrap = (node) => {
      Array.from(node.childNodes).forEach(n => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(part => {
            if (!part) return;
            if (/^\s+$/.test(part)) frag.appendChild(document.createTextNode(part));
            else { const s = document.createElement('span'); s.className = 'w'; s.textContent = part; frag.appendChild(s); }
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) wrap(n);
      });
    };
    wrap(words);
  }
  const wordEls = $$('.words .w');

  /* ---------- Scroll-linked parallax (images) + quote ---------- */
  const parallaxEls = $$('[data-parallax]');
  const scrollFx = () => {
    const vh = innerHeight;
    parallaxEls.forEach(el => {
      const r = el.parentElement.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      const center = r.top + r.height / 2 - vh / 2;
      el.style.translate = `0 ${(-center * parseFloat(el.dataset.parallax)).toFixed(1)}px`;
    });
    if (wordEls.length) {
      const r = words.getBoundingClientRect();
      const p = Math.min(Math.max((vh * 0.85 - r.top) / (r.height + vh * 0.35), 0), 1);
      const lit = Math.round(p * wordEls.length);
      wordEls.forEach((w, i) => w.classList.toggle('is-lit', i < lit));
    }
  };
  if (!reduceMotion) {
    let ticking = false;
    addEventListener('scroll', () => {
      if (!ticking) { ticking = true; requestAnimationFrame(() => { scrollFx(); ticking = false; }); }
    }, { passive: true });
    scrollFx();
  }

  /* ---------- Hero: mouse parallax ---------- */
  const hero = $('.hero');
  const mouseEls = $$('[data-parallax-mouse]');
  if (finePointer && !reduceMotion) {
    let tx = 0, ty = 0, cx = 0, cy = 0, running = false;
    const loop = () => {
      cx = lerp(cx, tx, 0.07); cy = lerp(cy, ty, 0.07);
      mouseEls.forEach(el => {
        const k = parseFloat(el.dataset.parallaxMouse);
        el.style.transform = `translate3d(${(cx * k).toFixed(2)}px, ${(cy * k).toFixed(2)}px, 0)`;
      });
      if (Math.abs(cx - tx) > 0.001 || Math.abs(cy - ty) > 0.001) requestAnimationFrame(loop); else running = false;
    };
    hero.addEventListener('mousemove', (e) => {
      const r = hero.getBoundingClientRect();
      tx = (e.clientX - r.left) / r.width - 0.5;
      ty = (e.clientY - r.top) / r.height - 0.5;
      if (!running) { running = true; requestAnimationFrame(loop); }
    });
    hero.addEventListener('mouseleave', () => { tx = 0; ty = 0; if (!running) { running = true; requestAnimationFrame(loop); } });
  }

  /* ---------- Hero: sparkle particles ---------- */
  const canvas = $('.hero__sparkles');
  if (canvas && !reduceMotion) {
    const ctx = canvas.getContext('2d');
    let w, h, dpr, parts = [], visible = true;
    const resize = () => {
      dpr = Math.min(devicePixelRatio || 1, 2);
      w = canvas.clientWidth; h = canvas.clientHeight;
      canvas.width = w * dpr; canvas.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const count = Math.round(Math.min(70, w / 20));
      parts = Array.from({ length: count }, () => ({
        x: Math.random() * w, y: Math.random() * h,
        r: Math.random() * 1.4 + 0.3, vy: -(Math.random() * 0.25 + 0.05), vx: (Math.random() - 0.5) * 0.1,
        p: Math.random() * Math.PI * 2, s: Math.random() * 0.02 + 0.008, star: Math.random() < 0.12
      }));
    };
    const draw = () => {
      if (!visible) return;
      ctx.clearRect(0, 0, w, h);
      parts.forEach(pt => {
        pt.x += pt.vx; pt.y += pt.vy; pt.p += pt.s;
        if (pt.y < -10) { pt.y = h + 10; pt.x = Math.random() * w; }
        const a = (Math.sin(pt.p) + 1) / 2 * 0.7 + 0.05;
        ctx.fillStyle = `rgba(222, 205, 140, ${a})`;
        if (pt.star && a > 0.45) {
          const L = pt.r * 4 * a;
          ctx.fillRect(pt.x - L, pt.y - 0.35, L * 2, 0.7);
          ctx.fillRect(pt.x - 0.35, pt.y - L, 0.7, L * 2);
        }
        ctx.beginPath(); ctx.arc(pt.x, pt.y, pt.r, 0, Math.PI * 2); ctx.fill();
      });
      requestAnimationFrame(draw);
    };
    resize();
    addEventListener('resize', resize);
    new IntersectionObserver(([e]) => { const was = visible; visible = e.isIntersecting; if (visible && !was) draw(); }).observe(canvas);
    draw();
  }

  /* ---------- Custom cursor + magnetic buttons ---------- */
  if (finePointer && !reduceMotion) {
    const cursor = $('.cursor'), dot = $('.cursor__dot'), ring = $('.cursor__ring');
    let mx = -100, my = -100, rx = -100, ry = -100;
    addEventListener('mousemove', (e) => { mx = e.clientX; my = e.clientY; dot.style.transform = `translate(${mx}px, ${my}px)`; });
    document.addEventListener('mouseleave', () => cursor.classList.add('is-hidden'));
    document.addEventListener('mouseenter', () => cursor.classList.remove('is-hidden'));
    const ringLoop = () => {
      rx = lerp(rx, mx, 0.18); ry = lerp(ry, my, 0.18);
      ring.style.transform = `translate(${rx}px, ${ry}px)`;
      requestAnimationFrame(ringLoop);
    };
    ringLoop();
    document.addEventListener('mouseover', (e) => {
      cursor.classList.toggle('is-hover', !!e.target.closest('a, button, .slide, input, select, textarea, label'));
    });

    $$('.magnetic').forEach(el => {
      el.addEventListener('mousemove', (e) => {
        const r = el.getBoundingClientRect();
        const x = e.clientX - r.left - r.width / 2, y = e.clientY - r.top - r.height / 2;
        el.style.translate = `${(x * 0.18).toFixed(1)}px ${(y * 0.3).toFixed(1)}px`;
      });
      el.addEventListener('mouseleave', () => { el.style.translate = ''; });
    });

    /* 3D tilt on service cards */
    $$('.tilt').forEach(card => {
      card.addEventListener('transitionend', (e) => {
        if (e.propertyName === 'opacity' && card.classList.contains('is-in')) card.classList.add('tilt-ready');
      });
      card.addEventListener('mousemove', (e) => {
        if (!card.classList.contains('tilt-ready')) return;
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        card.classList.add('is-tilting');
        card.style.transform = `rotateY(${(x * 8).toFixed(2)}deg) rotateX(${(-y * 8).toFixed(2)}deg) translateY(-6px)`;
      });
      card.addEventListener('mouseleave', () => { card.classList.remove('is-tilting'); card.style.transform = ''; });
    });
  }

  /* ---------- Laboratory coverflow carousel ---------- */
  const carousel = $('.carousel');
  if (carousel) {
    const stage = $('.carousel__stage', carousel);
    const slides = $$('.slide', carousel);
    const dotsWrap = $('.carousel__dots', carousel);
    const n = slides.length;
    let active = 2, timer = null;
    // layout per offset from active (from the Figma frame)
    const layout = {
      0: { w: 340, h: 460, x: 0, o: 1, z: 5 },
      1: { w: 240, h: 330, x: 314, o: 0.6, z: 4 },
      2: { w: 200, h: 270, x: 558, o: 0.35, z: 3 },
    };
    const dots = slides.map((_, i) => {
      const b = document.createElement('button');
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-label', `Show stone ${i + 1}`);
      b.addEventListener('click', () => go(i));
      dotsWrap.appendChild(b);
      return b;
    });
    const setScale = () => {
      const avail = stage.clientWidth || innerWidth;
      // narrow screens: keep the featured stone large and let the outer stones bleed off-screen
      const virtualWidth = avail < 760 ? 620 : 1316;
      carousel.style.setProperty('--scale', Math.min(1, avail / virtualWidth).toFixed(3));
    };
    const render = () => {
      slides.forEach((s, i) => {
        let off = ((i - active) % n + n) % n;
        if (off > n / 2) off -= n;
        const L = layout[Math.abs(off)] || { w: 160, h: 220, x: 700, o: 0, z: 1 };
        s.style.setProperty('--w', `${L.w}px`);
        s.style.setProperty('--h', `${L.h}px`);
        s.style.setProperty('--x', `${Math.sign(off) * L.x}px`);
        s.style.setProperty('--o', L.o);
        s.style.setProperty('--z', L.z);
        s.classList.toggle('is-active', off === 0);
        s.setAttribute('aria-hidden', off !== 0);
        s.dataset.off = off;
      });
      dots.forEach((d, i) => d.setAttribute('aria-selected', i === active));
    };
    const go = (i) => { active = (i + n) % n; render(); restart(); };
    const next = () => go(active + 1);
    const prev = () => go(active - 1);
    const restart = () => {
      clearInterval(timer);
      if (!reduceMotion) timer = setInterval(() => { active = (active + 1) % n; render(); }, 5000);
    };

    $('.carousel__btn--next', carousel).addEventListener('click', next);
    $('.carousel__btn--prev', carousel).addEventListener('click', prev);
    slides.forEach((s, i) => s.addEventListener('click', () => { if (+s.dataset.off !== 0 && !dragMoved) go(i); }));
    stage.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') { e.preventDefault(); next(); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); }
    });
    carousel.addEventListener('mouseenter', () => clearInterval(timer));
    carousel.addEventListener('mouseleave', restart);

    // drag / swipe
    let startX = null, dragMoved = false;
    stage.addEventListener('pointerdown', (e) => { startX = e.clientX; dragMoved = false; stage.classList.add('is-dragging'); });
    addEventListener('pointerup', (e) => {
      if (startX === null) return;
      const dx = e.clientX - startX;
      stage.classList.remove('is-dragging');
      if (Math.abs(dx) > 40) { dragMoved = true; dx < 0 ? next() : prev(); setTimeout(() => (dragMoved = false), 50); }
      startX = null;
    });

    // pause when off-screen
    new IntersectionObserver(([e]) => { e.isIntersecting ? restart() : clearInterval(timer); }).observe(carousel);
    addEventListener('resize', setScale);
    setScale();
    render();
  }

  /* ---------- Gallery lightbox ---------- */
  const lightbox = $('.lightbox');
  const tiles = $$('.tile');
  if (lightbox && tiles.length) {
    const img = $('.lightbox__figure img', lightbox);
    const cap = $('.lightbox__figure strong', lightbox);
    let idx = 0, lastFocus = null;
    const show = (i, swap) => {
      idx = (i + tiles.length) % tiles.length;
      const t = tiles[idx], src = $('img', t);
      const apply = () => { img.src = src.currentSrc || src.src; img.alt = src.alt; cap.textContent = $('strong', t).textContent; img.classList.remove('is-swapping'); };
      if (swap) { img.classList.add('is-swapping'); setTimeout(apply, 220); } else apply();
    };
    const open = (i) => {
      lastFocus = document.activeElement;
      show(i);
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.classList.add('lightbox-open');
      $('.lightbox__close', lightbox).focus();
    };
    const close = () => {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('lightbox-open');
      lastFocus && lastFocus.focus();
    };
    tiles.forEach((t, i) => t.addEventListener('click', () => open(i)));
    $('.lightbox__close', lightbox).addEventListener('click', close);
    $('.lightbox__nav--next', lightbox).addEventListener('click', () => show(idx + 1, true));
    $('.lightbox__nav--prev', lightbox).addEventListener('click', () => show(idx - 1, true));
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) close(); });
    addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowRight') show(idx + 1, true);
      if (e.key === 'ArrowLeft') show(idx - 1, true);
    });
  }

  /* ---------- "Enquire now" pre-selects the service ---------- */
  const form = $('.form');
  $$('[data-service]').forEach(a => a.addEventListener('click', () => {
    const sel = form && form.elements.service;
    if (sel) sel.value = a.dataset.service;
  }));

  /* ---------- Contact form validation + success state ---------- */
  if (form) {
    const fields = ['name', 'phone', 'email', 'service'].map(n => form.elements[n]);
    const validate = (el) => {
      const ok = el.checkValidity();
      el.closest('.field').classList.toggle('is-invalid', !ok);
      return ok;
    };
    fields.forEach(el => {
      el.addEventListener('blur', () => el.value && validate(el));
      el.addEventListener('input', () => el.closest('.field').classList.contains('is-invalid') && validate(el));
      el.addEventListener('change', () => validate(el));
    });
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const bad = fields.filter(el => !validate(el));
      if (bad.length) { bad[0].focus(); return; }
      form.classList.add('is-sending');
      // TODO: connect to the site's form handler (e.g. WordPress / Elementor form or an email endpoint).
      setTimeout(() => { form.classList.remove('is-sending'); form.classList.add('is-sent'); form.reset(); }, 900);
    });
  }
})();
