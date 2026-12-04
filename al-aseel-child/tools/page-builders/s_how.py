import os
from mcp import *
c = Comp()
steps = [("01", "Contact us", "Call or WhatsApp us. Photos or videos of the problem help us respond faster."),
         ("02", "Free inspection", "Our team visits and assesses the site — free for all services."),
         ("03", "Clear quotation", "You receive a written quote showing exactly what is included."),
         ("04", "Scheduled service", "Once approved, we agree a date and complete the work."),
         ("05", "Aftercare", "Maintenance advice and follow-up support when you need it.")]
cols = ""
for i, (num, t, d) in enumerate(steps):
    top = c.el("e-div-block", f"How step {num} number",
        c.el("e-heading", f"How step {num} digit", config={"tag": "span", "title": num}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 700; color: var(--aa-white); line-height: 1;"),
        style=f"display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; min-width: 60px; border-radius: 30px; padding: 0px; background-color: {'var(--aa-orange)' if num == '02' else 'var(--aa-navy)'}; transition: all 0.3s; &:hover {{ background-color: var(--aa-orange); transform: scale(1.08); }}")
    if i < 4:
        top += c.el("e-div-block", f"How step {num} line", style="flex: 1 1 0%; height: 2px; min-width: 0px; padding: 0px; background-color: #E2E8EC; @media(--mobile) { display: none; }", decorative=True)
    cols += c.el("e-flexbox", f"How step {num}",
        c.el("e-flexbox", f"How step {num} top", top, style="flex-direction: row; align-items: center; padding: 0px;") +
        c.el("e-heading", f"How step {num} title", config={"tag": "h3", "title": t}, style="font-family: var(--aa-font-display); font-size: 24px; font-weight: 600; color: var(--aa-ink);") +
        c.el("e-paragraph", f"How step {num} text", config={"paragraph": d}, style="font-family: var(--aa-font-body); font-size: 15px; line-height: 1.6; color: var(--aa-muted);"),
        style="flex-direction: column; gap: 18px; padding: 0px 28px 0px 0px; @media(--mobile) { padding: 0px; gap: 10px; }",
        inter=anim("slide", "bottom", 700, 120 * i))
xml = c.el("e-flexbox", "How it works",
    c.el("e-flexbox", "How inner",
        c.el("e-flexbox", "How heading row",
            c.el("e-flexbox", "How heading left",
                eyebrow(c, "How", "How it works") +
                c.el("e-heading", "How title", config={"tag": "h2", "title": "From your first message to a protected property"}, classes=["aa-h2"],
                     style="font-size: 60px; line-height: 0.98; @media(--tablet) { font-size: 48px; } @media(--mobile) { font-size: 36px; }"),
                style="flex-direction: column; gap: 20px; width: 680px; padding: 0px; @media(--tablet) { width: 100%; }") +
            c.el("e-paragraph", "How intro", config={"paragraph": "Simple and transparent — nothing is confirmed until you have approved the quotation."}, classes=["aa-lead"],
                 style="width: 420px; @media(--tablet) { width: 100%; }"),
            style="flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 40px; padding: 0px; @media(--tablet) { flex-direction: column; align-items: flex-start; gap: 20px; }",
            inter=anim("fade", "bottom", 800)) +
        c.el("e-grid", "How steps", cols,
             style="grid-template-columns: repeat(5, 1fr); grid-template-rows: repeat(1, auto); gap: 0px; padding: 0px; @media(--tablet) { grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, auto); gap: 40px; } @media(--mobile) { grid-template-columns: repeat(1, 1fr); grid-template-rows: repeat(5, auto); gap: 28px; }"),
        classes=["aa-wrap"], style="display: flex; flex-direction: column; gap: 56px; @media(--mobile) { gap: 36px; }"),
    config={"tag": "section"}, classes=["aa-section"],
    style="background-color: var(--aa-white); padding: 130px 20px; @media(--tablet) { padding: 90px 24px; } @media(--mobile) { padding: 64px 20px; }")
r = c.build(int(os.environ.get("PID", "55")), xml)
print(r.get("success"), r.get("root_element_ids"), r.get("warnings"))
