from lib import *
import urllib.parse
pid = new_page("Products", "products"); print("page", pid)
c = Comp(); print(c.build(pid, page_hero(c, [("Home", BASE + "/"), ("Products", None)], "Pest Control Products",
    "Professional fly control units, rodent bait stations, traps and glue boards supplied and installed by Al Aseel Services.")).get("success"))
c = Comp()
P = [("Fly Shield", "Discreet front-of-house fly unit.", "fly"), ("Lantern", "Weather-resistant unit for outdoor areas.", "fly"),
     ("Vanquish", "Slim, discreet glue-board fly killer.", "fly glue"), ("Compact 30", "Wall-mounted or suspended, easy to service.", "fly"),
     ("Protecta Evo Express", "Tamper-resistant bait station.", "bait"), ("Protecta RTU", "Compact station for tight spaces.", "bait"),
     ("Trapper T-Rex", "Strong rat snap trap, chemical-free.", "trap"), ("Trapper Pro", "Glue boards for food &amp; sensitive areas.", "glue trap")]
ICON = {"fly": {"value": "fa-solid fa-bug", "library": "fa-solid"}, "rodent": {"value": "fa-solid fa-shield-halved", "library": "fa-solid"}}
uid = [0]
def card(name, desc, cats):
    uid[0] += 1
    cid = f"Product {uid[0]}"
    wa = WA + "?text=" + urllib.parse.quote(f"Hello Al Aseel, I would like to enquire about {name.replace('&amp;', '&')}.")
    icon = ICON["fly"] if "fly" in cats else ICON["rodent"]
    return c.el("e-flexbox", cid,
        c.el("e-div-block", f"{cid} photo", c.el("e-svg", f"{cid} photo icon", config={"svg": icon}, style="width: 44px; height: 44px; display: flex; line-height: 0; color: rgba(1,49,72,0.25);"),
             style="display: flex; align-items: center; justify-content: center; width: 100%; height: 200px; padding: 0px; border-radius: 10px; background-color: var(--aa-white);") +
        c.el("e-heading", f"{cid} name", config={"tag": "h3", "title": name}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-ink);") +
        c.el("e-paragraph", f"{cid} text", config={"paragraph": desc}, classes=["aa-body"]) +
        c.el("e-paragraph", f"{cid} enquire", config={"paragraph": "Enquire &nbsp;→", "link": {"destination": wa, "tag": "a", "isTargetBlank": True}}, classes=["aa-link"], style="color: var(--aa-orange);"),
        style="flex-direction: column; gap: 12px; padding: 16px 16px 22px 16px; border-radius: 14px; background-color: var(--aa-light); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(1,49,72,0.14); }",
        inter=anim("fade", "bottom", 700, ((uid[0] - 1) % 4) * 100))
def grid(items, label):
    rows = (len(items) + 3) // 4
    return c.el("e-grid", f"{label} grid {uid[0]}", "".join(card(*x) for x in items),
        style=f"grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat({rows}, auto); gap: 20px; padding: 0px; @media(--tablet) {{ grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat({(len(items)+1)//2}, auto); }} @media(--mobile) {{ grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat({len(items)}, auto); }}")
def category(title, items):
    return c.el("e-flexbox", f"Category {title}",
        c.el("e-heading", f"Category title {title}", config={"tag": "h2", "title": title}, classes=["aa-h2"], style="font-size: 40px; @media(--mobile) { font-size: 30px; }") + grid(items, title),
        style="flex-direction: column; gap: 24px; padding: 0px;")
fly = [p for p in P if "fly" in p[2]]; rodent = [p for p in P if "fly" not in p[2]]
bird_links = c.el("e-flexbox", "Bird control products",
    c.el("e-paragraph", "Bird products text", config={"paragraph": "Bird nets, spikes, repellent gel and bird wire are supplied and installed by our team — see our <a href=\"/alaseel/birds/\">bird control services</a>."}, classes=["aa-lead"]) +
    btn(c, "Bird control button", "View bird control &nbsp;→", BASE + "/birds/", "navy"),
    style="flex-direction: column; align-items: flex-start; gap: 20px; padding: 32px; border-radius: 14px; background-color: var(--aa-light);")
tabs = [("All products", category("Fly control units", fly) + category("Rodent bait stations &amp; traps", rodent)),
        ("Fly control units", grid(fly, "Fly")), ("Glue boards", grid([p for p in P if "glue" in p[2]], "Glue")),
        ("Bait stations", grid([p for p in P if "bait" in p[2]], "Bait")), ("Rodent traps", grid([p for p in P if "trap" in p[2]], "Trap")),
        ("Bird control", bird_links)]
menu = "".join(c.el("e-tab", f"Tab {i}", c.el("e-paragraph", f"Tab {i} label", config={"paragraph": l}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; white-space: nowrap;"),
    classes=["aa-filter-tab"],
    style="width: auto; padding: 10px 16px; border-radius: 6px; border-width: 0px; background-color: var(--aa-light); color: var(--aa-ink); transition: all 0.3s; &:hover { background-color: #FFF1EA; color: var(--aa-orange); }") for i, (l, _) in enumerate(tabs))
content = "".join(c.el("e-tab-content", f"Tab {i} content", body, style="padding: 0px; display: flex; flex-direction: column; gap: 56px;") for i, (_, body) in enumerate(tabs))
products = c.el("e-tabs", "Product filters", c.el("e-tabs-menu", "Product filter menu", menu, style="display: flex; flex-direction: row; flex-wrap: wrap; justify-content: flex-start; gap: 10px; padding: 0px;") +
    c.el("e-tabs-content-area", "Product filter content", content, style="padding: 0px;"), config={"default-active-tab": 0}, style="gap: 40px;")
note = c.el("e-flexbox", "Products note",
    c.el("e-paragraph", "Products note text", config={"paragraph": "Looking for a product that isn’t listed? Our team supplies a wider range of professional pest control products — <a href=\"https://wa.me/971527773198\" target=\"_blank\">ask us on WhatsApp</a>."}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; color: var(--aa-ink);"),
    style="padding: 20px 24px; border-radius: 12px; background-color: #FFF1EA;")
print(c.build(pid, section(c, "Products", products + note, pad="80px 20px 120px 20px", inner_style="gap: 40px;")).get("success"))
c = Comp(); print(c.build(pid, cta_band(c, "Need help choosing a product?", "Call or WhatsApp +971 52 777 3198 — we supply and install.")).get("success"))
print(publish(pid))
pages = json.load(open("pages.json")); pages["products"] = pid; json.dump(pages, open("pages.json", "w"))
