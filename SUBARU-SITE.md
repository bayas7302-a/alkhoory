# Subaru UAE (Al Khoory Automobiles) — WordPress build

Live site: https://soharon.co.uk/subaru/ (WordPress + Elementor 4.3.4 free, V4 atomic elements)

## What is on the site (built via the Elementor MCP)
- Design system on the Elementor kit: 15 global variables (`sub-*` colours, `font-display` Michroma, `font-body` Inter) and ~90 global classes (`sub-section`, `sub-h1`…, `sub-btn` + modifiers, cards, grids, tab/swatch/sub-nav behaviour classes, `sub-id-*` anchor classes).
- 23 published pages: Home, Our Range (+ Forester, Crosstrek, WRX, BRZ), About Us, Subaru Technology (+ BOXER, Symmetrical AWD, SI-DRIVE, Lineartronic, VDC, Suspension), Subaru Safety, Current Offers, Book a Test Drive, After-Sales Services, FAQs, Newsroom (posts page), Awards, Media Gallery, Contact Us.
- Interactive parts are native Elementor tabs/accordions: hero model carousel, model filters, colour pickers, grade selectors, FAQ accordions, gallery filters.
- Newsroom blog: 7 posts with featured images, 7 categories, tags, comments open.
- Menus: Primary, Top Bar, 4 footer columns, Legal (auto-assigned on theme activation).
- Front page = Home, posts page = Newsroom.

## Theme: `subaru-alkhoory` (child of Hello Elementor)
Source: `subaru-alkhoory-theme/subaru-alkhoory/` — installable zip: `subaru-alkhoory-theme.zip`.
Provides header/mega menu/mobile menu, footer, blog templates (newsroom, archive, single, search, 404),
the animation/behaviour engine for the `sub-*` classes, shortcodes (`[subaru_form]`, `[subaru_posts]`,
`[subaru_showrooms]`, `[subaru_anchor]`), an "Enquiries" lead inbox with CSV export, "Subaru Settings",
and 5 custom Elementor widgets (Colour Configurator with 360° drag, Hero Carousel, Spec Strip, Model Card, Feature Hotspots).

### Install
1. WP Admin → Appearance → Themes → Add New → Upload Theme → `subaru-alkhoory-theme.zip` → Activate.
2. Settings → Permalinks → Save once.
3. Subaru Settings: form recipients, showroom details, social URLs, WhatsApp number (optional).
4. Install an SMTP plugin so enquiry emails are delivered.

Until the theme is active, form/news shortcodes show as plain text and the header/footer are Hello Elementor defaults.

## Content the client must supply / review
- Awards page: placeholder award text from Figma.
- FAQ answers (written from site copy), Current Offers copy (generic, no prices).
- Contact: assistance line number, showroom addresses/phones (Subaru Settings).
- Blog posts "Crosstrek Owners Weekend" and "Summer Care Tips" — review; post "Subaru Expands Its Presence in the UAE" featured image carries a stock-photo watermark (replace with a licensed image).
- Real per-colour car photos for colour pickers (current ones are recoloured approximations) and brochure PDFs.
- Privacy Policy page (still a WordPress draft).

## v1.1 revisions
- Theme: simpler motion (no intro loader, parallax, Ken Burns, magnetic buttons, cursor glow, image fade); buttons change colour only on hover; phone fields accept any format (no UAE-only hint/validation); footer copyright + "A member of" on one line; all page sections' content is 1250px wide; mobile overflow guards; test-drive step 1 is a working model picker that fills the form and advances the step bar; links into accordion items open them.
- Site data (live): animations reduced to an H1 fade on load plus a single fade-in for card grids/galleries; Forester and Crosstrek grade sections converted into a grade accordion; inline 1240px max-widths set to 1250px; two-column layout overflow fixes on Home, Our Range and About Us.

## v1.1.2 revisions (client "Updates on Website" doc)
- Contact, Book a Test Drive and After-Sales forms rebuilt to the Figma field sets and style (labels above fields, compact inputs, placeholders, Emirate/Grade selects; test-drive model comes from the step-1 cards and Grade is filtered by the chosen model).
- Newsroom/theme CTA band: grille image restored (bundled fallback) and "Find a Showroom" is an outline button again (CSS specificity fix).
- Section spacing reduced site-wide: 80px desktop / 64px tablet / 48px mobile (was up to 120px).

