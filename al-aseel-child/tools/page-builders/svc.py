"""Service page template (Bird Net / Spikes / Gel / Wire / Pest / Termite / Cockroach)."""
from lib import *

GALLERY = BASE + "/gallery/"
PLAY = {"value": "fa-solid fa-play", "library": "fa-solid"}

def svc_hero(c, d):
    checks = "".join(c.el("e-flexbox", f"Hero check {i}",
        c.el("e-div-block", f"Hero check {i} tick", c.el("e-svg", f"Hero check {i} icon", config={"svg": CHECK}, style=ICON_SVG), classes=["aa-tick"]) +
        c.el("e-paragraph", f"Hero check {i} text", config={"paragraph": t}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; color: var(--aa-white);"),
        classes=["aa-check-item"], style="gap: 12px;") for i, t in enumerate(d["checks"], 1))
    trail = ""
    crumbs = [("Home", BASE + "/")] + d["crumbs"]
    for i, (label, href) in enumerate(crumbs):
        last = i == len(crumbs) - 1
        cfg = {"paragraph": label}
        if href and not last: cfg["link"] = {"destination": href, "tag": "a"}
        trail += c.el("e-paragraph", f"Crumb {i}", config=cfg, style=f"font-family: var(--aa-font-body); font-size: 14px; font-weight: {600 if last else 500}; color: {'var(--aa-orange)' if last else 'rgba(255,255,255,0.7)'}; &:hover {{ color: var(--aa-white); }}")
        if not last: trail += c.el("e-paragraph", f"Crumb sep {i}", config={"paragraph": "/"}, style="font-family: var(--aa-font-body); font-size: 14px; color: rgba(255,255,255,0.4);")
    content = c.el("e-flexbox", "Hero content",
        c.el("e-flexbox", "Breadcrumb", trail, config={"tag": "nav"}, style="flex-direction: row; flex-wrap: wrap; align-items: center; gap: 10px; padding: 0px;") +
        c.el("e-heading", "Page title", config={"tag": "h1", "title": d["h1"]}, classes=["aa-accent-span"],
             style="font-family: var(--aa-font-display); font-size: 64px; font-weight: 600; line-height: 0.95; letter-spacing: -0.32px; color: var(--aa-white); @media(--tablet) { font-size: 54px; } @media(--mobile) { font-size: 40px; }") +
        c.el("e-paragraph", "Hero intro", config={"paragraph": d["intro"]}, style="font-family: var(--aa-font-body); font-size: 19px; line-height: 1.6; color: rgba(255,255,255,0.82); @media(--mobile) { font-size: 16px; }") +
        c.el("e-flexbox", "Hero checks", checks, style="flex-direction: column; gap: 12px; padding: 0px;") +
        c.el("e-flexbox", "Hero buttons",
            btn(c, "Hero call button", "Call +971 52 777 3198", "tel:+971527773198", "orange", extra="padding: 17px 28px;") +
            btn(c, "Hero WhatsApp button", "WhatsApp us", WA, "outline-light", True, extra="padding: 17px 28px;"),
            style="flex-direction: row; flex-wrap: wrap; gap: 14px; padding: 8px 0px 0px 0px;"),
        style="flex-direction: column; gap: 22px; flex: 1 1 0%; padding: 0px;", inter=anim("slide", "bottom", 900, 100, "load"))
    form = c.el("e-flexbox", "Hero form card",
        c.el("e-heading", "Hero form title", config={"tag": "h2", "title": "Get a free inspection"}, style="font-family: var(--aa-font-display); font-size: 30px; font-weight: 600; color: var(--aa-ink);") +
        c.el("e-paragraph", "Hero form intro", config={"paragraph": "Tell us about the area and we’ll call you back."}, style="font-family: var(--aa-font-body); font-size: 15px; color: var(--aa-muted);") +
        c.el("e-paragraph", "Inspection form (shortcode)", config={"tag": "span", "paragraph": "[aa_inspection_form]"}, style="display: block; width: 100%;") +
        c.el("e-paragraph", "Hero form note", config={"paragraph": "Or send photos on <a href=\"https://wa.me/971527773198\" target=\"_blank\">WhatsApp</a> for a faster quote."}, style="font-family: var(--aa-font-body); font-size: 13px; color: var(--aa-muted); text-align: center; width: 100%;"),
        style="flex-direction: column; gap: 14px; width: 440px; min-width: 440px; padding: 34px; border-radius: 14px; background-color: var(--aa-white); box-shadow: 0px 24px 60px rgba(0,0,0,0.25); @media(--tablet) { width: 100%; min-width: 0px; } @media(--mobile) { padding: 24px 18px; }",
        inter=anim("slide", "right", 900, 300, "load"))
    return c.el("e-flexbox", "Page hero",
        c.el("e-image", "Hero background", config={"image": {"src": {"id": d["hero_img"]}, "size": "large"}}, style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: 0.3; z-index: 0;") +
        c.el("e-div-block", "Hero gradient", style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; z-index: 0; background: linear-gradient(90deg, rgba(0,33,47,0.97) 0%, rgba(1,49,72,0.85) 60%, rgba(1,49,72,0.6) 100%);", decorative=True) +
        c.el("e-flexbox", "Hero inner", content + form, classes=["aa-wrap"], style="position: relative; z-index: 1; display: flex; flex-direction: row; align-items: center; gap: 60px; @media(--tablet) { flex-direction: column; align-items: stretch; gap: 40px; }"),
        config={"tag": "section"}, classes=["aa-section"], style="position: relative; background-color: var(--aa-navy); padding: 70px 20px 90px 20px; @media(--mobile) { padding: 40px 20px 56px 20px; }")

def trust_strip(c, items=(("14+", "Years in Dubai, since 2012", "#013148"), ("5,850+", "Satisfied clients", "#FF5E13"), ("Free", "Site inspection", "#013148"), ("100%", "Areas cleaned before install", "#FF5E13"))):
    cells = ""
    for i, (n, label, color) in enumerate(items):
        b = "border-style: solid; border-color: #E2E8EC; border-width: 0px 0px 0px 1px;" if i else ""
        cells += c.el("e-flexbox", f"Trust {i}",
            c.el("e-heading", f"Trust {i} value", config={"tag": "span", "title": n}, style=f"font-family: var(--aa-font-display); font-size: 44px; font-weight: 600; line-height: 1; color: {color}; @media(--mobile) {{ font-size: 34px; }}") +
            c.el("e-paragraph", f"Trust {i} label", config={"paragraph": label}, style="font-family: var(--aa-font-body); font-size: 15px; font-weight: 500; color: var(--aa-muted);"),
            style=f"flex-direction: column; gap: 4px; padding: {'34px 24px 34px 0px' if i == 0 else '34px 24px 34px 32px'}; {b} @media(--mobile) {{ padding: 22px 10px 22px {'0px' if i % 2 == 0 else '16px'}; border-style: solid; border-color: #E2E8EC; border-width: {'0px' if i == 0 else ('0px 0px 0px 1px' if i == 1 else ('1px 0px 0px 0px' if i == 2 else '1px 0px 0px 1px'))}; }}")
    return c.el("e-flexbox", "Trust strip", c.el("e-grid", "Trust grid", cells, classes=["aa-wrap"],
        style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 0px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); }",
        inter=anim("fade", "bottom", 800)),
        config={"tag": "section"}, style="background-color: var(--aa-white); padding: 0px 20px; border-style: solid; border-color: #E2E8EC; border-width: 0px 0px 1px 0px;")

def area_tile(c, cid, img, kicker, title, i):
    return c.el("e-div-block", cid,
        c.el("e-image", f"{cid} image", config={"image": {"src": {"id": img}, "size": "large"}}, style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover;") +
        c.el("e-div-block", f"{cid} shade", style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; background: linear-gradient(180deg, rgba(0,33,46,0) 40%, rgba(0,33,46,0.85) 100%);", decorative=True) +
        c.el("e-flexbox", f"{cid} caption",
            c.el("e-paragraph", f"{cid} kicker", config={"paragraph": kicker}, classes=["aa-kicker"]) +
            c.el("e-heading", f"{cid} title", config={"tag": "h3", "title": title}, style="font-family: var(--aa-font-display); font-size: 26px; font-weight: 600; color: var(--aa-white);"),
            style="position: absolute; inset-block-end: 24px; inset-inline-start: 24px; width: auto; flex-direction: column; gap: 2px; padding: 0px;  z-index: 2;"),
        style="position: relative; overflow: hidden; height: 300px; padding: 0px; border-radius: 14px; transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 22px 44px rgba(0,20,30,0.22); } @media(--mobile) { height: 220px; }",
        inter=anim("fade", "bottom", 700, (i % 3) * 120))

def areas_section(c, d):
    tiles = "".join(area_tile(c, f"Area {i+1}", img, k, t, i) for i, (img, k, t) in enumerate(d["areas"]))
    return section(c, "Where we install",
        heading_block(c, "Areas", d["areas_eyebrow"], d["areas_title"], width=700, side=side_text(c, "Areas side", d["areas_text"])) +
        c.el("e-grid", "Areas grid", tiles, style="grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(6, auto); gap: 14px; }"),
        bg="var(--aa-light)", pad="120px 20px", inner_style="gap: 44px;")

def why_section(c, d):
    rows = ""
    for i, (t, s) in enumerate(d["benefits"], 1):
        rows += c.el("e-flexbox", f"Benefit {i}",
            c.el("e-div-block", f"Benefit {i} tick", c.el("e-svg", f"Benefit {i} icon", config={"svg": CHECK}, style=ICON_SVG), classes=["aa-tick"]) +
            c.el("e-flexbox", f"Benefit {i} copy",
                c.el("e-heading", f"Benefit {i} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-body); font-size: 18px; font-weight: 700; color: var(--aa-ink);") +
                c.el("e-paragraph", f"Benefit {i} text", config={"paragraph": s}, style="font-family: var(--aa-font-body); font-size: 15px; color: var(--aa-muted);"),
                style="flex-direction: column; gap: 2px; padding: 0px; flex: 1 1 0%;"),
            style=f"flex-direction: row; align-items: center; gap: 16px; padding: 18px 0px; border-style: solid; border-color: #E2E8EC; border-width: {'1px 0px 1px 0px' if i == 1 else '0px 0px 1px 0px'};",
            inter=anim("slide", "right", 600, 100 * i))
    text = c.el("e-flexbox", "Why text",
        eyebrow(c, "Why", d["why_eyebrow"]) + h2(c, "Why title", d["why_title"], 54) +
        c.el("e-paragraph", "Why intro", config={"paragraph": d["why_text"]}, classes=["aa-lead"], style="font-size: 17px;") +
        c.el("e-flexbox", "Benefits", rows, style="flex-direction: column; padding: 0px;"),
        style="flex-direction: column; gap: 24px; flex: 1 1 0%; padding: 0px;")
    photo = c.el("e-image", "Why photo", config={"image": {"src": {"id": d["why_img"]}, "size": "large"}}, classes=["aa-photo"],
        style="width: 520px; min-width: 520px; height: 560px; border-radius: 14px; @media(--tablet) { width: 100%; min-width: 0px; height: 420px; } @media(--mobile) { height: 300px; }",
        inter=anim("slide", "left", 900, 150))
    return section(c, "Why", text + photo, pad="120px 20px",
        inner_style="flex-direction: row; align-items: center; gap: 80px; @media(--tablet) { flex-direction: column; align-items: stretch; gap: 48px; }")

n_tile = [0]
def media_tile(c, name, img, h, kicker=None, caption=None, video=None, big=False, cap_top=False, extra="", mob_h=None):
    n_tile[0] += 1
    kids = c.el("e-image", f"{name} image", config={"image": {"src": {"id": img}, "size": "large"}}, style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover;")
    grad = "linear-gradient(180deg, rgba(0,33,46,0.7) 0%, rgba(0,33,46,0) 40%, rgba(0,33,46,0) 75%, rgba(0,33,46,0.55) 100%)" if cap_top else "linear-gradient(180deg, rgba(0,33,46,0) 45%, rgba(0,33,46,0.75) 100%)"
    kids += c.el("e-div-block", f"{name} shade", style=f"position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; background: {grad};", decorative=True)
    if video:
        size = 84 if big else 52
        kids += c.el("e-div-block", f"{name} play", c.el("e-svg", f"{name} play icon", config={"svg": PLAY}, style=f"width: {30 if big else 16}px; height: {30 if big else 16}px; display: flex; line-height: 0; color: var(--aa-orange); margin: 0px 0px 0px 3px;"),
            style=f"position: absolute; inset-block-start: 50%; inset-inline-start: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; width: {size}px; height: {size}px; border-radius: {size//2}px; padding: 0px; background-color: var(--aa-white); box-shadow: 0px 0px 0px {14 if big else 8}px rgba(255,255,255,0.25), 0px 12px 30px rgba(0,0,0,0.35); z-index: 2;")
        kids += c.el("e-paragraph", f"{name} duration", config={"paragraph": "▶&nbsp; " + video}, style="position: absolute; inset-block-end: 14px; inset-inline-start: 14px; padding: 5px 10px; border-radius: 14px; background-color: rgba(0,0,0,0.6); font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; color: var(--aa-white); z-index: 2;")
    if caption:
        pos = "inset-block-start: 16px; inset-inline-start: 16px;" if cap_top else f"inset-block-end: {58 if (video and big) else 18}px; inset-inline-start: {24 if big else 18}px;"
        kids += c.el("e-flexbox", f"{name} caption",
            c.el("e-paragraph", f"{name} kicker", config={"paragraph": kicker}, style="font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; letter-spacing: 0.48px; text-transform: uppercase; color: var(--aa-orange);") +
            c.el("e-paragraph", f"{name} title", config={"paragraph": caption}, style=f"font-family: var(--aa-font-body); font-size: {22 if big else 16}px; font-weight: 600; color: var(--aa-white); @media(--mobile) {{ font-size: 16px; }}"),
            style=f"position: absolute; {pos} width: auto; flex-direction: column; gap: 2px; padding: 0px; z-index: 2;")
    mh = f" @media(--mobile) {{ height: {mob_h}px; }}" if mob_h else ""
    return c.el("e-div-block", name, kids, config={"tag": "a", "link": {"destination": GALLERY, "tag": "a"}},
        style=f"position: relative; display: block; overflow: hidden; height: {h}px; padding: 0px; border-radius: 12px; transition: all 0.4s; &:hover {{ transform: translateY(-4px); box-shadow: 0px 20px 40px rgba(0,20,30,0.25); }} {extra}{mh}",
        inter=anim("fade", "bottom", 700, (n_tile[0] % 4) * 100))

def steps_block(c, p, items):
    out = ""
    for i, t in enumerate(items, 1):
        out += c.el("e-flexbox", f"{p} step {i}",
            c.el("e-div-block", f"{p} step {i} n", c.el("e-heading", f"{p} step {i} digit", config={"tag": "span", "title": str(i)}, style="font-family: var(--aa-font-display); font-size: 15px; font-weight: 700; color: var(--aa-white); line-height: 1;"),
                 style=f"display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; min-width: 32px; border-radius: 16px; padding: 0px; background-color: {'var(--aa-orange)' if i == 1 else 'var(--aa-navy)'};") +
            c.el("e-paragraph", f"{p} step {i} text", config={"paragraph": t}, style="font-family: var(--aa-font-body); font-size: 15px; font-weight: 600; color: var(--aa-ink); flex: 1 1 0%;"),
            style="flex-direction: row; align-items: center; gap: 14px; padding: 14px 18px 14px 14px; border-radius: 10px; border: 1px solid #E2E8EC; background-color: var(--aa-white);",
            inter=anim("slide", "right", 600, 100 * i))
    return c.el("e-flexbox", f"{p} steps", out, style="flex-direction: column; gap: 10px; flex: 1 1 0%; padding: 0px; @media(--tablet) { width: 100%; }")

def step_cards_section(c, d):
    cards = ""
    for i, (t, s) in enumerate(d["step_cards"], 1):
        cards += c.el("e-flexbox", f"Step card {i}",
            c.el("e-div-block", f"Step card {i} n", c.el("e-heading", f"Step card {i} digit", config={"tag": "span", "title": str(i)}, style="font-family: var(--aa-font-display); font-size: 22px; font-weight: 700; color: var(--aa-white); line-height: 1;"),
                 style=f"display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; min-width: 48px; border-radius: 24px; padding: 0px; background-color: {'var(--aa-orange)' if i == 1 else 'var(--aa-navy)'};") +
            c.el("e-heading", f"Step card {i} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-ink);") +
            c.el("e-paragraph", f"Step card {i} text", config={"paragraph": s}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted);"),
            style="flex-direction: column; gap: 14px; padding: 29px 27px; border-radius: 14px; border: 1px solid #E2E8EC; background-color: var(--aa-white); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(1,49,72,0.12); }",
            inter=anim("slide", "bottom", 700, (i - 1) * 120))
    note = c.el("e-flexbox", "Install note",
        c.el("e-div-block", "Install note tick", c.el("e-svg", "Install note icon", config={"svg": CHECK}, style=ICON_SVG), classes=["aa-tick"]) +
        c.el("e-paragraph", "Install note text", config={"paragraph": d["note"]}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 600; color: var(--aa-ink); flex: 1 1 0%;"),
        style="flex-direction: row; align-items: center; gap: 12px; padding: 20px 24px; border-radius: 12px; background-color: #FFF1EA;",
        inter=anim("fade", "bottom", 700))
    head = c.el("e-flexbox", "Install heading",
        eyebrow(c, "Install", d["install_eyebrow"]) +
        c.el("e-heading", "Install title", config={"tag": "h2", "title": d["install_title"]}, classes=["aa-h2"], style="font-size: 48px; line-height: 1; @media(--mobile) { font-size: 34px; }") +
        c.el("e-paragraph", "Install text", config={"paragraph": d["install_text"]}, classes=["aa-lead"], style="font-size: 17px; max-width: 760px;"),
        style="flex-direction: column; gap: 16px; padding: 0px;", inter=anim("fade", "bottom", 800))
    return section(c, "Installation", head +
        c.el("e-grid", "Step cards", cards, style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(4, auto); }") + note,
        bg="var(--aa-light)", pad="120px 20px", inner_style="gap: 36px;")

def install_section(c, d):
    if d.get("step_cards"):
        return step_cards_section(c, d)
    intro = c.el("e-flexbox", "Install intro",
        c.el("e-flexbox", "Install intro text",
            eyebrow(c, "Install", d["install_eyebrow"]) +
            c.el("e-heading", "Install title", config={"tag": "h2", "title": d["install_title"]}, classes=["aa-h2"], style="font-size: 48px; line-height: 1; @media(--mobile) { font-size: 34px; }") +
            c.el("e-paragraph", "Install text", config={"paragraph": d["install_text"]}, classes=["aa-lead"], style="font-size: 17px;"),
            style="flex-direction: column; gap: 16px; width: 620px; padding: 0px; @media(--tablet) { width: 100%; }") +
        steps_block(c, "Install", d["steps"]),
        style="flex-direction: row; align-items: flex-end; gap: 60px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 24px; }")
    media = d.get("media", "")
    if media == "net":
        media_html = c.el("e-flexbox", "Media row 1",
            media_tile(c, "Featured video", 89, 440, "Watch · Bird netting", "Rooftop &amp; AC area installation", "0:44", big=True, extra="flex: 1 1 0%;", mob_h=260) +
            c.el("e-flexbox", "Media side", media_tile(c, "Villa rooftop", 53, 210, "Photo", "Villa rooftop, Dubai", mob_h=200) + media_tile(c, "Plant area video", 90, 210, "Video", "Plant area netting", "0:14", cap_top=True, mob_h=200),
                 style="flex-direction: column; gap: 20px; width: 400px; min-width: 400px; padding: 0px; @media(--tablet) { width: 100%; min-width: 0px; flex-direction: row; } @media(--mobile) { flex-direction: column; }"),
            style="flex-direction: row; gap: 20px; padding: 0px; @media(--tablet) { flex-direction: column; }") + \
            c.el("e-grid", "Media row 2", media_tile(c, "Wide video", 91, 200, video="0:17", mob_h=160) + media_tile(c, "AC area photo", 74, 200, mob_h=160) + media_tile(c, "Warehouse video", 92, 200, video="0:27", mob_h=160) + media_tile(c, "Solar video", 93, 200, video="0:36", mob_h=160),
                 style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); gap: 12px; }")
    elif media == "spikes":
        grid = c.el("e-grid", "Spikes media grid",
            media_tile(c, "Apartment", 54, 310, "Photo", "Apartment building", mob_h=200) + media_tile(c, "School", 95, 310, "Photo", "School, Dubai", mob_h=200) +
            media_tile(c, "Villa", 96, 310, "Photo", "Villa, Dubai", mob_h=200) + media_tile(c, "Arched windows", 97, 310, "Photo", "Arched windows", mob_h=200) +
            media_tile(c, "Parapet", 98, 310, "Photo", "Villa parapet", mob_h=200) + media_tile(c, "Pole video", 99, 310, "Video", "Spikes installation", "0:16", cap_top=True, mob_h=200),
            style="flex: 1 1 0%; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); gap: 20px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, auto); gap: 12px; }")
        media_html = c.el("e-flexbox", "Media row",
            media_tile(c, "Facade featured", 94, 640, "Bird spikes", "High-rise façade, cradle access", big=True, extra="width: 400px; min-width: 400px; @media(--tablet) { width: 100%; min-width: 0px; height: 420px; }", mob_h=380) + grid,
            style="flex-direction: row; gap: 20px; padding: 0px; @media(--tablet) { flex-direction: column; }")
    elif isinstance(media, list) and media:
        media_html = photo_strip(c, "Install", media, 260)
    else:
        media_html = ""
    return section(c, "Installation", intro + media_html, bg="var(--aa-light)", pad="120px 20px", inner_style="gap: 28px;")

def other_section(c, d):
    cards = ""
    for i, (icon, t, s, href) in enumerate(d["others"]):
        cards += c.el("e-flexbox", f"Other {i+1}",
            c.el("e-div-block", f"Other {i+1} badge", c.el("e-image", f"Other {i+1} icon", config={"image": {"src": {"id": icon}, "size": "full"}}, style="width: 48px; height: 48px;"),
                 style="display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; min-width: 64px; border-radius: 12px; padding: 8px; background-color: #FFF1EA;") +
            c.el("e-heading", f"Other {i+1} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 26px; font-weight: 600; color: var(--aa-ink);") +
            c.el("e-paragraph", f"Other {i+1} text", config={"paragraph": s}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted);") +
            c.el("e-paragraph", f"Other {i+1} link", config={"paragraph": "Learn more &nbsp;→"}, classes=["aa-link"], style="font-size: 15px;"),
            config={"tag": "a", "link": {"destination": href, "tag": "a"}},
            style="flex-direction: column; gap: 14px; padding: 28px; border-radius: 14px; background-color: var(--aa-white); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 24px 48px rgba(0,0,0,0.3); }",
            inter=anim("slide", "bottom", 700, i * 120))
    n = len(d["others"])
    return section(c, "Other solutions",
        heading_block(c, "Other", d["others_eyebrow"], d["others_title"], dark=True, size=50) +
        c.el("e-grid", "Other cards", cards, style=f"grid-template-columns: repeat({n}, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) {{ grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat({n}, auto); }}"),
        bg="var(--aa-navy)", pad="120px 20px", extra_children=texture(c, "Other"), style_extra="overflow: hidden;", inner_style="gap: 44px;")

def faq_cards(c, d):
    cards = ""
    for i, (q, a) in enumerate(d["faqs"], 1):
        cards += c.el("e-flexbox", f"FAQ {i}",
            c.el("e-heading", f"FAQ {i} question", config={"tag": "h3", "title": q}, style="font-family: var(--aa-font-body); font-size: 18px; font-weight: 700; line-height: 1.35; color: var(--aa-ink); padding: 0px 0px 0px 12px; border-style: solid; border-color: #FF5E13; border-width: 0px 0px 0px 4px;") +
            c.el("e-paragraph", f"FAQ {i} answer", config={"paragraph": a}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted);"),
            style="flex-direction: column; gap: 10px; padding: 24px 26px 26px 26px; border-radius: 12px; background-color: var(--aa-light); transition: all 0.3s; &:hover { box-shadow: 0px 14px 30px rgba(1,49,72,0.1); }",
            inter=anim("fade", "bottom", 700, (i % 2) * 120))
    rows = (len(d["faqs"]) + 1) // 2
    return section(c, "FAQ",
        heading_block(c, "FAQ", "FAQ", d["faq_title"], size=50) +
        c.el("e-grid", "FAQ grid", cards, style=f"grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat({rows}, auto); gap: 20px; padding: 0px; @media(--mobile) {{ grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat({len(d['faqs'])}, auto); }}"),
        pad="120px 20px", inner_style="gap: 40px;")

def build_service(d, extra_after_install=None):
    pid = new_page(d["title"], d["slug"])
    print("page", d["slug"], pid)
    parts = []
    for fn in (svc_hero, lambda c, d: trust_strip(c), areas_section, why_section, install_section):
        c = Comp(); parts.append((c, fn(c, d)))
    if extra_after_install:
        for fn in extra_after_install:
            c = Comp(); parts.append((c, fn(c, d)))
    for fn in (other_section, faq_cards):
        c = Comp(); parts.append((c, fn(c, d)))
    c = Comp(); parts.append((c, cta_band(c, d["cta"])))
    print(build_all(pid, parts))
    print(publish(pid))
    return pid
