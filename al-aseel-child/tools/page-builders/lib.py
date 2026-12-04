"""Shared section builders for Al Aseel inner pages (Elementor atomic elements)."""
from mcp import *
import json, os, time

HERO_TEXTURE = 9
BASE = "/alaseel"
WA = "https://wa.me/971527773198"
INSPECT = BASE + "/contact-us/#free-inspection"

def new_page(title, slug):
    r = call("elementor-create-page", {"title": title, "template": "elementor_header_footer", "hide_title": True})
    pid = r["id"]
    import urllib.request
    req = urllib.request.Request(f"https://soharon.co.uk/alaseel/wp-json/wp/v2/pages/{pid}", data=json.dumps({"slug": slug}).encode(),
        headers={"Authorization": AUTH, "Content-Type": "application/json"}, method="POST")
    urllib.request.urlopen(req, timeout=60).read()
    return pid

def section(c, name, inner, bg="var(--aa-white)", pad="130px 20px", extra_children="", style_extra="", inner_style="", dark=False):
    return c.el("e-flexbox", name,
        extra_children + c.el("e-flexbox", f"{name} inner", inner, classes=["aa-wrap"],
            style="position: relative; z-index: 1; display: flex; flex-direction: column; gap: 48px; @media(--mobile) { gap: 32px; } " + inner_style),
        config={"tag": "section"}, classes=["aa-section"],
        style=f"position: relative; background-color: {bg}; padding: {pad}; @media(--tablet) {{ padding: 90px 24px; }} @media(--mobile) {{ padding: 64px 20px; }} {style_extra}")

def texture(c, name, opacity=0.07):
    return c.el("e-image", f"{name} texture", config={"image": {"src": {"id": HERO_TEXTURE}, "size": "large"}},
        style=f"position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: {opacity}; z-index: 0;")

def h2(c, cid, text, size=54, color="var(--aa-ink)", center=False, tag="h2", extra=""):
    al = "text-align: center;" if center else ""
    return c.el("e-heading", cid, config={"tag": tag, "title": text}, classes=["aa-h2"],
        style=f"font-size: {size}px; line-height: 1; color: {color}; {al} @media(--tablet) {{ font-size: {min(size, 46)}px; }} @media(--mobile) {{ font-size: {min(size, 36)}px; }} {extra}")

def heading_block(c, p, eyebrow_text, title, center=False, dark=False, size=54, intro=None, side=None, width=None):
    col = "var(--aa-white)" if dark else "var(--aa-ink)"
    inner = eyebrow(c, p, eyebrow_text) + h2(c, f"{p} title", title, size, col, center)
    if intro and not side:
        inner += c.el("e-paragraph", f"{p} intro", config={"paragraph": intro}, classes=["aa-lead"],
                      style=("text-align: center; max-width: 720px;" if center else "max-width: 760px;") + (" color: rgba(255,255,255,0.75);" if dark else ""))
    w = f"width: {width}px; @media(--tablet) {{ width: 100%; }}" if width else ""
    block = c.el("e-flexbox", f"{p} heading", inner,
        style=f"flex-direction: column; gap: 16px; padding: 0px; align-items: {'center' if center else 'flex-start'}; {w}")
    if side:
        block = c.el("e-flexbox", f"{p} heading row", block + side,
            style="flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 40px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 20px; }")
    c.inter[f"{p} heading row" if side else f"{p} heading"] = anim("fade", "bottom", 800)
    return block

def side_text(c, cid, text, dark=False, width=420):
    return c.el("e-paragraph", cid, config={"paragraph": text}, classes=["aa-lead"],
        style=f"width: {width}px; @media(--tablet) {{ width: 100%; }}" + (" color: rgba(255,255,255,0.75);" if dark else ""))

def btn(c, cid, text, href, kind="orange", blank=False, extra=""):
    cls = {"orange": ["aa-btn", "aa-btn-orange"], "navy": ["aa-btn", "aa-btn-navy"], "outline-dark": ["aa-btn", "aa-btn-outline-dark"], "outline-light": ["aa-btn", "aa-btn-outline-light"]}[kind]
    return c.el("e-button", cid, config={"text": text, "link": {"destination": href, "tag": "a", "isTargetBlank": blank}}, classes=cls, style=extra or None)

