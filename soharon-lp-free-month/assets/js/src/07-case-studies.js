/* 07 · Case studies – tabs (sliding pill + grid cross-fade), load more, card → popup.
   Exposes LP.cases for the popup (07b-case-popup.js):
     LP.cases.items(tab)      loaded items (array, same order as the cards)
     LP.cases.total(tab)      total items for the tab
     LP.cases.loadMore(tab)   Promise → newly added items
     LP.cases.card(tab, i)    card element (or null)
     LP.cases.activate(tab)   switch tab without animation
     LP.cases.tabs            ['google-ads','seo','social']
*/
(function (w, d) {
	'use strict';
	var LP = w.LP;

	LP.ready(function () {
		var sec = LP.q('.s-cases');
		if (!sec) return;
		var gsap = LP.gsap;
		var anim = gsap && !LP.reduced;
		var tabsEl = LP.q('.s-cases__tabs', sec);
		var pill = LP.q('.s-cases__pill', sec);
		var tabs = LP.qa('.s-cases__tab', sec);
		var data = {};
		try { data = JSON.parse((LP.q('#lp-cases-data') || {}).textContent || '{}'); } catch (e) { data = {}; }

		var state = {};
		LP.qa('.s-cases__panel', sec).forEach(function (p) {
			var key = p.getAttribute('data-panel');
			var src = data[key] || { items: [], total: 0 };
			state[key] = {
				key: key,
				panel: p,
				grid: LP.q('.s-cases__grid', p),
				items: (src.items || []).slice(),
				total: parseInt(p.getAttribute('data-total') || src.total || 0, 10),
				loading: null
			};
		});
		var current = (LP.q('.s-cases__tab.is-active', sec) || tabs[0]).getAttribute('data-tab');

		/* ---------- sliding pill ---------- */
		function placePill(tab, animate) {
			if (!pill || !tab) return;
			var x = tab.offsetLeft, wdt = tab.offsetWidth;
			if (animate && anim) gsap.to(pill, { x: x, width: wdt, duration: 0.55, ease: 'power3.inOut', overwrite: true });
			else if (gsap) gsap.set(pill, { x: x, width: wdt });
			else { pill.style.transform = 'translateX(' + x + 'px)'; pill.style.width = wdt + 'px'; }
		}
		function tabEl(key) { return LP.q('.s-cases__tab[data-tab="' + key + '"]', sec); }
		placePill(tabEl(current), false);
		tabsEl.classList.add('is-ready');
		w.addEventListener('resize', function () { placePill(tabEl(current), false); });
		if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { placePill(tabEl(current), false); });

		function setTabState(key) {
			tabs.forEach(function (t) {
				var on = t.getAttribute('data-tab') === key;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
			});
		}

		/* ---------- tab change: old cards fade down, new cards stagger up ---------- */
		var switching = null;
		function activate(key, animate) {
			if (!state[key] || key === current) return;
			var from = state[current], to = state[key];
			current = key;
			setTabState(key);
			placePill(tabEl(key), animate);
			LP.track('case_tab', { tab: key });
			if (switching) switching.kill();
			var swap = function () {
				from.panel.hidden = true;
				LP.qa('.case', from.grid).forEach(function (c) { if (gsap) gsap.set(c, { clearProps: 'opacity,transform' }); });
				to.panel.hidden = false;
				w.requestAnimationFrame(function () { d.dispatchEvent(new CustomEvent('lp:cases-tab', { detail: { key: key } })); });
				// cards of a grid that was hidden at boot: make sure the reveal CSS does not keep them invisible
				to.grid.removeAttribute('data-reveal-stagger');
				var cards = LP.qa('.case', to.grid);
				if (anim) {
					switching = gsap.fromTo(cards, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.7, stagger: 0.06, ease: 'power3.out', clearProps: 'opacity,transform' });
				}
				if (w.ScrollTrigger) w.ScrollTrigger.refresh();
			};
			if (animate && anim && !from.panel.hidden) {
				var old = LP.qa('.case', from.grid);
				switching = gsap.to(old, { opacity: 0, y: 20, duration: 0.3, stagger: 0.025, ease: 'power2.in', onComplete: swap });
			} else swap();
		}

		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { activate(t.getAttribute('data-tab'), true); });
			t.addEventListener('keydown', function (e) {
				var k = e.key, n = null;
				if (k === 'ArrowRight') n = tabs[(i + 1) % tabs.length];
				else if (k === 'ArrowLeft') n = tabs[(i - 1 + tabs.length) % tabs.length];
				else if (k === 'Home') n = tabs[0];
				else if (k === 'End') n = tabs[tabs.length - 1];
				if (!n) return;
				e.preventDefault();
				n.focus();
				activate(n.getAttribute('data-tab'), true);
			});
		});

		/* ---------- card markup (mirrors soharon_lp_case_card() in parts/07-case-studies.php) ---------- */
		function el(tag, cls, text) {
			var e = d.createElement(tag);
			if (cls) e.className = cls;
			if (text != null) e.textContent = text;
			return e;
		}
		function splitVal(v) {
			v = String(v || '').trim();
			return v.slice(-1) === '+' ? [v.slice(0, -1).trim(), '+'] : [v, ''];
		}
		function pad(n) { return (n < 10 ? '0' : '') + n; }
		function safeUrl(u) { return /^(https?:)?\/\//i.test(u || '') || /^\/[^/]/.test(u || '') ? u : ''; }
		function buildCard(item, i) {
			var art = el('article', 'case');
			art.setAttribute('data-case', item.slug || '');
			art.setAttribute('data-index', i);
			var card = el('div', 'case__card');
			var media = el('div', 'case__media');
			if (safeUrl(item.image)) {
				var img = el('img', 'case__photo');
				img.src = item.image;
				if (item.image_srcset) { img.srcset = item.image_srcset; img.sizes = '(max-width:767px) 92vw, (max-width:1199px) 46vw, 400px'; }
				img.width = 1024; img.height = 574; img.alt = ''; img.loading = 'lazy'; img.decoding = 'async';
				media.appendChild(img);
			}
			media.appendChild(el('span', 'case__overlay')).setAttribute('aria-hidden', 'true');
			media.appendChild(el('span', 'case__glow')).setAttribute('aria-hidden', 'true');
			if (item.category) media.appendChild(el('span', 'case__chip', item.category));
			media.appendChild(el('span', 'case__num', pad(i + 1))).setAttribute('aria-hidden', 'true');
			if (safeUrl(item.logo)) {
				var logo = el('img', 'case__logo');
				logo.src = item.logo; logo.width = 170; logo.height = 54; logo.alt = (item.title || '') + ' logo'; logo.loading = 'lazy'; logo.decoding = 'async';
				media.appendChild(logo);
			}
			card.appendChild(media);

			var body = el('div', 'case__body');
			body.appendChild(el('h3', 'case__title', item.title || ''));
			var res = el('div', 'case__result');
			var hl = el('div', 'case__hl');
			var parts = splitVal(item.headline && item.headline.value);
			var num = el('p', 'case__hl-num');
			var val = el('span', 'case__hl-val', parts[0]);
			val.setAttribute('data-count-auto', '');
			num.appendChild(val);
			if (parts[1]) num.appendChild(el('span', 'accent case__hl-sfx', '+'));
			hl.appendChild(num);
			var lab = el('p', 'case__hl-label');
			lab.appendChild(el('span', 'case__dash')).setAttribute('aria-hidden', 'true');
			lab.appendChild(d.createTextNode((item.headline && item.headline.label) || ''));
			hl.appendChild(lab);
			res.appendChild(hl);
			var kt = d.getElementById('lp-case-knob');
			if (kt && kt.content && kt.content.firstElementChild) res.appendChild(kt.content.firstElementChild.cloneNode(true));
			body.appendChild(res);
			if (item.metrics && item.metrics.length) {
				var dl = el('dl', 'case__metrics');
				item.metrics.forEach(function (m) {
					var row = el('div', 'case__metric');
					row.appendChild(el('dt', null, m.label));
					var dd = el('dd', null, m.value);
					dd.setAttribute('data-count-auto', '');
					row.appendChild(dd);
					dl.appendChild(row);
				});
				body.appendChild(dl);
			}
			card.appendChild(body);
			var a = el('a', 'case__link');
			a.href = safeUrl(item.link) || '#case-' + (item.slug || '');
			a.setAttribute('data-case-open', '');
			a.appendChild(el('span', 'lp-sr', 'View the ' + (item.title || '') + ' case study'));
			card.appendChild(a);
			art.appendChild(card);
			return art;
		}

		/* ---------- load more ---------- */
		function progress(st, animate) {
			var wrap = LP.q('.s-cases__more', st.panel);
			if (!wrap) return;
			var shown = st.items.length;
			var pct = Math.min(100, shown / Math.max(1, st.total) * 100);
			var fill = LP.q('.s-cases__bar-fill', wrap);
			if (animate && anim) gsap.to(fill, { width: pct + '%', duration: 0.8, ease: 'power3.inOut' });
			else fill.style.width = pct + '%';
			var n = LP.q('[data-shown]', wrap);
			if (n) n.textContent = shown;
			if (shown >= st.total) {
				var btn = LP.q('[data-load-more]', wrap);
				if (btn && btn === d.activeElement) {
					var last = LP.qa('.case__link', st.grid).pop();
					if (last) last.focus({ preventScroll: true });
				}
				if (animate && anim) {
					gsap.to(wrap, { height: 0, opacity: 0, paddingTop: 0, duration: 0.6, delay: 0.7, ease: 'power3.inOut', onComplete: function () { wrap.hidden = true; } });
				} else wrap.hidden = true;
			}
		}

		function loadMore(key, perPage) {
			var st = state[key];
			if (!st) return Promise.resolve([]);
			if (st.loading) return st.loading;
			if (st.items.length >= st.total) return Promise.resolve([]);
			// the grid has been seen by now: drop the reveal hook so appended cards are not hidden by its CSS
			st.grid.removeAttribute('data-reveal-stagger');
			var wrap = LP.q('.s-cases__more', st.panel);
			var btn = wrap && LP.q('[data-load-more]', wrap);
			var knob = btn && LP.q('.knob', btn);
			var per = perPage || 6;
			var page = Math.floor(st.items.length / per) + 1;
			if (btn) btn.setAttribute('aria-busy', 'true');
			if (knob) LP.knobSpeed(knob, 6, 0.3);
			var url = (LP.cfg.rest || '/wp-json/soharon/v1/') + 'case-studies?type=' + encodeURIComponent(key) + '&page=' + page + '&per_page=' + per;
			st.loading = fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
				.then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
				.then(function (res) {
					var have = {};
					st.items.forEach(function (it) { have[it.id] = 1; });
					var fresh = (res.items || []).filter(function (it) { return !have[it.id]; });
					if (typeof res.total === 'number') st.total = res.total;
					var nodes = fresh.map(function (it) {
						var node = buildCard(it, st.items.length);
						st.items.push(it);
						st.grid.appendChild(node);
						return node;
					});
					if (!fresh.length) st.total = st.items.length; // nothing more on the server
					nodes.forEach(function (n) { LP.splitLabels(n); LP.initKnobs(n); LP.initAccents(n); LP.initCounters(n); });
					if (anim && !st.panel.hidden && nodes.length) gsap.fromTo(nodes, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.8, stagger: 0.08, ease: 'power3.out', clearProps: 'opacity,transform' });
					progress(st, true);
					LP.track('case_load_more', { tab: key, shown: st.items.length });
					if (w.ScrollTrigger) w.ScrollTrigger.refresh();
					return fresh;
				})
				.catch(function (err) {
					console.warn('[cases] load more failed', err);
					return [];
				})
				.then(function (fresh) {
					st.loading = null;
					if (btn) btn.removeAttribute('aria-busy');
					if (knob) LP.knobSpeed(knob, 1, 0.8);
					return fresh;
				});
			return st.loading;
		}

		/* every case study of a tab (phone carousel): big pages until the total is reached */
		function loadAll(key) {
			var st = state[key];
			if (!st) return Promise.resolve();
			var guard = 0;
			function next() {
				if (st.items.length >= st.total || guard++ > 10) return Promise.resolve();
				var before = st.items.length;
				return loadMore(key, 50).then(function () { if (st.items.length > before) return next(); });
			}
			return next();
		}

		LP.qa('[data-load-more]', sec).forEach(function (btn) {
			var key = btn.closest('[data-panel]').getAttribute('data-panel');
			btn.addEventListener('click', function (e) { e.preventDefault(); loadMore(key); });
		});

		/* ---------- card → popup ---------- */
		sec.addEventListener('click', function (e) {
			var a = e.target.closest && e.target.closest('[data-case-open]');
			if (!a || !sec.contains(a)) return;
			if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return; // let "open in new tab" work
			var art = a.closest('.case');
			var key = art.closest('[data-panel]').getAttribute('data-panel');
			var idx = parseInt(art.getAttribute('data-index'), 10) || 0;
			if (!LP.casePopup) return;
			e.preventDefault();
			LP.casePopup.open(key, idx, art);
		});
		// the card's knob spins a little faster while the card is hovered
		if (LP.fine) {
			sec.addEventListener('mouseover', function (e) {
				var c = e.target.closest && e.target.closest('.case');
				if (c && !c.contains(e.relatedTarget)) LP.knobSpeed(LP.q('.knob', c), 1.6, 0.9);
			});
			sec.addEventListener('mouseout', function (e) {
				var c = e.target.closest && e.target.closest('.case');
				if (c && !c.contains(e.relatedTarget)) LP.knobSpeed(LP.q('.knob', c), 1, 0.6);
			});
		}

		LP.cases = {
			tabs: Object.keys(state),
			items: function (key) { return state[key] ? state[key].items : []; },
			total: function (key) { return state[key] ? state[key].total : 0; },
			loadMore: loadMore,
			loadAll: loadAll,
			card: function (key, i) { return state[key] ? LP.q('.case[data-index="' + i + '"]', state[key].grid) : null; },
			activate: function (key) { activate(key, false); },
			current: function () { return current; }
		};
		d.dispatchEvent(new CustomEvent('lp:cases-ready'));
	});
})(window, document);
