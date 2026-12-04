from lib import *
pid = new_page("About Us", "about-us"); print("page", pid)
parts = []

c = Comp(); parts.append((c, page_hero(c, [("Home", BASE + "/"), ("About Us", None)], "About Al Aseel Services",
    "Bird control and pest control specialists serving homes and businesses in Dubai since 2012.")))

# Our story
c = Comp()
visual = c.el("e-div-block", "Story visual",
    c.el("e-image", "Story photo rooftop", config={"image": {"src": {"id": 53}, "size": "large"}}, classes=["aa-photo"],
         style="position: absolute; inset-block-start: 0px; inset-inline-start: 0px; width: 400px; height: 520px; border-radius: 12px; @media(--mobile) { width: 78%; height: 360px; }") +
    c.el("e-image", "Story photo spikes", config={"image": {"src": {"id": 94}, "size": "large"}}, classes=["aa-photo"],
         style="position: absolute; inset-block-start: 270px; inset-inline-start: 290px; width: 250px; height: 330px; border: 10px solid #FFFFFF; border-radius: 12px; box-shadow: 0px 24px 48px rgba(0,26,38,0.2); @media(--mobile) { inset-block-start: 190px; inset-inline-start: auto; inset-inline-end: 0px; width: 48%; height: 240px; border-width: 6px; }",
         inter=anim("scale", "", 700, 300)) +
    c.el("e-flexbox", "Story badge",
        c.el("e-heading", "Story badge number", config={"tag": "span", "title": "14+"}, style="font-family: var(--aa-font-display); font-size: 56px; font-weight: 700; line-height: 1; color: var(--aa-white);") +
        c.el("e-paragraph", "Story badge text", config={"paragraph": "Years in Dubai"}, style="font-family: var(--aa-font-body); font-size: 14px; font-weight: 600; color: var(--aa-white);"),
        style="position: absolute; inset-block-start: 420px; inset-inline-start: -24px; width: auto; flex-direction: column; padding: 24px 26px; border-radius: 10px; background-color: var(--aa-orange); box-shadow: 0px 16px 36px rgba(255,94,18,0.35); z-index: 2; @media(--mobile) { inset-block-start: 300px; inset-inline-start: 0px; padding: 16px 18px; }",
        inter=anim("scale", "", 700, 600)),
    style="position: relative; width: 540px; min-width: 540px; height: 600px; padding: 0px; @media(--tablet) { width: 100%; min-width: 0px; max-width: 540px; } @media(--mobile) { height: 440px; }",
    inter=anim("slide", "left", 900))
text = c.el("e-flexbox", "Story text",
    eyebrow(c, "Story", "Our story") + h2(c, "Story title", "A Dubai company built on careful, honest work", 54) +
    "".join(c.el("e-paragraph", f"Story p{i}", config={"paragraph": t}, classes=["aa-lead"]) for i, t in enumerate([
        "Al Aseel Services was established in Dubai in 2012. From our base in Umm Ramool, we have grown into a specialist team trusted by homeowners, building managers and businesses across the city.",
        "Bird control is our core work. We install bird nets, bird spikes, bird repellent gel and bird wire systems for villas, apartments, towers, schools, warehouses and factories. We also provide general pest control and anti-termite treatment for homes and commercial properties.",
        "Every job starts with a free site inspection and a clear quotation, and every bird control installation includes cleaning and sanitizing the area first."], 1)),
    style="flex-direction: column; gap: 22px; flex: 1 1 0%; padding: 0px;", inter=anim("slide", "right", 900, 150))
parts.append((c, section(c, "Our story", visual + text, pad="130px 20px 120px 20px",
    inner_style="flex-direction: row; align-items: center; gap: 90px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 56px; }")))

c = Comp(); parts.append((c, stats_band(c)))

# What we do
c = Comp()
bird = c.el("e-flexbox", "Bird control card",
    c.el("e-paragraph", "Bird card kicker", config={"paragraph": "Our core service"}, classes=["aa-kicker"]) +
    c.el("e-heading", "Bird card title", config={"tag": "h3", "title": "Bird Control", "link": {"destination": BASE + "/birds/", "tag": "a"}}, style="font-family: var(--aa-font-display); font-size: 40px; font-weight: 600; color: var(--aa-white);") +
    c.el("e-flexbox", "Bird card list",
        service_row(c, "Row bird net", 68, "Bird Net Installation", BASE + "/bird-net-installation/") +
        service_row(c, "Row bird spikes", 69, "Bird Spikes Installation", BASE + "/bird-spikes-installation/") +
        service_row(c, "Row bird gel", 70, "Bird Repellent Gel", BASE + "/bird-repellent-gel/") +
        service_row(c, "Row bird wire", 71, "Bird Wire System", BASE + "/bird-wire-system/"),
        style="flex-direction: column; gap: 12px; padding: 0px;"),
    style="flex-direction: column; gap: 20px; flex: 1 1 0%; padding: 36px; border-radius: 16px; background-color: var(--aa-navy); @media(--mobile) { padding: 24px 18px; }",
    inter=anim("slide", "left", 900))
