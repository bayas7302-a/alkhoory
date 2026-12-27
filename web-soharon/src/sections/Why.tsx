import type { CSSProperties } from 'react'
import type { PageConfig } from '../pages/config/types'
import { MaskLines, Accent } from '../ui/kit'

/** Why Soharon (Figma 166:559) – stats with counters. */
export default function Why({ c }: { c: PageConfig['why'] }) {
  return (
    <section className="lp-sec lp-sec--dark s-why" aria-labelledby="why-title">
      <div className="s-why__bg" aria-hidden="true">
        <div className="s-why__grid" />
        <div className="s-why__ribbon"><img src="/img/hero-ribbon.webp" width={1536} height={1024} alt="" className="s-why__ribbon-img" loading="lazy" decoding="async" /></div>
        <div className="s-why__veil" />
      </div>
      <div className="s-why__head">
        <h2 className="s-why__h" id="why-title" data-mask=""><MaskLines lines={[<>{c.title[0]}<Accent>{c.title[1]}</Accent></>]} /></h2>
        <p className="s-why__lead" data-reveal="">{c.lead}</p>
      </div>
      <ul className="s-why__stats" data-why-stats="">
        {c.stats.map(([n, sfx, label], i) => (
          <li className="wstat" key={label}>
            <p className="wstat__num">
              <span className="wstat__val"><span className="count"><span className="count__num" data-count={n} data-count-manual="">{n}</span></span></span>
              <span className="wstat__sfx accent" style={{ '--d': `${0.15 + i * 0.15}s` } as CSSProperties}>{sfx}</span>
            </p>
            <span className="wstat__dash" aria-hidden="true" />
            <p className="wstat__label">{label}</p>
          </li>
        ))}
      </ul>
    </section>
  )
}
