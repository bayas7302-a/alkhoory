// cPanel "Application startup file": server/start.cjs
// Passenger loads the startup file with require(); this CommonJS wrapper then loads the ES-module app.
import('./index.js').catch((e) => { console.error(e); process.exit(1) })
