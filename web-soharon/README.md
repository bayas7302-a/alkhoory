# web.soharon.com

React (Vite + TypeScript + React Router). Builds to static files hosted on cPanel.

## Develop
```
npm install
npm run dev
```

## Deploy to cPanel
1. `npm run package` → creates `web-soharon-upload.zip` (contents of `dist/`, including `.htaccess`).
2. cPanel → Domains: make sure the subdomain `web.soharon.com` exists and note its document root (e.g. `public_html/web` or `web.soharon.com`).
3. cPanel → File Manager → open that document root → Upload the zip → Extract → delete the zip.
4. The `.htaccess` sends every page path to `index.html`, so direct links and refreshes work.

## Structure
- `src/components/Layout.tsx` – header, footer, page outlet
- `src/pages/` – one file per page; add a `<Route>` in `src/App.tsx`
- `public/` – files copied as-is (`.htaccess`, favicon, images)
