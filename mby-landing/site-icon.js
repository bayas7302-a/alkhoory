const { chromium } = require('playwright');
(async () => { const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1024, height: 1024 } });
  await p.setContent(`<html><head><link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@1,900&display=swap" rel="stylesheet"></head>
  <body style="margin:0;background:transparent"><div style="width:1024px;height:1024px;border-radius:220px;overflow:hidden;background:#0b2a4a;position:relative;display:grid;place-items:center">
  <span style="font:italic 900 360px/1 Archivo;color:#f5c518;letter-spacing:-12px;transform:translate(-8px,-36px)">MBY</span>
  <i style="position:absolute;left:0;right:0;bottom:0;height:110px;background:repeating-linear-gradient(-45deg,#f5c518 0 46px,#0b2a4a 46px 92px)"></i></div></body></html>`, { waitUntil: 'networkidle' });
  await p.evaluate(() => document.fonts.ready);
  await p.screenshot({ path: 'icon1024.png', omitBackground: true }); await b.close(); })();
