# Build brief: Soharon "Free Digital Marketing – 30 Days" landing page

Hand this whole file to Claude Code. It describes what to build, where the design lives, and exactly how every interaction should behave.

---

## 0. Context

- **Live page to replace:** https://soharon.com/lp/ae/digital-marketing-free-month/
- **Site:** WordPress + Elementor (soharon.com). Google Ads traffic is already pointed at this URL, so the URL must not change and the page must not go down.
- **Design (source of truth):** Figma file `tA0qGfWL5FbHkPbQRhyflv` ("Soharon"), page **"Landing Page"**.
  https://www.figma.com/design/tA0qGfWL5FbHkPbQRhyflv/Soharon?node-id=20-120
- If the Figma MCP is connected, use `get_design_context` / `get_screenshot` on the node IDs below. Otherwise export the assets listed in section 3 manually.

### Ground rules

1. **Build on a copy first.** Duplicate the page as a draft (or a staging URL such as `/lp/ae/digital-marketing-free-month-v2/`, set to `noindex`). Switch the live URL over only after the owner approves the copy.
2. **No page builder for this page.** Build it as a custom page template in the active child theme, e.g. `page-templates/lp-free-month.php`, assigned to the page. Enqueue its CSS/JS **only** on that template.
3. **Keep tracking working.** GTM, Google Analytics, Search Console and Microsoft Clarity are already installed site-wide. They must still fire on the new template, so use `wp_head()` / `wp_footer()`.
4. **Copy is final.** Use the text exactly as it appears in Figma.
5. **Respect `prefers-reduced-motion`.** Turn off loops, marquees and counters (show final values) when it is set.
6. **Performance budget:** LCP under 2.5 s on 4G mobile; no layout shift from animations. Lazy-load everything below the hero.

---

## 1. Tech stack

| Need | Use |
|---|---|
| Animations / scroll | **GSAP 3 + ScrollTrigger** (free). SplitText is optional; do not split every heading. |
| Smooth scroll | Lenis (optional, light setting; disable on touch devices). |
| Marquees | Pure CSS `@keyframes` on duplicated tracks; pause on hover. |
| Data | WordPress REST endpoint (custom, see section 6). |
| Fonts | Poppins (Light 300, Regular 400, Medium 500, SemiBold 600) and Space Grotesk Medium 500 for small uppercase labels. Some headlines in Figma use **Draper**; if the font file is available, self-host it. If it isn't, use Poppins SemiBold and tell the owner. |
| Icons | Inline SVG from the Figma "Icon set" board (24px, 1.5px stroke, `stroke="currentColor"`). |

### Design tokens (CSS variables)

```css
--red:#EC3424; --coral:#FF6F62; --ink:#121214; --body:#54595F; --black:#050506;
--grad-red:linear-gradient(90deg,#EC3424,#FF8A78);
--warm-stroke:rgba(153,64,51,.12);
--glass:rgba(255,255,255,.06); --glass-stroke:rgba(255,255,255,.14);
--radius-section:40px; --radius-card:28px;
--ease-out:cubic-bezier(.22,1,.36,1);  --ease-inout:cubic-bezier(.7,0,.2,1);
```

Page layout: white page, **20px outer padding**, every section is a rounded block (`border-radius:40px`) with 20px gap between sections. Dark sections use `--black` with the grid texture plus a red ribbon/glow.

---

## 2. Section map (Figma node IDs)

