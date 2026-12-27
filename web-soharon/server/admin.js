// /api/admin/* – login (JWT cookie), dashboard stats, leads, portfolio manager.
import { Router } from 'express'
import express from 'express'
import bcrypt from 'bcryptjs'
import jwt from 'jsonwebtoken'
import multer from 'multer'
import { rateLimit } from 'express-rate-limit'
import { randomBytes } from 'node:crypto'
import { mkdirSync, unlinkSync, existsSync } from 'node:fs'
import { join, extname } from 'node:path'
import { q, hasDb } from './db.js'
import { str } from './util.js'
import { industries } from './portfolio.js'

const COOKIE = 'ws_admin'
const SECRET = process.env.JWT_SECRET || randomBytes(32).toString('hex')
if (!process.env.JWT_SECRET) console.warn('[admin] JWT_SECRET not set: logins reset whenever the app restarts')

/** Create or update the admin from ADMIN_USER / ADMIN_PASS (change them in cPanel + Restart to reset the password). */
export async function ensureAdmin() {
  const u = str(process.env.ADMIN_USER, 60), p = process.env.ADMIN_PASS || ''
  if (!hasDb() || !u || !p) { if (hasDb()) console.warn('[admin] ADMIN_USER / ADMIN_PASS not set: nobody can log in'); return }
  const rows = await q('SELECT id, pass_hash FROM admins WHERE username = ?', [u])
  if (rows.length && (await bcrypt.compare(p, rows[0].pass_hash))) return
  const hash = await bcrypt.hash(p, 11)
  if (rows.length) await q('UPDATE admins SET pass_hash = ? WHERE id = ?', [hash, rows[0].id])
  else await q('INSERT INTO admins (username, pass_hash) VALUES (?, ?)', [u, hash])
  console.log(`[admin] account "${u}" ${rows.length ? 'password updated' : 'created'}`)
}

