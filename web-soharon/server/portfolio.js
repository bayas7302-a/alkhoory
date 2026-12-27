// Portfolio: stored in MySQL, drawn into the pre-built pages at request time (same card markup as src/sections/Portfolio.tsx).
import { readFileSync, existsSync } from 'node:fs'
import { join } from 'node:path'
import { q, hasDb } from './db.js'

let P = { knob: '', iconDomain: '', iconArrow: '', industries: [], seed: [] }
export function loadPartials(dist) {
  const f = join(dist, '_partials', 'portfolio.json')
  if (existsSync(f)) P = JSON.parse(readFileSync(f, 'utf8'))
  return P
}
export const industries = () => P.industries

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#x27;' })[c])

/** Fill an empty table with the sites the page was built with. */
export async function seedIfEmpty() {
  if (!hasDb()) return
  const [{ n }] = await q('SELECT COUNT(*) AS n FROM portfolio')
  if (n > 0 || !P.seed.length) return
  for (const s of P.seed) {
    await q(`INSERT IGNORE INTO portfolio (domain, name, url, category, industry, type, platform, site_type, description, screenshot, featured, visible, verified, sort_order)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,1,?,?)`,
      [s.domain, s.name, s.url, s.category, s.industry, s.type, s.platform, s.siteType, s.description, s.screenshot || '', s.featured ? 1 : 0, s.verified ? 1 : 0, s.order || 100])
  }
  console.log(`[portfolio] seeded ${P.seed.length} sites`)
}

/** Visible sites in page order, in the shape the browser script expects. */
export async function publicSites() {
  const rows = await q('SELECT * FROM portfolio WHERE visible = 1 ORDER BY featured DESC, sort_order ASC, id ASC')
  return rows.map((r) => ({
    domain: r.domain, name: r.name, url: r.url, category: r.category, industry: r.industry, type: r.type,
    platform: r.platform, siteType: r.site_type, description: r.description, featured: !!r.featured, screenshot: r.screenshot,
  }))
}

/** Mirrors SiteCard() in src/sections/Portfolio.tsx and card() in src/client/07-portfolio.js. */
function card(s, dark, alt, eager) {
  const media = s.screenshot
    ? `<img src="${esc(s.screenshot)}" width="1600" height="1012" alt="${esc(`${s.name} website designed by Soharon, ${alt}`)}" class="pcard__shot" loading="${eager ? 'eager' : 'lazy'}" decoding="async"/>`
    : `<span class="pcard__ph" aria-hidden="true">${esc(s.domain)}</span>`
  return `<article class="pcard${dark ? ' pcard--dark' : ''}" data-type="${esc(s.type)}" data-industry="${esc(s.industry)}"><div class="pcard__media">${media}` +
    `<span class="pcard__overlay" aria-hidden="true"></span><span class="pcard__glow" aria-hidden="true"></span><span class="pcard__chip">${esc(s.category)}</span>` +
    `<span class="pcard__live"><i aria-hidden="true"></i>Live</span></div><div class="pcard__body"><div class="pcard__tb"><h3 class="pcard__name">${esc(s.name)}</h3>` +
    `<p class="pcard__domain">${P.iconDomain}${esc(s.domain)}</p></div><div class="pcard__row"><p class="pcard__desc">${esc(s.description)}</p>${P.knob}</div>` +
    `<div class="pcard__foot"><ul class="pcard__tags"><li>${esc(s.platform)}</li><li>${esc(s.siteType)}</li></ul>` +
    `<a class="pcard__visit" href="${esc(s.url)}" target="_blank" rel="noopener" data-track="portfolio" data-track-loc="card" data-domain="${esc(s.domain)}">Visit site${P.iconArrow}` +
    `<span class="lp-sr"> ${esc(s.name)} (opens in a new tab)</span></a></div></div></article>`
}

/** Swap the built-in cards and #pf-data for the current portfolio. */
export function fillPage(html, sites) {
  if (!html.includes('<!--pf ')) return html
  html = html.replace(/<!--pf (\d+) ([^>]*?)-->[\s\S]*?<!--\/pf-->/g, (_, n, alt) =>
    `<!--pf ${n} ${alt}-->${sites.slice(0, +n).map((s, i) => card(s, i === 0, alt, false)).join('')}<!--/pf-->`)
  return html.replace(/(<script type="application\/json" id="pf-data">)([\s\S]*?)(<\/script>)/, (m, a, json, b) => {
    try {
      const cfg = JSON.parse(json)
      cfg.sites = sites
      return a + JSON.stringify(cfg).replace(/</g, '\\u003c') + b
    } catch { return m }
  })
}
