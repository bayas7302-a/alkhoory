/* Build-time renderer: React → static HTML for each route (no React on the client). */
import { renderToStaticMarkup } from 'react-dom/server'
import type { PageConfig } from './pages/config/types'
import Page from './Page'
import ThankYou from './pages/ThankYou'
import { SITE } from './ui/site'
import { Icon, Knob } from './ui/kit'
import { INDUSTRIES, SITES } from './sections/Portfolio'

const configs = import.meta.glob(['./pages/config/*.ts', '!./pages/config/types.ts'], { eager: true, import: 'default' }) as Record<string, PageConfig | undefined>
export const pages = Object.values(configs).filter((c): c is PageConfig => !!c && typeof c === 'object' && 'slug' in c)

export interface Assets { css: string; js: string; gtm: string }

const esc = (s: string) => s.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;')
const ld = (o: unknown) => `<script type="application/ld+json">${JSON.stringify(o).replace(/</g, '\\u003c')}</script>`

function gtmHead(id: string) {
  if (!id) return ''
  return `<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','${id}');</script>`
}
function gtmBody(id: string) {
  return id ? `<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=${id}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>` : ''
}

function doc(o: { title: string; description: string; path: string; noindex?: boolean; head?: string; body: string; a: Assets; script?: string }) {
  const url = SITE.origin + o.path
  return `<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#050506">
<title>${esc(o.title)}</title>
<meta name="description" content="${esc(o.description)}">
<meta name="robots" content="${o.noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large'}">
<link rel="canonical" href="${url}">
<meta property="og:type" content="website"><meta property="og:url" content="${url}"><meta property="og:title" content="${esc(o.title)}"><meta property="og:description" content="${esc(o.description)}"><meta property="og:image" content="${SITE.origin}/img/og.jpg"><meta property="og:site_name" content="Soharon Infotech"><meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/fonts/poppins-latin-300-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/poppins-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/poppins-latin-500-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/img/hero-ribbon.webp" as="image" fetchpriority="high">
<script id="lp-js-flag">document.documentElement.classList.add('lp-js');setTimeout(function(){if(!window.LP||!window.LP.booted||!window.gsap){document.documentElement.classList.remove('lp-js');}},4000);</script>
<script>window.LP_CFG=${JSON.stringify({ api: '/api/', thanks: '/thank-you/', flip: '/vendor/Flip.min.js' })};window.dataLayer=window.dataLayer||[];</script>
${gtmHead(o.a.gtm)}
<link rel="stylesheet" href="${o.a.css}">
<script src="${o.a.js}" defer></script>
${o.head ?? ''}
</head>
<body class="lp-body">
${gtmBody(o.a.gtm)}${o.body}${o.script ?? ''}
</body>
</html>
`
}

/** Wrap each portfolio grid's cards in <!--pf N alt-->…<!--/pf--> so the server can swap in cards from the admin. */
function markGrids(html: string, alt: string) {
  return html.replace(/(<div class="s-port__grid"[^>]*>)([\s\S]*?<\/article>)(<\/div>)/g, (_, open: string, cards: string, close: string) => {
    const n = (cards.match(/<article /g) || []).length
    return `${open}<!--pf ${n} ${alt}-->${cards}<!--/pf-->${close}`
  })
}

/** Pieces the server needs to draw portfolio cards (server/portfolio.js), plus the starting portfolio data. */
export function partials() {
  return {
    knob: renderToStaticMarkup(<Knob size={52} className="pcard__knob" />),
    iconDomain: renderToStaticMarkup(<Icon name="pf-domain" current />),
    iconArrow: renderToStaticMarkup(<Icon name="pf-arrow" current />),
    industries: INDUSTRIES.map(([label]) => label),
    seed: SITES,
  }
}

export function render(a: Assets): { path: string; html: string }[] {
  const out = pages.map((c) => {
    const path = `/${c.slug}/`
    const faq = { '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: c.faq.items.map(([q, ans]) => ({ '@type': 'Question', name: q, acceptedAnswer: { '@type': 'Answer', text: ans } })) }
    const biz = {
      '@context': 'https://schema.org', '@type': 'LocalBusiness', '@id': SITE.origin + '/#business', name: SITE.name, url: SITE.origin + path,
      image: SITE.origin + '/img/og.jpg', telephone: '+' + SITE.phone, email: SITE.email, priceRange: '$$',
      address: { '@type': 'PostalAddress', streetAddress: 'C102, Compass Building', addressLocality: 'Ras Al Khaimah', addressCountry: 'AE' },
      areaServed: ['Dubai', 'United Arab Emirates'],
      aggregateRating: { '@type': 'AggregateRating', ratingValue: '4.9', reviewCount: '7' },
      sameAs: ['https://www.facebook.com/soharoninfotech', 'https://www.instagram.com/soharoninfotech/', 'https://www.linkedin.com/company/soharoninfotech/', 'https://www.behance.net/soharoninfotech'],
    }
    return { path, html: doc({ title: c.meta.title, description: c.meta.description, path, noindex: c.meta.noindex, head: ld(biz) + ld(faq), body: markGrids(renderToStaticMarkup(<Page c={c} />), c.portfolio.alt), a }) }
  })
  out.push({
    path: '/thank-you/',
    html: doc({
      title: 'Thank you | Soharon Infotech', description: 'Thanks for your enquiry. We reply within 24 hours with a tailored proposal.', path: '/thank-you/', noindex: true,
      body: markGrids(renderToStaticMarkup(<ThankYou />), 'web design company in Dubai'), a,
      script: `<script>(function(){var n=new URLSearchParams(location.search).get('n');if(n){n=n.replace(/[^\\p{L}\\p{M}' -]/gu,'').slice(0,40);if(n)document.querySelector('[data-ty-name]').textContent=n;}})();</script>`,
    }),
  })
  return out
}
