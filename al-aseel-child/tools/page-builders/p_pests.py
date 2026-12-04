from svc import *
import subprocess, os
up = call("elementor-upload-media", {"consent": True, "images": [
  {"source_url": "https://www.figma.com/api/mcp/asset/53aede67-1f2b-4bde-a74e-e2c0b0052a75/93471.png", "title": "Commercial kitchen", "alt": "Commercial kitchen treated for pests"},
  {"source_url": "https://www.figma.com/api/mcp/asset/86035754-9dcf-4839-9dcd-629ce8026b6a/d1cfa.png", "title": "Pre-construction site", "alt": "Construction site before foundations"},
  {"source_url": "https://www.figma.com/api/mcp/asset/86035754-9dcf-4839-9dcd-629ce8026b6a/536b8.png", "title": "Commercial building", "alt": "Commercial building in Dubai"},
  {"source_url": "https://www.figma.com/api/mcp/asset/d1932c45-2379-431a-9cce-017ce639aac8", "title": "Pest control treatment", "alt": "Al Aseel technician applying targeted pest treatment"},
  {"source_url": "https://www.figma.com/api/mcp/asset/9bfd52e3-be0d-4689-b309-6028c4e656b3", "title": "Pest control hero", "alt": ""}]})
KITCHEN, PRECON, COMMERCIAL, PEST_PHOTO, PEST_HERO = [u["attachment_id"] for u in up["uploads"]]
print(KITCHEN, PRECON, COMMERCIAL, PEST_PHOTO, PEST_HERO)
O = {"pest": (72, "General Pest Control", "Cockroaches, ants, bed bugs, rats, flies, mosquitoes and more.", BASE + "/pest-control/"),
     "termite": (73, "Anti-Termite Treatment", "Pre- and post-construction treatment to protect your building.", BASE + "/anti-termite-treatment/"),
     "cockroach": (104, "Cockroach Control", "Targeted gel and spray treatment for kitchens, bathrooms and restaurants.", BASE + "/cockroach-control/"),
     "birds": (68, "Bird Control", "Bird nets, spikes, repellent gel and bird wire for every type of property.", BASE + "/birds/")}
pest_crumb = ("Pest Control", BASE + "/pest-control/")
ids = {}
def pests_we_treat(c, d):
    return None
pest = dict(title="Pest Control", slug="pest-control", crumbs=[("Pest Control", None)], h1="Pest Control in Dubai", hero_img=PEST_HERO,
  intro="Safe, effective pest control for homes, villas, offices, restaurants and warehouses across Dubai — cockroaches, ants, bed bugs, rats, flies, mosquitoes and more.",
  checks=["Free site inspection &amp; written quotation", "Safe, approved products", "Residential &amp; commercial properties"],
  areas_eyebrow="Where we treat", areas_title="Pest control for homes and businesses", areas_text="Treatments are planned around your property and the pests found during the inspection.",
  areas=[(96, "Villas &amp; townhouses", "Homes"), (54, "Apartments &amp; towers", "Residential buildings"), (KITCHEN, "Offices &amp; lobbies", "Commercial spaces"),
         (75, "Storage &amp; logistics", "Warehouses"), (95, "Schools &amp; nurseries", "Education"), (92, "Factories &amp; plants", "Industrial sites")],
  why_eyebrow="Why Al Aseel", why_title="Pest control done safely and properly", why_img=PEST_PHOTO,
  why_text="We identify the pest, find where it is coming from, and treat it with the right method — so the problem does not simply come back a few weeks later.",
  benefits=[("Targeted treatment", "The right method for each pest."), ("Safe for your family", "Approved products and clear instructions."), ("Homes &amp; businesses", "Villas, apartments, offices and warehouses."), ("Follow-up advice", "Simple steps to keep pests away.")],
  install_eyebrow="How it works", install_title="How our pest control works",
  install_text="Every treatment starts with an inspection, so we know exactly which pest we are dealing with and where it is coming from.",
  step_cards=[("Inspect &amp; identify", "We find the pest and where it is coming from."), ("Prepare your property", "We tell you how to prepare and how long to stay out."), ("Targeted treatment", "Gel, spray, bait or fogging — the right method for the pest."), ("Follow-up &amp; advice", "Prevention tips, and follow-up visits where needed.")],
  note="Pre- and post-construction anti-termite treatment is also available — see our <a href=\"/alaseel/anti-termite-treatment/\">Anti-Termite service</a>.",
  others_eyebrow="Our other services", others_title="More ways we protect your property", others=[O["termite"], O["cockroach"], O["birds"]],
  faq_title="Pest control questions", faqs=[
   ("Are your treatments safe for children and pets?", "We use approved products and give you clear preparation and re-entry instructions for every treatment."),
   ("How often should pest control be done?", "It depends on the pest and property. We recommend a schedule after the inspection."),
   ("Do I need to leave my home during treatment?", "It depends on the treatment. Our technician will tell you in advance whether you need to leave and for how long."),
   ("Do you treat commercial properties?", "Yes. We treat offices, restaurants, warehouses, schools and other commercial properties.")],
  cta="Get a free pest control inspection")
