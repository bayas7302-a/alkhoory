import json, sys
from mcp import call  # tools/page-builders/mcp client
P = json.load(open('../vid/posters.json'))
VURL = "https://soharon.co.uk/alaseel/wp-content/uploads/2026/12/bird-net-installation-{:02d}.mp4"
DUR = {2: "0:44", 8: "0:26", 6: "0:17", 12: "0:27", 13: "0:36", 14: "0:06"}
def pick(title):
    t = title.lower()
    for key, v in (("featured", 2), ("rooftop ac install", 2), ("plant area", 8), ("wide video", 6), ("warehouse", 12), ("solar", 13), ("before droppings", 14)):
        if key in t: return v
    if "pole" in t: return None
    return -1
def parse(s): return s if isinstance(s, dict) else json.loads(s)
def nodes(n):
    yield n
    for k in n.get('elements') or []: yield from nodes(k)
summary = {}
for pid in (55, 186, 138, 149, 235):
    tree = parse(call("elementor-get-page-structure", {"post_id": pid}))
    roots = tree.get('elements') or tree.get('structure') or []
    allnodes = [x for r in roots for x in nodes(r)]
    tiles = [n for n in allnodes if any('duration' in (k.get('title') or '') for k in (n.get('elements') or [])) and 'duration' not in (n.get('title') or '')]
    videos_grid = next((n for n in allnodes if n.get('title') == 'Videos grid'), None)
    in_videos = {x['id'] for x in nodes(videos_grid)} if videos_grid else set()
    ops = []
    for t in tiles:
        v = pick(t['title']); kids = {k.get('title', ''): k for k in t.get('elements') or []}
        get = lambda suffix: next((k for name, k in kids.items() if name.endswith(suffix)), None)
        dur = next(k for name, k in kids.items() if 'duration' in name); play = get(' play')
        if v is None:  # spikes clip: no spikes video exists, so make it a photo tile
            if t['id'] in in_videos:
                ops.append({"action": "delete", "element_id": t['id']}); continue
            ops += [{"action": "delete", "element_id": dur['id']}]
            if play: ops.append({"action": "delete", "element_id": play['id']})
            cap = get(' caption')
            if cap:
                kick = next((k for k in cap.get('elements') or [] if k.get('title', '').endswith('kicker')), None)
                if kick: ops.append({"action": "update", "element_id": kick['id'], "settings": {"paragraph": "Photo"}})
            continue
        if v == -1: print('unmatched', pid, t['title']); continue
        poster = P[f"bird-net-installation-{v:02d}-poster.jpg"]['id']
        ops.append({"action": "update", "element_id": t['id'], "settings": {"tag": "a", "link": {"destination": VURL.format(v), "tag": "a"}}})
        img = get(' image')
        ops.append({"action": "update", "element_id": img['id'], "settings": {"image": {"src": {"id": poster}, "size": "large"}}})
        dt = next((k for k in dur.get('elements') or [] if k.get('title', '').endswith('text')), None)
        if dt: ops.append({"action": "update", "element_id": dt['id'], "settings": {"paragraph": DUR[v]}})
        else: ops.append({"action": "update", "element_id": dur['id'], "settings": {"paragraph": "▶&nbsp; " + DUR[v]}})
    r = parse(call("elementor-manage-elements", {"post_id": pid, "operations": ops}))
    errs = [x for x in r.get('results', []) if x.get('error') or x.get('warnings')]
    print(pid, len(tiles), 'tiles', len(ops), 'ops', 'ok' if r.get('success', True) else r, errs[:3])
    if videos_grid: summary['videos_grid'] = videos_grid['id']
json.dump(summary, open('../vid/summary.json', 'w'))
