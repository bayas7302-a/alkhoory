#!/usr/bin/env python3
"""Build data/header.json and data/footer.json (Elementor element trees) from the Figma design.

These files are imported by inc/class-seeder.php into the "Global Header" and
"Global Footer" site parts. Tokens replaced on import:
  {{HOME}}      site URL without trailing slash
  {{LOGO_URL}}  logo attachment URL
  "{{LOGO_ID}}" logo attachment ID (number)
  {{MENU_ID}}   ID of the "Main Menu"

Run:  python3 tools/build-seeds.py
"""
import itertools
import json
import os

HERE = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(HERE, "..", "data")

# Design tokens (Figma: Al Aseel – Home v2)
ORANGE = "#FF5E13"
NAVY = "#013148"
NAVY_DARK = "#00212F"
INK = "#0B1B24"
WHATSAPP = "#25D366"

_ids = itertools.count(1)


def eid(prefix):
    return f"{prefix}{next(_ids):04x}"[:7].ljust(7, "0")


def px(v):
    return {"unit": "px", "size": v, "sizes": []}


def box(t, r, b, l, unit="px"):
    return {"unit": unit, "top": str(t), "right": str(r), "bottom": str(b), "left": str(l), "isLinked": False}


def gap(v):
    return {"unit": "px", "size": v, "column": str(v), "row": str(v), "isLinked": True}


def typo(prefix, family, size, weight, extra=None):
    d = {
        f"{prefix}_typography": "custom",
        f"{prefix}_font_family": family,
        f"{prefix}_font_size": px(size),
        f"{prefix}_font_weight": str(weight),
    }
    if extra:
        d.update({f"{prefix}_{k}": v for k, v in extra.items()})
    return d


def container(settings, children, prefix="c"):
    base = {"content_width": "full", "flex_direction": "row"}
    base.update(settings)
    for child in children:
        if child["elType"] == "container":
            child["isInner"] = True
    return {"id": eid(prefix), "elType": "container", "isInner": False, "settings": base, "elements": children}


def widget(kind, settings):
    return {"id": eid("w"), "elType": "widget", "widgetType": kind, "isInner": False, "settings": settings, "elements": []}


def hide(*devices):
    return {f"hide_{d}": f"hidden-{d}" for d in devices}


def link(url):
    return {"url": url, "is_external": "", "nofollow": "", "custom_attributes": ""}


def list_item(text, url="", icon="", lib=""):
    return {"_id": eid("i"), "text": text, "selected_icon": {"value": icon, "library": lib}, "link": link(url)}


def logo(width, width_mobile, extra=None):
    s = {
        "image": {"url": "{{LOGO_URL}}", "id": "{{LOGO_ID}}", "size": "", "alt": "Al Aseel Services", "source": "library"},
        "image_size": "full",
        "width": px(width),
        "width_mobile": px(width_mobile),
        "align": "left",
        "link_to": "custom",
        "link": link("{{HOME}}/"),
    }
    s.update(extra or {})
    return widget("image", s)