| # | Section | Node | Theme |
|---|---|---|---|
| 1 | Hero (nav, headline, form, trust strip) | `21:134` | dark |
| – | Bottom dock menu (tablet / mobile only; desktop uses the top nav) | `119:129` / `119:168` | dark glass, fixed |
| 2 | Pricing (3 plans, help callout) | `43:120` | light |
| 3 | Who qualifies | `50:120` | dark strip |
| 4 | How it works (4 steps) | `54:120` | light |
| 5 | Why Soharon (stats) | `60:120` | dark |
| 6 | What we manage (bento) | `61:120` | light |
| 7 | Case studies (tabs, grid, load more, trusted band) | `67:120` | light + dark band |
| – | Case study popup | `120:209` | dark modal |
| 8 | Benefits (expanding panels) | `81:120` | light + dark panels |
| 9 | Industries (2-row marquee) | `82:120` | light |
| 10 | Our approach (4 glass cards) | `84:158` | dark |
| 11 | Satisfaction rate (96% dial) | `89:120` | light + dark card |
| 12 | FAQ (accordion) | `93:120` | dark |
| 13 | Client reviews (featured + 2-column wall) | `96:120` | light |
| 14 | Footer (closing CTA, contact, accreditation, wordmark) | `98:120` | dark |
| – | Icon set (all icons as components) | `118:120` | – |

Mobile layouts are **not** designed. Build them as sensible stacks: single column, 16px outer padding, 28px section radius, the same order. Use the tablet dock from 768–1199px and the mobile dock under 768px.

---

## 3. Assets to export from Figma

- Hero ribbon image `21:206` (WebP, 2x).
- "What we manage" 3D images `62:120`–`62:124` (WebP).
- Accreditation logos (Clutch, DesignRush, GoodFirms, Sortlist) `42:120`–`42:123` (white PNG/SVG).
- Trusted-by client logos `67:472`–`67:477`.
- Soharon logo (vector) from the hero nav `21:136`, and the S mark `21:141`.
- Every icon in the **Icon set** board `118:120` as SVG: industries ×13, menu ×8, services ×6, UI ×11.
- Case study photos and logos come from WordPress (section 6), **not** from Figma.
- Review avatars are already in `/wp-content/uploads/2024/12/` (lucas.png, unnamed.png, unnamed-2.png, unnamed-3.png, rsg.png, imova2.png, Group-1384053.png).

---

## 4. Global components

### 4.1 Navigation: top nav on desktop, bottom dock on tablet and mobile

- **Desktop (1200px and up):** keep the **top glass nav** inside the hero exactly as in Figma: logo, the links (Portfolio, Package, Get Quote, Case Studies, FAQ), the phone number and the "Claim offer" knob button.
  - On scroll it becomes sticky: a compact pill with a darker glass background, sliding in from the top.
  - The active link gets a coral dot, and the link underline slides between items.
  - No bottom dock on desktop.
- **Tablet (768–1199px):** hide the top-nav links and show the **bottom dock** (`119:129`, named "Bottom dock / Tablet"). The top bar keeps the logo and the "Claim offer" button.
- **Mobile (under 768px):** show the icon-only dock (`119:168`).
- **Dock styling:** fixed, horizontally centred, `bottom:24px`, dark glass with `backdrop-filter:blur(30px)`. All menu icons are the rounded versions from the Icon set.
  - Left to right: S-mark circle (back to top), Portfolio, Package, Get Quote, Case Studies, FAQ (icon + label), a divider, a WhatsApp circle, and the "Claim offer" knob button.
- **Mobile (`119:168`, under 768px):** icons only, plus a red gift circle that opens the form.
- **Behaviour:**
  - Fades and slides in 600ms after load (`translateY(30px)` → 0).
  - **Hides on scroll down and shows on scroll up** (translateY 120% with `--ease-out`, 450ms).
  - The active item follows the section in view (IntersectionObserver). The active pill (white 10% background, coral icon and dot) moves between items with a FLIP or GSAP `Flip` animation, so it glides instead of jumping.
  - Item hover: the label brightens to 100% and the icon nudges up 2px.
  - Smooth-scroll to anchors, offset for the dock.
  - Anchor IDs: `#portfolio` → case studies, `#package` → pricing, `#get-quote` → hero form, `#case-studies` → case studies, `#faq` → FAQ.
- WhatsApp link: `https://wa.me/971551514803`.

### 4.2 Primary button: "knob" button (the most important element; be careful here)

