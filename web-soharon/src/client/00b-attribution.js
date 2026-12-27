/* Lead attribution: gclid / UTM / referrer kept in sessionStorage so they survive internal navigation. */
(function (w, d) {
	'use strict';
	var LP = w.LP;
	LP.t0 = Date.now();
	var KEYS = ['gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];
	var store = {};
	try { store = JSON.parse(sessionStorage.getItem('web_attr') || '{}') || {}; } catch (e) { store = {}; }
	var qs = new URLSearchParams(w.location.search);
	var fresh = KEYS.some(function (k) { return qs.get(k); });
	if (fresh) KEYS.forEach(function (k) { store[k] = (qs.get(k) || '').slice(0, 300); });
	if (!store.referrer && d.referrer && d.referrer.indexOf(w.location.host) === -1) store.referrer = d.referrer.slice(0, 300);
	if (!store.landing_page) store.landing_page = w.location.pathname.replace(/^\/|\/$/g, '') || 'home';
	try { sessionStorage.setItem('web_attr', JSON.stringify(store)); } catch (e) { /* private mode */ }

	LP.attribution = function () {
		var o = { page_url: w.location.href.slice(0, 500), landing_page: w.location.pathname.replace(/^\/|\/$/g, '') || 'home' };
		KEYS.concat(['referrer']).forEach(function (k) { o[k] = store[k] || ''; });
		o.first_landing = store.landing_page;
		o.visit_id = LP.vid || '';
		return o;
	};
})(window, document);
