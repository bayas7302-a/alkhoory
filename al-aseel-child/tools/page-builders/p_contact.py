from lib import *
import subprocess, os
pid = new_page("Contact Us", "contact-us"); print("page", pid)
c = Comp(); print(c.build(pid, page_hero(c, [("Home", BASE + "/"), ("Contact Us", None)], "Contact Al Aseel Services",
    "Book a free inspection, ask for a quotation, or send us photos of the problem on WhatsApp.")).get("success"))
c = Comp()
cards_data = [("Call / WhatsApp", "+971 52 777 3198", "Fastest response — send photos", {"value": "fa-brands fa-whatsapp", "library": "fa-brands"}, WA, True),
              ("Landline", "+971 4 273 7473", "Office line", {"value": "fa-solid fa-phone", "library": "fa-solid"}, "tel:+97142737473", False),
              ("Email", "alaseelservicesuae@gmail.com", "For quotations and documents", {"value": "fa-regular fa-envelope", "library": "fa-regular"}, "mailto:alaseelservicesuae@gmail.com", False),
              ("Office", "Umm Ramool, Dubai, UAE", "P.O. Box 440575", {"value": "fa-solid fa-location-dot", "library": "fa-solid"}, "https://maps.google.com/?q=Umm+Ramool+Dubai", False)]
cards = ""
for i, (lab, val, sub, icon, href, hi) in enumerate(cards_data, 1):
    fg = "var(--aa-white)" if hi else "var(--aa-ink)"
    cards += c.el("e-flexbox", f"Contact card {i}",
        c.el("e-div-block", f"Contact card {i} icon box", c.el("e-svg", f"Contact card {i} icon", config={"svg": icon}, style=f"width: 18px; height: 18px; display: flex; line-height: 0; color: {'var(--aa-white)' if hi else 'var(--aa-orange)'};"),
             style=f"display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; min-width: 44px; border-radius: 10px; padding: 0px; background-color: {'var(--aa-orange)' if hi else '#FFF1EA'};") +
        c.el("e-paragraph", f"Contact card {i} label", config={"paragraph": lab}, classes=["aa-kicker"]) +
        c.el("e-paragraph", f"Contact card {i} value", config={"paragraph": val}, style=f"font-family: var(--aa-font-body); font-size: 19px; font-weight: 700; color: {fg}; word-break: break-word;") +
        c.el("e-paragraph", f"Contact card {i} note", config={"paragraph": sub}, style=f"font-family: var(--aa-font-body); font-size: 14px; color: {'rgba(255,255,255,0.7)' if hi else 'var(--aa-muted)'};"),
        config={"tag": "a", "link": {"destination": href, "tag": "a", "isTargetBlank": href.startswith("https")}},
        style=f"flex-direction: column; gap: 10px; padding: 26px; border-radius: 14px; background-color: {'var(--aa-navy)' if hi else 'var(--aa-light)'}; transition: all 0.4s; &:hover {{ transform: translateY(-6px); box-shadow: 0px 20px 40px rgba(1,49,72,0.16); }}",
        inter=anim("slide", "bottom", 700, (i - 1) * 100))
cards_grid = c.el("e-grid", "Contact cards", cards, style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(4, auto); }")
form = c.el("e-flexbox", "Contact form card",
    eyebrow(c, "Form", "Free inspection") +
    c.el("e-heading", "Form title", config={"tag": "h2", "title": "Request a free inspection"}, style="font-family: var(--aa-font-display); font-size: 34px; font-weight: 600; color: var(--aa-ink);") +
    c.el("e-paragraph", "Form intro", config={"paragraph": "Your request goes to our team by email, so nothing is missed. You can also send photos on WhatsApp."}, style="font-family: var(--aa-font-body); font-size: 15px; color: var(--aa-muted);") +
    c.el("e-paragraph", "Inspection form (shortcode)", config={"tag": "span", "paragraph": "[aa_inspection_form]"}, style="display: block; width: 100%;"),
    style="flex-direction: column; gap: 14px; flex: 1 1 0%; padding: 36px; border-radius: 14px; border: 1px solid #E2E8EC; background-color: var(--aa-white); box-shadow: 0px 20px 50px rgba(1,49,72,0.08); @media(--mobile) { padding: 24px 18px; }",
    inter=anim("slide", "left", 900))
mapbox = c.el("e-flexbox", "Map card",
    c.el("e-google-maps", "Map", config={"location": "Umm Ramool, Dubai, United Arab Emirates", "zoom": 14}, style="width: 100%; height: 100%; min-height: 460px; border-radius: 0px; @media(--mobile) { min-height: 300px; }") +
    c.el("e-flexbox", "Map footer",
        c.el("e-paragraph", "Map address", config={"paragraph": "Umm Ramool, Dubai, UAE · P.O. Box 440575"}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; color: var(--aa-ink);") +
        c.el("e-paragraph", "Map directions", config={"paragraph": "Get directions &nbsp;→", "link": {"destination": "https://www.google.com/maps/dir/?api=1&destination=Umm+Ramool+Dubai", "tag": "a", "isTargetBlank": True}}, classes=["aa-link"], style="color: var(--aa-orange);"),
        style="flex-direction: row; justify-content: space-between; align-items: center; gap: 12px; padding: 18px 22px; background-color: var(--aa-white); @media(--mobile) { flex-direction: column; align-items: flex-start; }"),
    style="flex-direction: column; flex: 1 1 0%; padding: 0px; border-radius: 14px; overflow: hidden; border: 1px solid #E2E8EC; background-color: var(--aa-light);",
    inter=anim("slide", "right", 900, 150))
row = c.el("e-flexbox", "Form and map", form + mapbox, style="flex-direction: row; align-items: stretch; gap: 24px; padding: 0px; @media(--tablet) { flex-direction: column; }")
print(c.build(pid, section(c, "Contact", cards_grid + row, pad="80px 20px 120px 20px", inner_style="gap: 24px;")).get("success"))
print("faq", subprocess.run(["python3", "s_faq.py"], env=dict(os.environ, PID=str(pid)), capture_output=True, text=True).stdout.strip()[-60:])
print(publish(pid))
pages = json.load(open("pages.json")); pages["contact"] = pid; json.dump(pages, open("pages.json", "w"))
