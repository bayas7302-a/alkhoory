/* 13 · Client reviews – quote mark draws in when the featured card enters (wall loops are pure CSS) */
(function (w) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var feat = LP.q('[data-rev-feat]');
		if (!feat) return;
		if (LP.reduced) { feat.classList.add('is-drawn'); return; }
		LP.io([feat], function (el) { el.classList.add('is-drawn'); }, { threshold: 0.35 });
	});
})(window);
