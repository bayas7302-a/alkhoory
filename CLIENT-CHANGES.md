# FIERRO – Client change list

Source: `Desktop  Changes/` and `Mobile Changes/` screenshots. Site: soharon.co.uk/dev-101 (classic Elementor + WooCommerce).
Status as of 2026-10-05. ✅ done & verified · ⏳ waiting on something · ⚠️ blocked / needs decision · ⏭️ skipped by client

Backups of every page/template touched: `site-backups/2026-10-05-before-changes/`.

## Header
- ✅ Wishlist and cart badges are the same size (desktop 18px, mobile 14px) and use the same font, so both show "0".
- ✅ Mobile: badges moved up and right, away from the icons.
- ✅ Dirham sign aligned with the text, in the top bar and site-wide on prices.
- ✅ Mobile phone number is now +971 52 779 4759 (WhatsApp link updated too).
- ✅ Mobile menu shows "SEASONAL SALE" and scrolls to the Seasonal Sale section (`/#sale`). Desktop bar still says "SALE" because the longer label wrapped the desktop menu.
- ✅ Mini-cart heading "Your Cart (N)" uses the real cart count. It used to add up the desktop + mobile carts and show 2 for 1 item.

- ✅ Removed the white strip under the welcome bar (caused by the header fix block taking space).

## Home page
- ⏳ Desktop hero banner: new design is in the client's Google Drive. Need the file.
- ✅ Mobile hero video no longer cropped (shown full width at its 720×470 ratio).
- ✅ "Timeless Bands / Jewelry Sets" banner hover zoom works (same effect as the other banners, desktop and mobile).
- ✅ Best Sellers hover photos load the full-size image instead of 300×300 (no more blur).
- ✅ Mobile features block (Gift Wrap / Payments / Quality / Chat) centered.
- ✅ Mobile Instagram images fill their slides, so the gaps match the outer gap.

## Footer
- ✅ "Seasonal Sale" links (desktop + mobile) go to the Seasonal Sale section. Also fixed "Seasonal Sales" typo and the missing My Account link.
- ✅ Mobile newsletter message sits 10px under SUBSCRIBE (the hidden CF7 spinner was adding ~30px) and is centered.
- ✅ Mobile: removed the double divider and extra gap above "Payment Methods".

## Category / listing pages
- ⏳ Bags, Hats & Watches banner: category pages use the **category thumbnail** (works for Necklaces, Earrings, Bracelets, Gift Sets, Jewelry Sets). Bags, Hats & Watches **has no thumbnail**, so it falls back to the generic Collection banner. Upload the Drive banner to Products → Categories → Bags, Hats & Watches → Thumbnail.
- ✅ Collection page tab rows use the same gap as the home page.

## Product page
- ✅ Clicking/tapping any gallery image (including the first) opens the image popup styled like fierrojewelry.com: white rounded card on a dimmed page, X top-right, ‹ › arrows, swipe, Esc to close.
- ✅ Accordion renamed "Returns & Exchange" and filled with the text from `Returns & Exchanges.docx`.

## Cart page
- ✅ "You are AED X away from Free Shipping" centered, and the amount now uses the AED 150 threshold. The theme's cart code still has 200 hard-coded; a script corrects the number shown.
- ✅ "You'll love these" now uses the same carousel and tabs as the home page.

## Wishlist
- ⏳ New banner from Google Drive. Need the file.
- ✅ More space between the subtitle and the table header (mobile).
- ✅ Dirham sign aligned with the price (site-wide fix).

## My Account (mobile)
- ✅ Fields, buttons and "Forgot Password" centered at every phone width.
- ✅ SIGN UP button keeps the same font size after pressing it (was 14px, now 18px like LOGIN).

## Contact Us (mobile)
- ✅ Gap between SUBMIT and the success message equals the gap above SUBMIT (17px).
- ✅ Tighter line height in the success message.

## Shipping & Payments (mobile)
- ✅ "Contact Customer Support…" paragraph is the same size as the others (12px).