## v1.1.3
- Header logo replaced with the client-supplied white Subaru logo (tagline "Confidence in Motion" cropped out); matching dark version generated from the same artwork for the scrolled header.

## Client images (Oct 2026)
- Header logo: client "Logo (6)" cropped to remove "Confidence in Motion" (theme v1.1.3).
- Showroom image: non-Subaru signage (Alkah Establishment, M. Tayyeb Khoory & Sons, The Elite Cars, Urban) blanked to plain fascia panels (`client-assets/edit_showroom.py`); used on About Us, "Subaru's Trusted Partner" section (media 779).
- Subaru range image: upscaled 960px original to 1920px; used as the Our Range hero background (media 780). A higher-resolution original from the client would look sharper.
- v1.1.4: CTA band image fills the full card height (was cut short by a generic img rule).

## v1.3.7 — Galleries: Elementor's own image lightbox disabled on gallery links (it opened on top of the theme lightbox); Media Gallery uses an even 3/2/1-column grid instead of masonry; duplicate Media Library photos removed and gallery order curated (lifestyle first, then details).
## v1.6.2 — Newsletter sign-up removed (junk submissions): the footer block is gone and the footer link columns use the full width; the `newsletter` form type now has no fields, so `[subaru_form type="newsletter"]` renders nothing and any direct POST is rejected as "Unknown form". Existing newsletter entries stay under Enquiries.

## v1.6.1 — Our Range mega menu + brochure pop-up: model pictures uploaded as JPGs on white now use multiply blending, so they sit on the card colour instead of showing white boxes; uploaded pictures get less inner padding.

## v1.6.0 — Scroll fixes. Accordions (FAQ/spec `details`): the clicked header now stays where it is on screen while items open/close (compensates only for the item closing above) and the adjustment stops as soon as the visitor scrolls — previously it pulled the header to the top for 0.7 s and fought the visitor's own scrolling. Interior 360° panorama (Pannellum): a mostly vertical swipe that starts on the panorama now scrolls the page on phones; horizontal swipes still turn the view.

## v1.5.9 — Tag Manager stopgap: the form thank-you title (not newsletter) also carries the old site's classes `SubmitMessage__Title-sc-n9b9ya-2 hbRJpa`, so the existing Element Visibility lead tags (Google Ads, Facebook, GA4 form_submit) fire. Remove once GTM uses the custom event `form_submit` (see SEO-TRACKING-NOTES.md 4a).

## v1.5.8 — Service booking form: E-mail field is full width (it was the odd field out in the two-column grid).

## v1.5.7 — Service booking form (`/after-sales-services/#schedule-service`) gets a required E-mail field (also enables the customer auto-reply). Phone fields on every form start with a fixed `+971 ` (kept by forms.js; pasted `050…`, `00971…`, `971…` are tidied); server stores `+971 <digits>` and accepts UAE numbers only (8–9 digits after +971).

