"""Create blog categories, the 7 articles from the design, and the Blog (posts) page."""
import json, urllib.request, urllib.error
from mcp import AUTH
API = "https://soharon.co.uk/alaseel/wp-json/wp/v2/"


def req(path, data=None, method=None):
    method = method or ("POST" if data is not None else "GET")
    r = urllib.request.Request(API + path, data=json.dumps(data).encode() if data is not None else None,
                               headers={"Authorization": AUTH, "Content-Type": "application/json"}, method=method)
    try:
        return json.loads(urllib.request.urlopen(r, timeout=60).read())
    except urllib.error.HTTPError as e:
        return {"error": e.code, "body": e.read()[:300].decode("utf8", "replace")}


cats = {}
for name, slug, desc in [("Bird control", "bird-control", "Advice on keeping pigeons and birds off balconies, rooftops and buildings in Dubai."),
                         ("Pest control", "pest-control-tips", "Practical tips on cockroaches, ants, bed bugs, rodents and other pests."),
                         ("Anti-termite", "anti-termite", "Protecting new and existing buildings from termite damage."),
                         ("Tips & guides", "tips-guides", "Simple guides for homeowners, tenants and building managers.")]:
    r = req("categories", {"name": name, "slug": slug, "description": desc})
    if "id" not in r:
        r = req(f"categories?slug={slug}")[0]
    cats[slug] = r["id"]
print(cats)


def P(*ps):
    return "".join(f"<p>{p}</p>\n" for p in ps)


