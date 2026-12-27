import type { PageConfig } from '../pages/config/types'
import { Icon, MaskLines, Accent } from '../ui/kit'

/** FAQ (Figma 166:1685) – accordion, one open at a time. JSON-LD is emitted in the page head. */
export default function Faq({ c }: { c: PageConfig['faq'] }) {
  return (
    <section className="lp-sec lp-sec--dark s-faq" id="faq" data-nav="faq" aria-labelledby="faq-title">
      <div className="s-faq__bg" aria-hidden="true">
        <span className="s-faq__grid" />
        <span className="s-faq__glow s-faq__glow--l" />
        <span className="s-faq__glow s-faq__glow--r" />
      </div>
      <div className="s-faq__in">
        <div className="s-faq__intro">
          <p className="lp-eyebrow lp-eyebrow--sparkle s-faq__label" data-reveal=""><Icon name="ui-label-star" /><span>FAQ</span></p>
          <h2 className="s-faq__title" id="faq-title" data-mask=""><MaskLines lines={['Frequently Asked', <Accent>Questions</Accent>]} /></h2>
          <p className="s-faq__lead" data-reveal="" data-delay="0.15">{c.lead}</p>
        </div>
        <div className="s-faq__list" data-faq="" data-reveal-stagger="0.06">
          {c.items.map(([q, a], i) => {
            const open = i === 0
            const n = i + 1
            return (
              <div className={`s-faq__item${open ? ' is-open' : ''}`} data-faq-item="" key={n}>
                <h3 className="s-faq__h">
                  <button className="s-faq__q" type="button" id={`faq-q-${n}`} aria-expanded={open ? 'true' : 'false'} aria-controls={`faq-a-${n}`}>
                    <span className="s-faq__num" aria-hidden="true">{String(n).padStart(2, '0')}</span>
                    <span className="s-faq__qt">{q}</span>
                    <span className="s-faq__tog" aria-hidden="true">
                      <svg viewBox="0 0 18 18" width="18" height="18" fill="none" focusable="false"><path className="s-faq__tog-v" d="M9 5.25V12.75" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" /><path d="M5.25 9H12.75" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" /></svg>
                    </span>
                  </button>
                </h3>
                <div className="s-faq__a" id={`faq-a-${n}`} role="region" aria-labelledby={`faq-q-${n}`} {...(open ? {} : { inert: '' as unknown as boolean })}>
                  <div className="s-faq__a-in"><p>{a}</p></div>
                </div>
              </div>
            )
          })}
        </div>
      </div>
    </section>
  )
}
