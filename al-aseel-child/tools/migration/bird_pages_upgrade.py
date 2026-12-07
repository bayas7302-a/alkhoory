"""Content upgrade for the three bird service pages (reviewer feedback, Dec 2026)."""
import json, re, sys
from lib import *

DUMP = {int(k): v for k, v in json.load(open('../bird_pages.json')).items()}
ICON_NET, ICON_SPIKES, ICON_WIRE = 68, 69, 71
URL = {"net": BASE + "/pigeon-net-for-balcony-in-dubai-uae/", "spikes": BASE + "/bird-spikes-installation/", "wire": BASE + "/bird-wire-system/"}

CARD = ("flex-direction: column; gap: 16px; padding: 28px; border-radius: 14px; border-style: solid; border-width: 1px; "
        "border-color: #E2E8EC; background-color: var(--aa-white);")
CARD_ON = ("flex-direction: column; gap: 16px; padding: 28px; border-radius: 14px; border-style: solid; border-width: 1px; "
           "border-color: var(--aa-navy); background-color: var(--aa-navy);")


def top_ids(pid):
    t = call("elementor-get-page-structure", {"post_id": pid})
    return [(e['id'], e.get('title')) for e in t['elements']]


def place(pid, new_id, after_title):
    order = top_ids(pid)
    idx = next(i for i, (_, t) in enumerate(order) if t == after_title) + 1
    r = call("elementor-manage-elements", {"post_id": pid, "operations": [{"action": "move", "element_id": new_id, "new_parent_id": "document", "index": idx}]})
    return r.get('status')


def build_section(pid, c, xml, after_title):
    r = c.build(pid, xml)
    if not r.get('success'):
        raise SystemExit(f"build failed {pid}: {r}")
    new_id = r['root_element_ids'][0]
    print(pid, 'built', new_id, 'placed', place(pid, new_id, after_title))
    return new_id


# ---------------------------------------------------------------- comparison
COMPARE = [
    ("net", ICON_NET, "Bird netting", [
        ("Best for", "Balconies, rooftops, AC areas, courtyards, warehouses and solar panels"),
        ("How it works", "Closes off the whole space, so birds cannot get in at all"),
        ("Look", "Fine mesh that keeps your view, light and airflow"),
        ("Choose it when", "You want complete protection for an open area")]),
    ("spikes", ICON_SPIKES, "Bird spikes", [
        ("Best for", "Window ledges, sills, arches, parapets and signboards"),
        ("How it works", "Takes away the flat surface birds land and perch on"),
        ("Look", "Neat, low-visibility strips along the edge"),
        ("Choose it when", "Birds land on edges that cannot be enclosed")]),
    ("wire", ICON_WIRE, "Bird wire system", [
        ("Best for", "Long parapets, railings, roof edges and beams"),
        ("How it works", "Tensioned wires just above the surface stop birds landing comfortably"),
        ("Look", "The most discreet option — barely visible from the ground"),
        ("Choose it when", "You want protection with almost no visible change")]),
]


