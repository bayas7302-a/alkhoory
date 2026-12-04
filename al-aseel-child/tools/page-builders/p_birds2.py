from svc import *
up = call("elementor-upload-media", {"consent": True, "images": [
  {"source_url": "https://www.figma.com/api/mcp/asset/b444f60c-cd77-4dc6-be94-e62c1c94adc8", "title": "Bird repellent gel applied on a ledge", "alt": "Bird repellent gel applied along a building ledge"},
  {"source_url": "https://www.figma.com/api/mcp/asset/31673d5d-27c5-4c8c-b7d9-3ac3ecdc6520", "title": "Bird repellent gel hero", "alt": ""},
  {"source_url": "https://www.figma.com/api/mcp/asset/d2b53762-2ac4-4f84-8638-bc15f6fbe9cb", "title": "Bird wire system on a parapet", "alt": "Bird wire system fitted along a parapet in Dubai"},
  {"source_url": "https://www.figma.com/api/mcp/asset/68ba43a5-4dff-42a5-82f8-a870fb156361", "title": "Bird wire hero", "alt": ""}]})
GEL_PHOTO, GEL_HERO, WIRE_PHOTO, WIRE_HERO = [u["attachment_id"] for u in up["uploads"]]
print(GEL_PHOTO, GEL_HERO, WIRE_PHOTO, WIRE_HERO)
O = {
 "net": (68, "Bird Net Installation", "Seals off balconies, rooftops, AC areas and warehouses from pigeons.", BASE + "/bird-net-installation/"),
 "spikes": (69, "Bird Spikes Installation", "For ledges, parapets, window arches and signboards where birds land and perch.", BASE + "/bird-spikes-installation/"),
 "gel": (70, "Bird Repellent Gel", "A discreet gel treatment for ledges and beams where nets or spikes aren’t suitable.", BASE + "/bird-repellent-gel/"),
 "wire": (71, "Bird Wire System", "Low-profile tensioned wires that stop pigeons landing on ledges and railings.", BASE + "/bird-wire-system/"),
}
NOTE = "Every installation starts with a free site inspection, and the surfaces are always cleaned and sanitized first."
ids = {}
gel = dict(title="Bird Repellent Gel", slug="bird-repellent-gel", crumbs=[("Bird Control", BASE + "/birds/"), ("Bird Repellent Gel", None)],
  h1="Bird Repellent Gel in Dubai", hero_img=GEL_HERO,
  intro="A discreet, low-visibility treatment for ledges, beams and pipes where nets or spikes aren’t practical. Birds find treated surfaces uncomfortable and move on.",
  checks=["Free site inspection &amp; written quotation", "Surfaces cleaned before application", "Discreet — hard to see from the ground"],
  areas_eyebrow="Where we apply it", areas_title="Where bird repellent gel works best", areas_text="Ideal for narrow or decorative surfaces where nets or spikes would be hard to fit or would spoil the look.",
  areas=[(54, "Window sills", "Narrow ledges"), (92, "Warehouses", "Beams &amp; girders"), (53, "Plant rooms", "Pipes &amp; conduits"),
         (97, "Arches &amp; cornices", "Decorative façades"), (95, "Shops &amp; offices", "Signboards"), (98, "Villas &amp; buildings", "Roof edges")],
  why_eyebrow="Why bird repellent gel", why_title="Discreet protection where nets and spikes don’t fit", why_img=GEL_PHOTO,
  why_text="Repellent gel is applied in thin lines along the surfaces birds use. It keeps the look of your building while making those surfaces uncomfortable for birds to stand on.",
  benefits=[("Almost invisible", "Keeps the look of your building."), ("Fits awkward surfaces", "Narrow, curved and decorative areas."), ("Humane", "Designed to deter birds, not harm them."), ("Works with other methods", "Can be combined with spikes or netting.")],
  install_eyebrow="How it works", install_title="How we apply bird repellent gel",
  install_text="We inspect the landing areas, clean and dry the surfaces, then apply the gel neatly where birds land — and advise you on when a top-up may be needed.",
  step_cards=[("Inspect landing areas", "We find exactly where birds land and roost."), ("Clean &amp; dry the surface", "Droppings and dust are removed so the gel holds."), ("Apply the gel", "Neat lines along ledges, beams and edges."), ("Check &amp; advise", "We check the work and advise on top-ups.")], note=NOTE,
  others_eyebrow="Bird control", others_title="Need something stronger? We also install:", others=[O["net"], O["spikes"], O["wire"]],
  faq_title="Bird repellent gel questions", faqs=[
   ("Is the gel visible?", "It is applied in thin lines and is very hard to see from the ground."),
   ("How long does the gel last?", "It depends on sun and dust exposure. We advise on expected life and any top-ups during the inspection."),
   ("Does the gel harm birds?", "We use deterrent gel products designed to make surfaces uncomfortable, so birds move elsewhere."),
   ("Can gel be used with spikes or netting?", "Yes. Many buildings use a combination — we recommend the right mix after the inspection.")],
  cta="Get a free bird repellent gel inspection")
