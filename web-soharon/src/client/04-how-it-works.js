/* 04 · How it works – cards stagger in, outlined step numbers draw their stroke */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var sec = LP.q('.s-how');
		if (!sec) return;
		var list = LP.q('[data-how-steps]', sec);
		var cards = LP.qa('.hstep', list);
		var nums = LP.qa('.hstep__big', list);
		if (!LP.gsap || LP.reduced) { nums.forEach(function (n) { n.classList.add('is-drawn'); }); return; }
		LP.gsap.set(cards, { opacity: 0, y: 40 });
		LP.io([list], function () {
			LP.gsap.to(cards, { opacity: 1, y: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out', clearProps: 'transform' });
			nums.forEach(function (n, i) { setTimeout(function () { n.classList.add('is-drawn'); }, 350 + i * 160); });
		}, { threshold: 0.25 });
	});
})(window);
