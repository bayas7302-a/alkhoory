/* Floating UI: bottom dock (tablet/phone), desktop float buttons, phone menu. */
import { Icon, KnobButton, trk } from '../ui/kit'
import { NAV, SITE, tel } from '../ui/site'

const DOCK = NAV.filter((n) => n.id !== 'reviews')

export function Dock() {
  return (
    <nav className="dock" aria-label="Quick links" data-dock="">
      <a className="dock__home" href="#top" aria-label="Back to top"><Icon name="logo-s-mark" className="dock__smark" /></a>
      <span className="dock__gap" aria-hidden="true" />
      <ul className="dock__items">
        {DOCK.map((n) => (
          <li key={n.id}>
            <a className="dock__item" href={`#${n.id}`} data-dock-item={n.id} data-dock-sec={n.id}>
              <Icon name={n.icon} current className="dock__ico" />
              <span className="dock__label">{n.label}</span>
              <span className="dock__dot" aria-hidden="true" />
            </a>
          </li>
        ))}
      </ul>
      <span className="dock__pill" aria-hidden="true" data-dock-pill="" />
      <span className="dock__sep" aria-hidden="true" />
      <a className="dock__call" {...trk('phone', 'dock')} href={tel()} aria-label={`Call ${SITE.phoneDisplay}`}><Icon name="footer-phone" current /></a>
      <a className="dock__wa" {...trk('whatsapp', 'dock')} href={SITE.whatsapp} target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><Icon name="whatsapp-logo" current /></a>
      <KnobButton label="Get proposal" size="sm" className="dock__claim" attrs={{ 'data-open-form': '', ...trk('proposal', 'dock') }} />
      <a className="dock__gift" {...trk('proposal', 'dock-gift')} href="#get-quote" data-open-form="" aria-label="Get my website proposal"><Icon name="ui-gift" /></a>
    </nav>
  )
}

export function FloatContact() {
  return (
    <div className="fcontact" aria-label="Contact us">
      <a className="fcontact__btn fcontact__call" {...trk('phone', 'float')} href={tel()} aria-label={`Call ${SITE.phoneDisplay}`}>
        <Icon name="footer-phone" current /><span className="fcontact__tip">{SITE.phoneDisplay}</span>
      </a>
      <a className="fcontact__btn fcontact__wa" {...trk('whatsapp', 'float')} href={SITE.whatsapp} target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <Icon name="whatsapp-logo" current /><span className="fcontact__tip">Chat on WhatsApp</span>
      </a>
    </div>
  )
}

export function MobileMenu() {
  return (
    <>
      <button type="button" className="mfab" aria-label="Open menu" aria-controls="lp-mmenu" aria-expanded="false" tabIndex={-1} data-mmenu-open="" data-mfab=""><Icon name="ui-menu" current /></button>
      <div className="mmenu" id="lp-mmenu" hidden data-mmenu="">
        <div className="mmenu__backdrop" data-mmenu-close="" />
        <div className="mmenu__box" role="dialog" aria-modal="true" aria-label="Menu" tabIndex={-1}>
          <div className="mmenu__top" data-mm-in="">
            <span className="mmenu__label">Menu</span>
            <button type="button" className="mmenu__close" data-mmenu-close="" aria-label="Close menu"><Icon name="popup-close" /></button>
          </div>
          <ul className="mmenu__links">
            {NAV.map((n) => <li data-mm-in="" key={n.id}><a className="mmenu__link" href={`#${n.id}`} data-mm-link="" data-link={n.id}>{n.label}</a></li>)}
          </ul>
          <div className="mmenu__contact" data-mm-in="">
            <a className="mmenu__ci" {...trk('phone', 'menu')} href={tel()}>{SITE.phoneDisplay}</a>
            <a className="mmenu__ci" {...trk('email', 'menu')} href={`mailto:${SITE.email}`}>{SITE.email}</a>
          </div>
          <div className="mmenu__cta" data-mm-in="">
            <KnobButton label="Get proposal" size="sm" className="mmenu__claim" attrs={{ 'data-open-form': '', 'data-mm-link': '', ...trk('proposal', 'menu') }} />
            <a className="mmenu__wa" {...trk('whatsapp', 'menu')} href={SITE.whatsapp} target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><Icon name="whatsapp-logo" current /></a>
          </div>
        </div>
      </div>
    </>
  )
}
