/* 11 · Satisfaction – 96% counter + 72-tick dial in sync, marker pop, red thread (scrub) with check nodes */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var sec = LP.q('.s-sat');
		if (!sec) return;
		var gsap = LP.gsap;
		if (!gsap || LP.reduced) return; // server markup = final state
		initDial(sec, gsap);
		initThread(sec, gsap);
	});

	/* ---------- dial: ticks light one by one with the counter (3.2s) ---------- */
	function initDial(sec, gsap) {
		var card = LP.q('[data-sat-dial]', sec);
		if (!card) return;
		var num = LP.q('[data-count]', card);
		var ticks = LP.qa('.s-sat__tick.is-lit', card);
		var marker = LP.q('.s-sat__marker', card);
		var target = num ? parseFloat(num.getAttribute('data-count')) : 96;
		card.classList.add('is-armed');
		if (num && !LP.noCount) num.textContent = '0';

		LP.io([num || card], function () {
			var shown = 0;
			if (num) LP.countUp(num, { duration: 3.2 });
			var o = { v: 0 };
			gsap.to(o, {
				v: target, duration: 3.2, ease: 'power2.out',
				onUpdate: function () {
					var n = Math.round((o.v / target) * ticks.length);
					while (shown < n) ticks[shown++].classList.add('on');
				},
				onComplete: function () {
					ticks.forEach(function (t) { t.classList.add('on'); });
					gsap.fromTo(marker, { scale: 0, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.55, ease: 'back.out(3)' });
				}
			});
		}, { threshold: 0.4 });
	}

	/* ---------- promises: thread draws top → bottom, nodes pop when reached ---------- */
	function initThread(sec, gsap) {
		var wrap = LP.q('[data-sat-thread]', sec);
		var ST = w.ScrollTrigger;
		if (!wrap || !ST) return;
		var thread = LP.q('.s-sat__thread', wrap);
		var items = LP.qa('.s-sat__item', wrap);
		var marks = [];
		sec.classList.add('is-armed');

		function measure() {
			var tr = thread.getBoundingClientRect();
			marks = items.map(function (it) {
				var n = it.querySelector('.s-sat__node').getBoundingClientRect();
				return Math.max(0, Math.min(1, (n.top + n.height / 2 - tr.top) / (tr.height || 1)));
			});
		}
		function update(p) {
			wrap.style.setProperty('--p', p.toFixed(4));
			items.forEach(function (it, i) { it.classList.toggle('is-reached', p > 0.002 && p >= marks[i] - 0.001); });
		}
		measure();
		update(0);
		ST.create({
			trigger: wrap,
			start: 'top 75%',
			end: 'bottom 55%',
			scrub: 0.5,
			invalidateOnRefresh: true,
			onRefresh: function (self) { measure(); update(self.progress); },
			onUpdate: function (self) { update(self.progress); }
		});
	}
})(window, document);
