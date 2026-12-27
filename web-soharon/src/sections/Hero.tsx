import type { PageConfig } from '../pages/config/types'
import { Icon, Img, Knob, KnobButton, MaskLines, Accent, trk } from '../ui/kit'
import { NAV, SITE, tel } from '../ui/site'

export const CHOICES = {
  service: { legend: 'What do you need?', opts: ['Company site', 'E-commerce', 'Portal / Web app'] },
  budget: { legend: 'Your website budget (AED)', opts: ['Below 1K', '1K – 3K', '3K – 7K', '7K+'] },
  start: { legend: 'When do you want to start?', opts: ['ASAP', 'Within 1 month', 'Just exploring'] },
} as const

function Field({ k, label, type = 'text', auto, max = 80 }: { k: string; label: string; type?: string; auto: string; max?: number }) {
  return (
    <div className="lead__field" data-field={k}>
      <label className="lp-sr" htmlFor={`lp-${k}`}>{label}</label>
      <input className="lead__input" id={`lp-${k}`} name={k} type={type} placeholder={label} autoComplete={auto} required minLength={2} maxLength={max} />
      <p className="lead__err" role="alert" />
    </div>
  )
}

/** Hero (Figma 166:137) – nav, headline, offer, trust strip, lead form. */
export default function Hero({ c }: { c: PageConfig['hero'] }) {
  return (
    <header className="lp-sec lp-sec--dark s-hero">
      <div className="s-hero__bg" aria-hidden="true">
        <div className="s-hero__ribbon"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-hero__ribbon-img" eager /></div>
        <div className="s-hero__veil" />
      </div>

      <div className="s-hero__navwrap">
        <nav className="hnav" aria-label="Main" data-hnav="">
          <a className="hnav__logo" href="#top" aria-label="Soharon – back to top"><Icon name="logo-soharon" className="hnav__full" /><Icon name="logo-s-mark" className="hnav__mark" /></a>
          <ul className="hnav__links">
            {NAV.map((n) => <li key={n.id}><a href={`#${n.id}`} data-link={n.id}>{n.label}</a></li>)}
            <li className="hnav__ind" aria-hidden="true" />
          </ul>
          <div className="hnav__actions">
            <a className="hnav__phone" {...trk('phone', 'nav')} href={tel()}>{SITE.phoneDisplay}</a>
            <KnobButton label="Get proposal" size="sm" className="hnav__claim" attrs={{ 'data-open-form': '', ...trk('proposal', 'nav') }} />
            <button type="button" className="hnav__menu" aria-label="Open menu" aria-controls="lp-mmenu" aria-expanded="false" data-mmenu-open=""><Icon name="ui-menu" current /></button>
          </div>
        </nav>
      </div>

      <div className="s-hero__body">
        <div className="s-hero__copy">
          <div className="s-hero__head" style={{ '--k': c.h1[3] } as React.CSSProperties}>
            <p className="s-hero__label" data-hero-in=""><Icon name="sparkle" /><span>{c.eyebrow}</span></p>
            <h1 className="s-hero__title s-hero__title--fit" data-hero-mask="">
              <MaskLines lines={[c.h1[0], <>{c.h1[1]}<Accent>{c.h1[2]}</Accent></>]} />
            </h1>
            <p className="s-hero__platforms" data-hero-in="">
              {c.services.map((s, i) => <span key={s} style={{ display: 'contents' }}>{i > 0 && <i aria-hidden="true">|</i>}<span>{s}</span></span>)}
            </p>
            <div className="s-hero__offer" data-hero-in="">
              <KnobButton label={c.cta} attrs={{ 'data-open-form': '', ...trk('proposal', 'hero') }} />
              <span className="s-hero__vr" aria-hidden="true" />
              <div className="s-hero__price">
                <p><strong>{c.offer[0]}</strong></p>
                <p className="s-hero__price-note">{c.offer[1]}</p>
              </div>
            </div>
          </div>

          <div className="s-hero__trust" data-hero-in="">
            <div className="s-hero__score">
              <Icon name="stars" label="5 stars" />
              <p>The satisfaction score is <span className="accent"><span className="count"><span className="count__num" data-count="96" data-decimals="0" data-prefix="">96</span>%</span></span></p>
              <span className="s-hero__vr s-hero__vr--sm" aria-hidden="true" />
              <p className="s-hero__clients">Trusted by <span className="count"><span className="count__num" data-count="350" data-decimals="0" data-prefix="">350</span>+</span> CLIENTS Around UAE</p>
            </div>
            <ul className="s-hero__logos" aria-label="Rated on">
              <li><Img src="/img/logo-clutch.webp" w={86} h={26} alt="Clutch" /></li>
              <li><Img src="/img/logo-designrush.webp" w={107} h={26} alt="DesignRush" /></li>
              <li><Img src="/img/logo-goodfirms.webp" w={132} h={22} alt="GoodFirms" /></li>
              <li><Img src="/img/logo-sortlist.webp" w={100} h={28} alt="Sortlist" /></li>
            </ul>
          </div>
        </div>

        <div className="s-hero__formcol" id="get-quote">
          <div className="lead" data-lead="">
            <form className="lead__form" data-lead-form="" noValidate>
              <div className="lead__header">
                <h2 className="lead__title">Get your proposal</h2>
                <span className="lead__badge">Free proposal</span>
              </div>
              <div className="lead__row">
                <Field k="name" label="Full name" auto="name" />
                <Field k="company" label="Company name" auto="organization" max={120} />
              </div>
              <div className="lead__row">
                <div className="lead__field" data-field="phone">
                  <div className="lead__input lead__input--phone">
                    <span className="lead__cc">+971</span><span className="lead__sep" aria-hidden="true" />
                    <label className="lp-sr" htmlFor="lp-phone">Phone Number</label>
                    <input id="lp-phone" name="phone" type="tel" inputMode="tel" placeholder="Phone Number" autoComplete="tel-national" required maxLength={14} />
                  </div>
                  <p className="lead__err" role="alert" />
                </div>
                <Field k="email" label="Business email" type="email" auto="email" max={160} />
              </div>

              {(Object.keys(CHOICES) as (keyof typeof CHOICES)[]).map((k) => (
                <fieldset className="lead__choice" data-field={k} key={k}>
                  <legend className="lead__legend">{CHOICES[k].legend}</legend>
                  <div className="seg" data-seg="" role="radiogroup" aria-label={CHOICES[k].legend}>
                    <span className="seg__pill" aria-hidden="true" />
                    {CHOICES[k].opts.map((o) => (
                      <label className="seg__opt" key={o}><input type="radio" name={k} value={o} required /><span>{o}</span></label>
                    ))}
                  </div>
                  <p className="lead__err" role="alert" />
                </fieldset>
              ))}

              <div className="lead__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabIndex={-1} autoComplete="off" /></label></div>

              <div className="slide" data-slide="">
                <div className="slide__fill" aria-hidden="true" />
                <div className="slide__handle" role="button" tabIndex={0} aria-label="Slide or press Enter to get my proposal" data-slide-handle="">
                  <Knob size={50}>
                    <span className="knob__icon slide__icon">
                      <svg className="slide__arrow" viewBox="0 0 21 21" width="21" height="21" fill="none" aria-hidden="true"><path d="M4.5 10.5h12M12 6l4.5 4.5L12 15" stroke="currentColor" strokeWidth="1.4" strokeLinecap="round" strokeLinejoin="round" /></svg>
                      <svg className="slide__check" viewBox="0 0 21 21" width="21" height="21" fill="none" aria-hidden="true"><path d="M4.5 11l4 4 8-9" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" pathLength={1} /></svg>
                    </span>
                  </Knob>
                </div>
                <p className="slide__label"><span className="slide__text">Slide to get my proposal</span><span className="slide__done" aria-live="polite" /></p>
                <span className="slide__chev" aria-hidden="true">
                  {[0, 1, 2].map((i) => <svg key={i} viewBox="0 0 18 18" width="18" height="18" fill="none"><path d="M6.75 4.5L11.25 9L6.75 13.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" /></svg>)}
                </span>
                <button type="submit" className="lp-sr">Get my proposal</button>
              </div>
              <p className="lead__formerr" role="alert" />
              <div className="lead__note">
                <span className="lead__spots" aria-hidden="true"><i /><i /><i /><i /><i /></span>
                <p>We reply within 24 hours with a tailored proposal</p>
              </div>
            </form>

            <div className="lead__success" data-lead-success="" hidden>
              <div className="lead__check" aria-hidden="true">
                <svg viewBox="0 0 48 48" width="48" height="48" fill="none"><path d="M13 25l7 7 15-16" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" pathLength={1} /></svg>
              </div>
              <h2 className="lead__stitle" tabIndex={-1}>Thank you, <span data-lead-name="">there</span>.</h2>
              <p className="lead__stext">We'll send your tailored proposal within 24 hours.</p>
              <a className="lead__wa" {...trk('whatsapp', 'form-thanks')} href={SITE.whatsapp} target="_blank" rel="noopener"><Icon name="whatsapp-logo" current />Chat on WhatsApp</a>
            </div>
          </div>
        </div>
      </div>
    </header>
  )
}
