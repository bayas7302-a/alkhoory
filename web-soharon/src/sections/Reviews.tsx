import type { PageConfig, Review } from '../pages/config/types'
import { Icon, Img, MaskLines, Accent } from '../ui/kit'

function Stars({ className = '' }: { className?: string }) {
  return <span className={`s-rev__stars${className ? ' ' + className : ''}`} role="img" aria-label="5 out of 5 stars">{[0, 1, 2, 3, 4].map((i) => <Icon key={i} name="reviews-star" />)}</span>
}

function Card({ r, hidden = false }: { r: Review; hidden?: boolean }) {
  const Tag = hidden ? 'div' : 'figure'
  const Name = hidden ? 'p' : 'figcaption'
  return (
    <Tag className="s-rev__card">
      <div className="s-rev__head">
        <img className="s-rev__av" src={`/img/av/${r.avatar}.webp`} width={40} height={40} alt="" loading="lazy" decoding="async" />
        <div className="s-rev__who"><Name className="s-rev__name">{r.name}</Name><Stars /></div>
        <Icon name="reviews-google" className="s-rev__g" label={hidden ? undefined : 'Google review'} />
      </div>
      <blockquote className="s-rev__text">{r.text.map((p, i) => <p key={i}>{p}</p>)}</blockquote>
    </Tag>
  )
}

/** Client reviews (Figma 166:1746) – featured review + 2-column vertical wall (mobile: one row). */
export default function Reviews({ c }: { c: PageConfig['reviews'] }) {
  const f = c.featured
  return (
    <section className="lp-sec lp-sec--light s-rev" id="reviews" data-nav="reviews" aria-labelledby="reviews-title">
      <div className="s-rev__in">
        <div className="s-rev__intro">
          <p className="lp-eyebrow lp-eyebrow--sparkle s-rev__label" data-reveal=""><Icon name="ui-label-star" /><span>Client reviews</span></p>
          <h2 className="s-rev__title" id="reviews-title" data-mask=""><MaskLines lines={[<>Last but not <Accent>least</Accent>, our</>, 'happy customer', 'review']} /></h2>
          <p className="s-rev__rating" data-reveal="" data-delay="0.1">
            <span className="s-rev__gchip"><Icon name="reviews-google" /></span>
            <Stars className="s-rev__stars--lg" />
            <span>Rated by our clients on Google</span>
          </p>
          <figure className="s-rev__feat" data-reveal="" data-delay="0.15" data-rev-feat="">
            <span className="s-rev__feat-ribbon" aria-hidden="true"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="s-rev__feat-img" /></span>
            <span className="s-rev__feat-veil" aria-hidden="true" />
            <svg className="s-rev__quote" viewBox="0 0 80 90" width="80" height="90" aria-hidden="true" focusable="false"><text x="0" y="106">{'\u201C'}</text></svg>
            <span className="s-rev__chip"><Icon name="reviews-trend" />{f.chip}</span>
            <blockquote className="s-rev__feat-text"><p>{f.text}</p></blockquote>
            <figcaption className="s-rev__feat-foot">
              <img className="s-rev__feat-av" src={`/img/av/${f.avatar}.webp`} width={42} height={42} alt="" loading="lazy" decoding="async" />
              <span className="s-rev__feat-who"><span className="s-rev__feat-name">{f.name}</span><span className="s-rev__feat-src">{f.source}</span></span>
              <Stars className="s-rev__stars--feat" />
            </figcaption>
          </figure>
        </div>
        <div className="s-rev__wall" aria-label="More Google reviews" role="region">
          {(['a', 'b'] as const).map((col) => (
            <div className={`s-rev__col s-rev__col--${col}`} key={col}>
              <div className="s-rev__track">
                <div className="s-rev__set">{c[col].map((r) => <Card r={r} key={r.name} />)}</div>
                <div className="s-rev__set" aria-hidden="true">{c[col].map((r) => <Card r={r} hidden key={r.name} />)}</div>
              </div>
            </div>
          ))}
        </div>
        <div className="s-rev__row" aria-label="More Google reviews" role="region">
          <div className="s-rev__track">
            {[false, true].map((dup) => (
              <div className="s-rev__set" aria-hidden={dup ? 'true' : undefined} key={String(dup)}>
                {[...c.a, ...c.b].map((r) => <Card r={r} hidden={dup} key={r.name} />)}
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
