# Soharon LP – "Free Digital Marketing – 30 Days" (Figma V3)

A small WordPress plugin that adds the page template **"LP – Free Month (V3)"**: the new landing page for
`https://soharon.com/lp/ae/digital-marketing-free-month/`, built section by section from the Figma
page "Landing Page" (frame *Landing Page – Digital Marketing Free Month (V3)*, node `20:120`).

No Elementor on this page. GTM, Google Analytics / Site Kit, Clarity and the Meta pixel keep working
because the template still calls `wp_head()` / `wp_footer()`.

---

## 1. Install (one time)

1. Download `dist/soharon-lp-free-month.zip` (built by `npm run build`; also attached to the hand-over).
2. WordPress admin → **Plugins → Add New Plugin → Upload Plugin** → choose the zip → **Install Now** → **Activate**.
3. Nothing changes on the live site yet: the plugin only adds a page template, two REST endpoints and an "LP Leads" menu.

## 2. Staging page (review first)

Create the review copy (Claude can do this through the REST API once the plugin is active):

| Setting | Value |
|---|---|
| Title | Free Digital Marketing For 30 Days |
| Slug / parent | `digital-marketing-free-month-v2`, parent **ae** (→ `/lp/ae/digital-marketing-free-month-v2/`) |
| Template | **LP – Free Month (V3)** |
| Status | Published (so it can be opened on a phone). It is automatically `noindex, nofollow`: every page using this template except the live page ID 25265 is noindex. |

The page content (editor) is not used; everything comes from the template.

## 3. Review checklist (brief §8)

- [ ] Matches Figma at 1440 / 1280 / 1024; mobile clean at 390.
- [ ] Submit the form once: both inboxes (info@soharon.com, jameer7302@gmail.com) receive the HTML table, the success panel shows, and **GTM Preview** shows the `lead_submit` event.
- [ ] GA, GTM, Clarity still load (Tag Assistant / Clarity live view).
- [ ] Lighthouse mobile: Performance ≥ 85, Accessibility ≥ 95.
- [ ] OS "reduce motion" on: no loops, marquees or counters.
- [ ] Each case-study tab shows 6; *Load more* works to the end; popup works with keyboard only (Tab, Esc).

## 4. Go live (same URL, instant rollback)

1. Pages → **Digital Marketing Free Month (Demand Gen)** (ID 25265, `/lp/ae/digital-marketing-free-month/`) → Page Attributes → Template → **LP – Free Month (V3)** → Update.
   - The Elementor content of that page stays stored untouched; it is simply not rendered.
2. WP Rocket → **Clear and preload cache**.
3. Set the staging page (`…-v2`) to Draft or delete it.

**Rollback:** set the template of page 25265 back to **Elementor Canvas** and clear the WP Rocket cache. The old page is back exactly as it was.

## 5. Google Ads conversion (GTM)

The form pushes:

```js
dataLayer.push({ event: 'lead_submit', form: 'lp_free_month', budget, licence, start })
```

In GTM: **Trigger** → Custom Event, event name `lead_submit` (optionally condition `form` equals `lp_free_month`).
Attach it to the existing Google Ads Conversion Tracking tag (and a GA4 `generate_lead` event tag if wanted). Test in Preview, then publish the container.

## 6. Leads

