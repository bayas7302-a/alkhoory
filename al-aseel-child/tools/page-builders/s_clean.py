import os
from mcp import *
c = Comp()
steps = [("Remove", "Old nests, feathers and droppings are cleared safely."),
         ("Wash &amp; sanitize", "Affected surfaces are washed and disinfected."),
         ("Install", "Netting or spikes are fitted to suit your property."),
         ("Final check", "We inspect the work and hand over a clean area.")]
tl = ""
for i, (t, d) in enumerate(steps, 1):
    first = i == 1
    circle_style = ("background-color: var(--aa-orange);" if first else "background-color: var(--aa-white); border: 2px solid #FF5E13;") + " display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; min-width: 44px; border-radius: 22px; padding: 0px;"
    rail = c.el("e-div-block", f"Clean step {i} number", c.el("e-heading", f"Clean step {i} digit", config={"tag": "span", "title": str(i)},
                style=f"font-family: var(--aa-font-display); font-size: 20px; font-weight: 700; color: {'#FFFFFF' if first else '#FF5E13'}; line-height: 1;"), style=circle_style)
    if i < 4:
        rail += c.el("e-div-block", f"Clean step {i} line", style="width: 2px; min-width: 2px; height: 34px; padding: 0px; background-color: rgba(255,94,19,0.3);", decorative=True)
    tl += c.el("e-flexbox", f"Clean step {i}",
        c.el("e-flexbox", f"Clean step {i} rail", rail, style="flex-direction: column; align-items: center; width: auto; padding: 0px;") +
        c.el("e-flexbox", f"Clean step {i} copy",
             c.el("e-heading", f"Clean step {i} title", config={"tag": "h3", "title": t}, classes=["aa-h3"]) +
             c.el("e-paragraph", f"Clean step {i} text", config={"paragraph": d}, style="font-family: var(--aa-font-body); font-size: 16px; line-height: 1.5; color: var(--aa-muted);"),
             style="flex-direction: column; gap: 4px; padding: 8px 0px 0px 0px; flex: 1 1 0%;"),
        style="flex-direction: row; gap: 20px; padding: 0px;", inter=anim("slide", "right", 700, 120 * i))

def tag(cid, text, bg, pos):
    return c.el("e-div-block", cid, c.el("e-paragraph", cid + " text", config={"paragraph": text},
        style="font-family: var(--aa-font-body); font-size: 13px; font-weight: 700; letter-spacing: 0.52px; color: var(--aa-white);"),
        style=f"position: absolute; {pos} width: auto; padding: 8px 14px; border-radius: 6px; background-color: {bg}; z-index: 2;")

visual = c.el("e-div-block", "Clean visual",
    c.el("e-image", "Before photo", config={"image": {"src": {"id": 87}, "size": "large"}}, classes=["aa-photo"],
         style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 380px; height: 520px; @media(--mobile) { width: 78%; height: 360px; }") +
    c.el("e-image", "After photo", config={"image": {"src": {"id": 88}, "size": "large"}}, classes=["aa-photo"],
         style="position: absolute; inset-block-start: 374px; inset-inline-start: 240px; width: 300px; height: 226px; border: 8px solid #FFFFFF; box-shadow: 0px 20px 40px rgba(0,26,38,0.2); z-index: 1; @media(--mobile) { inset-block-start: 250px; inset-inline-start: auto; inset-inline-end: 0px; width: 60%; height: 170px; border-width: 5px; }",
         inter=anim("scale", "", 700, 300)) +
    tag("Before tag", "BEFORE", "var(--aa-navy)", "inset-block-start: 20px; inset-inline-start: 20px;") +
    tag("After tag", "AFTER", "var(--aa-orange)", "inset-block-start: 390px; inset-inline-start: 256px; @media(--mobile) { inset-block-start: 262px; inset-inline-start: auto; inset-inline-end: 12px; }"),
    style="position: relative; width: 540px; min-width: 540px; height: 600px; padding: 0px; @media(--tablet) { width: 100%; min-width: 0px; max-width: 540px; } @media(--mobile) { height: 440px; }",
    inter=anim("slide", "left", 900))

content = c.el("e-flexbox", "Clean content",
    eyebrow(c, "Clean", "Included with every installation") +
    c.el("e-heading", "Clean title", config={"tag": "h2", "title": "We clean and sanitize before we install any net or spike"}, classes=["aa-h2"],
         style="font-size: 60px; line-height: 0.98; @media(--tablet) { font-size: 48px; } @media(--mobile) { font-size: 36px; }") +
    c.el("e-paragraph", "Clean intro", config={"paragraph": "Bird droppings and old nests carry bacteria and damage surfaces. Every Al Aseel bird control job starts with a proper clean-up, so your protection is installed on a clean, hygienic surface."}, classes=["aa-lead"]) +
    c.el("e-flexbox", "Clean timeline", tl, style="flex-direction: column; padding: 12px 0px 0px 0px;"),
    style="flex-direction: column; gap: 24px; flex: 1 1 0%; padding: 0px;")

xml = c.el("e-flexbox", "Clean before install",
    c.el("e-flexbox", "Clean inner", visual + content, classes=["aa-wrap"],
         style="display: flex; flex-direction: row; align-items: center; gap: 90px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 56px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="background-color: var(--aa-white); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
