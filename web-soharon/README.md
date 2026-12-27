# web.soharon.com

Landing pages rendered to static HTML with React at build time (no React on the client), plus one Node/Express app for the pages and `/api/lead`.

- `src/pages/config/*.ts` – one file per landing page (copy, SEO, keywords). Add a file → a new page at `/<slug>/`.
- `src/sections/*.tsx` – page sections (same markup, styles and animations as the soharon.com landing-page plugin).
- `src/client/*.js` – browser scripts (GSAP + ScrollTrigger bundled in front).
- `server/` – Express: serves `dist/`, `POST /api/lead` (validation, honeypot, rate limit, email, MySQL), `POST /api/t` (analytics), `/admin` + `/api/admin/*` (leads, portfolio, stats).

```bash
npm install
npm run build && npm start       # http://localhost:3000
node scripts/check-keywords.mjs
npm run package                  # web-soharon-upload.zip for cPanel – see DEPLOY.md
```
