/* 08 · Benefits – expanding panels (hover desktop / tap mobile), 5s auto-advance */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var root = LP.q('[data-benefits]');
		if (!root) return;
		var panels = LP.qa('.s-benefits__panel', root);
		if (panels.length < 2) return;
		var acc = w.matchMedia('(max-width: 1023px)');
		var current = Math.max(0, panels.findIndex(function (p) { return p.classList.contains('is-open'); }));
		var hoverTimer = 0;
		var state = { hover: false, focus: false, visible: false };

		function open(i, fromUser) {
			if (i === current || i < 0 || i >= panels.length) return;
			var prev = panels[current];
			prev.classList.remove('is-open');
			prev.querySelector('.s-benefits__hit').setAttribute('aria-expanded', 'false');
			var next = panels[i];
			next.classList.add('is-open');
			next.querySelector('.s-benefits__hit').setAttribute('aria-expanded', 'true');
			current = i;
			if (fromUser) LP.track('lp_benefit_open', { benefit: i + 1 });
		}

		/* paused = hovered, focused inside, out of view, or accordion layout */
		function sync() {
			var paused = state.hover || state.focus || !state.visible || acc.matches || LP.reduced;
			root.classList.toggle('is-paused', paused);
		}

		panels.forEach(function (p, i) {
			var hit = p.querySelector('.s-benefits__hit');
			hit.addEventListener('click', function () { open(i, true); });
			// desktop hover, debounced so sweeping across does not jitter
			p.addEventListener('mouseenter', function () {
				if (!LP.fine || acc.matches) return;
				clearTimeout(hoverTimer);
				hoverTimer = setTimeout(function () { open(i, true); }, 80);
			});
			p.addEventListener('mouseleave', function () { clearTimeout(hoverTimer); });
			// auto-advance: the progress bar's 5s animation ends → next panel
			var fill = p.querySelector('.s-benefits__fill');
			if (fill) fill.addEventListener('animationend', function () {
				if (LP.reduced || acc.matches || i !== current || root.classList.contains('is-paused')) return;
				open((current + 1) % panels.length, false);
			});
		});

		// arrow keys move between panels
		root.addEventListener('keydown', function (e) {
			var k = e.key;
			if (k !== 'ArrowRight' && k !== 'ArrowLeft' && k !== 'ArrowDown' && k !== 'ArrowUp') return;
			var idx = panels.indexOf(e.target.closest('.s-benefits__panel'));
			if (idx < 0) return;
			e.preventDefault();
			var n = (idx + (k === 'ArrowRight' || k === 'ArrowDown' ? 1 : -1) + panels.length) % panels.length;
			panels[n].querySelector('.s-benefits__hit').focus();
			open(n, true);
		});

		root.addEventListener('mouseenter', function () { state.hover = true; sync(); });
		root.addEventListener('mouseleave', function () { state.hover = false; sync(); });
		root.addEventListener('focusin', function () { state.focus = true; sync(); });
		root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { state.focus = false; sync(); } });
		if (acc.addEventListener) acc.addEventListener('change', sync);

		if ('IntersectionObserver' in w) {
			new IntersectionObserver(function (en) {
				state.visible = en[0].isIntersecting;
				sync();
			}, { threshold: 0.35 }).observe(root);
		} else {
			state.visible = true;
		}
		sync();
	});
})(window, document);
