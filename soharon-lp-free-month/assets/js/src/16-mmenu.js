/* 16 · Phone top bar + menu card.
   - After the hero nav scrolls away, a lone floating menu button (top right) glides in on
     scroll up and out on scroll down.
   - The menu button opens a card that blooms out of the button (clip-path circle),
     then its rows fade in top to bottom. Esc / backdrop / close / any link closes it. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var nav = LP.q('[data-hnav]');
		var root = LP.q('[data-mmenu]');
		var btns = LP.qa('[data-mmenu-open]');
		var btn = btns[0];
		if (!nav || !root || !btn) return;
		function expanded(v) { btns.forEach(function (b) { b.setAttribute('aria-expanded', v); }); }
		var gsap = LP.gsap;
		var anim = !!gsap && !LP.reduced;
		var mq = w.matchMedia('(max-width: 767px)');
		var box = LP.q('.mmenu__box', root);
		var backdrop = LP.q('.mmenu__backdrop', root);
		var hero = LP.q('.s-hero');

		/* ---------- floating menu button: shows on scroll up once the hero nav is gone ---------- */
		var fab = LP.q('[data-mfab]');
		var lastY = w.scrollY, dirY = w.scrollY, shown = false;
		function setFab(on) {
			if (!fab || on === shown) return;
			shown = on;
			fab.classList.toggle('is-on', on);
			fab.tabIndex = on ? 0 : -1;
		}
		function onScroll() {
			var y = w.scrollY;
			if (!mq.matches) { setFab(false); lastY = dirY = y; return; }
			if (isOpen) { lastY = y; return; }
			var past = nav.getBoundingClientRect().bottom < 0;
			if (!past) { setFab(false); dirY = y; }
			else if (y > lastY) { if (y - dirY > 10) setFab(false); }
			else if (y < lastY) { if (dirY - y > 10) setFab(true); }
			// remember where the current direction started
			if ((y > lastY && dirY > lastY) || (y < lastY && dirY < lastY)) dirY = lastY;
			lastY = y;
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
			expanded('true');
			d.documentElement.style.overflow = 'hidden';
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
			expanded('false');
			d.documentElement.style.overflow = '';
			var done = function () { root.hidden = true; if (gsap) gsap.set([box, backdrop].concat(items()), { clearProps: 'all' }); };
			if (tl) tl.kill();
			if (!anim || instant) { done(); }
			else {
				// close: shrink softly toward the menu button and fade (no clip-path dot)
				var o = origin();
				box.style.setProperty('--mx', o.x + 'px');
				box.style.setProperty('--my', o.y + 'px');
				gsap.set(box, { clipPath: 'none', webkitClipPath: 'none' });
				tl = gsap.timeline({ onComplete: done })
					.to(items(), { opacity: 0, duration: 0.15, ease: 'power2.in' }, 0)
					.to(box, { opacity: 0, scale: 0.9, duration: 0.35, ease: 'power2.in' }, 0.05)
					.to(backdrop, { opacity: 0, duration: 0.3 }, 0.1);
			}
			if (!instant && lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
		}
		btns.forEach(function (b) { b.addEventListener('click', function () { if (isOpen) close(); else { btn = b; open(); } }); });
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
