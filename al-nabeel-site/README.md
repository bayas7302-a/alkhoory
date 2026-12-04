# Al Nabeel Group — single-page website

Built from the Figma file **Al Nabeel Group → "Al Nabeel Group — Home v5"**.
Plain HTML + CSS + vanilla JS — no build step, no dependencies.

```
al-nabeel-site/
├── index.html
├── css/style.css
├── js/main.js
└── assets/
    ├── logo.svg          # Logo / Al Nabeel — Full (exported from Figma)
    ├── icons/            # line icons from the design
    └── img/              # photos (WebP, max 1400px)
```

Run locally: `python3 -m http.server` inside this folder, then open http://localhost:8000.

## Sections
Hero · Explore by stone · About · Laboratory (carousel + 4-step process) · Services · Gallery · Principle band · Contact · Footer

## Animation & interaction
Kept deliberately calm — slow easing, short distances, no gimmicks:
- Staged hero intro: headline lines rise from a mask, the arched image opens, the outline and lab card settle in; a very slow zoom on the diamond
- Sticky header that turns solid on scroll and hides while scrolling down; sliding nav indicator with scrollspy; thin scroll-progress line
- Scroll reveals (soft fade + 22px rise, staggered); curtain-wipe reveal on large images; gentle scroll parallax on the About and Principle images
- Quiet hovers: stone ring fades in, cards lift 4px, images zoom 4%
- "100%" badge counts up; Principle quote words light up as you scroll
- Laboratory coverflow carousel: arrows, dots, swipe, ← → keys, autoplay that pauses on hover or off-screen
- Gallery lightbox with prev/next, ← → and Esc
- Fully responsive; respects `prefers-reduced-motion`

## WordPress
`wordpress/build.py` turns this site into one Custom HTML block for a WordPress page
(`wordpress/page-content.html`): images point at the Media Library, icons are inlined,
CSS is scoped under `#nb` so theme/Elementor styles can't override it, and the enquiry
form is Contact Form 7 (form ID 59). The page uses the *Elementor Canvas* template.

## To do before launch
- **Contact form** — the static `index.html` only shows a thank-you; the WordPress page sends real enquiries through Contact Form 7.
- Phone number `+971 00 000 0000` is the placeholder from the design.
- The lab carousel captions all read "NATURAL ROUGH", because the design only gave a caption for the featured stone.
