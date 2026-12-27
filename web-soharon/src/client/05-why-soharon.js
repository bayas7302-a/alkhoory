/* 05 · Why Soharon – counters (6+, 60+, 1k+, 30 days), then the red dashes grow */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var list = LP.q('.s-why [data-why-stats]');
		if (!list) return;
		var stats = LP.qa('.wstat', list);
		if (!LP.gsap || LP.reduced) { stats.forEach(function (s) { LP.q('.wstat__dash', s).classList.add('is-in'); }); return; }
		if (!LP.noCount) stats.forEach(function (s) { LP.q('[data-count]', s).textContent = '0'; });
		LP.io([list], function () {
			stats.forEach(function (s, i) {
				var dash = LP.q('.wstat__dash', s);
				LP.countUp(LP.q('[data-count]', s), { delay: i * 0.12, onComplete: function () { dash.classList.add('is-in'); } });
			});
		}, { threshold: 0.4 });
	});
})(window);
