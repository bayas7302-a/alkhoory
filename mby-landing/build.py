"""Assemble the MBY single page.
python3 build.py         -> index.html (local preview, assets/ relative)
python3 build.py --wp    -> dist/elementor_data.json for WordPress (photos from the
                            Media Library via wp-media.json, SVG icons inlined as data URIs)
"""
import sys, os, re, json, base64

WP = '--wp' in sys.argv
SECTIONS = ['01-hero', '03-about', '04-services', '05-systems', '07-process', '08-projects', '09-safety', '10-cta-footer']
MEDIA = json.load(open('wp-media.json')) if WP else {}


def asset(m):
    name = m.group(1)
    if not WP:
        return 'assets/' + name
    if name.endswith('.svg'):
        return 'data:image/svg+xml;base64,' + base64.b64encode(open('assets/' + name, 'rb').read()).decode()
    return MEDIA[os.path.splitext(name)[0]]['url']


r = lambda p: re.sub(r'\{\{A\}\}/([A-Za-z0-9._-]+)', asset, open(os.path.join('src', p)).read())
CF7 = '[contact-form-7 id="40" title="MBY Enquiry"]'  # form template: wp/cf7-form.json


def html(name):
    h = r(name)
    if WP:  # the live form comes from Contact Form 7; drop the static preview form
        h = re.sub(r'<!--FALLBACK-->.*?<!--/FALLBACK-->\n?', '', h, flags=re.S)
    return h
css, js = r('mby.css'), r('mby.js')


def scope(css, pre=':root '):
    """Prefix every style rule (outside @keyframes) so it outranks Elementor/theme
    rules such as `.elementor img{height:auto;border-radius:0}`."""
    css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)
    out, i, depth = [], 0, []
    while i < len(css):
        j = css.find('{', i); k = css.find('}', i)
        if j == -1 or (k != -1 and k < j):
            if k == -1: out.append(css[i:]); break
            out.append(css[i:k + 1]); i = k + 1
            if depth: depth.pop()
            continue
        sel = css[i:j]; head = sel.strip()
        if head.startswith('@'):
            depth.append('kf' if head.startswith('@keyframes') else 'at'); out.append(sel + '{')
        elif 'kf' in depth:
            depth.append('r'); out.append(sel + '{')
        else:
            keep = lambda p: re.match(r'(html|body)(?![\w-])', p) or p.startswith((':root', '::'))
            parts = [p if keep(p) else pre + p for p in (x.strip() for x in re.split(r',(?![^()]*\))', head))]
            depth.append('r'); out.append(sel[:len(sel) - len(sel.lstrip())] + ','.join(parts) + '{')
        i = j + 1
    return ''.join(out)


FONTS = ('<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
         '<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,700;0,800;0,900;1,900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">')
parts = {s: html(s + '.html') for s in SECTIONS}

if not WP:
    html = ('<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            '<title>MBY Scaffolding Contracting L.L.C – Dubai scaffolding contractor</title>' + FONTS + '<style>' + css + '</style></head><body>'
            + ''.join(parts.values()) + '<script>' + js + '</script></body></html>')
    open('index.html', 'w').write(html)
    print('index.html', len(html))
else:
    # One full-width Elementor container holding one HTML widget per section.
    widgets = [('head', FONTS + '<style>' + scope(css) + '</style>')] + list(parts.items()) + [('script', '<script>' + js + '</script>')]
    eid = lambda i: 'mby%04x' % i
    data = [{
        'id': eid(0), 'elType': 'container', 'isInner': False,
        'settings': {'content_width': 'full', 'flex_direction': 'column', 'flex_gap': {'size': 0, 'unit': 'px', 'column': '0', 'row': '0'},
                     'padding': {'unit': 'px', 'top': '0', 'right': '0', 'bottom': '0', 'left': '0', 'isLinked': True},
                     'css_classes': 'mby-root', '_title': 'MBY page'},
        'elements': [{'id': eid(i + 1), 'elType': 'widget', 'widgetType': 'html', 'isInner': False,
                      'settings': {'html': h, '_title': k}, 'elements': []} for i, (k, h) in enumerate(widgets)],
    }]
    # Contact Form 7 rendered by a shortcode widget; mby.js moves the form into #mbyFormSlot
    data[0]['elements'].insert(-1, {'id': 'mbycf7f', 'elType': 'widget', 'widgetType': 'shortcode', 'isInner': False,
                                    'settings': {'shortcode': CF7, '_css_classes': 'mby-cf7-src', '_title': 'Enquiry form (CF7)'}, 'elements': []})
    os.makedirs('dist', exist_ok=True)
    json.dump(data, open('dist/elementor_data.json', 'w'))
    print('dist/elementor_data.json', [(k, len(h)) for k, h in widgets])
