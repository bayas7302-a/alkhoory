# Dev conventions – Soharon LP Free Month (V3)

Plugin root: `soharon-lp-free-month/`. The full build brief lives in `BUILD-BRIEF.md` (read the global-component rules in sections 1, 4 and 5 before building a section).

## Figma
- File key `tA0qGfWL5FbHkPbQRhyflv`, page "Landing Page" (86:186), frame `20:120` (1440 wide; sections are 1400 wide at x=20).
- Design is the source of truth for copy, sizes and colours. Copy is final: use the text exactly as in Figma.
- `get_design_context` returns React+Tailwind: translate it to plain PHP markup + scoped CSS. Do not use Tailwind.
- Download every asset it lists with `curl -sfL -o <file> "<url>"` (URLs expire). Never reference figma.com URLs in code.
  - Raster images → `assets/img/<section>-<name>.png|jpg` (build.sh converts to WebP; `soharon_lp_img()` prefers the .webp automatically).
  - Icons/SVG → `assets/icons/<group>-<name>.svg` (groups: `ind-` industries, `menu-`, `svc-` services, `ui-`, or `<section>-` for one-offs). Keep the SVG's root width/height.

## Files per section (NN = section number)
- `parts/NN-name.php` – markup. Root element: `<section class="lp-sec lp-sec--dark|lp-sec--light s-name" id="..." data-nav="...">`.
- `assets/css/sections/NN-name.css` – every selector scoped under `.s-name` (BEM-ish: `.s-name__thing`). Desktop first, then `@media (max-width:1199px)` tablet and `@media (max-width:767px)` mobile.
- `assets/js/src/NN-name.js` – IIFE that calls `LP.ready(function(){ ... })`. No globals except via `window.LP`.
- The template (`templates/lp-free-month.php`) already includes parts `02-pricing` … `14-footer`, `dock`, `case-popup` by those exact names.

## Shared helpers (inc/helpers.php) – use them, don't re-implement
- `soharon_lp_knob_button( $label, ['href'=>'#get-quote','theme'=>'dark|light','size'=>'md|sm','tag'=>'a|button','attrs'=>[...],'icon'=>'up-right|right|down'] )` – THE primary button (rotating ring, liquid hover, letter swap, magnetic pull are all automatic).
  Buttons that should open/scroll to the hero form: `'attrs'=>['data-open-form'=>'']`.
- `soharon_lp_knob( ['size'=>50,'theme'=>'dark|light','icon'=>...,'content'=>raw html] )` – the knob alone (e.g. the "5" spots knob, load-more knob, pricing card arrow).
- `soharon_lp_accent( 'Zero risk.', $i )` – gradient accent text, SemiBold 600, sweep + shimmer automatic. `$i` = order within the section.
- `soharon_lp_count( 96, '%', ['accent_suffix'=>true] )` – counter (counts once at 40% visible). For "1k+": `soharon_lp_count(1,'k+')`. Never use for step numbers, prices, phone numbers.
  Free text metrics like "70K+" / "2210 AED": put `data-count-auto` on the element.
- `soharon_lp_mask_lines( ['line 1','line 2 '.soharon_lp_accent('word')] )` inside an element with `data-mask` → headline mask reveal.
- `soharon_lp_img( 'name', $w, $h, ['alt'=>'','class'=>'', 'loading'=>'lazy'] )`, `soharon_lp_icon( 'name', ['current'=>true,'class'=>'','label'=>''] )` (`current` turns colours into currentColor).
- Reveal attributes (core JS handles them): `data-reveal` (fade up 20px, 600ms), `data-reveal="fade"`, `data-reveal-stagger` on a parent (children stagger), `data-delay="0.2"`.

## Base CSS (assets/css/base.css) – available classes / tokens
- Tokens: `--red --coral --ink --body --black --grad-red --warm-stroke --glass --glass-stroke --radius-section --radius-card --ease-out --ease-inout --font --font-label --in-pad --in-max`.
- `.lp-sec`, `.lp-sec--dark` (black, overflow hidden), `.lp-sec--light`, `.lp-grid` (grid texture on dark), `.lp-in` (centred inner container: max 1272px + 64px side padding at desktop).
- `.lp-eyebrow` (red dot + Space Grotesk uppercase label), `.lp-h2` (Poppins Light 60/1.14 -3%), `.lp-lead`.
- `.kbtn`, `.knob` are styled in base.css – only adjust layout/position in your section CSS.
- Section CSS may override sizes to match Figma exactly; keep overrides scoped.

## Core JS API (assets/js/src/00-core.js)
`LP.gsap`, `LP.reduced`, `LP.fine`, `LP.touch`, `LP.q/qa`, `LP.io(els, cb, opts)`, `LP.countUp(el)`, `LP.initCounters(root)`, `LP.initKnobs(root)`, `LP.splitLabels(root)`, `LP.reveal(root)`, `LP.initAccents(root)`, `LP.knobSpeed(knobEl, scale)`, `LP.track(event, data)`.
Content inserted later (load more, popup) → call `LP.splitLabels(el); LP.initKnobs(el); LP.initAccents(el);` on it.
Event `lp:active` on document (detail.id = data-nav of section in view).
GSAP 3.15 with ScrollTrigger and Flip are loaded globally (`gsap`, `ScrollTrigger`, `Flip`).
Respect `LP.reduced`: no loops, marquees, counters (final values) when true. CSS loops also get disabled by base.css.

## Anchors / data-nav
`#package` → pricing (data-nav="package"), `#get-quote` → hero form, `#case-studies` + `#portfolio` → case studies (data-nav="case-studies", add `<span id="portfolio" class="lp-anchor"></span>` inside), `#faq` → FAQ (data-nav="faq").

## Preview + verify
- Server (already running on 127.0.0.1:8090; if not: `cd soharon-lp-free-month && PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8090 preview/router.php &`).
- Screenshot: `NODE_PATH=$(npm root -g) node preview/shot.cjs ".s-name" /tmp/claude-0/s/205014108042/scratchpad/<you>/name.png 1440` (also 1024, 390). It prints console errors – fix them.
- Compare against `get_screenshot` of the Figma node. Check PHP with `php -l`.
- Case-study data in preview comes from `preview/fixtures/case-studies.json`; REST is faked by `preview/router.php`.
