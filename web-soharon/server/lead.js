// POST /api/lead – validate, send ONE email to the two fixed recipients, return {ok:true}.
import nodemailer from 'nodemailer'
import { q, hasDb } from './db.js'
import { str, sourceOf } from './util.js'

// Fixed by the brief: form emails go only to these two addresses.
const RECIPIENTS = ['info@soharon.com', 'jameer7302@gmail.com']

export const CHOICES = {
  service: ['Company site', 'E-commerce', 'Portal / Web app'],
  budget: ['Below 1K', '1K – 3K', '3K – 7K', '7K+'],
  start: ['ASAP', 'Within 1 month', 'Just exploring'],
}
const HIDDEN = ['page_url', 'landing_page', 'first_landing', 'gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'referrer']

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c])

export function validate(body) {
  const b = body && typeof body === 'object' ? body : {}
  const v = {
    name: str(b.name, 80), company: str(b.company, 120), email: str(b.email, 160).toLowerCase(),
    service: str(b.service, 40), budget: str(b.budget, 40), start: str(b.start, 40),
  }
  const fields = {}
  if (v.name.length < 2) fields.name = 'Please enter your full name.'
  if (v.company.length < 2) fields.company = 'Please enter your company name.'
  const digits = str(b.phone, 30).replace(/\D/g, '').replace(/^0+/, '').replace(/^971/, '')
  if (!/^5\d{8}$/.test(digits)) fields.phone = 'Please enter a UAE mobile, e.g. 50 123 4567.'
  v.phone = '+971' + digits
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.email)) fields.email = 'Please enter a valid email.'
  for (const k of Object.keys(CHOICES)) if (!CHOICES[k].includes(v[k])) fields[k] = 'Please choose one option'
  for (const k of HIDDEN) v[k] = str(b[k], 500)
  v.visit_id = str(b.visit_id, 22).replace(/[^A-Za-z0-9_-]/g, '')
  v.spam = !!str(b.website) || !(Number(b.t) >= 3000) // honeypot filled, or sent within 3 s of page load
  v.submitted_at = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Dubai', dateStyle: 'medium', timeStyle: 'short' }) + ' (Dubai)'
  return { v, fields }
}

let transport = null
function mailer() {
  if (transport) return transport
  const { SMTP_HOST, SMTP_PORT = '465', SMTP_USER, SMTP_PASS } = process.env
  if (!SMTP_HOST || !SMTP_USER || !SMTP_PASS) return null
  transport = nodemailer.createTransport({ host: SMTP_HOST, port: +SMTP_PORT, secure: +SMTP_PORT === 465, auth: { user: SMTP_USER, pass: SMTP_PASS } })
  return transport
}

function emailHtml(v) {
  const rows = [
    ['Full name', v.name], ['Company', v.company], ['Phone', v.phone], ['Email', v.email],
    ['What they need', v.service], ['Budget (AED)', v.budget], ['Start', v.start], ['Submitted', v.submitted_at],
  ]
  const extra = HIDDEN.map((k) => [k, v[k] || '–'])
  const tr = ([k, val], i) => `<tr style="background:${i % 2 ? '#fafafa' : '#fff'}"><td style="padding:10px 14px;color:#54595E;width:170px;border-bottom:1px solid #eee">${esc(k)}</td><td style="padding:10px 14px;color:#121214;border-bottom:1px solid #eee">${esc(val)}</td></tr>`
  return `<div style="font-family:Arial,Helvetica,sans-serif;max-width:640px;margin:0 auto">
<h2 style="margin:0 0 4px;font-weight:600;color:#121214">New website lead</h2>
<p style="margin:0 0 18px;color:#54595E">${esc(v.company)} · ${esc(v.budget)} · from ${esc(v.landing_page || 'web.soharon.com')}</p>
<table style="width:100%;border-collapse:collapse;border:1px solid #eee;font-size:14px">${rows.map(tr).join('')}</table>
<h3 style="margin:26px 0 8px;font-weight:600;color:#121214;font-size:15px">Tracking</h3>
<table style="width:100%;border-collapse:collapse;border:1px solid #eee;font-size:13px">${extra.map(tr).join('')}</table>
<p style="margin:18px 0 0;color:#8A8F96;font-size:12px">Reply to this email to answer ${esc(v.name)} directly. WhatsApp: https://wa.me/${v.phone.replace('+', '')}</p></div>`
}

export async function sendLead(v) {
  const t = mailer()
  if (!t) throw new Error('SMTP is not configured (set SMTP_HOST, SMTP_USER, SMTP_PASS).')
  await t.sendMail({
    from: { name: 'web.soharon.com', address: process.env.SMTP_FROM || process.env.SMTP_USER },
    to: RECIPIENTS,
    replyTo: { name: v.name, address: v.email },
    subject: `New website lead – ${v.company} – ${v.budget}`,
    html: emailHtml(v),
    text: Object.entries(v).filter(([k]) => k !== 'spam').map(([k, val]) => `${k}: ${val}`).join('\n'),
  })
}

/** Save the lead (if a database is set up) and mark its visit as converted. Returns the new id or null. */
export async function saveLead(v, { ip = '', ua = '', emailSent = false } = {}) {
  if (!hasDb()) return null
  const src = sourceOf(v)
  const r = await q(
    `INSERT INTO leads (name, company, phone, email, service, budget, start_time, landing_page, first_landing, page_url, referrer, source,
      gclid, gbraid, wbraid, utm_source, utm_medium, utm_campaign, utm_term, utm_content, visit_id, ip, user_agent, email_sent)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)`,
    [v.name, v.company, v.phone, v.email, v.service, v.budget, v.start, v.landing_page.slice(0, 200), v.first_landing.slice(0, 200), v.page_url,
      v.referrer, src.source, v.gclid.slice(0, 300), v.gbraid.slice(0, 300), v.wbraid.slice(0, 300), v.utm_source.slice(0, 200), v.utm_medium.slice(0, 200),
      v.utm_campaign.slice(0, 200), v.utm_term.slice(0, 200), v.utm_content.slice(0, 200), v.visit_id, ip.slice(0, 45), ua.slice(0, 300), emailSent ? 1 : 0])
  if (v.visit_id) await q('UPDATE visits SET lead = 1 WHERE vid = ?', [v.visit_id]).catch(() => {})
  return r.insertId
}
export const markEmailed = (id) => (id ? q('UPDATE leads SET email_sent = 1 WHERE id = ?', [id]).catch(() => {}) : null)
