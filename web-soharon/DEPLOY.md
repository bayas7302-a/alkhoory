# web.soharon.com – deploy

One Node.js app serves the pages and the lead form. Lead emails go **only** to info@soharon.com and jameer7302@gmail.com (fixed in `server/lead.js`).

## Build (on a computer with Node 20+)

```bash
npm install
npm run package          # builds dist/ and writes web-soharon-upload.zip
node scripts/check-keywords.mjs   # every Ad Group keyword present, one H1, no pre-selected options
```

GTM and Microsoft Clarity are added at serve time from the `GTM_ID` / `CLARITY_ID` variables in cPanel (no rebuild needed).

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
   - Environment variables: the ones in `.env.example` (mail, database, admin login, JWT_SECRET)
   - Create → **Run NPM Install** → **Restart**
6. Open https://web.soharon.com/ → it redirects to /web-design-company-dubai/.
7. Open https://web.soharon.com/admin and log in with ADMIN_USER / ADMIN_PASS. On first start the app creates its tables and loads the portfolio by itself.

## Update

Build a new zip, upload it into `web-soharon-app` and extract (choose overwrite), then **Restart** in Setup Node.js App.
Only run NPM Install again if `package.json` changed.

## Admin (/admin)

- **Overview:** visits, visitors, leads, conversion rate, time on page, scroll, sources (Google Ads / search / social / direct), clicks, devices.
- **Leads:** every enquiry, with status, notes, WhatsApp/call/email buttons and CSV export.
- **Visitors:** the last 100 visits and what each one did.
- **Portfolio:** add, edit, hide, feature and reorder websites and upload screenshots. Changes show on the page straight away.
  Screenshots are stored in `web-soharon-app/uploads/`, which a new zip never overwrites.

`src/data/portfolio.json` is only the starting list loaded into an empty database.

## Before going live

- Send one test lead yourself and check both inboxes (and spam).
- GTM: review the tags/triggers for `web_form_lead`, `web_form_start`, `whatsapp_click`, `phone_click`, `portfolio_visit`, `portfolio_filter`, then publish.
