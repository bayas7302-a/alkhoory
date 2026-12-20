/* 07c · Case studies on phones: each tab's cards become a swipe carousel.
   A pager (prev / 01 of 07 / next) replaces "Load more". Every case study of every tab is
   loaded once the section comes near, so the visitor can swipe through all of them. Desktop and tablet keep the grid + Load more. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	var mq = w.matchMedia('(max-width: 767px)');

	function init() {
		var C = LP.cases;
		if (!C || init.done) return;
		init.done = true;
		var syncs = [];
		var chev = '<svg viewBox="0 0 20 20" width="20" height="20" fill="none" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		LP.qa('.s-cases__panel').forEach(function (panel) {
			var key = panel.getAttribute('data-panel');
			var grid = LP.q('.s-cases__grid', panel);
			if (!grid) return;
			var bar = d.createElement('div');
			bar.className = 's-cases__swipe';
			bar.innerHTML = '<button type="button" class="s-cases__sbtn" data-dir="-1" aria-label="Previous case study">' + chev + '</button>' +
				'<span class="s-cases__strack" aria-hidden="true"><span class="s-cases__sfill"></span></span>' +
				'<p class="s-cases__spos" aria-live="polite"><span data-spos>01</span> / <span data-stotal>01</span></p>' +
				'<button type="button" class="s-cases__sbtn s-cases__sbtn--next" data-dir="1" aria-label="Next case study">' + chev + '</button>';
			grid.parentNode.insertBefore(bar, grid.nextSibling);
			var pos = LP.q('[data-spos]', bar), tot = LP.q('[data-stotal]', bar), fill = LP.q('.s-cases__sfill', bar);
			var prev = LP.q('[data-dir="-1"]', bar), next = LP.q('[data-dir="1"]', bar);
			function pad(n) { return (n < 10 ? '0' : '') + n; }
			function step() {
				var c = grid.querySelector('.case');
				if (!c) return 1;
				return c.getBoundingClientRect().width + (parseFloat(getComputedStyle(grid).columnGap) || 12);
			}
			function index() { return Math.round(grid.scrollLeft / step()); }
			function sync() {
				if (!mq.matches) return;
				var total = Math.max(C.total(key), C.items(key).length);
				var i = Math.min(index(), total - 1);
				pos.textContent = pad(i + 1);
				tot.textContent = pad(total);
				fill.style.width = (total ? ((i + 1) / total) * 100 : 0) + '%';
				prev.disabled = i <= 0;
				next.disabled = i >= total - 1;
			}
			var ticking = false;
			grid.addEventListener('scroll', function () {
				if (!ticking) { ticking = true; w.requestAnimationFrame(function () { ticking = false; sync(); }); }
			}, { passive: true });
			bar.addEventListener('click', function (e) {
				var b = e.target.closest('[data-dir]');
				if (!b || b.disabled) return;
				var dir = parseInt(b.getAttribute('data-dir'), 10);
				var go = function () { grid.scrollTo({ left: (index() + dir) * step(), behavior: LP.reduced ? 'auto' : 'smooth' }); };
				if (dir > 0 && index() + 1 >= C.items(key).length && C.items(key).length < C.total(key)) C.loadAll(key).then(go);
				else go();
			});
			if (mq.addEventListener) mq.addEventListener('change', sync);
			d.addEventListener('lp:cases-tab', sync);
			syncs.push(sync);
			sync();
		});

		/* load everything once the section is about one screen away (phones only) */
		var loaded = false;
		function loadAll() {
			if (loaded || !mq.matches) return;
			loaded = true;
			C.tabs.forEach(function (k) { C.loadAll(k).then(function () { syncs.forEach(function (f) { f(); }); }); });
		}
		var sec = LP.q('#case-studies') || LP.q('.s-cases');
		if ('IntersectionObserver' in w && sec) {
			var io = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { io.disconnect(); loadAll(); } }, { rootMargin: '100% 0px' });
			io.observe(sec);
		} else loadAll();
		if (mq.addEventListener) mq.addEventListener('change', loadAll);
	}

	LP.ready(function () {
		if (LP.cases) init();
		else d.addEventListener('lp:cases-ready', init);
	});
})(window, document);
