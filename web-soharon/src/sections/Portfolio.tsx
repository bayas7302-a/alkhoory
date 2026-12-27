import type { PageConfig } from '../pages/config/types'
import { Icon, Img, Knob, KnobButton, Count, MaskLines, Accent } from '../ui/kit'
import data from '../data/portfolio.json'

export type Site = (typeof data)[number]

// Screenshot files present in public/portfolio/ at build time; cards without one show the placeholder slot.
const SHOTS = new Set(Object.keys(import.meta.glob('/public/portfolio/*.webp')).map((k) => k.replace('/public', '')))
const withShot = (s: Site): Site => ({ ...s, screenshot: SHOTS.has(`/portfolio/${s.domain}.webp`) ? `/portfolio/${s.domain}.webp` : '' })
export const SITES = [...data].sort((a, b) => a.order - b.order).map(withShot)

export const INDUSTRIES: [string, string][] = [
  ['Automotive', 'car'], ['Interior Design', 'sofa'], ['Real Estate', 'building'], ['Construction', 'crane'], ['Industrial', 'wrench'],
  ['Gold & Trading', 'gold'], ['Fashion & Retail', 'shirt'], ['Healthcare', 'health'], ['Food & Beverage', 'food'], ['Travel & Tourism', 'plane'],
  ['Logistics', 'truck'], ['Legal & Consulting', 'scale'], ['Technology', 'chip'],
]
const TABS: [string, string, string][] = [['all', 'All work', 'grid'], ['website', 'Websites', 'globe'], ['ecommerce', 'E-commerce', 'bag']]
const PAGE = 9

/** One site card. Markup is mirrored by card() in client/07-portfolio.js. */
export function SiteCard({ s, dark = false, alt }: { s: Site; dark?: boolean; alt: string }) {
  return (
    <article className={`pcard${dark ? ' pcard--dark' : ''}`} data-type={s.type} data-industry={s.industry}>
      <div className="pcard__media">
        {s.screenshot
          ? <Img src={s.screenshot} w={1600} h={1012} alt={`${s.name} website designed by Soharon, ${alt}`} className="pcard__shot" />
          : <span className="pcard__ph" aria-hidden="true">{s.domain}</span>}
        <span className="pcard__overlay" aria-hidden="true" />
        <span className="pcard__glow" aria-hidden="true" />
        <span className="pcard__chip">{s.category}</span>
        <span className="pcard__live"><i aria-hidden="true" />Live</span>
      </div>
      <div className="pcard__body">
        <div className="pcard__tb">
          <h3 className="pcard__name">{s.name}</h3>
          <p className="pcard__domain"><Icon name="pf-domain" current />{s.domain}</p>
        </div>
        <div className="pcard__row">
          <p className="pcard__desc">{s.description}</p>
          <Knob size={52} className="pcard__knob" />
        </div>
        <div className="pcard__foot">
          <ul className="pcard__tags"><li>{s.platform}</li><li>{s.siteType}</li></ul>
          <a className="pcard__visit" href={s.url} target="_blank" rel="noopener" data-track="portfolio" data-track-loc="card" data-domain={s.domain}>
            Visit site<Icon name="pf-arrow" current /><span className="lp-sr"> {s.name} (opens in a new tab)</span>
          </a>
        </div>
      </div>
    </article>
  )
}

