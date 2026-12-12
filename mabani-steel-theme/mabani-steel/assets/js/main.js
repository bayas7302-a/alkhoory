/*!
 * Mabani Steel — interactions & motion
 * GSAP 3 + ScrollTrigger + Lenis. Degrades gracefully without JS / with reduced motion.
 */
(function () {
	'use strict';

	var doc = document.documentElement;
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
	var gsap = window.gsap;
	var lenis = null;
	var arriving = false;
	try { arriving = !!sessionStorage.getItem('mbTransit'); } catch (e) {}
	var headerH = function () { var h = $('[data-header]'); return h ? h.offsetHeight : 0; };

	function ready() { doc.classList.add('mb-ready'); }

	/* ------------------------------------------------------------------
	 * Smooth scroll
	 * ------------------------------------------------------------------ */
	function initLenis() {
		if (reduce || typeof window.Lenis === 'undefined') return;
		lenis = new window.Lenis({ duration: 1.15, easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); }, smoothWheel: true });
		if (hasGsap) {
			lenis.on('scroll', window.ScrollTrigger.update);
			gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
			gsap.ticker.lagSmoothing(0);
		} else {
			var raf = function (t) { lenis.raf(t); requestAnimationFrame(raf); };
			requestAnimationFrame(raf);
		}
	}

	function scrollToEl(el) {
		var y = el.getBoundingClientRect().top + window.pageYOffset - headerH() - 16;
		if (lenis) lenis.scrollTo(y, { duration: 1.4 });
		else window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
	}

	/* ------------------------------------------------------------------
	 * Split text into masked words (keeps <em>, <br>)
	 * ------------------------------------------------------------------ */
	function splitWords(el) {
		if (el.dataset.splitDone) return;
		var frag = document.createDocumentFragment();
		var walk = function (node, parent) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					n.textContent.split(/(\s+)/).forEach(function (part) {
						if (!part) return;
						if (/^\s+$/.test(part)) { parent.appendChild(document.createTextNode(' ')); return; }
						var w = document.createElement('span'); w.className = 'mb-w';
						var wi = document.createElement('span'); wi.className = 'mb-wi'; wi.textContent = part;
						w.appendChild(wi); parent.appendChild(w);
					});
				} else if (n.nodeType === 1) {
					if (n.tagName === 'BR') { parent.appendChild(n.cloneNode()); return; }
					var clone = n.cloneNode(false);
					parent.appendChild(clone);
					walk(n, clone);
				}
			});
		};
		el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
		walk(el, frag);
		el.innerHTML = '';
		el.appendChild(frag);
		$$('.mb-w', el).forEach(function (w) { w.setAttribute('aria-hidden', 'true'); });
		el.dataset.splitDone = '1';
	}

	/* ------------------------------------------------------------------
	 * Counters
	 * ------------------------------------------------------------------ */
	function fmt(n) { return Math.round(n).toLocaleString('en-US'); }
	function countUp(el) {
		var end = parseFloat(el.getAttribute('data-count')) || 0;
		if (reduce || !hasGsap) { el.textContent = fmt(end); return; }
		var o = { v: 0 };
		gsap.to(o, { v: end, duration: end > 1000 ? 2.2 : 1.6, ease: 'power3.out', onUpdate: function () { el.textContent = fmt(o.v); } });
	}

	/* ------------------------------------------------------------------
	 * Scroll animations
	 * ------------------------------------------------------------------ */
	function initMotion() {
		$$('[data-split]').forEach(splitWords);

		if (!hasGsap || reduce) {
			$$('[data-count]').forEach(function (el) { el.textContent = fmt(parseFloat(el.getAttribute('data-count'))); });
			ready();
			return;
		}

		gsap.registerPlugin(window.ScrollTrigger);
		gsap.defaults({ ease: 'power3.out' });
		var ST = window.ScrollTrigger;

		// Hero intro
		$$('[data-hero]').forEach(function (hero) {
			var tl = gsap.timeline({ delay: arriving ? 0.55 : 0.15 });
			var img = $('.mb-hero__img img, img.mb-hero__img', hero);
			if (img) tl.fromTo(img, { scale: 1.18 }, { scale: 1, duration: 2.2, ease: 'power2.out' }, 0);
			tl.fromTo($('.mb-hero__shade', hero), { opacity: 0.4 }, { opacity: 1, duration: 1.2 }, 0);
			var grid = $$('.mb-hero__grid span', hero);
			if (grid.length) tl.fromTo(grid, { scaleY: 0, transformOrigin: 'top' }, { scaleY: 1, duration: 1.4, stagger: 0.08, ease: 'power2.inOut' }, 0);
			var eb = $('.mb-eyebrow', hero);
			if (eb) {
				tl.fromTo(eb, { opacity: 0 }, { opacity: 1, duration: 0.6 }, 0.2);
				tl.fromTo($('.mb-eyebrow__bar', eb), { scaleX: 0 }, { scaleX: 1, duration: 0.8, ease: 'power2.inOut' }, 0.2);
			}
			var h1 = $('[data-split="hero"]', hero);
			if (h1) {
				tl.set(h1, { opacity: 1 }, 0.3);
				tl.fromTo($$('.mb-wi', h1), { yPercent: 115, rotate: 4 }, { yPercent: 0, rotate: 0, duration: 1.1, stagger: 0.06, ease: 'power4.out' }, 0.3);
			}
			var fades = $$('[data-anim="fade"]', hero);
			if (fades.length) tl.fromTo(fades, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: 0.9, stagger: 0.12 }, 0.75);
			var line = $('.mb-hero__line', hero);
			if (line) tl.fromTo(line, { scaleX: 0 }, { scaleX: 1, duration: 1.4, ease: 'power3.inOut' }, 0.4);
			var sc = $('.mb-scroll', hero);
			if (sc) tl.fromTo(sc, { opacity: 0 }, { opacity: 1, duration: 0.8 }, 1.2);
		});

		var inHero = function (el) { return !!el.closest('[data-hero]'); };

		// Headings
		$$('[data-split]').forEach(function (el) {
			if (inHero(el)) return;
			gsap.set(el, { opacity: 1 });
			gsap.fromTo($$('.mb-wi', el), { yPercent: 115 }, {
				yPercent: 0, duration: 1, stagger: 0.045, ease: 'power4.out',
				scrollTrigger: { trigger: el, start: 'top 88%', once: true }
			});
		});

		// Eyebrows
		$$('[data-anim="eyebrow"]').forEach(function (el) {
			if (inHero(el)) return;
			gsap.fromTo(el, { opacity: 0, x: -10 }, { opacity: 1, x: 0, duration: 0.7, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
			gsap.fromTo($('.mb-eyebrow__bar', el), { scaleX: 0 }, { scaleX: 1, duration: 0.9, ease: 'power2.inOut', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
		});

		// Fades
		$$('[data-anim="fade"]').forEach(function (el) {
			if (inHero(el)) return;
			gsap.fromTo(el, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.9, scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
		});

		// Staggered groups
		$$('[data-stagger]').forEach(function (group) {
			var items = $$(':scope > [data-item], :scope > * > [data-item]', group);
			if (!items.length) items = $$('[data-item]', group);
			gsap.fromTo(items, { opacity: 0, y: 48 }, {
				opacity: 1, y: 0, duration: 1, stagger: 0.09, ease: 'power3.out',
				scrollTrigger: { trigger: group, start: 'top 85%', once: true },
				clearProps: 'transform'
			});
		});
		// Items not inside a stagger group
		$$('[data-item]').forEach(function (el) {
			if (el.closest('[data-stagger]')) return;
			gsap.fromTo(el, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1, scrollTrigger: { trigger: el, start: 'top 88%', once: true }, clearProps: 'transform' });
		});

		// Image reveals
		$$('[data-reveal="image"]').forEach(function (el) {
			var img = $('img', el);
			var tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 82%', once: true } });
			tl.fromTo(el, { clipPath: 'inset(100% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.3, ease: 'power4.inOut' });
			if (img) tl.fromTo(img, { scale: 1.25 }, { scale: 1, duration: 1.8, ease: 'power3.out' }, 0);
		});

		// Parallax media
		$$('[data-parallax]').forEach(function (el) {
			gsap.fromTo(el, { yPercent: -5 }, {
				yPercent: 5, ease: 'none',
				scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true }
			});
		});

		// Stat bars + counters
		$$('.mb-stat__bar').forEach(function (b) {
			gsap.fromTo(b, { scaleY: 0 }, { scaleY: 1, duration: 1.1, ease: 'power3.inOut', scrollTrigger: { trigger: b, start: 'top 90%', once: true } });
		});
		$$('[data-count]').forEach(function (el) {
			el.textContent = '0';
			ST.create({ trigger: el, start: 'top 92%', once: true, onEnter: function () { countUp(el); } });
		});
		$$('.mb-capbar__fill').forEach(function (f) {
			gsap.fromTo(f, { scaleX: 0 }, { scaleX: 1, duration: 1.8, ease: 'power3.inOut', scrollTrigger: { trigger: f.parentElement, start: 'top 88%', once: true } });
		});

		// Journey / timeline tracks
		$$('[data-journey], [data-timeline]').forEach(function (wrap) {
			var track = $('[data-track]', wrap);
			var steps = $$('[data-step]', wrap);
			var vertical = window.innerWidth <= 768 && wrap.hasAttribute('data-timeline');
			gsap.fromTo(steps, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.9, stagger: 0.14, scrollTrigger: { trigger: wrap, start: 'top 80%', once: true } });
			if (track) {
				gsap.fromTo(track, vertical ? { scaleY: 0 } : { scaleX: 0 }, Object.assign(vertical ? { scaleY: 1 } : { scaleX: 1 }, {
					ease: 'none',
					scrollTrigger: {
						trigger: wrap, start: 'top 80%', end: 'bottom 55%', scrub: 0.6,
						onUpdate: function (self) {
							steps.forEach(function (s, i) { s.classList.toggle('is-on', self.progress >= i / Math.max(1, steps.length - 1) - 0.02); });
						}
					}
				}));
			}
		});

		// Tiles bottom bar draw
		$$('.mb-tiles').forEach(function (g) {
			ST.create({ trigger: g, start: 'top 80%', once: true, onEnter: function () { g.classList.add('is-in'); } });
		});

		// Section heading for dark bands: subtle background zoom handled by parallax.

		// Scroll progress
		var bar = $('[data-progress]');
		if (bar) {
			gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: document.body, start: 'top top', end: 'bottom bottom', scrub: 0.2 } });
		}

		ready();
		window.addEventListener('load', function () { ST.refresh(); });
	}

	/* ------------------------------------------------------------------
	 * Header: hide on scroll down, show on up
	 * ------------------------------------------------------------------ */
	function initHeader() {
		var header = $('[data-header]');
		var top = $('[data-top]');
		if (!header) return;
		var last = window.pageYOffset, travel = 0, hidden = false, scrolled = false, ticking = false;
		var TOL = 10; // px of travel in one direction before the header reacts
		var setHidden = function (h) { if (h !== hidden) { hidden = h; header.classList.toggle('is-hidden', h); } };
		var locked = function () {
			return document.body.classList.contains('mb-menu-open') || $('.mb-nav__item.is-open') || header.contains(document.activeElement);
		};
		var update = function () {
			ticking = false;
			var y = Math.max(0, window.pageYOffset);
			var d = y - last;
			last = y;
			// Hysteresis so the shrink never toggles back and forth near the top.
			if (!scrolled && y > 40) { scrolled = true; header.classList.add('is-scrolled'); }
			else if (scrolled && y < 8) { scrolled = false; header.classList.remove('is-scrolled'); }
			if (top) top.classList.toggle('is-visible', y > 900);
			if (locked() || y < header.offsetHeight * 2) { travel = 0; setHidden(false); return; }
			if (d === 0) return;
			// Accumulate distance in the current direction; reset when the direction flips.
			travel = (d > 0) === (travel > 0) ? travel + d : d;
			if (travel > TOL) setHidden(true);
			else if (travel < -TOL) setHidden(false);
		};
		var onScroll = function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
		window.addEventListener('scroll', onScroll, { passive: true });
		header.addEventListener('focusin', function () { setHidden(false); });
		update();
		if (top) top.addEventListener('click', function () { if (lenis) lenis.scrollTo(0, { duration: 1.6 }); else window.scrollTo({ top: 0, behavior: 'smooth' }); });
	}

	/* ------------------------------------------------------------------
	 * Desktop dropdowns
	 * ------------------------------------------------------------------ */
	function initNav() {
		var items = $$('.mb-nav__item.has-sub');
		var timer;
		var close = function (except) {
			items.forEach(function (it) {
				if (it === except) return;
				it.classList.remove('is-open');
				$('.mb-nav__link', it).setAttribute('aria-expanded', 'false');
			});
		};
		var open = function (it) {
			close(it);
			it.classList.add('is-open');
			$('.mb-nav__link', it).setAttribute('aria-expanded', 'true');
		};
		items.forEach(function (it) {
			var btn = $('.mb-nav__link', it);
			// Hover for any mouse (also on touchscreen laptops); tap/click toggles for touch.
			var isMouse = function (e) { return !e.pointerType || e.pointerType === 'mouse' || e.pointerType === 'pen'; };
			it.addEventListener('pointerenter', function (e) { if (!isMouse(e)) return; clearTimeout(timer); it._hover = true; open(it); });
			it.addEventListener('pointerleave', function (e) { if (!isMouse(e)) return; it._hover = false; timer = setTimeout(function () { if (!it._hover) close(); }, 250); });
			btn.addEventListener('click', function () {
				if (it._hover && it.classList.contains('is-open')) return; // already open via hover: keep it open
				it.classList.contains('is-open') ? close() : open(it);
			});
			it.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') { close(); btn.focus(); }
			});
			it.addEventListener('focusout', function (e) { if (!it.contains(e.relatedTarget)) it.classList.remove('is-open'); });
		});
		document.addEventListener('click', function (e) { if (!e.target.closest('.mb-nav__item.has-sub')) close(); });

		// Highlight that glides between dropdown items, following the pointer or keyboard focus.
		$$('.mb-sub').forEach(function (sub) {
			sub.classList.add('has-glide');
			var shown = false;
			var move = function (li) {
				if (!shown) { // first item: appear in place rather than sliding in from the top
					sub.classList.add('is-snap');
					requestAnimationFrame(function () { requestAnimationFrame(function () { sub.classList.remove('is-snap'); }); });
				}
				sub.style.setProperty('--gy', li.offsetTop + 'px');
				sub.style.setProperty('--gh', li.offsetHeight + 'px');
				sub.style.setProperty('--go', '1');
				shown = true;
			};
			var hide = function () { sub.style.setProperty('--go', '0'); shown = false; };
			sub.addEventListener('pointerover', function (e) { var li = e.target.closest('li'); if (li && sub.contains(li)) move(li); });
			sub.addEventListener('pointerleave', hide);
			sub.addEventListener('focusin', function (e) { var li = e.target.closest('li'); if (li) move(li); });
			sub.addEventListener('focusout', function (e) { if (!sub.contains(e.relatedTarget)) hide(); });
		});
	}

	/* ------------------------------------------------------------------
	 * Mobile menu
	 * ------------------------------------------------------------------ */
	function initMobile() {
		var burger = $('[data-burger]');
		var panel = $('[data-mobile]');
		var header = $('[data-header]');
		if (!burger || !panel) return;
		var items = $$('[data-mitem]', panel);
		var timer;
		var isOpen = function () { return burger.getAttribute('aria-expanded') === 'true'; };
		var toggle = function (force) {
			var open = typeof force === 'boolean' ? force : !isOpen();
			if (open === isOpen() && typeof force === 'boolean') return;
			clearTimeout(timer);
			// Reveal from the burger's position.
			var r = burger.getBoundingClientRect();
			var pr = panel.getBoundingClientRect();
			panel.style.setProperty('--mx', (r.left + r.width - 22 - (open ? 0 : pr.left)) + 'px');
			panel.style.setProperty('--my', (r.top + r.height / 2 - (pr.top || 0)) + 'px');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			if (header) header.classList.remove('is-hidden');
			document.body.classList.toggle('mb-menu-open', open);
			if (lenis) open ? lenis.stop() : lenis.start();
			if (open) {
				panel.hidden = false;
				panel.scrollTop = 0;
				items.forEach(function (it, i) {
					it.style.transitionDelay = (0.3 + i * 0.055) + 's';
					var t = $('.mb-mobile__txt', it);
					if (t) t.style.transitionDelay = (0.3 + i * 0.055) + 's';
				});
				requestAnimationFrame(function () { requestAnimationFrame(function () { panel.classList.add('is-open'); }); });
			} else {
				items.forEach(function (it) {
					it.style.transitionDelay = '0s';
					var t = $('.mb-mobile__txt', it);
					if (t) t.style.transitionDelay = '0s';
				});
				panel.classList.remove('is-open');
				timer = setTimeout(function () {
					if (!isOpen()) {
						panel.hidden = true;
						$$('.mb-mobile__toggle', panel).forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
					}
				}, 800);
			}
		};
		burger.addEventListener('click', function () { toggle(); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) { toggle(false); burger.focus(); } });
		$$('.mb-mobile__toggle', panel).forEach(function (b) {
			b.addEventListener('click', function () {
				var willOpen = b.getAttribute('aria-expanded') !== 'true';
				// One section open at a time.
				$$('.mb-mobile__toggle', panel).forEach(function (o) { o.setAttribute('aria-expanded', 'false'); });
				b.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
			});
		});
		// Following a link closes the menu (also for same-page anchors).
		$$('a', panel).forEach(function (a) { a.addEventListener('click', function () { toggle(false); }); });
		window.addEventListener('resize', function () { if (window.innerWidth > 1140 && isOpen()) toggle(false); });
	}

	/* ------------------------------------------------------------------
	 * Home capabilities tabs (auto-advance)
	 * ------------------------------------------------------------------ */
	function initCaps() {
		var wrap = $('[data-caps]');
		if (!wrap) return;
		var items = $$('.mb-caps__item', wrap);
		var figs = $$('[data-cap-fig]', wrap);
		var idx = Math.max(0, items.findIndex(function (it) { return it.classList.contains('is-active'); })), tween = null, inView = false, paused = false;
		var DURATION = 6;
		var set = function (i, user) {
			idx = i;
			items.forEach(function (it, n) {
				var on = n === i;
				it.classList.toggle('is-active', on);
				$('.mb-caps__tab', it).setAttribute('aria-selected', on ? 'true' : 'false');
			});
			figs.forEach(function (f, n) { f.classList.toggle('is-active', n === i); });
			run();
			if (user) paused = true;
		};
		var run = function () {
			if (tween) tween.kill();
			$$('.mb-caps__timer i', wrap).forEach(function (t) { t.style.transform = 'scaleX(0)'; });
			if (!hasGsap || reduce || paused || !inView) return;
			var bar = $('.mb-caps__timer i', items[idx]);
			tween = gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, duration: DURATION, ease: 'none', onComplete: function () { set((idx + 1) % items.length); } });
		};
		items.forEach(function (it, i) {
			var tab = $('.mb-caps__tab', it);
			tab.addEventListener('click', function () { set(i, true); });
			if (finePointer) tab.addEventListener('mouseenter', function () { if (i !== idx) set(i, true); });
			tab.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { e.preventDefault(); var n = (i + 1) % items.length; set(n, true); $('.mb-caps__tab', items[n]).focus(); }
				if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { e.preventDefault(); var p = (i - 1 + items.length) % items.length; set(p, true); $('.mb-caps__tab', items[p]).focus(); }
			});
		});
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { inView = en[0].isIntersecting; run(); }, { threshold: 0.35 }).observe(wrap);
		}
	}

	/* ------------------------------------------------------------------
	 * Magnetic buttons + custom cursor
	 * ------------------------------------------------------------------ */
	function initPointer() {
		if (!finePointer || reduce || !hasGsap) return;
		$$('[data-magnetic]').forEach(function (btn) {
			var xTo = gsap.quickTo(btn, 'x', { duration: 0.5, ease: 'power3' });
			var yTo = gsap.quickTo(btn, 'y', { duration: 0.5, ease: 'power3' });
			btn.addEventListener('mousemove', function (e) {
				var r = btn.getBoundingClientRect();
				xTo((e.clientX - r.left - r.width / 2) * 0.22);
				yTo((e.clientY - r.top - r.height / 2) * 0.32);
			});
			btn.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
		});

		var cursor = $('.mb-cursor');
		if (!cursor) return;
		doc.classList.add('has-cursor');
		var dot = $('.mb-cursor__dot', cursor), ring = $('.mb-cursor__ring', cursor), label = $('[data-cursor-label]', cursor);
		var dx = gsap.quickTo(dot, 'x', { duration: 0.08 }), dy = gsap.quickTo(dot, 'y', { duration: 0.08 });
		var rx = gsap.quickTo(ring, 'x', { duration: 0.45, ease: 'power3' }), ry = gsap.quickTo(ring, 'y', { duration: 0.45, ease: 'power3' });
		gsap.set([dot, ring], { x: -100, y: -100 });
		window.addEventListener('mousemove', function (e) { dx(e.clientX); dy(e.clientY); rx(e.clientX); ry(e.clientY); }, { passive: true });
		document.addEventListener('mouseover', function (e) {
			var lab = e.target.closest('[data-cursor]');
			var txt = lab ? lab.getAttribute('data-cursor') : '';
			cursor.classList.toggle('is-label', !!txt);
			label.textContent = txt || '';
			cursor.classList.toggle('is-link', !txt && !!e.target.closest('a, button, select, label, input[type="checkbox"]'));
		});
		document.addEventListener('mouseleave', function () { gsap.set([dot, ring], { x: -100, y: -100 }); });
	}

	/* ------------------------------------------------------------------
	 * Page transitions
	 * ------------------------------------------------------------------ */
	function initTransitions() {
		var layer = $('.mb-transition');
		if (!layer || !hasGsap || reduce) { sessionStorage.removeItem('mbTransit'); doc.classList.remove('mb-arrive'); return; }
		var panes = $$('span', layer);
		if (sessionStorage.getItem('mbTransit')) {
			gsap.set(panes, { scaleY: 1, transformOrigin: 'top' });
			doc.classList.remove('mb-arrive');
			gsap.to(panes, { scaleY: 0, duration: 0.8, stagger: -0.1, ease: 'power4.inOut', delay: 0.05 });
			sessionStorage.removeItem('mbTransit');
		}
		window.addEventListener('pageshow', function (e) { if (e.persisted) { gsap.set(panes, { scaleY: 0 }); doc.classList.remove('mb-leaving'); } });

		document.addEventListener('click', function (e) {
			var a = e.target.closest('a');
			if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
			var href = a.getAttribute('href');
			if (!href || href.charAt(0) === '#' || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-lightbox')) return;
			var url;
			try { url = new URL(a.href, location.href); } catch (err) { return; }
			if (url.origin !== location.origin || /^(mailto|tel):/.test(href)) return;
			if (/\/wp-(admin|login)|\.(pdf|zip|jpe?g|png|webp|dwg)$/i.test(url.pathname)) return;
			if (url.pathname === location.pathname && url.hash) return;
			e.preventDefault();
			doc.classList.add('mb-leaving');
			sessionStorage.setItem('mbTransit', '1');
			gsap.set(panes, { transformOrigin: 'bottom' });
			gsap.to(panes, { scaleY: 1, duration: 0.6, stagger: 0.08, ease: 'power4.inOut', onComplete: function () { location.href = url.href; } });
		});
	}

	/* ------------------------------------------------------------------
	 * Anchors
	 * ------------------------------------------------------------------ */
	function initAnchors() {
		document.addEventListener('click', function (e) {
			var a = e.target.closest('a[href^="#"]');
			if (!a) return;
			var id = a.getAttribute('href');
			if (id.length < 2) return;
			var el = document.getElementById(id.slice(1));
			if (!el) return;
			e.preventDefault();
			scrollToEl(el);
		});
		if (location.hash) {
			var el = document.getElementById(location.hash.slice(1));
			if (el) setTimeout(function () { scrollToEl(el); }, 500);
		}
	}

	/* ------------------------------------------------------------------
	 * Project portfolio filters + pagination
	 * ------------------------------------------------------------------ */
	function initPortfolio() {
		var grid = $('[data-portfolio]');
		var form = $('[data-filters]');
		if (!grid || !form) return;
		var cards = $$('.mb-pcard', grid);
		var selects = $$('[data-filter]', form);
		var search = $('[data-filter-search]', form);
		var allBtn = $('[data-filter-all]', form);
		var empty = $('[data-empty]');
		var pager = $('[data-pager]');
		var count = $('[data-filter-count]');
		var PER = 9, page = 1, matches = cards;

		var params = new URLSearchParams(location.search);
		selects.forEach(function (s) {
			var v = params.get(s.getAttribute('data-filter'));
			if (v) { Array.prototype.forEach.call(s.options, function (o) { if (o.text === v) s.value = o.value; }); }
		});

		var apply = function (resetPage) {
			if (resetPage) page = 1;
			var q = (search.value || '').trim().toLowerCase();
			var f = {};
			selects.forEach(function (s) { if (s.value) f[s.getAttribute('data-filter')] = s.value; });
			matches = cards.filter(function (c) {
				for (var k in f) { if ((c.getAttribute('data-' + k) || '').split('|').indexOf(f[k]) === -1) return false; }
				if (q && (c.getAttribute('data-search') || '').indexOf(q) === -1) return false;
				return true;
			});
			var pages = Math.max(1, Math.ceil(matches.length / PER));
			if (page > pages) page = pages;
			var shown = matches.slice((page - 1) * PER, page * PER);
			cards.forEach(function (c) { c.classList.toggle('is-hidden', shown.indexOf(c) === -1); });
			if (hasGsap && !reduce && shown.length) gsap.fromTo(shown, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.6, stagger: 0.05, overwrite: true });
			empty.hidden = matches.length > 0;
			allBtn.classList.toggle('is-active', !q && !Object.keys(f).length);
			count.textContent = matches.length === cards.length ? cards.length + ' projects' : matches.length + ' of ' + cards.length + ' projects';
			renderPager(pages);
			if (window.ScrollTrigger) window.ScrollTrigger.refresh();
		};
		var renderPager = function (pages) {
			pager.innerHTML = '';
			if (pages < 2) return;
			var mk = function (label, p, cur, dis) {
				var b = document.createElement('button');
				b.type = 'button'; b.textContent = label;
				if (cur) b.setAttribute('aria-current', 'page');
				if (dis) b.disabled = true;
				b.addEventListener('click', function () { page = p; apply(false); scrollToEl(form); });
				pager.appendChild(b);
			};
			mk('Prev', page - 1, false, page === 1);
			for (var i = 1; i <= pages; i++) mk(String(i), i, i === page, false);
			mk('Next', page + 1, false, page === pages);
		};
		selects.forEach(function (s) { s.addEventListener('change', function () { apply(true); }); });
		var t;
		search.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { apply(true); }, 160); });
		var reset = function () { selects.forEach(function (s) { s.value = ''; }); search.value = ''; apply(true); };
		allBtn.addEventListener('click', reset);
		$('[data-filter-clear]', form).addEventListener('click', reset);
		apply(true);
	}

	/* Vacancy filters */
	function initVacancies() {
		var wrap = $('[data-vfilters]');
		if (!wrap) return;
		var rows = $$('.mb-vacancy');
		var dept = $('[data-vfilter="dept"]', wrap), loc = $('[data-vfilter="loc"]', wrap);
		var apply = function () {
			rows.forEach(function (r) {
				var ok = (!dept.value || (r.getAttribute('data-dept') || '').split('|').indexOf(dept.value) > -1) && (!loc.value || r.getAttribute('data-loc') === loc.value);
				r.classList.toggle('is-hidden', !ok);
			});
		};
		dept.addEventListener('change', apply);
		loc.addEventListener('change', apply);
	}

	/* Office selector */
	function initOffices() {
		var sel = $('[data-office-select]');
		if (!sel) return;
		sel.addEventListener('change', function () {
			var card = document.getElementById('office-' + sel.value);
			if (!card) return;
			$$('[data-office]').forEach(function (c) { c.classList.remove('is-highlight'); });
			scrollToEl(card);
			setTimeout(function () { card.classList.add('is-highlight'); }, 500);
			setTimeout(function () { card.classList.remove('is-highlight'); }, 3500);
		});
	}

	/* ------------------------------------------------------------------
	 * Forms
	 * ------------------------------------------------------------------ */
	function initForms() {
		var cfg = window.MABANI || {};
		$$('[data-t]').forEach(function (i) { i.value = Date.now(); });

		// Prefill enquiry subject from ?subject=
		var subj = new URLSearchParams(location.search).get('subject');
		if (subj) {
			$$('select[name="f_enquiry_subject"]').forEach(function (s) {
				Array.prototype.forEach.call(s.options, function (o) { if (o.text === subj) s.value = o.text; });
			});
		}

		// Drop zones
		$$('[data-drop]').forEach(function (drop) {
			var input = $('input[type="file"]', drop);
			var txt = $('[data-drop-text]', drop);
			var orig = txt.innerHTML;
			var update = function () {
				var files = Array.prototype.slice.call(input.files || []);
				txt.innerHTML = files.length ? files.map(function (f) { return f.name.replace(/</g, '&lt;') + ' <small>(' + (f.size / 1048576).toFixed(1) + ' MB)</small>'; }).join('<br>') : orig;
			};
			input.addEventListener('change', update);
			['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
			['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
		});

		$$('[data-form]').forEach(function (form) {
			var status = $('.mb-form__status', form);
			var setErr = function (name, msg) {
				var field = $('[data-field="' + name + '"]', form);
				if (!field) return;
				field.classList.toggle('has-error', !!msg);
				var e = $('.mb-error', field);
				if (e) e.textContent = msg || '';
			};
			form.addEventListener('input', function (e) {
				var f = e.target.closest('[data-field]');
				if (f && f.classList.contains('has-error')) setErr(f.getAttribute('data-field'), '');
			});

			form.addEventListener('submit', function (e) {
				e.preventDefault();
				status.textContent = ''; status.classList.remove('is-error');
				var ok = true, first = null;
				$$('[required]', form).forEach(function (el) {
					var name = el.name.replace('[]', '');
					var bad = el.type === 'checkbox' ? !el.checked : !String(el.value).trim();
					if (!bad && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) { setErr(name, 'Please enter a valid email address.'); ok = false; first = first || el; return; }
					if (bad) { setErr(name, el.type === 'checkbox' ? 'Please confirm to continue.' : 'This field is required.'); ok = false; first = first || el; }
				});
				var fileInput = $('input[type="file"]', form);
				if (fileInput && fileInput.files.length) {
					var total = 0; Array.prototype.forEach.call(fileInput.files, function (f) { total += f.size; });
					if (total > (cfg.maxMb || 20) * 1048576) { setErr('files', 'Files exceed the ' + (cfg.maxMb || 20) + ' MB limit. Please email larger files instead.'); ok = false; first = first || fileInput; }
				}
				if (!ok) {
					status.textContent = 'Please check the highlighted fields.'; status.classList.add('is-error');
					if (first) { scrollToEl(first.closest('[data-field]') || first); setTimeout(function () { first.focus({ preventScroll: true }); }, 600); }
					return;
				}

				var send = function (token) {
					var fd = new FormData(form);
					fd.append('action', 'mb_form');
					fd.append('nonce', cfg.nonce || '');
					if (token) fd.append('recaptcha', token);
					form.classList.add('is-loading');
					status.textContent = 'Sending…';
					fetch(cfg.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
						.then(function (r) { return r.json(); })
						.then(function (res) {
							form.classList.remove('is-loading');
							if (res && res.success) {
								var done = form.parentElement.querySelector('.mb-form__done');
								if (done) {
									var msg = $('[data-done-msg]', done);
									if (msg && res.data && res.data.message && !msg.textContent.trim()) msg.textContent = res.data.message;
									if (hasGsap && !reduce) {
										gsap.to(form, { opacity: 0, y: -20, duration: 0.4, onComplete: function () {
											form.hidden = true; done.hidden = false;
											gsap.fromTo(done, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.7 });
											scrollToEl(done);
										} });
									} else { form.hidden = true; done.hidden = false; }
								} else {
									status.textContent = res.data.message; form.reset();
								}
							} else {
								var d = (res && res.data) || {};
								status.textContent = d.message || 'Something went wrong. Please try again or email us directly.';
								status.classList.add('is-error');
								if (d.errors) Object.keys(d.errors).forEach(function (k) { setErr(k, d.errors[k]); });
							}
						})
						.catch(function () {
							form.classList.remove('is-loading');
							status.textContent = 'Connection problem. Please try again or email us directly.';
							status.classList.add('is-error');
						});
				};
				if (cfg.recaptcha && window.grecaptcha) {
					window.grecaptcha.ready(function () { window.grecaptcha.execute(cfg.recaptcha, { action: 'submit' }).then(send); });
				} else { send(''); }
			});
		});
	}

	/* Lightbox */
	function initLightbox() {
		$$('[data-lightbox]').forEach(function (a) {
			a.addEventListener('click', function (e) {
				e.preventDefault();
				var box = document.createElement('div');
				box.className = 'mb-lightbox'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true');
				box.innerHTML = '<button type="button" aria-label="Close">×</button><img alt="">';
				$('img', box).src = a.href;
				$('img', box).alt = ($('img', a) || {}).alt || '';
				document.body.appendChild(box);
				requestAnimationFrame(function () { box.classList.add('is-open'); });
				var close = function () { box.classList.remove('is-open'); setTimeout(function () { box.remove(); }, 350); document.removeEventListener('keydown', esc); a.focus(); };
				var esc = function (ev) { if (ev.key === 'Escape') close(); };
				box.addEventListener('click', function (ev) { if (ev.target.tagName !== 'IMG') close(); });
				document.addEventListener('keydown', esc);
				$('button', box).focus();
			});
		});
	}

	/* Hero video */
	/* Legal page contents list: mark the section currently in view. */
	function initToc() {
		var links = $$('.mb-legal__toc a');
		if (!links.length || !('IntersectionObserver' in window)) return;
		var sticky = function () { return getComputedStyle(links[0].closest('.mb-legal__toc')).position === 'sticky'; };
		var map = {};
		links.forEach(function (a) { var h = document.getElementById(a.getAttribute('href').slice(1)); if (h) map[h.id] = a; });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) return;
				links.forEach(function (a) { a.classList.remove('is-current'); });
				if (map[en.target.id] && sticky()) map[en.target.id].classList.add('is-current');
			});
		}, { rootMargin: '-20% 0px -70% 0px' });
		Object.keys(map).forEach(function (id) { io.observe(document.getElementById(id)); });
	}

	function initVideo() {
		var v = $('[data-hero-video]');
		if (!v) return;
		if (reduce || (navigator.connection && navigator.connection.saveData)) { v.remove(); return; }
		v.addEventListener('error', function () { v.remove(); });
		var p = v.play(); if (p && p.catch) p.catch(function () { v.remove(); });
	}

	/* ------------------------------------------------------------------ */
	function boot() {
		initLenis();
		initTransitions();
		initMotion();
		initHeader();
		initNav();
		initMobile();
		initCaps();
		initPointer();
		initAnchors();
		initPortfolio();
		initVacancies();
		initOffices();
		initForms();
		initLightbox();
		initVideo();
		initToc();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
	else boot();
})();
