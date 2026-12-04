import os
from mcp import *
c = Comp()
GALLERY = "/alaseel/gallery/"
PLAY = {"value": "fa-solid fa-play", "library": "fa-solid"}
n = [0]
def tile(name, img, h, kicker=None, caption=None, video=None, big=False, cap_top=False, extra="", mob_h=None):
    n[0] += 1
    kids = c.el("e-image", f"{name} image", config={"image": {"src": {"id": img}, "size": "large"}},
                style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover;")
    grad = "linear-gradient(180deg, rgba(0,33,46,0.7) 0%, rgba(0,33,46,0) 40%, rgba(0,33,46,0) 75%, rgba(0,33,46,0.55) 100%)" if cap_top else "linear-gradient(180deg, rgba(0,33,46,0) 45%, rgba(0,33,46,0.75) 100%)"
    kids += c.el("e-div-block", f"{name} shade", style=f"position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; background: {grad};", decorative=True)
    if video:
        size = 84 if big else 52
        kids += c.el("e-div-block", f"{name} play",
            c.el("e-svg", f"{name} play icon", config={"svg": PLAY}, style=f"width: {30 if big else 16}px; height: {30 if big else 16}px; display: flex; line-height: 0; color: var(--aa-orange); margin: 0px 0px 0px 3px;"),
            style=f"position: absolute; inset-block-start: 50%; inset-inline-start: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; width: {size}px; height: {size}px; border-radius: {size//2}px; padding: 0px; background-color: var(--aa-white); box-shadow: 0px 0px 0px {14 if big else 8}px rgba(255,255,255,0.25), 0px 12px 30px rgba(0,0,0,0.35); z-index: 2;")
        kids += c.el("e-flexbox", f"{name} duration",
            c.el("e-svg", f"{name} duration icon", config={"svg": PLAY}, style="width: 9px; height: 9px; display: flex; line-height: 0; color: var(--aa-white);") +
            c.el("e-paragraph", f"{name} duration text", config={"paragraph": video}, style="font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; color: var(--aa-white);"),
            style="position: absolute; inset-block-end: 14px; inset-inline-start: 14px; width: auto; flex-direction: row; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 14px; background-color: rgba(0,0,0,0.6); z-index: 2;")
    if caption:
        pos = "inset-block-start: 16px; inset-inline-start: 16px;" if cap_top else (f"inset-block-end: {58 if (video and big) else 18}px; inset-inline-start: {24 if big else 18}px;")
        kids += c.el("e-flexbox", f"{name} caption",
            c.el("e-paragraph", f"{name} kicker", config={"paragraph": kicker}, style="font-family: var(--aa-font-body); font-size: 12px; font-weight: 700; letter-spacing: 0.48px; text-transform: uppercase; color: var(--aa-orange);") +
            c.el("e-paragraph", f"{name} title", config={"paragraph": caption}, style=f"font-family: var(--aa-font-body); font-size: {22 if big else 16}px; font-weight: 600; color: var(--aa-white); @media(--mobile) {{ font-size: 16px; }}"),
            style=f"position: absolute; {pos} width: auto; flex-direction: column; gap: 2px; padding: 0px; z-index: 2;")
    mh = f" @media(--mobile) {{ height: {mob_h}px; }}" if mob_h else ""
    return c.el("e-div-block", name, kids, config={"tag": "a", "link": {"destination": GALLERY, "tag": "a"}},
        style=f"position: relative; display: block; overflow: hidden; height: {h}px; padding: 0px; border-radius: 12px; transition: all 0.4s; &:hover {{ transform: translateY(-4px); box-shadow: 0px 20px 40px rgba(0,20,30,0.25); }} {extra}{mh}",
        inter=anim("fade", "bottom", 700, (n[0] % 4) * 100))

def steps(prefix, items):
    out = ""
    for i, t in enumerate(items, 1):
        out += c.el("e-flexbox", f"{prefix} step {i}",
            c.el("e-div-block", f"{prefix} step {i} n", c.el("e-heading", f"{prefix} step {i} digit", config={"tag": "span", "title": str(i)}, style="font-family: var(--aa-font-display); font-size: 15px; font-weight: 700; color: var(--aa-white); line-height: 1;"),
                 style=f"display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; min-width: 32px; border-radius: 16px; padding: 0px; background-color: {'var(--aa-orange)' if i == 1 else 'var(--aa-navy)'};") +
            c.el("e-paragraph", f"{prefix} step {i} text", config={"paragraph": t}, style="font-family: var(--aa-font-body); font-size: 15px; font-weight: 600; color: var(--aa-ink); flex: 1 1 0%;"),
            style="flex-direction: row; align-items: center; gap: 14px; padding: 14px 18px 14px 14px; border-radius: 10px; border: 1px solid #E2E8EC; background-color: var(--aa-white);",
            inter=anim("slide", "right", 600, 100 * i))
    return c.el("e-flexbox", f"{prefix} steps", out, style="flex-direction: column; gap: 10px; flex: 1 1 0%; padding: 0px; @media(--tablet) { width: 100%; }")

def intro(prefix, eb, title, text, step_items):
    return c.el("e-flexbox", f"{prefix} intro",
        c.el("e-flexbox", f"{prefix} intro text",
            eyebrow(c, prefix, eb) +
            c.el("e-heading", f"{prefix} title", config={"tag": "h3", "title": title}, classes=["aa-h2"], style="font-size: 48px; line-height: 1; @media(--mobile) { font-size: 34px; }") +
            c.el("e-paragraph", f"{prefix} text", config={"paragraph": text}, classes=["aa-lead"], style="font-size: 17px;"),
            style="flex-direction: column; gap: 16px; width: 620px; padding: 0px; @media(--tablet) { width: 100%; }") +
        steps(prefix, step_items),
        style="flex-direction: row; align-items: flex-end; gap: 60px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 24px; }")

# --- Net block
net_row1 = c.el("e-flexbox", "Net row 1",
    tile("Net featured video", 89, 440, "Watch · Bird netting", "Rooftop &amp; AC area installation", "0:44", big=True, extra="flex: 1 1 0%;", mob_h=260) +
    c.el("e-flexbox", "Net side",
        tile("Net villa rooftop", 53, 210, "Photo", "Villa rooftop, Dubai", mob_h=200) +
        tile("Net plant area video", 90, 210, "Video", "Plant area netting", "0:14", cap_top=True, mob_h=200),
        style="flex-direction: column; gap: 20px; width: 400px; min-width: 400px; padding: 0px; @media(--tablet) { width: 100%; min-width: 0px; flex-direction: row; } @media(--mobile) { flex-direction: column; }"),
    style="flex-direction: row; gap: 20px; padding: 0px; @media(--tablet) { flex-direction: column; }")
net_row2 = c.el("e-grid", "Net row 2",
    tile("Net wide video", 91, 200, video="0:17", mob_h=160) + tile("Net AC area photo", 74, 200, mob_h=160) +
    tile("Net warehouse video", 92, 200, video="0:27", mob_h=160) + tile("Net solar video", 93, 200, video="0:36", mob_h=160),
    style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); gap: 12px; }")