Used for: "Claim my free month" (hero), "Claim offer" (nav/dock), "Claim your free month" (satisfaction + footer), "Get results like this" (popup), and the dark/light knobs on the pricing cards.

Structure: a dark glass pill, with a round **knob** on the left (a dark face, a **red angular-gradient ring** and a soft red glow), an arrow icon inside the knob, and the label on the right.

**Idle loop (always running, subtle):**
- The ring is a `conic-gradient(from var(--a), #EC3424, #FF8A78, #EC3424 60%, transparent 70%, #EC3424)` on a pseudo-element, masked into a ring. Animate `--a` from 0 to 360deg over **4s linear infinite** using `@property --a` so it rotates smoothly.
- The glow behind the ring "breathes": opacity .55 → .9 → .55 over 3s ease-in-out infinite, offset from the rotation.
- Every ~6s a short **light sweep** runs across the pill: a skewed white gradient at 12% opacity moves left to right over 900ms.

**Hover (desktop):**
1. **Liquid reveal:** a red gradient circle grows **from the knob's centre** (`clip-path:circle(0% at knob)` → `circle(150% at knob)`) over 600ms `--ease-inout` and fills the pill behind the text.
2. **Label swap:** the label slides up and out while a copy slides up from below. Stagger the letters by 15ms; use per-letter spans only on the button label.
3. **Knob:** scales to 1.08, the ring spins faster (1.2s per turn), and the arrow rotates 45° then moves out top-right while a new arrow enters from bottom-left (a 400ms loop).
4. **Magnetic pull:** the whole button follows the cursor by up to 6px. Skip this on touch devices.
5. On hover-out, everything reverses at 70% of the speed.

**Press:** scale .97 for 120ms, then bounce back.

**Focus-visible:** a 2px coral outline, 4px offset.

The light knob (white face with a pink/red ring) used on white cards follows the same rules with light colours.

### 4.3 Gradient / accent text: weight and colour animation

- **Every gradient or red accent word must be Poppins SemiBold (600)** (Figma has been updated). This covers:
  - Hero: "For 30 Days"
  - "Zero risk."
  - "Case Studies"
  - "Benefits"
  - "industry"
  - "approach"
  - "9 out of 10"
  - "Questions"
  - "least"
  - Footer: "leads"
  - "FREE" in badges
  - The "+" and "%" signs
  - The plan prices
- Implement these as `background:var(--grad-red); background-size:200% 100%; -webkit-background-clip:text; color:transparent;`.
- **Colour animation:** when the word enters the viewport, sweep the gradient (`background-position` 100% → 0%, 1.2s `--ease-out`). Then run a slow shimmer loop: 0% → 100% → 0% over 6s ease-in-out infinite.
- **Delay per element:** each accent word gets `animation-delay` from a CSS variable. Stagger them by order of appearance within a section (0s, .15s, .3s…), so accent words in the same viewport don't pulse in sync.

### 4.4 Number counters

Count up once when 40% visible (GSAP, 1.6s, `power3.out`), with the suffix fixed. Format with thousands separators where the design shows them.

**Count:**
- Hero satisfaction score **96%** and **300+** clients
- Why Soharon: **6+**, **60+**, **1k+** (count 0 → 1 then add "k+"), **30 days**
- Case study headline results (80+, 150+, 300+…) and metrics (clicks, impressions, cost)
  - Count these when the card enters view, and again when the popup opens.
- Industries **13+**
- Satisfaction dial **96%**: animate the number and light the dial ticks one by one at the same time (72 ticks; 69 lit)
- Footer "300+" if present

**Do NOT count:**
- Serial or step numbers (01–06 chips, STEP 01–04, FAQ 01–06, approach 01–04, benefit 01–04, "01 / 04" pagers)
- Prices (AED 999)
- Phone numbers

---

## 5. Section-by-section behaviour

