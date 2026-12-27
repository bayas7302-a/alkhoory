import type { PageConfig } from '../pages/config/types'
import { Icon, Img, Knob, Accent } from '../ui/kit'

/** Is this a good fit? (Figma 166:491) – dark strip. */
export default function Qualify({ c }: { c: PageConfig['qualify'] }) {
  return (
    <section className="lp-sec lp-sec--dark s-qualify" aria-labelledby="qualify-title">
      <div className="s-qualify__bg" aria-hidden="true">
        <div className="s-qualify__ribbon"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-qualify__ribbon-img" /></div>
        <div className="s-qualify__veil" />
      </div>
      <div className="s-qualify__title" data-reveal="">
        <p className="s-qualify__label"><Icon name="label-star" /><span>{c.label}</span></p>
        <h2 className="s-qualify__h" id="qualify-title">{c.title[0]}<Accent>{c.title[1]}</Accent></h2>
      </div>
      <span className="s-qualify__div" aria-hidden="true" />
      <ul className="s-qualify__chips" data-qualify-chips="">
        {c.chips.map((t, i) => (
          <li className="s-qualify__chip" key={t}><Icon name={['qualify-licence', 'qualify-website', 'qualify-budget'][i] ?? 'qualify-website'} /><span>{t}</span></li>
        ))}
      </ul>
      <span className="s-qualify__div" aria-hidden="true" />
      <div className="s-qualify__spots" data-reveal="" data-delay="0.3">
        <Knob size={52} className="s-qualify__knob"><span className="s-qualify__num">{c.badge[0]}</span></Knob>
        <p className="s-qualify__spots-text"><span className="s-qualify__spots-main">{c.badge[1]}</span><span className="s-qualify__spots-sub">{c.badge[2]}</span></p>
      </div>
    </section>
  )
}
