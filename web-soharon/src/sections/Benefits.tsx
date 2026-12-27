import type { PageConfig } from '../pages/config/types'
import { Icon, Img, Knob, MaskLines, Accent } from '../ui/kit'

/** Benefits (Figma 166:1333) – four expanding photo panels. */
export default function Benefits({ c }: { c: PageConfig['benefits'] }) {
  const total = String(c.panels.length).padStart(2, '0')
  return (
    <section className="lp-sec lp-sec--light s-benefits" id="benefits" aria-labelledby="benefits-title">
      <div className="lp-in s-benefits__in">
        <header className="s-benefits__head">
          <p className="lp-eyebrow lp-eyebrow--sparkle s-benefits__eyebrow" data-reveal=""><Icon name="sparkle" /><span>{c.label}</span></p>
          <h2 className="lp-h2 s-benefits__title" id="benefits-title" data-mask=""><MaskLines lines={[<><Accent>{c.title[0]}</Accent>{c.title[1]}</>]} /></h2>
        </header>
        <div className="s-benefits__panels" data-benefits="">
          {c.panels.map((b, i) => {
            const num = String(i + 1).padStart(2, '0')
            const open = i === 0
            const id = `benefit-${i + 1}`
            return (
              <article className={`s-benefits__panel${open ? ' is-open' : ''}`} data-benefit={i} key={id}>
                <div className="s-benefits__media" aria-hidden="true">
                  <Img src={b.img} w={500} h={333} className="s-benefits__photo" />
                  <span className="s-benefits__veil s-benefits__veil--open" />
                  <span className="s-benefits__veil s-benefits__veil--closed" />
                  <span className="s-benefits__glow s-benefits__glow--open" />
                  <span className="s-benefits__glow s-benefits__glow--closed" />
                </div>
                <span className="s-benefits__num" aria-hidden="true">{num}</span>
                <Knob size={60} className="s-benefits__knob" />
                <p className="s-benefits__vt" aria-hidden="true"><span>{b.title}</span></p>
                <button className="s-benefits__hit" type="button" id={`${id}-btn`} aria-expanded={open ? 'true' : 'false'} aria-controls={id}>
                  <span className="lp-sr">{num} {b.title}</span>
                  <span className="s-benefits__plus" aria-hidden="true"><Icon name="benefits-plus" /></span>
                </button>
                <div className="s-benefits__content" id={id} role="region" aria-labelledby={`${id}-btn`}>
                  <h3 className="s-benefits__ptitle">{b.title}</h3>
                  <p className="s-benefits__text">{b.text}</p>
                  <div className="s-benefits__progress" aria-hidden="true">
                    <span className="s-benefits__track"><span className="s-benefits__fill" /></span>
                    <span className="s-benefits__count">{num} / {total}</span>
                  </div>
                </div>
              </article>
            )
          })}
        </div>
      </div>
    </section>
  )
}
