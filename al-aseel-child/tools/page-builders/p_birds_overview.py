from lib import *
import subprocess, os
pid = new_page("Bird Control", "birds"); print("page", pid)
# 1 hero
c = Comp()
print(c.build(pid, page_hero(c, [("Home", BASE + "/"), ("Bird Control", None)], "Bird Control Services in Dubai",
    "Pigeon and bird control for villas, apartments, towers, schools, warehouses and factories — bird nets, bird spikes, repellent gel and bird wire, installed by our specialist team since 2012.",
    bg_img=53, bg_opacity=0.3, buttons=[("Book a free inspection &nbsp;→", INSPECT, "orange"), ("WhatsApp us", WA, "outline-light")])).get("success"))
# 2 solutions grid
c = Comp()
sols = [(53, 68, "Bird Net Installation", "Closes off balconies, rooftops, AC areas, courtyards and warehouses so pigeons cannot get in.", ["Balconies &amp; terraces", "Rooftops &amp; AC areas", "Warehouses &amp; solar panels"], "/bird-net-installation/"),
        (94, 69, "Bird Spikes Installation", "Stops pigeons landing and perching on ledges, parapets, window arches and signboards.", ["Window ledges &amp; arches", "Parapets &amp; roof edges", "High-rise façades"], "/bird-spikes-installation/"),
        (97, 70, "Bird Repellent Gel", "A discreet treatment for narrow or decorative surfaces where nets or spikes don’t fit.", ["Narrow ledges", "Beams &amp; pipes", "Decorative façades"], "/bird-repellent-gel/"),
        (98, 71, "Bird Wire System", "Low-profile tensioned wires for long ledges, parapets and railings.", ["Parapet walls", "Balcony railings", "Roof edges"], "/bird-wire-system/")]
cards = ""
for i, (photo, icon, t, d, items, href) in enumerate(sols, 1):
    p = f"Solution {i}"
    cards += c.el("e-flexbox", p,
        c.el("e-image", f"{p} photo", config={"image": {"src": {"id": photo}, "size": "large"}}, style="width: 220px; min-width: 220px; height: auto; object-fit: cover; align-self: stretch; @media(--mobile) { width: 100%; min-width: 0px; height: 200px; }") +
        c.el("e-flexbox", f"{p} body",
            c.el("e-flexbox", f"{p} top",
                c.el("e-div-block", f"{p} badge", c.el("e-image", f"{p} icon", config={"image": {"src": {"id": icon}, "size": "full"}}, style="width: 44px; height: 44px;"),
                     style="display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; min-width: 60px; border-radius: 12px; padding: 8px; background-color: var(--aa-white);") +
                c.el("e-heading", f"{p} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 28px; font-weight: 600; line-height: 1.05; color: var(--aa-ink); flex: 1 1 0%;"),
                style="flex-direction: row; align-items: center; gap: 14px; padding: 0px;") +
            c.el("e-paragraph", f"{p} text", config={"paragraph": d}, classes=["aa-body"]) +
            tick_list(c, f"{p} item", items, text_style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; color: var(--aa-ink);", gap=8) +
            c.el("e-paragraph", f"{p} link", config={"paragraph": "View service &nbsp;→"}, classes=["aa-link"], style="font-size: 15px;"),
            style="flex-direction: column; gap: 14px; flex: 1 1 0%; padding: 30px; @media(--mobile) { padding: 22px 18px; }"),
        config={"tag": "a", "link": {"destination": BASE + href, "tag": "a"}},
        style="flex-direction: row; padding: 0px; border-radius: 16px; overflow: hidden; background-color: var(--aa-light); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 22px 44px rgba(1,49,72,0.14); } @media(--mobile) { flex-direction: column; }",
        inter=anim("slide", "bottom", 700, ((i - 1) % 2) * 150))
print(c.build(pid, section(c, "Our bird control solutions",
    heading_block(c, "Solutions", "Our bird control solutions", "Four ways to keep pigeons off your property", center=True,
        intro="Every property is different. During the free inspection we recommend the right solution — or a combination — for the areas birds are using.") +
    c.el("e-grid", "Solutions grid", cards, style="grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); gap: 24px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(4, auto); }"),
    pad="120px 20px")).get("success"))
env = dict(os.environ, PID=str(pid))
for script, extra in (("s_clean.py", {}), ("s_nvs.py", {}), ("s_work.py", {}), ("s_faq.py", {"FAQ_GROUPS": "Bird,Booking"})):
    print(script, subprocess.run(["python3", script], env=dict(env, **extra), capture_output=True, text=True).stdout.strip()[-120:])
c = Comp(); print(c.build(pid, cta_band(c)).get("success"))
print(publish(pid))
pages = json.load(open("pages.json")); pages["birds"] = pid; json.dump(pages, open("pages.json", "w"))