## v1.5.6 — Redirects `/privacypolicy.html` → `/privacy-policy/` and `/conditionsofuse.html` → `/conditions-of-use/` (pages published 19 Dec 2026, footer Legal menu points to them; "Cookie Settings" menu item is `#cookie-settings`). Footer fallback link for Conditions of Use → `/conditions-of-use/`.
## v1.5.5 — SEO & tracking brief (19 Dec 2026), tasks 1–5. (1) Google Tag Manager, consent first: Subaru Settings → Tracking → "Google Tag Manager ID" (validated `^GTM-[A-Z0-9]+$`, empty = no output; `inc/tracking.php`). Consent Mode v2 defaults all denied (security_storage granted) printed first in <head>; Tag Manager itself is injected only after the visitor clicks Accept (Consent Mode alone does not stop the Facebook pixel or Clarity); choice stored in localStorage `saConsent` (granted/denied), Accept auto-loads on later visits, withdrawing consent reloads the page; no <noscript> iframe (it would bypass consent); skipped for logged-in editors and the Elementor editor/preview. Cookie bar: Accept and Decline, same size; footer "Cookie Settings" (`#cookie-settings`, also any `#cookies` link) reopens it; old "By continuing to browse…" text replaced once. Set GTM-5WX7W85K on live only; leave empty on the demo. (2) `inc/legacy-redirects.php`: 301s from old static-site URLs, only on a WordPress 404, query string kept; `suv-test-drive` pattern widened to also match `suv-test-drive-2`. Old `.php` URLs are answered by Nginx and need a vhost rule (see notes). (3) `assets/js/forms.js`: after the server confirms success, `dataLayer.push({event:'form_submit', form_type})` (`newsletter_signup` for the newsletter); no personal data. (4) Description fallback uses the page's first real Elementor paragraph (80+ chars), never the breadcrumb; editors set descriptions in Elementor → Page Settings → SEO (or the excerpt). (5) Author archives return 404; users and tags out of the sitemap; tags noindex,follow; canonicals on Newsroom/categories (from v1.5.4).
## v1.5.4 — SEO (`inc/seo.php`): Elementor → Page Settings → "SEO (Google & sharing)" on every page/post (SEO title, meta description, share image, hide from search engines), read from `_elementor_page_settings`; noindex,follow on tag/author/date archives, search, attachments, 404 and hidden pages; canonical links on Newsroom/category listings; sitemap without users and tags (and without hidden pages); Open Graph with og:locale and share-image fallback (page → featured → home page); structured data as one graph: WebSite, AutoDealer (hours, phone, email, Service & Parts departments), BreadcrumbList on inner pages, BlogPosting on news posts; news posts use the short suffix "| Subaru UAE". Live content: hand-written SEO titles/descriptions and share images on all 22 Elementor pages, Newsroom description via its excerpt, alt text on the 12 page images that had none.
## v1.5.3 — "Subaru Location Map" Elementor widget (`class-location-map.php`): a list of places, each with button name, map search (address/place name for the pin) and optional directions link; renderer `subaru_location_map_html()` shared with `[subaru_location_map]`, which keeps the default three places. Switched on subaru-uae.com (Contact Us). Site audit after the switch: no raw HTML/code blocks on any page; remaining shortcodes are features only (configurator ×4, gallery ×4, forms ×4, anchors ×6, latest posts ×1).
## v1.5.2 — No hand-written code on any page: new Elementor widgets "Subaru Contact Cards" (repeater of location cards + General enquiries strip; `inc/elementor/widgets/class-contact-cards.php`, renderer in `inc/contact-cards.php`) and "Subaru Video" (MP4 + cover image from the Media Library; `class-video.php`, styles `.sa-film` in theme.css §21). The v1.5.0 "Contact page cards" settings section is removed (editing is in Elementor). Remaining Shortcode widgets are functional features only (forms, configurator, galleries, map, latest news, anchors). Switched on subaru-uae.com: Contact Us now uses "Subaru Contact Cards" and the Media Gallery's five films use "Subaru Video" (the old HTML blocks are gone; the theme fallback for the old contact block remains harmless). Video cover images re-saved with number plates blanked (media 1285–1289; the films themselves still show plates).
## v1.5.1 — Subaru Settings → "Model images": one picture per model (Media Library picker with preview, "Use default"), used by the Our Range mega menu and the brochure pop-up (`subaru_model_image_url()`); brochure PDF fields get a "Choose PDF" picker; new "Email from address" (default info@subaru-uae.com) replaces WordPress's wordpress@ sender on site emails. Live content (subaru-uae.com): "Compare" / "Compare Grades" buttons removed from the Forester (3) and Crosstrek (2) grade cards; FAQ answer no longer says "compare".
## v1.5.0 — Contact page cards are editable: Subaru Settings → "Contact page cards" (title, small label, hours as `Days | Time` lines, two phone/email pairs with optional headings, Get Directions link per card; title/text/email/phones for the General enquiries strip). Rendered by `[subaru_contact_cards]` (`inc/contact-cards.php`, styles in theme.css §20); defaults match the previous hand-written HTML exactly. The Contact page's old HTML Shortcode widget is swapped for the editable output automatically (`subaru_contact_cards_swap_legacy`), so no page edit is needed; replacing that widget's content with `[subaru_contact_cards]` makes the swap unnecessary. Elementor's CSS/element cache is cleared once after each theme version change.
## v1.4.9 — Form destinations confirmed by the client: Service booking (After-Sales page) → servicedxb@alkhoory.com; Book a Test Drive and Contact Us → info@subaru-uae.com. Service default changed in `subaru_setting_defaults()`, and a one-time update (`subaru_apply_confirmed_recipients`, flag `subaru_recipients_confirmed_v149`) writes all three into Subaru Settings → Enquiry form recipients, which stay editable afterwards.
## v1.4.8 — Model sticky bar keeps Brochure / Spec Sheet / Book a Test Drive and all section links on one line (links row no longer shrinks/scrolls). Crosstrek gallery: pack photos with number plates replaced by plate-free copies (media 1188–1193), plate-free 1195/1196 (1196 also hides another dealer's plate), right-hand-drive interiors 296/299/301 removed. Live content: "Specification Sheet" button (hero) and "Spec Sheet" (sticky bar) on each model page, opening the 2026 spec PDFs (media 1183–1186); Contact page location cards rebuilt (equal-height cards, hours panel, tap-to-call/email, directions button, navy General enquiries band); model-page heroes for Crosstrek/WRX/BRZ use plate-free copies (1189, 1194, 1187).
## v1.4.7 — Header always solid white (no transparent state over a hero, no navy bar when the mobile menu is open), so the Subaru and Al Khoory Automobiles logos are never recoloured; the top-bar Al Khoory logo is the full-colour file on a white chip. Header CTA moves into the menu at ≤900px so the bar fits on small tablets. Live content: Contact page shows the two real sales executives (with mobile numbers) and only the placeholder entry is hidden; Crosstrek "Front and Rear Air Outlets" card image replaced (media 1181).
## v1.4.6 — Interior tab: a gallery of official Subaru left-hand-drive interior photos per model (8–9 each, E3/C0 spec, from the SMP portal; `interior_views`) shown whole on black (no crop), plus one separate 360° view (first `interior360` scene); picking a photo closes the 360°. Home hero: split layout so the car is never under the text (photo on the right ≥1100px, on top on phones/tablets; per-slide background-position frames the car; BRZ uses a tighter crop, media 1150). Number plates with numbers blanked on all UAE shoot photos and the Forester/WRX/Crosstrek lifestyle photos (new media 1149, 1151–1179; galleries and page images re-pointed). Home model cards keep the white-background studio shots; Crosstrek card switched from Sand Dune Pearl to Sapphire Blue Pearl (the colour of the Crosstrek photos in the client's Drive) until the colour-graded shoot arrives.
## v1.4.5 — Interior tab: five left-hand-drive photos per model (Dashboard, Driver's seat, Centre console, Rear seats, Rear seats folded / BRZ Automatic) rendered from the official 360° data (`interior_views`); the 360° view opens at the angle of the selected photo.
## v1.4.4 — Interior tab shows left-hand-drive photos first (dashboard / rear seats folded) with a "360° view" button like the exterior; "Rear seats folded" opens looking towards the rear; fixed the white bar under the panorama (scene label pill).
## v1.4.3 — UAE is left-hand drive: the configurator Interior tab is now an "Interior 360°" viewer (Pannellum, bundled in `assets/vendor/pannellum/`, MIT) using Subaru SMP left-hand-drive interior panoramas for Forester, Crosstrek, WRX and BRZ (`interior360` in `inc/subaru-models.php`, cube faces in the Media Library); the right-hand-drive pack photos are no longer shown. Crosstrek gallery: RHD pack interiors replaced with official LHD photos.
## v1.4.2 — Mega menu: Forester now Autumn Green Metallic and Crosstrek Citron Yellow Pearl (WRX and BRZ stay blue); theme logo/cut-out image URLs carry `?v=<version>` so browsers fetch new artwork after an update.
## v1.4.1 — Forester brochure linked (PDF compressed 23 MB → 10 MB, images resampled to 150 ppi with the colour profile kept); 28 large photoshoot images (12–32 MB each) resized to 2400 px (0.2–0.6 MB) and added to the Forester, WRX and BRZ galleries; theme zip no longer ships the `qa/` screenshots (7.4 MB → ~1 MB).
## v1.4.0 — 9 Nov change doc: colour Subaru logo and Al Khoory Automobiles logo beside "Book a Test Drive" (wide screens); footer group logo larger, centred and moved up; mega menu uses matching transparent model cut-outs (`assets/img/models/`); brochure pop-up (`subaru_brochures()`, PDFs per model, overridable in Subaru Settings → Brochures) opened by every brochure link; WRX limited to tS EyeSight and the blue/white/silver palette; Forester grades reordered (2.5i, 2.5i Sport, 2.5i-S) with left-hand-drive interior photos (interior views accept Media Library `id`); galleries use the approved photoshoot images and include Media Library photos by default; Dubai service and parts share one map pin.
## v1.3.8 — Contact page: interactive location map `[subaru_location_map]` with a button for each location (Dubai Showroom, Service Centre – Dubai, Parts Centre – Dubai, Parts Centre – Sharjah); the map and the "Get Directions" link follow the selected location. Locations are filterable via `subaru_map_locations`. The old static map switches off automatically (`sub-legacy-138` / `sub-await-138`).