## Checkout (desktop + mobile)
- ✅ Coupon `FTS10` = 10% off.
- ✅ VAT 5% added at checkout (UAE addresses), shown as a "VAT 5%" row. Prices are entered excluding VAT.
- ✅ UAE shipping: AED 25 flat rate (no VAT on shipping), free when the subtotal before VAT is AED 150 or more (flat rate hidden then).
  Verified: 100 → 100 + 25 + 5 VAT = 130; 200 → free shipping + 10 VAT = 210; 200 with FTS10 → 189.
- ✅ State / County: empty row hidden for countries without states (e.g. South Korea).
- ⚠️ "Remove Cash on Delivery, only Tabby": **Tabby is not installed as a payment method.** COD is the only active one, so turning it off would leave checkout with no way to pay. Install and configure the Tabby WooCommerce plugin (needs Tabby merchant keys), then disable COD.
- ⏭️ FedEx real-time rates: skipped for now. Note: the "rest of world" shipping zone has **no methods**, so overseas customers currently can't check out.
- ⏭️ Place Order via WhatsApp + Mamo: skipped for now.

## Not in the client list, but noticed
- The desktop menu wraps onto two lines below ~1900px wide (1280–1600 laptops). This was already the case before these changes.
- The Dirham symbol image is hot-linked from upload.wikimedia.org. If Wikimedia is slow or blocked, prices show "AED" alt text. Better to host it in the Media Library (theme code change).
- The cart's free-shipping threshold (200) should also be changed in the child theme PHP so the script workaround can be removed.

## Client answers (Oct 2026)
1. Banners are in Google Drive folder "2026 FIERRO SITE". Category banners go on the category thumbnail.
2. Returns & Exchange text: `Returns & Exchanges.docx` → `content/returns-exchange.html`.
3. VAT is added at checkout.
4. FedEx: skipped for now.
5. WhatsApp order flow: skipped for now.
6. WhatsApp API: skipped.
7. Free shipping threshold AED 150 is measured before VAT.

## Round 3 – client remarks of 2026-10-23 (zip: desktop + mobile)
Backups taken before these changes: `site-backups/2026-10-23-before-changes/` (Elementor data of header, footer, product, archive, loop, home, cart, checkout, account, contact).

### Done & verified
- ✅ Desktop top bar: currency selector now 18px, same as "Free Delivery".
- ✅ Mobile header: currency selector centred between the menu icon and the logo (±3px at 360/390/430px).
- ✅ Mobile header: wishlist/cart count circles overlap the icons' top-right corner like the client's example.
- ✅ Images & videos: right-click / long-press save and dragging blocked site-wide; videos have download, picture-in-picture and casting turned off. (Determined users can still screenshot or use developer tools – no website can fully prevent that.)
- ✅ "SAVE 30%" corner badge text crisper (thin rotated text was rendering soft).
- ✅ Footer: "Stockist" removed from Support (desktop + mobile); it linked to a non-existent page.
- ✅ Home (desktop): the 3 banners line up with the Best Sellers cards (a hidden script widget was taking a slot + 30px gap).
- ✅ Product page: main images load full size (were 600px shown at 683px+); thumbnails use 300px.
- ✅ Product page (mobile): tap the image to zoom in place, drag to look around, tap again to zoom out – no fullscreen popup. Desktop popup unchanged.
- ✅ Category pages: product model (hover) photos load full size instead of 300×300.
- ✅ Collection page (desktop + mobile): category links filter the products in place (no page change), like the home page; Prev/Next page buttons work the same way.
- ✅ VAT removed: prices are VAT-inclusive (WooCommerce tax calculation turned off). No VAT line in cart or checkout.
- ✅ Checkout: "Shipment" → "Shipping"; "(Price inclusive of all taxes)" under the total (desktop + mobile).
- ✅ Checkout (desktop): Your Order box starts level with the first billing field.
- ✅ Cart (desktop): 80px between the slider dots and "Lets Socialize" (same as the product page).
- ✅ Cart (mobile): QUANTITY heading removed; discounted items show old (crossed-out) and new price.
- ✅ Floating cart: "Shipping will be calculated at checkout" (word "Taxes" removed).
- ✅ Contact form (mobile): typed text starts close to the field edge like the example.

