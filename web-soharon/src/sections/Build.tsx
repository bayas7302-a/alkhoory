import type { CSSProperties } from 'react'
import type { PageConfig } from '../pages/config/types'
import { Icon, Img, MaskLines, Accent } from '../ui/kit'

/** What we build (Figma 166:593) – bento: big dark card + 4 service cards + maintenance strip.
 *  Reuses the .mcard bento styles (modifiers kept for the grid sizes). */
const SLOTS = ['ai', 'meta', 'remarketing', 'tracking']

export default function Build({ c }: { c: PageConfig['build'] }) {
  const [big, ...small] = c.cards
  return (
    <section className="lp-sec lp-sec--light s-manage" id="services" aria-labelledby="manage-title">
      <div className="s-manage__head">
        <div className="s-manage__title">
          <p className="s-manage__label" data-reveal=""><Icon name="label-star" /><span>{c.label}</span></p>
          <h2 className="s-manage__h" id="manage-title" data-mask=""><MaskLines lines={[c.title[0], <Accent>{c.title[1]}</Accent>]} /></h2>
        </div>
        <p className="s-manage__lead" data-reveal="">{c.lead}</p>
      </div>

      <ul className="s-manage__bento" data-manage-bento="">
        <li className="mcard mcard--google">
          <div className="mcard__copy">
            <span className="mcard__chip" aria-hidden="true"><Icon name={big.icon} /></span>
            <div className="mcard__text">
              <h3 className="mcard__h">{big.title}</h3>
              <p className="mcard__p">{big.text}</p>
            </div>
            <ul className="mcard__tags" aria-label="Includes">{big.tags?.map((t) => <li key={t}>{t}</li>)}</ul>
          </div>
          <div className="mcard__visual">
            <div className="mcard__float" style={{ '--ph': '0s' } as CSSProperties}><Img src={big.img} w={1024} h={1024} alt={big.alt} className="mcard__img" /></div>
          </div>
        </li>
        {small.map((s, i) => (
          <li className={`mcard mcard--${SLOTS[i]}`} key={s.title}>
            <div className="mcard__visual">
              <div className="mcard__float" style={{ '--ph': `-${1.25 * (i + 1)}s` } as CSSProperties}><Img src={s.img} w={768} h={432} alt={s.alt} className="mcard__img" /></div>
            </div>
            <div className="mcard__text">
              <h3 className="mcard__title"><span className="mcard__ico" aria-hidden="true"><Icon name={s.icon} /></span><span>{s.title}</span></h3>
              <p className="mcard__p">{s.text}</p>
            </div>
          </li>
        ))}
      </ul>

      <a className="s-manage__seo" href="#get-quote" data-open-form="" data-reveal="" {...{ 'data-track': 'proposal', 'data-track-loc': 'maintenance' }}>
        <span className="s-manage__seo-ico" aria-hidden="true"><Icon name="build-globe" /></span>
        <span className="s-manage__seo-text">
          <span className="s-manage__seo-h">{c.strip[0]}</span>
          <span className="s-manage__seo-p">{c.strip[1]}</span>
        </span>
        <span className="s-manage__seo-arrow" aria-hidden="true"><Icon name="manage-arrow" /></span>
      </a>
    </section>
  )
}
