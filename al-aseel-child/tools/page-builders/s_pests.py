import os
from mcp import *
import json
ids = json.load(open("icon_ids.json"))
c = Comp()
pests = [("ant", "Ants", "Colony baiting"), ("cockroach", "Cockroaches", "Gel &amp; spray treatment"), ("bedbug", "Bed bugs", "Rooms &amp; furniture"),
         ("rodent", "Rodents &amp; rats", "Bait stations, proofing"), ("termite", "Termites", "Pre &amp; post build"), ("mosquito", "Mosquitoes", "Breeding sites, fogging"),
         ("fly", "Flies", "Homes &amp; kitchens"), ("pigeon", "Pigeons &amp; birds", "Netting and spikes"), ("beetle", "Beetles", "Stored-product pests"),
         ("flea", "Fleas", "Homes with pets"), ("tick", "Ticks &amp; mites", "Indoor &amp; outdoor"), ("bee", "Bees &amp; wasps", "Safe nest removal"),
         ("snake", "Snakes", "Safe removal &amp; advice"), ("scorpion", "Venomous pests", "Scorpions, spiders"), ("pest-shield", "Other pests", "Ask our team")]
items = ""
for i, (k, t, d) in enumerate(pests):
    link = "/alaseel/birds/" if k == "pigeon" else ("/alaseel/anti-termite-treatment/" if k == "termite" else ("/alaseel/cockroach-control/" if k == "cockroach" else "/alaseel/pest-control/"))
    items += c.el("e-flexbox", f"Pest {k}",
        c.el("e-div-block", f"Pest {k} badge", c.el("e-image", f"Pest {k} icon", config={"image": {"src": {"id": ids[k]}, "size": "full"}}, style="width: 48px; height: 48px;"),
             style="display: flex; align-items: center; justify-content: center; width: 68px; height: 68px; min-width: 68px; border-radius: 34px; padding: 10px; background-color: var(--aa-white); transition: all 0.3s; &:hover { transform: scale(1.08) rotate(-6deg); } @media(--mobile) { width: 56px; height: 56px; min-width: 56px; padding: 8px; }") +
        c.el("e-flexbox", f"Pest {k} copy",
            c.el("e-heading", f"Pest {k} name", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-body); font-size: 19px; font-weight: 700; color: var(--aa-white); @media(--mobile) { font-size: 17px; }") +
            c.el("e-paragraph", f"Pest {k} text", config={"paragraph": d}, style="font-family: var(--aa-font-body); font-size: 14px; color: rgba(255,255,255,0.6);"),
            style="flex-direction: column; gap: 3px; padding: 0px; flex: 1 1 0%;"),
        config={"tag": "a", "link": {"destination": link, "tag": "a"}},
        style="flex-direction: row; align-items: center; gap: 16px; padding: 22px 18px 22px 4px; border-style: solid; border-color: rgba(255,255,255,0.12); border-width: 0px 0px 1px 0px; transition: all 0.3s; &:hover { background-color: rgba(255,255,255,0.05); } @media(--mobile) { padding: 16px 8px 16px 0px; }",
        inter=anim("fade", "bottom", 600, (i % 3) * 120))

intro = c.el("e-flexbox", "Pests intro",
    eyebrow(c, "Pests", "Pest control in Dubai") +
    c.el("e-heading", "Pests title", config={"tag": "h2", "title": "We are experts in dealing with all common pests"}, classes=["aa-h2"],
         style="font-size: 56px; line-height: 0.98; color: var(--aa-white); @media(--tablet) { font-size: 46px; } @media(--mobile) { font-size: 36px; }") +
    c.el("e-paragraph", "Pests text", config={"paragraph": "Safe, targeted treatments for homes, villas, offices, warehouses and commercial kitchens — plus pre- and post-construction anti-termite treatment."},
         style="font-family: var(--aa-font-body); font-size: 17px; line-height: 1.65; color: rgba(255,255,255,0.75);") +
    c.el("e-image", "Pests photo", config={"image": {"src": {"id": 75}, "size": "large"}}, classes=["aa-photo"], style="width: 100%; height: 200px; border-radius: 12px;") +
    c.el("e-button", "Pests button", config={"text": "Book a pest inspection &nbsp;→", "link": {"destination": "/alaseel/contact-us/#free-inspection", "tag": "a"}}, classes=["aa-btn", "aa-btn-orange"], style="padding: 17px 28px;"),
    style="flex-direction: column; align-items: flex-start; gap: 24px; width: 380px; min-width: 380px; padding: 0px; @media(--tablet) { width: 100%; min-width: 0px; }",
    inter=anim("slide", "left", 900))

xml = c.el("e-flexbox", "Pests we treat",
    c.el("e-image", "Pests texture", config={"image": {"src": {"id": 9}, "size": "large"}},
         style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: 0.06; z-index: 0;") +
    c.el("e-flexbox", "Pests inner",
        intro + c.el("e-grid", "Pest list", items,
            style="flex: 1 1 0%; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(5, auto); gap: 0px; padding: 0px; border-style: solid; border-color: rgba(255,255,255,0.12); border-width: 1px 0px 0px 0px; @media(--tablet) { width: 100%; } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(15, auto); }"),
        classes=["aa-wrap"], style="position: relative; z-index: 1; display: flex; flex-direction: row; align-items: center; gap: 80px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 48px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="position: relative; overflow: hidden; background-color: var(--aa-navy); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
