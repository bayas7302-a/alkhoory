/** One landing page = one config file. Pages 2–4 add a file each (same sections, new copy). */
export interface Review { name: string; avatar: string; text: string[] }
export interface BuildCard { title: string; text: string; icon: string; img: string; alt: string; tags?: string[] }

export interface PageConfig {
  slug: string
  meta: { title: string; description: string; noindex?: boolean }
  /** Ad-group keywords that must appear in the visible page text (checked by scripts/check-keywords.mjs). */
  keywords: string[]
  hero: { eyebrow: string; h1: [string, string, string, number]; services: string[]; cta: string; offer: [string, string] }
  qualify: { label: string; title: [string, string]; chips: string[]; badge: [string, string, string] }
  portfolio: { label: string; title: [string, string, string]; lead: string; alt: string }
  how: { label: string; title: [string, string]; lead: string; steps: [string, string][] }
  why: { title: [string, string]; lead: string; stats: [number, string, string][] }
  build: { label: string; title: [string, string]; lead: string; cards: BuildCard[]; strip: [string, string] }
  benefits: { label: string; title: [string, string]; panels: { title: string; text: string; img: string }[] }
  industries: { label: string; title: [string, string, string]; stat: [number, string, string]; rows: [string, string][][] }
  tech: { title: string[]; lead: string; cards: [string, string][] }
  satisfaction: { label: string; title: [string, string, string]; proof: string; cta: string; foot: string; promises: [string, string][] }
  faq: { lead: string; items: [string, string][] }
  reviews: { featured: { name: string; source: string; chip: string; text: string; avatar: string }; a: Review[]; b: Review[] }
  footer: { label: string; title: [string, string, string]; lead: string; cta: string; about: string }
}