# Pest Control page: insert "Pests we treat" from the Home builder after the steps section
pid = new_page(pest["title"], pest["slug"]); print("page pest", pid)
parts = []
for fn in (svc_hero, lambda c, d: trust_strip(c), areas_section, why_section, install_section):
    c = Comp(); parts.append((c, fn(c, pest)))
print(build_all(pid, parts))
print("pests", subprocess.run(["python3", "s_pests.py"], env=dict(os.environ, PID=str(pid)), capture_output=True, text=True).stdout.strip()[-80:])
parts = []
for fn in (other_section, faq_cards):
    c = Comp(); parts.append((c, fn(c, pest)))
c = Comp(); parts.append((c, cta_band(c, pest["cta"])))
print(build_all(pid, parts)); print(publish(pid)); ids["pest"] = pid

termite = dict(title="Anti-Termite Treatment", slug="anti-termite-treatment", crumbs=[pest_crumb, ("Anti-Termite Treatment", None)], h1="Anti-Termite Treatment in Dubai", hero_img=162,
  intro="Protect your building from termite damage with pre-construction and post-construction anti-termite treatment for villas, buildings and commercial projects across Dubai.",
  checks=["Free site inspection &amp; written quotation", "Pre- &amp; post-construction treatment", "Villas, buildings &amp; commercial projects"],
  areas_eyebrow="Where we treat", areas_title="Anti-termite treatment for every stage of a building", areas_text="Termite protection is most effective before construction — but existing buildings can also be treated.",
  areas=[(PRECON, "Before the foundations", "Pre-construction sites"), (96, "Private homes", "Villas"), (54, "Residential buildings", "Apartments &amp; towers"),
         (COMMERCIAL, "Offices &amp; retail", "Commercial buildings"), (92, "Storage &amp; industry", "Warehouses"), (95, "Education", "Schools")],
  why_eyebrow="Why treat for termites", why_title="Stop termite damage before it starts", why_img=163,
  why_text="Termites can damage wood, doors, furniture and building materials without being seen. Anti-termite treatment creates a protective barrier around and under your building.",
  benefits=[("Pre-construction barrier", "Treatment before the foundations are laid."), ("Post-construction protection", "Treatment for existing buildings."), ("Protects wood &amp; structure", "Doors, frames, furniture and more."), ("Clear advice", "What to look for and how to prevent it.")],
  install_eyebrow="How it works", install_title="How our anti-termite treatment works",
  install_text="We inspect the site or building, recommend the right treatment, then treat the soil, foundations and wood where termites can enter.",
  step_cards=[("Inspect the site", "We check for termite activity and risk areas."), ("Recommend treatment", "Pre- or post-construction, based on your site."), ("Treat soil &amp; structure", "Soil, foundations and wood are treated."), ("Follow-up &amp; advice", "We explain the signs to watch for.")],
  note="For new projects, contact us before the foundations are poured so the treatment can be planned into the schedule.",
  others_eyebrow="Our other services", others_title="More ways we protect your property", others=[O["pest"], O["cockroach"], O["birds"]],
  faq_title="Anti-termite questions", faqs=[
   ("What is pre-construction anti-termite treatment?", "Treatment of the soil before the foundations are laid, creating a barrier against termites."),
   ("What are the signs of termites?", "Mud tubes on walls, hollow-sounding wood, damaged doors or frames, and discarded wings."),
   ("Can you treat an existing building?", "Yes. We provide post-construction treatment for existing villas and buildings."),
   ("When should I book pre-construction treatment?", "As early as possible — ideally before excavation and foundation work begins.")],
  cta="Get a free anti-termite inspection")
