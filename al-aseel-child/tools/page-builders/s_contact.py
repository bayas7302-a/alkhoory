import os
from mcp import *
import json
ids = json.load(open("icon_ids.json"))
c = Comp()
details = [("Call / WhatsApp", "+971 52 777 3198", "https://wa.me/971527773198"), ("Landline", "+971 4 273 7473", "tel:+97142737473"),
           ("Email", "alaseelservicesuae@gmail.com", "mailto:alaseelservicesuae@gmail.com"), ("Office", "Umm Ramool, Dubai, UAE · P.O. Box 440575", None)]
rows = ""
for i, (lab, val, href) in enumerate(details, 1):
    vcfg = {"paragraph": val}
    if href: vcfg["link"] = {"destination": href, "tag": "a", "isTargetBlank": href.startswith("https")}
    rows += c.el("e-flexbox", f"Contact detail {i}",
        c.el("e-paragraph", f"Contact detail {i} label", config={"paragraph": lab}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; letter-spacing: 0.56px; text-transform: uppercase; color: var(--aa-orange); width: 150px; min-width: 150px;") +
        c.el("e-paragraph", f"Contact detail {i} value", config=vcfg, style="font-family: var(--aa-font-body); font-size: 19px; font-weight: 600; color: var(--aa-white); transition: all 0.3s; &:hover { color: var(--aa-orange); } @media(--mobile) { font-size: 16px; }"),
        style="flex-direction: row; align-items: center; gap: 20px; padding: 0px 0px 14px 0px; border-style: solid; border-color: rgba(255,255,255,0.12); border-width: 0px 0px 1px 0px; @media(--mobile) { flex-direction: column; align-items: flex-start; gap: 4px; }",
        inter=anim("slide", "left", 600, 100 * i))

left = c.el("e-flexbox", "Contact left",
    eyebrow(c, "Contact", "Free site inspection") +
    c.el("e-heading", "Contact title", config={"tag": "h2", "title": "Book your free inspection today"},
         style="font-family: var(--aa-font-display); font-size: 72px; font-weight: 600; line-height: 0.95; letter-spacing: -0.36px; color: var(--aa-white); @media(--tablet) { font-size: 56px; } @media(--mobile) { font-size: 40px; }") +
    c.el("e-paragraph", "Contact intro", config={"paragraph": "Tell us about your bird or pest problem and our team will arrange a visit. Inspection is free for all services."},
         style="font-family: var(--aa-font-body); font-size: 19px; line-height: 1.6; color: rgba(255,255,255,0.78); @media(--mobile) { font-size: 16px; }") +
    c.el("e-flexbox", "Contact details", rows, style="flex-direction: column; gap: 14px; padding: 10px 0px 0px 0px;"),
    style="flex-direction: column; gap: 26px; flex: 1 1 0%; padding: 0px; @media(--tablet) { width: 100%; }",
    inter=anim("fade", "bottom", 800))

form = c.el("e-flexbox", "Quote form card",
    c.el("e-heading", "Form title", config={"tag": "h3", "title": "Request a free inspection"}, style="font-family: var(--aa-font-display); font-size: 30px; font-weight: 600; color: var(--aa-ink);") +
    c.el("e-paragraph", "Form intro", config={"paragraph": "Share a few details and our team will contact you."}, style="font-family: var(--aa-font-body); font-size: 15px; color: var(--aa-muted);") +
    c.el("e-paragraph", "Inspection form (shortcode)", config={"tag": "span", "paragraph": "[aa_inspection_form]"}, style="display: block; width: 100%;"),
    style="flex-direction: column; gap: 16px; width: 520px; min-width: 520px; padding: 40px; border-radius: 12px; background-color: var(--aa-white); box-shadow: 0px 30px 60px rgba(0,0,0,0.25); @media(--tablet) { width: 100%; min-width: 0px; } @media(--mobile) { padding: 26px 20px; }",
    inter=anim("slide", "right", 900, 200))

xml = c.el("e-flexbox", "Contact free inspection",
    c.el("e-image", "Contact background", config={"image": {"src": {"id": ids["contact-bg"]}, "size": "large"}},
         style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; object-fit: cover; opacity: 0.14; z-index: 0;") +
    c.el("e-div-block", "Contact gradient", style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 100%; height: 100%; padding: 0px; z-index: 0; background: linear-gradient(90deg, rgba(0,33,47,0.96) 0%, rgba(1,49,72,0.7) 100%);", decorative=True) +
    c.el("e-flexbox", "Contact inner", left + form, classes=["aa-wrap"],
         style="position: relative; z-index: 1; display: flex; flex-direction: row; align-items: center; gap: 80px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 48px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="position: relative; overflow: hidden; background-color: var(--aa-navy); padding: 120px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
