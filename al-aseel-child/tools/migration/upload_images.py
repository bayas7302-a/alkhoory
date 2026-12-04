import json, os, re, urllib.request, urllib.error, urllib.parse, time, sys, mimetypes
import os; AUTH = os.environ['AA_WP_AUTH']  # 'Basic <base64 user:app-password>'
API = "https://soharon.co.uk/alaseel/wp-json/wp/v2/"
d = json.load(open('migrate.json'))
mp = json.load(open('media_map.json')) if os.path.exists('media_map.json') else {}
for src, info in d['images'].items():
    if src in mp: continue
    name = urllib.parse.unquote(src.rsplit('/', 1)[1]); path = 'img/' + name
    if not os.path.exists(path):
        try:
            data = urllib.request.urlopen(urllib.request.Request(src, headers={"User-Agent": "Mozilla/5.0"}), timeout=120).read()
        except urllib.error.HTTPError:
            # no unsized original: take the largest resized copy the old page used
            stem, ext = src.rsplit('.', 1)
            raw = open('../old/posts.json').read().replace('\\/', '/')
            c = set(re.findall(re.escape(stem) + r'-(\d+)x(\d+)\.' + ext, raw))
            best = max(c, key=lambda wh: int(wh[0]))
            data = urllib.request.urlopen(urllib.request.Request(f"{stem}-{best[0]}x{best[1]}.{ext}", headers={"User-Agent": "Mozilla/5.0"}), timeout=120).read()
        open(path, 'wb').write(data)
    ctype = mimetypes.guess_type(name)[0] or ('image/webp' if name.endswith('.webp') else 'application/octet-stream')
    for attempt in range(4):
        r = urllib.request.Request(API + 'media', data=open(path, 'rb').read(), method='POST', headers={
            "Authorization": AUTH, "Content-Type": ctype, "Content-Disposition": f'attachment; filename="{name}"'})
        try:
            j = json.loads(urllib.request.urlopen(r, timeout=180).read()); break
        except urllib.error.HTTPError as e:
            print('retry', e.code, name, e.read()[:150]); time.sleep(3 + attempt * 3); j = None
    if not j: continue
    alt = info.get('alt') or ''
    if alt:
        urllib.request.urlopen(urllib.request.Request(API + f"media/{j['id']}", data=json.dumps({"alt_text": alt}).encode(), method='POST',
                                                      headers={"Authorization": AUTH, "Content-Type": "application/json"}), timeout=60)
    mp[src] = {"id": j['id'], "url": j['source_url']}
    json.dump(mp, open('media_map.json', 'w'), indent=1)
    print(j['id'], name, os.path.getsize(path) // 1024, 'KB')
print(len(mp), 'of', len(d['images']))
