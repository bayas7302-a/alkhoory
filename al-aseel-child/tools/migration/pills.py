import json, re, sys
sys.path.insert(0, '.')  # tools/page-builders (mcp client)
from mcp import Comp, call
PLAY = {"value": "fa-solid fa-play", "library": "fa-solid"}
ICON = "width: 8px; height: 9px; min-width: 8px; flex-shrink: 0; display: flex; line-height: 0; color: var(--aa-orange);"
TEXT = "font-family: var(--aa-font-body); font-weight: 700; font-size: 12px; line-height: 1; color: var(--aa-white);"
PILL = "width: auto; flex-direction: row; align-items: center; gap: 6px; padding: 6px 11px; border-radius: 14px; background-color: rgba(0,0,0,0.6); z-index: 2;"
def nodes(n):
    yield n
    for k in n.get('elements') or []: yield from nodes(k)
for pid in (55, 186, 138, 235):
    tree = call("elementor-get-page-structure", {"post_id": pid})
    alln = [x for r in tree.get('elements', []) for x in nodes(r)]
    pills = [n for n in alln if (n.get('title') or '').endswith('duration')]
    ops, builds = [], 0
    for d in pills:
        if d.get('elType') == 'e-flexbox' or d.get('widgetType') == 'e-flexbox' or d.get('elements'):
            kids = d.get('elements') or []
            text = next(k for k in kids if (k.get('title') or '').endswith('text'))
            if not any(k.get('widgetType') == 'e-svg' for k in kids):
                c = Comp(); r = c.build(pid, c.el("e-svg", d['title'] + " icon", config={"svg": PLAY}, style=ICON), parent=d['id'])
                new = re.search(r'id="([^"]+)"', r.get('resolved_xml', '')).group(1); builds += 1
                ops.append({"action": "move", "element_id": new, "new_parent_id": d['id'], "index": 0})
            ops.append({"action": "update", "element_id": text['id'], "style": TEXT, "style_apply_mode": "replace"})
            ops.append({"action": "update", "element_id": d['id'], "style": "padding-block-start: 6px; padding-block-end: 6px; padding-inline-start: 11px; padding-inline-end: 11px;"})
        else:  # old single-paragraph pill with a text glyph
            full = call("elementor-get-page-structure", {"post_id": pid, "element_id": d['id'], "include_content": True})['elements'][0]
            css = full['styles']['css']; time = re.sub(r'^.*?(\d+:\d\d).*$', r'\1', full['settings']['paragraph'])
            pos = " ".join(re.findall(r'(?:position|inset-[a-z-]+):\s*[^;]+;', css))
            parent = next(n for n in alln if any(k['id'] == d['id'] for k in n.get('elements') or []))
            c = Comp()
            xml = c.el("e-flexbox", d['title'], c.el("e-svg", d['title'] + " icon", config={"svg": PLAY}, style=ICON) +
                       c.el("e-paragraph", d['title'] + " text", config={"paragraph": time}, style=TEXT), style=pos + " " + PILL)
            r = c.build(pid, xml, parent=parent['id']); builds += 1
            if not r.get('success'): print('build fail', pid, d['title'], r); continue
            ops.append({"action": "delete", "element_id": d['id']})
    for i in range(0, len(ops), 50):
        r = call("elementor-manage-elements", {"post_id": pid, "operations": ops[i:i + 50]})
        bad = [x for x in r.get('results', []) if x.get('status') != 'ok']
        print(pid, 'pills', len(pills), 'builds', builds, 'ops', len(ops[i:i+50]), r.get('status'), bad[:2])
