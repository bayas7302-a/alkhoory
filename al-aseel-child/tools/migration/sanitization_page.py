"""Sanitization & Disinfectant page, at the old site's URL, with the old page's copy and photos."""
import json
from svc import *
D = json.load(open('../old2/sani_data.json')); IMG = D['img']
U = lambda part: next(v for k, v in IMG.items() if part in k)
SAN, DIS, FUM, FUM_IN, SUIT = U('659f8231'), U('5d0ee22d'), U('fumigation1'), U('fumigation-indoor'), U('man-in-suit')
TERMITE_URL = BASE + "/anti-termite-control-dubai/"
d = dict(title="Sanitization & Disinfectant", slug="sanitization-and-disinfectant",
  crumbs=[("Pest Control", BASE + "/pest-control/"), ("Sanitization &amp; Disinfectant", None)],
  h1="Sanitization &amp; Disinfectant in Dubai", hero_img=FUM_IN,
  intro="Professional sanitization, disinfection and fumigation for homes, offices and commercial spaces across Dubai — carried out by trained, fully protected technicians.",
  checks=["Free site inspection &amp; written quotation", "Hospital-grade, certified disinfectants", "Homes, offices &amp; commercial spaces"],
  others_eyebrow="Our other services", others_title="More ways we protect your property",
  others=[(72, "General Pest Control", "Cockroaches, ants, bed bugs, rats, flies, mosquitoes and more.", BASE + "/pest-control/"),
          (73, "Anti-Termite Treatment", "Pre- and post-construction treatment to protect your building.", TERMITE_URL),
          (104, "Cockroach Control", "Targeted gel and spray treatment for kitchens, bathrooms and restaurants.", BASE + "/cockroach-control/")],
  cta="Book a sanitization or fumigation visit")

def text_image(c, p, eyebrow_text, title, paras, img, reverse=False, bg="var(--aa-white)"):
    text = c.el("e-flexbox", f"{p} text",
        eyebrow(c, p, eyebrow_text) + h2(c, f"{p} title", title, 50) +
        "".join(c.el("e-paragraph", f"{p} para {i}", config={"paragraph": t}, classes=["aa-body"], style="font-size: 17px; line-height: 1.7;") for i, t in enumerate(paras, 1)),
        style="flex-direction: column; gap: 22px; flex: 1 1 0%; padding: 0px;", inter=anim("slide", "left" if reverse else "right", 800))
    photo = c.el("e-image", f"{p} photo", config={"image": {"src": {"id": img}, "size": "large"}}, classes=["aa-photo"],
        style="width: 460px; min-width: 460px; height: 540px; border-radius: 14px; @media(--tablet) { width: 100%; min-width: 0px; height: 420px; } @media(--mobile) { height: 320px; }",
        inter=anim("slide", "right" if reverse else "left", 900, 150))
    inner = (photo + text) if reverse else (text + photo)
    return section(c, p, inner, bg=bg, pad="120px 20px",
        inner_style="flex-direction: row; align-items: center; gap: 80px; @media(--tablet) { flex-direction: column; align-items: stretch; gap: 44px; }")

def split(li):
    t, _, s = li.partition(':')
    return t.strip(), s.strip()

# ---- copy (old page, grammar lightly corrected)
san = ["Your business runs on people, and nothing is more important than their health and safety. Viruses, bacteria and fungi are a constant, invisible threat. Designed to help your business maintain the highest level of hygiene, the Al Aseel sanitization service gives you the peace of mind that you are doing everything you can to keep your people safe.",
       "Our disinfection and sanitization service is ideal for businesses that have had a COVID-19 exposure, want to put precautionary cleaning measures in place, or are required to disinfect before reopening. Because no two operations have the same needs, no two Al Aseel disinfection services are the same either: our experts work with you to understand your processes, facility and needs, and tailor the right level of disinfection and protection."]
dis = ["People everywhere now understand how important sanitization is in daily life, and in the UAE hygiene has become part of everyday routine. With sanitization a top priority, homes and offices need to be disinfected regularly.",
       "If you are looking for a reliable way to keep your surroundings clean and sanitized, Al Aseel sanitization services for homes, offices and commercial spaces are exactly what you need. Our trained team wears full protective gear and uses certified, hospital-grade disinfectants that kill viruses and fully sanitize frequently touched surfaces."]