Animations should be "agency level" but restrained. Animate the **main parts only**. Body paragraphs simply fade up (y 20 → 0, opacity 0 → 1, 600ms, stagger .06), and only once.

### Hero (`21:134`)
- On load:
  - The ribbon image drifts slowly: 20s loop of scale 1 → 1.06 and translateX ±20px, behind the veil.
  - Headline lines reveal with a mask: each line slides up from `overflow:hidden`, 900ms, stagger .12.
  - Then the service line, the knob button and the trust strip fade up.
  - The form card slides in from the right with blur 12px → 0.
- Accreditation logos fade in with a stagger.
- Parallax: the ribbon moves 10% slower than scroll.

### Hero form and **slide-to-submit**
- Fields:
  - Name and +971 phone
  - Three segmented choice groups: trade licence, monthly ad budget, start time
- Choice-group selection: the soft grey glass pill **slides** to the chosen option (shared-layout / FLIP animation, 350ms).
- **Slide to submit:**
  - **Idle:**
    - The chevrons `>>>` light up in a sequential wave (each one in turn, 1.4s loop).
    - The knob ring rotates exactly like the knob button.
    - The text has a light shimmer.
  - **Dragging:**
    - Pointer events, so it works for both mouse and touch.
    - The knob follows the finger, clamped to the track.
    - A red gradient fill grows behind it.
    - The label fades out based on progress.
    - The chevrons fade as the knob covers them.
  - **Release:**
    - Before 85% of the track, the knob springs back with an elastic ease (600ms).
    - At 85% or more, the knob snaps to the end.
  - **After a successful slide (make this feel special):**
    1. The knob's arrow morphs into a **check mark**: an SVG path draw, 400ms.
    2. A **ring burst** fires: two coral rings expand from the knob and fade (scale 1 → 2.4).
    3. 10–14 small red/coral **particles** fly out and fall softly (GSAP, 900ms). Keep it tasteful.
    4. The whole track turns solid red gradient and the label becomes **"Request received!"**.
    5. The form card cross-fades (and flips slightly, rotateX 8° → 0) to a **success panel**:
       - A large check in a glowing ring.
       - "Thank you, {name}. We'll call you within 24 hours."
       - A WhatsApp button.
    6. The success copy is for the owner to confirm.
  - **Submission:**
    - AJAX POST to a custom endpoint (nonce-protected).
    - Send the email via `wp_mail` to **info@soharon.com and jameer7302@gmail.com only**, with all field values in a clean HTML table.
    - Push `dataLayer.push({event:'lead_submit', form:'lp_free_month', budget, licence, start})` for Google Ads conversion tracking.
  - **Validation errors:** the knob shakes (x ±8px, 3 times) and springs back. Show inline errors under the fields.
  - **Accessibility:** provide a visually hidden real submit button. Pressing Enter or Space on the focused knob submits.

### Pricing (`43:120`)
- The cards rise in with a stagger.
- The "Growth / Recommended" card has a slow ribbon drift and a 6s glow pulse.
- Prices (AED 999 etc.) are not animated as counters.
- Card hover: lift 6px and deepen the shadow. The panel knob gets the knob-button hover.
- Help callout: the chat icon pulse rings loop. Clicking opens WhatsApp.

### Who qualifies (`50:120`)
- The "5" spots knob ring rotates like the button knob.
- The chips fade in with a stagger.

### How it works (`54:120`)
- Cards reveal with a stagger.
- The large faint outlined numbers draw their outline (stroke-dashoffset) when in view. This is a draw, not a counter.

### Why Soharon (`60:120`)
- Run the counters described in 4.4.
- The red dashes under each stat grow from 0 to 18px width after the count finishes.

### What we manage (`61:120`)
- The bento cards reveal on scroll.
- The 3D images float gently (y ±6px, 5s loop, a different phase per card).
- Card hover: the image scales to 1.04 and the card lifts.

