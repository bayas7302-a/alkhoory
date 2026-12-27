import type { PageConfig } from './pages/config/types'
import Hero from './sections/Hero'
import Qualify from './sections/Qualify'
import Portfolio from './sections/Portfolio'
import How from './sections/How'
import Why from './sections/Why'
import Build from './sections/Build'
import Benefits from './sections/Benefits'
import Industries from './sections/Industries'
import Tech from './sections/Tech'
import Satisfaction from './sections/Satisfaction'
import Faq from './sections/Faq'
import Reviews from './sections/Reviews'
import Footer from './sections/Footer'
import { Dock, FloatContact, MobileMenu } from './sections/Chrome'

/** Landing page body: section order follows Figma frame 166:136. */
export default function Page({ c }: { c: PageConfig }) {
  return (
    <>
      <a className="lp-skip" href="#lp-main">Skip to content</a>
      <div className="lp-page" id="top">
        <Hero c={c.hero} />
        <main id="lp-main" className="lp-main">
          <Qualify c={c.qualify} />
          <Portfolio c={c.portfolio} />
          <How c={c.how} />
          <Why c={c.why} />
          <Build c={c.build} />
          <Benefits c={c.benefits} />
          <Industries c={c.industries} />
          <Tech c={c.tech} />
          <Satisfaction c={c.satisfaction} />
          <Faq c={c.faq} />
          <Reviews c={c.reviews} />
        </main>
        <Footer c={c.footer} />
      </div>
      <Dock />
      <FloatContact />
      <MobileMenu />
    </>
  )
}
