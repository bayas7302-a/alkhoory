/** Contact details used everywhere (one place to change them). */
export const SITE = {
  name: 'Soharon Infotech',
  origin: 'https://web.soharon.com',
  phone: '971551514803',
  phoneDisplay: '+971 55 151 4803',
  email: 'info@soharon.com',
  address: 'C102, Compass Building, RAK, UAE',
  whatsapp: 'https://wa.me/971551514803',
}
export const tel = () => `tel:+${SITE.phone}`

/** Section links (top nav, dock, phone menu). id = section id on the page. */
export const NAV = [
  { id: 'work', label: 'Work', icon: 'menu-portfolio' },
  { id: 'services', label: 'Services', icon: 'menu-package' },
  { id: 'process', label: 'Process', icon: 'menu-case-studies' },
  { id: 'reviews', label: 'Reviews', icon: 'menu-home' },
  { id: 'faq', label: 'FAQ', icon: 'menu-faq' },
]

export const SOCIALS = [
  ['facebook', 'Facebook', 'https://www.facebook.com/soharoninfotech'],
  ['instagram', 'Instagram', 'https://www.instagram.com/soharoninfotech/'],
  ['linkedin', 'LinkedIn', 'https://www.linkedin.com/company/soharoninfotech/'],
  ['behance', 'Behance', 'https://www.behance.net/soharoninfotech'],
] as const
