import json, re
from mcp import call
INV = {int(k): v for k, v in json.load(open('../link_inventory.json')).items()}
URLS = [('/alaseel/anti-termite-treatment/', '/alaseel/anti-termite-control-dubai/'), ('/alaseel/bird-net-installation/', '/alaseel/pigeon-net-for-balcony-in-dubai-uae/')]
TEXT = [(r'bird nets, bird spikes, bird repellent gel and bird wire systems', 'bird nets, bird spikes and bird wire systems'),
        (r'bird nets, bird spikes, repellent gel and bird wire', 'bird nets, bird spikes and bird wire')]
PEST_CARD = {"title": "General Pest Control", "text": "Cockroaches, ants, bed bugs, rats, flies, mosquitoes and more.", "url": "/alaseel/pest-control/", "icon": 72}
def fix_value(v):
    if isinstance(v, str):
        for a, b in URLS: v = v.replace(a, b)
        for a, b in TEXT: v = re.sub(a, b, v)
        return v
    if isinstance(v, dict): return {k: fix_value(x) for k, x in v.items()}
    if isinstance(v, list): return [fix_value(x) for x in v]
    return v
def children(pid, eid):
    return call("elementor-get-page-structure", {"post_id": pid, "element_id": eid, "include_content": True})['elements'][0]
results = {}
for pid, rows in INV.items():
    if pid == 164: continue  # the gel page itself is unpublished below
    ops, done = [], set()
    for r in rows:
        s = r['settings'] or {}
        link = (s.get('link') or {}).get('destination', '')
        if 'bird-repellent-gel' in link:
            parent_title = r['parents'][-1][1] if r['parents'] else ''
            if r['title'] and r['title'].startswith('Other'):          # "More ways" card on bird service pages -> Pest Control card
                card = children(pid, r['id'])
                ops.append({"action": "update", "element_id": r['id'], "settings": {"link": {"destination": PEST_CARD['url'], "tag": "a"}}})
                for k in card['elements']:
                    t = k.get('title') or ''
                    if t.endswith('title'): ops.append({"action": "update", "element_id": k['id'], "settings": {"title": PEST_CARD['title']}})
                    elif t.endswith('text'): ops.append({"action": "update", "element_id": k['id'], "settings": {"paragraph": PEST_CARD['text']}})
                    elif t.endswith('badge'):
                        icon = next(x for x in k['elements'] if (x.get('title') or '').endswith('icon'))
                        ops.append({"action": "update", "element_id": icon['id'], "settings": {"image": {"src": {"id": PEST_CARD['icon']}, "size": "full"}}})
                done.add(r['id'])
            else:                                                          # service card / list row -> remove it
                ops.append({"action": "delete", "element_id": r['id']}); done.add(r['id'])
                grid_id, grid_title = r['parents'][-1]
                if 'grid' in (grid_title or '').lower():
                    g = children(pid, grid_id); css = (g.get('styles') or {}).get('css', '')
                    n = len(g['elements']) - 1
                    css2 = re.sub(r'grid-template-columns:\s*repeat\(4,\s*1fr\)', f'grid-template-columns: repeat({min(n, 3)}, 1fr)', css, count=1)
                    if css2 != css: ops.append({"action": "update", "element_id": grid_id, "style": css2, "style_apply_mode": "replace"})
    for r in rows:
        if r['id'] in done or any(r['id'] == x for x in done): continue
        if any(p[0] in done for p in r['parents']): continue               # inside a deleted card
        s = r['settings'] or {}
        new = {k: fix_value(v) for k, v in s.items() if k in ('link', 'paragraph', 'title') and fix_value(v) != v}
        if new: ops.append({"action": "update", "element_id": r['id'], "settings": new})
    if not ops: continue
    res = call("elementor-manage-elements", {"post_id": pid, "operations": ops})
    bad = [x for x in res.get('results', []) if x.get('status') != 'ok']
    print(pid, len(ops), 'ops', res.get('status'), bad[:3])
    results[pid] = ops
json.dump(results, open('../gel_fix_ops.json', 'w'), indent=1)
for pid in results: print(pid, call("elementor-publish-document", {"post_id": pid}).get('status'))
