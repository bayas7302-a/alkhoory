/* First-party analytics → POST /api/t (page view, clicks, visible time on page, scroll depth).
   No cookies: a random visitor id in localStorage, a fresh visit id per page load. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	if (!w.fetch) { LP.vid = ''; return; }
	var API = ((w.LP_CFG && w.LP_CFG.api) || '/api/') + 't';
	function rid() { var a = new Uint8Array(12), s = ''; (w.crypto || {}).getRandomValues ? w.crypto.getRandomValues(a) : a.forEach(function (_, i) { a[i] = Math.random() * 256; }); for (var i = 0; i < a.length; i++) s += (a[i] % 36).toString(36); return s + Date.now().toString(36).slice(-6); }
	var visitor = '', isNew = false;
	try { visitor = localStorage.getItem('web_vis') || ''; if (!visitor) { visitor = rid(); isNew = true; localStorage.setItem('web_vis', visitor); } } catch (e) { visitor = rid(); isNew = true; }
	var vid = LP.vid = rid();

	function send(o, beacon) {
		o.vid = vid;
		var body = JSON.stringify(o);
		if (beacon && navigator.sendBeacon) { navigator.sendBeacon(API, new Blob([body], { type: 'text/plain' })); return; }
		fetch(API, { method: 'POST', body: body, headers: { 'Content-Type': 'text/plain' }, keepalive: true, credentials: 'omit' }).catch(function () {});
	}

	/* page view (with attribution) */
	var a = LP.attribution ? LP.attribution() : {};
	send({ e: 'view', visitor: visitor, isNew: isNew, path: w.location.pathname, ref: d.referrer, w: w.innerWidth,
		gclid: a.gclid, gbraid: a.gbraid, wbraid: a.wbraid, utm_source: a.utm_source, utm_medium: a.utm_medium, utm_campaign: a.utm_campaign });

	/* clicks: mirror the dataLayer events */
	var MAP = { whatsapp_click: 'whatsapp', phone_click: 'phone', email_click: 'email', proposal_click: 'proposal', portfolio_visit: 'portfolio', web_form_start: 'form_start', portfolio_filter: 'portfolio_filter' };
	var track = LP.track;
	LP.track = function (event, data) {
		track(event, data);
		var type = MAP[event];
		if (type) send({ e: 'click', type: type, loc: (data && (data.click_location || data.form_location || data.filter_type)) || '', label: (data && (data.site_domain || data.filter_value || data.click_id)) || '', path: w.location.pathname });
	};

	/* time on page (visible time only) + deepest scroll */
	var shown = d.visibilityState === 'visible' ? Date.now() : 0, total = 0, maxScroll = 0;
	function scrollPct() { var h = d.documentElement.scrollHeight - w.innerHeight; return h > 0 ? Math.round(Math.min(1, w.scrollY / h) * 100) : 100; }
	w.addEventListener('scroll', function () { var s = scrollPct(); if (s > maxScroll) maxScroll = s; }, { passive: true });
	function secs() { return Math.round((total + (shown ? Date.now() - shown : 0)) / 1000); }
	function ping(beacon) { send({ e: 'ping', d: secs(), s: maxScroll }, beacon); }
	d.addEventListener('visibilitychange', function () {
		if (d.visibilityState === 'hidden') { if (shown) { total += Date.now() - shown; shown = 0; } ping(true); }
		else shown = Date.now();
	});
	w.addEventListener('pagehide', function () { ping(true); });
	// regular updates while the page is open: some browsers (mostly phones) drop the message sent when leaving
	var last = '';
	(function tick(n) {
		setTimeout(function () {
			var k = secs() + ':' + maxScroll;
			if (shown && k !== last) { last = k; ping(false); }
			if (n < 120) tick(n + 1);
		}, n < 8 ? 10000 : 30000); // every 10 s for the first 80 s, then every 30 s (up to ~1 hour)
	})(0);
})(window, document);
