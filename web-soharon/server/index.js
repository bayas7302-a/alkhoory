// web.soharon.com – one Node app: serves the pre-rendered pages (dist/) and the /api routes.
// cPanel → Setup Node.js App → startup file: server/index.js
import 'dotenv/config'
import express from 'express'
import { rateLimit } from 'express-rate-limit'
import compression from 'compression'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'
import { existsSync } from 'node:fs'
import { validate, sendLead } from './lead.js'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
const dist = join(root, 'dist')
const HOME = '/web-design-company-dubai/'
const app = express()
app.disable('x-powered-by')
app.use(compression())
app.set('trust proxy', 1) // behind cPanel/LiteSpeed: real client IP for the rate limit

app.use((req, res, next) => {
  res.set({ 'X-Content-Type-Options': 'nosniff', 'Referrer-Policy': 'strict-origin-when-cross-origin', 'X-Frame-Options': 'SAMEORIGIN' })
  next()
})

/* ---------- API ---------- */
const leadLimit = rateLimit({ windowMs: 15 * 60 * 1000, limit: 5, standardHeaders: 'draft-7', legacyHeaders: false, message: { ok: false, message: 'Too many requests. Please WhatsApp us on +971 55 151 4803.' } })
app.post('/api/lead', leadLimit, express.json({ limit: '20kb' }), async (req, res) => {
  const { v, fields } = validate(req.body)
  if (Object.keys(fields).length) return res.status(422).json({ ok: false, message: 'Please check the highlighted fields.', fields })
  if (v.spam) return res.json({ ok: true }) // quietly drop bots
  try {
    await sendLead(v)
    res.json({ ok: true })
  } catch (e) {
    console.error('[lead] send failed:', e.message)
    res.status(500).json({ ok: false, message: 'Sorry, we could not send your request. Please WhatsApp us on +971 55 151 4803.' })
  }
})
app.use('/api', (req, res) => res.status(404).json({ ok: false, message: 'Not found' }))

/* ---------- pages + assets ---------- */
app.get('/', (req, res) => res.redirect(302, HOME))
app.use('/assets', express.static(join(dist, 'assets'), { immutable: true, maxAge: '1y', index: false }))
app.use(express.static(dist, {
  index: 'index.html',
  redirect: true, // /web-design-company-dubai → /web-design-company-dubai/
  setHeaders(res, path) {
    if (path.endsWith('.html')) res.set('Cache-Control', 'public, max-age=300')
    else if (/\.(woff2|webp|jpg|png|svg)$/.test(path)) res.set('Cache-Control', 'public, max-age=2592000')
  },
}))
app.use((req, res) => {
  res.status(404)
  const nf = join(dist, '404.html')
  if (existsSync(nf)) return res.sendFile(nf)
  res.type('html').send(`<!doctype html><meta charset="utf-8"><title>Page not found</title><p style="font-family:sans-serif;padding:40px">Page not found. <a href="${HOME}">Go to the homepage</a>.</p>`)
})

const port = process.env.PORT || 3000
app.listen(port, () => console.log(`web.soharon.com listening on ${port}`))
