import type { PageConfig } from '../pages/config/types'
import { Icon, Img, MaskLines } from '../ui/kit'

const ICONS = ['approach-strategy', 'approach-execution', 'approach-monitor', 'approach-reporting']

/** Built on the right technology (Figma 166:1491) – dark, process line + four glass cards. */
export default function Tech({ c }: { c: PageConfig['tech'] }) {
  return (
    <section className="lp-sec lp-sec--dark s-approach" id="technology" aria-labelledby="approach-title">
      <div className="s-approach__bg" aria-hidden="true">
        <span className="s-approach__grid" />
        <span className="s-approach__ribbon"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-approach__ribbon-img" /></span>
        <span className="s-approach__veil" />
      </div>
      <div className="lp-in s-approach__in">
        <header className="s-approach__head">
          <h2 className="lp-h2 s-approach__title" id="approach-title" data-mask=""><MaskLines lines={c.title} /></h2>
          <p className="s-approach__lead" data-reveal="" data-delay="0.15">{c.lead}</p>
        </header>
        <div className="s-approach__flow" data-approach="">
          <span className="s-approach__line" aria-hidden="true"><span className="s-approach__fill" /></span>
          <ol className="s-approach__steps">
            {c.cards.map(([title, text], i) => (
              <li className={`s-approach__step${i === 0 ? ' is-lit is-active' : ''}`} key={title}>
                <span className="s-approach__dot" aria-hidden="true" />
                <article className="s-approach__card">
                  <div className="s-approach__top">
                    <span className="s-approach__chip"><Icon name={ICONS[i]} current /></span>
                    <span className="s-approach__no" aria-hidden="true">{String(i + 1).padStart(2, '0')}</span>
                  </div>
                  <h3 className="s-approach__ctitle"><b>{title}</b></h3>
                  <p className="s-approach__text">{text}</p>
                </article>
              </li>
            ))}
          </ol>
        </div>
      </div>
    </section>
  )
}
