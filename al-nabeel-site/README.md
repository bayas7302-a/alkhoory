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
- Preloader that draws the diamond outline, then a staged hero intro: headline lines slide up, the arched hero image wipes open, the outline arch and floating card slide in
- Hero: mouse parallax on the glow, arch, image and card; gold sparkle particles (canvas); slow Ken Burns zoom and a light sweep over the diamond; shimmer on "PROVEN GENUINE."
- Sticky header that turns solid on scroll and hides while scrolling down; a sliding nav indicator with scrollspy; a scroll-progress bar
- Scroll reveals with staggered delays; a curtain-wipe and zoom-out reveal on images; scroll parallax on the About and Principle images
- Stones: a dashed gold ring spins and the image tilts and zooms on hover
- "100%" badge counts up; the About cards lift on hover
- Laboratory coverflow carousel (sizes from Figma): arrows, dots, click a side stone, swipe/drag, ← → keys, autoplay that pauses on hover or off-screen
- Process steps: a gold divider draws in
- Service cards: 3D tilt, image zoom and light sweep; "Enquire now" pre-selects the service in the form
- Gallery masonry: hover zoom, then a lightbox with prev/next, ← → and Esc
- Principle quote words light up as you scroll
- Form: inline validation with a shake on errors, and an animated thank-you state
- Custom gold cursor and magnetic buttons (mouse only)
- Fully responsive (mobile menu with circular reveal); respects `prefers-reduced-motion`

## To do before launch
- **Contact form** — it only shows a thank-you on the page and sends nothing yet. Connect it to a form handler (see the `TODO` in `js/main.js`).
- Phone number `+971 00 000 0000` is the placeholder from the design.
- The lab carousel captions all read "NATURAL ROUGH", because the design only gave a caption for the featured stone.
