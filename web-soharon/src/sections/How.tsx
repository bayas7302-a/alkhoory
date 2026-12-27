import type { CSSProperties } from 'react'
import type { PageConfig } from '../pages/config/types'
import { Icon, Img, MaskLines, Accent } from '../ui/kit'

/** How it works (Figma 166:523) – four steps; step 3 is the dark card. */
export default function How({ c }: { c: PageConfig['how'] }) {
  return (
    <section className="lp-sec lp-sec--light s-how" id="process" aria-labelledby="how-title">
      <div className="s-how__head">
        <div className="s-how__title">
          <p className="s-how__label" data-reveal=""><Icon name="label-star" /><span>{c.label}</span></p>
          <h2 className="s-how__h" id="how-title" data-mask=""><MaskLines lines={[<>{c.title[0]}{c.title[1] && <Accent>{c.title[1]}</Accent>}</>]} /></h2>
        </div>
        <p className="s-how__lead" data-reveal="">{c.lead}</p>
      </div>
      <ol className="s-how__steps" data-how-steps="">
        {c.steps.map((s, i) => {
          const no = String(i + 1).padStart(2, '0')
          const dark = i === 2
          return (
            <li className={`hstep${dark ? ' hstep--dark' : ''}`} key={no}>
              {dark && <div className="hstep__bg" aria-hidden="true"><Img src="/img/hero-ribbon.webp" w={1536} h={1024} className="hstep__img" /></div>}
              <p className="hstep__no">STEP {no}</p>
              <h3 className="hstep__title">{s[0]}</h3>
              <p className="hstep__text">{s[1]}</p>
              {!dark && (
                <svg className="hstep__big" style={{ '--nx': ['65%', '53%', '', '51%'][i] } as CSSProperties} viewBox="0 0 200 140" width="200" height="140" aria-hidden="true" focusable="false"><text x="0" y="110.5">{no}</text></svg>
              )}
            </li>
          )
        })}
      </ol>
    </section>
  )
}
