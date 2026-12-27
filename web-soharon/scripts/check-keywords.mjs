// Checks every Ad Group keyword appears in the built page text (brief §7). Run after `npm run build`.
import { readFileSync, readdirSync, existsSync } from 'node:fs'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'
import { build } from 'esbuild'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
const cfgDir = join(root, 'src/pages/config')
let fail = 0
for (const f of readdirSync(cfgDir).filter((f) => f.endsWith('.ts') && f !== 'types.ts')) {
  const out = await build({ entryPoints: [join(cfgDir, f)], bundle: true, write: false, format: 'esm', platform: 'node' })
  const cfg = (await import('data:text/javascript;base64,' + Buffer.from(out.outputFiles[0].text).toString('base64'))).default
  const file = join(root, 'dist', cfg.slug, 'index.html')
  if (!existsSync(file)) { console.log(`✗ ${cfg.slug}: not built`); fail++; continue }
  const html = readFileSync(file, 'utf8')
  const text = html.replace(/<script[\s\S]*?<\/script>/g, ' ').replace(/<style[\s\S]*?<\/style>/g, ' ').replace(/<[^>]+>/g, ' ')
    .replace(/&amp;/g, '&').replace(/&#x27;|&#39;/g, "'").replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').toLowerCase()
  console.log(`/${cfg.slug}/`)
  for (const k of cfg.keywords) {
    // Google's phrase/broad match ignores small filler words, so "web design agency in Dubai" counts (brief §4 table)
    const re = new RegExp('\\b' + k.toLowerCase().split(/\s+/).join('(?:\\s+(?:in|for|the|a))?\\s+') + '\\b', 'g')
    const n = (text.match(re) || []).length
    console.log(`  ${n ? '✓' : '✗'} ${k}  (${n}×)`)
    if (!n) fail++
  }
  const h1 = (html.match(/<h1[\s>]/g) || []).length
  console.log(`  ${h1 === 1 ? '✓' : '✗'} one <h1> (${h1})`)
  if (h1 !== 1) fail++
  const checked = (html.match(/<input[^>]*type="radio"[^>]*checked/g) || []).length
  console.log(`  ${checked ? '✗' : '✓'} no pre-selected options (${checked})`)
  if (checked) fail++
}
process.exit(fail ? 1 : 0)
