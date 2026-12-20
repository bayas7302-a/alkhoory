/* 03 · Who qualifies – chips stagger in (the "5" knob ring spins via LP.initKnobs) */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var sec = LP.q('.s-qualify');
		if (!sec) return;
		var chips = LP.qa('[data-qualify-chips] > li', sec);
		if (!LP.gsap || LP.reduced) { chips.forEach(function (c) { c.style.opacity = 1; c.style.transform = 'none'; }); return; }
		LP.io([sec], function () {
			LP.gsap.to(chips, { opacity: 1, y: 0, duration: 0.6, stagger: 0.09, delay: 0.15, ease: 'power3.out' });
		}, { threshold: 0.35 });
	});
})(window);
