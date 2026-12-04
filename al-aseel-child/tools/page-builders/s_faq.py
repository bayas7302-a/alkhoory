import os
from mcp import *
import json
ids = json.load(open("icon_ids.json"))
c = Comp()
groups = [
 ("Bird", "Bird control", 68, [
   ("What is the difference between bird netting and bird spikes?", "Bird netting stops birds entering an area such as a balcony, rooftop or warehouse. Bird spikes are fixed on ledges, parapets and edges so birds cannot land or perch. Many properties use both — we advise during the free inspection."),
   ("Can you add openings for AC or solar panel maintenance?", "Yes. We can include opening sections in the net so technicians can still reach AC units, solar panels and other equipment."),
   ("Do you clean the area before installation?", "Yes. Every bird control job starts with removing old nests and droppings and sanitizing the surface before any net or spike is installed."),
   ("Do you maintain or repair existing bird nets?", "Yes. We clean, maintain and repair existing bird netting, even if it was installed by another company.")]),
 ("Pest", "Pest control", ids["sprayer"], [
   ("Which pests do you treat?", "Cockroaches, ants, bed bugs, rodents, termites, mosquitoes, flies, fleas, ticks, bees and wasps, snakes and other pests — for homes and businesses."),
   ("Are your treatments safe for children and pets?", "We use approved products and give you clear preparation and re-entry instructions for every treatment, so your family and pets stay safe."),
   ("Do I need to leave my home during treatment?", "It depends on the treatment. Our technician will tell you in advance whether you need to leave and for how long.")]),
 ("Booking", "Booking &amp; payment", ids["booking"], [
   ("Is the inspection really free?", "Yes. We offer a free site inspection for all our services, with no obligation."),
   ("How do I get a quotation?", "Send us photos or a short video on WhatsApp, or book a free inspection. You receive a written quotation, and work only starts after you approve it."),
   ("What payment methods do you accept?", "Our team will confirm the available payment options with your quotation.")]),
]
if os.environ.get("FAQ_GROUPS"):
    keep = os.environ["FAQ_GROUPS"].split(",")
    groups = [g for g in groups if g[0] in keep]
CHEV = {"value": "fa-solid fa-chevron-down", "library": "fa-solid"}
cols = ""
for gi, (p, title, icon, qs) in enumerate(groups):
    acc = ""
    for qi, (q, a) in enumerate(qs, 1):
        acc += c.el("e-accordion-item", f"{p} FAQ {qi}",
            c.el("e-accordion-item-header", f"{p} FAQ {qi} header",
                c.el("e-accordion-item-title", f"{p} FAQ {qi} title wrap",
                    c.el("e-paragraph", f"{p} FAQ {qi} question", config={"paragraph": q},
                         style="font-family: var(--aa-font-body); font-size: 17px; font-weight: 700; line-height: 1.35; color: var(--aa-ink); padding: 0px 0px 0px 10px; border-style: solid; border-color: #FF5E13; border-width: 0px 0px 0px 4px;")) +
                c.el("e-accordion-item-icon", f"{p} FAQ {qi} icon wrap",
                    c.el("e-svg", f"{p} FAQ {qi} chevron", config={"svg": CHEV}, style="width: 14px; height: 14px; display: flex; line-height: 0; color: var(--aa-orange);"),
                    style="width: 24px;"),
                style="padding: 20px 22px; align-items: flex-start; gap: 12px;") +
            c.el("e-accordion-item-content", f"{p} FAQ {qi} content",
                c.el("e-paragraph", f"{p} FAQ {qi} answer", config={"paragraph": a}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted);"),
                style="padding: 0px 22px 22px 22px;"),
            style="border-radius: 12px; background-color: var(--aa-white); overflow: hidden; transition: all 0.3s; &:hover { box-shadow: 0px 12px 28px rgba(1,49,72,0.08); }")
    cols += c.el("e-flexbox", f"{p} FAQ group",
        c.el("e-flexbox", f"{p} FAQ top",
            c.el("e-div-block", f"{p} FAQ badge", c.el("e-image", f"{p} FAQ icon", config={"image": {"src": {"id": icon}, "size": "full"}}, style="width: 40px; height: 40px;"),
                 style="display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; min-width: 56px; border-radius: 14px; padding: 8px; background-color: var(--aa-white);") +
            c.el("e-flexbox", f"{p} FAQ titles",
                c.el("e-heading", f"{p} FAQ group title", config={"tag": "h3", "title": title}, style="font-family: var(--aa-font-display); font-size: 26px; font-weight: 600; color: var(--aa-ink);") +
                c.el("e-paragraph", f"{p} FAQ count", config={"paragraph": f"{len(qs)} questions"}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 500; color: var(--aa-muted);"),
                style="flex-direction: column; gap: 2px; padding: 0px;"),
            style="flex-direction: row; align-items: center; gap: 14px; padding: 0px 0px 8px 0px;") +
        c.el("e-accordion", f"{p} FAQ accordion", acc, config={"max_expanded": "multiple", "default_state": "first_expanded", "show_icon": True, "faq_schema": True, "icon_rotation": 180}, style="gap: 16px;"),
        style="flex-direction: column; gap: 16px; flex: 1 1 0%; padding: 28px; border-radius: 16px; background-color: var(--aa-light); @media(--mobile) { padding: 20px 16px; }",
        inter=anim("slide", "bottom", 800, gi * 150))

xml = c.el("e-flexbox", "FAQ",
    c.el("e-flexbox", "FAQ inner",
        c.el("e-flexbox", "FAQ heading",
            c.el("e-flexbox", "FAQ heading left",
                eyebrow(c, "FAQ", "Frequently asked questions") +
                c.el("e-heading", "FAQ title", config={"tag": "h2", "title": "Answers before you book"}, classes=["aa-h2"], style="font-size: 60px; line-height: 0.98; @media(--tablet) { font-size: 48px; } @media(--mobile) { font-size: 36px; }"),
                style="flex-direction: column; gap: 18px; padding: 0px; width: auto;") +
            c.el("e-paragraph", "FAQ intro", config={"paragraph": "Still have a question? Send us a message on WhatsApp and our team will reply."}, classes=["aa-lead"], style="width: 420px; @media(--tablet) { width: 100%; }"),
            style="flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 40px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 20px; }",
            inter=anim("fade", "bottom", 800)) +
        c.el("e-flexbox", "FAQ groups", cols, style="flex-direction: row; align-items: flex-start; gap: 24px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: stretch; }") +
        c.el("e-flexbox", "FAQ CTA",
            c.el("e-paragraph", "FAQ CTA text", config={"paragraph": "Can’t find your answer? Our team replies quickly on WhatsApp."}, style="font-family: var(--aa-font-body); font-size: 19px; font-weight: 600; color: var(--aa-ink);") +
            c.el("e-button", "FAQ WhatsApp button", config={"text": "Chat on WhatsApp &nbsp;→", "link": {"destination": "https://wa.me/971527773198", "isTargetBlank": True, "tag": "a"}}, classes=["aa-btn", "aa-btn-orange"], style="padding: 16px 26px; font-size: 15px;"),
            style="flex-direction: row; justify-content: space-between; align-items: center; gap: 20px; padding: 24px 28px; border-radius: 12px; background-color: #FFF1EA; @media(--mobile) { flex-direction: column; align-items: flex-start; padding: 22px 20px; }",
            inter=anim("fade", "bottom", 800)),
        classes=["aa-wrap"], style="display: flex; flex-direction: column; gap: 56px; @media(--mobile) { gap: 32px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="background-color: var(--aa-white); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
