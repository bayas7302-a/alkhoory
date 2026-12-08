#!/usr/bin/env python3
"""Build the WordPress page content from the static site.

Output: wordpress/page-content.html — one Custom HTML block holding the
markup, CSS (scoped under #nb so theme/Elementor kit styles can't win) and JS.
Images point at the Media Library; icons and the logo are inlined as data URIs;
the enquiry form is the Contact Form 7 form (shortcode).

Usage: python3 wordpress/build.py [cf7-form-id]
"""
import base64, re, sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
UPLOADS = 'https://soharon.co.uk/nabeel/wp-content/uploads/2026/12/nabeel-'
CF7_ID = sys.argv[1] if len(sys.argv) > 1 else '59'
BODY_CLASSES = ('.is-ready', '.menu-open', '.lightbox-open')

html = (ROOT / 'index.html').read_text()
css = (ROOT / 'css/style.css').read_text()
js = (ROOT / 'js/main.js').read_text()


def data_uri(rel):
    return 'data:image/svg+xml;base64,' + base64.b64encode((ROOT / rel).read_bytes()).decode()


# ---- markup -------------------------------------------------------------
body = html[html.index('<body>') + len('<body>'):html.index('<script')]
body = re.sub(r'<!--(?!\s*/?wp:).*?-->', '', body, flags=re.S)  # drop dev comments
body = re.sub(r'src="assets/img/([\w-]+\.webp)"', lambda m: f'src="{UPLOADS}{m.group(1)}"', body)
body = body.replace('src="assets/i-diamonds-gold.png"', f'src="{UPLOADS}i-diamonds-gold.png"')
body = re.sub(r'src="(assets/(?:icons/)?[\w-]+\.svg)"', lambda m: f'src="{data_uri(m.group(1))}"', body)

form_html = f'''<div class="form reveal" style="--d:.1s">
          <h3 class="form__title">SEND AN ENQUIRY</h3>
          [contact-form-7 id="{CF7_ID}" html_class="form__cf7"]
          <div class="form__success" role="status" aria-live="polite">
            <svg viewBox="0 0 26 26" width="56" height="56" fill="none"><path class="check-gem" d="M6.5 3.25H19.5L23.8333 9.75L13 22.75L2.16667 9.75L6.5 3.25Z" stroke="#C1AD60" stroke-width="1" stroke-linejoin="round"/><path class="check-mark" d="M8.5 10.5l3 3 6-6" stroke="#C7D890" stroke-width="1.4"/></svg>
            <h4>THANK YOU.</h4>
            <p>Your enquiry has been received. Our team will get back to you within one business day.</p>
          </div>
        </div>'''
body, n = re.subn(r'<form class="form.*?</form>', form_html, body, flags=re.S)
assert n == 1, 'contact form not found'
body = re.sub(r'\n\s*\n', '\n', body).strip()

# ---- CSS: scope every rule under #nb ------------------------------------
def scope_selector(sel):
    sel = sel.strip()
    if not sel or sel.startswith(('html', 'body', ':root', '#nb')):  # already scoped / global
        return sel
    for bc in BODY_CLASSES:
        if sel.startswith(bc):  # body state class → keep it on <body>
            head, _, rest = sel.partition(' ')
            return f'body{head} #nb {rest}' if rest else f'body{head} #nb'
    return f'#nb {sel}'


def split_top(selector_list):
    """Split a selector list on commas that are not inside (...)."""
    parts, depth, cur = [], 0, ''
    for ch in selector_list:
        depth += ch == '('
        depth -= ch == ')'
        if ch == ',' and depth == 0:
            parts.append(cur); cur = ''
        else:
            cur += ch
    return parts + [cur]


def scope_css(text):
    text = re.sub(r'/\*.*?\*/', '', text, flags=re.S)
    res, stack, buf = [], [], ''
    for ch in text:
        if ch == '{':
            head = buf.strip()
            if head.startswith('@'):
                stack.append('kf' if 'keyframes' in head else 'at')
                res.append(head + ' {')
            elif stack and stack[-1] == 'kf':
                stack.append('rule')
                res.append(head + ' {')
            else:
                stack.append('rule')
                res.append(', '.join(scope_selector(s) for s in split_top(head)) + ' {')
            buf = ''
        elif ch == '}':
            if stack and stack[-1] == 'rule':
                res.append(buf.strip() + ' }\n')
            else:
                res.append('}\n')
            stack and stack.pop()
            buf = ''
        else:
            buf += ch
    return ''.join(res)


