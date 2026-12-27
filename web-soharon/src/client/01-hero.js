/* 01 · Hero – intro timeline, sticky nav, lead form + slide to submit */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var hero = LP.q('.s-hero');
		if (!hero) return;
		var gsap = LP.gsap;

		/* ---------- intro ---------- */
		if (!gsap || LP.reduced) hero.classList.add('is-ready');
		if (gsap && !LP.reduced) {
			var tl = gsap.timeline({ delay: 0.1, onComplete: function () { hero.classList.add('is-ready'); gsap.set(hero.querySelectorAll('[data-hero-in],[data-hero-mask],[data-hero-mask] .mline__in,.lead,.s-hero__logos li'), { clearProps: 'all' }); } });
			var small = w.innerWidth < 768;
			if (small) tl.to(hero.querySelector('[data-hero-mask]'), { opacity: 1, y: 0, duration: 0.8 });
			else tl.to(hero.querySelectorAll('[data-hero-mask] .mline__in'), { y: 0, yPercent: 0, duration: 0.9, stagger: 0.12, ease: 'power4.out' });
			tl.to(hero.querySelectorAll('.s-hero__head [data-hero-in]'), { opacity: 1, y: 0, duration: 0.7, stagger: 0.08 }, '-=0.45')
				.to(hero.querySelector('.lead'), { opacity: 1, x: 0, filter: 'blur(0px)', duration: 1.1, ease: 'power3.out' }, 0.25)
				.to(hero.querySelector('.s-hero__trust'), { opacity: 1, y: 0, duration: 0.7 }, '-=0.6')
				.to(hero.querySelectorAll('.s-hero__logos li'), { opacity: 1, duration: 0.6, stagger: 0.1 }, '-=0.4');
			// ribbon parallax: moves 10% slower than the scroll
			if (w.ScrollTrigger) {
				gsap.to(hero.querySelector('.s-hero__ribbon'), { yPercent: 10, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
			}
		}

		/* ---------- "claim" buttons → form ---------- */
		d.addEventListener('click', function (e) {
			var b = e.target.closest && e.target.closest('[data-open-form], a[href="#get-quote"]');
			if (!b) return;
			var target = d.getElementById('get-quote');
			if (!target) return;
			e.preventDefault();
			// desktop: the form sits in the hero → go to the top of the page; smaller screens: centre the form
			if (w.matchMedia('(min-width: 1200px)').matches) LP.scrollTo(0);
			else LP.scrollTo(target, Math.max(24, (w.innerHeight - target.offsetHeight) / 2));
			var name = d.getElementById('lp-name');
			if (name) setTimeout(function () { name.focus({ preventScroll: true }); }, LP.reduced ? 0 : 700);
		});

		initNav(hero);
		initLead(hero);
	});

	/* ==========================================================================
	   Desktop nav: sticky compact pill + active link dot + sliding underline
	   ========================================================================== */
	function initNav(hero) {
		var nav = LP.q('[data-hnav]', hero);
		if (!nav) return;
		var gsap = LP.gsap;
		var ind = LP.q('.hnav__ind', nav);
		var links = LP.qa('.hnav__links a', nav);
		var desk = w.matchMedia('(min-width: 1200px)');
		var stuck = false;

		function setStuck(on) {
			if (on === stuck) return;
			stuck = on;
			nav.classList.toggle('is-stuck', on);
			if (gsap && !LP.reduced && on) gsap.fromTo(nav, { y: -90, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'power3.out' });
			if (gsap && !on) gsap.set(nav, { clearProps: 'transform,opacity' });
			w.requestAnimationFrame(function () { moveInd(true); });
		}
		function onScroll() {
			setStuck(desk.matches && w.scrollY > hero.offsetTop + 140);
		}
		w.addEventListener('scroll', onScroll, { passive: true });
		desk.addEventListener ? desk.addEventListener('change', onScroll) : desk.addListener(onScroll);
		onScroll();

		/* active = section in view (set by 'lp:active'), or Get Quote after a click on it.
		   The glass pill marks the active link; hovering a link slides the same pill there. */
		var active = null, hover = null;
		function target() { return hover || (active && LP.q('.hnav__links a[data-link="' + active + '"]', nav)); }
		function moveInd(instant) {
			if (!ind) return;
			var a = target();
			ind.classList.toggle('is-hover', !!hover && hover.getAttribute('data-link') !== active);
			if (!a) { ind.style.opacity = 0; return; }
			var x = a.offsetLeft, wd = a.offsetWidth;
			if (gsap && !instant && !LP.reduced && ind.style.opacity !== '0' && ind.style.opacity !== '') {
				gsap.to(ind, { x: x, width: wd, duration: 0.45, ease: 'power3.out', overwrite: true });
			} else {
				if (gsap) gsap.set(ind, { x: x, width: wd }); else { ind.style.width = wd + 'px'; ind.style.transform = 'translateX(' + x + 'px)'; }
			}
			ind.style.opacity = 1;
		}
		function setActive(id) {
			active = id;
			links.forEach(function (a) {
				var on = a.getAttribute('data-link') === id;
				a.classList.toggle('is-active', on);
				if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
			});
			moveInd(false);
		}
		links.forEach(function (a) {
			a.addEventListener('mouseenter', function () { hover = a; moveInd(false); });
			a.addEventListener('focus', function () { hover = a; moveInd(false); });
			a.addEventListener('blur', function () { hover = null; moveInd(false); });
			a.addEventListener('click', function () { var id = a.getAttribute('data-link'); if (LP.goTo) LP.goTo(id); else setActive(id); });
		});
		var list = LP.q('.hnav__links', nav);
		if (list) list.addEventListener('mouseleave', function () { hover = null; moveInd(false); });
		d.addEventListener('lp:active', function (e) { setActive(e.detail.id); });
		d.addEventListener('click', function (e) {
			if (e.target.closest && e.target.closest('[data-open-form]') && !e.target.closest('.hnav__links')) { if (LP.goTo) LP.goTo('get-quote'); else setActive('get-quote'); }
		});
		w.addEventListener('resize', function () { moveInd(true); });
	}

	/* ==========================================================================
	   Lead form
	   ========================================================================== */
	function initLead(hero) {
		var wrap = LP.q('[data-lead]', hero);
		var form = LP.q('[data-lead-form]', hero);
		if (!form) return;
		var gsap = LP.gsap;
		d.documentElement.classList.add('lp-seg-js');

		/* --- segmented controls: the glass pill slides to the chosen option --- */
		LP.qa('[data-seg]', form).forEach(function (seg) {
			var pill = LP.q('.seg__pill', seg);
			function place(animate) {
				var checked = LP.q('input:checked', seg);
				seg.classList.toggle('has-value', !!checked);
				if (!checked) return;
				var lab = checked.parentNode;
				var x = lab.offsetLeft - 4, wd = lab.offsetWidth;
				if (gsap && animate && !LP.reduced) gsap.to(pill, { x: x, width: wd, duration: 0.35, ease: 'power3.inOut' });
				else { pill.style.transform = 'translateX(' + x + 'px)'; pill.style.width = wd + 'px'; }
			}
			seg.addEventListener('change', function () { place(true); clearErr(seg.closest('[data-field]')); });
			w.addEventListener('resize', function () { place(false); });
			place(false);
			if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { place(false); });
		});

		/* --- phone: digits + spaces only --- */
		var phone = LP.q('#lp-phone', form);
		phone.addEventListener('input', function () {
			var v = phone.value.replace(/[^\d ]/g, '').replace(/^0+/, '');
			if (v !== phone.value) phone.value = v;
		});
		LP.qa('input', form).forEach(function (i) { i.addEventListener('input', function () { clearErr(i.closest('[data-field]')); }); });

		function clearErr(f) { if (f) { f.classList.remove('is-invalid'); var e = LP.q('.lead__err', f); if (e) e.textContent = ''; } }
		function setErr(key, msg) {
			var f = LP.q('[data-field="' + key + '"]', form);
			if (!f) return;
			f.classList.add('is-invalid');
			LP.q('.lead__err', f).textContent = msg;
		}
		/* web_form_start: first interaction with any field */
		var started = false;
		form.addEventListener('focusin', function () { if (!started) { started = true; LP.track('web_form_start', { form_location: 'hero' }); } });
		form.addEventListener('change', function () { if (!started) { started = true; LP.track('web_form_start', { form_location: 'hero' }); } });

		function val(fd, k) { return (fd.get(k) || '').toString().trim(); }
		function values() {
			var fd = new FormData(form);
			return {
				name: val(fd, 'name'), company: val(fd, 'company'), phone: val(fd, 'phone'), email: val(fd, 'email'),
				service: val(fd, 'service'), budget: val(fd, 'budget'), start: val(fd, 'start'), website: val(fd, 'website')
			};
		}
		var MSG = { service: 'Please choose what you need', budget: 'Please choose your budget', start: 'Please choose when to start' };
		function validate(v) {
			var ok = true;
			LP.qa('[data-field]', form).forEach(clearErr);
			if (v.name.length < 2) { setErr('name', 'Please enter your full name.'); ok = false; }
			if (v.company.length < 2) { setErr('company', 'Please enter your company name.'); ok = false; }
			var digits = v.phone.replace(/\D/g, '').replace(/^0+/, '').replace(/^971/, '');
			if (!/^5\d{8}$/.test(digits)) { setErr('phone', 'Please enter a UAE mobile, e.g. 50 123 4567.'); ok = false; }
			if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.email)) { setErr('email', 'Please enter a valid email.'); ok = false; }
			['service', 'budget', 'start'].forEach(function (k) { if (!v[k]) { setErr(k, MSG[k]); ok = false; } });
			return ok;
		}

		/* --- slide to submit --- */
		var slide = LP.q('[data-slide]', form);
		var handle = LP.q('[data-slide-handle]', slide);
		var knob = LP.q('.knob', handle);
		var x = 0, max = 0, dragging = false, startX = 0, startPos = 0, locked = false;
		function measure() { max = slide.clientWidth - handle.offsetWidth - 12; }
		function setX(v) {
			x = Math.max(0, Math.min(max, v));
			slide.style.setProperty('--x', x + 'px');
			slide.style.setProperty('--p', max ? (x / max).toFixed(3) : 0);
		}
		function springBack() {
			if (gsap && !LP.reduced) {
				var o = { v: x };
				gsap.to(o, { v: 0, duration: 0.6, ease: 'elastic.out(1, 0.55)', onUpdate: function () { setX(o.v); } });
			} else setX(0);
		}
		function shake() {
			if (!gsap || LP.reduced) { setX(0); return; }
			var o = { v: x };
			gsap.timeline()
				.to(o, { v: 0, duration: 0.25, ease: 'power2.out', onUpdate: function () { setX(o.v); } })
				.to(knob, { x: 8, duration: 0.06, repeat: 5, yoyo: true, ease: 'sine.inOut' })
				.to(knob, { x: 0, duration: 0.2, ease: 'elastic.out(1,0.4)', clearProps: 'transform' });
		}
		handle.addEventListener('pointerdown', function (e) {
			if (locked) return;
			measure();
			dragging = true; startX = e.clientX; startPos = x;
			handle.setPointerCapture(e.pointerId);
			if (gsap) { gsap.killTweensOf(knob); gsap.set(knob, { clearProps: 'transform' }); }
		});
		handle.addEventListener('pointermove', function (e) { if (dragging) setX(startPos + e.clientX - startX); });
		function release() {
			if (!dragging) return;
			dragging = false;
			if (max && x / max >= 0.85) {
				if (gsap && !LP.reduced) { var o = { v: x }; gsap.to(o, { v: max, duration: 0.2, ease: 'power2.out', onUpdate: function () { setX(o.v); }, onComplete: submit }); }
				else { setX(max); submit(); }
			} else springBack();
		}
		handle.addEventListener('pointerup', release);
		handle.addEventListener('pointercancel', release);
		handle.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); measure(); setX(max); submit(); }
		});
		form.addEventListener('submit', function (e) { e.preventDefault(); measure(); setX(max); submit(); });
		w.addEventListener('resize', function () { if (!locked) { measure(); setX(0); } });

		var formErr = LP.q('.lead__formerr', form);
		function submit() {
			if (locked) return;
			var v = values();
			formErr.classList.remove('is-on');
			if (!validate(v)) {
				shake();
				var first = LP.q('.is-invalid input:not([type=radio]), .is-invalid input', form);
				if (first) first.focus({ preventScroll: true });
				return;
			}
			locked = true;
			slide.classList.add('is-busy');
			LP.q('.slide__done', slide).textContent = 'Sending…';
			LP.knobSpeed(knob, 3.3);
			var meta = LP.attribution ? LP.attribution() : {};
			for (var k in meta) v[k] = meta[k];
			v.t = Date.now() - LP.t0;
			post(v).then(function (res) {
				success(v);
			}).catch(function (err) {
				locked = false;
				slide.classList.remove('is-busy');
				LP.knobSpeed(knob, 1);
				if (err && err.fields) { Object.keys(err.fields).forEach(function (k) { setErr(k, err.fields[k]); }); }
				formErr.textContent = (err && err.message) || 'Something went wrong. Please try again or WhatsApp us.';
				formErr.classList.add('is-on');
				shake();
			});
		}

		function post(v) {
			return fetch((LP.cfg.api || '/api/') + 'lead', {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(v)
			}).then(function (r) {
				return r.json().catch(function () { return {}; }).then(function (j) {
					if (r.ok && j.ok) return j;
					throw { message: j.message, fields: j.fields };
				});
			});
		}

		function success(v) {
			LP.track('web_form_lead', { service: v.service, budget: v.budget, start_time: v.start, landing_page: v.landing_page, user_data: { email: v.email, phone_number: '+971' + v.phone.replace(/\D/g, '').replace(/^0+/, '').replace(/^971/, '') } });
			slide.classList.remove('is-busy');
			LP.knobSpeed(knob, 1);
			LP.q('.slide__done', slide).textContent = 'Request received!';
			var name = LP.q('[data-lead-name]', wrap);
			name.textContent = v.name.split(' ')[0];
			var panel = LP.q('[data-lead-success]', wrap);
			var check = LP.q('.slide__check path', slide);
			var arrow = LP.q('.slide__arrow', slide);
			// thank-you message stays for about 1 s, then the thank-you page
			function goThanks() { setTimeout(function () { w.location.href = (LP.cfg.thanks || '/thank-you/') + '?n=' + encodeURIComponent(v.name.split(' ')[0]); }, 1000); }
			if (!gsap || LP.reduced) {
				slide.classList.add('is-done');
				form.hidden = true; panel.hidden = false;
				LP.q('.lead__check path', panel).style.strokeDashoffset = 0;
				LP.q('.lead__stitle', panel).focus();
				goThanks();
				return;
			}
			var tl = gsap.timeline({ onComplete: goThanks });
			tl.to(arrow, { opacity: 0, scale: 0.5, duration: 0.15 })
				.to(check, { strokeDashoffset: 0, duration: 0.3, ease: 'power2.out' }, '-=0.05')
				.add(function () { burst(handle); slide.classList.add('is-done'); }, '-=0.2')
				.to({}, { duration: 0.25 })
				.to(form, { opacity: 0, duration: 0.25, ease: 'power1.in' })
				.add(function () {
					var h = wrap.offsetHeight;
					form.hidden = true; panel.hidden = false;
					panel.style.minHeight = h + 'px';
				})
				.fromTo(panel, { opacity: 0 }, { opacity: 1, duration: 0.3, ease: 'power1.out' })
				.fromTo(LP.q('.lead__check', panel), { scale: 0.7, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.4, ease: 'back.out(2)' }, '-=0.2')
				.to(LP.q('.lead__check path', panel), { strokeDashoffset: 0, duration: 0.35, ease: 'power2.out' }, '-=0.2')
				.fromTo(LP.qa('.lead__stitle,.lead__stext,.lead__wa', panel), { opacity: 0 }, { opacity: 1, duration: 0.3, stagger: 0.05 }, '-=0.3')
				.add(function () { LP.q('.lead__stitle', panel).focus({ preventScroll: true }); });
		}

		/* ring burst + a few soft particles from the knob */
		function burst(el) {
			var gsap = LP.gsap;
			var r = el.getBoundingClientRect();
			var cx = r.left + r.width / 2, cy = r.top + r.height / 2;
			var sr = slide.getBoundingClientRect();
			for (var i = 0; i < 2; i++) {
				var ring = d.createElement('span');
				ring.className = 'slide__ring';
				ring.style.left = (cx - sr.left - 25) + 'px';
				ring.style.top = (cy - sr.top - 25) + 'px';
				slide.appendChild(ring);
				gsap.fromTo(ring, { scale: 1, opacity: 0.9 }, { scale: 2.4, opacity: 0, duration: 0.8, delay: i * 0.14, ease: 'power2.out', onComplete: ring.remove.bind(ring) });
			}
			var n = 12, colors = ['#EC3424', '#FF6F62', '#FF8A78', '#FFB4A8'];
			for (var j = 0; j < n; j++) {
				var p = d.createElement('span');
				p.className = 'slide__dot';
				p.style.left = (cx - 3) + 'px';
				p.style.top = (cy - 3) + 'px';
				p.style.background = colors[j % colors.length];
				d.body.appendChild(p);
				var ang = (Math.PI * 2 * j) / n + Math.random() * 0.4;
				var dist = 40 + Math.random() * 50;
				gsap.timeline({ onComplete: p.remove.bind(p) })
					.to(p, { x: Math.cos(ang) * dist, y: Math.sin(ang) * dist - 20, duration: 0.45, ease: 'power2.out' })
					.to(p, { y: '+=' + (40 + Math.random() * 30), opacity: 0, scale: 0.4, duration: 0.45, ease: 'power1.in' });
			}
		}
	}
})(window, document);
