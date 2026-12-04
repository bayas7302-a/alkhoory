"""Turn old posts (Gutenberg or Elementor) into clean article HTML; list images to migrate."""
import json, re, sys, html
from bs4 import BeautifulSoup, NavigableString
OLD = sys.argv[1]
P = json.load(open(OLD + '/posts.json'))
SKIP_HEAD = re.compile(r'^(get in touch|request for a quote|fill out the form|let us know what you are looking|quick links|best services|contact info)', re.I)
KEEP = {'p', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'a', 'br', 'img', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'figure', 'figcaption'}

def best_src(img):
    src = img.get('data-src') or img.get('src') or ''
    ss = img.get('srcset') or img.get('data-srcset')
    if ss:
        cands = [c.strip().split(' ') for c in ss.split(',') if c.strip()]
        cands = [(c[0], int(c[1][:-1]) if len(c) > 1 and c[1].endswith('w') else 0) for c in cands]
        src = max(cands, key=lambda c: c[1])[0]
    # strip -WxH size suffix to get the original upload
    return re.sub(r'-\d+x\d+(?=\.\w+$)', '', src)

def clean(node):
    s = BeautifulSoup(str(node), 'html.parser')
    for t in s.find_all(['script', 'style', 'link', 'form', 'noscript', 'svg']):
        t.decompose()
    for t in s.find_all(True):
        if t.name == 'h1':
            t.name = 'h2'
        if t.name == 'h5' or t.name == 'h6':
            t.name = 'h4'
        if t.name not in KEEP:
            t.unwrap(); continue
        attrs = {}
        if t.name == 'a' and t.get('href'):
            attrs['href'] = t['href']
            if t.get('target') == '_blank': attrs['target'] = '_blank'; attrs['rel'] = 'noopener'
        if t.name == 'img':
            attrs = {'src': best_src(t), 'alt': t.get('alt', '')}
        t.attrs = attrs
    out = str(s)
    out = re.sub(r'<p>\s*(&nbsp;|\xa0)?\s*</p>', '', out)
    return out.strip()

posts, images = [], {}
for p in P:
    raw = p['content']['rendered']
    soup = BeautifulSoup(raw, 'html.parser')
    title = html.unescape(p['title']['rendered'])
    if soup.select('[data-widget_type]'):
        parts, started, done = [], False, False
        for w in soup.select('[data-widget_type]'):
            t = w['data-widget_type'].split('.')[0]
            txt = w.get_text(' ', strip=True)
            if not started:
                if t == 'heading': started = True
                else: continue
            if t == 'site-logo': break
            if t == 'heading':
                if SKIP_HEAD.match(txt): continue
                h = w.find(re.compile('^h[1-6]$'))
                lvl = h.name if h else 'h2'
                if lvl == 'h1' or (not parts and txt.strip().lower() == title.strip().lower()):
                    continue  # page title: the post title already shows it
                lvl = {'h1': 'h2', 'h5': 'h3', 'h6': 'h3'}.get(lvl, lvl)
                parts.append(f'<{lvl}>{html.escape(txt, quote=False)}</{lvl}>')
            elif t == 'text-editor':
                c = w.select_one('.elementor-widget-container') or w
                inner = clean(c.decode_contents() if hasattr(c, 'decode_contents') else c)
                if not re.match(r'^\s*<(p|ul|ol|h\d|table|blockquote)', inner):
                    # bare text with <br>: split into paragraphs
                    chunks = [x.strip() for x in re.split(r'(?:<br\s*/?>\s*){2,}', inner) if x.strip()]
                    inner = ''.join(f'<p>{x}</p>' for x in chunks)
                parts.append(inner)
            elif t == 'image':
                img = w.find('img')
                if img:
                    src = best_src(img)
                    parts.append(f'<figure class="wp-block-image size-large"><img src="{src}" alt="{html.escape(img.get("alt") or title)}"/></figure>')
            elif t == 'text-path' or t == 'html':
                continue
        content = '\n'.join(parts)
    else:
        content = clean(raw)
    for src in re.findall(r'<img[^>]+src="([^"]+)"', content):
        images.setdefault(src, {'alt': ''})
    fm = p['_embedded'].get('wp:featuredmedia', [{}])[0]
    if fm.get('source_url'):
        images.setdefault(fm['source_url'], {})['alt'] = fm.get('alt_text', '') or title
    posts.append({'old_id': p['id'], 'slug': p['slug'], 'title': title, 'date': p['date'], 'date_gmt': p['date_gmt'],
                  'categories': p['categories'], 'tags': p['tags'], 'featured': fm.get('source_url'),
                  'comment_status': p['comment_status'], 'content': content})
json.dump({'posts': posts, 'images': images}, open('migrate.json', 'w'), indent=1, ensure_ascii=False)
for x in posts:
    print(x['old_id'], len(x['content']), x['content'].count('<img'), x['content'].count('<h2'), x['content'][:0])
print(len(images), 'images')
