/* 10 · Our approach – process line draws with scroll (scrub), dots light, reached card highlights */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var sec = LP.q('.s-approach');
		var flow = sec && LP.q('[data-approach]', sec);
		if (!flow) return;
		var gsap = LP.gsap;
		var ST = w.ScrollTrigger;
		if (!gsap || !ST || LP.reduced) return; // static Figma state

		var line = LP.q('.s-approach__line', flow);
		var steps = LP.qa('.s-approach__step', flow);
		var cards = steps.map(function (s) { return s.querySelector('.s-approach__card'); });
		var vert = w.matchMedia('(max-width: 1199px)');
		var marks = [];
		var reached = -1;

		sec.classList.add('is-armed');

		/* where each dot sits along the line (0–1) */
		function measure() {
			var dots = steps.map(function (s) { return s.querySelector('.s-approach__dot'); });
			if (vert.matches) {
				// line runs from the first to the last dot centre
				var fr = flow.getBoundingClientRect();
				var a = dots[0].getBoundingClientRect();
				var b = dots[dots.length - 1].getBoundingClientRect();
				line.style.top = (a.top + a.height / 2 - fr.top) + 'px';
				line.style.height = Math.max(0, b.top - a.top) + 'px';
			} else {
				line.style.top = '';
				line.style.height = '';
			}
			var lr = line.getBoundingClientRect();
			marks = dots.map(function (dot) {
				var r = dot.getBoundingClientRect();
				var v = vert.matches ? (r.top + r.height / 2 - lr.top) / (lr.height || 1) : (r.left + r.width / 2 - lr.left) / (lr.width || 1);
				return Math.max(0, Math.min(1, v));
			});
		}

		function update(p) {
			flow.style.setProperty('--p', p.toFixed(4));
			var idx = 0;
			for (var i = 0; i < marks.length; i++) if (p >= marks[i] - 0.001) idx = i;
			steps.forEach(function (s, i) { s.classList.toggle('is-lit', p >= marks[i] - 0.001 || i === 0); });
			if (idx !== reached) {
				reached = idx;
				steps.forEach(function (s, i) { s.classList.toggle('is-active', i === idx); });
			}
		}

		measure();
		update(0);

		var st = ST.create({
			trigger: flow,
			start: function () { return vert.matches ? 'top 70%' : 'top 85%'; },
			end: function () { return vert.matches ? 'bottom 60%' : 'bottom 75%'; },
			scrub: 0.6,
			invalidateOnRefresh: true,
			onRefresh: function (self) { measure(); update(self.progress); },
			onUpdate: function (self) { update(self.progress); }
		});

		/* cards fade up with a stagger, once */
		gsap.set(cards, { opacity: 0, y: 30 });
		LP.io([flow], function () {
			gsap.to(cards, { opacity: 1, y: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out', clearProps: 'transform' });
		}, { threshold: 0.15 });

		if (vert.addEventListener) vert.addEventListener('change', function () { ST.refresh(); });
		w.addEventListener('load', function () { measure(); update(st.progress); });
	});
})(window, document);
