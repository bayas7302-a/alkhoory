// web.soharon.com – one Node app: pre-rendered pages (dist/), lead form, analytics, admin.
// cPanel → Setup Node.js App → startup file: server/start.cjs
import 'dotenv/config'
import express from 'express'
import compression from 'compression'
import cookieParser from 'cookie-parser'
import { rateLimit } from 'express-rate-limit'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'
import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs'
import { initDb, hasDb } from './db.js'
import { validate, sendLead, saveLead, markEmailed } from './lead.js'
import { track } from './track.js'
import { loadPartials, seedIfEmpty, publicSites, fillPage } from './portfolio.js'
import { adminRouter, ensureAdmin } from './admin.js'
import { tagSnippets } from './tags.js'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
const dist = join(root, 'dist')
const uploads = join(root, 'uploads') // outside dist/, so uploading a new zip never removes screenshots
const HOME = '/web-design-company-dubai/'
const app = express()
app.disable('x-powered-by')
app.set('trust proxy', 1) // behind cPanel/LiteSpeed: real client IP + https
app.use(compression())
app.use(cookieParser())
app.use((req, res, next) => {
  res.set({ 'X-Content-Type-Options': 'nosniff', 'Referrer-Policy': 'strict-origin-when-cross-origin', 'X-Frame-Options': 'SAMEORIGIN' })
  next()
})

/* ---------- pages: built HTML + current portfolio + GTM / Clarity ---------- */
const pages = new Map() // '/slug/' → built html
for (const name of readdirSync(dist)) {
  const f = join(dist, name, 'index.html')
  if (!name.startsWith('_') && statSync(join(dist, name)).isDirectory() && existsSync(f)) pages.set(`/${name}/`, readFileSync(f, 'utf8'))
}
loadPartials(dist)
const tags = tagSnippets()
let cache = new Map()
const onPortfolioChange = () => { cache = new Map() }
async function pageHtml(path) {
  if (cache.has(path)) return cache.get(path)
  let html = pages.get(path)
  if (hasDb()) { try { html = fillPage(html, await publicSites()) } catch (e) { console.error('[portfolio]', e.message) } }
  if (tags.head) html = html.replace('</head>', tags.head + '</head>')
  if (tags.body) html = html.replace(/(<body[^>]*>)/, '$1' + tags.body)
  cache.set(path, html)
  return html
}

/* ---------- API ---------- */
const leadLimit = rateLimit({ windowMs: 15 * 60 * 1000, limit: 5, standardHeaders: 'draft-7', legacyHeaders: false, message: { ok: false, message: 'Too many requests. Please WhatsApp us on +971 55 151 4803.' } })
app.post('/api/lead', leadLimit, express.json({ limit: '20kb' }), async (req, res) => {
  const { v, fields } = validate(req.body)
  if (Object.keys(fields).length) return res.status(422).json({ ok: false, message: 'Please check the highlighted fields.', fields })
  if (v.spam) return res.json({ ok: true }) // quietly drop bots
  let id = null
  try { id = await saveLead(v, { ip: req.ip || '', ua: req.get('user-agent') || '' }) } catch (e) { console.error('[lead] save failed:', e.message) }
  try {
    await sendLead(v)
    markEmailed(id)
    res.json({ ok: true })
  } catch (e) {
    console.error('[lead] send failed:', e.message)
    if (id) return res.json({ ok: true }) // saved in the admin, so the enquiry is not lost
    res.status(500).json({ ok: false, message: 'Sorry, we could not send your request. Please WhatsApp us on +971 55 151 4803.' })
  }
})
const trackLimit = rateLimit({ windowMs: 60 * 1000, limit: 120, standardHeaders: false, legacyHeaders: false, message: '' })
app.post('/api/t', trackLimit, express.text({ type: '*/*', limit: '4kb' }), track)
app.use('/api/admin', adminRouter({ uploads, onPortfolioChange }))
app.use('/api', (req, res) => res.status(404).json({ ok: false, message: 'Not found' }))

/* ---------- admin app ---------- */
app.use((req, res, next) => (req.method === 'GET' && req.originalUrl.split('?')[0] === '/admin' ? res.redirect(301, '/admin/') : next()))
app.use('/admin', express.static(join(root, 'server', 'admin'), {
  setHeaders: (res) => res.set({ 'Cache-Control': 'no-store', 'X-Robots-Tag': 'noindex, nofollow' }),
}))

/* ---------- pages + assets ---------- */
app.get('/', (req, res) => res.redirect(302, HOME))
app.use('/_partials', (req, res) => res.status(404).end())
app.use((req, res, next) => {
  const [path, qs] = req.originalUrl.split('?')
  if (req.method === 'GET' && !path.endsWith('/') && pages.has(path + '/')) return res.redirect(301, path + '/' + (qs ? '?' + qs : ''))
  next()
})
app.get(/^\/[a-z0-9-]+\/?$/, async (req, res, next) => {
  const path = req.originalUrl.split('?')[0]
  if (!pages.has(path)) return next()
  res.set('Cache-Control', 'no-cache').type('html').send(await pageHtml(path))
})
app.use('/uploads', express.static(uploads, { maxAge: '30d', index: false }))
app.use('/assets', express.static(join(dist, 'assets'), { immutable: true, maxAge: '1y', index: false }))
app.use(express.static(dist, {
  index: false,
  setHeaders(res, path) { if (/\.(woff2|webp|jpg|png|svg)$/.test(path)) res.set('Cache-Control', 'public, max-age=2592000') },
}))
app.use((req, res) => {
  res.status(404).type('html').send(`<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Page not found</title><p style="font-family:sans-serif;padding:40px">Page not found. <a href="${HOME}">Go to the homepage</a>.</p>`)
})

/* ---------- start ---------- */
const port = process.env.PORT || 3000
app.listen(port, () => console.log(`web.soharon.com listening on ${port}`))
initDb().then(async (ok) => {
  if (!ok) return
  await ensureAdmin().catch((e) => console.error('[admin]', e.message))
  await seedIfEmpty().catch((e) => console.error('[portfolio]', e.message))
  onPortfolioChange()
})
