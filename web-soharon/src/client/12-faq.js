/* 12 · FAQ – accordion, one item open at a time (height via grid-template-rows in CSS) */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	LP.ready(function () {
		var list = LP.q('[data-faq]');
		if (!list) return;
		var items = LP.qa('[data-faq-item]', list);

		function set(item, open) {
			var btn = LP.q('.s-faq__q', item);
			var panel = LP.q('.s-faq__a', item);
			item.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) panel.removeAttribute('inert'); else panel.setAttribute('inert', '');
		}

		items.forEach(function (item) {
			LP.q('.s-faq__q', item).addEventListener('click', function () {
				var open = !item.classList.contains('is-open');
				items.forEach(function (other) { if (other !== item && other.classList.contains('is-open')) set(other, false); });
				set(item, open);
			});
		});
	});
})(window, document);