def page_hero(c, crumbs, title, intro, extra="", title_width=900, bg_img=None, bg_opacity=0.3, buttons=None):
    trail = ""
    for i, (label, href) in enumerate(crumbs):
        last = i == len(crumbs) - 1
        cfg = {"paragraph": label}
        if href and not last: cfg["link"] = {"destination": href, "tag": "a"}
        trail += c.el("e-paragraph", f"Crumb {i}", config=cfg,
            style=f"font-family: var(--aa-font-body); font-size: 14px; font-weight: {600 if last else 500}; color: {'var(--aa-orange)' if last else 'rgba(255,255,255,0.7)'}; &:hover {{ color: var(--aa-white); }}")
        if not last:
            trail += c.el("e-paragraph", f"Crumb sep {i}", config={"paragraph": "/"}, style="font-family: var(--aa-font-body); font-size: 14px; color: rgba(255,255,255,0.4);")
    body = c.el("e-flexbox", "Page hero body",
        c.el("e-flexbox", "Breadcrumb", trail, config={"tag": "nav"}, style="flex-direction: row; flex-wrap: wrap; align-items: center; gap: 10px; padding: 0px;") +
        c.el("e-heading", "Page title", config={"tag": "h1", "title": title}, classes=["aa-accent-span"],
             style=f"font-family: var(--aa-font-display); font-size: 72px; font-weight: 600; line-height: 0.95; letter-spacing: -0.36px; color: var(--aa-white); max-width: {title_width}px; @media(--tablet) {{ font-size: 58px; }} @media(--mobile) {{ font-size: 42px; }}") +
        (c.el("e-paragraph", "Page intro", config={"paragraph": intro},
             style="font-family: var(--aa-font-body); font-size: 19px; line-height: 1.6; color: rgba(255,255,255,0.8); max-width: 720px; @media(--mobile) { font-size: 16px; }") if intro else "") + extra +
        (c.el("e-flexbox", "Page hero buttons", "".join(btn(c, f"Hero button {i}", t, h, k, h.startswith("https")) for i, (t, h, k) in enumerate(buttons)), style="flex-direction: row; flex-wrap: wrap; gap: 14px; padding: 8px 0px 0px 0px;") if buttons else ""),
        classes=["aa-wrap"], style="position: relative; z-index: 1; display: flex; flex-direction: column; gap: 20px;",
        inter=anim("slide", "bottom", 900, 100, "load"))
    return c.el("e-flexbox", "Page hero",
        (c.el("e-image", "Page hero background", config={"image": {"src": {"id": bg_img}, "size": "large"}}, style=f"position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: {bg_opacity}; z-index: 0;") if bg_img else texture(c, "Page hero", 0.1)) +
        c.el("e-div-block", "Page hero gradient", style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; z-index: 0; background: linear-gradient(90deg, rgba(0,33,47,0.95) 0%, rgba(1,49,72,0.55) 100%);", decorative=True) +
        body,
        config={"tag": "section"}, classes=["aa-section"],
        style="position: relative; background-color: var(--aa-navy); padding: 80px 20px 90px 20px; @media(--mobile) { padding: 48px 20px 56px 20px; }")

def stats_band(c, p="Stats", bg="var(--aa-light)"):
    data = [(5850, "+", "Satisfied clients", "#013148"), (14, "+", "Years of experience · since 2012", "#FF5E13"), (3050, "+", "Projects completed", "#013148"), (None, "24/7", "Team support", "#FF5E13")]
    cells = ""
    for i, (n, suf, label, color) in enumerate(data):
        border = "border-style: solid; border-color: #E2E8EC; border-width: 0px 0px 0px 1px;" if i else ""
        mob_border = {0: "", 1: "border-width: 0px 0px 0px 1px;", 2: "border-width: 1px 0px 0px 0px;", 3: "border-width: 1px 0px 0px 1px;"}[i]
        pad = "44px 32px 44px 0px" if i == 0 else "44px 32px 44px 40px"
        mpad = "28px 12px 28px 0px" if i in (0, 2) else "28px 0px 28px 20px"
        if n is None:
            num = c.el("e-heading", f"{p} {i} number", config={"tag": "span", "title": suf}, style=f"font-family: var(--aa-font-display); font-size: 56px; font-weight: 600; line-height: 1; color: {color}; @media(--mobile) {{ font-size: 40px; }}")
        else:
            num = c.el("counter", f"{p} {i} counter", config={"starting_number": 0, "ending_number": n, "suffix": suf, "duration": 1800, "thousand_separator": True, "title": ""},
                       style=f"font-family: Barlow Condensed; font-size: 56px; font-weight: 600; line-height: 1; color: {color}; text-align: left; @media(--mobile) {{ font-size: 40px; }}")
        cells += c.el("e-flexbox", f"{p} {i}", num + c.el("e-paragraph", f"{p} {i} label", config={"paragraph": label}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; line-height: 1.4; color: var(--aa-muted);"),
            style=f"flex-direction: column; gap: 6px; padding: {pad}; {border} @media(--mobile) {{ padding: {mpad}; border-style: solid; border-color: #E2E8EC; {mob_border} }}")
    return c.el("e-flexbox", p, c.el("e-grid", f"{p} grid", cells, classes=["aa-wrap"],
        style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 0px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); }",
        inter=anim("fade", "bottom", 800)),
        config={"tag": "section"}, style=f"background-color: {bg}; padding: 0px 20px; border-style: solid; border-color: #E2E8EC; border-width: 0px 0px 1px 0px;")

