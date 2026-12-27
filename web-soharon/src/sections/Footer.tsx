import type { PageConfig } from '../pages/config/types'
import { Icon, Img, KnobButton, MaskLines, Accent, trk } from '../ui/kit'
import { SITE, SOCIALS, tel } from '../ui/site'

/** Footer (Figma 166:2021) – closing CTA, contact, accreditation, socials, outlined wordmark. */
export default function Footer({ c }: { c: PageConfig['footer'] }) {
  return (
    <footer className="lp-sec lp-sec--dark s-footer" id="contact" data-nav="contact" data-footer="">
      <div className="s-footer__bg" aria-hidden="true">
        <span className="s-footer__grid" />
        <span className="s-footer__ribbon"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-footer__ribbon-img" /></span>
        <span className="s-footer__veil" />
        <span className="s-footer__glow" />
        <span className="s-footer__mark" data-footer-mark="">
          {['', ' s-footer__word--light'].map((m) => (
            <svg key={m} className={`s-footer__word${m}`} viewBox="0 0 1256 200" preserveAspectRatio="xMidYMax meet" focusable="false"><text x="628" y="186" textAnchor="middle" textLength="1250" lengthAdjust="spacingAndGlyphs">SOHARON</text></svg>
          ))}
        </span>
      </div>
      <div className="s-footer__in">
        <div className="s-footer__cta">
          <div className="s-footer__copy">
            <p className="lp-eyebrow lp-eyebrow--sparkle s-footer__label" data-reveal=""><Icon name="ui-label-star" /><span>{c.label}</span></p>
            <h2 className="s-footer__title" data-mask=""><MaskLines lines={[c.title[0], <><Accent>{c.title[1]}</Accent>{c.title[2]}</>]} /></h2>
            <p className="s-footer__lead" data-reveal="" data-delay="0.2">{c.lead}</p>
          </div>
          <div className="s-footer__actions" data-reveal="" data-delay="0.3">
            <KnobButton label={c.cta} attrs={{ 'data-open-form': '', ...trk('proposal', 'footer') }} />
            <a className="s-footer__wa" {...trk('whatsapp', 'footer')} href={SITE.whatsapp} target="_blank" rel="noopener"><Icon name="whatsapp-logo" current /><span>Chat on WhatsApp</span></a>
          </div>
        </div>
        <span className="s-footer__divider" aria-hidden="true" />
        <div className="s-footer__info" data-reveal-stagger="0.08">
          <div className="s-footer__brand">
            <a className="s-footer__logo" href="#top" aria-label="Soharon – back to top"><Icon name="logo-soharon" /></a>
            <p className="s-footer__about">{c.about}</p>
          </div>
          <div className="s-footer__contact">
            <p className="s-footer__h">Contact</p>
            <ul className="s-footer__list">
              <li><a className="s-footer__ci" {...trk('phone', 'footer')} href={tel()}><span className="s-footer__chip"><Icon name="footer-phone" /></span><span>{SITE.phoneDisplay}</span></a></li>
              <li><a className="s-footer__ci" {...trk('email', 'footer')} href={`mailto:${SITE.email}`}><span className="s-footer__chip"><Icon name="footer-mail" /></span><span>{SITE.email}</span></a></li>
              <li><span className="s-footer__ci"><span className="s-footer__chip"><Icon name="footer-pin" /></span><span>{SITE.address}</span></span></li>
            </ul>
          </div>
          <div className="s-footer__acc">
            <p className="s-footer__h">Our accreditation</p>
            <p className="s-footer__about s-footer__about--acc">We are one of the leading digital and IT service companies, featured on numerous listing platforms and recognized for our excellent work.</p>
            <ul className="s-footer__logos" aria-label="Listed on">
              <li><Img src="/img/logo-clutch.webp" w={69} h={21} alt="Clutch" /></li>
              <li><Img src="/img/logo-designrush.webp" w={86} h={21} alt="DesignRush" /></li>
              <li><Img src="/img/logo-goodfirms.webp" w={106} h={18} alt="GoodFirms" /></li>
              <li><Img src="/img/logo-sortlist.webp" w={80} h={22} alt="Sortlist" /></li>
            </ul>
          </div>
        </div>
        <div className="s-footer__bar">
          <p className="s-footer__copy-r">2019 - <span data-year="">{new Date().getFullYear()}</span> © SOHARON INFOTECH | ALL RIGHTS RESERVED</p>
          <ul className="s-footer__social" aria-label="Soharon on social media">
            {SOCIALS.map(([k, label, url]) => <li key={k}><a href={url} target="_blank" rel="noopener" aria-label={label}><Icon name={`footer-${k}`} current /></a></li>)}
          </ul>
        </div>
      </div>
    </footer>
  )
}