# --------------------------------------------------------------------------- header
def build_header():
    utility_left = widget(
        "icon-list",
        {
            "view": "inline",
            "icon_list": [
                list_item("alaseelservicesuae@gmail.com", "mailto:alaseelservicesuae@gmail.com", "far fa-envelope", "fa-regular"),
                list_item("+971 52 777 3198", "https://wa.me/971527773198", "fab fa-whatsapp", "fa-brands"),
                list_item("+971 4 273 7473", "tel:+97142737473", "fas fa-phone-alt", "fa-solid"),
            ],
            "space_between": px(56),
            "divider": "yes",
            "divider_style": "solid",
            "divider_weight": px(1),
            "divider_height": px(14),
            "divider_color": "rgba(255,255,255,0.2)",
            "icon_color": ORANGE,
            "__globals__": {"icon_color": "globals/colors?id=primary"},
            "icon_size": px(14),
            "text_indent": px(8),
            "text_color": "rgba(255,255,255,0.85)",
            "text_color_hover": ORANGE,
            **typo("icon_typography", "Barlow", 13, 500),
            "_css_classes": "aa-utility-list",
        },
    )
    utility_right = widget(
        "icon-list",
        {
            "view": "inline",
            "icon_list": [list_item("Umm Ramool, Dubai, UAE  ·  P.O. Box 440575", "", "fas fa-map-marker-alt", "fa-solid")],
            "icon_color": ORANGE,
            "__globals__": {"icon_color": "globals/colors?id=primary"},
            "icon_size": px(14),
            "text_indent": px(8),
            "text_color": "rgba(255,255,255,0.85)",
            **typo("icon_typography", "Barlow", 13, 500),
            **hide("tablet", "mobile"),
        },
    )
    utility = container(
        {
            "content_width": "boxed",
            "boxed_width": px(1200),
            "flex_justify_content": "space-between",
            "flex_align_items": "center",
            "flex_gap": gap(20),
            "padding": box(12, 20, 12, 20),
            "background_background": "classic",
            "background_color": NAVY_DARK,
            "__globals__": {"background_color": "globals/colors?id=accent"},
            "css_classes": "aa-header-utility",
            **hide("mobile"),
        },
        [utility_left, utility_right],
    )

    phone = widget(
        "text-editor",
        {
            "editor": '<p><span class="aa-phone-label">Call / WhatsApp</span><a class="aa-phone-number" href="tel:+971527773198">+971 52 777 3198</a></p>',
            "text_color": "#FFFFFF",
            **typo("typography", "Barlow", 18, 700, {"line_height": {"unit": "em", "size": 1.2, "sizes": []}}),
            "_css_classes": "aa-header-phone",
            **hide("tablet", "mobile"),
        },
    )
    cta = widget(
        "button",
        {
            "text": "Free Inspection",
            "link": link("{{HOME}}/contact-us/#free-inspection"),
            **typo("typography", "Barlow", 16, 700, {"letter_spacing": px(0.32)}),
            "button_text_color": "#FFFFFF",
            "background_background": "classic",
            "background_color": ORANGE,
            "__globals__": {"background_color": "globals/colors?id=primary"},
            "button_background_hover_background": "classic",
            "button_background_hover_color": "#E64F08",
            "hover_color": "#FFFFFF",
            "border_radius": box(6, 6, 6, 6),
            "text_padding": box(18, 30, 18, 30),
            "text_padding_tablet": box(14, 22, 14, 22),
            "hover_animation": "aa-lift",
            "_css_classes": "aa-btn--shine",
            **hide("mobile"),
        },
    )
    call_icon = widget(
        "icon",
        {
            "selected_icon": {"value": "fas fa-phone-alt", "library": "fa-solid"},
            "view": "stacked",
            "shape": "circle",
            "primary_color": ORANGE,
            "secondary_color": "#FFFFFF",
            "__globals__": {"primary_color": "globals/colors?id=primary"},
            "size": px(16),
            "icon_padding": px(12),
            "link": link("tel:+971527773198"),
            "hover_animation": "aa-lift",
            "_css_classes": "aa-header-call",
            **hide("desktop"),
        },
    )
    nav = widget(
        "aa-nav-menu",
        {
            "menu": "{{MENU_ID}}",
            "breakpoint": "tablet",
            "align": "center",
            **typo("item_typography", "Barlow", 16, 500),
            "item_gap": px(34),
            "item_gap_laptop": px(24),
            "item_color": "rgba(255,255,255,0.85)",
            "item_color_hover": "#FFFFFF",
            "item_color_active": "#FFFFFF",
            "indicator_color": ORANGE,
            "dropdown_bg": "#FFFFFF",
            "dropdown_color": INK,
            "dropdown_color_hover": ORANGE,
            "toggle_bg": "rgba(255,255,255,0.1)",
            "toggle_color": "#FFFFFF",
            "toggle_size": px(40),
            "panel_bg": NAVY_DARK,
            "panel_color": "#FFFFFF",
            "panel_logo": {"url": "{{LOGO_URL}}", "id": "{{LOGO_ID}}"},
            "cta_text": "Book a Free Inspection",
            "cta_link": link("{{HOME}}/contact-us/#free-inspection"),
            "phone": "+971 52 777 3198",
            "phone_link": link("tel:+971527773198"),
            "_flex_size": "grow",
            "_flex_order_tablet": "end",
        },
    )
    main = container(
        {
            "content_width": "boxed",
            "boxed_width": px(1200),
            "flex_justify_content": "space-between",
            "flex_align_items": "center",
            "flex_gap": gap(28),
            "flex_gap_mobile": gap(10),
            "padding": box(26, 20, 26, 20),
            "padding_tablet": box(18, 20, 18, 20),
            "padding_mobile": box(14, 20, 14, 20),
            "border_border": "solid",
            "border_width": box(0, 0, 1, 0),
            "border_color": "rgba(255,255,255,0.12)",
            "css_classes": "aa-header-main",
        },
        [logo(105, 70, {"_css_classes": "aa-header-logo"}), nav, phone, cta, call_icon],
    )
    root = container(
        {"flex_direction": "column", "flex_gap": gap(0), "padding": box(0, 0, 0, 0), "css_classes": "aa-header-part"},
        [utility, main],
    )
    return [root]