net_block = c.el("e-flexbox", "Net block",
    intro("Net", "Bird net installation", "How we install bird netting",
          "After a free site inspection, the area is cleaned and sanitized. Our team then fixes the anchor points and a tensioned perimeter wire, and fits the net tight so pigeons cannot find a gap — with opening sections wherever AC or solar maintenance access is needed.",
          ["Inspect &amp; measure the area", "Clean &amp; sanitize surfaces", "Fix anchors &amp; perimeter wire", "Fit and tension the net"]) + net_row1 + net_row2,
    style="flex-direction: column; gap: 28px; padding: 0px;")

# --- Spikes block
sp_grid = c.el("e-grid", "Spikes grid",
    tile("Spikes apartment", 54, 310, "Photo", "Apartment building", mob_h=200) + tile("Spikes school", 95, 310, "Photo", "School, Dubai", mob_h=200) +
    tile("Spikes villa", 96, 310, "Photo", "Villa, Dubai", mob_h=200) + tile("Spikes arched windows", 97, 310, "Photo", "Arched windows", mob_h=200) +
    tile("Spikes parapet", 98, 310, "Photo", "Villa parapet", mob_h=200) + tile("Spikes pole video", 99, 310, "Video", "Spikes installation", "0:16", cap_top=True, mob_h=200),
    style="flex: 1 1 0%; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); gap: 20px; padding: 0px; @media(--mobile) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, auto); gap: 12px; }")
