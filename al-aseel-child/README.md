# Al Aseel Child (WordPress theme)

Child theme of **Hello Elementor** for Al Aseel Services, built from the Figma file *Al Aseel* (Home v2, Desktop 1440 and Mobile 390).

- **Global header and footer, edited in Elementor.** This works with free Elementor; Elementor Pro's Theme Builder is not needed.
- **Animations and effects** for every Elementor widget and container.
- **Free-inspection request form** (`[aa_inspection_form]`) that works without Elementor Pro.
- **Brand colours and fonts** are set up in Elementor Site Settings: Orange `#FF5E13`, Navy `#013148`, Deep navy `#00212F`, Ink `#0B1B24`, with Barlow Condensed and Barlow.

## Install

1. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → choose `dist/al-aseel-child.zip` → **Install Now**.
   WordPress installs the parent theme, *Hello Elementor*, automatically if it is missing. If it doesn't, install Hello Elementor first.
2. **Activate** Al Aseel Child. Elementor must be active.
3. Open any admin page once. The theme then sets itself up:
   - copies the logo into the Media Library and sets it as the site logo
   - creates **Main Menu** (Home, About Us, Bird Control ▾, Pest Control ▾, Gallery, Blog, Contact Us) and assigns it to *Primary menu (header)*
   - fills **Elementor → Site Settings** with the brand colours, fonts, buttons, 1200 px content width and *Elementor Full Width* as the default page layout
   - builds **Global Header** and **Global Footer** in Elementor and makes them active

   Nothing that already exists is overwritten.

## Edit the header and footer

**Appearance → Header & Footer** → **Edit with Elementor**. Changes apply to every page as soon as you click **Update**.

- The header is a normal Elementor layout: utility bar (email / WhatsApp / phone / address), logo, **Al Aseel Nav Menu** widget, phone, *Free Inspection* button, and a round call icon on tablet and mobile.
- **Menu items:** Appearance → Menus → *Main Menu*. The nav widget has style controls for typography, colours, active underline, dropdown and the mobile button/panel. Its *Mobile panel* section sets the panel logo, button and phone.
- The footer has a brand column, three link columns and contact details. On mobile, *Quick links* and *Best services* are hidden and the lists run inline, as in the design. It also holds the fixed **Call now / WhatsApp** bar shown on phones.
- `[aa_year]` in any text prints the current year (used in the copyright line).
- **New from design** creates a fresh copy of the original design. The current part is kept and can be selected again.
- **Settings on the same screen:**
  - *Default header style*: transparent over the page hero, or a solid bar
  - sticky header on/off
  - hide the header while scrolling down

### Transparent header

The header sits on top of the page's first section only when the page:

- is built with Elementor,
- uses the **Elementor Full Width** template, and
- has *Header style* set to *Transparent* or *Site default*.

The first section automatically gets extra top padding equal to the header height, so its content clears the header. Everything else gets the solid dark bar. Each page has a **Header style** box in the sidebar to override this.

## Animations and effects

### Entrance animations
Any element → **Advanced → Motion Effects → Entrance Animation → "Al Aseel" group**:
Soft Fade Up / Down / From Left / From Right, Soft Zoom In, Blur In, Mask Reveal Up, Mask Reveal From Left, Flip Up.

### Hover animations
Buttons, images and icons → **Style → Hover Animation**: *Al Aseel: Lift*, *Orange Glow*, *Shine*, *Soft Pulse*.

### "Al Aseel Effects" panel
Any widget or container → **Advanced → Al Aseel Effects**:

| Setting | What it does |
|---|---|
| Hover effect | Lift with shadow (cards), Zoom image inside, Light sweep, Orange border, 3D tilt that follows the cursor |
| Reveal children one by one *(containers)* | Items fade up in sequence when the container scrolls into view; the delay between items is adjustable |
| Scroll parallax | Moves the element slower or faster than the page; speed from −50 to 50 |
| Gentle floating loop | Slow up-and-down float, good for badges such as "14+ Years" |
| Count up numbers *(widgets)* | Numbers in the text (e.g. `14+`, `2,500`) count up from 0 when visible |

### CSS classes
Add these in Advanced → CSS Classes:
- `aa-reveal`, `aa-reveal-left`, `aa-reveal-right`, `aa-reveal-zoom`: simple scroll reveals
- `aa-btn--shine` on a Button widget: light sweep on hover

### Site-wide
- sticky header that shrinks and drops the utility bar
- thin orange scroll-progress line on long pages
- back-to-top button
- animated dropdowns and an off-canvas mobile menu with accordion submenus (keyboard and screen-reader friendly)

Every effect is switched off for visitors who set *reduce motion* in their system.

## Blog, articles and 404 (theme templates)

These list WordPress posts, so they are theme templates (Elementor Pro's Theme Builder would be needed to design them in Elementor):

- `home.php`: the Blog page (Settings → Reading → Posts page). It shows category chips, search, a featured latest post, a 3-column grid, pagination and a CTA band. `archive.php` (category pages) and `search.php` reuse it.
- `single.php`: the article page. It has a dark hero with category and reading time, a featured image, and an automatic "In this article" list built from the H2 headings. The sidebar holds a sticky inspection card, bird-control service links and related articles. There are share buttons (WhatsApp, Facebook, LinkedIn, copy link) and a CTA band.
- `404.php`: the "page has flown away" page.

To add an orange tip box in an article, give a paragraph the CSS class `aa-tip` (Block → Advanced → Additional CSS class).

## Inspection request form

Put `[aa_inspection_form]` in any Elementor text or paragraph element. The Home page's Contact section already has it.

- It has fields for name, phone/WhatsApp, service, location and message, plus spam protection.
- Each request is emailed to the admin email, or to the address set in **Settings → General → Inspection requests**.
- Each request is also saved under **Enquiries** in the admin, so nothing is lost if an email fails to arrive.
- Visitors can choose **or send it on WhatsApp** instead. That opens WhatsApp with the message already filled in.
- In the Elementor editor the form shows as `[aa_inspection_form]`; it renders on the live page.

## Home page

The Home page (page ID 55, set as the front page) is built with Elementor's newer editor elements.
Brand colours and fonts are **global variables** (`aa-orange`, `aa-navy`, `aa-font-display` …) and shared styles are **global classes** (`aa-section`, `aa-wrap`, `aa-h2`, `aa-btn`, `aa-btn-orange`, `aa-card` …). Change one in the editor and every element using it updates.
Entrance animations are Elementor **Interactions**: select an element, then open its **Interactions** panel.

Two-colour headings: add the global class `aa-accent-span` to a heading and wrap words in `<span>…</span>`; those words turn orange.

## Files

```
style.css, functions.php
header.php / footer.php          print the global parts
inc/class-site-parts.php         header/footer post type, admin screen, rendering
inc/class-seeder.php             first-run setup (logo, menu, kit, parts)
inc/class-effects.php            animations + "Al Aseel Effects" controls
inc/class-elementor.php          widget category + widget registration
inc/class-inspection-form.php    [aa_inspection_form] shortcode, Enquiries admin
inc/widgets/class-nav-menu-widget.php
template-parts/fallback-*.php    coded header/footer, used if Elementor is off
data/header.json, footer.json    Elementor layouts built from Figma
tools/build-seeds.py             regenerates data/*.json (not shipped in the zip)
tools/page-builders/             scripts that built the Elementor pages and blog posts (not shipped)
assets/css/theme.css, assets/js/theme.js, assets/img/logo.png
```

Rebuild the zip after changes:

```bash
python3 tools/build-seeds.py && ./tools/package.sh
```
