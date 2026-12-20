/* 07b · Case-study popup – rect-to-centre open, prev/next, #case-{slug} deep links,
   focus trap, scroll lock, mobile bottom sheet. Data comes from LP.cases (07-case-studies.js). */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var root = LP.q('[data-cpop]');
		if (!root) return;
		if (LP.cases) init(root);
		else d.addEventListener('lp:cases-ready', function () { init(root); }, { once: true });
	});

	function init(root) {
		var gsap = LP.gsap;
		var anim = gsap && !LP.reduced;
		var C = LP.cases;
		var modal = LP.q('.cpop__modal', root);
		var backdrop = LP.q('.cpop__backdrop', root);
		var slides = LP.q('.cpop__slides', root);
		var content = LP.q('[data-cpop-content]', root);
		var metricsEl = LP.q('.cpop__metrics', root);
		var logo = LP.q('.cpop__logo', root);
		var prevBtn = LP.q('[data-cpop-prev]', root);
		var nextBtn = LP.q('[data-cpop-next]', root);
		var textEl = LP.q('[data-f="content"]', root);
		var scrollEl = LP.q('.cpop__scroll', root);
		function syncEnd() { if (scrollEl) scrollEl.classList.toggle('is-end', scrollEl.scrollTop + scrollEl.clientHeight >= scrollEl.scrollHeight - 4); }
		if (scrollEl) scrollEl.addEventListener('scroll', syncEnd, { passive: true });
		var f = function (name) { return LP.qa('[data-f="' + name + '"]', root); };
		var mqMobile = w.matchMedia('(max-width: 767px)');

		var S = { open: false, key: null, idx: 0, card: null, lastFocus: null, baseUrl: null, busy: false, tl: null };

		var POP_LABELS = { Conversion: 'Conversions', Impression: 'Impressions', Cost: 'Ad cost' };
		function popLabel(l) { return POP_LABELS[l] || l || ''; }
		function pad(n) { return (n < 10 ? '0' : '') + n; }
		function safeUrl(u) { return /^(https?:)?\/\//i.test(u || '') || /^\/[^/]/.test(u || '') ? u : ''; }
		function splitVal(v) {
			v = String(v || '').trim();
			return v.slice(-1) === '+' ? [v.slice(0, -1).trim(), '+'] : [v, ''];
		}

		/* ---------- hash: #case-{slug} (+ "--{tab}" only when the slug also exists in an earlier tab) ---------- */
		function hashFor(key, item) {
			var i = C.tabs.indexOf(key);
			for (var t = 0; t < i; t++) {
				if (C.items(C.tabs[t]).some(function (it) { return it.slug === item.slug; })) return '#case-' + item.slug + '--' + key;
			}
			return '#case-' + item.slug;
		}
		function parseHash(h) {
			var m = /^#case-(.+?)(?:--(google-ads|seo|social))?$/.exec(h || '');
			return m ? { slug: decodeURIComponent(m[1]), key: m[2] || null } : null;
		}
		function setHash(key, item) {
			if (!w.history || !history.replaceState) return;
			if (S.baseUrl === null) {
				S.baseUrl = parseHash(location.hash) ? location.href.split('#')[0] : location.href;
			}
			history.replaceState(history.state, '', hashFor(key, item));
		}
		function restoreUrl() {
			if (S.baseUrl !== null && w.history && history.replaceState) history.replaceState(history.state, '', S.baseUrl);
			S.baseUrl = null;
		}

		/* ---------- scroll lock ---------- */
		var locked = false;
		function lock() {
			if (locked) return;
			locked = true;
			var sbw = w.innerWidth - d.documentElement.clientWidth;
			d.documentElement.style.overflow = 'hidden';
			if (sbw > 0) d.body.style.paddingRight = sbw + 'px';
		}
		function unlock() {
			if (!locked) return;
			locked = false;
			d.documentElement.style.overflow = '';
			d.body.style.paddingRight = '';
		}

		/* ---------- fill ---------- */
		function setCount(el, value, delay) {
			el.dataset.final = value;
			el.textContent = value;
			if (anim) LP.countUp(el, { delay: delay || 0 });
		}
		function makeImg(item) {
			var img = d.createElement('img');
			img.className = 'cpop__img';
			img.alt = '';
			img.decoding = 'async';
			img.width = 1024; img.height = 574;
			if (item.image_srcset) { img.srcset = item.image_srcset; img.sizes = '(max-width:767px) 100vw, 480px'; }
			if (safeUrl(item.image)) img.src = item.image;
			return img;
		}
		function fill(key, idx, item, counters) {
			root.setAttribute('data-type', key);
			f('category').forEach(function (e) { e.textContent = item.category || ''; });
			f('chip').forEach(function (e) { e.textContent = item.chip || ((item.type_label || '') + ' case study'); });
			f('title').forEach(function (e) { e.textContent = item.title || ''; });
			var hl = splitVal(item.headline && item.headline.value);
			var hlVal = f('hl')[0];
			hlVal.textContent = hl[0];
			hlVal.dataset.final = hl[0];
			f('hlsfx')[0].hidden = !hl[1];
			f('hllabel')[0].textContent = popLabel(item.headline && item.headline.label);
			metricsEl.textContent = '';
			(item.metrics || []).forEach(function (m) {
				var row = d.createElement('div');
				row.className = 'cpop__metric';
				var dt = d.createElement('dt');
				dt.textContent = popLabel(m.label);
				var dd = d.createElement('dd');
				dd.textContent = m.value;
				dd.dataset.final = m.value;
				row.appendChild(dt);
				row.appendChild(dd);
				metricsEl.appendChild(row);
			});
			metricsEl.hidden = !(item.metrics && item.metrics.length);
			// content is our own endpoint's output (already passed through wp_kses_post)
			if (item.content) textEl.innerHTML = item.content;
			else textEl.textContent = item.excerpt || '';
			textEl.scrollTop = 0;
			if (scrollEl) { scrollEl.scrollTop = 0; w.requestAnimationFrame(syncEnd); }
			if (safeUrl(item.logo)) { logo.src = item.logo; logo.alt = (item.title || '') + ' logo'; logo.hidden = false; }
			else { logo.removeAttribute('src'); logo.hidden = true; }
			var total = Math.max(C.total(key), C.items(key).length);
			f('pos')[0].textContent = pad(idx + 1);
			f('total')[0].textContent = pad(total);
			prevBtn.disabled = idx <= 0;
			nextBtn.disabled = idx >= total - 1;
			if (counters) runCounters(0);
		}
		function runCounters(delay) {
			if (!anim) return;
			var hlVal = f('hl')[0];
			setCount(hlVal, hlVal.dataset.final || '', delay);
			LP.qa('dd', metricsEl).forEach(function (dd, i) { setCount(dd, dd.dataset.final || '', delay + 0.08 * (i + 1)); });
		}

		/* ---------- geometry ---------- */
		function onScreen(el) {
			if (!el || !el.isConnected || el.offsetParent === null) return false;
			var r = el.getBoundingClientRect();
			return r.bottom > 0 && r.top < w.innerHeight && r.right > 0 && r.left < w.innerWidth && r.width > 0;
		}
		function clipFrom(card) {
			var c = card.getBoundingClientRect(), m = modal.getBoundingClientRect();
			return 'inset(' + (c.top - m.top) + 'px ' + (m.right - c.right) + 'px ' + (m.bottom - c.bottom) + 'px ' + (c.left - m.left) + 'px round 28px)';
		}
		var CLIP_FULL = 'inset(0px 0px 0px 0px round 40px)';
		function setBlur(v) {
			var s = 'blur(' + v.toFixed(2) + 'px)';
			backdrop.style.backdropFilter = s;
			backdrop.style.webkitBackdropFilter = s;
		}
		function inEls() { return [LP.q('.cpop__close', root), LP.q('.cpop__top', root)].concat(LP.qa('[data-cpop-in]', root), [LP.q('.cpop__foot', root)]); }

		/* ---------- open ---------- */
		function open(key, idx, card, opts) {
			opts = opts || {};
			var item = C.items(key)[idx];
			if (!item) return;
			if (S.open) { go(idx - S.idx, key); return; }
			S.open = true; S.key = key; S.idx = idx; S.card = card || C.card(key, idx);
			S.lastFocus = d.activeElement;
			if (S.tl) S.tl.kill();
			slides.textContent = '';
			slides.appendChild(makeImg(item));
			fill(key, idx, item, false);
			root.hidden = false;
			lock();
			setHash(key, item);
			LP.track('case_popup_open', { tab: key, slug: item.slug });
			modal.focus({ preventScroll: true });
			modal.scrollTop = 0;

			if (!anim) { setBlur(12); return; }
			var mobile = mqMobile.matches;
			var fromCard = !mobile && S.card && onScreen(S.card) && !opts.noFlip;
			var proxy = { b: 0 };
			var tl = S.tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
			setBlur(0);
			tl.fromTo(backdrop, { opacity: 0 }, { opacity: 1, duration: 0.5, ease: 'power2.out' }, 0)
				.to(proxy, { b: 12, duration: 0.65, ease: 'power2.out', onUpdate: function () { setBlur(proxy.b); } }, 0);
			gsap.set(inEls(), { opacity: 0, y: 18 });
			if (mobile) {
				root.classList.add('is-anim');
				tl.fromTo(modal, { yPercent: 100 }, { yPercent: 0, duration: 0.65, ease: 'power4.out', clearProps: 'transform', onComplete: function () { root.classList.remove('is-anim'); } }, 0);
			} else if (fromCard) {
				/* 1. the card photo lifts off and glides into the popup's image slot,
				   2. the dark panel opens out from that image, 3. the details fade in top to bottom */
				var mediaEl = LP.q('.cpop__media', root);
				var from = (LP.q('.case__media', S.card) || S.card).getBoundingClientRect();
				var to = mediaEl.getBoundingClientRect();
				var ghost = d.createElement('div');
				ghost.className = 'cpop__ghost';
				var gi = makeImg(item);
				var cardImg = LP.q('.case__photo', S.card);
				if (cardImg && cardImg.currentSrc) { gi.removeAttribute('srcset'); gi.src = cardImg.currentSrc; }
				ghost.appendChild(gi);
				ghost.appendChild(d.createElement('span')).className = 'cpop__ghost-shade';
				root.appendChild(ghost);
				var mediaClip = function () {
					var m = modal.getBoundingClientRect();
					return 'inset(' + (to.top - m.top) + 'px ' + (m.right - to.right) + 'px ' + (m.bottom - to.bottom) + 'px ' + (to.left - m.left) + 'px round 32px)';
				};
				gsap.set(ghost, { left: from.left, top: from.top, width: from.width, height: from.height, borderRadius: 22 });
				var cardMedia = LP.q('.case__media', S.card);
				gsap.set(modal, { opacity: 0 });
				if (cardMedia) gsap.set(cardMedia, { opacity: 0 });
				tl.to(ghost, { left: to.left, top: to.top, width: to.width, height: to.height, borderRadius: 32, duration: 0.8, ease: 'power3.inOut' }, 0.05)
					.add(function () {
						var c = mediaClip();
						gsap.set(modal, { opacity: 1, clipPath: c, webkitClipPath: c });
						ghost.remove();
					}, 0.85)
					.to(modal, { clipPath: CLIP_FULL, webkitClipPath: CLIP_FULL, duration: 0.75, ease: 'power3.inOut', clearProps: 'clipPath,webkitClipPath,opacity' }, 0.85);
				S.ghost = ghost;
				tl.to(inEls(), { opacity: 1, y: 0, duration: 0.6, stagger: 0.07, clearProps: 'opacity,transform' }, 1.25)
					.add(function () { runCounters(0); }, 1.3)
					.add(function () { if (cardMedia) gsap.set(cardMedia, { clearProps: 'opacity' }); }, 1.6);
				S.cardMedia = cardMedia;
				return;
			} else {
				tl.fromTo(modal, { opacity: 0, y: 40, scale: 0.97 }, { opacity: 1, y: 0, scale: 1, duration: 0.6, clearProps: 'opacity,transform' }, 0);
			}
			tl.to(inEls(), { opacity: 1, y: 0, duration: 0.6, stagger: 0.06, clearProps: 'opacity,transform' }, mobile ? 0.3 : 0.45)
				.add(function () { runCounters(0); }, mobile ? 0.35 : 0.5);
		}

		/* ---------- close ---------- */
		function close(opts) {
			if (!S.open) return;
			opts = opts || {};
			S.open = false;
			unlock(); // immediately, so "Get results like this" can scroll the page
			restoreUrl();
			if (S.tl) S.tl.kill();
			if (S.ghost && S.ghost.parentNode) S.ghost.remove();
			if (S.cardMedia) { gsap.set(S.cardMedia, { clearProps: 'opacity' }); S.cardMedia = null; }
			var done = function () {
				root.hidden = true;
				root.classList.remove('is-anim');
				gsap && gsap.set([modal, backdrop, slides].concat(inEls()), { clearProps: 'all' });
				setBlur(12);
				if (!opts.noFocus && S.lastFocus && S.lastFocus.focus) S.lastFocus.focus({ preventScroll: true });
			};
			if (!anim) { done(); return; }
			var mobile = mqMobile.matches;
			var proxy = { b: 12 };
			var tl = S.tl = gsap.timeline({ onComplete: done });
			tl.to(inEls(), { opacity: 0, duration: 0.2, ease: 'power2.in' }, 0)
				.to(backdrop, { opacity: 0, duration: 0.5, ease: 'power2.inOut' }, 0.1)
				.to(proxy, { b: 0, duration: 0.5, onUpdate: function () { setBlur(proxy.b); } }, 0.1);
			if (mobile) { root.classList.add('is-anim'); tl.to(modal, { yPercent: 100, duration: 0.5, ease: 'power3.in' }, 0); }
			else if (!opts.fade && S.card && onScreen(S.card)) {
				var to = clipFrom(S.card);
				tl.fromTo(modal, { clipPath: CLIP_FULL, webkitClipPath: CLIP_FULL }, { clipPath: to, webkitClipPath: to, duration: 0.55, ease: 'power4.inOut' }, 0.05)
					.to(modal, { opacity: 0, duration: 0.15 }, 0.5);
			} else tl.to(modal, { opacity: 0, y: 40, duration: 0.45, ease: 'power3.in' }, 0);
		}

		/* ---------- prev / next ---------- */
		function go(step, key) {
			key = key || S.key;
			if (!S.open || S.busy || !step) return;
			var target = S.idx + step;
			var total = C.total(key);
			if (target < 0 || target >= Math.max(total, C.items(key).length)) return;
			var ready = target < C.items(key).length ? Promise.resolve() : C.loadMore(key);
			S.busy = true;
			root.classList.add('is-busy');
			ready.then(function () {
				var item = C.items(key)[target];
				if (!item) { S.busy = false; root.classList.remove('is-busy'); return; }
				var dir = step > 0 ? 1 : -1;
				S.idx = target; S.key = key;
				S.card = C.card(key, target);
				setHash(key, item);
				var img = makeImg(item);
				var old = LP.qa('.cpop__img', slides);
				slides.appendChild(img);
				var finish = function () { S.busy = false; root.classList.remove('is-busy'); };
				if (!anim) { old.forEach(function (o) { o.remove(); }); fill(key, target, item, false); finish(); return; }
				gsap.fromTo(img, { xPercent: 100 * dir }, { xPercent: 0, duration: 0.75, ease: 'power4.inOut' });
				gsap.to(old, { xPercent: -35 * dir, opacity: 0.2, duration: 0.75, ease: 'power4.inOut', onComplete: function () { old.forEach(function (o) { o.remove(); }); } });
				var parts = [content, logo, LP.q('.cpop__cat', root), LP.q('.cpop__type', root)];
				gsap.to(parts, { opacity: 0, x: -24 * dir, duration: 0.25, ease: 'power2.in', onComplete: function () {
					fill(key, target, item, false);
					gsap.fromTo(parts, { opacity: 0, x: 24 * dir }, { opacity: 1, x: 0, duration: 0.5, stagger: 0.04, ease: 'power3.out', clearProps: 'opacity,transform', onComplete: finish });
					runCounters(0.05);
				} });
			});
		}

		/* ---------- events ---------- */
		LP.qa('[data-cpop-close]', root).forEach(function (b) { b.addEventListener('click', function () { close(); }); });
		prevBtn.addEventListener('click', function () { go(-1); });
		nextBtn.addEventListener('click', function () { go(1); });
		// "Get results like this": close first (capture → runs before the shared [data-open-form] scroll handler)
		var cta = LP.q('[data-cpop-cta]', root);
		if (cta) cta.addEventListener('click', function () { LP.track('case_popup_cta', { tab: S.key }); close({ fade: true, noFocus: true }); }, true);

		root.addEventListener('keydown', function (e) {
			if (!S.open) return;
			if (e.key === 'Escape') { e.preventDefault(); close(); return; }
			if ((e.key === 'ArrowRight' || e.key === 'ArrowLeft') && !/^(INPUT|TEXTAREA)$/.test(e.target.tagName)) {
				e.preventDefault(); go(e.key === 'ArrowRight' ? 1 : -1); return;
			}
			if (e.key !== 'Tab') return;
			var items = LP.qa('a[href],button:not([disabled]),[tabindex]:not([tabindex="-1"])', modal).filter(function (x) { return x.offsetParent !== null || x === d.activeElement; });
			if (!items.length) { e.preventDefault(); return; }
			var first = items[0], last = items[items.length - 1];
			if (e.shiftKey && (d.activeElement === first || d.activeElement === modal)) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
		});
		// keep focus inside while open (e.g. a click on the backdrop area outside the modal)
		d.addEventListener('focusin', function (e) { if (S.open && !root.contains(e.target)) modal.focus({ preventScroll: true }); });

		/* ---------- deep links ---------- */
		function findLoaded(slug, key) {
			var tabs = key ? [key] : C.tabs;
			for (var t = 0; t < tabs.length; t++) {
				var list = C.items(tabs[t]);
				for (var i = 0; i < list.length; i++) if (list[i].slug === slug) return { key: tabs[t], idx: i };
			}
			return null;
		}
		function findDeep(slug, key) {
			var hit = findLoaded(slug, key);
			if (hit) return Promise.resolve(hit);
			var tabs = key ? [key] : C.tabs;
			var t = 0;
			function next() {
				if (t >= tabs.length) return Promise.resolve(null);
				var k = tabs[t];
				if (C.items(k).length >= C.total(k)) { t++; return next(); }
				return C.loadMore(k).then(function (fresh) {
					if (!fresh.length) t++;
					var h = findLoaded(slug, k);
					return h || next();
				});
			}
			return next();
		}
		function fromHash() {
			var p = parseHash(location.hash);
			if (!p) { if (S.open) close({ noFocus: true }); return; }
			if (S.open) {
				var cur = C.items(S.key)[S.idx];
				if (cur && cur.slug === p.slug && (!p.key || p.key === S.key)) return;
			}
			findDeep(p.slug, p.key).then(function (hit) {
				if (!hit) return;
				if (C.current() !== hit.key) C.activate(hit.key);
				if (S.open) close({ noFocus: true });
				open(hit.key, hit.idx, C.card(hit.key, hit.idx), { noFlip: true });
			});
		}
		w.addEventListener('hashchange', fromHash);
		if (parseHash(location.hash)) fromHash();

		LP.casePopup = { open: open, close: close, go: go, isOpen: function () { return S.open; } };
	}
})(window, document);
