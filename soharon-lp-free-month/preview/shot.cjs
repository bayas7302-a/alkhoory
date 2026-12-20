/*
 * Screenshot helper for the preview server.
 *   node preview/shot.cjs <selector|full> <out.png> [width=1440] [--settle=ms] [--reduced] [--scroll]
 * Example: node preview/shot.cjs ".s-pricing" /tmp/pricing.png 1440
 * Server: (cd plugin root) PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8090 preview/router.php
 * Prints console errors and page errors so they can be fixed.
 */
const { chromium } = require('playwright');
(async () => {
	const [sel = 'full', out = '/tmp/shot.png', width = '1440', ...rest] = process.argv.slice(2);
	const opt = Object.fromEntries(rest.map((a) => { const [k, v] = a.replace(/^--/, '').split('='); return [k, v === undefined ? true : v]; }));
	const url = opt.url || 'http://127.0.0.1:8090/';
	const browser = await chromium.launch();
	const page = await browser.newPage({ viewport: { width: +width, height: 900 }, deviceScaleFactor: +(opt.dpr || 1), reducedMotion: opt.reduced ? 'reduce' : 'no-preference' });
	page.on('console', (m) => { if (m.type() === 'error' || m.type() === 'warning') console.log('[console.' + m.type() + ']', m.text()); });
	page.on('pageerror', (e) => console.log('[pageerror]', e.message));
	page.on('requestfailed', (r) => console.log('[requestfailed]', r.url()));
	await page.goto(url, { waitUntil: 'networkidle' });
	// scroll through the page so scroll/IO reveals fire, then come back
	if (opt.scroll !== 'false') {
		await page.evaluate(async () => {
			const h = document.body.scrollHeight;
			for (let y = 0; y < h; y += 400) { window.scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); }
			await new Promise((r) => setTimeout(r, 1500));
			window.scrollTo(0, 0);
		});
	}
	if (sel !== 'full') {
		await page.locator(sel).first().scrollIntoViewIfNeeded();
	}
	await page.waitForTimeout(+(opt.settle || 2500));
	if (sel === 'full') await page.screenshot({ path: out, fullPage: true });
	else await page.locator(sel).first().screenshot({ path: out });
	console.log('saved', out);
	await browser.close();
})();
