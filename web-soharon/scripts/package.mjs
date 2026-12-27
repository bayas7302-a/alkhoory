// Makes web-soharon-upload.zip for cPanel: dist/ + server/ + a slim package.json (server deps only).
import { readFileSync, writeFileSync, mkdirSync, rmSync, cpSync } from 'node:fs'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'
import { execFileSync } from 'node:child_process'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
// `--stage-only`: leave the files in .package/web-soharon-app (used by the GitHub deploy) instead of zipping them
const stageOnly = process.argv.includes('--stage-only')
const stage = join(root, '.package', 'web-soharon-app')
rmSync(join(root, '.package'), { recursive: true, force: true })
mkdirSync(stage, { recursive: true })
for (const d of ['dist', 'server']) cpSync(join(root, d), join(stage, d), { recursive: true })
cpSync(join(root, '.env.example'), join(stage, '.env.example'))
cpSync(join(root, 'DEPLOY.md'), join(stage, 'DEPLOY.md'))
const pkg = JSON.parse(readFileSync(join(root, 'package.json'), 'utf8'))
writeFileSync(join(stage, 'package.json'), JSON.stringify({
  name: pkg.name, version: pkg.version, private: true, type: 'module',
  main: 'server/index.js', scripts: { start: 'node server/index.js' },
  engines: { node: '>=18' }, dependencies: pkg.dependencies,
}, null, 2) + '\n')
if (stageOnly) { console.log('→ .package/web-soharon-app'); process.exit(0) }
const zip = join(root, 'web-soharon-upload.zip')
rmSync(zip, { force: true })
execFileSync('zip', ['-qr9', zip, '.', '-x', '.DS_Store'], { cwd: stage })
rmSync(join(root, '.package'), { recursive: true, force: true })
console.log('→ web-soharon-upload.zip  (extract inside web-soharon-app/)')