ids["gel"] = build_service(gel)
wire = dict(title="Bird Wire System", slug="bird-wire-system", crumbs=[("Bird Control", BASE + "/birds/"), ("Bird Wire System", None)],
  h1="Bird Wire System in Dubai", hero_img=WIRE_HERO,
  intro="Low-profile tensioned wires fixed above ledges, parapets and railings so pigeons cannot land comfortably — a neat, discreet alternative to spikes.",
  checks=["Free site inspection &amp; written quotation", "Surfaces cleaned before installation", "Low-profile, discreet finish"],
  areas_eyebrow="Where we install", areas_title="Where bird wire works best", areas_text="Ideal for long, flat surfaces where you want protection without a visible spike strip.",
  areas=[(98, "Villas &amp; towers", "Parapet walls"), (54, "Homes &amp; offices", "Ledges &amp; sills"), (11, "Apartments", "Balcony railings"),
         (96, "Villas &amp; buildings", "Roof edges"), (95, "Shops &amp; schools", "Signboards"), (92, "Warehouses", "Beams")],
  why_eyebrow="Why bird wire", why_title="Discreet protection for long ledges and railings", why_img=WIRE_PHOTO,
  why_text="Bird wire is fixed on small posts just above the surface. Birds cannot land comfortably, so they move on — and the system is barely visible from the ground.",
  benefits=[("Low profile", "Barely visible from the ground."), ("Covers long runs", "Parapets, railings and roof edges."), ("Humane", "Birds are deterred, never harmed."), ("Durable", "Tensioned wires made for outdoor use.")],
  install_eyebrow="How it works", install_title="How we install bird wire",
  install_text="We measure the runs, clean the surfaces, fix the posts and springs, then tension the wires and check every section.",
  step_cards=[("Inspect &amp; measure", "We measure every ledge and railing run."), ("Clean the surfaces", "Droppings and nests are removed first."), ("Fix posts &amp; springs", "Small posts are fixed along the run."), ("Tension &amp; check", "Wires are tensioned and checked end to end.")], note=NOTE,
  others_eyebrow="Bird control", others_title="Not sure wire is right? We also install:", others=[O["net"], O["spikes"], O["gel"]],
  faq_title="Bird wire questions", faqs=[
   ("What is a bird wire system?", "Thin wires held on small posts above a ledge. Birds cannot land comfortably, so they move on."),
   ("Does bird wire harm birds?", "No. It simply stops them landing comfortably."),
   ("Is bird wire better than spikes?", "Wire is more discreet and suits long, flat surfaces; spikes suit busier landing spots. We advise during the inspection."),
   ("Can wire be fitted on railings?", "Yes, on most balcony and roof railings — we check the surface during the inspection.")],
  cta="Get a free bird wire inspection")
ids["wire"] = build_service(wire)
pages = json.load(open("pages.json")); pages.update(ids); json.dump(pages, open("pages.json", "w")); print(pages)