/** Portfolio (Figma 166:673) – filter bar, card grid, load more, trusted band. */
export default function Portfolio({ c }: { c: PageConfig['portfolio'] }) {
  const sites = SITES
  const first = sites.filter((s) => s.featured).slice(0, PAGE)
  return (
    <section className="lp-sec lp-sec--light s-cases s-port" id="work" aria-labelledby="work-title">
      <div className="s-cases__in">
        <header className="s-cases__head">
          <div className="s-cases__titlewrap">
            <p className="s-cases__label" data-reveal=""><Icon name="cases-star" /><span>{c.label}</span></p>
            <h2 className="s-cases__title" id="work-title" data-mask=""><MaskLines lines={[c.title[0], <>{c.title[1]}<Accent>{c.title[2]}</Accent></>]} /></h2>
          </div>
          <p className="s-cases__lead" data-reveal="" data-delay="0.15">{c.lead}</p>
        </header>

        <div className="pf" data-reveal="">
          <div className="pf__tabs" role="group" aria-label="Website type">
            {TABS.map(([k, label, icon]) => (
              <button type="button" className={`pf__tab${k === 'all' ? ' is-active' : ''}`} aria-pressed={k === 'all' ? 'true' : 'false'} data-pf-type={k} key={k}>
                <span className="pf__tab-ico"><Icon name={`pf-${icon}`} current /></span><span>{label}</span>
              </button>
            ))}
          </div>
          <div className="pf__scroller">
            <div className="pf__track" role="group" aria-label="Industry" data-pf-track="">
              {INDUSTRIES.map(([label, icon]) => (
                <button type="button" className="pf__chip" aria-pressed="false" data-pf-ind={label} key={label}><Icon name={`pf-${icon}`} current /><span>{label}</span></button>
              ))}
            </div>
          </div>
          <div className="pf__arrows">
            <button type="button" className="pf__arrow" data-pf-dir="-1" aria-label="Scroll industries left"><Icon name="pf-left" current /></button>
            <button type="button" className="pf__arrow pf__arrow--dark" data-pf-dir="1" aria-label="Scroll industries right"><Icon name="pf-right" current /></button>
          </div>
        </div>

        <div className="s-port__grid" data-pf-grid="" data-reveal-stagger="0.08" aria-live="polite">
          {first.map((s, i) => <SiteCard s={s} dark={i === 0} alt={c.alt} key={s.domain} />)}
        </div>
        <p className="s-port__empty" data-pf-empty="" hidden>More websites for this industry are coming soon. <a href="#get-quote" data-open-form="">Ask us for examples</a>.</p>

        <div className="s-cases__more" data-pf-more="">
          <KnobButton label="View more websites" tag="button" theme="light" icon="down" className="s-cases__more-btn" attrs={{ 'data-pf-load': '' }} />
          <div className="s-cases__progress">
            <span className="s-cases__bar" aria-hidden="true"><span className="s-cases__bar-fill" data-pf-bar="" style={{ width: `${(first.length / sites.length) * 100}%` }} /></span>
            <p className="s-cases__count" data-pf-count="">Showing {first.length} featured sites</p>
          </div>
        </div>

        <div className="s-cases__trusted" data-reveal="">
          <span className="s-cases__tglow s-cases__tglow--l" aria-hidden="true" />
          <span className="s-cases__tglow s-cases__tglow--r" aria-hidden="true" />
          <div className="s-cases__stat">
            <p className="s-cases__tlabel"><Icon name="cases-star" /><span>Trusted by</span></p>
            <div className="s-cases__tnum">
              <p className="s-cases__big"><Count n={350} suffix="+" accentSuffix /></p>
              <p className="s-cases__cap"><strong>Clients</strong><span>Around UAE</span></p>
            </div>
          </div>
          <div className="s-cases__rating">
            <p className="s-cases__stars" role="img" aria-label="5 out of 5 stars">{[0, 1, 2, 3, 4].map((i) => <Icon key={i} name="cases-rating-star" />)}</p>
            <p className="s-cases__score"><strong><Count n={96} suffix="%" /></strong><span>satisfaction score</span></p>
          </div>
          <span className="s-cases__vr" aria-hidden="true" />
          <div className="s-cases__marquee">
            <ul className="s-cases__track" aria-label="Clients">
              {[0, 1].map((r) => CLIENTS.map(([img, name]) => (
                <li key={r + img} aria-hidden={r ? 'true' : undefined}><Img src={`/img/${img}.webp`} w={128} h={40} alt={r ? '' : name} /></li>
              )))}
            </ul>
          </div>
        </div>
      </div>
      <script type="application/json" id="pf-data" dangerouslySetInnerHTML={{ __html: JSON.stringify({ alt: c.alt, page: PAGE, sites }).replace(/</g, '\\u003c') }} />
    </section>
  )
}

const CLIENTS = [
  ['cases-client-design-street', 'Design Street'], ['cases-client-network-media', 'Network Media'], ['cases-client-heriot-watt', 'Heriot-Watt University'],
  ['cases-client-quplast', 'Quplast'], ['cases-client-savvy', 'Savvy'], ['cases-client-imova', 'Imova'],
]
