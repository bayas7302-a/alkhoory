from lib import *
pid = new_page("Privacy Policy", "privacy-policy"); print("page", pid)
c = Comp(); print(c.build(pid, page_hero(c, [("Home", BASE + "/"), ("Privacy Policy", None)], "Privacy Policy", "Last updated: December 2026")).get("success"))
c = Comp()
blocks = [("Information we collect", "When you request an inspection or quotation we may collect your name, phone number, email address, location and details or photos of the problem."),
          ("How we use your information", "We use your information only to respond to your enquiry, arrange inspections, prepare quotations, carry out services and contact you about your job."),
          ("Cookies and analytics", "We use cookies and tools such as Google Analytics and Google Ads to understand how visitors use our website and to measure our advertising. You can disable cookies in your browser settings."),
          ("Sharing your information", "We do not sell your personal information. We only share it with service providers who help us run our website and business, and where required by law."),
          ("Keeping your information safe", "We take reasonable measures to protect your information. No method of transmission over the internet is completely secure."),
          ("Your rights", "You can ask us to access, correct or delete the personal information we hold about you by contacting us."),
          ("Contact us", "Al Aseel Services, Umm Ramool, Dubai, UAE · P.O. Box 440575 · <a href=\"mailto:alaseelservicesuae@gmail.com\">alaseelservicesuae@gmail.com</a> · <a href=\"tel:+971527773198\">+971 52 777 3198</a>")]
body = c.el("e-paragraph", "Policy intro", config={"paragraph": "This Privacy Policy explains how Al Aseel Services (“we”, “us”) collects, uses and protects the information you share with us through this website, by phone, email or WhatsApp."},
            style="font-family: var(--aa-font-body); font-size: 19px; line-height: 1.65; color: var(--aa-ink);")
for i, (h, t) in enumerate(blocks, 1):
    body += c.el("e-flexbox", f"Policy block {i}",
        c.el("e-heading", f"Policy heading {i}", config={"tag": "h2", "title": h}, style="font-family: var(--aa-font-display); font-size: 32px; font-weight: 600; color: var(--aa-ink);") +
        c.el("e-paragraph", f"Policy text {i}", config={"paragraph": t}, style="font-family: var(--aa-font-body); font-size: 17px; line-height: 1.7; color: #3C4B55;"),
        style="flex-direction: column; gap: 10px; padding: 0px;")
print(c.build(pid, section(c, "Policy", c.el("e-flexbox", "Policy column", body, style="flex-direction: column; gap: 34px; padding: 0px; max-width: 820px;"), pad="80px 20px 110px 20px")).get("success"))
print(publish(pid))
import urllib.request
r = urllib.request.urlopen(urllib.request.Request(f"https://soharon.co.uk/alaseel/wp-json/wp/v2/pages/{pid}", headers={"Authorization": AUTH}), timeout=30).read()
print(json.loads(r)["link"])
pages = json.load(open("pages.json")); pages["privacy"] = pid; json.dump(pages, open("pages.json", "w"))
