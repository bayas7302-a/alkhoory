/* 07 · Portfolio – type tabs, industry chips, load more (client-side; data in #pf-data). */
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var sec = LP.q('.s-port');
		var raw = d.getElementById('pf-data');
		if (!sec || !raw) return;
		var cfg = JSON.parse(raw.textContent);
		var sites = cfg.sites, PAGE = cfg.page;
		var grid = LP.q('[data-pf-grid]', sec), empty = LP.q('[data-pf-empty]', sec);
		var more = LP.q('[data-pf-more]', sec), loadBtn = LP.q('[data-pf-load]', sec);
		var bar = LP.q('[data-pf-bar]', sec), count = LP.q('[data-pf-count]', sec);
		var knobTpl = LP.q('.pcard__knob', grid);
		var state = { type: 'all', ind: '', shown: PAGE };

		function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
		function icon(name) { var el = LP.q('.pcard__' + name + ' svg', grid); return el ? el.outerHTML : ''; }
		var ICON_DOMAIN = icon('domain'), ICON_ARROW = icon('visit');

		/* mirrors SiteCard() in src/sections/Portfolio.tsx */
		function card(s, dark) {
			var a = d.createElement('article');
			a.className = 'pcard' + (dark ? ' pcard--dark' : '');
			a.setAttribute('data-type', s.type);
			a.setAttribute('data-industry', s.industry);
			var media = s.screenshot
				? '<img src="' + esc(s.screenshot) + '" width="1600" height="1012" alt="' + esc(s.name + ' website designed by Soharon, ' + cfg.alt) + '" class="pcard__shot" loading="lazy" decoding="async">'
				: '<span class="pcard__ph" aria-hidden="true">' + esc(s.domain) + '</span>';
			a.innerHTML = '<div class="pcard__media">' + media + '<span class="pcard__overlay" aria-hidden="true"></span><span class="pcard__glow" aria-hidden="true"></span>' +
				'<span class="pcard__chip">' + esc(s.category) + '</span><span class="pcard__live"><i aria-hidden="true"></i>Live</span></div>' +
				'<div class="pcard__body"><div class="pcard__tb"><h3 class="pcard__name">' + esc(s.name) + '</h3><p class="pcard__domain">' + ICON_DOMAIN + esc(s.domain) + '</p></div>' +
				'<div class="pcard__row"><p class="pcard__desc">' + esc(s.description) + '</p></div>' +
				'<div class="pcard__foot"><ul class="pcard__tags"><li>' + esc(s.platform) + '</li><li>' + esc(s.siteType) + '</li></ul>' +
				'<a class="pcard__visit" href="' + esc(s.url) + '" target="_blank" rel="noopener" data-track="portfolio" data-track-loc="card" data-domain="' + esc(s.domain) + '">Visit site' + ICON_ARROW + '<span class="lp-sr"> ' + esc(s.name) + ' (opens in a new tab)</span></a></div></div>';
			if (knobTpl) LP.q('.pcard__row', a).appendChild(knobTpl.cloneNode(true));
			return a;
		}

		function list() {
			return sites.filter(function (s) {
				if (state.type !== 'all' && s.type !== state.type) return false;
				if (state.ind && s.industry !== state.ind) return false;
				return true;
			});
		}

		function render(animate) {
			var items = list();
			var shown = items.slice(0, state.shown);
			var filtered = state.type !== 'all' || state.ind;
			var go = function () {
				grid.innerHTML = '';
				grid.classList.add('is-drawn');
				shown.forEach(function (s, i) {
					var c = card(s, i === 0 && !filtered);
					if (animate) c.classList.add('is-out');
					grid.appendChild(c);
				});
				if (LP.splitLabels) LP.splitLabels(grid);
				if (animate) w.requestAnimationFrame(function () { w.requestAnimationFrame(function () {
					LP.qa('.pcard', grid).forEach(function (c, i) { c.style.transitionDelay = Math.min(i, 8) * 25 + 'ms'; c.classList.remove('is-out'); setTimeout(function () { c.style.transitionDelay = ''; }, 600); });
				}); });
				empty.hidden = items.length > 0;
				more.hidden = items.length <= shown.length;
				bar.style.width = (items.length ? shown.length / items.length * 100 : 100) + '%';
				count.textContent = filtered ? 'Showing ' + shown.length + ' of ' + items.length + ' sites' : (shown.length <= PAGE ? 'Showing ' + shown.length + ' featured sites' : 'Showing ' + shown.length + ' of ' + items.length + ' sites');
				if (w.ScrollTrigger) w.ScrollTrigger.refresh();
			};
			if (!animate || LP.reduced) { go(); return; }
			LP.qa('.pcard', grid).forEach(function (c) { c.classList.add('is-out'); });
			setTimeout(go, 180);
		}

		/* type tabs */
		LP.qa('[data-pf-type]', sec).forEach(function (b) {
			b.addEventListener('click', function () {
				var t = b.getAttribute('data-pf-type');
				if (t === state.type) return;
				state.type = t; state.shown = PAGE;
				LP.qa('[data-pf-type]', sec).forEach(function (x) { var on = x === b; x.classList.toggle('is-active', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
				LP.track('portfolio_filter', { filter_type: 'type', filter_value: t });
				render(true);
			});
		});

		/* industry chips (click again to clear) */
		LP.qa('[data-pf-ind]', sec).forEach(function (b) {
			b.addEventListener('click', function () {
				var v = b.getAttribute('data-pf-ind');
				state.ind = state.ind === v ? '' : v; state.shown = PAGE;
				LP.qa('[data-pf-ind]', sec).forEach(function (x) { var on = x.getAttribute('data-pf-ind') === state.ind; x.classList.toggle('is-active', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
				LP.track('portfolio_filter', { filter_type: 'industry', filter_value: state.ind || 'all' });
				render(true);
			});
		});

		/* chip scroller arrows */
		var track = LP.q('[data-pf-track]', sec), scroller = track.parentNode;
		var arrows = LP.qa('[data-pf-dir]', sec);
		function edges() {
			var max = track.scrollWidth - track.clientWidth - 2;
			arrows[0].disabled = track.scrollLeft <= 2;
			arrows[1].disabled = track.scrollLeft >= max;
			scroller.classList.toggle('is-end', track.scrollLeft >= max);
		}
		arrows.forEach(function (a) {
			a.addEventListener('click', function () { track.scrollBy({ left: +a.getAttribute('data-pf-dir') * track.clientWidth * 0.7, behavior: LP.reduced ? 'auto' : 'smooth' }); });
		});
		track.addEventListener('scroll', edges, { passive: true });
		w.addEventListener('resize', edges);
		edges();

		/* load more */
		loadBtn.addEventListener('click', function () {
			var before = state.shown;
			state.shown += PAGE;
			var items = list();
			items.slice(before, state.shown).forEach(function (s) {
				var c = card(s, false);
				c.classList.add('is-out');
				grid.appendChild(c);
			});
			if (LP.splitLabels) LP.splitLabels(grid);
			w.requestAnimationFrame(function () { w.requestAnimationFrame(function () {
				LP.qa('.pcard.is-out', grid).forEach(function (c, i) { c.style.transitionDelay = i * 40 + 'ms'; c.classList.remove('is-out'); });
			}); });
			var shown = Math.min(state.shown, items.length);
			more.hidden = items.length <= shown;
			bar.style.width = shown / items.length * 100 + '%';
			count.textContent = 'Showing ' + shown + ' of ' + items.length + ' sites';
			if (w.ScrollTrigger) w.ScrollTrigger.refresh();
		});
	});
})(window, document);