def cta_band(c, title="Book your free inspection", text="Call or WhatsApp +971 52 777 3198 — we usually reply the same day.", p="CTA band"):
    return c.el("e-flexbox", p,
        c.el("e-flexbox", f"{p} inner",
            c.el("e-flexbox", f"{p} copy",
                c.el("e-heading", f"{p} title", config={"tag": "h2", "title": title}, style="font-family: var(--aa-font-display); font-size: 48px; font-weight: 600; line-height: 1.05; color: var(--aa-white); @media(--mobile) { font-size: 34px; }") +
                c.el("e-paragraph", f"{p} text", config={"paragraph": text}, style="font-family: var(--aa-font-body); font-size: 18px; font-weight: 500; color: rgba(255,255,255,0.92);"),
                style="flex-direction: column; gap: 8px; padding: 0px; width: auto;") +
            c.el("e-flexbox", f"{p} buttons",
                btn(c, f"{p} WhatsApp", "WhatsApp us &nbsp;→", WA, "navy", True) +
                c.el("e-button", f"{p} Call", config={"text": "Call now", "link": {"destination": "tel:+971527773198", "tag": "a"}}, classes=["aa-btn", "aa-btn-outline-light"], style="border-color: rgba(255,255,255,0.8);"),
                style="flex-direction: row; flex-wrap: wrap; gap: 12px; padding: 0px; width: auto;"),
            classes=["aa-wrap"], style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; gap: 30px; @media(--tablet) { flex-direction: column; align-items: flex-start; }",
            inter=anim("fade", "bottom", 800)),
        config={"tag": "section"}, style="background-color: var(--aa-orange); padding: 70px 20px; @media(--mobile) { padding: 52px 20px; }")

def service_row(c, cid, icon_id, label, href, extra=""):
    return c.el("e-flexbox", cid,
        c.el("e-div-block", f"{cid} badge", c.el("e-image", f"{cid} icon", config={"image": {"src": {"id": icon_id}, "size": "full"}}, style="width: 40px; height: 40px;"),
             style="display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; min-width: 52px; border-radius: 10px; padding: 6px; background-color: #FFF1EA;") +
        c.el("e-heading", f"{cid} label", config={"tag": "h3", "title": label}, style="font-family: var(--aa-font-display); font-size: 20px; font-weight: 600; color: var(--aa-ink); flex: 1 1 0%;") +
        c.el("e-paragraph", f"{cid} arrow", config={"paragraph": "→"}, style="font-family: var(--aa-font-body); font-size: 18px; font-weight: 700; color: var(--aa-orange); transition: all 0.3s;"),
        config={"tag": "a", "link": {"destination": href, "tag": "a"}},
        style="flex-direction: row; align-items: center; gap: 16px; padding: 14px 16px 14px 14px; border-radius: 10px; background-color: var(--aa-white); transition: all 0.3s; &:hover { transform: translateX(6px); box-shadow: 0px 12px 26px rgba(0,20,30,0.14); } " + extra)

def photo_strip(c, p, ids, h=300):
    tiles = "".join(c.el("e-image", f"{p} photo {i+1}", config={"image": {"src": {"id": x}, "size": "large"}}, classes=["aa-photo"],
        style=f"width: 100%; height: {h}px; border-radius: 12px; transition: all 0.4s; &:hover {{ transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(0,20,30,0.2); }} @media(--mobile) {{ height: 180px; }}",
        inter=anim("fade", "bottom", 700, i * 100)) for i, x in enumerate(ids))
    n = len(ids)
    return c.el("e-grid", f"{p} photos", tiles,
        style=f"grid-template-columns: repeat({n}, 1fr); grid-template-rows: repeat(1, auto); gap: 16px; padding: 0px; @media(--tablet) {{ grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); }} @media(--mobile) {{ grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat({(n+1)//2}, auto); gap: 12px; }}")

def tick_list(c, p, items, navy=False, text_style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; color: var(--aa-ink);", gap=12):
    out = ""
    for i, t in enumerate(items, 1):
        out += c.el("e-flexbox", f"{p} {i}",
            c.el("e-div-block", f"{p} {i} tick", c.el("e-svg", f"{p} {i} icon", config={"svg": CHECK}, style=ICON_SVG), classes=["aa-tick"],
                 style="background-color: var(--aa-navy);" if navy else None) +
            c.el("e-paragraph", f"{p} {i} text", config={"paragraph": t}, style=text_style + " flex: 1 1 0%;"),
            classes=["aa-check-item"], style="width: 100%;")
    return c.el("e-flexbox", f"{p} list", out, style=f"flex-direction: column; gap: {gap}px; padding: 0px;")

def publish(pid):
    return call("elementor-publish-document", {"post_id": pid}).get("status")

def build_all(pid, parts):
    """parts: list of (Comp, xml). Appends each section in order."""
    out = []
    for c, xml in parts:
        for i in range(3):
            try:
                r = c.build(pid, xml); break
            except Exception as e:
                print("retry", e); time.sleep(4)
        out.append((r.get("success"), r.get("warnings")))
    return out