pest = c.el("e-flexbox", "Pest control card",
    c.el("e-paragraph", "Pest card kicker", config={"paragraph": "Homes &amp; businesses"}, classes=["aa-kicker"]) +
    c.el("e-heading", "Pest card title", config={"tag": "h3", "title": "Pest Control", "link": {"destination": BASE + "/pest-control/", "tag": "a"}}, style="font-family: var(--aa-font-display); font-size: 40px; font-weight: 600; color: var(--aa-ink);") +
    c.el("e-flexbox", "Pest card list",
        service_row(c, "Row general pest", 72, "General Pest Control", BASE + "/pest-control/") +
        service_row(c, "Row anti termite", 73, "Anti-Termite Treatment", BASE + "/anti-termite-treatment/"),
        style="flex-direction: column; gap: 12px; padding: 0px;") +
    c.el("e-image", "Pest card photo", config={"image": {"src": {"id": 75}, "size": "large"}}, classes=["aa-photo"], style="width: 100%; height: 100%; min-height: 200px; flex: 1 1 0%; border-radius: 12px;"),
    style="flex-direction: column; gap: 20px; flex: 1 1 0%; padding: 36px; border-radius: 16px; background-color: var(--aa-light); @media(--mobile) { padding: 24px 18px; }",
    inter=anim("slide", "right", 900, 150))
parts.append((c, section(c, "What we do",
    heading_block(c, "What", "What we do", "Two specialist services", center=True) +
    c.el("e-flexbox", "What we do row", bird + pest, style="flex-direction: row; align-items: stretch; gap: 24px; padding: 0px; @media(--tablet) { flex-direction: column; }"),
    pad="120px 20px")))

# How we work
c = Comp()
cards = ""
for i, (t, d) in enumerate([("Free inspection", "We visit, assess the problem and recommend the right solution — free for all services."),
                           ("Clear quotation", "A written quote showing exactly what is included. Work only starts after you approve."),
                           ("Clean before we install", "Nests and droppings are removed and the area is sanitized before any net or spike goes up."),
                           ("Trained technicians", "Experienced, supervised teams using safe, approved products and methods.")]):
    cards += c.el("e-flexbox", f"Work card {i+1}",
        c.el("e-heading", f"Work card {i+1} number", config={"tag": "span", "title": f"0{i+1}"}, style="font-family: var(--aa-font-display); font-size: 44px; font-weight: 700; line-height: 1; color: var(--aa-orange);") +
        c.el("e-heading", f"Work card {i+1} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-white);") +
        c.el("e-paragraph", f"Work card {i+1} text", config={"paragraph": d}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: rgba(255,255,255,0.75);"),
        style="flex-direction: column; gap: 14px; padding: 28px 26px 30px 26px; border-radius: 14px; border: 1px solid rgba(255,255,255,0.12); background-color: rgba(255,255,255,0.06); transition: all 0.4s; &:hover { background-color: rgba(255,255,255,0.1); transform: translateY(-6px); }",
        inter=anim("slide", "bottom", 700, i * 120))
parts.append((c, section(c, "How we work",
    heading_block(c, "How we work", "How we work", "What you can expect from every Al Aseel job", dark=True) +
    c.el("e-grid", "How we work cards", cards, style="grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(1, auto); gap: 20px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, auto); } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(4, auto); }"),
    bg="var(--aa-navy)", pad="120px 20px", extra_children=texture(c, "How we work"), style_extra="overflow: hidden;")))

# Our work strip
c = Comp()
parts.append((c, section(c, "Our work strip",
    heading_block(c, "Strip", "Our work", "Real jobs across Dubai", side=btn(c, "View gallery button", "View gallery &nbsp;→", BASE + "/gallery/", "outline-dark")) +
    photo_strip(c, "Strip", [74, 54, 93, 96, 88]), pad="120px 20px", inner_style="gap: 36px;")))

c = Comp(); parts.append((c, cta_band(c)))
print(build_all(pid, parts))
print(publish(pid))
json.dump({"about": pid}, open("pages.json", "w"))