posts = [
    ("How to Get Rid of Pigeons on Your Balcony in Dubai", "bird-control", 11, "2026-12-03T09:00:00",
     "Why pigeons choose your balcony, the health risks of droppings, and which solution — netting, spikes, gel or wire — works best for your building.",
     P("Pigeons are one of the most common problems for balconies in Dubai. They nest in corners, leave droppings on floors and AC units, and keep coming back once they have found a safe spot. Here is why it happens — and the solutions that actually work.")
     + "<h2>Why pigeons choose your balcony</h2>\n"
     + P("Balconies give pigeons everything they need: shelter from the sun, ledges to land on, and quiet corners to nest. AC units and storage areas are especially popular, because they are rarely disturbed.",
         "Once a pair has nested, they will return to the same spot again and again — which is why the problem usually gets worse over time.")
     + '<p class="aa-tip">Tip: Remove old nests and droppings before installing any protection — otherwise pigeons are drawn back to the smell.</p>\n'
     + "<h2>Are pigeon droppings dangerous?</h2>\n"
     + P("Droppings and old nests can carry bacteria and fungal spores, and they damage paint, tiles and metal over time. Dry droppings turn to dust that is easily disturbed, so they should be removed carefully and the surface disinfected.")
     + "<h2>Bird netting, spikes, gel or wire — which is best?</h2>\n"
     + P("For most balconies, bird netting is the most complete solution because it closes off the whole space. Spikes, gel and wire are better suited to ledges and railings where birds land but cannot be fully enclosed.")
     + "<h2>Why cleaning comes first</h2>\n"
     + P("Every Al Aseel bird control job starts with removing nests and droppings and sanitizing the area. Protection installed over a dirty surface does not last as long — and the smell keeps attracting birds.")
     + "<h2>When to call a professional</h2>\n"
     + P("If pigeons are nesting, if droppings have built up, or if your balcony is on a high floor, a professional installation is safer and lasts longer. Al Aseel offers a free inspection for all services.")),
    ("Bird Netting vs Bird Spikes: Which One Do You Need?", "bird-control", 97, "2026-12-02T10:00:00",
     "How each one works, where it fits best, and when to use both.",
     P("Bird netting and bird spikes both stop pigeon problems, but they work in different ways.")
     + "<h2>How bird netting works</h2>\n"
     + P("A net forms a physical barrier that stops birds entering a space — balconies, rooftops, AC areas, courtyards and warehouses. It is the most complete protection where an area can be enclosed.")
     + "<h2>How bird spikes work</h2>\n"
     + P("Spikes are fixed along ledges, parapets, window arches and signboards so birds cannot land or perch. They suit surfaces that cannot be enclosed.")
     + "<h2>When to use both</h2>\n"
     + P("Many buildings use netting for balconies and plant areas, and spikes for the ledges around them. During the free inspection we check where birds are landing and recommend the right mix.")),
    ("Are Pigeon Droppings Dangerous to Your Health?", "bird-control", 87, "2026-12-02T09:00:00",
     "The risks of droppings and nests, and how to clean them safely.",
     P("Pigeon droppings are more than a cleaning problem.")
     + "<h2>The risks</h2>\n"
     + P("Droppings, feathers and nest material can carry bacteria and fungal spores. When droppings dry, the dust can be breathed in — especially when sweeping.")
     + "<h2>How to clean safely</h2>\n"
     + P("Wear gloves and a mask, dampen the droppings before removing them, and disinfect the surface afterwards. For large build-ups, or areas that are hard to reach, a professional clean-up is safer.")
     + "<h2>Stop them coming back</h2>\n"
     + P("Once the area is clean, install protection — netting, spikes, gel or wire — so birds cannot return.")),
    ("Can I Install Bird Netting in a Rented Apartment in Dubai?", "tips-guides", 76, "2026-12-01T12:00:00",
     "What tenants need to know, and how to get approval from your landlord.",
     P("Many tenants in Dubai want to stop pigeons on their balcony but are unsure whether they are allowed to install netting.")
     + "<h2>Ask your landlord or building management</h2>\n"
     + P("Most buildings allow discreet bird netting, but it is best to get written approval first. Some towers have rules about colour and fixing methods.")
     + "<h2>Choose a discreet, removable installation</h2>\n"
     + P("A fine mesh fixed with a tensioned perimeter wire looks neat, keeps your view and can be removed when you move out.")
     + "<h2>Book a free inspection</h2>\n"
     + P("We can visit, measure your balcony and give you a written quotation to share with your landlord.")),
    ("How to Stop Cockroaches Coming Back in Your Kitchen", "pest-control-tips", 199, "2026-12-01T11:00:00",
     "Simple habits plus professional treatment for lasting results.",
     P("Cockroaches are one of the most common pests in Dubai kitchens.")
     + "<h2>Why they keep coming back</h2>\n"
     + P("Cockroaches hide in warm, damp places — behind appliances, under sinks and inside drains — and return through gaps and pipes.")
     + "<h2>Simple habits that help</h2>\n"
     + P("Keep food sealed, clean up crumbs and grease, fix leaks, and close gaps around pipes.")
     + "<h2>Professional treatment</h2>\n"
     + P("Targeted gel and spray treatment of the hiding spots works far better than surface sprays. We also give you clear preparation and prevention advice.")),
    ("Pre-Construction Anti-Termite Treatment: A Builder’s Guide", "anti-termite", 197, "2026-12-01T10:00:00",
     "Why termite protection must start before the foundations are poured.",
     P("Termites can damage wood, doors and building materials without being seen.")
     + "<h2>What pre-construction treatment is</h2>\n"
     + P("The soil is treated before the foundations are laid, creating a barrier against termites under and around the building.")
     + "<h2>When to book it</h2>\n"
     + P("As early as possible — ideally before excavation and foundation work begins — so the treatment can be planned into the construction schedule.")
     + "<h2>Existing buildings</h2>\n"
     + P("Post-construction treatment is also available for existing villas and buildings.")),
    ("Bird Netting for Solar Panels: Protect Your Investment", "bird-control", 93, "2026-12-01T09:00:00",
     "How pigeons damage solar panels — and how netting with access openings helps.",
     P("Pigeons love the shelter under solar panels.")
     + "<h2>How pigeons damage panels</h2>\n"
     + P("Nests and droppings under and on the panels reduce efficiency, block drainage and can damage cables.")
     + "<h2>Netting with access openings</h2>\n"
     + P("We close off the gap around the panel array with netting, and include opening sections so technicians can still reach the panels for cleaning and maintenance.")
     + "<h2>Clean first</h2>\n"
     + P("Old nests and droppings are removed and the area is sanitized before the netting is installed.")),
]
ids = []
for title, cat, img, date, excerpt, content in posts:
    r = req("posts", {"title": title, "status": "publish", "categories": [cats[cat]], "featured_media": img, "date": date, "excerpt": excerpt, "content": content})
    ids.append((r.get("id"), r.get("link"), r.get("error")))
print(ids)
blog = req("pages", {"title": "Blog", "slug": "blog", "status": "publish"})
print("blog", blog.get("id"))
print("page_for_posts", req("settings", {"page_for_posts": blog["id"]}).get("page_for_posts"))
json.dump({"posts": ids, "blog": blog["id"], "cats": cats}, open("blog.json", "w"))
