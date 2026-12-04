from svc import *
r = call("elementor-upload-media", {"consent": True, "source_url": "https://www.figma.com/api/mcp/asset/357dc8cf-5d2e-4ed5-b0c8-217613896e7f", "title": "Bird spikes installed on a ledge", "alt": "Bird spikes installed along a building ledge in Dubai"})
SPIKES_PHOTO = r["attachment_id"]; print("spikes photo", SPIKES_PHOTO)
OTHERS_ALL = {
 "net": (68, "Bird Net Installation", "Seals off balconies, rooftops, AC areas and warehouses from pigeons.", BASE + "/bird-net-installation/"),
 "spikes": (69, "Bird Spikes Installation", "For ledges, parapets, window arches and signboards where birds land and perch.", BASE + "/bird-spikes-installation/"),
 "gel": (70, "Bird Repellent Gel", "A discreet gel treatment for ledges and beams where nets or spikes aren’t suitable.", BASE + "/bird-repellent-gel/"),
 "wire": (71, "Bird Wire System", "Low-profile tensioned wires that stop pigeons landing on ledges and railings.", BASE + "/bird-wire-system/"),
}
json.dump({"SPIKES_PHOTO": SPIKES_PHOTO}, open("assets_extra.json", "w"))
ids = {}
net = dict(title="Bird Net Installation", slug="bird-net-installation", crumbs=[("Bird Control", BASE + "/birds/"), ("Bird Net Installation", None)],
  h1="Bird Net Installation in Dubai", hero_img=74,
  intro="Keep pigeons off your balcony, rooftop, AC area or warehouse for good. Al Aseel installs strong, discreet bird netting across Dubai — and cleans and sanitizes the area before every installation.",
  checks=["Free site inspection &amp; written quotation", "Cleaning &amp; sanitizing included", "Openings for AC &amp; solar panel access"],
  areas_eyebrow="Where we install", areas_title="Bird netting for every type of property", areas_text="Every net is measured and fitted to suit the space — so it looks neat and keeps birds out completely.",
  areas=[(11, "Apartments &amp; villas", "Balconies"), (53, "Plant rooms &amp; equipment", "Rooftops &amp; AC areas"), (93, "With access openings", "Solar panel areas"),
         (92, "Roof structures &amp; loading bays", "Warehouses &amp; factories"), (88, "Full-span netting", "Courtyards &amp; open roofs"), (74, "Discreet, neat finish", "Villas &amp; terraces")],
  why_eyebrow="Why bird netting", why_title="The most complete way to keep pigeons out", why_img=76,
  why_text="Unlike deterrents that only stop birds landing on one surface, a properly fitted bird net closes off the whole area — so pigeons cannot nest, roost or leave droppings there.",
  benefits=[("Complete protection", "Seals off the whole space, not just one ledge."), ("Discreet finish", "Fine mesh that keeps your view and looks neat."), ("Humane", "Birds are kept out, never harmed."), ("Access where you need it", "Opening sections for AC, solar and maintenance.")],
  install_eyebrow="Bird net installation", install_title="How we install bird netting",
  install_text="After a free site inspection, the area is cleaned and sanitized. Our team then fixes the anchor points and a tensioned perimeter wire, and fits the net tight so pigeons cannot find a gap — with opening sections wherever AC or solar maintenance access is needed.",
  steps=["Inspect &amp; measure the area", "Clean &amp; sanitize surfaces", "Fix anchors &amp; perimeter wire", "Fit and tension the net"], media="net",
  others_eyebrow="Bird control", others_title="Not sure netting is right? We also install:", others=[OTHERS_ALL["spikes"], OTHERS_ALL["gel"], OTHERS_ALL["wire"]],
  faq_title="Bird netting questions", faqs=[
   ("Will the net block my view or light?", "No. We use a fine, discreet mesh that keeps birds out while letting light and air through, so the area still looks open."),
   ("Can you add openings for AC or solar maintenance?", "Yes. We include opening sections so technicians can still reach AC units, solar panels and other equipment."),
   ("Do you clean the area before installing the net?", "Yes. Old nests and droppings are removed and the surface is sanitized before any installation."),
   ("Can netting cover only part of a rooftop or balcony?", "Yes. We measure on site and net only the area you need, fitted neatly to the structure.")],
  cta="Get a free bird netting inspection")
ids["net"] = build_service(net)

spikes = dict(title="Bird Spikes Installation", slug="bird-spikes-installation", crumbs=[("Bird Control", BASE + "/birds/"), ("Bird Spikes Installation", None)],
  h1="Bird Spikes Installation in Dubai", hero_img=94,
  intro="Stop pigeons landing and perching on your ledges, parapets, window arches and signboards. Al Aseel fixes durable bird spikes across Dubai — and cleans the surfaces before every installation.",
  checks=["Free site inspection &amp; written quotation", "Cleaning &amp; sanitizing included", "High-rise work with safe cradle access"],
  areas_eyebrow="Where we install", areas_title="Bird spikes for every type of building", areas_text="Spikes are fixed in continuous runs along the surfaces birds use — so there is nowhere left to land.",
  areas=[(54, "Homes &amp; offices", "Window ledges &amp; sills"), (97, "Decorative façades", "Window arches"), (95, "Shops &amp; schools", "Signboards &amp; entrances"),
         (96, "Villas &amp; towers", "Parapet walls"), (94, "Cradle access", "High-rise façades"), (98, "Villas", "Roof edges &amp; cornices")],
  why_eyebrow="Why bird spikes", why_title="A simple, long-lasting way to stop birds landing", why_img=SPIKES_PHOTO,
  why_text="Pigeons need a flat surface to land, roost and nest. Bird spikes take that surface away, so birds move on and your building stays clean.",
  benefits=[("Stops landing &amp; perching", "Birds cannot settle on treated surfaces."), ("Low-visibility finish", "Neat strips that blend into the building."), ("Humane", "Birds are deterred, never harmed."), ("Long-lasting", "Durable materials suited to the Dubai climate.")],
  install_eyebrow="Bird spikes installation", install_title="How we install bird spikes",
  install_text="We clean the ledges first, then fix the spike strips in continuous runs along parapets, window arches, sills and signboards — so pigeons have nowhere to land. For high-rise buildings our team works safely from cradle access.",
  steps=["Inspect landing spots", "Clean ledges &amp; surfaces", "Fix spikes in continuous runs", "Final check from every angle"], media="spikes",
  others_eyebrow="Bird control", others_title="Not sure spikes are right? We also install:", others=[OTHERS_ALL["net"], OTHERS_ALL["gel"], OTHERS_ALL["wire"]],
  faq_title="Bird spikes questions", faqs=[
   ("Do bird spikes hurt the birds?", "No. Spikes simply stop birds finding a place to land. They are humane and do not harm the birds."),
   ("Can spikes be installed in separate sections?", "Yes. We install continuous runs or selected sections, depending on where birds land."),
   ("Will spikes damage my building?", "No. They are fixed neatly using a method suited to the surface, agreed during the inspection."),
   ("Can you install spikes on high-rise buildings?", "Yes. Our team works safely from cradle access on high-rise façades.")],
  cta="Get a free bird spikes inspection")
ids["spikes"] = build_service(spikes)
pages = json.load(open("pages.json")); pages.update(ids); json.dump(pages, open("pages.json", "w")); print(pages)