def compare_section(c, current):
    cards = ""
    for i, (key, icon, title, rows) in enumerate(COMPARE, 1):
        on = key == current
        ink = "var(--aa-white)" if on else "var(--aa-ink)"
        muted = "rgba(255,255,255,0.75)" if on else "var(--aa-muted)"
        body = "".join(
            c.el("e-flexbox", f"Compare {i} row {j}",
                 c.el("e-paragraph", f"Compare {i} row {j} label", config={"paragraph": lab},
                      style="font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; letter-spacing: 0.48px; text-transform: uppercase; color: var(--aa-orange);") +
                 c.el("e-paragraph", f"Compare {i} row {j} text", config={"paragraph": txt},
                      style=f"font-family: var(--aa-font-body); font-size: 15px; line-height: 1.55; color: {muted};"),
                 style="flex-direction: column; gap: 4px; padding: 0px;")
            for j, (lab, txt) in enumerate(rows, 1))
        foot = (c.el("e-paragraph", f"Compare {i} current", config={"paragraph": "You are on this page"},
                     style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 700; color: var(--aa-orange);")
                if on else
                c.el("e-paragraph", f"Compare {i} link", config={"paragraph": f"About {title.lower()} &nbsp;→"}, classes=["aa-link"], style="font-size: 15px;"))
        head = c.el("e-flexbox", f"Compare {i} head",
                    c.el("e-div-block", f"Compare {i} badge",
                         c.el("e-image", f"Compare {i} icon", config={"image": {"src": {"id": icon}, "size": "full"}}, style="width: 40px; height: 40px;"),
                         style="display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; min-width: 56px; border-radius: 12px; padding: 8px; background-color: #FFF1EA;") +
                    c.el("e-heading", f"Compare {i} title", config={"tag": "h3", "title": title},
                         style=f"font-family: var(--aa-font-display); font-size: 26px; font-weight: 600; color: {ink};"),
                    style="flex-direction: row; align-items: center; gap: 14px; padding: 0px;")
        cfg = {} if on else {"tag": "a", "link": {"destination": URL[key], "tag": "a"}}
        cards += c.el("e-flexbox", f"Compare {i}", head + body + foot, config=cfg,
                      style=(CARD_ON if on else CARD + " transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(1,49,72,0.14); }"),
                      inter=anim("fade", "bottom", 700, (i - 1) * 110))
    grid = c.el("e-grid", "Compare cards", cards,
                style="grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(3, auto); }")
    note = c.el("e-paragraph", "Compare note",
                config={"paragraph": "Many buildings use a combination: netting for balconies and plant areas, spikes for ledges and arches, and wire for long parapets and railings. During the free inspection we check where birds land and recommend the right mix for each area."},
                classes=["aa-lead"], style="font-size: 17px; max-width: 860px;")
    return section(c, "Compare", heading_block(c, "Compare", "Which solution?", "Netting, spikes or wire: which do you need?", size=50) + grid + note,
                   bg="var(--aa-light)", pad="110px 20px", inner_style="gap: 36px;")


# ---------------------------------------------------------------- spikes: types & materials
SPIKE_TYPES = [
    ("Stainless steel spikes", "Stainless steel pins on a UV-stabilised polycarbonate base. They do not rust in Dubai’s humidity and are the most durable choice for exposed ledges, parapets and signboards."),
    ("Polycarbonate spikes", "Lightweight, all-polycarbonate spikes. A lower-cost option for sheltered spots and smaller areas."),
    ("The right width", "Narrow strips for window sills and thin ledges. Wider strips, or two rows side by side, for deep ledges and parapets, so birds cannot land beside the spikes."),
    ("Fixed to suit the surface", "Fixed with outdoor-grade adhesive, screws or ties depending on the surface — stone, concrete, metal or signboards — and agreed with you during the inspection."),
]


def spike_types_section(c):
    cards = "".join(
        c.el("e-flexbox", f"Spike type {i}",
             c.el("e-div-block", f"Spike type {i} n",
                  c.el("e-heading", f"Spike type {i} digit", config={"tag": "span", "title": str(i)},
                       style="font-family: var(--aa-font-display); font-size: 18px; font-weight: 700; color: var(--aa-white);"),
                  style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; min-width: 40px; border-radius: 20px; padding: 0px; background-color: " + ("var(--aa-orange)" if i == 1 else "var(--aa-navy)") + ";") +
             c.el("e-heading", f"Spike type {i} title", config={"tag": "h3", "title": t},
                  style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-ink);") +
             c.el("e-paragraph", f"Spike type {i} text", config={"paragraph": s},
                  style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.65; color: var(--aa-muted);"),
             style=CARD, inter=anim("fade", "bottom", 700, ((i - 1) % 4) * 100))
        for i, (t, s) in enumerate(SPIKE_TYPES, 1))
    grid = c.el("e-grid", "Spike type cards", cards,
                style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(4, auto); }")
    return section(c, "Spike types",
                   heading_block(c, "Spike types", "Choosing the right spikes", "Spike types and materials", size=50,
                                 side="We recommend the spike type, width and fixing for each surface during the free inspection, and list them in your written quotation.") + grid,
                   pad="110px 20px", inner_style="gap: 40px;")


# ---------------------------------------------------------------- net: balcony focus + areas covered
def balcony_section(c, img):
    paras = [
        "Balconies are the most common place for pigeons to nest in Dubai: corners behind AC units, storage areas and ledges are quiet and sheltered, and once a pair has nested they keep coming back.",
        "A pigeon net closes the open side of the balcony — from railing or floor up to the ceiling — on a tensioned perimeter wire, so it sits flat and neat. You keep your view, light and airflow, and we leave an opening wherever you need access.",
        "Before fitting, old nests and droppings are removed and the balcony is cleaned and sanitized, because the smell keeps attracting birds back.",
    ]
    text = c.el("e-flexbox", "Balcony text",
                eyebrow(c, "Balcony", "Pigeon nets for balconies") + h2(c, "Balcony title", "Stop pigeons nesting on your balcony", 50) +
                "".join(c.el("e-paragraph", f"Balcony para {i}", config={"paragraph": t}, classes=["aa-body"], style="font-size: 17px; line-height: 1.7;") for i, t in enumerate(paras, 1)) +
                btn(c, "Balcony button", "Book a free balcony inspection &nbsp;→", BASE + "/contact-us/#free-inspection", "orange"),
                style="flex-direction: column; align-items: flex-start; gap: 22px; flex: 1 1 0%; padding: 0px;", inter=anim("slide", "right", 800))
    photo = c.el("e-image", "Balcony photo", config={"image": {"src": {"id": img}, "size": "large"}}, classes=["aa-photo"],
                 style="width: 480px; min-width: 480px; height: 520px; border-radius: 14px; @media(--tablet) { width: 100%; min-width: 0px; height: 400px; } @media(--mobile) { height: 300px; }",
                 inter=anim("slide", "left", 900, 150))
    return section(c, "Balcony nets", text + photo, pad="120px 20px",
                   inner_style="flex-direction: row; align-items: center; gap: 80px; @media(--tablet) { flex-direction: column; align-items: stretch; gap: 44px; }")


AREAS = ["Dubai Marina", "JLT", "JBR", "Palm Jumeirah", "Jumeirah", "Al Barsha", "JVC", "Arabian Ranches", "Dubai Hills",
         "Downtown Dubai", "Business Bay", "DIFC", "Al Quoz", "Mirdif", "Deira", "Bur Dubai", "Al Qusais", "Umm Ramool",
         "Dubai Silicon Oasis", "International City", "Sharjah", "Ajman"]


def areas_covered_section(c):
    chips = "".join(c.el("e-paragraph", f"Area chip {i}", config={"paragraph": a},
                         style="padding: 9px 16px; border-radius: 30px; border-style: solid; border-width: 1px; border-color: #E2E8EC; background-color: var(--aa-white); font-family: var(--aa-font-body); font-size: 15px; font-weight: 600; color: var(--aa-ink);")
                    for i, a in enumerate(AREAS, 1))
    wrap = c.el("e-flexbox", "Area chips", chips, style="flex-direction: row; flex-wrap: wrap; gap: 10px; padding: 0px;")
    return section(c, "Areas covered",
                   heading_block(c, "Covered", "Areas we cover", "Pigeon net installation across Dubai", size=46,
                                 intro="We install pigeon nets for apartments, villas and commercial buildings across Dubai — and in Sharjah and Ajman. Send us photos on WhatsApp for a faster quote.") + wrap,
                   bg="var(--aa-light)", pad="100px 20px", inner_style="gap: 32px;")


# ---------------------------------------------------------------- FAQ helpers
def faq_parts(pid):
    """FAQ grid id and the last FAQ card (to duplicate)."""
    for sec in DUMP[pid]:
        def nodes(n):
            yield n
            for k in n.get('elements') or []: yield from nodes(k)
        for n in nodes(sec):
            kids = n.get('elements') or []
            cards = [k for k in kids if re.fullmatch(r'FAQ \d+', k.get('title') or '')]
            if cards:
                return n['id'], cards
    raise SystemExit('no faq grid')


def add_faqs(pid, items):
    grid_id, cards = faq_parts(pid)
    last = cards[-1]['id']; n0 = len(cards)
    ops = [{"action": "duplicate", "element_id": last} for _ in items]
    r = call("elementor-manage-elements", {"post_id": pid, "operations": ops})
    new_ids = [x['new_element_id'] for x in r['results'] if x.get('status') == 'ok']
    ops = []
    for k, (new_id, (q, a)) in enumerate(zip(new_ids, items), n0 + 1):
        sub = call("elementor-get-page-structure", {"post_id": pid, "element_id": new_id})['elements'][0]
        ops.append({"action": "update", "element_id": new_id, "editor_settings": {"name": f"FAQ {k}"}})
        for ch in sub.get('elements') or []:
            t = ch.get('title') or ''
            if t.endswith('question'):
                ops.append({"action": "update", "element_id": ch['id'], "settings": {"title": q}, "editor_settings": {"name": f"FAQ {k} question"}})
            elif t.endswith('answer'):
                ops.append({"action": "update", "element_id": ch['id'], "settings": {"paragraph": a}, "editor_settings": {"name": f"FAQ {k} answer"}})
    total = n0 + len(new_ids)
    ops.append({"action": "update", "element_id": grid_id, "style": f"grid-template-rows: repeat({(total + 1) // 2}, auto); @media(--mobile) {{ grid-template-rows: repeat({total}, auto); }}"})
    r2 = call("elementor-manage-elements", {"post_id": pid, "operations": ops})
    print(pid, 'faqs', len(new_ids), r2.get('status'), [x for x in r2.get('results', []) if x.get('status') != 'ok'][:2])


def update(pid, ops):
    r = call("elementor-manage-elements", {"post_id": pid, "operations": ops})
    print(pid, 'updates', len(ops), r.get('status'), [x for x in r.get('results', []) if x.get('status') != 'ok'][:2])
