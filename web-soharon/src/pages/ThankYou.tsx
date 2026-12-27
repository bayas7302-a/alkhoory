import { Icon, KnobButton, trk } from '../ui/kit'
import { SITE } from '../ui/site'
import { SiteCard, SITES } from '../sections/Portfolio'

/** /thank-you/ (noindex). The first name comes from ?n= and is filled in by a small inline script. */
export default function ThankYou() {
  const cards = SITES.filter((s) => s.featured).slice(0, 3)
  return (
    <div className="lp-page" id="top">
      <header className="lp-sec lp-sec--dark s-hero ty">
        <div className="s-hero__bg" aria-hidden="true">
          <div className="s-hero__ribbon"><img src="/img/hero-ribbon.webp" width={1536} height={1024} alt="" className="s-hero__ribbon-img" fetchPriority="high" /></div>
          <div className="s-hero__veil" />
        </div>
        <div className="ty__in">
          <a className="ty__logo" href="/web-design-company-dubai/" aria-label="Soharon – home"><Icon name="logo-soharon" /></a>
          <div className="ty__check" aria-hidden="true"><svg viewBox="0 0 48 48" width="48" height="48" fill="none"><path d="M13 25l7 7 15-16" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" /></svg></div>
          <h1 className="ty__title">Thanks, <span data-ty-name="">there</span>!</h1>
          <p className="ty__text">We'll send your tailored proposal within 24 hours.</p>
          <div className="ty__actions">
            <a className="s-footer__wa" {...trk('whatsapp', 'thank-you')} href={SITE.whatsapp} target="_blank" rel="noopener"><Icon name="whatsapp-logo" current /><span>Chat on WhatsApp</span></a>
            <KnobButton label="Back to the website" href="/web-design-company-dubai/" />
          </div>
        </div>
      </header>
      <main className="lp-sec lp-sec--light s-cases s-port ty__work">
        <div className="s-cases__in">
          <h2 className="ty__h2">While you wait, see some of our work</h2>
          <div className="s-port__grid">{cards.map((s, i) => <SiteCard s={s} dark={i === 0} alt="web design company in Dubai" key={s.domain} />)}</div>
        </div>
      </main>
    </div>
  )
}
