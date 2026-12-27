// POST /api/t – first-party analytics from the page (views, clicks, time on page, scroll). No cookies; ids live in the browser.
import { q, hasDb } from './db.js'
import { str, sourceOf, isBot } from './util.js'

const ID = /^[A-Za-z0-9_-]{10,22}$/
const CLICK_TYPES = new Set(['whatsapp', 'phone', 'email', 'proposal', 'portfolio', 'form_start', 'portfolio_filter', 'nav'])

export async function track(req, res) {
  res.status(204).end() // answer at once; the browser never waits on analytics
  if (!hasDb() || isBot(req.get('user-agent'))) return
  let b
  try { b = typeof req.body === 'string' ? JSON.parse(req.body) : req.body } catch { return }
  if (!b || !ID.test(b.vid || '')) return
  try {
    if (b.e === 'view') {
      if (!ID.test(b.visitor || '') || /^\/thank-you\/?$/.test(str(b.path, 200))) return // thank-you page is the lead itself, not a visit
      const ref = str(b.ref, 500)
      const src = sourceOf({ utm_source: str(b.utm_source), utm_medium: str(b.utm_medium), gclid: str(b.gclid), gbraid: str(b.gbraid), wbraid: str(b.wbraid), referrer: ref }, req.hostname)
      const w = Math.max(0, Math.min(10000, parseInt(b.w, 10) || 0))
      const device = w && w < 768 ? 'mobile' : w && w < 1200 ? 'tablet' : 'desktop'
      await q(`INSERT IGNORE INTO visits (vid, visitor, new_visitor, path, referrer, source, medium, campaign, paid, device, screen_w)
               VALUES (?,?,?,?,?,?,?,?,?,?,?)`,
        [b.vid, b.visitor, b.isNew ? 1 : 0, str(b.path, 200) || '/', ref, src.source, src.medium, str(b.utm_campaign, 200), src.paid, device, w])
    } else if (b.e === 'ping') {
      const d = Math.max(0, Math.min(4 * 3600, parseInt(b.d, 10) || 0))
      const s = Math.max(0, Math.min(100, parseInt(b.s, 10) || 0))
      await q('UPDATE visits SET duration_s = GREATEST(duration_s, ?), scroll_pct = GREATEST(scroll_pct, ?) WHERE vid = ?', [d, s, b.vid])
    } else if (b.e === 'click') {
      const type = str(b.type, 30)
      if (!CLICK_TYPES.has(type)) return
      await q('INSERT INTO clicks (vid, type, loc, label, path) VALUES (?,?,?,?,?)', [b.vid, type, str(b.loc, 60), str(b.label, 200), str(b.path, 200)])
    }
  } catch (e) { console.error('[track]', e.message) }
}