# --------------------------------------------------------------------------- footer
def footer_title(text):
    return widget(
        "heading",
        {
            "title": text,
            "header_size": "h2",
            "title_color": ORANGE,
            "__globals__": {"title_color": "globals/colors?id=primary"},
            **typo("typography", "Barlow", 14, 700, {"text_transform": "uppercase", "letter_spacing": px(0.56), "line_height": {"unit": "em", "size": 1.2, "sizes": []}}),
        },
    )


def footer_links(items, inline_mobile=False):
    s = {
        "view": "traditional",
        "icon_list": [list_item(t, u) for t, u in items],
        "space_between": px(14),
        "text_color": "rgba(255,255,255,0.78)",
        "text_color_hover": ORANGE,
        **typo("icon_typography", "Barlow", 15, 500),
        "_css_classes": "aa-footer-links" + (" aa-inline-mobile" if inline_mobile else ""),
    }
    return widget("icon-list", s)


def footer_col(title, items, delay, extra=None, inline_mobile=False):
    s = {
        "flex_direction": "column",
        "flex_gap": gap(14),
        "_flex_size": "custom",
        "_flex_grow": 1,
        "_flex_shrink": 1,
        "width_mobile": {"unit": "%", "size": 100, "sizes": []},
        "padding": box(0, 0, 0, 0),
        "animation": "aaFadeUp",
        "animation_delay": delay,
    }
    s.update(extra or {})
    return container(s, [footer_title(title), footer_links(items, inline_mobile)])