### Case studies (`67:120`): **data from WordPress**
- Tabs order: **Google Ads, SEO, Social Media**. The active pill slides between tabs (FLIP).
- When the tab changes, the grid cross-fades: old cards fade down, new cards stagger up.
- Show **6 posts per tab**.
- Card layout:
  - White card with a photo panel (featured image + client logo + category chip + number chip).
  - The headline result in the stats style (ink number + red "+", red dash, label).
  - The remaining metrics below.
  - The first card of each tab is the dark variant with the dark knob. The white cards have no arrow button.
- **Load more** (`Load more button` under each grid):
  - A white pill with a light knob and a down arrow, plus a progress bar showing "Showing 6 of N".
  - Click: the knob ring spins fast while it loads, then the next 6 cards stagger in and the progress bar animates.
  - When everything is loaded, the button collapses away (height and opacity to 0).
- Card hover: lift 6px, photo zoom 1.05, logo glow, cursor pointer.
- **Clicking a card opens the popup** (see section 7).
- "Trusted by" dark band: the logo strip is an infinite horizontal marquee (40s) with fade edges, and it pauses on hover.

### Benefits (`81:120`): **expanding panels, very smooth**
- Desktop: 4 panels in a row. One is open and wide; the other three are narrow with vertical titles.
- **On hover (desktop) or tap (mobile)**, the hovered panel expands and the previously open one collapses:
  - Animate `flex-grow` (or the grid-template-columns fraction) over **700ms `--ease-inout`**.
  - On the widening panel, the vertical title fades and rotates out, and the horizontal title and paragraph fade up **after** the panel is about 60% open (delay 250ms).
  - On the closing panel, the content fades out **first** (150ms), then it narrows.
  - Photo: open panels show full colour at scale 1. Closed panels are desaturated (filter `saturate(.5)`) and darker. Transition both.
  - The number chip turns red on the open panel.
  - The small progress bar on the open panel fills over 5s.
- Debounce hover by 80ms so sweeping the mouse across doesn't make the panels jitter.
- Optional auto-advance every 5s when not hovered.
- Mobile: stack vertically as an accordion with the same easing.

### Industries (`82:120`)
- Two marquee rows: **row 1 moves left, row 2 moves right** (50s each). Pause on hover.
- The dark "hover" style in Figma is the hover state of any pill:
  - Background goes to ink.
  - The icon chip turns red with a white icon.
  - A small red glow appears.
- Use the industry icons from the Icon set.

### Our approach (`84:158`)
- The process line draws left to right as you scroll (ScrollTrigger `scrub`). Each dot lights up when the line reaches it.
- The card for the step currently reached gets the highlighted style: brighter glass, coral top edge, coral icon and number.
- Cards fade up with a stagger.

### Satisfaction rate (`89:120`)
- Dial:
  - The 72 ticks light up one by one in red → coral, synced with the 96% counter (1.6s).
  - The end marker dot then pops in.
  - The ribbon at the bottom of the card drifts slowly.
- Right column: the red thread line draws top to bottom (scrub), and each check node pops (scale .6 → 1) when reached.

### FAQ (`93:120`)
- Accordion:
  - Only one open at a time.
  - Height animates with `grid-template-rows: 0fr → 1fr`, 450ms `--ease-inout`.
  - Plus rotates into minus.
  - The open row gets the brighter glass and the coral top edge.
- First item open by default.
- Add `FAQPage` JSON-LD with the six Q&As.

### Client reviews (`96:120`)
- The featured dark card (Lucas Lingo) fades up; the quote mark draws in.
- **Review wall:**
  - **Column 1 scrolls up and column 2 scrolls down**, continuously.
  - Pure CSS translateY loops at 45s and 55s; content is duplicated for a seamless loop.
  - Top and bottom white fade masks (`mask-image: linear-gradient`).
  - Pause the hovered column.
- Mobile: a single horizontal marquee.

