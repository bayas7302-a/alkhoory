# Lobo Tailors website (soharon.co.uk/lobo)

Five pages built in Elementor (free) on the Hello Elementor theme, laid out after the Oppein UAE site structure and re-themed to the Lobo brand.

| Page | URL | WP id |
|---|---|---|
| Home (front page) | /lobo/ | 79 |
| About Us | /lobo/about-us/ | 80 |
| Services | /lobo/services/ | 81 |
| Showroom | /lobo/showroom/ | 82 |
| Contact Us | /lobo/contact-us/ | 83 |

**Brand** (from the Figma file): navy `#1F2430`, maroon `#61353C`, Cinzel for headings, Be Vietnam Pro for body text. Logos are media ids 90 (white), 91 (navy, also the site icon) and 92 (maroon).
**Copy** comes from the Lobo Tailors company profile. **Images** are the profile's own photos and 30 client logos cut from it, plus licensed Freepik/Magnific stock. `media.json` maps each slot to its media id.

## How it is built
- `build.py` generates each page as native Elementor containers and widgets (heading, text editor, image, button), so text and images can be edited in the Elementor panel. It then pushes the pages over the WP REST API and clears Elementor's cache.
- `assets/lobo.css` and `assets/lobo.js` hold all design and motion. They are injected into every page through the first HTML widget ("lb-assets"). Header and footer are HTML widgets too, because Elementor's Theme Builder needs Pro.
- Motion: hero slider with Ken Burns zoom and progress dots, a rotating 1978 seal, drifting chevron patterns (taken from the profile's triangles), floating diagonal shapes, diagonal image-reveal wipes with a slow continuous zoom, two-way client-logo marquees, an outline text marquee, a workshop film strip, counters, a self-stitching process line, parallax and hover states. All of it is disabled for users who ask for reduced motion.
- Showroom: a store locator modelled on the Kress Kleen "Where to buy" page (Emirate / Area / Type filters, Apply, list and Google map). Locations are JSON at the top of the HTML widget on the Showroom page (`LOCATIONS` in `build.py`).
- Brand colours (Navy, Maroon, Text, Cream, Blush) and fonts (Cinzel headings, Be Vietnam Pro text) are also set in the Elementor kit (Site Settings → Global Colors / Global Fonts), so they appear in the editor's colour and font pickers.
- Forms: Elementor Forms needs Pro, so Submit opens the visitor's email app with a pre-filled message to info@lobotailor.ae.

```
LOBO_WP_APP_PASSWORD='<application password>' python3 build.py            # all pages
LOBO_WP_APP_PASSWORD='<application password>' python3 build.py services   # one page
```
Re-running `build.py` overwrites edits made in the Elementor editor on those pages.