def build_footer():
    brand = container(
        {
            "flex_direction": "column",
            "flex_gap": gap(20),
            "width": px(300),
            "width_mobile": {"unit": "%", "size": 100, "sizes": []},
            "_flex_size": "none",
            "padding": box(0, 0, 0, 0),
            "animation": "aaFadeUp",
        },
        [
            logo(123, 90),
            widget(
                "text-editor",
                {
                    "editor": "<p>Bird control and pest control specialists serving homes and businesses in Dubai since 2012.</p>",
                    "text_color": "rgba(255,255,255,0.65)",
                    **typo("typography", "Barlow", 16, 400, {"line_height": {"unit": "em", "size": 1.65, "sizes": []}}),
                    "typography_font_size_mobile": px(15),
                },
            ),
        ],
    )
    h = "{{HOME}}"
    quick = footer_col(
        "Quick links",
        [("Home", f"{h}/"), ("About Us", f"{h}/about-us/"), ("Products", f"{h}/products/"), ("Gallery", f"{h}/gallery/"), ("Blog", f"{h}/blog/"), ("Contact Us", f"{h}/contact-us/")],
        100,
        hide("mobile"),
    )
    services = footer_col(
        "Our services",
        [
            ("Bird Net Installation", f"{h}/bird-net-installation/"),
            ("Bird Spikes Installation", f"{h}/bird-spikes-installation/"),
            ("Bird Repellent Gel", f"{h}/bird-repellent-gel/"),
            ("Bird Wire System", f"{h}/bird-wire-system/"),
            ("General Pest Control", f"{h}/pest-control/"),
            ("Anti-Termite Treatment", f"{h}/anti-termite-treatment/"),
        ],
        200,
        inline_mobile=True,
    )
    best = footer_col(
        "Best services",
        [("Birds", f"{h}/birds/"), ("Rodents", f"{h}/pest-control/#rodents"), ("Bed Bugs", f"{h}/pest-control/#bed-bugs"), ("Mosquitoes", f"{h}/pest-control/#mosquitoes"), ("Cockroaches", f"{h}/cockroach-control/"), ("Termites", f"{h}/anti-termite-treatment/")],
        300,
        hide("mobile"),
    )
    contact = footer_col(
        "Contact",
        [("+971 52 777 3198", "tel:+971527773198"), ("+971 4 273 7473", "tel:+97142737473"), ("alaseelservicesuae@gmail.com", "mailto:alaseelservicesuae@gmail.com"), ("Umm Ramool, Dubai, UAE", ""), ("P.O. Box 440575", "")],
        400,
        inline_mobile=True,
    )
    cols = container(
        {
            "flex_direction": "row",
            "flex_direction_tablet": "row",
            "flex_direction_mobile": "column",
            "flex_wrap_tablet": "wrap",
            "flex_gap": gap(48),
            "flex_gap_tablet": gap(36),
            "flex_gap_mobile": gap(24),
            "padding": box(0, 0, 0, 0),
            "css_classes": "aa-footer-cols",
        },
        [brand, quick, services, best, contact],
    )
    bottom_text = {
        "text_color": "rgba(255,255,255,0.5)",
        **typo("typography", "Barlow", 14, 400, {"line_height": {"unit": "em", "size": 1.4, "sizes": []}}),
        "typography_font_size_mobile": px(13),
    }
    bottom = container(
        {
            "flex_direction": "row",
            "flex_direction_mobile": "row",
            "flex_wrap_mobile": "wrap",
            "flex_justify_content": "space-between",
            "flex_justify_content_mobile": "flex-start",
            "flex_gap": gap(12),
            "flex_gap_mobile": gap(4),
            "padding": box(24, 0, 0, 0),
            "border_border": "solid",
            "border_width": box(1, 0, 0, 0),
            "border_color": "rgba(255,255,255,0.1)",
            "css_classes": "aa-footer-bottom",
        },
        [
            widget("text-editor", {"editor": "<p>© [aa_year] Al Aseel Services. All rights reserved.</p>", **bottom_text}),
            widget("text-editor", {"editor": "<p>Website by Soharon Infotech</p>", **bottom_text}),
        ],
    )
    main = container(
        {
            "content_width": "boxed",
            "boxed_width": px(1200),
            "flex_direction": "column",
            "flex_gap": gap(56),
            "flex_gap_mobile": gap(28),
            "padding": box(80, 20, 36, 20),
            "padding_mobile": box(40, 20, 28, 20),
            "background_background": "classic",
            "background_color": NAVY_DARK,
            "__globals__": {"background_color": "globals/colors?id=accent"},
            "css_classes": "aa-footer-part",
        },
        [cols, bottom],
    )

    def bar_button(text, url, color, icon):
        return widget(
            "button",
            {
                "text": text,
                "link": link(url),
                "selected_icon": {"value": icon, "library": "fa-brands" if "whatsapp" in icon else "fa-solid"},
                "icon_align": "left",
                "icon_indent": px(8),
                **typo("typography", "Barlow", 15, 700),
                "button_text_color": "#FFFFFF",
                "background_background": "classic",
                "background_color": color,
                "border_radius": box(6, 6, 6, 6),
                "text_padding": box(15, 20, 15, 20),
                "align": "justify",
                "_flex_size": "grow",
            },
        )

    sticky_bar = container(
        {
            "flex_direction": "row",
            "flex_gap": gap(10),
            "padding": box(12, 16, 12, 16),
            "background_background": "classic",
            "background_color": "#FFFFFF",
            "css_classes": "aa-mobile-bar",
            **hide("desktop", "tablet"),
        },
        [
            bar_button("Call now", "tel:+971527773198", NAVY, "fas fa-phone-alt"),
            bar_button("WhatsApp", "https://wa.me/971527773198", WHATSAPP, "fab fa-whatsapp"),
        ],
    )
    return [main, sticky_bar]


if __name__ == "__main__":
    os.makedirs(OUT, exist_ok=True)
    for name, tree in (("header", build_header()), ("footer", build_footer())):
        with open(os.path.join(OUT, f"{name}.json"), "w") as fh:
            json.dump(tree, fh, indent=1, ensure_ascii=False)
        print("wrote", name)