sp_row = c.el("e-flexbox", "Spikes row",
    tile("Spikes featured", 94, 640, "Bird spikes", "High-rise façade, cradle access", big=True, extra="width: 400px; min-width: 400px; @media(--tablet) { width: 100%; min-width: 0px; height: 420px; }", mob_h=380) + sp_grid,
    style="flex-direction: row; gap: 20px; padding: 0px; @media(--tablet) { flex-direction: column; }")
sp_block = c.el("e-flexbox", "Spikes block",
    intro("Spikes", "Bird spikes installation", "How we install bird spikes",
          "We clean the ledges first, then fix the spike strips in continuous runs along parapets, window arches, sills and signboards — so pigeons have nowhere to land. For high-rise buildings our team works safely from cradle access.",
          ["Inspect landing spots", "Clean ledges &amp; surfaces", "Fix spikes in continuous runs", "Final check from every angle"]) + sp_row,
    style="flex-direction: column; gap: 28px; padding: 0px;")

head = c.el("e-flexbox", "Work heading",
    c.el("e-flexbox", "Work heading left",
        eyebrow(c, "Work", "Our work") +
        c.el("e-heading", "Work title", config={"tag": "h2", "title": "Real installations, filmed and photographed on site"}, classes=["aa-h2"],
             style="font-size: 60px; line-height: 0.98; max-width: 720px; @media(--tablet) { font-size: 48px; } @media(--mobile) { font-size: 36px; }"),
        style="flex-direction: column; gap: 18px; padding: 0px; width: auto;") +
    c.el("e-button", "View gallery button", config={"text": "View full gallery &nbsp;→", "link": {"destination": GALLERY, "tag": "a"}}, classes=["aa-btn", "aa-btn-outline-dark"], style="padding: 16px 26px; font-size: 15px;"),
    style="flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 24px; padding: 0px; @media(--mobile) { flex-direction: column; align-items: flex-start; }",
    inter=anim("fade", "bottom", 800))

cta = c.el("e-flexbox", "Work CTA",
    c.el("e-flexbox", "Work CTA copy",
        c.el("e-heading", "Work CTA title", config={"tag": "h3", "title": "Want the same result at your property?"}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-white);") +
        c.el("e-paragraph", "Work CTA text", config={"paragraph": "Book a free inspection — we’ll recommend netting, spikes or both."}, style="font-family: var(--aa-font-body); font-size: 16px; color: rgba(255,255,255,0.75);"),
        style="flex-direction: column; gap: 4px; padding: 0px; width: auto;") +
    c.el("e-button", "Work CTA button", config={"text": "Book a free inspection &nbsp;→", "link": {"destination": "/alaseel/contact-us/#free-inspection", "tag": "a"}}, classes=["aa-btn", "aa-btn-orange"], style="padding: 16px 26px; font-size: 15px;"),
    style="flex-direction: row; justify-content: space-between; align-items: center; gap: 20px; padding: 24px 28px; border-radius: 12px; background-color: var(--aa-navy); @media(--mobile) { flex-direction: column; align-items: flex-start; padding: 22px 20px; }",
    inter=anim("fade", "bottom", 800))

xml = c.el("e-flexbox", "Our work",
    c.el("e-flexbox", "Work inner", head + net_block + sp_block + cta, classes=["aa-wrap"], style="display: flex; flex-direction: column; gap: 80px; @media(--mobile) { gap: 48px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="background-color: var(--aa-light); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
