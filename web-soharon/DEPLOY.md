# web.soharon.com – deploy

One Node.js app serves the pages and the lead form. Lead emails go **only** to info@soharon.com and jameer7302@gmail.com (fixed in `server/lead.js`).

## Build (on a computer with Node 20+)

```bash
npm install
npm run package          # builds dist/ and writes web-soharon-upload.zip
node scripts/check-keywords.mjs   # every Ad Group keyword present, one H1, no pre-selected options
```

GTM: put `VITE_GTM_ID=GTM-XXXXXXX` in `.env.local` before building. Without it the snippet is left out.

## cPanel (first time)

1. **Domains** → Create a new domain `web.soharon.com`, document root `web.soharon.com` (leave "share document root" off).
2. **SSL/TLS Status** → Run AutoSSL for web.soharon.com.
3. **Email Accounts** → create `noreply@soharon.com` (used to send the lead emails).
4. **File Manager** → in your home folder create `web-soharon-app`, upload `web-soharon-upload.zip` into it, **Extract**.
5. **Setup Node.js App** → Create application:
   - Node.js version: 20 or newer · Application mode: **Production**
   - Application root: `web-soharon-app`
   - Application URL: `web.soharon.com`
   - Application startup file: `server/start.cjs`
   - Environment variables: the ones in `.env.example` (SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS)
   - Create → **Run NPM Install** → **Restart**
6. Open https://web.soharon.com/ → it redirects to /web-design-company-dubai/.

## Update

Build a new zip, upload it into `web-soharon-app` and extract (choose overwrite), then **Restart** in Setup Node.js App.
Only run NPM Install again if `package.json` changed.

## Portfolio screenshots

Put homepage screenshots in `public/portfolio/<domain>.webp` (1600×1012, top of the homepage) before building.
Cards without a file show a placeholder. Site data: `src/data/portfolio.json` (entries with `"verified": false` need their descriptions checked).

## Before going live

- Send one test lead yourself and check both inboxes (and spam).
- GTM: review the tags/triggers for `web_form_lead`, `web_form_start`, `whatsapp_click`, `phone_click`, `portfolio_visit`, `portfolio_filter`, then publish.
