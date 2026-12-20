/* 14 · Footer – outlined wordmark draws in on enter + mouse parallax (±10px, fine pointers only) */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var footer = LP.q('[data-footer]');
		var mark = footer && LP.q('[data-footer-mark]', footer);
		if (!mark) return;
		if (LP.reduced) { mark.classList.add('is-drawn'); return; }
		LP.io([footer], function () { mark.classList.add('is-drawn'); }, { threshold: 0.25 });

		var gsap = LP.gsap;
		if (!gsap || !LP.fine) return;
		var xTo = gsap.quickTo(mark, 'x', { duration: 1.2, ease: 'power3.out' });
		var yTo = gsap.quickTo(mark, 'y', { duration: 1.2, ease: 'power3.out' });
		footer.addEventListener('mousemove', function (e) {
			var r = footer.getBoundingClientRect();
			var dx = (e.clientX - (r.left + r.width / 2)) / (r.width / 2);
			var dy = (e.clientY - (r.top + r.height / 2)) / (r.height / 2);
			xTo(Math.max(-1, Math.min(1, dx)) * 10);
			yTo(Math.max(-1, Math.min(1, dy)) * 10);
		});
		footer.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
	});
})(window);