## v1.3.6 — Test drive form: Grade field really hidden for Forester/Crosstrek and only the chosen model's grades listed for WRX/BRZ ([hidden] was overridden by .sa-field / .sa-select__opt display rules); arrow keys skip hidden grades.

## v1.3.5 — "Subaru Website Changes 26/10/2026" (Oct 2026)

Theme:
- Optional Google reCAPTCHA v2 for all forms (Subaru Settings → Spam protection); maths question stays as fallback while keys are empty.
- Model pages: grade-detail feature images share one 16:10 frame (uniform cards).
- /wp-json/subaru/v1/assets also lists form recipients and whether reCAPTCHA is on.

Live content (Elementor):
- Home hero slides → media 832 Forester, 829 BRZ, 831 WRX, 830 Crosstrek.
- About: "SUBARU History" → subaru.co.jp history page (new tab); "Safety History" → Safety page #passive-safety; building photo shown uncropped.
- BOXER page overview image → 276 (engine cutaway; old 474 was cropped at source).
- After-Sales: hero → 212, Service Maintenance → 151, Courtesy Drop-Off → 211. Test drive hero → pack Crosstrek_lifestyle_driver_interior.jpg.
- Model pages: 37 feature crops made from the image pack (media 833–870, titles "Subaru <model> …"); BRZ MT shifter → 729; BRZ Manual feature list added; Forester "Easy-to-Clean Interior" → "One-touch Folding Switches".
- Still needing client photos: Crosstrek aluminium pedals, Forester upper cargo hooks, a workshop photo for the After-Sales hero.