### Needs files / answers
- ⏳ Home banners look soft: the mobile banner files are only 680×160 px and the desktop ones 528×360 px. Phones need ~3× and laptops ~2× the displayed size. Please supply: mobile banners at least 1360×320 px (ideally 2040×480), desktop banners at least 1056×720 px.
- ℹ️ Apple Pay / Google Pay / Link buttons on checkout: normal – this is Stripe's "express checkout". They can be turned off in WooCommerce → Settings → Payments → Stripe → Express checkouts, or limited to product/cart pages.
- ℹ️ Laptop widths (below ~1720px): the Best Sellers cards run to the screen edge while banner rows keep a 40px margin. Not changed (not in the remarks); can align if wanted.

## Round 4 – client remarks of 2026-10-27
Backups before these changes: `site-backups/2026-10-27-before-changes/` (header, footer, cart, checkout, returns page).

- ✅ Checkout (desktop): "— OR —" now sits between PLACE ORDER and the Apple Pay / Google Pay / Link buttons. Mobile unchanged (buttons → OR → billing).
- ✅ Mobile header: currency selector vertically centred with the menu icon and logo (was 4.6px high).
- ✅ Mobile header: count circles smaller (12px) and sitting on the icons' top-right corner so they no longer cover the icons.
- ✅ Cart (desktop): PRICE column widened to 200px (quantity moved left) so old + new price fit inside it at 1024–1920px.
- ✅ New pages: Privacy & Cookie Policy (`/privacy-cookie-policy/`) and Terms & Conditions (`/terms-conditions/`), same design as the other info pages, linked from the footer (desktop + mobile). Text source: `content/legal_pages.py`.
  - Should be reviewed by the client / a legal adviser before launch (company legal name, trade licence details if they want them shown).
  - Pages use the Returns & Exchange banner; swap in a dedicated banner if available.

## Round 5 – client remarks of 2026-10-28
Backups before these changes: `site-backups/2026-10-28-before-changes/` (cart, checkout, privacy, terms).

- ✅ Cart (mobile): the remove (×) is centred vertically in each product row.
- ✅ Cart (mobile): discounted items show the old (crossed-out) price and the new price side by side on one line, like the example (checked at 360/390/430px).
- ✅ Checkout (mobile): "— OR —" and the Google Pay / Apple Pay / Link buttons moved to the bottom, after PLACE ORDER, in the same order as desktop (OR first, then the buttons).
- ✅ Privacy & Cookie Policy (desktop): title on one line, centred between the two lines (mobile was already one line).

### Shipping / FedEx
- Client: FedEx rates for international customers only; UAE customers pay a fixed AED 25.
- ⏳ The zip sent with this message held only the 3 layout screenshots, with no FedEx rates or account details. Still needed: FedEx account number + API keys (entered directly in the plugin, not sent by chat), ship-from address, box sizes/weights, services and countries.
- ❓ "Fixed AED 25" for UAE: the site currently gives free shipping from AED 150 (and the top bar, Terms and Shipping pages say so). Keep free over 150, or always charge AED 25?

## Round 6 – 2026-12-21 (laptop screen widths)
Backups before these changes: `site-backups/2026-12-21-before-changes/` (header 425, home 34).

- ✅ Header (desktop): menu stays on one line on laptop screens. The gap between links shrinks with the screen width (12px at 1280px, back to the full 66px from about 1900px), so CONTACT US no longer drops to a second line or touches the WhatsApp number. Checked 1280–1904px.
- ✅ Home – Best Sellers: same 40px side margins as the banner rows, so the first and last cards line up with the banners instead of running to the screen edge (checked 1024–1904px; phones unchanged).
- ✅ Header (desktop): phone number and FIND STOCKIST sit on one line next to the menu on laptop screens (were stacked in two rows below ~1600px). Between 1025 and 1599px they use 16px text and 24px icons (14px / 20px below 1300px); full size from 1600px.
- ℹ️ At exactly 1024px (tablet landscape) the desktop menu still wraps to two lines; it was like that before and isn't part of this fix.

