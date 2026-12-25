# Subaru UAE – SEO & tracking: test, deploy and follow-up notes (theme v1.5.5)

Status: built and tested off-site. **Not deployed to live.** Test on the demo first, then deploy to live only after approval.

## 1. Test on the demo (soharon.co.uk/subaru)

1. Upload `subaru-alkhoory-theme/subaru-alkhoory-theme.zip` (v1.5.5): Appearance → Themes → Upload → "Replace active with uploaded".
2. Leave **Subaru Settings → Tracking → Google Tag Manager ID empty** on the demo (test visits must not reach Subaru's reports).
3. Settings → Reading → tick **"Discourage search engines from indexing this site"** on the demo (it is currently indexable and competes with the live site). This replaces the earlier suggestion to redirect the demo, which would make it unusable for testing.
4. Checks (logged out, private window):
   - [ ] Cookie bar shows Accept and Decline, same size; Decline is remembered; footer "Cookie Settings" reopens it.
   - [ ] Old URLs redirect once (301) to the right page, e.g. `/subaru/forester_2019.html` → `/subaru/our-range/forester/`, `/subaru/test-drive/?gclid=test&utm_source=x` keeps the query string.
   - [ ] `/subaru/random-page/` still 404; real pages do not redirect.
   - [ ] `/subaru/author/admin/` returns 404; `/subaru/wp-sitemap.xml` has no users or tags.
   - [ ] No page description starts with "Home /".
   - [ ] Contact page, Media Gallery and map still look right (the demo's pages still use the older blocks; the theme renders them the same way).

## 2. Deploy to live (after approval)

1. **Back up the live theme folder first** (CloudPanel → File Manager → `wp-content/themes/subaru-alkhoory` → download/compress).
2. Upload v1.5.5 on live the same way. Do not copy the demo database. Do not touch `mu-plugins/site-hardening.php`, `mu-plugins/subaru-speed.php`, Customizer → Additional CSS or `htdocs/subaru-uae.com-old-2026-12-15`.
3. **Subaru Settings → Tracking → Google Tag Manager ID = `GTM-5WX7W85K`** → Save.
4. Corrected SEO descriptions are applied (8 pages; script `fix_desc.py` in the session scratchpad; values listed in section 5).
5. WP-Optimize → Cache → **Purge**.
6. Checks: page source (logged out) contains the consent-mode script with `GTM-5WX7W85K` and **no** request to googletagmanager.com until Accept; after Accept, GA4 Realtime for `G-JFVVFH6SPP` shows the visit (Subaru's access); one test enquiry pushes one `form_submit` (warn Subaru first – it emails info@subaru-uae.com) and appears under Enquiries; submit `https://subaru-uae.com/wp-sitemap.xml` in Google Search Console.

## 3. Old `.php` URLs (Nginx, not WordPress)

`/Contact.php`, `/test-drive/thanks.php`, `/suv-test-drive/thanks.php` are answered by Nginx with its own 404, so the theme cannot redirect them. If wanted, add to the CloudPanel vhost for subaru-uae.com, **above** the `location ~ \.php$` block, then reload Nginx:

```nginx
location ~* ^/contact[^/]*\.php$ { return 301 /contact-us/$is_args$args; }
location ~* ^/(landing2?|test-drive(-1)?|suv-test-drive[^/]*|ramadan-test-drive[^/]*)/.*\.php$ { return 301 /book-a-test-drive/$is_args$args; }
```

## 4. For whoever manages Tag Manager GTM-5WX7W85K

The site now loads the container **only after the visitor accepts cookies**, with Google Consent Mode v2 (all denied by default, then updated to granted on Accept). Visitors who decline are not tracked at all.

1. Change the two Google Ads conversions and the Facebook Lead that watch the old form's message (`.SubmitMessage__Title-sc-n9b9ya-2.hbRJpa`) to the custom event **`form_submit`** (pushed with `form_type`: contact, test-drive, service, brochure, offer). Newsletter sign-ups push **`newsletter_signup`**.
2. Check the two Ads conversions that fire on every page view; if they are meant to count leads, results are inflated.
3. Remove one of the two Facebook PageView tags.
4. Change the `/landing/` page rule to `/book-a-test-drive/`.
5. Phone-click triggers: the new site's numbers are formatted like `+971 4 314 6218`; trigger on `tel:` links instead of text.
6. Optional: in Admin → Container settings, turn on Consent Overview, so each tag's consent requirement is visible.

### 4a. Audit of the published container (read from gtm.js, 25 Dec 2026)

Working: GA4 `G-JFVVFH6SPP` (config + page_view), GA4 event `form_submit_main` on the site's `form_submit` dataLayer event, Facebook pixel `2296294077491376` PageView, Clarity `snhvgg8bvw`, Google Ads tag `AW-11508586220` + conversion linker. All of it loads only after the visitor clicks Accept.

Not working on the new site:
- **Lead conversions** (Ads `16560849016 / tLdqCN-BzfwaEPiA6tg9`, Ads `17197839439 / 7ATnCJzqlJ0bEM_oyIhA`, Facebook lead, GA4 `form_submit`) fire on an Element Visibility trigger for `.SubmitMessage__Title-sc-n9b9ya-2.hbRJpa`, the old site's thank-you text. That element does not exist now, so these never fire. Change the trigger to Custom Event `form_submit`. *Stopgap since theme v1.5.9: the new thank-you title carries those old classes, so these tags fire now. When the trigger is changed, tell the developer so the stopgap can be removed (otherwise a lead could count twice).*
- **Phone clicks** (`phone_click_04 3146218` / `…215`) match link text "04 3146218"; the site writes "+971 4 314 6218". Use Click URL contains `tel:` (or `3146218`).
- **Landing page view** matches `https://www.subaru-uae.com/landing/`; `/landing/` now redirects to `/book-a-test-drive/`.
- To check: Ads conversions `16560849016 / o8WcCL3qyfwaEPiA6tg9` and `17197839439 / 2M1lCI_Lh50bEM_oyIhA` fire on **every page view** (All Pages). If they are meant to be leads, they are over-counting.

### 4b. Google Site Kit (installed 25 Dec 2026, v1.194.0)

Used only to show Analytics and Search Console figures in the WordPress dashboard. Tag Manager already loads GA4 after consent, so Site Kit must **not** place any code:
- Analytics module: "Place Google Analytics code" **off** (Site Kit → Settings → Connected services → Analytics → Edit).
- Do not connect the Tag Manager module (or leave its snippet off).
- Site Kit → Settings → Admin settings → Consent Mode: leave **off**; the theme already sets Consent Mode v2.
Otherwise GA4 would count every visit twice and run before the visitor accepts cookies.

## 5. SEO descriptions (Elementor → Page Settings → SEO)

Saved descriptions are kept (not the brief's). Every claim was checked against the page text and, for models, the UAE brochure and 2026 spec sheet. Eight were corrected to remove what could not be confirmed:

| Page | Removed | New description |
|---|---|---|
| Our Range | "2026" | Discover the Subaru line-up in the UAE: Forester and Crosstrek SUVs, the WRX sports sedan and BRZ sports car. Find your Subaru at Al Khoory Automobiles. |
| Symmetrical AWD | wet roads, sand and gravel | Subaru's Symmetrical All-Wheel Drive continuously sends power to all four wheels for grip, balance and confident control. Learn how Subaru AWD works. |
| Vehicle Dynamics Control | grip/steering, slippery roads | Vehicle Dynamics Control monitors vehicle movement and helps keep your Subaru stable by adjusting engine output and braking, including through corners. |
| Suspension | city roads, highways, off-road trails, UAE | Subaru suspension systems are engineered to balance a comfortable ride with stability and precise handling. See how Subaru suspension works. |
| Book a Test Drive | "Dubai showroom", "will confirm" | Book a Subaru test drive: choose your Forester, Crosstrek, WRX or BRZ, pick a time that suits you, and our team will have it ready for you. |
| After-Sales | "in Dubai and Sharjah" | Genuine Subaru servicing, parts and warranty support from factory-trained technicians. Book your Subaru service online with Al Khoory Automobiles. |
| Awards | model list (BRZ not on the page) | Independent awards and recognition for the safety, engineering and capability that define every Subaru. |
| Media Gallery | "in the UAE" | Browse official Subaru photos and films of the Forester, Crosstrek, WRX and BRZ, from studio shots to adventures on the road. |

"Compare" does not appear in any title or description.

## 6. Questions for Subaru

1. Who manages Tag Manager `GTM-5WX7W85K` and the Google Ads accounts?
2. These codes were on the old site but are **not** in Tag Manager, and were **not** added to the new site. Are any still used? If so, they should be added inside Tag Manager (where they will also respect cookie consent):
   - Google Analytics `G-L5H5CE6B29` (old pages ourstory, ourbrand, why_subaru)
   - Google Ads `AW-11319044974`, conversion `AW-11319044974/e1P_CMyv5NoYEO7Wq5Uq` (old test-drive thank-you page)
   - Facebook pixel `371406449899398` (old /test-drive/, /suv-test-drive/)
   - Facebook pixel `767445593761171` (old /test-drive/, Contact.php)
3. Do any running ads point to `/landing/`, `/test-drive/` or `/suv-test-drive/`? (They now redirect to `/book-a-test-drive/`, keeping gclid/utm, but the ads should be updated.)
4. Please review and approve the draft Privacy Policy and Conditions of Use: WordPress drafts on subaru-uae.com (Pages → Drafts: "Privacy Policy" id 3, "Conditions of Use" id 1295), review copies in `legal-drafts/`. Yellow [TO CONFIRM] notes mark open points; [NEW – TO CONFIRM] marks text that was not in the old pages. After approval: remove the notes, publish both, then add redirects `/privacypolicy.html` → `/privacy-policy/` and `/conditionsofuse.html` → `/conditions-of-use/` (exact entries in `inc/legacy-redirects.php`). The footer "Conditions of Use" link already points to `/conditions-of-use/` (v1.5.5).
5. Do you approve the SEO titles and descriptions in section 5 and Elementor → Page Settings → SEO?
