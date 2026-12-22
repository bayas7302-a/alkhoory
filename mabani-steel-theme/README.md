# Mabani Steel — WordPress child theme

Child theme of **Hello Elementor** that builds the full Mabani Steel site from the Figma file
*Mabani Steel → "Direction 1 — Final Copy v2"* and the approved website copy.

Upload file: `mabani-steel.zip` (in this folder).

## Install

1. Make sure **Hello Elementor** (the parent theme) is installed. It is already on the staging site.
2. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → choose `mabani-steel.zip` → **Install** → **Activate**.
3. On activation the theme sets up the site automatically:
   - creates all pages with the right hierarchy and templates (Home, About → Company Overview / Facilities, Capabilities → 5 pages, Technology & Quality → 3 pages, Projects, Sustainability, Careers, Contact → Request a Quote);
   - sets Home as the front page and pretty permalinks (`/%postname%/`) if none are set;
   - seeds the 13 handoff projects (with images imported to the Media Library) and 3 certificate records;
   - moves the untouched "Sample Page" to the trash.
   If anything is missing, use **Settings → Mabani Site → Run installer** again. It is safe to re-run; it does not duplicate content.
4. Go to **Settings → Mabani Site** and fill in:
   - recipient emails for quotes, enquiries and job applications;
   - the privacy policy URL;
   - LinkedIn, YouTube and Instagram URLs;
   - optional: reCAPTCHA v3 keys, upload size limit, hero video URL.
5. **Settings → Permalinks → Save** once (flushes rewrite rules on some hosts).

## What's included

| Area | Details |
|---|---|
| Pages | 17 code templates (`page-templates/`), copy verbatim from the approved document |
| Projects | `Projects` post type with Industry / Solution / Country taxonomies, managed in the admin. Portfolio has filters, search, 9-per-page pagination and `?industry=` links from the home page. Project cards are not clickable and individual project pages are switched off for now (any `/projects/...` URL redirects to the portfolio). To switch them back on later, set `publicly_queryable` to true in `inc/post-types.php` |
| Careers | `Vacancies` post type, department/location filters, role page with application form. Shows the "no current vacancies" message when there are none |
| Certificates | `Certificates` post type (badge, issuer, scope, validity, PDF) |
| Forms | Quote, Enquiry and Job Application forms built into the theme (Elementor Pro is not active on the site, so Elementor Forms are not available). AJAX submit, validation, file uploads (stored in a protected uploads folder), honeypot + timing check, optional reCAPTCHA v3. Every submission is emailed **and** saved under **Form Submissions** in the admin |
| Redirects | 301s from the old site URLs (about, erection_of_steel, career, downloads, old project URLs, etc.) |
| SEO | Page titles, meta descriptions, Open Graph image, favicon; private post types excluded from the sitemap |
| Motion | GSAP + ScrollTrigger + Lenis smooth scroll: split-text headline reveals, hero intro, image clip reveals, parallax, count-up stats, auto-advancing capability tabs, journey/timeline track drawing, magnetic buttons, custom cursor with "View/Explore" labels, page transitions, scroll progress bar, hide-on-scroll header, mega menus, full-screen mobile menu. All motion is switched off for visitors who set "reduce motion" |
| Performance | Self-hosted IBM Plex Sans, WebP images with JPG fallback, lazy loading, deferred scripts, no jQuery dependency |

The 17 pages are code templates, so their copy is edited in the theme files. To rebuild any page in Elementor instead, set **Page Attributes → Template** to *Default template* and edit it with Elementor; new pages you add work with Elementor as normal.

## English / Arabic

- Arabic pages live under `/ar/`; the EN | عربي switch is in the header (also `[mabani_language_switcher]`). Arabic pages are right-to-left in the Cairo typeface.
- Dashboard → **Translations** (works like Elementor Sheet Translator):
  - **Content & Export**: every page, project, the header, footer and form messages with its own Arabic progress; Translate / XLSX / CSV / SEO / Images per page; "Scan all pages" lists new texts; export as Excel (one sheet per page), ZIP of CSVs or a single CSV, optionally with SEO and Images sheets.
  - **Import**: upload the filled .xlsx / .zip / .csv; rows matched by English text; empty cells never delete.
  - **Edit Translations**: side-by-side editor per page, search, "only untranslated".
  - **SEO**: Arabic meta title and description per page.
  - **Images**: a different image for Arabic pages.
  - **Languages & Settings**: Arabic on/off, switcher on/off and labels, custom CSS for Arabic pages, reset.
- Built-in translations: `inc/lang/ar.php`. Form e-mails stay in English.

## Projects

- The 61 projects are copied exactly from www.mabanisteel.com/projects: full title, Location, Client, Product type and every gallery photo (photos in `assets/img/projects`, data in `inc/projects-data.php`).
- Updating the theme updates the existing project records once (the earlier 13 shortened projects are corrected in place, the others are added). Edits made afterwards in Projects are kept.
- To use other photos for a project, set a Featured image and/or the Gallery field (Media Library IDs) in the project editor.

## Project detail pages

Settings → Mabani Site → **Make projects clickable**. On: project cards link to each project's page. Off (default): cards are not links and project URLs redirect to the Projects page.

## Content still needed from Mabani

The pages follow the Figma "Direction 1 — Final Copy v2" frames, including their text. Nothing on the site shows placeholder or TODO notes. The items below still need confirming by Mabani:

- **Stats** — copy says 4,000+ projects; the old site said 3,000+. Confirm.
- **Company timeline** — milestones 02–05 show the Figma wording ("Milestone 02" etc.); real dates to be supplied.
- **Offices** — Dubai design office and India design office details (address, phone, email).
- **Technology** — confirm automatic blasting & painting is at the RAK campus only; supply machinery photos/video.
- **Facilities** — confirm which site each machine is installed at.
- **Sustainability** — check machinery-specific statements against the actual operating setup.
- **Projects** — for each project: confirmed scope of Mabani's work, short description, industry and solution type (agency-assigned tags need checking), year, gallery captions. Add the remaining projects from Mabani's records.
- **Certificates** — current certificate PDFs, issuer, scope and validity dates (upload under Certificates).
- **Privacy** — privacy policy page content and URL.
- **Forms** — confirm accepted file formats and upload size limits.
- **Social links** — LinkedIn, YouTube, Instagram URLs.

## Images

The live mabanisteel.com site was unavailable during the build (HTTP 503), so all imagery was exported from the Figma file. Replace with the original high-resolution photography when available: project images through the Media Library, page images in `assets/img/` (same file names, WebP + JPG).