## v1.3.4 — Configurator images no longer zoom/overflow (Elementor img height:auto overridden); no pink Hello Elementor button states; interior photos shown whole; grade accordions scroll the opened grade into view; Media Gallery adds the model-page photos (gallery_media, Forester filter back); home range cards use matching 360 frames + smaller logos; Subaru Way logos smaller; calmer motion (no image hover zoom outside galleries, no count-up, no pulse, one short heading fade per page).

## v1.3.3 — 360 view: colour photo hidden once a frame shows (no double image), frames scaled to match the photos, soft image edges. Legacy hidden sections removed from the model and Media Gallery pages.

## v1.3.2 — 360 folders the web server cannot read are skipped (reported at /wp-json/subaru/v1/assets as "unreadable") instead of breaking the configurator; duplicate img attributes removed.

## v1.3.1 — Fix: v1.3.0 redeclared subaru_models() (fatal error); the pack data accessor is now subaru_asset_data().

## v1.3.0 — Image pack (wp-content/uploads/subaru-assets/) (Oct 2026)

The client asset pack (7 folders) lives on the server in `wp-content/uploads/subaru-assets/`, uploaded via cPanel.
It is not in the Media Library, the theme or this repo.

**Theme files**
- `inc/subaru-assets.php`: `subaru_asset_url()`, `subaru_asset_img()` (width/height, alt, lazy/eager, srcset), 360 frame discovery (`subaru_spin_index()`), Elementor output filter (adds width/height/loading/decoding/srcset to pack images; `.sub-lcp` = hero, eager + fetchpriority), admin health check `GET /wp-json/subaru/v1/assets` (`?flush=1` clears the 360 cache).
- `inc/subaru-models.php`: single data source (colours + swatch hex, logos, grades, interiors, galleries, hero/home images).
- `inc/subaru-asset-dims.php`: generated pixel sizes of the pack files.
- `inc/subaru-components.php`: `[subaru_configurator model="…"]`, `[subaru_gallery model="…" layout="feature|masonry" filter="yes"]`.
- `template-parts/configurator.php`, `template-parts/gallery.php`, `assets/js/models.js`, `assets/css/models.css` (loaded only where used).
- Resized copies are cached on demand in `wp-content/uploads/subaru-assets-cache/{640|1024|1600}/…` (≈2.5 s budget per request). Disable with `add_filter( 'subaru_assets_resize', '__return_false' )`.

