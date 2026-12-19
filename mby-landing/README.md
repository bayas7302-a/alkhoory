# MBY Scaffolding: single page (Figma → WordPress/Elementor)

Built from Figma `kWi8bkto4pMWooHOL7XEdH` (MBY, node 0:1). Content is supplemented from the MBY brochure (services, systems, contacts).
Live: https://soharon.co.uk/mby/ (static front page = page 7 "MBY Scaffolding", Elementor Canvas template).

## Files
- `src/*.html`: one file per section, in page order: hero, about, services, systems + sectors, process, projects, safety, CTA + footer.
  `{{A}}/file` is the asset placeholder.
- `src/mby.css`, `src/mby.js`: all styles (prefixed `mby-`) and interactions in vanilla JS:
  - scroll reveals, count-ups, sticky nav with scrollspy
  - service rows, meters, process steps
  - draggable projects carousel, magnetic buttons
  - `prefers-reduced-motion` is respected
- `assets/`: Figma exports (photos, icons, logo).
- `wp-media.json`: WordPress Media Library IDs and URLs of the WebP versions of the photos.

## Build
```bash
python3 build.py         # index.html, local preview
python3 build.py --wp    # dist/elementor_data.json
```
In the `--wp` build:
- photos come from the Media Library
- SVG icons are inlined as data URIs
- every CSS rule is prefixed with `:root` so it outranks Hello/Elementor defaults (e.g. `.elementor img{height:auto}`)

## Deploy
The Elementor MCP exposes no HTML widget, so the page is stored directly as `_elementor_data`: one full-width container holding an HTML widget per section. It is written through the REST API:
```bash
python3 -c "import json;print(json.dumps({'meta':{'_elementor_data':open('dist/elementor_data.json').read()}}))" > /tmp/put.json
curl -u 'admin:<application password>' -X POST https://soharon.co.uk/mby/wp-json/wp/v2/pages/7 \
  -H 'Content-Type: application/json' --data-binary @/tmp/put.json
```
Then clear the Elementor cache (Elementor → Tools → Regenerate CSS).

## Site identity
- Site title: "MBY Scaffolding Contracting L.L.C"; tagline: "Support you can trust, heights you can reach."
- Site icon: `assets/site-icon-512.png` (media ID 38), made by `node site-icon.js` (navy tile, Archivo Black Italic "MBY", hazard band).
  WordPress uses it for the browser tab, bookmarks, the Apple touch icon and the Windows tile.

## Enquiry form (Contact Form 7)
- Plugin: Contact Form 7, form ID 40 "MBY Enquiry". Its template, mail and messages are in `wp/cf7-form.json`.
  - Mail goes to `admin@soharon.co.uk` while the site is a demo; change the recipient to `info@mbyuae.com` / `sales@mbyuae.com` at go-live.
- To update the form through the REST API, add `"context":"save"` to the JSON, otherwise CF7 does not persist it:
  `POST /wp-json/contact-form-7/v1/contact-forms/40`.
- On the page, an Elementor Shortcode widget (`.mby-cf7-src`) renders `[contact-form-7 id="40"]`, and `mby.js` moves the form into `#mbyFormSlot` in the "Request a free quote" card (`#quote`).
- `index.html` (local preview) shows a static copy of the form between `<!--FALLBACK-->` markers.
  The `--wp` build removes that copy.
- Links with `data-svc` (the service rows' arrow buttons) preselect the service in the form.
