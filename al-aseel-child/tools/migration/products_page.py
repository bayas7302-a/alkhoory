"""Products page: the 44 products, photos and descriptions from the old /products/ page."""
import json, html, urllib.parse
from lib import *
D = json.load(open('../old2/products_data.json')); M = json.load(open('../prodimg/map.json'))
PID = 252
def cat(n):
    if 'Glue Board' in n: return 'glue'
    if n.startswith(('Protecta', 'Contrac', 'Detex')): return 'bait'
    if n.startswith('Trapper'): return 'trap'
    if n.startswith('Bird'): return 'bird'
    return 'fly'
CATS = [('fly', 'Fly control units', 'Electric grid and glue-board fly killers, fly catchers and traps for kitchens, restaurants, receptions and outdoor areas.'),
        ('glue', 'Replacement glue boards', 'Genuine replacement glue boards for our fly control units.'),
        ('bait', 'Bait stations &amp; monitoring', 'Tamper-resistant rodent bait stations, baits and monitoring blocks for inside and outside your property.'),
        ('trap', 'Rodent traps', 'Snap traps, multi-catch traps and glue traps — ideal where poison cannot be used.'),
        ('bird', 'Bird control', 'Bird control products supplied and installed by our team.')]
items = {k: [] for k, _, _ in CATS}
for it in D['items']: items[cat(it['name'])].append(it)
print({k: len(v) for k, v in items.items()})
c = Comp(); uid = [0]
def esc(s): return html.escape(s, quote=False)
def card(it):
    uid[0] += 1; cid = f"Product {uid[0]}"
    name = it['name']; text = ' '.join(it.get('text') or [])
    if not text and name == 'Bird Control Solution':
        text = 'Bird netting, spikes and wire supplied and installed by our team — see our <a href="/alaseel/birds/">bird control services</a>.'
    else:
        text = esc(text)
    wa = WA + "?text=" + urllib.parse.quote(f"Hello Al Aseel, I would like to enquire about {name}.")
    return c.el("e-flexbox", cid,
        c.el("e-div-block", f"{cid} photo box", c.el("e-image", f"{cid} photo", config={"image": {"src": {"id": M[it['img']]['id']}, "size": "full"}},
                style="width: 100%; height: 100%; object-fit: contain;"),
             style="display: flex; align-items: center; justify-content: center; width: 100%; height: 210px; padding: 16px; border-radius: 10px; background-color: var(--aa-white);") +
        c.el("e-heading", f"{cid} name", config={"tag": "h3", "title": esc(name)}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; line-height: 1.1; color: var(--aa-ink);") +
        c.el("e-paragraph", f"{cid} text", config={"paragraph": text}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted); flex: 1 1 auto;") +
        c.el("e-paragraph", f"{cid} enquire", config={"paragraph": "Enquire on WhatsApp &nbsp;→", "link": {"destination": wa, "tag": "a", "isTargetBlank": True}}, classes=["aa-link"], style="color: var(--aa-orange); font-size: 15px;"),
        style="flex-direction: column; gap: 12px; padding: 16px 16px 22px 16px; border-radius: 14px; background-color: var(--aa-light); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(1,49,72,0.14); }",
        inter=anim("fade", "bottom", 600, ((uid[0] - 1) % 4) * 80))
def grid(lst, label):
    n = len(lst)
    return c.el("e-grid", f"{label} grid", "".join(card(x) for x in lst),
        style=f"grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat({(n + 3) // 4}, auto); gap: 20px; padding: 0px; @media(--tablet) {{ grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat({(n + 1) // 2}, auto); }} @media(--mobile) {{ grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat({n}, auto); }}")
def tab_body(k, title, blurb):
    return c.el("e-paragraph", f"{title} blurb", config={"paragraph": blurb}, classes=["aa-lead"], style="font-size: 17px; max-width: 760px;") + grid(items[k], title)
tabs = [(f"{title} ({len(items[k])})", tab_body(k, title, blurb)) for k, title, blurb in CATS]
menu = "".join(c.el("e-tab", f"Tab {i}", c.el("e-paragraph", f"Tab {i} label", config={"paragraph": l}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; white-space: nowrap;"),
    classes=["aa-filter-tab"],
    style="width: auto; padding: 10px 16px; border-radius: 6px; border-width: 0px; background-color: var(--aa-light); color: var(--aa-ink); transition: all 0.3s; &:hover { background-color: #FFF1EA; color: var(--aa-orange); }") for i, (l, _) in enumerate(tabs))
content = "".join(c.el("e-tab-content", f"Tab {i} content", body, style="padding: 0px; display: flex; flex-direction: column; gap: 28px;") for i, (_, body) in enumerate(tabs))
products = c.el("e-tabs", "Product filters", c.el("e-tabs-menu", "Product filter menu", menu, style="display: flex; flex-direction: row; flex-wrap: wrap; justify-content: flex-start; gap: 10px; padding: 0px;") +
    c.el("e-tabs-content-area", "Product filter content", content, style="padding: 0px;"), config={"default-active-tab": 0}, style="gap: 36px;")
note = c.el("e-flexbox", "Products note",
    c.el("e-paragraph", "Products note text", config={"paragraph": "Looking for a product that isn’t listed? Our team supplies a wider range of professional pest control products — <a href=\"https://wa.me/971527773198\" target=\"_blank\">ask us on WhatsApp</a>."}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; color: var(--aa-ink);"),
    style="padding: 20px 24px; border-radius: 12px; background-color: #FFF1EA;")
r = c.build(PID, section(c, "Products", products + note, pad="80px 20px 120px 20px", inner_style="gap: 40px;"))
print(r.get('success'), r.get('root_element_ids'))
new_id = r['root_element_ids'][0]
ops = [{"action": "move", "element_id": new_id, "new_parent_id": "document", "index": 1},
       {"action": "delete", "element_id": "4473e5c6"},
       {"action": "delete", "element_id": "2a8ae6b4"}]
t = call("elementor-get-page-structure", {"post_id": PID})
body = next(k for k in t['elements'][0]['elements'] if k['id'] == '895dd1a')
intro = next(k['id'] for k in body['elements'] if k.get('title') == 'Page intro')
ops.append({"action": "update", "element_id": intro, "settings": {"paragraph": "We provide a range of quality professional pest control products to support overall pest management on our clients’ properties — supplied to end-user clients and to the industry."}})
r = call("elementor-manage-elements", {"post_id": PID, "operations": ops})
print(r.get('status'), [x for x in r.get('results', []) if x.get('status') != 'ok'][:3])
print(call("elementor-publish-document", {"post_id": PID}).get('status'))