**Switch-over:** component wrappers carry the global class `.sub-await-theme`, which Elementor hides until 1.3.0 is active. The sections they replace carry `.sub-legacy`, which 1.3.0 hides. Once 1.3.0 is live, the legacy sections can be deleted in Elementor.

**Nearest-match mappings (confirm with the client):**
- Crosstrek 2.0i-L uses the 2.5i-L EyeSight cut-out and interior.
- WRX HIGH / HIGH EyeSight interior uses the pack's GT ultrasuede photo.

**Placeholders (Elementor navigator title "TODO: client image"):**
- After-Sales: hero, Service & Maintenance, Courtesy Drop-Off.
- Forester: hero and gallery photos (none in the pack, so the current images are kept).

## v1.2.2 — Footer line + Home tech icons (Oct 2026)

- Removed the divider line above the Al Khoory Group logo in the footer.
- Live data: Home "Subaru Way" card icons swapped to redrawn transparent line icons (media 809 AWD, 810 BOXER, 811 EyeSight); the old dark-filled 315/320 are untouched elsewhere.

## v1.2.1 — Al Khoory Automobiles logo (Oct 2026)

- Client's AKA logo bundled as `assets/img/al-khoory-automobiles.png` (original colours) and `al-khoory-automobiles-white.png` (white text, emblem colours kept).
- Wide desktop (>1140px): logo sits at the right end of the top bar (white version). The main nav row has no free width for a 10:1 wordmark.
- Tablet (768–1140px, burger layout): logo moves into the main bar after the CTA, swapping white/original with the transparent/solid header state.
- Hidden on mobile. Customizer › "Header right logo" still overrides the original-colour version.

## v1.2.0 — "Subaru UAE Website Feedback" (Oct 2026)
Reverted: Our Range hero back to the original image; showroom edit redone hiding only Elite Cars + URBAN (About Us); range image moved to the Book a Test Drive hero.

Theme (needs upload): top-bar text "Official Subaru Distributor in Dubai & the Northern Emirates"; 50 Years badge moved left of the Subaru logo; Al Khoory Automobiles logo slot on the right (Customizer → Header right logo, or bundle assets/img/al-khoory-automobiles.png); "A member of Subaru" removed; Al Khoory Group logo centred below the footer; all forms email info@subaru-uae.com by default; built-in maths CAPTCHA on contact/offer/service/test-drive; all fields mandatory except comments/message; enquiry types reordered + Title Case (On-road and Hybrid removed); service models + Outback / WRX STI / Legacy, evening 4–6pm; test drive morning 9:30am–12pm, location Dubai showroom only, grade hidden for Forester/Crosstrek and WRX/BRZ Automatic/Manual only; nav "Courtesy Drop-Off Service".

Live page data: Home (Crosstrek/WRX carousel images, "Go Further. Explore More.", Subaru Way Forester image + 3 new points, range card outdoor images + specs 13.2 km/L, 13 km/L, 275 PS, 237 PS, WRX Symmetrical AWD, engineering image, Newsroom hidden); About (hero, intro text); Technology (hero, BOXER fit, card 2/4 images, Hybrid hidden); BOXER + AWD image fixes; Safety image fixes; Offers hero; After-Sales Courtesy Drop-Off section/card/anchor, warranty image, button removed; Contact (hero, Tel/Email/Get Directions per block, Parts Centre – Dubai, bold second lines, sales execs); Test Drive (PNG cards with shadows, What to expect); model pages (real per-colour images for Forester/Crosstrek, 360° wording removed, grade PNGs).
Tools used for image prep: client-assets/tools/.