wp_css = '''
/* WordPress / Contact Form 7 integration */
html { margin-top: 0 !important; }
body { margin: 0 !important; padding: 0 !important; }
#nb { font-family: var(--font); color: var(--c-cream); font-size: 16px; font-weight: 400; line-height: normal; letter-spacing: normal; text-align: left; }
/* neutralise the theme's element defaults (Hello reset) — :where() keeps these weaker than the design's own class rules */
#nb :where(h1, h2, h3, h4, h5, h6) { font-family: inherit; color: inherit; font-weight: 700; line-height: normal; margin: 0; }
#nb :where(a, a:hover, a:active, a:focus, a:visited) { color: inherit; text-decoration: none; background-color: transparent; }
#nb :where(figcaption) { color: inherit; font-size: inherit; font-style: normal; font-weight: inherit; line-height: inherit; }
#nb :where(strong, b) { font-weight: 700; }
#nb :where(label) { display: revert; line-height: inherit; vertical-align: baseline; }
#nb :where(button, [type=button], [type=submit]) { border-radius: 0; white-space: normal; text-align: inherit; }
#nb :where(button:hover, button:focus, [type=submit]:hover, [type=submit]:focus) { background-color: transparent; color: inherit; }
.form__cf7 { display: flex; flex-direction: column; gap: 20px; }
.form__cf7 > p, .form__cf7 .field p, .form__row > p { display: contents; }
.form__cf7 br { display: none; }
.field > .wpcf7-form-control-wrap { display: block; position: relative; font-size: 15px; letter-spacing: normal; color: var(--c-cream); }
.field .wpcf7-not-valid { border-color: #d27b6a; }
.wpcf7-not-valid-tip { display: block; margin-top: 6px; font-size: 12px; font-weight: 400; color: #d27b6a; }
.field--select::after { bottom: auto; top: 46px; }
.form__cf7 .btn { width: 100%; text-align: center; border: 0; border-radius: 0; cursor: pointer; font-family: var(--font); appearance: none; -webkit-appearance: none;
  transition: background-color .5s var(--ease), color .5s var(--ease); }
.form__cf7 .btn--gold:hover { background: var(--c-cream); color: var(--c-ink); }
.form__cf7 .wpcf7-spinner { position: absolute; margin: 0; right: 14px; bottom: 14px; background-color: var(--c-gold); }
.form__cf7 .wpcf7-response-output { margin: 0 !important; padding: 12px 16px !important; border: 1px solid var(--c-gold-line) !important; font-size: 13px; line-height: 20px; color: var(--c-sage); }
.form__cf7.sent .wpcf7-response-output { display: none; }
.form__cf7 .screen-reader-response { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
.form__cf7 > .wpcf7-submit, .form__cf7 > p:last-of-type { position: relative; }
'''

scoped = scope_css(css + wp_css)

# ---- JS: Contact Form 7 instead of the demo form handler ----------------
a = js.index("  /* ---------- \"Enquire now\" pre-selects the service ---------- */")
b = js.rindex('})();')
js = js[:a] + '''  /* ---------- Enquiry form (Contact Form 7) ---------- */
  const formWrap = $('.form');
  $$('[data-service]').forEach(a => a.addEventListener('click', () => {
    const sel = formWrap && $('select[name="your-service"]', formWrap);
    if (sel) sel.value = a.dataset.service;
  }));
  if (formWrap) {
    document.addEventListener('wpcf7mailsent', (e) => {
      if (formWrap.contains(e.target)) formWrap.classList.add('is-sent');
    });
  }
''' + js[b:]

fonts = ('<link rel="preconnect" href="https://fonts.googleapis.com">'
         '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
         '<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">')

page = f'''<!-- wp:html -->
{fonts}
<style id="nb-styles">
{scoped}
</style>
<div id="nb">
{body}
</div>
<script id="nb-script">
{js}
</script>
<!-- /wp:html -->'''

out = ROOT / 'wordpress/page-content.html'
out.write_text(page)
print(f'wrote {out} ({len(page):,} bytes)')
