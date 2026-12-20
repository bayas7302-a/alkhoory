/* 06 · What we manage – bento cards reveal on scroll (float + hover in CSS) */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var bento = LP.q('.s-manage [data-manage-bento]');
		if (!bento || !LP.gsap || LP.reduced) return;
		var cards = LP.qa('.mcard', bento);
		LP.gsap.set(cards, { opacity: 0, y: 48, scale: 0.97 });
		cards.forEach(function (c, i) {
			LP.io([c], function () {
				LP.gsap.to(c, { opacity: 1, y: 0, scale: 1, duration: 0.9, delay: (i % 3) * 0.1, ease: 'power3.out', clearProps: 'transform' });
			}, { threshold: 0.2 });
		});
	});
})(window);