export function adminRouter({ uploads, onPortfolioChange }) {
  const r = Router()
  r.use(express.json({ limit: '50kb' }))
  r.use((req, res, next) => { res.set('Cache-Control', 'no-store'); next() })

  // block cross-site writes (cookie is SameSite=Strict too)
  r.use((req, res, next) => {
    if (req.method === 'GET') return next()
    const o = req.get('origin')
    if (o && new URL(o).host !== req.get('host')) return res.status(403).json({ ok: false, message: 'Bad origin' })
    next()
  })

  const loginLimit = rateLimit({ windowMs: 15 * 60 * 1000, limit: 10, standardHeaders: 'draft-7', legacyHeaders: false, message: { ok: false, message: 'Too many attempts. Try again in 15 minutes.' } })
  r.post('/login', loginLimit, async (req, res) => {
    if (!hasDb()) return res.status(503).json({ ok: false, message: 'Database is not set up yet (DB_NAME, DB_USER, DB_PASS in cPanel).' })
    const u = str(req.body?.username, 60), p = typeof req.body?.password === 'string' ? req.body.password : ''
    const [row] = await q('SELECT id, username, pass_hash FROM admins WHERE username = ?', [u])
    if (!row || !(await bcrypt.compare(p, row.pass_hash))) return res.status(401).json({ ok: false, message: 'Wrong username or password.' })
    await q('UPDATE admins SET last_login = UTC_TIMESTAMP() WHERE id = ?', [row.id])
    const token = jwt.sign({ sub: row.id, u: row.username }, SECRET, { expiresIn: '7d' })
    res.cookie(COOKIE, token, { httpOnly: true, sameSite: 'strict', secure: req.secure, maxAge: 7 * 864e5, path: '/' })
    res.json({ ok: true, user: row.username })
  })
  r.post('/logout', (req, res) => { res.clearCookie(COOKIE, { path: '/' }); res.json({ ok: true }) })

  r.get('/me', (req, res) => {
    try { res.json({ ok: true, user: jwt.verify(req.cookies?.[COOKIE] || '', SECRET).u }) } catch { res.json({ ok: false }) }
  })

  // everything below needs a login
  r.use((req, res, next) => {
    try { req.admin = jwt.verify(req.cookies?.[COOKIE] || '', SECRET); next() }
    catch { res.status(401).json({ ok: false, message: 'Please log in.' }) }
  })

  /* ---------- dashboard ---------- */
  r.get('/stats', wrap(async (req) => {
    const days = Math.max(1, Math.min(365, parseInt(req.query.days, 10) || 30))
    const since = dubaiDayStart(days - 1)
    const [t] = await q(`SELECT COUNT(*) visits, COUNT(DISTINCT visitor) visitors, COALESCE(SUM(lead),0) converted, COALESCE(SUM(paid),0) paid,
      ROUND(AVG(NULLIF(duration_s,0))) avg_time, ROUND(AVG(NULLIF(scroll_pct,0))) avg_scroll,
      COALESCE(SUM(duration_s < 10 AND scroll_pct < 25),0) bounces FROM visits WHERE created_at >= ?`, [since])
    const [l] = await q('SELECT COUNT(*) n FROM leads WHERE created_at >= ?', [since])
    const [fs] = await q("SELECT COUNT(DISTINCT vid) n FROM clicks WHERE type = 'form_start' AND created_at >= ?", [since])
    const day = "DATE_FORMAT(DATE_ADD(created_at, INTERVAL 4 HOUR), '%Y-%m-%d')"
    const [dv, dl, src, dev, pages, clicks, sites, budget, service] = await Promise.all([
      q(`SELECT ${day} d, COUNT(*) v, COUNT(DISTINCT visitor) u FROM visits WHERE created_at >= ? GROUP BY d ORDER BY d`, [since]),
      q(`SELECT ${day} d, COUNT(*) n FROM leads WHERE created_at >= ? GROUP BY d ORDER BY d`, [since]),
      q('SELECT source, COUNT(*) v, SUM(lead) l, ROUND(AVG(NULLIF(duration_s,0))) t FROM visits WHERE created_at >= ? GROUP BY source ORDER BY v DESC LIMIT 12', [since]),
      q('SELECT device, COUNT(*) v FROM visits WHERE created_at >= ? GROUP BY device ORDER BY v DESC', [since]),
      q('SELECT path, COUNT(*) v, SUM(lead) l, ROUND(AVG(NULLIF(duration_s,0))) t FROM visits WHERE created_at >= ? GROUP BY path ORDER BY v DESC LIMIT 10', [since]),
      q('SELECT type, COUNT(*) n, COUNT(DISTINCT vid) visits FROM clicks WHERE created_at >= ? GROUP BY type ORDER BY n DESC', [since]),
      q("SELECT label, COUNT(*) n FROM clicks WHERE type = 'portfolio' AND created_at >= ? GROUP BY label ORDER BY n DESC LIMIT 10", [since]),
      q('SELECT budget k, COUNT(*) n FROM leads WHERE created_at >= ? GROUP BY budget ORDER BY n DESC', [since]),
      q('SELECT service k, COUNT(*) n FROM leads WHERE created_at >= ? GROUP BY service ORDER BY n DESC', [since]),
    ])
    const series = []
    for (let i = days - 1; i >= 0; i--) {
      const d = new Date(dubaiDayStart(i).getTime() + 4 * 3600e3).toISOString().slice(0, 10)
      series.push({ d, v: +(dv.find((x) => x.d === d)?.v || 0), u: +(dv.find((x) => x.d === d)?.u || 0), l: +(dl.find((x) => x.d === d)?.n || 0) })
    }
    return { days, totals: { ...num(t), leads: +l.n, form_starts: +fs.n }, series, sources: src.map(num), devices: dev.map(num), pages: pages.map(num), clicks: clicks.map(num), sites: sites.map(num), budget: budget.map(num), service: service.map(num) }
  }))

  r.get('/visits', wrap(async (req) => {
    const rows = await q(`SELECT v.vid, v.created_at, v.path, v.source, v.medium, v.campaign, v.paid, v.device, v.duration_s, v.scroll_pct, v.lead, v.new_visitor,
      (SELECT GROUP_CONCAT(CONCAT(c.type, IF(c.label <> '', CONCAT(':', c.label), '')) ORDER BY c.id SEPARATOR ', ') FROM clicks c WHERE c.vid = v.vid) AS actions
      FROM visits v ORDER BY v.id DESC LIMIT 100`)
    return { rows }
  }))

  /* ---------- leads ---------- */
  const STATUSES = ['new', 'contacted', 'proposal', 'won', 'lost', 'spam']
  function leadWhere(req) {
    const w = [], p = []
    const s = str(req.query.search, 100)
    if (s) { w.push('(name LIKE ? OR company LIKE ? OR email LIKE ? OR phone LIKE ?)'); p.push(...Array(4).fill(`%${s}%`)) }
    if (STATUSES.includes(req.query.status)) { w.push('status = ?'); p.push(req.query.status) }
    return { sql: w.length ? 'WHERE ' + w.join(' AND ') : '', p }
  }
  r.get('/leads', wrap(async (req) => {
    const { sql, p } = leadWhere(req)
    const page = Math.max(1, parseInt(req.query.page, 10) || 1), per = 50
    const [{ n }] = await q(`SELECT COUNT(*) n FROM leads ${sql}`, p)
    const rows = await q(`SELECT * FROM leads ${sql} ORDER BY id DESC LIMIT ? OFFSET ?`, [...p, per, (page - 1) * per])
    const counts = await q('SELECT status, COUNT(*) n FROM leads GROUP BY status')
    return { rows, total: +n, page, per, counts: Object.fromEntries(counts.map((c) => [c.status, +c.n])) }
  }))
  r.get('/leads.csv', async (req, res, next) => {
    try {
      const { sql, p } = leadWhere(req)
      const rows = await q(`SELECT id, created_at, name, company, phone, email, service, budget, start_time, status, notes, source, landing_page, referrer, gclid, utm_source, utm_medium, utm_campaign, utm_term FROM leads ${sql} ORDER BY id DESC`, p)
      const cols = rows.length ? Object.keys(rows[0]) : ['id']
      const cell = (v) => { let s = v instanceof Date ? v.toISOString().replace('T', ' ').slice(0, 16) : String(v ?? ''); if (/^[=+\-@]/.test(s)) s = "'" + s; return `"${s.replace(/"/g, '""')}"` }
      res.set({ 'Content-Type': 'text/csv; charset=utf-8', 'Content-Disposition': `attachment; filename="leads-${new Date().toISOString().slice(0, 10)}.csv"` })
      res.send('\ufeff' + [cols.join(','), ...rows.map((r) => cols.map((c) => cell(r[c])).join(','))].join('\r\n'))
    } catch (e) { next(e) }
  })
  r.patch('/leads/:id', wrap(async (req) => {
    const id = parseInt(req.params.id, 10), sets = [], p = []
    if (STATUSES.includes(req.body?.status)) { sets.push('status = ?'); p.push(req.body.status) }
    if (typeof req.body?.notes === 'string') { sets.push('notes = ?'); p.push(req.body.notes.slice(0, 5000)) }
    if (!sets.length) throw bad('Nothing to update')
    await q(`UPDATE leads SET ${sets.join(', ')} WHERE id = ?`, [...p, id])
    return {}
  }))
  r.delete('/leads/:id', wrap(async (req) => { await q('DELETE FROM leads WHERE id = ?', [parseInt(req.params.id, 10)]); return {} }))

  /* ---------- portfolio ---------- */
  r.get('/portfolio', wrap(async () => ({
    rows: await q('SELECT * FROM portfolio ORDER BY featured DESC, sort_order ASC, id ASC'),
    industries: industries(), types: ['website', 'ecommerce'], platforms: ['WordPress', 'Shopify', 'WooCommerce', 'React', 'Next.js', 'HTML', 'Custom'],
  })))
  function siteFields(b) {
    const f = {
      name: str(b.name, 120), domain: str(b.domain, 120).toLowerCase().replace(/^https?:\/\//, '').replace(/^www\./, '').replace(/\/.*$/, ''),
      url: str(b.url, 300), category: str(b.category, 60), industry: str(b.industry, 60), type: b.type === 'ecommerce' ? 'ecommerce' : 'website',
      platform: str(b.platform, 40) || 'WordPress', site_type: str(b.site_type, 40) || 'Corporate', description: str(b.description, 300),
      featured: b.featured ? 1 : 0, visible: b.visible === false || b.visible === 0 ? 0 : 1, verified: b.verified ? 1 : 0,
      sort_order: Math.max(0, Math.min(9999, parseInt(b.sort_order, 10) || 100)),
    }
    if (!f.name || !f.domain || !/^[a-z0-9.-]+\.[a-z]{2,}$/.test(f.domain)) throw bad('Name and a valid domain are required.')
    if (!f.url) f.url = 'https://' + f.domain
    if (!/^https?:\/\//.test(f.url)) throw bad('Website link must start with https://')
    if (!f.industry) throw bad('Choose an industry.')
    if (!f.category) f.category = f.industry
    return f
  }
  r.post('/portfolio', wrap(async (req) => {
    const f = siteFields(req.body || {})
    const res = await q('INSERT INTO portfolio SET ?', [f]).catch((e) => { throw e.code === 'ER_DUP_ENTRY' ? bad('That domain is already in the portfolio.') : e })
    onPortfolioChange()
    return { id: res.insertId }
  }))
  r.put('/portfolio/:id', wrap(async (req) => {
    const f = siteFields(req.body || {})
    await q('UPDATE portfolio SET ? WHERE id = ?', [f, parseInt(req.params.id, 10)]).catch((e) => { throw e.code === 'ER_DUP_ENTRY' ? bad('That domain is already in the portfolio.') : e })
    onPortfolioChange()
    return {}
  }))
  r.delete('/portfolio/:id', wrap(async (req) => {
    const id = parseInt(req.params.id, 10)
    const [row] = await q('SELECT screenshot FROM portfolio WHERE id = ?', [id])
    await q('DELETE FROM portfolio WHERE id = ?', [id])
    removeUpload(row?.screenshot)
    onPortfolioChange()
    return {}
  }))

  const dir = join(uploads, 'portfolio')
  mkdirSync(dir, { recursive: true })
  const upload = multer({
    storage: multer.diskStorage({
      destination: dir,
      filename: (req, file, cb) => cb(null, `${parseInt(req.params.id, 10)}-${Date.now().toString(36)}${{ 'image/webp': '.webp', 'image/jpeg': '.jpg', 'image/png': '.png' }[file.mimetype]}`),
    }),
    limits: { fileSize: 4 * 1024 * 1024, files: 1 },
    fileFilter: (req, file, cb) => cb(null, ['image/webp', 'image/jpeg', 'image/png'].includes(file.mimetype)),
  })
  function removeUpload(path) {
    if (!path || !path.startsWith('/uploads/portfolio/')) return
    const f = join(dir, path.split('/').pop())
    if (existsSync(f)) try { unlinkSync(f) } catch { /* ignore */ }
  }
  r.post('/portfolio/:id/screenshot', (req, res, next) => upload.single('file')(req, res, (err) => {
    if (err) return res.status(400).json({ ok: false, message: err.code === 'LIMIT_FILE_SIZE' ? 'Image is larger than 4 MB.' : err.message })
    next()
  }), wrap(async (req) => {
    if (!req.file || !extname(req.file.filename)) throw bad('Upload a WebP, JPG or PNG image.')
    const id = parseInt(req.params.id, 10)
    const [row] = await q('SELECT screenshot FROM portfolio WHERE id = ?', [id])
    if (!row) { unlinkSync(req.file.path); throw bad('Site not found.') }
    const url = `/uploads/portfolio/${req.file.filename}`
    await q('UPDATE portfolio SET screenshot = ? WHERE id = ?', [url, id])
    removeUpload(row.screenshot)
    onPortfolioChange()
    return { screenshot: url }
  }))
  r.delete('/portfolio/:id/screenshot', wrap(async (req) => {
    const id = parseInt(req.params.id, 10)
    const [row] = await q('SELECT screenshot FROM portfolio WHERE id = ?', [id])
    await q("UPDATE portfolio SET screenshot = '' WHERE id = ?", [id])
    removeUpload(row?.screenshot)
    onPortfolioChange()
    return {}
  }))

  r.use((err, req, res, next) => { // eslint-disable-line no-unused-vars
    if (err.status !== 400) console.error('[admin]', err)
    res.status(err.status || 500).json({ ok: false, message: err.status ? err.message : 'Something went wrong.' })
  })
  return r
}

const wrap = (fn) => (req, res, next) => fn(req, res).then((data) => res.json({ ok: true, ...data }), next)
const bad = (message) => Object.assign(new Error(message), { status: 400 })
const num = (o) => Object.fromEntries(Object.entries(o).map(([k, v]) => [k, typeof v === 'string' && /^-?\d+(\.\d+)?$/.test(v) ? +v : v]))
/** UTC moment of Dubai midnight, `back` days ago. */
function dubaiDayStart(back) {
  const d = new Date(Date.now() + 4 * 3600e3)
  d.setUTCHours(0, 0, 0, 0)
  return new Date(d.getTime() - back * 864e5 - 4 * 3600e3)
}
