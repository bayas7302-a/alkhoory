import type { PageConfig } from '../pages/config/types'
import { Icon, Count, MaskLines, Accent } from '../ui/kit'

type Item = [icon: string, label: string]
function Group({ items, hidden = false }: { items: Item[]; hidden?: boolean }) {
  return (
    <ul className="s-ind__group" aria-hidden={hidden ? 'true' : undefined}>
      {items.map(([icon, label], i) => (
        <li className="s-ind__pill" key={i}><span className="s-ind__chip"><Icon name={`ind-${icon}`} current /></span><span className="s-ind__label">{label}</span></li>
      ))}
    </ul>
  )
}

/** Industries (Figma 166:1390) – heading, 13+ stat, two marquee rows. */
export default function Industries({ c }: { c: PageConfig['industries'] }) {
  return (
    <section className="lp-sec lp-sec--light s-ind" id="industries" aria-labelledby="industries-title">
      <div className="lp-in s-ind__in">
        <header className="s-ind__head">
          <div className="s-ind__titlewrap">
            <p className="lp-eyebrow lp-eyebrow--sparkle" data-reveal=""><Icon name="sparkle" /><span>{c.label}</span></p>
            <h2 className="lp-h2 s-ind__title" id="industries-title" data-mask=""><MaskLines lines={[<>{c.title[0]}<Accent>{c.title[1]}</Accent>{c.title[2]}</>]} /></h2>
          </div>
          <div className="s-ind__stat" data-reveal="" data-delay="0.15">
            <p className="s-ind__num"><Count n={c.stat[0]} suffix="+" accentSuffix /></p>
            <p className="s-ind__cap"><strong>{c.stat[1]}</strong><span>{c.stat[2]}</span></p>
          </div>
        </header>
        <div className="s-ind__marquee" data-reveal="fade" data-delay="0.1">
          {c.rows.map((row, r) => (
            <div className={`s-ind__row s-ind__row--${r ? 'right' : 'left'}`} key={r}>
              <div className="s-ind__track"><Group items={row} /><Group items={row} hidden /></div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
