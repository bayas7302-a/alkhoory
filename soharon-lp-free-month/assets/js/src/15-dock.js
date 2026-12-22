/* 15 · Bottom dock (tablet / mobile): entrance, hide on scroll down / show on scroll up,
   active item follows the section in view ('lp:active'), active pill glides with GSAP Flip. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var dock = LP.q('[data-dock]');
		if (!dock) return;
		var gsap = LP.gsap;
		var pill = LP.q('[data-dock-pill]', dock);
		var items = LP.qa('[data-dock-item]', dock);
		var mq = w.matchMedia('(max-width: 1199px)');

		/* ---------- entrance: 600ms after load ---------- */
		function enter() { setTimeout(function () { dock.classList.add('is-in'); loadFlip(); }, LP.reduced ? 0 : 600); }

		/* GSAP Flip is only needed for the pill glide on tablet / mobile: load it after the page is up. */
		var flipAsked = false;
		function loadFlip() {
			if (flipAsked || w.Flip || !gsap || LP.reduced || !mq.matches || !LP.cfg.flip) return;
			flipAsked = true;
			var go = function () {
				var s = d.createElement('script');
				s.src = LP.cfg.flip;
				s.async = true;
				s.onload = function () { if (w.Flip) gsap.registerPlugin(w.Flip); };
				d.head.appendChild(s);
			};
			if (w.requestIdleCallback) w.requestIdleCallback(go, { timeout: 2000 }); else setTimeout(go, 200);
		}
		if (mq.addEventListener) mq.addEventListener('change', loadFlip);
		if (d.readyState === 'complete') enter(); else w.addEventListener('load', enter);

		/* ---------- hide on scroll down, show on scroll up ---------- */
		var lastY = w.scrollY, hidden = false, lockUntil = 0, ticking = false;
		function setHidden(h) {
			if (h === hidden) return;
			hidden = h;
			dock.classList.toggle('is-hidden', h);
		}
		function onScroll() {
			ticking = false;
			var y = w.scrollY, dy = y - lastY;
			if (Math.abs(dy) < 6) return;
			lastY = y;
			if (!mq.matches || Date.now() < lockUntil) return;
			setHidden(false); // the dock stays on screen (it is the tablet/mobile header)
		}
		w.addEventListener('scroll', function () {
			if (!ticking) { ticking = true; w.requestAnimationFrame(onScroll); }
		}, { passive: true });
		// keyboard users: never keep a focused dock off-screen
		dock.addEventListener('focusin', function () { setHidden(false); });
		// keep the dock visible while a dock link scrolls the page
		dock.addEventListener('click', function (e) {
			if (e.target.closest('a')) { lockUntil = Date.now() + 1200; setHidden(false); }
		});

		/* ---------- active item + gliding pill ---------- */
		var current = null;
		var preferred = {}; // section id → last clicked item key (Portfolio vs Case Studies)
		items.forEach(function (a) {
			a.addEventListener('click', function () { preferred[a.getAttribute('data-dock-sec')] = a.getAttribute('data-dock-item'); if (LP.goTo) LP.goTo(a.getAttribute('data-dock-sec')); else activate(a.getAttribute('data-dock-sec')); });
		});
		function itemFor(sec) {
			if (!sec) return null;
			var key = preferred[sec];
			var el = key && LP.q('[data-dock-item="' + key + '"]', dock);
			if (el && el.getAttribute('data-dock-sec') === sec) return el;
			// default: the item whose own key matches the section, else the first mapped one
			return LP.q('[data-dock-item="' + sec + '"]', dock) || LP.q('[data-dock-sec="' + sec + '"]', dock);
		}
		function activate(sec) {
			var el = itemFor(sec);
			if (el === current) return;
			var Flip = w.Flip;
			var animate = !!(gsap && Flip && !LP.reduced && current && el && mq.matches && !hidden);
			var state = animate ? Flip.getState([pill].concat(items)) : null;
			items.forEach(function (a) {
				var on = a === el;
				a.classList.toggle('is-active', on);
				if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
			});
			if (el) {
				el.appendChild(pill);
				pill.classList.add('is-on');
			} else {
				pill.classList.remove('is-on');
			}
			current = el;
			if (state) {
				Flip.from(state, { targets: [pill].concat(items), duration: 0.55, ease: 'power3.inOut', scale: false, simple: true });
			}
		}
		d.addEventListener('lp:active', function (e) {
			activate(e.detail && e.detail.id);
		});
		d.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-open-form]') && !e.target.closest('[data-dock-item]')) { if (LP.goTo) LP.goTo('get-quote'); else activate('get-quote'); } });
	});
})(window, document);
