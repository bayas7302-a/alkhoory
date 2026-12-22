// Build: CSS/JS bundles, WebP images, installable plugin zip.
//   cd soharon-lp-free-month && npm install && npm run build
// Output: assets/css/lp.css, assets/js/lp.js, assets/img/*.webp, dist/soharon-lp-free-month.zip
import { readFileSync, writeFileSync, readdirSync, existsSync, mkdirSync, statSync, rmSync } from 'node:fs';
import { join, extname, basename, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';
import * as esbuild from 'esbuild';
import sharp from 'sharp';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const p = (...a) => join(root, ...a);
const list = (dir, ext) => (existsSync(p(dir)) ? readdirSync(p(dir)).filter((f) => f.endsWith(ext)).sort() : []);

// ---- CSS: base + sections (sorted) ----
const css = [readFileSync(p('assets/css/base.css'), 'utf8')]
	// section files live one folder deeper than lp.css: url(../../x) → url(../x)
	.concat(list('assets/css/sections', '.css').map((f) => `/* ${f} */\n` + readFileSync(p('assets/css/sections', f), 'utf8').replace(/url\((['"]?)\.\.\/\.\.\//g, 'url($1../')))
	.join('\n');
const cssOut = await esbuild.transform(css, { loader: 'css', minify: true, target: ['chrome100', 'safari15', 'firefox100'] });
writeFileSync(p('assets/css/lp.css'), cssOut.code);

// ---- JS: src (sorted, 00-core first) ----
const js = list('assets/js/src', '.js').map((f) => `/* ${f} */\n` + readFileSync(p('assets/js/src', f), 'utf8')).join('\n;\n');
const jsOut = await esbuild.transform(js, { loader: 'js', minify: true, target: ['es2017'] });
// GSAP + ScrollTrigger go in front of the page script: one request instead of three.
const vendor = ['gsap.min.js', 'ScrollTrigger.min.js'].map((f) => readFileSync(p('assets/vendor', f), 'utf8').replace(/\/\/# sourceMappingURL=.*$/m, '').trim()).join('\n;\n');
writeFileSync(p('assets/js/lp.js'), vendor + '\n;\n' + jsOut.code);

// ---- images → WebP (keeps originals for the preview) ----
let converted = 0;
for (const f of readdirSync(p('assets/img'))) {
	const ext = extname(f).toLowerCase();
	if (!['.png', '.jpg', '.jpeg'].includes(ext)) continue;
	const src = p('assets/img', f);
	const out = p('assets/img', basename(f, extname(f)) + '.webp');
	if (existsSync(out) && statSync(out).mtimeMs >= statSync(src).mtimeMs) continue;
	const img = sharp(src);
	const meta = await img.metadata();
	// hero ribbon & large photos: cap at 2x of their largest display size
	// display-size caps (2x): bento 3D images show at ~430px, client logos are small
	const name = basename(f);
	const cap = /^manage-/.test(name) ? 1000 : /^(cases-client-|logo-)/.test(name) ? 480 : /^benefits-/.test(name) ? 1400 : 2400;
	const maxW = Math.min(meta.width, cap);
	// client logos show ~28px tall: 64px tall is enough for 2x screens
	const size = /^logo-/.test(name) ? { height: Math.min(meta.height, 64) } : { width: maxW };
	await img.resize({ ...size, withoutEnlargement: true }).webp({ quality: ext === '.png' && meta.hasAlpha ? 90 : 78, alphaQuality: 90, effort: 5 }).toFile(out);
	converted++;
}

// ---- zip (production files only) ----
mkdirSync(p('dist'), { recursive: true });
const zip = p('dist', 'soharon-lp-free-month.zip');
if (existsSync(zip)) rmSync(zip);
const stage = p('dist', 'stage');
rmSync(stage, { recursive: true, force: true });
const keep = (rel) => {
	if (/^(preview|tools|dist|node_modules)\//.test(rel)) return false;
	if (/^(package(-lock)?\.json|\.gitignore|DEV-CONVENTIONS\.md|BUILD-BRIEF\.md)$/.test(rel)) return false;
	if (/^assets\/js\/src\//.test(rel) || /^assets\/css\/(sections\/|base\.css)/.test(rel)) return false;
	if (/^assets\/img\/.+\.(png|jpe?g)$/i.test(rel) && existsSync(p(rel.replace(/\.(png|jpe?g)$/i, '.webp')))) return false;
	return true;
};
const files = [];
(function walk(dir) {
	for (const f of readdirSync(p(dir || '.'))) {
		const rel = dir ? dir + '/' + f : f;
		if (statSync(p(rel)).isDirectory()) walk(rel);
		else if (keep(rel)) files.push(rel);
	}
})('');
for (const rel of files) {
	const dest = join(stage, 'soharon-lp-free-month', rel);
	mkdirSync(dirname(dest), { recursive: true });
	writeFileSync(dest, readFileSync(p(rel)));
}
execFileSync('zip', ['-qr', zip, 'soharon-lp-free-month'], { cwd: stage });
rmSync(stage, { recursive: true, force: true });

const kb = (f) => (statSync(f).size / 1024).toFixed(1) + ' KB';
console.log(`lp.css ${kb(p('assets/css/lp.css'))}, lp.js ${kb(p('assets/js/lp.js'))}, webp converted ${converted}, zip ${kb(zip)} (${files.length} files)`);
