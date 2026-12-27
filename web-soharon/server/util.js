// Shared helpers.
export const str = (v, max = 200) => (typeof v === 'string' ? v.trim().replace(/[\u0000-\u001f\u007f]/g, ' ').slice(0, max) : '')

const SEARCH = { google: 'Google', bing: 'Bing', yahoo: 'Yahoo', duckduckgo: 'DuckDuckGo', yandex: 'Yandex', ecosia: 'Ecosia' }
const SOCIAL = { facebook: 'Facebook', instagram: 'Instagram', linkedin: 'LinkedIn', 't.co': 'X / Twitter', twitter: 'X / Twitter', youtube: 'YouTube', tiktok: 'TikTok', whatsapp: 'WhatsApp' }

/** Where a visit came from: { source, medium, paid } */
export function sourceOf({ utm_source, utm_medium, gclid, gbraid, wbraid, referrer }, ownHost = '') {
  if (gclid || gbraid || wbraid) return { source: 'Google Ads', medium: 'cpc', paid: 1 }
  if (utm_source) {
    const m = (utm_medium || '').toLowerCase()
    return { source: utm_source.slice(0, 120), medium: m.slice(0, 120), paid: /cpc|ppc|paid|ads?$/.test(m) ? 1 : 0 }
  }
  let host = ''
  try { host = new URL(referrer).hostname.replace(/^www\./, '') } catch { /* no referrer */ }
  if (!host || (ownHost && host.endsWith(ownHost.replace(/^www\./, '')))) return { source: 'Direct', medium: '', paid: 0 }
  for (const k in SEARCH) if (host.includes(k + '.')) return { source: SEARCH[k], medium: 'organic', paid: 0 }
  for (const k in SOCIAL) if (host.includes(k)) return { source: SOCIAL[k], medium: 'social', paid: 0 }
  return { source: host.slice(0, 120), medium: 'referral', paid: 0 }
}

export const isBot = (ua = '') => /bot|crawl|spider|slurp|headless|lighthouse|pagespeed|preview|facebookexternalhit|curl|wget|python|axios|node-fetch/i.test(ua)