ids["termite"] = build_service(termite)

cockroach = dict(title="Cockroach Control", slug="cockroach-control", crumbs=[pest_crumb, ("Cockroaches", None)], h1="Cockroach Control in Dubai", hero_img=PEST_HERO,
  intro="Fast, effective cockroach treatment for kitchens, bathrooms, restaurants and buildings across Dubai — targeted gel and spray treatment with prevention advice.",
  checks=["Free site inspection &amp; written quotation", "Targeted gel &amp; spray treatment", "Homes, restaurants &amp; buildings"],
  areas_eyebrow="Where we treat", areas_title="Cockroach control for homes and businesses", areas_text="Cockroaches hide in warm, damp places — we treat the hiding spots, not just the areas you can see.",
  areas=[(KITCHEN, "Homes &amp; apartments", "Kitchens"), (54, "Homes &amp; apartments", "Bathrooms &amp; drains"), (75, "Food businesses", "Restaurants &amp; cafés"),
         (11, "Common areas", "Residential buildings"), (92, "Storage", "Warehouses"), (95, "Education", "Schools")],
  why_eyebrow="Why choose us", why_title="Treatment that stops cockroaches coming back", why_img=PEST_PHOTO,
  why_text="We find where cockroaches are hiding and breeding, treat those areas directly, and give you simple steps to stop them returning.",
  benefits=[("Targeted treatment", "Gel and spray where cockroaches hide."), ("Safe for your home", "Approved products and clear instructions."), ("Prevention advice", "Simple steps to keep them away."), ("Follow-up available", "Return visits where needed.")],
  install_eyebrow="How it works", install_title="How we treat cockroaches",
  install_text="We inspect, find the hiding and breeding spots, treat them directly, and advise you on prevention.",
  step_cards=[("Inspect", "Find where cockroaches hide and breed."), ("Prepare", "We tell you what to clear and cover."), ("Treat", "Gel bait and targeted spray."), ("Prevent", "Simple steps to stop them returning.")],
  note="We use the same careful approach for ants, bed bugs, rodents, mosquitoes and other pests — ask our team about your problem.",
  others_eyebrow="Our other services", others_title="More ways we protect your property", others=[O["pest"], O["termite"], O["birds"]],
  faq_title="Cockroach control questions", faqs=[
   ("How quickly will the cockroaches go?", "Most activity drops within days; we advise on what to expect for your treatment."),
   ("Do I need to empty my kitchen cupboards?", "Usually yes. We tell you exactly what to clear before the visit."),
   ("Is the treatment safe for children and pets?", "We use approved products and give clear preparation and re-entry instructions."),
   ("Why do cockroaches come back?", "They return through drains and gaps. We treat hiding spots and give prevention tips.")],
  cta="Get a free cockroach control inspection")
ids["cockroach"] = build_service(cockroach)
pages = json.load(open("pages.json")); pages.update(ids); pages.update({"KITCHEN": KITCHEN, "PEST_PHOTO": PEST_PHOTO, "PEST_HERO": PEST_HERO}); json.dump(pages, open("pages.json", "w")); print(pages)
