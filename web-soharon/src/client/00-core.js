/* ==========================================================================
   Soharon LP – core. Shared behaviour used by every section.
   Public API (window.LP):
     LP.gsap, LP.reduced, LP.fine (mouse), LP.touch
     LP.ready(fn)                 run fn after core init (sections use this)
     LP.q(sel, root) / LP.qa(sel, root)
     LP.countUp(el, opts)         count a [data-count] el (or any el with text like "70K+")
     LP.initCounters(root)        observe counters inside root (40% visible, once)
     LP.initKnobs(root)           start knob rotation + hover speed-up inside root
     LP.splitLabels(root)         split [data-split] text into .ch letter spans
     LP.reveal(root)              data-reveal / data-reveal-stagger / data-mask
     LP.initAccents(root)
     LP.knobSpeed(knobEl, scale)  e.g. 3.3 while loading, 1 to reset
     LP.track(event, data)        dataLayer.push
   Events: document 'lp:active' {detail:{id}} when the section in view changes.
   ========================================================================== */
(function (w, d) {
	'use strict';
	var gsap = w.gsap;
	var LP = w.LP = w.LP || {};
	var mm = w.matchMedia ? w.matchMedia.bind(w) : function () { return { matches: false }; };
	LP.gsap = gsap;
	LP.reduced = mm('(prefers-reduced-motion: reduce)').matches;
	LP.fine = mm('(hover: hover) and (pointer: fine)').matches;
	// fail-safe: no animation library (e.g. a cache served an old file) → show everything, no animations
	if (!gsap) { d.documentElement.classList.remove('lp-js'); LP.reduced = true; }
	LP.touch = !LP.fine;
	LP.cfg = w.LP_CFG || {};
	// numbers show their final value straight away (owner asked to drop the count-up); set false to bring it back
	LP.noCount = true;
	LP.q = function (s, r) { return (r || d).querySelector(s); };
	LP.qa = function (s, r) { return Array.prototype.slice.call((r || d).querySelectorAll(s)); };

	var queue = [];
	LP.ready = function (fn) { if (LP.booted) { try { fn(); } catch (e) { console.error(e); } } else { queue.push(fn); } };

	if (gsap) {
		if (w.ScrollTrigger) gsap.registerPlugin(w.ScrollTrigger);
		if (w.Flip) gsap.registerPlugin(w.Flip);
		gsap.defaults({ ease: 'power3.out' });
	}

	/* ---------- helpers ---------- */
	function io(els, cb, opts) {
		if (!('IntersectionObserver' in w)) { els.forEach(function (el) { cb(el); }); return; }
		var o = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { o.unobserve(e.target); cb(e.target); }
			});
		}, opts || { threshold: 0.2 });
		els.forEach(function (el) { o.observe(el); });
		return o;
	}
	LP.io = io;

	LP.track = function (event, data) {
		w.dataLayer = w.dataLayer || [];
		var o = { event: event };
		for (var k in data) { if (Object.prototype.hasOwnProperty.call(data, k)) o[k] = data[k]; }
		w.dataLayer.push(o);
	};

	/* ---------- click tracking: every [data-track] element →
	   dataLayer { event: 'whatsapp_click' | 'call_click' | 'email_click' | 'claim_offer_click',
	               click_location, click_id } (capture phase, so it runs before any scroll / menu handler) */
	var TRACK_EVENTS = { whatsapp: 'whatsapp_click', phone: 'phone_click', email: 'email_click', proposal: 'proposal_click', portfolio: 'portfolio_visit' };
	d.addEventListener('click', function (e) {
		var el = e.target.closest && e.target.closest('[data-track]');
		if (!el) return;
		var type = el.getAttribute('data-track');
		var ev = { click_location: el.getAttribute('data-track-loc') || '', click_id: el.id || '' };
		if (el.getAttribute('data-domain')) ev.site_domain = el.getAttribute('data-domain');
		LP.track(TRACK_EVENTS[type] || type + '_click', ev);
	}, true);

	/* ---------- letter split for knob-button labels ---------- */
	LP.splitLabels = function (root) {
		LP.qa('[data-split]', root).forEach(function (el) {
			if (el.dataset.splitDone) return;
			var t = el.textContent;
			el.setAttribute('aria-label', t);
			el.textContent = '';
			Array.prototype.forEach.call(t, function (c, i) {
				var s = d.createElement('span');
				s.className = 'ch';
				s.style.setProperty('--i', i);
				s.setAttribute('aria-hidden', 'true');
				s.textContent = c;
				el.appendChild(s);
			});
			el.dataset.splitDone = '1';
		});
	};

	/* ---------- knobs ---------- */
	LP.knobSpeed = function (knob, scale, dur) {
		var t = knob && knob._spin;
		if (t && gsap) gsap.to(t, { timeScale: scale, duration: dur == null ? 0.4 : dur, ease: 'power2.out', overwrite: true });
	};
	LP.initKnobs = function (root) {
		if (!gsap || LP.reduced) return;
		d.documentElement.classList.add('lp-knob-js');
		/* Speed: a ring only spins while its knob is on screen (same look, no work off screen),
		   and its tween is created the first time it shows up instead of at load. */
		function spinOn(k) {
			if (!k._spin) {
				var spin = k.querySelector('.knob__spin');
				if (!spin) return;
				gsap.set(spin, { rotation: Math.random() * 360 });
				k._spin = gsap.to(spin, { rotation: '+=360', duration: 4, ease: 'none', repeat: -1 });
			} else {
				k._spin.resume();
			}
		}
		if (!LP._knobIO) {
			LP._knobIO = 'IntersectionObserver' in w ? new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) spinOn(e.target); else if (e.target._spin) e.target._spin.pause();
				});
			}, { rootMargin: '120px 0px' }) : null;
		}
		LP.qa('.knob', root).forEach(function (k) {
			if (k._kio) return;
			k._kio = 1;
			if (LP._knobIO) LP._knobIO.observe(k); else spinOn(k);
		});
		if (!LP.fine) return;
		LP.qa('[data-kbtn]', root).forEach(function (b) {
			if (b._kb) return;
			b._kb = 1;
			var knob = b.querySelector('.knob');
			var xTo, yTo;
			function mk() {
				if (xTo) return;
				xTo = gsap.quickTo(b, 'x', { duration: 0.5, ease: 'power3.out' });
				yTo = gsap.quickTo(b, 'y', { duration: 0.5, ease: 'power3.out' });
			}
			b.addEventListener('mouseenter', function () { mk(); LP.knobSpeed(knob, 1.6, 0.9); });
			b.addEventListener('mouseleave', function () { LP.knobSpeed(knob, 1, 0.6); if (xTo) { xTo(0); yTo(0); } });
			b.addEventListener('mousemove', function (e) {
				mk();
				var r = b.getBoundingClientRect();
				var dx = (e.clientX - (r.left + r.width / 2)) / (r.width / 2);
				var dy = (e.clientY - (r.top + r.height / 2)) / (r.height / 2);
				xTo(Math.max(-1, Math.min(1, dx)) * 6);
				yTo(Math.max(-1, Math.min(1, dy)) * 6);
			});
		});
	};

	/* ---------- accent text: sweep on enter, then shimmer loop ---------- */
	LP.initAccents = function (root) {
		var els = LP.qa('.accent', root).filter(function (el) { return !el._acc; });
		// stagger accents per section when no explicit delay was given
		LP.qa('.lp-sec, .s-hero', root).forEach(function (sec) {
			LP.qa('.accent', sec).forEach(function (el, i) {
				if (!el.style.getPropertyValue('--d')) el.style.setProperty('--d', (i * 0.15).toFixed(2) + 's');
			});
		});
		els.forEach(function (el) { el._acc = 1; el.classList.add('is-sweep'); });
		io(els, function (el) { el.classList.add('is-in'); }, { threshold: 0.4 });
	};

	/* ---------- counters ---------- */
	function parseNum(text) {
		var m = String(text).match(/^(\D*?)(\d[\d,]*(?:\.\d+)?)(.*)$/);
		if (!m) return null;
		var raw = m[2].replace(/,/g, '');
		return { prefix: m[1], value: parseFloat(raw), decimals: (raw.split('.')[1] || '').length, commas: m[2].indexOf(',') > -1, suffix: m[3] };
	}
	function fmt(n, dec, commas) {
		var s = n.toFixed(dec);
		if (!commas) return s;
		var p = s.split('.');
		p[0] = p[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
		return p.join('.');
	}
	LP.countUp = function (el, opts) {
		opts = opts || {};
		var num = el.hasAttribute('data-count') ? el : el.querySelector('[data-count]');
		var target, dec, prefix = '', suffix = '', commas, node;
		if (num) {
			node = num;
			target = parseFloat(num.getAttribute('data-count'));
			dec = parseInt(num.getAttribute('data-decimals') || '0', 10);
			prefix = num.getAttribute('data-prefix') || '';
			commas = target >= 1000;
		} else {
			// free text like "70K+", "2210 AED", "373297"
			node = el;
			if (!el.dataset.final) el.dataset.final = el.textContent.trim();
			var p = parseNum(el.dataset.final);
			if (!p) return;
			target = p.value; dec = p.decimals; prefix = p.prefix; suffix = p.suffix; commas = p.commas;
		}
		var render = function (v) { node.textContent = prefix + fmt(v, dec, commas) + suffix; };
		if (LP.noCount || LP.reduced || !gsap || isNaN(target)) { render(target); if (opts.onComplete) opts.onComplete(); return; }
		var o = { v: 0 };
		render(0);
		if (node._ct) node._ct.kill();
		node._ct = gsap.to(o, { v: target, duration: opts.duration || 1.6, ease: 'power3.out', delay: opts.delay || 0, onUpdate: function () { render(o.v); }, onComplete: function () { render(target); if (opts.onComplete) opts.onComplete(); } });
		return node._ct;
	};
	LP.initCounters = function (root) {
		var els = LP.qa('[data-count]:not([data-count-manual]), [data-count-auto]', root).filter(function (el) { return !el._cnt; });
		els.forEach(function (el) {
			el._cnt = 1;
			if (LP.noCount || LP.reduced || !gsap) return;
			if (el.hasAttribute('data-count')) {
				var dec = parseInt(el.getAttribute('data-decimals') || '0', 10);
				el.textContent = (el.getAttribute('data-prefix') || '') + (0).toFixed(dec);
			}
		});
		if (LP.noCount || LP.reduced || !gsap) return;
		io(els, function (el) { LP.countUp(el); }, { threshold: 0.4 });
	};

	/* ---------- reveals ---------- */
	LP.reveal = function (root) {
		if (!gsap || LP.reduced) return;
		io(LP.qa('[data-reveal]', root), function (el) {
			var type = el.getAttribute('data-reveal');
			var delay = parseFloat(el.getAttribute('data-delay') || '0');
			if (type === 'right') gsap.to(el, { x: 0, opacity: 1, filter: 'blur(0px)', duration: 1.1, delay: delay, ease: 'power3.out', clearProps: 'filter' });
			else gsap.to(el, { y: 0, opacity: 1, duration: 0.6, delay: delay, ease: 'power2.out' });
		}, { threshold: 0.15 });
		io(LP.qa('[data-reveal-stagger]', root), function (el) {
			if (!el.children.length) return;
			var s = parseFloat(el.getAttribute('data-reveal-stagger') || '0.06') || 0.06;
			gsap.to(el.children, { y: 0, opacity: 1, duration: 0.7, stagger: s, delay: parseFloat(el.getAttribute('data-delay') || '0'), ease: 'power3.out' });
		}, { threshold: 0.15 });
		io(LP.qa('[data-mask]', root), function (el) {
			gsap.to(el.querySelectorAll('.mline__in'), { y: 0, yPercent: 0, duration: 0.9, stagger: 0.12, delay: parseFloat(el.getAttribute('data-delay') || '0'), ease: 'power4.out' });
		}, { threshold: 0.3 });
	};

	/* ---------- in-page scrolling ----------
	   Native smooth scrolling stops short when sections above the target change height
	   mid-scroll (lazy images, reveals). This one re-reads the target every frame. */
	var scrollRaf = 0;
	function stopScroll() { if (scrollRaf) { w.cancelAnimationFrame(scrollRaf); scrollRaf = 0; } }
	['wheel', 'touchstart', 'keydown'].forEach(function (ev) { w.addEventListener(ev, stopScroll, { passive: true }); });
	LP.scrollTo = function (target, offset) {
		offset = offset == null ? 24 : offset;
		var dest = function () {
			if (typeof target === 'number') return target;
			return Math.max(0, target.getBoundingClientRect().top + w.pageYOffset - offset);
		};
		stopScroll();
		var html = d.documentElement;
		if (LP.reduced) { w.scrollTo(0, dest()); return; }
		var start = w.pageYOffset, t0 = null;
		var dur = Math.min(1400, Math.max(600, Math.abs(dest() - start) * 0.18));
		var prevBehavior = html.style.scrollBehavior;
		html.style.scrollBehavior = 'auto';
		function step(now) {
			if (t0 === null) t0 = now;
			var t = Math.min(1, (now - t0) / dur);
			var e = t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; // easeInOutCubic
			var max = html.scrollHeight - w.innerHeight;
			w.scrollTo(0, Math.min(max, start + (dest() - start) * e));
			if (t < 1) scrollRaf = w.requestAnimationFrame(step);
			else { scrollRaf = 0; html.style.scrollBehavior = prevBehavior; }
		}
		scrollRaf = w.requestAnimationFrame(step);
	};
	d.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
		var a = e.target.closest && e.target.closest('a[href^="#"]');
		if (!a || a.hasAttribute('data-open-form') || a.getAttribute('href') === '#get-quote' || a.closest('.cpop')) return; // the form links are handled in 01-hero.js
		var id = a.getAttribute('href').slice(1);
		var el = id === 'top' ? 0 : (id && d.getElementById(id));
		if (el === null || el === undefined || el === '') return;
		e.preventDefault();
		LP.scrollTo(el === 0 ? 0 : el);
		if (w.history && history.replaceState) history.replaceState(history.state, '', '#' + id);
	});

	/* ---------- active section (nav + dock) ----------
	   The section under a line 35% down the screen is active. The hero counts as
	   'get-quote' once the page is scrolled (nothing is active at the very top).
	   After a menu click, LP.goTo(id) holds that item active until the scroll settles,
	   so the highlight does not flick through the sections in between. */
	function initActive() {
		var secs = LP.qa('[data-nav]');
		var hero = LP.q('.s-hero');
		if (!secs.length && !hero) return;
		var current, lock = null, settle = 0, ticking = false, heroPicked = false;
		function emit(id) {
			if (id === current) return;
			current = id;
			d.dispatchEvent(new CustomEvent('lp:active', { detail: { id: id } }));
		}
		function compute() {
			var line = w.innerHeight * 0.35, id = null;
			for (var i = 0; i < secs.length; i++) {
				var r = secs[i].getBoundingClientRect();
				if (r.top <= line && r.bottom > line) { id = secs[i].getAttribute('data-nav'); break; }
			}
			if (id) heroPicked = false;
			if (!id && hero && (heroPicked || w.scrollY > 160)) {
				var h = hero.getBoundingClientRect();
				if (h.top <= line && h.bottom > line) id = 'get-quote';
			}
			return id;
		}
		function update() {
			ticking = false;
			if (lock) return;
			emit(compute());
		}
		w.addEventListener('scroll', function () {
			if (lock) {
				clearTimeout(settle);
				settle = setTimeout(function () { lock = null; update(); }, 180);
				return;
			}
			if (!ticking) { ticking = true; w.requestAnimationFrame(update); }
		}, { passive: true });
		w.addEventListener('resize', function () { if (!ticking) { ticking = true; w.requestAnimationFrame(update); } });
		LP.goTo = function (id) {
			lock = id;
			heroPicked = id === 'get-quote';
			emit(id);
			clearTimeout(settle);
			// release even if the page does not need to scroll
			settle = setTimeout(function () { lock = null; update(); }, 1200);
		};
		update();
	}

	/* ---------- speed: pause CSS loops (marquees, shimmer, floats) in sections that are off screen ---------- */
	function initOffscreen() {
		if (!('IntersectionObserver' in w)) return;
		var o = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) { e.target.classList.toggle('lp-off', !e.isIntersecting); });
		}, { rootMargin: '200px 0px' });
		LP.qa('.lp-sec').forEach(function (s) { o.observe(s); });
	}

	/* ---------- boot ---------- */
	function boot() {
		initOffscreen();
		LP.splitLabels(d);
		LP.initKnobs(d);
		LP.initAccents(d);
		LP.initCounters(d);
		LP.reveal(d);
		initActive();
		LP.booted = true;
		var q = queue; queue = [];
		q.forEach(function (fn) { try { fn(); } catch (e) { console.error(e); } });
		if (w.ScrollTrigger) w.addEventListener('load', function () { w.ScrollTrigger.refresh(); });
	}
	if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', boot); else boot();
})(window, document);
