/* 16 · Phone top bar + menu card.
   - After scrolling, the hero nav becomes a small fixed bar (S mark + menu button) that
     hides while scrolling down and comes back on scroll up.
   - The menu button opens a card that blooms out of the button (clip-path circle),
     then its rows fade in top to bottom. Esc / backdrop / close / any link closes it. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var nav = LP.q('[data-hnav]');
		var root = LP.q('[data-mmenu]');
		var btn = LP.q('[data-mmenu-open]');
		if (!nav || !root || !btn) return;
		var gsap = LP.gsap;
		var anim = !!gsap && !LP.reduced;
		var mq = w.matchMedia('(max-width: 767px)');
		var box = LP.q('.mmenu__box', root);
		var backdrop = LP.q('.mmenu__backdrop', root);
		var hero = LP.q('.s-hero');

		/* ---------- top bar: stick / hide on scroll down / show on scroll up ---------- */
		var lastY = w.scrollY, stuck = false, hidden = false;
		function onScroll() {
			var y = w.scrollY;
			if (!mq.matches) {
				if (stuck) { stuck = false; nav.classList.remove('is-mstuck', 'is-mhide'); }
				lastY = y; return;
			}
			var on = y > (hero ? hero.offsetTop : 0) + 90;
			if (on !== stuck) {
				stuck = on;
				nav.classList.toggle('is-mstuck', on);
				if (on && anim) gsap.fromTo(nav, { yPercent: -120, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.5, ease: 'power3.out', clearProps: 'transform,opacity' });
				if (!on) { nav.classList.remove('is-mhide'); hidden = false; }
			}
			var dy = y - lastY;
			if (Math.abs(dy) > 6) {
				var h = stuck && dy > 0 && y > 300 && !isOpen;
				if (h !== hidden) { hidden = h; nav.classList.toggle('is-mhide', h); }
				lastY = y;
			}
		}
		var tick = false;
		w.addEventListener('scroll', function () { if (!tick) { tick = true; w.requestAnimationFrame(function () { tick = false; onScroll(); }); } }, { passive: true });
		if (mq.addEventListener) mq.addEventListener('change', onScroll);
		onScroll();

		/* ---------- menu card ---------- */
		var isOpen = false, tl = null, lastFocus = null;
		function items() { return LP.qa('[data-mm-in]', root); }
		function origin() {
			var b = btn.getBoundingClientRect(), r = box.getBoundingClientRect();
			return { x: b.left + b.width / 2 - r.left, y: b.top + b.height / 2 - r.top };
		}
		function open() {
			if (isOpen) return;
			isOpen = true;
			lastFocus = d.activeElement;
			root.hidden = false;
			btn.setAttribute('aria-expanded', 'true');
			d.documentElement.style.overflow = 'hidden';
			nav.classList.remove('is-mhide'); hidden = false;
			box.focus({ preventScroll: true });
			LP.track('lp_menu_open', {});
			if (!anim) return;
			if (tl) tl.kill();
			var o = origin();
			box.style.setProperty('--mx', o.x + 'px');
			box.style.setProperty('--my', o.y + 'px');
			var from = 'circle(24px at ' + o.x + 'px ' + o.y + 'px)';
			var to = 'circle(150% at ' + o.x + 'px ' + o.y + 'px)';
			gsap.set(items(), { opacity: 0, y: 14 });
			tl = gsap.timeline()
				.fromTo(backdrop, { opacity: 0 }, { opacity: 1, duration: 0.35, ease: 'power2.out' }, 0)
				.fromTo(box, { clipPath: from, webkitClipPath: from, scale: 0.94 }, { clipPath: to, webkitClipPath: to, scale: 1, duration: 0.7, ease: 'power3.inOut', clearProps: 'clipPath,webkitClipPath,transform' }, 0)
				.to(items(), { opacity: 1, y: 0, duration: 0.45, stagger: 0.05, ease: 'power3.out', clearProps: 'opacity,transform' }, 0.28);
		}
		function close(instant) {
			if (!isOpen) return;
			isOpen = false;
			btn.setAttribute('aria-expanded', 'false');
			d.documentElement.style.overflow = '';
			var done = function () { root.hidden = true; if (gsap) gsap.set([box, backdrop].concat(items()), { clearProps: 'all' }); };
			if (tl) tl.kill();
			if (!anim || instant) { done(); }
			else {
				var o = origin();
				var to = 'circle(24px at ' + o.x + 'px ' + o.y + 'px)';
				tl = gsap.timeline({ onComplete: done })
					.to(items(), { opacity: 0, duration: 0.15, ease: 'power2.in' }, 0)
					.to(box, { clipPath: to, webkitClipPath: to, scale: 0.96, duration: 0.45, ease: 'power3.inOut' }, 0.05)
					.to(backdrop, { opacity: 0, duration: 0.35 }, 0.15);
			}
			if (!instant && lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
		}
		btn.addEventListener('click', function () { if (isOpen) close(); else open(); });
		LP.qa('[data-mmenu-close]', root).forEach(function (el) { el.addEventListener('click', function () { close(); }); });
		// links: close first (capture), then the page's own handlers scroll to the section
		root.addEventListener('click', function (e) {
			var a = e.target.closest('[data-mm-link]');
			if (!a) return;
			close(true);
			var id = a.getAttribute('data-link');
			if (id && LP.goTo) LP.goTo(id);
		}, true);
		d.addEventListener('keydown', function (e) {
			if (!isOpen) return;
			if (e.key === 'Escape') { e.preventDefault(); close(); return; }
			if (e.key !== 'Tab') return;
			var f = LP.qa('a[href],button', box).filter(function (x) { return x.offsetParent !== null; });
			if (!f.length) return;
			var first = f[0], last = f[f.length - 1];
			if (e.shiftKey && (d.activeElement === first || d.activeElement === box)) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
		});
		if (mq.addEventListener) mq.addEventListener('change', function () { if (!mq.matches) close(true); });
		// current section → highlighted row
		d.addEventListener('lp:active', function (e) {
			var id = e.detail && e.detail.id;
			LP.qa('.mmenu__link', root).forEach(function (a) { a.classList.toggle('is-active', a.getAttribute('data-link') === id); });
		});
	});
})(window, document);
