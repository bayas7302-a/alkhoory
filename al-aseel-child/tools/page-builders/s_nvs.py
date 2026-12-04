import os
from mcp import *
c = Comp()
def card(p, img, kicker, title, text, items):
    rows = "".join(c.el("e-flexbox", f"{p} row {i}",
        c.el("e-div-block", f"{p} tick {i}", c.el("e-svg", f"{p} icon {i}", config={"svg": CHECK}, style=ICON_SVG), classes=["aa-tick"], style="background-color: var(--aa-navy);") +
        c.el("e-paragraph", f"{p} text {i}", config={"paragraph": t}, style="font-family: var(--aa-font-body); font-size: 16px; font-weight: 500; color: var(--aa-ink);"),
        classes=["aa-check-item"]) for i, t in enumerate(items, 1))
    return c.el("e-flexbox", f"{p} card",
        c.el("e-image", f"{p} photo", config={"image": {"src": {"id": img}, "size": "large"}}, style="width: 230px; min-width: 230px; height: auto; object-fit: cover; align-self: stretch; @media(--mobile) { width: 100%; min-width: 0px; height: 200px; }") +
        c.el("e-flexbox", f"{p} body",
            c.el("e-paragraph", f"{p} kicker", config={"paragraph": kicker}, classes=["aa-kicker"]) +
            c.el("e-heading", f"{p} title", config={"tag": "h3", "title": title}, style="font-family: var(--aa-font-display); font-size: 40px; font-weight: 600; line-height: 1; color: var(--aa-ink);") +
            c.el("e-paragraph", f"{p} intro", config={"paragraph": text}, classes=["aa-body"]) +
            c.el("e-flexbox", f"{p} list", rows, style="flex-direction: column; gap: 12px; padding: 8px 0px 0px 0px;"),
            style="flex-direction: column; gap: 16px; flex: 1 1 0%; padding: 36px 34px; @media(--mobile) { padding: 24px 20px; }"),
        style="flex-direction: row; flex: 1 1 0%; padding: 0px; border-radius: 12px; overflow: hidden; background-color: var(--aa-white); transition: all 0.4s; &:hover { transform: translateY(-6px); box-shadow: 0px 24px 48px rgba(0,0,0,0.3); } @media(--mobile) { flex-direction: column; }",
        inter=anim("slide", "left" if p == "Netting" else "right", 900, 100 if p == "Netting" else 250))
xml = c.el("e-flexbox", "Netting vs spikes",
    c.el("e-image", "NvS texture", config={"image": {"src": {"id": 9}, "size": "large"}}, style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: 0.07; z-index: 0;") +
    c.el("e-flexbox", "NvS inner",
        c.el("e-flexbox", "NvS heading row",
            c.el("e-flexbox", "NvS heading left", eyebrow(c, "NvS", "Bird control specialists") +
                 c.el("e-heading", "NvS title", config={"tag": "h2", "title": "Bird netting or bird spikes? We’ll recommend the right fit."}, classes=["aa-h2"], style="font-size: 60px; line-height: 0.98; color: var(--aa-white); @media(--tablet) { font-size: 48px; } @media(--mobile) { font-size: 36px; }"),
                 style="flex-direction: column; gap: 20px; width: 640px; padding: 0px; @media(--tablet) { width: 100%; }") +
            c.el("e-paragraph", "NvS intro", config={"paragraph": "Both stop bird problems, but they work differently. During the free inspection we check your property and advise netting, spikes, or a combination."}, style="font-family: var(--aa-font-body); font-size: 18px; line-height: 1.6; color: rgba(255,255,255,0.75); width: 460px; @media(--tablet) { width: 100%; } @media(--mobile) { font-size: 16px; }"),
            style="flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 40px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 20px; }", inter=anim("fade", "bottom", 800)) +
        c.el("e-flexbox", "NvS compare",
            card("Netting", 76, "Keeps birds out of an area", "Bird Netting", "A strong, discreet net forms a physical barrier that stops birds entering protected spaces.", ["Balconies and terraces", "Rooftops, AC and plant areas", "Warehouses and loading bays", "Solar panel areas", "Opening sections for maintenance access"]) +
            card("Spikes", 77, "Stops birds landing and perching", "Bird Spikes", "Spikes are fixed on selected surfaces and edges so pigeons cannot land, perch or nest there.", ["Window ledges and sills", "Parapet walls and building edges", "Beams, pipes and signboards", "Full runs or selected sections", "Humane: birds are deterred, never harmed"]),
            style="flex-direction: row; gap: 24px; padding: 0px; align-items: stretch; @media(--tablet) { flex-direction: column; }") +
        c.el("e-flexbox", "Maintenance strip",
            c.el("e-flexbox", "Maintenance copy", c.el("e-heading", "Maintenance title", config={"tag": "h3", "title": "Already have a bird net?"}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-white);") +
                 c.el("e-paragraph", "Maintenance text", config={"paragraph": "We also clean, maintain and repair existing bird netting."}, style="font-family: var(--aa-font-body); font-size: 16px; color: rgba(255,255,255,0.75);"), style="flex-direction: column; gap: 4px; padding: 0px; width: auto;") +
            c.el("e-button", "Maintenance button", config={"text": "Ask about maintenance &nbsp;→", "link": {"destination": "/alaseel/contact-us/#free-inspection", "tag": "a"}}, classes=["aa-btn", "aa-btn-orange"]),
            style="flex-direction: row; justify-content: space-between; align-items: center; gap: 24px; padding: 26px 32px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.12); background-color: rgba(255,255,255,0.06); @media(--mobile) { flex-direction: column; align-items: flex-start; padding: 22px 20px; }", inter=anim("fade", "bottom", 800)),
        classes=["aa-wrap"], style="position: relative; z-index: 1; display: flex; flex-direction: column; gap: 56px; @media(--mobile) { gap: 36px; }"),
    config={"tag": "section"}, classes=["aa-section"], style="position: relative; overflow: hidden; background-color: var(--aa-navy); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
