// Build: static pages + one CSS + one JS (GSAP in front), ready for the Node app to serve.
//   npm run build   → dist/   (dist/<slug>/index.html, dist/thank-you/index.html, dist/assets/*)
import { readFileSync, writeFileSync, readdirSync, mkdirSync, rmSync, cpSync, existsSync } from 'node:fs'
import { join, dirname } from 'node:path'
import { fileURLToPath, pathToFileURL } from 'node:url'
import { createHash } from 'node:crypto'
import * as esbuild from 'esbuild'
import { build as viteBuild, loadEnv } from 'vite'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
const p = (...a) => join(root, ...a)
const list = (dir, ext) => readdirSync(p(dir)).filter((f) => f.endsWith(ext)).sort()
const hash = (s) => createHash('sha1').update(s).digest('hex').slice(0, 10)
const env = loadEnv('production', root, '')
const GTM = (env.VITE_GTM_ID || '').trim()

rmSync(p('dist'), { recursive: true, force: true })
mkdirSync(p('dist/assets'), { recursive: true })

// ---- CSS: base + sections (sorted) + site extras ----
const css = [readFileSync(p('src/styles/base.css'), 'utf8')]
  .concat(list('src/styles/sections', '.css').map((f) => `/* ${f} */\n` + readFileSync(p('src/styles/sections', f), 'utf8')))
  .concat(readFileSync(p('src/styles/site.css'), 'utf8'))
  .join('\n')
const cssOut = (await esbuild.transform(css, { loader: 'css', minify: true, target: ['chrome100', 'safari15', 'firefox100'] })).code
const cssName = `/assets/site.${hash(cssOut)}.css`
writeFileSync(p('dist' + cssName), cssOut)

// ---- JS: GSAP + ScrollTrigger, then the page scripts (sorted, 00-core first) ----
const js = list('src/client', '.js').map((f) => `/* ${f} */\n` + readFileSync(p('src/client', f), 'utf8')).join('\n;\n')
const jsMin = (await esbuild.transform(js, { loader: 'js', minify: true, target: ['es2017'] })).code
const vendor = ['gsap.min.js', 'ScrollTrigger.min.js'].map((f) => readFileSync(p('node_modules/gsap/dist', f), 'utf8').replace(/\/\/# sourceMappingURL=.*$/m, '').trim()).join('\n;\n')
const jsOut = vendor + '\n;\n' + jsMin
const jsName = `/assets/site.${hash(jsOut)}.js`
writeFileSync(p('dist' + jsName), jsOut)

// ---- static files ----
cpSync(p('public'), p('dist'), { recursive: true })
mkdirSync(p('dist/vendor'), { recursive: true })
writeFileSync(p('dist/vendor/Flip.min.js'), readFileSync(p('node_modules/gsap/dist/Flip.min.js'), 'utf8').replace(/\/\/# sourceMappingURL=.*$/m, ''))

// ---- pages: React → HTML at build time ----
await viteBuild({ configFile: p('vite.config.ts'), logLevel: 'warn', build: { ssr: 'src/render.tsx', outDir: '.ssr', emptyOutDir: true, copyPublicDir: false } })
const { render, partials } = await import(pathToFileURL(p('.ssr/render.js')).href + '?t=' + Date.now())
const pages = render({ css: cssName, js: jsName, gtm: GTM })
for (const pg of pages) {
  mkdirSync(p('dist' + pg.path), { recursive: true })
  writeFileSync(p('dist' + pg.path, 'index.html'), pg.html)
}
mkdirSync(p('dist/_partials'), { recursive: true })
writeFileSync(p('dist/_partials/portfolio.json'), JSON.stringify(partials()))
rmSync(p('.ssr'), { recursive: true, force: true })

const kb = (s) => (Buffer.byteLength(s) / 1024).toFixed(1) + ' KB'
const { gzipSync } = await import('node:zlib')
console.log(`CSS ${kb(cssOut)} (gz ${kb(gzipSync(cssOut))}) · JS ${kb(jsOut)} (gz ${kb(gzipSync(jsOut))})`)
for (const pg of pages) console.log(`  ${pg.path}  ${kb(pg.html)} (gz ${kb(gzipSync(pg.html))})`)
if (!GTM) console.log('  GTM: no VITE_GTM_ID set, snippet left out')
if (!existsSync(p('dist/favicon.svg'))) console.warn('  warning: public/favicon.svg missing')
