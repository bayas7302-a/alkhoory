from svc import *
pid = new_page("Gallery", "gallery"); print("page", pid)
c = Comp(); print(c.build(pid, page_hero(c, [("Home", BASE + "/"), ("Gallery", None)], "Our Work Gallery", "Real photos and videos from Al Aseel bird control and pest control jobs across Dubai.")).get("success"))
T = {  # name: (img, caption, video duration, cats)
 "Rooftop netting villa": (53, "Rooftop netting, villa", None, "net"), "Rooftop AC install": (89, "Rooftop &amp; AC area installation", "0:44", "net vid"),
 "Before droppings": (87, "Before: pigeon droppings", "0:06", "clean vid"), "Spikes school": (95, "Bird spikes, school", None, "spk"),
 "High-rise spikes": (94, "High-rise spikes, cradle access", None, "spk"), "Solar netting": (93, "Solar panel netting", "0:36", "net vid"),
 "After courtyard": (88, "After: courtyard netted", None, "clean net"), "Spikes apartments": (54, "Bird spikes, apartments", None, "spk"),
 "Warehouse netting": (92, "Warehouse roof netting", "0:27", "net vid"), "Arched windows": (97, "Spikes on arched windows", None, "spk"),
 "Plant area netting": (90, "Plant area netting", "0:14", "net vid"), "Pest warehouse": (75, "Pest control, warehouse", None, "pest"),
 "Villa rooftop AC": (74, "Villa rooftop &amp; AC area", None, "net"), "Spikes villa": (96, "Bird spikes, villa", None, "spk"),
 "Roof netting": (91, "Roof netting", None, "net"), "Pest treatment": (199, "Targeted pest treatment", None, "pest"), "Kitchen treatment": (196, "Commercial kitchen", None, "pest"),
 "Parapet spikes": (98, "Spikes on villa parapet", None, "spk"), "Spikes pole": (99, "Spikes installation", "0:16", "spk vid"),
}
cols = [[("Rooftop netting villa", 378), ("Rooftop AC install", 263), ("Before droppings", 297), ("Spikes school", 238)],
        [("High-rise spikes", 459), ("Solar netting", 261), ("After courtyard", 299)],
        [("Spikes apartments", 279), ("Warehouse netting", 261), ("Arched windows", 318), ("Plant area netting", 241)],
        [("Pest warehouse", 238), ("Villa rooftop AC", 320), ("Spikes villa", 299), ("Roof netting", 241)]]
uid = [0]
def gtile(name, h):
    uid[0] += 1
    img, cap, vid, _ = T[name]
    return media_tile(c, f"{name} {uid[0]}", img, h, None, None, vid, cap_top=False, mob_h=min(h, 220)).replace("</e-div-block>", "", 0) if False else gallery_tile(f"{name} {uid[0]}", img, h, cap, vid)
def gallery_tile(cid, img, h, cap, vid):
    kids = c.el("e-image", f"{cid} image", config={"image": {"src": {"id": img}, "size": "large"}, "link": {"destination": "", "tag": "a"}} if False else {"image": {"src": {"id": img}, "size": "large"}},
                style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover;")
    kids += c.el("e-div-block", f"{cid} shade", style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; background: linear-gradient(180deg, rgba(0,33,46,0) 50%, rgba(0,33,46,0.8) 100%);", decorative=True)
    if vid:
        kids += c.el("e-div-block", f"{cid} play", c.el("e-svg", f"{cid} play icon", config={"svg": PLAY}, style="width: 16px; height: 16px; display: flex; line-height: 0; color: var(--aa-orange); margin: 0px 0px 0px 3px;"),
            style="position: absolute; inset-block-start: 50%; inset-inline-start: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; border-radius: 26px; padding: 0px; background-color: var(--aa-white); box-shadow: 0px 0px 0px 8px rgba(255,255,255,0.25); z-index: 2;")
        kids += c.el("e-paragraph", f"{cid} duration", config={"paragraph": "▶&nbsp; " + vid}, style="position: absolute; inset-block-start: 14px; inset-inline-start: 14px; padding: 5px 10px; border-radius: 14px; background-color: rgba(0,0,0,0.6); font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; color: var(--aa-white); z-index: 2;")
    kids += c.el("e-paragraph", f"{cid} caption", config={"paragraph": cap}, style="position: absolute; inset-block-end: 16px; inset-inline-start: 16px; inset-inline-end: 16px; font-family: var(--aa-font-body); font-size: 15px; font-weight: 600; color: var(--aa-white); z-index: 2;")
    return c.el("e-div-block", cid, kids,
        style=f"position: relative; display: block; overflow: hidden; width: 100%; height: {h}px; padding: 0px; border-radius: 12px; transition: all 0.4s; &:hover {{ transform: translateY(-4px); box-shadow: 0px 20px 40px rgba(0,20,30,0.25); }} @media(--mobile) {{ height: {min(h, 240)}px; }}",
        inter=anim("fade", "bottom", 700, (uid[0] % 4) * 90))
masonry = c.el("e-grid", "Masonry", "".join(c.el("e-flexbox", f"Masonry column {i+1}", "".join(gtile(n, h) for n, h in col), style="flex-direction: column; gap: 20px; padding: 0px; @media(--mobile) { gap: 12px; }") for i, col in enumerate(cols)),
    style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); align-items: start; gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); } @media(--mobile) { gap: 12px; }")
def cat_grid(key, label):
    names = [n for n, v in T.items() if key in v[3].split()]
    tiles = "".join(gtile(n, 280) for n in names)
    rows = (len(names) + 2) // 3
    return c.el("e-grid", f"{label} grid", tiles, style=f"grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat({rows}, auto); gap: 20px; padding: 0px; @media(--mobile) {{ grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat({(len(names)+1)//2}, auto); gap: 12px; }}")
tabs = [("All", masonry), ("Bird netting", cat_grid("net", "Netting")), ("Bird spikes", cat_grid("spk", "Spikes")), ("Clean-up &amp; before/after", cat_grid("clean", "Cleanup")), ("Pest control", cat_grid("pest", "Pest")), ("Videos", cat_grid("vid", "Videos"))]
menu = "".join(c.el("e-tab", f"Tab {i}", c.el("e-paragraph", f"Tab {i} label", config={"paragraph": l}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; white-space: nowrap;"),
    style="width: auto; padding: 10px 16px; border-radius: 6px; border-width: 0px; background-color: var(--aa-light); color: var(--aa-ink); transition: all 0.3s; &:hover { background-color: #FFF1EA; color: var(--aa-orange); } &:selected { background-color: var(--aa-navy); color: var(--aa-white); }") for i, (l, _) in enumerate(tabs))
content = "".join(c.el("e-tab-content", f"Tab {i} content", body, style="padding: 0px;") for i, (_, body) in enumerate(tabs))
gallery = c.el("e-tabs", "Gallery filters", c.el("e-tabs-menu", "Filter menu", menu, style="display: flex; flex-direction: row; flex-wrap: wrap; gap: 10px; padding: 0px;") + c.el("e-tabs-content-area", "Filter content", content, style="padding: 0px;"),
    config={"default-active-tab": 0}, style="gap: 32px;")
print(c.build(pid, section(c, "Gallery", gallery, pad="80px 20px 120px 20px")).get("success"))
c = Comp(); print(c.build(pid, cta_band(c, "Want the same result at your property?", "Book a free inspection — we’ll recommend netting, spikes or both.")).get("success"))
print(publish(pid))
pages = json.load(open("pages.json")); pages["gallery"] = pid; json.dump(pages, open("pages.json", "w"))
