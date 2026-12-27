import type { PageConfig } from './types'

/** Page 1 · AG1 Web Design Dubai. Copy from the brief (§5) and Figma frame 166:136. */
const page: PageConfig = {
  slug: 'web-design-company-dubai',
  meta: {
    title: 'Web Design Company in Dubai | Soharon Infotech',
    description: 'Website design company in Dubai building custom, mobile-first websites for UAE brands. 350+ clients, 100% website ownership. Get your free proposal in 24 hours.',
  },
  keywords: [
    'web design company dubai', 'website design company dubai', 'web design agency dubai', 'website design agency dubai', 'web design dubai',
    'website design dubai', 'website designers dubai', 'best web design company in dubai', 'web design services dubai',
  ],
  hero: {
    eyebrow: 'Website Design Company Dubai',
    h1: ['Web Design Company in', 'Dubai for ', 'Brands That Stand Out', 12.6],
    services: ['Custom Design', 'WordPress & React', 'E-commerce'],
    cta: 'Get my website proposal',
    offer: ['100% website ownership', 'Design, code & content are yours'],
  },
  qualify: {
    label: 'Who we work with',
    title: ['Is this a ', 'good fit?'],
    chips: ['Your website is an investment', 'You want real enquiries', 'Quality over the cheapest quote'],
    badge: ['6+', 'Years building', 'UAE websites'],
  },
  portfolio: {
    label: 'Website design Dubai portfolio',
    title: ['Websites we designed', 'for ', 'UAE brands'],
    lead: 'As a website design agency in Dubai, we have designed websites for 350+ UAE businesses, from automotive distributors and luxury interiors to gold trading and fashion. Every site is designed from scratch for that brand: no templates, no recycled layouts.',
    alt: 'web design company in Dubai',
  },
  how: {
    label: 'How our web design agency in Dubai works',
    title: ['Four steps from brief to launch.', ''],
    lead: 'You see and approve the design before we build. Clear milestones, one point of contact and regular updates from start to finish.',
    steps: [
      ['Discovery & proposal', 'Share your goals, budget and references. We send a tailored proposal and timeline.'],
      ['Design first', 'We design your homepage first. You review and approve it before development starts.'],
      ['Development', 'We build every page mobile-first and fast, on WordPress, React or Shopify.'],
      ['Launch & support', 'Testing, SEO basics and tracking set up. Then we launch and stay with you after.'],
    ],
  },
  why: {
    title: ['Why ', 'Soharon Infotech?'],
    lead: 'The best web design company in Dubai is the one that brings you enquiries, not just a nice-looking page.',
    stats: [[6, '+', 'Years Designing Websites'], [350, '+', 'Satisfied Clients Across UAE'], [96, '%', 'Client Satisfaction Score'], [100, '%', 'Website Ownership Transfer']],
  },
  build: {
    label: 'Web design services Dubai',
    title: ['Websites built around', 'your business'],
    lead: 'Our web design Dubai team builds everything from a company website to a full custom portal: designed from scratch, built for speed and set up to bring you enquiries, not just visits.',
    cards: [
      { title: 'Company & corporate websites', text: 'Multi-page websites that present your brand with confidence: services, projects, team and contact, designed to turn visitors into enquiries.', icon: 'build-monitor', img: '/img/build-company.webp', alt: 'Corporate website design by a web design company in Dubai', tags: ['Corporate', 'Multi-page', 'Bilingual EN/AR', 'Easy CMS'] },
      { title: 'Landing pages', text: 'Fast, focused pages for your Google and Meta ads, built to turn clicks into leads, with tracking set up from day one.', icon: 'build-layout', img: '/img/build-landing.webp', alt: 'Landing page design for Google and Meta ads' },
      { title: 'E-commerce stores', text: 'Shopify and WooCommerce stores with UAE payment gateways, delivery and cash-on-delivery options, and an easy admin panel.', icon: 'build-bag', img: '/img/build-ecommerce.webp', alt: 'E-commerce website design Dubai' },
      { title: 'Website redesign', text: 'Keep what works, fix what does not: a modern look, faster loading and a clearer path to enquiries.', icon: 'build-refresh', img: '/img/build-redesign.webp', alt: 'Website redesign by website designers in Dubai' },
      { title: 'Custom portals & web apps', text: 'Dashboards, booking systems and portals built around your workflow, like the real estate portal we delivered.', icon: 'build-dash', img: '/img/build-portal.webp', alt: 'Custom portal and web app development' },
    ],
    strip: ['Maintenance & support (optional)', 'Updates, backups, security and content changes after launch, available as a monthly plan when you need it.'],
  },
  benefits: {
    label: 'What you get',
    title: ['Every website we build', ' includes'],
    panels: [
      { title: '100% custom design', text: 'Designed from scratch around your brand, your customers and your goals. No recycled themes, no copy-paste layouts.', img: '/img/benefit-custom.webp' },
      { title: 'Mobile-first & fast', text: 'Built for phones first, with fast loading on every page.', img: '/img/benefit-mobile.webp' },
      { title: 'SEO-ready & tracked', text: 'Clean structure, on-page SEO basics, and analytics and conversion tracking set up before launch.', img: '/img/benefit-seo.webp' },
      { title: '100% ownership & support', text: 'The design, code, content and domain are yours, and we stay available after launch.', img: '/img/benefit-ownership.webp' },
    ],
  },
  industries: {
    label: 'Industries',
    title: ['The ', 'industry', ' we worked with'],
    stat: [13, 'Industries', 'we have designed websites for'],
    rows: [
      [['food-beverage', 'Food & Beverage'], ['fashion-beauty', 'Fashion & Beauty'], ['event-management', 'Event Management'], ['entertainment', 'Entertainment'], ['e-commerce', 'E-commerce'], ['blogging-media', 'Blogging & Media'], ['technology-software', 'Technology & Software']],
      [['real-estate', 'Real Estate'], ['nonprofits-charities', 'Nonprofits & Charities'], ['marketing-advertising', 'Marketing & Advertising'], ['law-accounting-consulting', 'Law, Accounting & Consulting'], ['hospitality-tourism', 'Hospitality & Tourism'], ['healthcare', 'Healthcare'], ['food-beverage', 'Food & Beverage'], ['fashion-beauty', 'Fashion & Beauty'], ['event-management', 'Event Management']],
    ],
  },
  tech: {
    title: ['Built on the right', 'technology for you'],
    lead: 'We choose the platform that fits your business and your team, not the one that is easiest for us.',
    cards: [
      ['WordPress', 'Easy to manage yourself. Ideal for company websites and content-rich sites, built with clean, fast code.'],
      ['React / Next.js', 'Very fast, modern websites and landing pages for brands that want top speed and performance.'],
      ['Shopify & Woo', 'Online stores with UAE payment gateways, delivery and cash-on-delivery options, and an easy admin panel.'],
      ['Custom portals', 'Portals, dashboards and web apps built around your workflow, like the real estate portal we delivered.'],
    ],
  },
  satisfaction: {
    label: 'Satisfaction rate',
    title: ['At Soharon Infotech, ', '9 out of 10', ' clients keep working with our website designers in Dubai after their site goes live.'],
    proof: 'Trusted by 350+ clients around UAE',
    cta: 'Get my website proposal',
    foot: 'Because of our commitment to provide quality services.',
    promises: [
      ['Proactive care', "We don't just wait for clients to notice issues; we carefully test and execute each phase with careful planning, resolving potential problems before they become visible."],
      ['Quality first', "Our focus is on providing high-quality services and exceeding our clients' expectations through regular training, rigorous quality control, and continuous improvement within our team."],
      ['Transparent trust', 'We build strong trust through transparent communication about project progress and prioritize customer satisfaction at every stage to resolve their issues quickly and effectively.'],
    ],
  },
  faq: {
    lead: 'Quick answers about cost, timelines, ownership and how we work.',
    items: [
      ['How much does web design in Dubai cost?', 'It depends on the number of pages, features and integrations. Share your budget range in the form and we will send a tailored proposal with a clear scope and timeline.'],
      ['How long does it take to build?', 'It depends on the size of the site. Your proposal includes a clear timeline, and you approve the homepage design before development starts.'],
      ['Do I own the website?', 'Yes. Once the project is complete, the design, code, content and domain are 100% yours.'],
      ['Can you redesign my current website?', 'Yes. We keep what works, fix what does not, and give it a modern, faster design that brings more enquiries.'],
      ['Do you build Arabic or bilingual websites?', 'Yes. We build English, Arabic and bilingual EN/AR websites, with full right-to-left support for Arabic.'],
      ['What happens after launch?', 'We stay with you. Support is included after launch, and an optional monthly maintenance plan covers updates, backups, security and content changes.'],
    ],
  },
  reviews: {
    featured: {
      name: 'Lucas Lingo', source: 'Lingo Translations · Google review', chip: 'From 0% profit to daily leads', avatar: 'lucas',
      text: 'It’s great to work with Jameer and his team for more than 6 month to bring my new translation from 0% profit to the successful business with generating leads for translation and interpretation on daily basis. From the beginning I gave them full freedom to do whatever they want with a budget of 5K AED spending.',
    },
    a: [
      { name: 'Silvia Castro', avatar: 'unnamed-2', text: ['We are very thankful for Jameer Abdul Kadar’s assistance with the development of our dual language (Spanish / English) wedding website.', 'His professionalism, prompt communication and willingness to go the extra mile exceeded our expectations and achieved a beautiful result!', 'All of our guests have remarked how amazing, user-friendly and well structured our website is!'] },
      { name: 'Carl Shaw', avatar: 'unnamed', text: ['The team at Soharon Infotech are are great to work with. Fairly priced for the work, quick and responsive to requests. They will even go above and beyond to add more value to your project. I will definitely work with them again.'] },
      { name: 'AR Recruit AR', avatar: 'group-1384053', text: ['Great Work Done Soharon you prepared the website very well as per requirements.. keep the good work going.. god bless you:-)'] },
    ],
    // RSGSERVICES ("cheap and quality") kept out of the first visible cards, as the brief asks
    b: [
      { name: 'Imova Sarl', avatar: 'imova2', text: ['Very professional and always ready to improve and adapt the customer’s ideas. Very pleasant communication. I recommend their service!'] },
      { name: 'Sana Ahmad', avatar: 'unnamed-3', text: ['It was a pleasure working with Soharon for our logo/letterhead/Company Profile and Social media Content. They carefully evaluated our needs in a very organized and professional manner.', 'After 1-2 zoom meeting they delivered exactly what we wanted. They got talented graphic designers and we plan on using their services again.'] },
      { name: 'RSGSERVICES DUBAI', avatar: 'rsg', text: ['Best services ever .. I had ask Abdul to create website and explained to him everything and he did a commendable job which was not expected … I suggest and recommend everyone if you need cheap and quality website please go for it … job well done 🙏'] },
    ],
  },
  footer: {
    label: 'Let’s build your website',
    title: ['Ready for a website', 'your brand', ' deserves?'],
    lead: 'Share your goals and budget. We reply within 24 hours with a tailored proposal.',
    cta: 'Get my website proposal',
    about: 'A web design and development company in the UAE building custom websites, e-commerce stores and portals for businesses that value quality.',
  },
}
export default page