fum_intro = "Al Aseel Services UAE is a leading fumigation company in Dubai, providing fumigation services to residential and commercial clients. With our pest control expertise and modern fumigation techniques, we make sure your property is safe and pest-free — whether you are dealing with an infestation or want preventive treatment, every fumigation is tailored to your needs."
li = [b[1] for b in D['blocks'] if b[0] == 'li']
fum_services, why_items = [split(x) for x in li[:5]], [split(x) for x in li[5:]]
why_items[-1] = (why_items[-1][0], why_items[-1][1].rstrip('.') + " and keep you informed at every step.")

pid = new_page(d["title"], d["slug"]); print("page", pid)
parts = []
c = Comp(); parts.append((c, svc_hero(c, d)))
c = Comp(); parts.append((c, trust_strip(c, (("14+", "Years in Dubai, since 2012", "#013148"), ("5,850+", "Satisfied clients", "#FF5E13"), ("Free", "Site inspection", "#013148"), ("Safe", "Certified, hospital-grade disinfectants", "#FF5E13")))))
c = Comp(); parts.append((c, text_image(c, "Sanitization", "Sanitization", "Keep your people safe", san, SAN)))
c = Comp(); parts.append((c, text_image(c, "Disinfectant", "Disinfectant", "Disinfection for homes, offices and businesses", dis, DIS, reverse=True, bg="var(--aa-light)")))
# Fumigation: intro + service cards
c = Comp()
cards = "".join(c.el("e-flexbox", f"Fumigation card {i}",
    c.el("e-div-block", f"Fumigation card {i} n", c.el("e-heading", f"Fumigation card {i} digit", config={"tag": "span", "title": str(i)}, style="font-family: var(--aa-font-display); font-size: 18px; font-weight: 700; color: var(--aa-white);"),
         style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; min-width: 40px; border-radius: 20px; padding: 0px; background-color: " + ("var(--aa-orange)" if i == 1 else "var(--aa-navy)") + ";") +
    c.el("e-heading", f"Fumigation card {i} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-ink);") +
    c.el("e-paragraph", f"Fumigation card {i} text", config={"paragraph": s}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.65; color: var(--aa-muted);"),
    style="flex-direction: column; gap: 14px; padding: 28px; border-radius: 14px; border-style: solid; border-width: 1px; border-color: #E2E8EC; background-color: var(--aa-white);",
    inter=anim("fade", "bottom", 700, ((i - 1) % 3) * 110)) for i, (t, s) in enumerate(fum_services, 1))
fum_top = c.el("e-flexbox", "Fumigation top",
    c.el("e-flexbox", "Fumigation intro",
        eyebrow(c, "Fumigation", "Fumigation in Dubai") + h2(c, "Fumigation title", "Your premier fumigation company in Dubai", 50) +
        c.el("e-paragraph", "Fumigation text", config={"paragraph": fum_intro}, classes=["aa-body"], style="font-size: 17px; line-height: 1.7;"),
        style="flex-direction: column; gap: 22px; flex: 1 1 0%; padding: 0px;") +
    c.el("e-image", "Fumigation photo", config={"image": {"src": {"id": FUM}, "size": "large"}}, classes=["aa-photo"],
         style="width: 460px; min-width: 460px; height: 310px; border-radius: 14px; @media(--tablet) { width: 100%; min-width: 0px; height: 300px; }"),
    style="flex-direction: row; align-items: center; gap: 64px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: stretch; gap: 36px; }")
grid = c.el("e-grid", "Fumigation cards", cards, style="grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(5, auto); }")
parts.append((c, section(c, "Fumigation", fum_top + c.el("e-heading", "Fumigation services title", config={"tag": "h3", "title": "Our fumigation services in Dubai"}, style="font-family: var(--aa-font-display); font-size: 32px; font-weight: 600; color: var(--aa-ink);") + grid, pad="120px 20px", inner_style="gap: 40px;")))
c = Comp(); parts.append((c, why_section(c, dict(why_eyebrow="Why Al Aseel", why_title="Why choose Al Aseel for fumigation in Dubai", why_img=SUIT,
    why_text="Trained technicians, safe products and a treatment plan built around your property.", benefits=why_items))))
c = Comp(); parts.append((c, other_section(c, d)))
c = Comp(); parts.append((c, cta_band(c, d["cta"])))
print(build_all(pid, parts)); print(publish(pid))
pages = json.load(open("pages.json")); pages["sanitization"] = pid; json.dump(pages, open("pages.json", "w"))