## Round 7 – 2026-12-21 shipping by emirate + WhatsApp orders
New plugin `fierro-shipping-whatsapp/` (zip: `fierro-shipping-whatsapp.zip`). How to edit everything: `fierro-shipping-whatsapp/readme.txt`.

- ✅ Checkout "State" is now **Emirate**: Dubai, Sharjah, Ajman, Abu Dhabi & Al Ain, Umm Al Quwain, Ras Al Khaimah, Fujairah, Remote areas.
- ✅ Shipping zones (WooCommerce → Settings → Shipping):
  - "UAE – Same day (Dubai, Sharjah, Ajman)": Flat rate "Same Day Delivery" AED 25.
  - "UAE – Next day (other emirates & remote areas)": Flat rate "Next Day Delivery" AED 35.
  - Both still have Free shipping from AED 150 (as before). Delete it in each zone if no longer wanted.
  - "Locations not covered…": "International – fee confirmed on WhatsApp".
- ✅ Checkout shows the price with the method title underneath (e.g. "AED 25.00 / Same Day Delivery").
- ✅ Remote areas → second dropdown (Khor Fakkan, Kalba, Dibba, Masfout, Masafi, Other outlying location), required; shown in the order address.
- ✅ Outside the UAE: only "Order via WhatsApp"; button "Send order on WhatsApp". The order is saved as "Awaiting shipping fee", the New order email goes out, and WhatsApp opens with products, address and contact details. Tested with a UK address (test order #3089, deleted afterwards).
- ✅ Order screen: "International shipping fee" box. Enter the fee → Update → total recalculated; option to email the payment link (status "Payment link sent").
- Rates tested through the store: every emirate gives the right rate (25 / 35), and orders ≥ AED 150 get free shipping.
- ✅ Plugin 1.0.1 installed by client. The Remote area list now shows only for "Remote areas" (the theme forces every form row visible, so a stronger rule was added on the checkout page, widget f1e2cp0). It uses the same dropdown style as Country/Emirate. Checked at 390px and 1366px.
- Plugin source is at 1.0.2 (the same hide rule inside the plugin). Uploading it is optional; the live site already has the fix.
- Client decision: keep free UAE delivery from AED 150.
- ✅ Plugin 1.1.0 installed: WooCommerce → Settings → Shipping → Shipping settings → "Free UAE delivery from" (AED) sets free shipping in every UAE zone. Empty = off. `[fierro_free_shipping_amount]` shows it in the visitor's currency (used in the top bar). The cart "away from Free Shipping" message reads it too.
  Tested: set to 200 → AED 183 cart pays 25 (Dubai) / 35 (Abu Dhabi), and the zone Free shipping minimum updates to 200. Back to 150 → free. Top bar: "Above 150" (AED) / "$40.84" (USD).
- ⚠️ After the 1.1.0 upload both UAE zones were missing (deleted). Recreated: zone 3 "UAE – Same day" (DU, SH, AJ; 25) and zone 4 "UAE – Next day" (AZ, UQ, RK, FU, REM; 35), each with Free shipping from 150.
- ✅ Checkout card form (Stripe): custom appearance passed to the Stripe plugin (`wc_stripe_upe_params.appearance`, set in checkout widget f1e2cp0). Taller fields with a darker 1px outline like the site's inputs (square on desktop, 9px corners on phones), Jost 16/14px, and no inner box inside "Payment options". Stripe is blocked in the test browser, so the look inside the card frame needs checking on a real device.
- ✅ Checkout outside the UAE: the "Order via WhatsApp" box is hidden (it's the only option, and the button already says "Send order on WhatsApp"). Shipping label shortened to "Via WhatsApp" (zone "Locations not covered…", editable there).
- ✅ Cart: below the free-delivery amount, shipping shows "Calculated at checkout" instead of "Free" while the emirate isn't known yet (cart script f1e2fs0).

### Pay-for-order page (payment link for international orders) — 2026-12-21
- Restyled `checkout/order-pay/...` (CSS/JS appended to checkout page 12, widget f1e2cp0, scoped to `body.woocommerce-order-pay`):
  narrow centred box like the checkout's Your Order box, light Jost table with prices right-aligned, "via International Shipping" as small grey subtext,
  "Payment method: Order via WhatsApp" row hidden, mauve WooCommerce payment box / "Payment methods" label removed,
  "— OR —" + Apple Pay / Google Pay / Link moved below the PAY FOR ORDER button. Mobile: rounded 9px box, 14px text.
- Snapshot after the change: site-backups/2026-12-21-before-changes/12-checkout-after-orderpay.json

### Checkout fixes — 2026-12-21 (later)
- Long "There are no shipping options available…" text → short grey "Select your emirate" (UAE, no emirate) / "Not available for this address". Live via JS in checkout widget f1e2cp0; plugin 1.1.1 does the same server-side (cart + checkout).
- "Use a new payment method": removed the 40px list indent; list hidden when the customer has no saved cards.
- Tabby: not installed (no Tabby plugin; Stripe 11.3 has no Tabby method). Needs the Tabby WooCommerce plugin + merchant keys.

### More fixes — 2026-12-21 (evening)
- Login popup (1327, shortcode widget 9bfb96e custom CSS): Remember Me left / "Forgot Your Password?" right, Jost 300 16px (12px mobile), black checkbox, link #540000 underlined.
- Single product template 443: Tabby box (62a2561) and "MORE PAYMENT OPTIONS" button (086ab50) hidden on all devices (Advanced → Responsive; switch back on when Tabby is installed).
- Cart (11, f1e2fs0 script): a new/incognito visitor saw "TO BE CONFIRMED" (no emirate known). Now "Free" once the free-delivery amount is reached, otherwise "Calculated at checkout".
- WooCommerce notices (error / added to cart / info) site-wide: icon no longer overlaps the text (header 425, widget c82e0b2 custom CSS, `fierro-notice-fix`).
- Backups: site-backups/2026-12-21-before-changes/1327-login-popup.json, 443-single-product.json, 425-header-before-notice-fix.json

### GCC shipping rates — 2026-12-22
- New shipping zones (WooCommerce → Settings → Shipping), Flat rate "Standard Delivery", no tax, no free shipping:
  Kuwait (zone 5) AED 40 · Bahrain (6) AED 40 · Qatar (7) AED 55 · Oman – Muscat (8, OM:MCT) AED 50 · Oman – Salalah & other areas (9, OM) AED 55.
  Verified with Store API carts: KW 40, BH 40, QA 55, OM Muscat 50, Salalah 55, other Oman 55; SA → Via WhatsApp; UAE unchanged.
- Plugin 1.2.0 (needs upload): Oman "Area" dropdown (Muscat / Salalah / Other areas); GCC countries pay at checkout (card, Apple/Google Pay) — only countries with no zone rate use the WhatsApp order flow; short "Select your area" message.
- Cart script (page 11): "Free Shipping" message hidden when the customer's country is known and isn't UAE (needs 1.2.0).

### Currency dropdown — 2026-12-22
- FIERRO Multi Currency 1.0.4 (needs upload): the switcher's open list was the browser's native <select> popup (no padding/font control on Windows). Replaced with a custom dropdown (<details>, works without JS): white panel, 4px radius, soft shadow, Jost 300, 9–10px × 16–18px item padding, current currency bold on light grey, hover grey; closes on outside click / Esc.
- Header 425 widget 274869d custom CSS: 18px size kept for the new dropdown.

### Oman fix + live checks — 2026-12-22
- Both plugins uploaded by the user and verified live: Shipping 1.2.0 (GCC pays by card, SA/GB → WhatsApp, Oman Area dropdown) and Multi Currency 1.0.4 (styled dropdown, closes on outside click).
- Oman rates corrected: Salalah is AED 50 like Muscat. Zone 8 renamed "Oman – Muscat & Salalah" (OM:MCT + OM:SLL, AED 50); zone 9 "Oman – other areas" (AED 55).
- Rate not refreshing when the Area changed: WooCommerce skips the refresh while Oman's required Postcode is empty. Checkout widget f1e2cp0 now triggers a refresh on Emirate/Area change (`fierro-state-refresh`); plugin 1.2.1 does the same and renames the option to "Other areas (outside Muscat & Salalah)".
- Checkout verified in browser: Muscat 50, Salalah 50, Other 55, Kuwait 40, UK → WhatsApp, Dubai 25.

### Free delivery by region + header text by IP — 2026-12-22
- UAE free delivery from AED 200 (setting "Free UAE delivery from" = 200; UAE zones synced).
- GCC (Kuwait, Bahrain, Qatar, Oman zones 5–9): "Free shipping" method added, min AED 400. Other countries: no free delivery.
  Verified with Store API carts: 165 → paid everywhere; 220 → UAE free, GCC paid; 440 → UAE + GCC free; UK → WhatsApp.
- Header 425: heading 83073db is now `<span class="fierro-fs-where"> in UAE</span>`.
- Plugin 1.3.0 (needs upload): new "Free GCC delivery from" setting (default 400); [fierro_free_shipping_amount] prints UAE + GCC amounts and a small script shows the one for the visitor's IP country ("Above 400 in Kuwait"), cached 12h in the browser, works with page caching; REST /wp-json/fierro/v1/geo; new visitors start the cart in their IP country (WooCommerce's free geolocation lookup — the "Geolocate" setting needs a MaxMind key, so it stays on "Shop country"); free_shipping only in UAE/GCC zones.
- Cart script (page 11): free-delivery message uses the GCC amount for GCC customers, hidden for other countries.
- Note: static "AED 150" text on legal/shipping pages still needs updating to 200 / 400.
- 1.3.0 uploaded and verified: settings UAE 200 / GCC 400; /wp-json/fierro/v1/geo works (test machine = US, no-store); header by country (faked lookup): AE/US/SA → "Above 200 in UAE", KW → "400 in Kuwait", OM → "400 in Oman", QA with QAR → "QAR 396.46 in Qatar".
- 1.3.1: header no longer trusts a 12-hour browser cache — it asks the site on every page load (server caches per IP), so a VPN / network change shows on the next page.

### Terms & Conditions delivery text — 2026-12-22
- Page 3083, widget 7bbf130: "free above AED 150 / flat AED 25" → UAE free above AED 200, otherwise AED 25 (Dubai, Sharjah, Ajman, same day) / AED 35 (other emirates & remote areas, next day); new GCC line (free above AED 400; KW 40, BH 40, QA 55, Oman 50 Muscat & Salalah / 55 other areas, paid at checkout); International line now says the fee is confirmed on WhatsApp. Backup: site-backups/2026-12-21-before-changes/3083-terms.json
- Shipping & Payments page (278) has no amounts in its text — unchanged.

### Popups scrolled the page to the bottom — 2026-12-25
- Cause: when a popup opens, Elementor's keyboard navigation moves focus onto the popup's close button; on shorter screens (reproduced at 958×470) the browser then smooth-scrolls the whole page to the end.
- Fix (header 425, site-wide script widget f1e2gl0): focus inside popups uses preventScroll, and the page position is held for ~1 s while any popup opens. Keyboard focus still goes into the popup.
- Verified live at 958×470, 1366×768 and iPhone 13: auto sign-up popup → page stays at the top; login popup opened at scroll 1200 → stays at 1200.
- Backup: site-backups/2026-12-21-before-changes/425-header-before-popup-fix.json
