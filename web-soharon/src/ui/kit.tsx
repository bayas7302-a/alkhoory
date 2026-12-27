/* Shared building blocks (React, rendered to static HTML at build time).
   Markup mirrors the free-month landing page so the same CSS + scripts apply. */
import type { ReactNode, CSSProperties } from 'react'

const icons = import.meta.glob('../assets/icons/*.svg', { query: '?raw', import: 'default', eager: true }) as Record<string, string>

let uid = 0
/** Inline SVG from src/assets/icons/{name}.svg. current = recolour to currentColor. */
export function Icon({ name, className = '', current = false, label }: { name: string; className?: string; current?: boolean; label?: string }) {
  let svg = icons[`../assets/icons/${name}.svg`] ?? ''
  if (!svg) return null
  svg = svg.replace(/<\?xml.*?\?>/s, '').replace(' style="display: block;"', '')
  if (current) svg = svg.replace(/(stroke|fill)="(?!none)(#[0-9A-Fa-f]{3,8}|white|black)"/g, '$1="currentColor"')
  uid++
  const ids = new Set([...svg.matchAll(/\bid="([^"]+)"/g)].map((m) => m[1]))
  ids.forEach((id) => {
    const n = `i${uid}-${id.replace(/[^\w-]/g, '')}`
    svg = svg.split(`id="${id}"`).join(`id="${n}"`).split(`url(#${id})`).join(`url(#${n})`).split(`href="#${id}"`).join(`href="#${n}"`)
  })
  // root <svg ...> attributes → props (no wrapper element, so CSS like ".x > svg" still works)
  const m = svg.match(/<svg\b([^>]*)>([\s\S]*)<\/svg>/)
  if (!m) return null
  const props: Record<string, string> = {}
  for (const [, k, v] of m[1].matchAll(/([\w:-]+)="([^"]*)"/g)) {
    if (k === 'xmlns' || k.startsWith('xmlns:') || k === 'class' || k === 'style') continue
    const key = ({ viewBox: 'viewBox', preserveAspectRatio: 'preserveAspectRatio', 'stroke-width': 'strokeWidth', 'fill-rule': 'fillRule', 'clip-rule': 'clipRule' } as Record<string, string>)[k] ?? k
    props[key] = v
  }
  const a11y = label ? { role: 'img', 'aria-label': label } : { 'aria-hidden': 'true' as const, focusable: 'false' as const }
  return <svg {...props} {...a11y} className={`lp-ico${className ? ' ' + className : ''}`} dangerouslySetInnerHTML={{ __html: m[2] }} />
}

const ARROWS = {
  'up-right': 'M14.875 14.875V6.125H6.125M14.875 6.125L6.125 14.875',
  right: 'M4.5 10.5h12M12 6l4.5 4.5L12 15',
  down: 'M10.5 4.5v12M6 12l4.5 4.5L15 12',
} as const
export type ArrowDir = keyof typeof ARROWS

export function Arrow({ dir = 'up-right' }: { dir?: ArrowDir }) {
  return (
    <svg viewBox="0 0 21 21" width="21" height="21" fill="none" aria-hidden="true" focusable="false">
      <path d={ARROWS[dir]} stroke="currentColor" strokeWidth="1.25" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
  )
}

/** Round knob: dark face + spinning red ring + glow. */
export function Knob({ size = 50, theme = 'dark', icon = 'up-right', className = '', children }: { size?: number; theme?: 'dark' | 'light'; icon?: ArrowDir | 'none'; className?: string; children?: ReactNode }) {
  return (
    <span className={`knob knob--${theme}${className ? ' ' + className : ''}`} style={{ '--ks': `${size}px` } as CSSProperties} aria-hidden="true">
      <span className="knob__spin"><span className="knob__glow" /><span className="knob__ring" /></span>
      <span className="knob__face" />
      {children ?? (icon !== 'none' && (
        <span className="knob__icon"><span className="knob__arrow"><Arrow dir={icon} /></span><span className="knob__arrow knob__arrow--next"><Arrow dir={icon} /></span></span>
      ))}
    </span>
  )
}

type Attrs = Record<string, string | undefined>
/** Primary pill button with the knob on the left. */
export function KnobButton({ label, href = '#get-quote', tag = 'a', theme = 'dark', size = 'md', className = '', attrs = {}, icon = 'up-right' }: { label: string; href?: string; tag?: 'a' | 'button'; theme?: 'dark' | 'light'; size?: 'sm' | 'md'; className?: string; attrs?: Attrs; icon?: ArrowDir }) {
  const Tag = tag as 'a'
  const props: Attrs = tag === 'a' ? { href } : { type: 'button' }
  return (
    <Tag className={`kbtn kbtn--${theme} kbtn--${size}${className ? ' ' + className : ''}`} {...props} {...attrs} data-kbtn="">
      <span className="kbtn__fill" aria-hidden="true" />
      <span className="kbtn__sweep" aria-hidden="true" />
      <Knob size={size === 'sm' ? 40 : 50} theme={theme} icon={icon} />
      <span className="kbtn__label">
        <span className="kbtn__text" data-split="">{label}</span>
        <span className="kbtn__text kbtn__text--next" aria-hidden="true" data-split="">{label}</span>
      </span>
    </Tag>
  )
}

/** Gradient accent words. d = stagger index in the section. */
export function Accent({ children, d = 0 }: { children: ReactNode; d?: number }) {
  return <span className="accent" style={{ '--d': `${d * 0.15}s` } as CSSProperties}>{children}</span>
}

/** Number with optional accent suffix (final value rendered server-side). */
export function Count({ n, suffix = '', accentSuffix = false, className = '' }: { n: number; suffix?: string; accentSuffix?: boolean; className?: string }) {
  return (
    <span className={`count${className ? ' ' + className : ''}`}>
      <span className="count__num" data-count={n} data-decimals="0" data-prefix="">{n.toLocaleString('en-US')}</span>
      {accentSuffix ? <span className="accent count__sfx">{suffix}</span> : suffix}
    </span>
  )
}

/** Headline lines for the mask reveal. */
export function MaskLines({ lines }: { lines: ReactNode[] }) {
  return <>{lines.map((l, i) => <span key={i}><span className="mline"><span className="mline__in">{l}</span></span>{i < lines.length - 1 ? ' ' : ''}</span>)}</>
}

/** Eyebrow label: short red bar/sparkle + uppercase text. */
export function Eyebrow({ children, className = '', icon = 'ui-label-star' }: { children: ReactNode; className?: string; icon?: string }) {
  return <p className={`lp-eyebrow lp-eyebrow--sparkle${className ? ' ' + className : ''}`} data-reveal=""><Icon name={icon} /><span>{children}</span></p>
}

/** Image from /public/img with fixed size (lazy by default). */
export function Img({ src, w, h, alt = '', className = '', eager = false }: { src: string; w: number; h: number; alt?: string; className?: string; eager?: boolean }) {
  return <img src={src} width={w} height={h} alt={alt} className={className || undefined} loading={eager ? undefined : 'lazy'} decoding="async" {...(eager ? { fetchPriority: 'high' as const } : {})} />
}

/** Click-tracking attributes. */
export function trk(type: 'whatsapp' | 'phone' | 'email' | 'proposal' | 'portfolio', loc: string): Attrs {
  return { id: `web-${type}-${loc}`, 'data-track': type, 'data-track-loc': loc }
}
