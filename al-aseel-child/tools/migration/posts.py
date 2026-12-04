import json, re, sys, time, urllib.request, urllib.error
import os; AUTH = os.environ['AA_WP_AUTH']  # 'Basic <base64 user:app-password>'
API = "https://soharon.co.uk/alaseel/wp-json/wp/v2/"
def req(path, data=None, method=None):
    for a in range(4):
        r = urllib.request.Request(API + path, data=json.dumps(data).encode() if data is not None else None, method=method or ("POST" if data is not None else "GET"),
                                   headers={"Authorization": AUTH, "Content-Type": "application/json"})
        try: return json.loads(urllib.request.urlopen(r, timeout=120).read())
        except urllib.error.HTTPError as e:
            body = e.read()[:300].decode('utf8', 'replace')
            if e.code == 403 and a < 3: time.sleep(4); continue
            return {"error": e.code, "body": body}

# 1. remove demo posts (the user asked to replace the existing blogs) and their now-empty demo categories
for pid in (1, 258, 259, 260, 261, 262, 263, 264):
    print('del post', pid, req(f"posts/{pid}?force=true", method="DELETE").get('deleted'))
for cid in (5, 6, 7, 8):
    print('del cat', cid, req(f"categories/{cid}?force=true", method="DELETE").get('deleted'))

# 2. taxonomies with the old names and slugs
old_cats = {c['id']: c for c in json.load(open('../old/cats.json'))}
old_tags = {t['id']: t for t in json.load(open('../old/tags.json'))}
cmap, tmap = {}, {}
for oid, c in old_cats.items():
    ex = req(f"categories?slug={c['slug']}")
    r = ex[0] if ex else req("categories", {"name": c['name'], "slug": c['slug'], "description": c['description']})
    cmap[oid] = r['id']
for oid, t in old_tags.items():
    ex = req(f"tags?slug={t['slug']}")
    r = ex[0] if ex else req("tags", {"name": t['name'], "slug": t['slug']})
    tmap[oid] = r['id']
print(cmap, tmap)

# 3. posts
d = json.load(open('migrate.json')); media = json.load(open('media_map.json'))
done = json.load(open('posts_map.json')) if __import__('os').path.exists('posts_map.json') else {}
for p in reversed(d['posts']):  # oldest first
    if str(p['old_id']) in done: continue
    content = p['content']
    for old, new in media.items():
        content = content.replace(f'src="{old}"', f'src="{new["url"]}" class="wp-image-{new["id"]}"')
    body = {"title": p['title'], "slug": p['slug'], "status": "publish", "date": p['date'], "date_gmt": p['date_gmt'],
            "content": content, "categories": [cmap[c] for c in p['categories']], "tags": [tmap[t] for t in p['tags']],
            "comment_status": p['comment_status'], "featured_media": media[p['featured']]['id'] if p['featured'] else 0}
    r = req("posts", body)
    if 'id' not in r: print('FAIL', p['slug'], r); continue
    if r['slug'] != p['slug']: print('SLUG CHANGED', p['slug'], r['slug'])
    done[str(p['old_id'])] = {"id": r['id'], "slug": r['slug'], "link": r['link']}
    json.dump(done, open('posts_map.json', 'w'), indent=1)
    print(r['id'], r['slug'])
print(len(done), 'posts')
