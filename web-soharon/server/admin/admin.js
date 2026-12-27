/* web.soharon.com admin – vanilla JS, talks to /api/admin/* */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var main = $('#main');
  var state = { days: 30, leads: { status: '', search: '', page: 1 }, pf: { search: '', data: null } };

  /* ---------- helpers ---------- */
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function api(path, opt) {
    opt = opt || {};
    var init = { method: opt.method || 'GET', credentials: 'same-origin', headers: {} };
    if (opt.body instanceof FormData) init.body = opt.body;
    else if (opt.body) { init.body = JSON.stringify(opt.body); init.headers['Content-Type'] = 'application/json'; }
    return fetch('/api/admin/' + path, init).then(function (r) {
      return r.json().catch(function () { return { ok: false, message: 'Server error (' + r.status + ')' }; }).then(function (j) {
        if (r.status === 401 && path !== 'login') { showLogin(); throw new Error('Please log in.'); }
        if (!j.ok) throw new Error(j.message || 'Request failed');
        return j;
      });
    });
  }
  var DUBAI = { timeZone: 'Asia/Dubai' };
  function when(d) {
    var t = new Date(d), now = new Date();
    var day = t.toLocaleDateString('en-GB', DUBAI), today = now.toLocaleDateString('en-GB', DUBAI);
    var time = t.toLocaleTimeString('en-GB', { timeZone: 'Asia/Dubai', hour: '2-digit', minute: '2-digit' });
    if (day === today) return 'Today ' + time;
    if (day === new Date(now - 864e5).toLocaleDateString('en-GB', DUBAI)) return 'Yesterday ' + time;
    return t.toLocaleDateString('en-GB', { timeZone: 'Asia/Dubai', day: 'numeric', month: 'short', year: t.getFullYear() === now.getFullYear() ? undefined : 'numeric' }) + ' ' + time;
  }
  function dur(s) { s = +s || 0; if (!s) return '–'; if (s < 60) return s + 's'; var m = Math.floor(s / 60); return m + 'm ' + (s % 60 ? (s % 60) + 's' : ''); }
  function n(x) { return (+x || 0).toLocaleString('en-US'); }
  function pct(a, b) { return b ? (Math.round(a / b * 1000) / 10) + '%' : '–'; }
  function toast(msg) { var t = $('#toast'); t.textContent = msg; t.classList.add('is-on'); clearTimeout(toast.t); toast.t = setTimeout(function () { t.classList.remove('is-on'); }, 2400); }
  function fail(e) { toast(e.message || 'Something went wrong'); }
  var CLICK_LABEL = { whatsapp: 'WhatsApp clicks', phone: 'Phone clicks', email: 'Email clicks', proposal: '"Get proposal" clicks', portfolio: 'Portfolio "Visit site"', form_start: 'Started the form', portfolio_filter: 'Portfolio filter used' };
  var STATUS = ['new', 'contacted', 'proposal', 'won', 'lost', 'spam'];
  var STATUS_LABEL = { new: 'New', contacted: 'Contacted', proposal: 'Proposal sent', won: 'Won', lost: 'Lost', spam: 'Spam' };

  /* ---------- auth ---------- */
  function showLogin() { $('#app').hidden = true; $('#login').hidden = false; $('#login-form [name=username]').focus(); }
  function showApp(user) { $('#login').hidden = true; $('#app').hidden = false; $('#who').textContent = 'Logged in as ' + user; route(); refreshBadge(); }
  $('#login-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = e.target, btn = $('button', f);
    $('#login-err').textContent = ''; btn.disabled = true;
    api('login', { method: 'POST', body: { username: f.username.value, password: f.password.value } })
      .then(function (j) { f.password.value = ''; showApp(j.user); })
      .catch(function (err) { $('#login-err').textContent = err.message; })
      .then(function () { btn.disabled = false; });
  });
  $('#logout').addEventListener('click', function () { api('logout', { method: 'POST' }).then(showLogin, showLogin); });

  /* ---------- router ---------- */
  var VIEWS = { overview: overview, leads: leads, visits: visits, portfolio: portfolio, help: help };
  function route() {
    var v = (location.hash || '#overview').slice(1);
    if (!VIEWS[v]) v = 'overview';
    $$('.side__nav a').forEach(function (a) { a.classList.toggle('is-on', a.getAttribute('data-view') === v); });
    main.innerHTML = '<div class="empty">Loading…</div>';
    VIEWS[v]();
  }
  window.addEventListener('hashchange', function () { if (!$('#app').hidden) route(); });
  function refreshBadge() {
    api('leads?status=new').then(function (j) { var b = $('#new-badge'); var c = j.counts.new || 0; b.hidden = !c; b.textContent = c; }).catch(function () {});
  }

  /* ---------- overview ---------- */
  function overview() {
    api('stats?days=' + state.days).then(function (s) {
      var t = s.totals;
      var range = '<div class="seg" id="range">' + [[1, 'Today'], [7, '7 days'], [30, '30 days'], [90, '90 days']].map(function (r) {
        return '<button data-d="' + r[0] + '"' + (state.days === r[0] ? ' class="is-on"' : '') + '>' + r[1] + '</button>'; }).join('') + '</div>';
      var html = '<div class="head"><h1>Overview</h1><div class="head__tools">' + range + '</div></div>';
      if (!t.visits && !t.leads) html += '<div class="note">No visits recorded in this period yet. Visits are counted from the moment this version is live (your own visits count too).</div>';
      html += '<div class="kpis">' +
        kpi('Leads', n(t.leads), 'form enquiries', true) +
        kpi('Conversion rate', pct(t.leads, t.visits), 'leads ÷ visits') +
        kpi('Visits', n(t.visits), n(t.visitors) + ' unique visitors') +
        kpi('Avg. time on page', dur(t.avg_time), 'scrolled ' + (t.avg_scroll || 0) + '% on average') +
        '</div><div class="kpis">' +
        kpi('Started the form', n(t.form_starts), pct(t.leads, t.form_starts) + ' of them sent it') +
        kpi('From Google Ads', n(t.paid), pct(t.paid, t.visits) + ' of visits') +
        kpi('WhatsApp + calls', n(clicks(s, 'whatsapp') + clicks(s, 'phone')), n(clicks(s, 'whatsapp')) + ' WhatsApp · ' + n(clicks(s, 'phone')) + ' calls') +
        kpi('Quick exits', pct(t.bounces, t.visits), 'left in under 10s without scrolling') +
        '</div>';
      html += '<div class="card"><h2>Visits and leads per day <span class="legend"><span><i style="background:#F1C9C4"></i>Visits</span><span><i style="background:#EC3424"></i>Leads</span></span></h2><div class="chart" id="chart"></div></div>';
      html += '<div class="grid2">' +
        table('Where visitors come from', ['Source', 'Visits', 'Leads', 'Conv.', 'Avg. time'], s.sources.map(function (r) { return [esc(r.source), n(r.v), n(r.l), pct(r.l, r.v), dur(r.t)]; }), [0, 1, 1, 1, 1]) +
        table('What visitors clicked', ['Action', 'Clicks', 'Visits'], s.clicks.map(function (r) { return [esc(CLICK_LABEL[r.type] || r.type), n(r.n), n(r.visits)]; }), [0, 1, 1]) +
        '</div><div class="grid3">' +
        bars('Devices', s.devices.map(function (r) { return [r.device || 'unknown', r.v]; })) +
        bars('Budget (leads)', s.budget.map(function (r) { return [r.k, r.n]; })) +
        bars('What they need (leads)', s.service.map(function (r) { return [r.k, r.n]; })) +
        '</div><div class="grid2">' +
        table('Most clicked portfolio sites', ['Website', 'Clicks'], s.sites.map(function (r) { return [esc(r.label), n(r.n)]; }), [0, 1]) +
        table('Pages', ['Page', 'Visits', 'Leads', 'Avg. time'], s.pages.map(function (r) { return [esc(r.path), n(r.v), n(r.l), dur(r.t)]; }), [0, 1, 1, 1]) +
        '</div>';
      main.innerHTML = html;
      chart($('#chart'), s.series);
      $$('#range button').forEach(function (b) { b.addEventListener('click', function () { state.days = +b.getAttribute('data-d'); overview(); }); });
    }).catch(failView);
  }
  function clicks(s, type) { var r = s.clicks.filter(function (c) { return c.type === type; })[0]; return r ? r.n : 0; }
  function kpi(l, v, sub, red) { return '<div class="kpi' + (red ? ' kpi--red' : '') + '"><div class="kpi__l">' + l + '</div><div class="kpi__v">' + v + '</div><div class="kpi__s">' + sub + '</div></div>'; }
  function table(title, cols, rows, num) {
    if (!rows.length) return '<div class="card"><h2>' + title + '</h2><div class="empty">No data yet</div></div>';
    return '<div class="card"><h2>' + title + '</h2><table class="tbl"><thead><tr>' + cols.map(function (c, i) { return '<th' + (num[i] ? ' class="num"' : '') + '>' + c + '</th>'; }).join('') +
      '</tr></thead><tbody>' + rows.map(function (r) { return '<tr>' + r.map(function (c, i) { return '<td' + (num[i] ? ' class="num"' : '') + '>' + c + '</td>'; }).join('') + '</tr>'; }).join('') + '</tbody></table></div>';
  }
  function bars(title, rows) {
    if (!rows.length) return '<div class="card"><h2>' + title + '</h2><div class="empty">No data yet</div></div>';
    var total = rows.reduce(function (a, r) { return a + (+r[1]); }, 0);
    return '<div class="card"><h2>' + title + '</h2><table class="tbl"><tbody>' + rows.map(function (r) {
      return '<tr><td style="text-transform:capitalize">' + esc(r[0]) + '</td><td style="width:45%"><div class="meter"><i style="width:' + (r[1] / total * 100) + '%"></i></div></td><td class="num">' + n(r[1]) + '</td></tr>'; }).join('') + '</tbody></table></div>';
  }
  function chart(el, series) {
    var W = el.clientWidth || 800, H = 220, pad = 26, max = Math.max(4, Math.max.apply(null, series.map(function (s) { return Math.max(s.v, s.l); })));
    var step = (W - pad) / series.length, bw = Math.max(2, Math.min(28, step * 0.62));
    var y = function (v) { return H - 20 - (v / max) * (H - 34); };
    var svg = '<svg viewBox="0 0 ' + W + ' ' + H + '" preserveAspectRatio="none">';
    [0, 0.5, 1].forEach(function (f) { var v = Math.round(max * f); svg += '<line class="gl" x1="' + pad + '" x2="' + W + '" y1="' + y(v) + '" y2="' + y(v) + '"/><text class="axis" x="0" y="' + (y(v) + 3) + '">' + v + '</text>'; });
    var every = Math.ceil(series.length / 10);
    series.forEach(function (s, i) {
      var x = pad + i * step + (step - bw) / 2;
      svg += '<rect class="bar" data-i="' + i + '" x="' + x + '" y="' + y(s.v) + '" width="' + bw + '" height="' + Math.max(0, H - 20 - y(s.v)) + '" rx="3"/>';
      if (s.l) svg += '<circle class="lead" cx="' + (x + bw / 2) + '" cy="' + y(s.l) + '" r="4.5"/>';
      if (i % every === 0) svg += '<text class="axis" x="' + (x + bw / 2) + '" y="' + (H - 4) + '" text-anchor="middle">' + s.d.slice(5).replace('-', '/') + '</text>';
    });
    el.innerHTML = svg + '</svg><div class="tip"></div>';
    var tip = $('.tip', el);
    $$('rect', el).forEach(function (r) {
      r.addEventListener('mouseenter', function () {
        var s = series[+r.getAttribute('data-i')], b = r.getBoundingClientRect(), e = el.getBoundingClientRect();
        tip.innerHTML = '<b>' + s.d + '</b> · ' + s.v + ' visits · ' + s.u + ' visitors · ' + s.l + ' leads';
        tip.style.left = (b.left - e.left + b.width / 2) + 'px'; tip.style.top = (b.top - e.top) + 'px'; tip.style.opacity = 1;
      });
      r.addEventListener('mouseleave', function () { tip.style.opacity = 0; });
    });
  }

  /* ---------- leads ---------- */
  function leads() {
    var L = state.leads;
    api('leads?' + new URLSearchParams({ status: L.status, search: L.search, page: L.page })).then(function (j) {
      var all = Object.keys(j.counts).reduce(function (a, k) { return a + j.counts[k]; }, 0);
      var html = '<div class="head"><h1>Leads</h1><div class="head__tools"><input type="search" id="lsearch" placeholder="Search name, company, email, phone" value="' + esc(L.search) + '" style="width:280px">' +
        '<a class="btn" href="/api/admin/leads.csv?' + new URLSearchParams({ status: L.status, search: L.search }) + '">Export CSV</a></div></div>';
      html += '<div class="tabs" id="ltabs"><button data-s=""' + (L.status ? '' : ' class="is-on"') + '>All<b>' + all + '</b></button>' + STATUS.map(function (s) {
        return '<button data-s="' + s + '"' + (L.status === s ? ' class="is-on"' : '') + '>' + STATUS_LABEL[s] + '<b>' + (j.counts[s] || 0) + '</b></button>'; }).join('') + '</div>';
      if (!j.rows.length) html += '<div class="tablewrap"><div class="empty">' + (all ? 'No leads match.' : 'No leads yet. New form enquiries appear here.') + '</div></div>';
      else {
        html += '<div class="tablewrap"><table class="tbl"><thead><tr><th>Received</th><th>Name</th><th>Company</th><th>Phone</th><th>Needs</th><th>Budget</th><th>Start</th><th>Source</th><th>Status</th></tr></thead><tbody>' +
          j.rows.map(function (r, i) {
            return '<tr class="click" data-i="' + i + '"><td>' + when(r.created_at) + '</td><td><b style="font-weight:500">' + esc(r.name) + '</b><div class="muted" style="font-size:12px">' + esc(r.email) + '</div></td><td>' + esc(r.company) +
              '</td><td style="white-space:nowrap">' + esc(r.phone) + '</td><td>' + esc(r.service) + '</td><td style="white-space:nowrap">' + esc(r.budget) + '</td><td>' + esc(r.start_time) + '</td><td>' + esc(r.source || '–') +
              (r.gclid ? ' <span class="pill pill--paid">Ads</span>' : '') + '</td><td><span class="pill pill--' + r.status + '">' + STATUS_LABEL[r.status] + '</span></td></tr>'; }).join('') + '</tbody></table></div>';
        var pages = Math.ceil(j.total / j.per);
        html += '<div class="pager"><span>' + j.total + ' lead' + (j.total === 1 ? '' : 's') + '</span><span>' + (pages > 1 ? '<button class="btn btn--sm" id="lprev"' + (j.page <= 1 ? ' disabled' : '') + '>← Newer</button> Page ' + j.page + ' of ' + pages + ' <button class="btn btn--sm" id="lnext"' + (j.page >= pages ? ' disabled' : '') + '>Older →</button>' : '') + '</span></div>';
      }
      main.innerHTML = html;
      var tm;
      $('#lsearch').addEventListener('input', function (e) { clearTimeout(tm); tm = setTimeout(function () { L.search = e.target.value; L.page = 1; leads(); }, 350); });
      if (L.search) { var s = $('#lsearch'); s.focus(); s.setSelectionRange(s.value.length, s.value.length); }
      $$('#ltabs button').forEach(function (b) { b.addEventListener('click', function () { L.status = b.getAttribute('data-s'); L.page = 1; leads(); }); });
      if ($('#lprev')) { $('#lprev').onclick = function () { L.page--; leads(); }; $('#lnext').onclick = function () { L.page++; leads(); }; }
      $$('tr.click', main).forEach(function (tr) { tr.addEventListener('click', function () { leadDrawer(j.rows[+tr.getAttribute('data-i')]); }); });
    }).catch(failView);
  }
  function leadDrawer(r) {
    var wa = 'https://wa.me/' + r.phone.replace(/\D/g, '') + '?text=' + encodeURIComponent('Hi ' + r.name.split(' ')[0] + ', this is Soharon Infotech about your website enquiry.');
    var rows = [['Received', when(r.created_at)], ['Company', r.company], ['Phone', r.phone], ['Email', r.email], ['Needs', r.service], ['Budget (AED)', r.budget], ['Start', r.start_time],
      ['Source', (r.source || '–') + (r.gclid ? ' (Google Ads click)' : '')], ['Landing page', r.landing_page], ['Referrer', r.referrer || '–'],
      ['UTM', [r.utm_source, r.utm_medium, r.utm_campaign, r.utm_term].filter(Boolean).join(' / ') || '–'], ['Email sent', r.email_sent ? 'Yes' : 'No – check the mail settings']];
    openDrawer('<div class="drawer__head"><div><h2>' + esc(r.name) + '</h2><span class="muted">' + esc(r.company) + '</span></div><button class="x" data-close aria-label="Close">×</button></div>' +
      '<div class="actions"><a class="btn btn--red" href="' + esc(wa) + '" target="_blank" rel="noopener">WhatsApp</a><a class="btn" href="tel:' + esc(r.phone) + '">Call</a><a class="btn" href="mailto:' + esc(r.email) + '">Email</a></div>' +
      '<dl class="dl">' + rows.map(function (x) { return '<dt>' + x[0] + '</dt><dd>' + esc(x[1]) + '</dd>'; }).join('') + '</dl>' +
      '<div class="form"><label>Status<select id="dstatus">' + STATUS.map(function (s) { return '<option value="' + s + '"' + (r.status === s ? ' selected' : '') + '>' + STATUS_LABEL[s] + '</option>'; }).join('') + '</select></label><span></span>' +
      '<label class="full">Notes<textarea id="dnotes" placeholder="Call notes, follow-up date, quoted price…">' + esc(r.notes || '') + '</textarea></label></div>' +
      '<div class="actions" style="margin-top:14px"><button class="btn btn--dark" id="dsave">Save</button><button class="btn btn--danger" id="ddel" style="margin-left:auto">Delete lead</button></div>');
    $('#dsave').onclick = function () {
      api('leads/' + r.id, { method: 'PATCH', body: { status: $('#dstatus').value, notes: $('#dnotes').value } }).then(function () { toast('Saved'); closeDrawer(); leads(); refreshBadge(); }).catch(fail);
    };
    $('#ddel').onclick = function () {
      if (!confirm('Delete this lead permanently?')) return;
      api('leads/' + r.id, { method: 'DELETE' }).then(function () { toast('Deleted'); closeDrawer(); leads(); refreshBadge(); }).catch(fail);
    };
  }

  /* ---------- visits ---------- */
  function visits() {
    api('visits').then(function (j) {
      var html = '<div class="head"><h1>Visitors</h1><span class="muted">Last 100 page visits</span></div>';
      if (!j.rows.length) html += '<div class="tablewrap"><div class="empty">No visits yet.</div></div>';
      else html += '<div class="tablewrap"><table class="tbl"><thead><tr><th>When</th><th>Page</th><th>Source</th><th>Device</th><th class="num">Time</th><th class="num">Scrolled</th><th>Did</th></tr></thead><tbody>' +
        j.rows.map(function (r) {
          return '<tr><td style="white-space:nowrap">' + when(r.created_at) + (r.new_visitor ? '' : ' <span class="pill">Returning</span>') + '</td><td>' + esc(r.path) + '</td><td>' + esc(r.source) + (r.campaign ? '<div class="muted" style="font-size:12px">' + esc(r.campaign) + '</div>' : '') +
            '</td><td style="text-transform:capitalize">' + esc(r.device) + '</td><td class="num">' + dur(r.duration_s) + '</td><td class="num">' + (r.scroll_pct || 0) + '%</td><td>' +
            (r.lead ? '<span class="pill pill--lead">Sent the form</span> ' : '') + '<span class="muted" style="font-size:12px">' + esc((r.actions || '').replace(/form_start/g, 'started form').replace(/portfolio_filter/g, 'filter').replace(/portfolio:/g, 'visited ')) + '</span></td></tr>'; }).join('') + '</tbody></table></div>';
      html += '<p class="muted" style="font-size:12px;margin-top:12px">For screen recordings and heatmaps, connect Microsoft Clarity (see Help).</p>';
      main.innerHTML = html;
    }).catch(failView);
  }

  /* ---------- portfolio ---------- */
  function portfolio() {
    api('portfolio').then(function (j) {
      state.pf.data = j;
      var q = state.pf.search.toLowerCase();
      var rows = j.rows.filter(function (r) { return !q || (r.name + ' ' + r.domain + ' ' + r.industry).toLowerCase().indexOf(q) > -1; });
      var vis = j.rows.filter(function (r) { return r.visible; }).length;
      var html = '<div class="head"><h1>Portfolio</h1><div class="head__tools"><input type="search" id="psearch" placeholder="Search sites" value="' + esc(state.pf.search) + '" style="width:220px"><button class="btn btn--red" id="padd">+ Add website</button></div></div>' +
        '<div class="note" style="background:#EEF7F1;border-color:#CBE8D5;color:#1d5c37">' + vis + ' of ' + j.rows.length + ' websites are shown on the page. Featured sites come first (the first 9 show before "View more"), then by order number. Changes go live straight away.</div>';
      html += '<div class="tablewrap"><table class="tbl"><thead><tr><th></th><th>Website</th><th>Industry</th><th>Type</th><th>Featured</th><th>Shown</th><th>Order</th><th></th></tr></thead><tbody>' +
        rows.map(function (r) {
          return '<tr data-id="' + r.id + '"><td>' + (r.screenshot ? '<img class="thumb" loading="lazy" src="' + esc(r.screenshot) + '" alt="">' : '<span class="thumb thumb--none">no image</span>') + '</td>' +
            '<td><b style="font-weight:500">' + esc(r.name) + '</b>' + (r.verified ? '' : ' <span class="pill" title="Description not checked yet">check text</span>') + '<div class="muted" style="font-size:12px">' + esc(r.domain) + '</div></td>' +
            '<td>' + esc(r.industry) + '</td><td>' + (r.type === 'ecommerce' ? 'E-commerce' : 'Website') + '</td>' +
            '<td><button class="toggle' + (r.featured ? ' is-on' : '') + '" data-f="featured" aria-label="Featured"></button></td>' +
            '<td><button class="toggle' + (r.visible ? ' is-on' : '') + '" data-f="visible" aria-label="Shown on page"></button></td>' +
            '<td><input class="order" type="number" min="0" value="' + r.sort_order + '"></td>' +
            '<td style="white-space:nowrap"><button class="btn btn--sm" data-edit>Edit</button></td></tr>'; }).join('') + '</tbody></table></div>';
      main.innerHTML = html;
      var tm;
      $('#psearch').addEventListener('input', function (e) { clearTimeout(tm); tm = setTimeout(function () { state.pf.search = e.target.value; portfolio(); }, 300); });
      if (state.pf.search) { var s = $('#psearch'); s.focus(); s.setSelectionRange(s.value.length, s.value.length); }
      $('#padd').onclick = function () { siteDrawer(null); };
      $$('tr[data-id]', main).forEach(function (tr) {
        var r = j.rows.filter(function (x) { return x.id === +tr.getAttribute('data-id'); })[0];
        $('[data-edit]', tr).onclick = function () { siteDrawer(r); };
        $$('.toggle', tr).forEach(function (t) {
          t.onclick = function () {
            var f = t.getAttribute('data-f'), o = siteBody(r); o[f] = !r[f];
            api('portfolio/' + r.id, { method: 'PUT', body: o }).then(function () { r[f] = o[f] ? 1 : 0; t.classList.toggle('is-on', !!o[f]); toast('Saved'); }).catch(fail);
          };
        });
        $('.order', tr).onchange = function (e) {
          var o = siteBody(r); o.sort_order = +e.target.value;
          api('portfolio/' + r.id, { method: 'PUT', body: o }).then(function () { r.sort_order = o.sort_order; toast('Order saved'); }).catch(fail);
        };
      });
    }).catch(failView);
  }
  function siteBody(r) {
    return { name: r.name, domain: r.domain, url: r.url, category: r.category, industry: r.industry, type: r.type, platform: r.platform, site_type: r.site_type,
      description: r.description, featured: !!r.featured, visible: !!r.visible, verified: !!r.verified, sort_order: r.sort_order };
  }
  function siteDrawer(r) {
    var j = state.pf.data, isNew = !r;
    r = r || { name: '', domain: '', url: '', category: '', industry: j.industries[0], type: 'website', platform: 'WordPress', site_type: 'Corporate', description: '', featured: 0, visible: 1, verified: 1, sort_order: 100, screenshot: '' };
    var opt = function (list, v) { return list.map(function (x) { return '<option' + (x === v ? ' selected' : '') + '>' + esc(x) + '</option>'; }).join(''); };
    var plats = j.platforms.indexOf(r.platform) > -1 ? j.platforms : j.platforms.concat(r.platform);
    openDrawer('<div class="drawer__head"><h2>' + (isNew ? 'Add website' : esc(r.name)) + '</h2><button class="x" data-close aria-label="Close">×</button></div>' +
      '<form class="form" id="sform">' +
      '<label>Website name<input name="name" required maxlength="120" value="' + esc(r.name) + '" placeholder="Subaru UAE"></label>' +
      '<label>Domain<input name="domain" required maxlength="120" value="' + esc(r.domain) + '" placeholder="subaru-uae.com"></label>' +
      '<label class="full">Website link<input name="url" maxlength="300" value="' + esc(r.url) + '" placeholder="https://subaru-uae.com (filled from the domain if empty)"></label>' +
      '<label>Industry (filter)<select name="industry">' + opt(j.industries, r.industry) + '</select></label>' +
      '<label>Label on the image<input name="category" maxlength="60" value="' + esc(r.category) + '" placeholder="Same as industry if empty"></label>' +
      '<label>Type<select name="type"><option value="website"' + (r.type === 'website' ? ' selected' : '') + '>Website</option><option value="ecommerce"' + (r.type === 'ecommerce' ? ' selected' : '') + '>E-commerce</option></select></label>' +
      '<label>Platform<select name="platform">' + opt(plats, r.platform) + '</select></label>' +
      '<label>Second tag<input name="site_type" maxlength="40" value="' + esc(r.site_type) + '" placeholder="Corporate / Online store / Booking"></label>' +
      '<label>Order<input name="sort_order" type="number" min="0" value="' + r.sort_order + '"></label>' +
      '<label class="full">Short description (one line)<input name="description" maxlength="120" value="' + esc(r.description) + '" placeholder="Car showroom website with models and offers"></label>' +
      '<label class="check"><input type="checkbox" name="featured"' + (r.featured ? ' checked' : '') + '> Featured (shown first)</label>' +
      '<label class="check"><input type="checkbox" name="visible"' + (r.visible ? ' checked' : '') + '> Shown on the page</label>' +
      '<label class="check full"><input type="checkbox" name="verified"' + (r.verified ? ' checked' : '') + '> Description checked</label>' +
      '<div class="full"><div class="kpi__l" style="margin-bottom:8px">Screenshot (top of the homepage, 1600×1012 best, WebP/JPG/PNG up to 4 MB)</div><div class="shot" id="shot">' + shotHtml(r) + '</div></div>' +
      '<p class="err full" id="serr"></p>' +
      '<div class="actions full"><button class="btn btn--dark" type="submit">' + (isNew ? 'Add website' : 'Save changes') + '</button>' + (isNew ? '' : '<button class="btn btn--danger" type="button" id="sdel" style="margin-left:auto">Delete</button>') + '</div></form>');
    var form = $('#sform');
    bindShot(r, isNew);
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var o = {}; ['name', 'domain', 'url', 'category', 'industry', 'type', 'platform', 'site_type', 'description', 'sort_order'].forEach(function (k) { o[k] = form[k].value; });
      ['featured', 'visible', 'verified'].forEach(function (k) { o[k] = form[k].checked; });
      $('#serr').textContent = '';
      var file = $('#sfile') && $('#sfile').files[0];
      api(isNew ? 'portfolio' : 'portfolio/' + r.id, { method: isNew ? 'POST' : 'PUT', body: o }).then(function (res) {
        var id = isNew ? res.id : r.id;
        return file ? upload(id, file) : null;
      }).then(function () { toast(isNew ? 'Website added' : 'Saved'); closeDrawer(); portfolio(); }).catch(function (err) { $('#serr').textContent = err.message; });
    });
    if ($('#sdel')) $('#sdel').onclick = function () {
      if (!confirm('Delete ' + r.name + ' from the portfolio?')) return;
      api('portfolio/' + r.id, { method: 'DELETE' }).then(function () { toast('Deleted'); closeDrawer(); portfolio(); }).catch(fail);
    };
  }
  function shotHtml(r) {
    return (r.screenshot ? '<img src="' + esc(r.screenshot) + '" alt="">' : '<div class="shot__ph">No screenshot – the card shows a dark placeholder</div>') +
      '<div style="display:flex;flex-direction:column;gap:8px"><label class="btn btn--sm" style="flex-direction:row;color:var(--ink)">Choose image<input type="file" id="sfile" accept="image/webp,image/jpeg,image/png" hidden></label>' +
      (r.screenshot && r.id ? '<button type="button" class="btn btn--sm btn--danger" id="srm">Remove image</button>' : '') + '<span class="muted" id="sfname" style="font-size:12px"></span></div>';
  }
  function bindShot(r, isNew) {
    var f = $('#sfile');
    f.onchange = function () {
      var file = f.files[0]; if (!file) return;
      $('#sfname').textContent = file.name + (isNew ? ' (uploads when you add the website)' : ' (uploads when you save)');
      var img = $('#shot img') || document.createElement('img'); img.src = URL.createObjectURL(file);
      var ph = $('#shot .shot__ph'); if (ph) ph.replaceWith(img);
    };
    if ($('#srm')) $('#srm').onclick = function () {
      api('portfolio/' + r.id + '/screenshot', { method: 'DELETE' }).then(function () { r.screenshot = ''; $('#shot').innerHTML = shotHtml(r); bindShot(r, isNew); toast('Image removed'); }).catch(fail);
    };
  }
  function upload(id, file) { var fd = new FormData(); fd.append('file', file); return api('portfolio/' + id + '/screenshot', { method: 'POST', body: fd }); }

  /* ---------- help ---------- */
  function help() {
    main.innerHTML = '<div class="head"><h1>Help</h1></div><div class="help">' +
      '<div class="card"><h2>Leads</h2><p>Every form enquiry is saved here and emailed to info@soharon.com and jameer7302@gmail.com. If the email ever fails, the lead is still saved here (the lead shows "Email sent: No").</p></div>' +
      '<div class="card"><h2>Analytics</h2><p>Counted by this website itself, without cookies: page visits, unique visitors, where they came from (Google Ads, Google search, Facebook, direct…), time on page (only while the page is on screen), how far they scrolled, and clicks on WhatsApp, phone, "Get proposal", portfolio sites and the form. Search engines and bots are not counted.</p></div>' +
      '<div class="card"><h2>Screen recordings and heatmaps</h2><ol><li>Create a free project at clarity.microsoft.com for web.soharon.com.</li><li>Copy the project ID (Settings → Overview, about 10 letters/numbers).</li><li>cPanel → Setup Node.js App → edit the app → add the variable <code>CLARITY_ID</code> with that ID → Save → Restart.</li></ol><p>Google Tag Manager works the same way with <code>GTM_ID</code> (GTM-XXXXXXX). If you add Clarity inside GTM, leave CLARITY_ID empty.</p></div>' +
      '<div class="card"><h2>Change the admin password</h2><p>cPanel → Setup Node.js App → edit the app → change <code>ADMIN_PASS</code> → Save → Restart.</p></div>' +
      '<div class="card"><h2>Portfolio</h2><p>Featured websites show first; the page shows 9, then "View more websites" loads 9 more at a time. Industry decides which filter chip the site appears under. Screenshots are kept in the <code>uploads</code> folder and are not touched when you upload a new version of the site.</p></div></div>';
  }

  /* ---------- drawer ---------- */
  var lastFocus;
  function openDrawer(html) {
    lastFocus = document.activeElement;
    var d = $('#drawer'); $('.drawer__panel', d).innerHTML = html; d.hidden = false;
    var first = $('.drawer__panel input, .drawer__panel select, .drawer__panel button', d); if (first) first.focus();
  }
  function closeDrawer() { $('#drawer').hidden = true; if (lastFocus) lastFocus.focus(); }
  $('#drawer').addEventListener('click', function (e) { if (e.target.closest('[data-close]')) closeDrawer(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !$('#drawer').hidden) closeDrawer(); });
  function failView(e) { if (e.message !== 'Please log in.') main.innerHTML = '<div class="note">' + esc(e.message) + '</div>'; }

  /* ---------- start ---------- */
  fetch('/api/admin/me', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) { if (j.ok) showApp(j.user); else showLogin(); }).catch(showLogin);
})();