### Footer (`98:120`)
- The closing headline reveals with a mask. "leads" gets the gradient sweep.
- The giant outlined "SOHARON" wordmark:
  - The stroke draws in on enter.
  - It shifts slightly with mouse parallax (±10px).
  - A slow red light passes through its stroke (6s loop).
- Social icons: hover fills the circle red and lifts it 2px.
- Copyright line: `2019 - {current year} © SOHARON INFOTECH | ALL RIGHTS RESERVED`.

---

## 6. Case-study data (WordPress)

Existing custom post types (from `/wp-json/wp/v2/types`):

| Tab | Post type | Posts today |
|---|---|---|
| Google Ads | `google-ads-portfolio` | 7 |
| SEO | `seo-portfolio` | 20 |
| Social Media | `social-media-portfol` | 12 |

(`branding-portfolio` and `website-portfolio` also exist but are not used on this page.)

The metrics (clicks, impressions, conversions, cost, ranked keywords), the client logo and the industry are stored in **ACF fields that are not exposed in the REST API**. The current page renders them through Elementor loop templates.

1. **Find the real ACF field names.** Inspect the field groups in ACF, or `get_post_meta()` on a few posts.
2. Create a custom REST route, for example:
   - `GET /wp-json/soharon/v1/case-studies?type=google-ads|seo|social&page=1&per_page=6`
   - Return `{items:[{id,title,category,image,image_srcset,logo,metrics:{...},headline:{value,label},excerpt,content}], total, pages}`.
3. Server-render the **first 6 of each tab** in the PHP template, so the content is there without JavaScript and good for SEO. Use the endpoint for "Load more" and for the popup content.
4. Headline metric per type:
   - Google Ads and Social: **Conversion**
   - SEO: **Ranked Keywords**
   - The rest go into the metrics row:
     - Google Ads: Clicks, Impression, Cost
     - SEO: Clicks, Impression
     - Social: Impression, Reach, Cost
5. Order: menu order, then date descending. Cache the response with a transient (12h) and clear it on `save_post` for these post types.

---

## 7. Case-study popup (`120:209`)

- Opens from any case card (and the dark card's knob). The URL hash becomes `#case-{slug}` so it can be shared; closing restores the URL.
- **Layout:** a dark rounded modal (1160×720 on desktop).
  - **Left:** the featured image with the client logo bottom-left and the category chip top-left.
  - **Right:**
    - The type chip (e.g. "Google Ads case study") and a close button.
    - The client name.
    - The category.
    - The headline result (counter).
    - Three metric cards (counters).
    - "About the project": the post content, scrollable if long.
    - Footer: the "Get results like this" knob button (scrolls to the form and closes the popup) and prev/next arrows with "01 / 07".
- **Open animation:**
  - The backdrop blurs (0 → 12px) and darkens.
  - The modal scales from the clicked card's position: a FLIP from the card rect to the centre, 650ms `--ease-inout`.
  - Then the content staggers in and the counters run.
- **Close:** reverse the animation, or fade down if the card is no longer on screen. Close with Esc, a backdrop click or the close button. Trap focus and lock body scroll.
- **Prev/next:** the image slides horizontally, the content cross-fades and the counters re-run.
- **Mobile:** a full-screen sheet that slides up from the bottom, with the image on top.

---

## 8. Quality checklist before switching the live URL

- [ ] Every section matches Figma at 1440, 1280 and 1024 widths; mobile is clean at 390.
- [ ] The form sends to both addresses, shows the success state, and fires `lead_submit` (check in GTM preview).
- [ ] GA, GTM and Clarity still load. The Google Ads conversion is tested.
- [ ] Lighthouse mobile: Performance ≥ 85, Accessibility ≥ 95.
- [ ] `prefers-reduced-motion` turns off loops, marquees and counters.
- [ ] Each case-study tab shows 6; Load more works until the end; the popup works with keyboard only.
- [ ] No console errors. All images are WebP with width/height set.
- [ ] Then point `/lp/ae/digital-marketing-free-month/` to the new template. Keep the old version as a private draft for rollback.
