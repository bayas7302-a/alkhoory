import type { PageConfig } from '../pages/config/types'
import { Icon, Img, KnobButton, Accent } from '../ui/kit'

/** 72-tick dial; lit ticks go red → coral. */
function Dial({ lit = 69, n = 72 }: { lit?: number; n?: number }) {
  const from = [0xec, 0x34, 0x24], to = [0xff, 0xa8, 0x98]
  const r2 = (v: number) => Math.round(v * 100) / 100
  return (
    <svg className="s-sat__dial" viewBox="0 0 270 270" width="270" height="270" fill="none" aria-hidden="true" focusable="false">
      {Array.from({ length: n }, (_, i) => {
        const a = (i * 2 * Math.PI) / n
        const on = i < lit
        const t = lit > 1 ? i / (lit - 1) : 0
        const col = '#' + from.map((f, k) => Math.trunc(f + (to[k] - f) * t).toString(16).toUpperCase().padStart(2, '0')).join('')
        return <line key={i} className={`s-sat__tick${on ? ' is-lit' : ''}`} x1={r2(135 + 115 * Math.sin(a))} y1={r2(135 - 115 * Math.cos(a))} x2={r2(135 + 131 * Math.sin(a))} y2={r2(135 - 131 * Math.cos(a))} style={on ? ({ '--c': col } as React.CSSProperties) : undefined} />
      })}
    </svg>
  )
}

/** Satisfaction rate (Figma 166:1539). */
export default function Satisfaction({ c }: { c: PageConfig['satisfaction'] }) {
  return (
    <section className="lp-sec lp-sec--light s-sat" id="satisfaction" aria-labelledby="satisfaction-title">
      <div className="lp-in s-sat__in">
        <div className="s-sat__left">
          <div className="s-sat__copy">
            <p className="lp-eyebrow lp-eyebrow--sparkle" data-reveal=""><Icon name="sparkle" /><span>{c.label}</span></p>
            <h2 className="s-sat__title" id="satisfaction-title" data-reveal="" data-delay="0.1">{c.title[0]}<Accent>{c.title[1]}</Accent>{c.title[2]}</h2>
          </div>
          <div className="s-sat__action" data-reveal="" data-delay="0.2">
            <p className="s-sat__proof"><Icon name="stars" label="5 stars" className="s-sat__stars" /><span>{c.proof}</span></p>
            <KnobButton label={c.cta} attrs={{ 'data-open-form': '', id: 'web-proposal-satisfaction', 'data-track': 'proposal', 'data-track-loc': 'satisfaction' }} />
          </div>
        </div>
        <div className="s-sat__card" data-sat-dial="">
          <div className="s-sat__ribbon" aria-hidden="true"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-sat__ribbon-img" /></div>
          <span className="s-sat__veil" aria-hidden="true" />
          <p className="s-sat__ctitle">Satisfaction <b>Rate</b></p>
          <span className="s-sat__divider" aria-hidden="true" />
          <div className="s-sat__gauge">
            <span className="s-sat__glow" aria-hidden="true" />
            <Dial />
            <span className="s-sat__glass" aria-hidden="true" />
            <span className="s-sat__marker" aria-hidden="true" />
            <div className="s-sat__score">
              <p className="s-sat__label">The satisfaction score is</p>
              <p className="s-sat__value"><span className="count"><span className="count__num" data-count-manual="" data-count="96" data-decimals="0" data-prefix="">96</span><span className="accent count__sfx">%</span></span></p>
              <Icon name="satisfaction-smile" className="s-sat__smile" />
            </div>
          </div>
          <p className="s-sat__foot">{c.foot}</p>
        </div>
        <div className="s-sat__promises" data-sat-thread="">
          <span className="s-sat__aura" aria-hidden="true" />
          <span className="s-sat__thread" aria-hidden="true"><span className="s-sat__thread-fill" /></span>
          <ul className="s-sat__list">
            {c.promises.map(([t, p]) => (
              <li className="s-sat__item" key={t}>
                <span className="s-sat__node" aria-hidden="true"><Icon name="satisfaction-check" /></span>
                <div className="s-sat__text"><h3>{t}</h3><p>{p}</p></div>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </section>
  )
}