- E-mail goes **only** to `info@soharon.com` and `jameer7302@gmail.com` via `wp_mail` (WP Mail SMTP is active, so it uses the site's SMTP).
- Every lead is also saved in wp-admin → **LP Leads** (private), so nothing is lost if an e-mail fails.
- Protection: nonce (auto-refreshed if a cached page holds an old one), honeypot field, 5 submissions / 10 min per IP.
- Change recipients: `SOHARON_LP_LEAD_TO` in `inc/lead-form.php`.
- After a successful submit the slider shows a tick, the form fades to the "Thank you, {name}" message, which stays about 1 s, then the visitor goes to `/message-sent-dm-free-month/`, like the old page. The `lead_submit` dataLayer event fires first. The e-mail is sent right after the visitor gets the answer, so SMTP never slows the form down; the lead is saved before that. Change the URL with the `soharon_lp_thanks_url` filter.

### v1.0.15

- **WhatsApp message:** every WhatsApp link (landing page and thank-you page) opens with "Hi, I saw your digital marketing 1 month free offer and I'd like to know more details." Set in `SOHARON_LP_WA_TEXT` (`inc/helpers.php`). Call links stay `tel:+971551514803`.
- **Form:** no answer is pre-selected. Licence, budget and start are required in the browser ("Please choose one option", red outline) and on the server (`/wp-json/soharon/v1/lead` returns 422 and saves / e-mails nothing).
- **E-mail:** To `info@soharon.com`, `jameer7302@gmail.com` only (no CC / BCC). Subject "New Lead – Free Digital Marketing Month – {Name}". Reply-To = site admin e-mail.
- **Thank-you page** (`/message-sent-dm-free-month/`): rendered by the plugin (`templates/thank-you.php`, `assets/css/thanks.css`) with the short text, wraps at every width, buttons centred side by side (stacked below 340px). Rank Math noindex stays. To go back to the Elementor version: `add_filter( 'soharon_lp_thanks_template', '__return_false' );`

### Contact buttons, number and address (v1.0.14)

- Phone / WhatsApp number and footer address live in one place: `SOHARON_LP_PHONE` and `SOHARON_LP_ADDRESS` in `inc/helpers.php`. Every link on the page (and the thank-you page fix) uses them.
- Desktop (≥1200px): no WhatsApp in the top nav; floating call + green WhatsApp buttons sit at the bottom right.
- Tablet: the bottom dock has call + WhatsApp + Claim offer. Phone: section icons + call + WhatsApp + gift.
- WhatsApp buttons are green with a soft glow.

### Click tracking (v1.0.10)

Every WhatsApp, call, e-mail and claim-offer link has an `id`, a class and data attributes, and pushes a dataLayer event when clicked:

| Type | Class | dataLayer event | ids |
|---|---|---|---|
| WhatsApp | `lp-track-whatsapp` | `whatsapp_click` | `lp-whatsapp-float`, `-pricing`, `-footer`, `-dock`, `-menu`, `-form-thanks`, `-thank-you` |
| Call | `lp-track-call` | `call_click` | `lp-call-nav`, `-float`, `-footer`, `-dock`, `-menu`, `-thank-you` |
| E-mail | `lp-track-email` | `email_click` | `lp-email-footer`, `-menu` |
| Claim offer | `lp-track-claim` | `claim_offer_click` | `lp-claim-nav`, `-hero`, `-plan-starter`, `-plan-growth`, `-plan-pro`, `-seo`, `-satisfaction`, `-footer`, `-dock`, `-dock-gift`, `-menu`, `-case-popup` |

Each event also carries `click_location` (e.g. `dock`) and `click_id`. In GTM: Trigger → Custom Event, event name `whatsapp_click` (and so on); use Data Layer Variables `click_location` / `click_id` if you want the place in the report. A Click trigger on Click Classes contains `lp-track-whatsapp` works too.

The thank-you page (`/message-sent-dm-free-month/`, Elementor) is handled by the plugin as well: its WhatsApp / Call buttons are switched to +971 55 151 4803 and get `lp-whatsapp-thank-you` / `lp-call-thank-you` with the same events.

## 7. Case studies (automatic)

Pulled from the existing post types — nothing to maintain on the page:

| Tab | Post type | Headline metric | Metrics row |
|---|---|---|---|
| Google Ads | `google-ads-portfolio` | Conversion | Clicks, Impression, Cost |
| SEO | `seo-portfolio` | Ranked Keywords | Clicks, Impression |
| Social Media | `social-media-portfol` | Conversion | Impression, Reach, Cost |

ACF fields used: `company_logo`, `industry`, `conversion`, `clicks`, `impression`, `cost`, `reach`, `ranked_keywords`,
and for the popup's "About the project": `company_overview`, `requirement`, `result`, `target_location`.
Order: menu order, then newest first. First 6 per tab are in the HTML (SEO); *Load more* and the popup use
`GET /wp-json/soharon/v1/case-studies?type=google-ads|seo|social&page=1&per_page=6`.
Cached 12 h; the cache clears automatically when one of those posts is saved.

## 8. Editing copy

Copy is in `parts/NN-*.php` (one file per Figma section):
`01-hero, 02-pricing, 03-who-qualifies, 04-how-it-works, 05-why-soharon, 06-what-we-manage, 07-case-studies, 08-benefits,
09-industries, 10-approach, 11-satisfaction, 12-faq (+ FAQPage JSON-LD), 13-reviews, 14-footer, dock, case-popup`.
Edit, run `npm run build`, upload the new zip (WordPress offers "Replace current with uploaded").

## 9. Development

```bash
cd soharon-lp-free-month
npm install
npm run preview          # http://127.0.0.1:8090 – renders the template without WordPress (fixtures in preview/fixtures)
npm run build            # lp.css + lp.js bundles, WebP images, dist/soharon-lp-free-month.zip
```

- `DEV-CONVENTIONS.md` – helpers, file layout, animation API (`window.LP`).
- `BUILD-BRIEF.md` – the original build brief.
- Libraries: GSAP 3.15 + ScrollTrigger + Flip (self-hosted, free licence), Poppins + Space Grotesk (self-hosted WOFF2).
- Assets load only on this template; theme and Elementor styles are dequeued there. WP Rocket is told not to delay/combine this page's scripts.

## 10. Known decisions / deviations from Figma

- **Page frame (v1.0.7):** dark sections sit inside a 15px white frame on desktop and 8px on mobile; light sections run full width with no side gutter.
- **Mobile type (v1.0.7):** paragraphs are 14px and plan feature lists 13.5px on mobile only; desktop sizes follow Figma.
- **Mobile header (v1.0.8):** the hero nav scrolls away with the page. After that, a single floating menu button (top right) glides in on scroll up and out on scroll down. The menu is a plain card: four links, phone, email, Claim offer and WhatsApp.
- **Google Ads card (mobile):** the image has a thin soft-red outline.
- **Mobile case studies (v1.0.7):** each tab is a swipe carousel with prev/next buttons and a counter; every case study of all three tabs loads once the section comes near, so visitors can swipe through all of them.
- **Fonts:** Draper is not used. The logo is the outlined vector from Figma; all headlines use Poppins (as the brief allows).
- **Accent words** use the animated red gradient at SemiBold 600 per brief §4.3 (a few are Medium/Light or flat red in Figma). Exception: the thin "+" after numbers in Case studies and Industries stays light, as in Figma.
- **Button labels** follow Figma: "Claim my free month" in Satisfaction and Footer (the brief says "Claim your free month").
- **Footer wordmark:** the giant outlined "SOHARON" from the brief is not in the Figma frame; it was added as a faint watermark. Remove the `.s-footer__mark` span in `parts/14-footer.php` if not wanted.
- **Why Soharon dashes** grow to 32px (Figma width) instead of 18px (brief).
- **Benefits panels 2–4** body text comes from the current live page (closed panels have no text in Figma). Benefit photos are only 500×333 in Figma; send higher-resolution originals to sharpen them on retina screens.
- **Hero form:** the choice groups start pre-selected as in Figma (Mainland / 2k – 5k / This week). The success copy ("Thank you, {name}. We'll call you within 24 hours." + WhatsApp button) is for the owner to confirm.
- **Responsive:** mobile layouts were not designed, so they are sensible stacks. The dock shows icons only between 768–859px (where the labelled dock does not fit). Benefits becomes an accordion below 1024px; Our approach becomes a vertical timeline below 1200px.
- **Trusted-by logos** come from Figma nodes 80:176–181 (the 67:472–477 IDs in the brief don't exist).
- **Menu:** Package, Get Quote, Case Studies, FAQ (Portfolio was removed at the owner's request; old `#portfolio` links still land on Case Studies). Each item lights up only for its own section; nothing is highlighted in the hero, and Get Quote lights up when the visitor clicks it or a Claim button.
- **Header:** after scrolling, the desktop header becomes a compact bar (S mark, text links, WhatsApp button, Claim offer), like the tablet dock in Figma. Tablet keeps the dock with icons + labels; mobile shows icons only. The dock stays on screen while scrolling. The WhatsApp icon is the official logo shape (the Figma icon was a rough outline).
- **Case study cards** are all light; a card turns dark and shows its arrow on hover (on touch screens the arrow is always shown).

## v1.0.17 – cache fix

- WP Rocket kept serving an old minified lp.js (without GSAP) after the v1.0.16 update, so animated sections stayed blank for visitors. Our script and stylesheet now carry `data-no-minify` / `data-no-optimize`, are excluded from Rocket minify, and the plugin clears WP Rocket + LiteSpeed caches once after every update.
- Fail-safe: if GSAP is missing for any reason, the page shows all content without animations instead of hiding it.

## v1.0.16 – three ad-group pages + speed

**Pages (one template, text picked by page slug – `inc/variants.php`):**

| Page | URL | Robots | Portfolio |
|---|---|---|---|
| 1 Digital marketing | /lp/ae/digital-marketing-free-month/ | unchanged | all 3 tabs |
| 2 Social media marketing | /lp/ae/social-media-marketing-free-month/ | noindex, follow | social only |
| 3 Google Ads / PPC | /lp/ae/google-ads-management-free-month/ | noindex, follow | Google Ads only |

- Pages 2 and 3 are created automatically (published, same parent, "LP – Free Month (V3)" template) the first time an admin opens wp-admin after the update. Option flag: `soharon_lp_variant_pages`.
- Per page: SEO title + meta description (Rank Math / Yoast filters, or a plain meta tag), hero eyebrow, the only H1, services line, short line, scope line, Why intro, case-study intro, final CTA, extra FAQs (also in the FAQ JSON-LD), plan lists (+ free-month note on Page 2), "What we manage" order (Meta first on Page 2).
- Form, WhatsApp/call links, thank-you page and all tracking are shared and unchanged. No script checks the page URL.

**Speed (animations unchanged):**
- GSAP + ScrollTrigger + page script = one deferred file; GSAP Flip loads later and only on tablet/mobile (dock pill).
- Knob rings spin only while on screen; their tweens are created when first seen.
- CSS loops (shimmer, marquees, floats, footer light) pause while their section is off screen (`.lp-off`).
- Repeated icons (review stars, Google logo, industry icons, plan ticks, knob arrows) printed once as an SVG sprite.
- Client logos re-encoded at display size (41 KB → 20 KB).
- Unused scripts dropped on this template only: CF7 country-phone field, website calculator, Hello theme JS (filter `soharon_lp_unused_scripts`).
