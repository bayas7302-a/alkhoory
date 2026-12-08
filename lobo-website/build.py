#!/usr/bin/env python3
"""Lobo Tailors website generator.

Builds the five pages (Home, About Us, Services, Showroom, Contact Us) as native Elementor
(container + heading / text-editor / image / button / html widgets) and pushes them to the
WordPress site over the REST API.  Design and motion live in assets/lobo.css + assets/lobo.js,
which are injected into every page through one "Site styles & scripts" HTML widget.

  python3 build.py            # build + push all pages
  python3 build.py home about # only some pages
  python3 build.py --dry      # write JSON to out/ only

Credentials: env LOBO_WP_USER / LOBO_WP_APP_PASSWORD (WordPress application password).
"""
import base64, json, os, random, re, sys, urllib.request

HERE = os.path.dirname(os.path.abspath(__file__))
SITE = os.environ.get('LOBO_WP_URL', 'https://soharon.co.uk/lobo').rstrip('/')
USER = os.environ.get('LOBO_WP_USER', 'admin')
PASS = os.environ.get('LOBO_WP_APP_PASSWORD', '')
random.seed(1978)

# ---------------------------------------------------------------- media
MEDIA = json.load(open(os.path.join(HERE, 'media.json')))


def media(slot):
    m = MEDIA.get(slot)
    if not m:
        raise KeyError('missing media slot ' + slot)
    return m


# ---------------------------------------------------------------- elementor element helpers
def _id():
    return '%07x' % random.getrandbits(28)


def con(cls='', *children, tag=None, link=None, direction='column'):
    s = {'content_width': 'full', 'flex_direction': direction, 'css_classes': cls}
    if tag:
        s['html_tag'] = tag
    if link:
        s['html_tag'] = 'a'
        s['link'] = {'url': link, 'is_external': '', 'nofollow': ''}
    kids = [c for c in children if c]
    return {'id': _id(), 'elType': 'container', 'isInner': False, 'settings': s, 'elements': kids}


def w(kind, settings, cls=''):
    settings = dict(settings)
    if cls:
        settings['_css_classes'] = cls
    return {'id': _id(), 'elType': 'widget', 'widgetType': kind, 'settings': settings, 'elements': []}


def h(text, tag='h2', cls=''):
    return w('heading', {'title': text, 'header_size': tag}, cls)


def p(html, cls=''):
    if not html.lstrip().startswith('<'):
        html = '<p>' + html + '</p>'
    return w('text-editor', {'editor': html}, cls)


def img(slot, cls='lb-img', size='full'):
    m = media(slot)
    return w('image', {'image': {'id': m['id'], 'url': m['url'], 'alt': m.get('alt', '')}, 'image_size': size}, cls)


def btn(text, url, cls='lb-link'):
    return w('button', {'text': text, 'link': {'url': url, 'is_external': '', 'nofollow': ''}}, cls)


def html(code, cls=''):
    return w('html', {'html': code}, cls)


def eyebrow(t, cls=''):
    return p(t, ('lb-eyebrow ' + cls).strip())


def title(t, tag='h2', cls='', rule=False):
    return h(t, tag, 'lb-title lb-rv' + (' lb-title-rule' if rule else '') + (' ' + cls if cls else ''))


# ---------------------------------------------------------------- links / contact data
def U(slug=''):
    return SITE + '/' + (slug + '/' if slug else '')


PAGES = {'home': ('Home', ''), 'about': ('About Us', 'about-us'), 'services': ('Services', 'services'),
         'showroom': ('Showroom', 'showroom'), 'contact': ('Contact Us', 'contact-us')}
SHOWROOM_TEL, FACTORY_TEL = '+971 4 352 3760', '+971 4 282 1666'   # main showroom line (Bur Dubai), factory
EMAIL, EMAIL2 = 'info@lobotailor.ae', 'lobotl2@eim.ae'
INSTAGRAM, FACEBOOK = 'https://www.instagram.com/lobotailors.ae/', 'https://www.facebook.com/lobotailors.ae/'


def tel(n):
    return 'tel:' + re.sub(r'[^\d+]', '', n)


ICON = {
    'pin': '<svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.6"/></svg>',
    'phone': '<svg viewBox="0 0 24 24"><path d="M5 3.5h3.2l1.6 4-2 1.3a11 11 0 0 0 5.4 5.4l1.3-2 4 1.6V17a2.5 2.5 0 0 1-2.7 2.5C9.6 19 5 14.4 4.5 6.2A2.5 2.5 0 0 1 5 3.5Z"/></svg>',
    'mail': '<svg viewBox="0 0 24 24"><rect x="3" y="5.5" width="18" height="13" rx="1"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg>',
    'store': '<svg viewBox="0 0 24 24"><path d="M3.5 9.5 5 4.5h14l1.5 5M4.5 9.5V20h15V9.5M3.5 9.5a2.8 2.8 0 0 0 5.6 0 2.8 2.8 0 0 0 5.8 0 2.8 2.8 0 0 0 5.6 0M10 20v-5h4v5"/></svg>',
    'factory': '<svg viewBox="0 0 24 24"><path d="M3 20V10l5 3V10l5 3V6h3l1 3h3v11Z M7 17h2M11 17h2M15 17h2"/></svg>',
    'clock': '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>',
    'ig': '<svg viewBox="0 0 24 24"><path d="M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4Zm0 7.8a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2Zm6-8a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0ZM21.4 8.3c-.1-1.5-.4-2.8-1.5-3.9S17.5 3 16 2.9C14.4 2.8 9.6 2.8 8 2.9 6.5 3 5.2 3.3 4.1 4.4S2.6 6.8 2.6 8.3c-.1 1.6-.1 6.4 0 8 .1 1.5.4 2.8 1.5 3.9s2.4 1.4 3.9 1.5c1.6.1 6.4.1 8 0 1.5-.1 2.8-.4 3.9-1.5s1.4-2.4 1.5-3.9c.1-1.6.1-6.4 0-8Zm-2 9.7a3.1 3.1 0 0 1-1.8 1.8c-1.2.5-4.1.4-5.6.4s-4.4.1-5.6-.4a3.1 3.1 0 0 1-1.7-1.8c-.5-1.2-.4-4.1-.4-5.6s-.1-4.4.4-5.6a3.1 3.1 0 0 1 1.8-1.7C7.6 4.6 10.5 4.7 12 4.7s4.4-.1 5.6.4a3.1 3.1 0 0 1 1.8 1.8c.5 1.2.4 4.1.4 5.6s.1 4.4-.4 5.5Z"/></svg>',
    'fb': '<svg viewBox="0 0 24 24"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21Z"/></svg>',
    'arrow': '<svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
    'up': '<svg viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></svg>',
}
VALUE_ICONS = {  # name -> (svg body, short line). Paths use pathLength="1" so CSS can draw them on.
    'Communication': ('<g class="a"><path pathLength="1" d="M5 9h24v15H15l-6 5v-5H5Z"/><path pathLength="1" d="M11 15h12M11 19h8"/></g>'
                      '<g class="b"><path pathLength="1" d="M33 17h10v14h-4v5l-6-5H21v-3"/></g>',
                      'Clear, open dialogue from the first meeting to the final fitting.'),
    'Trust &amp; Integrity': ('<path pathLength="1" d="M24 4 8 10.5v11C8 32 15 39.5 24 44c9-4.5 16-12 16-22.5v-11Z"/><path class="k" pathLength="1" d="m16.5 24 5.5 5.5 10-11"/>',
                              'Honest advice, fair dealing and promises we keep.'),
    'Commitment': ('<circle pathLength="1" cx="22" cy="26" r="17"/><circle pathLength="1" cx="22" cy="26" r="10"/><circle pathLength="1" cx="22" cy="26" r="3"/>'
                   '<g class="dart"><path pathLength="1" d="M22 26 40 8"/><path pathLength="1" d="M35 6.5 40.5 7.5 41.5 13"/></g>',
                   'Every garment made to standard and delivered on time.'),
    'Responsibility': ('<g class="leaf"><path pathLength="1" d="M24 42c-9-4-14-11-14-20 7 0 11 2 14 6 3-4 7-6 14-6 0 9-5 16-14 20Z"/>'
                       '<path pathLength="1" d="M24 42V28"/></g><path class="sprout" pathLength="1" d="M24 19c-2.2-3.2-2.2-7.4 0-11.5 2.2 4.1 2.2 8.3 0 11.5Z"/>',
                       'Ethical sourcing, fair employment and care for our community.'),
}


# ---------------------------------------------------------------- shared blocks
THEME_DIR = os.path.join(HERE, 'theme', 'lobo-child')
THEME_ACTIVE = False   # set in __main__: True when the "lobo-child" theme is active on the site


def styles_widget():
    """Only used until the child theme is active (the theme enqueues the same CSS/JS itself)."""
    css = open(os.path.join(HERE, 'assets', 'lobo.css')).read()
    js = open(os.path.join(HERE, 'assets', 'lobo.js')).read()
    css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)
    css = re.sub(r'\s*\n\s*', '\n', css)
    code = ('<script>document.documentElement.classList.add("lb-js");</script>\n'
            '<style id="lobo-site-css">\n' + css + '\n</style>\n<script id="lobo-site-js">\n' + js + '\n</script>')
    return html(code, 'lb-assets')


def render_part(which):
    """Render the child theme's header/footer part with PHP (same markup the theme outputs)."""
    import subprocess
    return subprocess.run(['php', os.path.join(HERE, 'theme', 'render.php'), which, SITE, media('logo-white')['url']],
                          check=True, capture_output=True, text=True).stdout


def header_widget():
    return html(render_part('header'), 'lb-header-w')


def footer_widget():
    return html(render_part('footer'), 'lb-footer-w')


def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


def make_theme():
    """Refresh theme assets + data and zip the child theme to dist/lobo-child.zip."""
    import html as H, shutil, zipfile
    os.makedirs(os.path.join(THEME_DIR, 'assets'), exist_ok=True)
    for f in ('lobo.css', 'lobo.js'):
        shutil.copy(os.path.join(HERE, 'assets', f), os.path.join(THEME_DIR, 'assets', f))
    def php(v, ind=2):
        t = '\t' * ind
        if isinstance(v, dict):
            return 'array(\n' + ''.join('%s\t%s => %s,\n' % (t, php_str(k), php(x, ind + 1)) for k, x in v.items()) + t + ')'
        if isinstance(v, list):
            return 'array(\n' + ''.join('%s\t%s,\n' % (t, php(x, ind + 1)) for x in v) + t + ')'
        return php_str(str(v))
    data = ("<?php\n/**\n * Lobo Tailors site data used by the header and footer. Generated by build.py.\n"
            " * A live copy (pattern \"Lobo site data\", JSON) overrides this when present.\n */\n"
            "defined( 'ABSPATH' ) || exit;\n\nfunction lobo_site_data() {\n\treturn " + php(site_data(), 1) + ";\n}\n")
    open(os.path.join(THEME_DIR, 'inc', 'data.php'), 'w').write(data)
    os.makedirs(os.path.join(HERE, 'dist'), exist_ok=True)
    out = os.path.join(HERE, 'dist', 'lobo-child.zip')
    with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
        for root, _, files in os.walk(THEME_DIR):
            for f in files:
                full = os.path.join(root, f)
                z.write(full, os.path.join('lobo-child', os.path.relpath(full, THEME_DIR)))
    print('theme zip ->', out)


def shapes():
    return html('<div class="lb-shapes" aria-hidden="true"><i></i><i></i><i></i></div>', 'lb-shapes-w')


def banner(t, crumb, sub, bg):
    return con('lb-banner lb-pattern',
               img(bg, 'lb-banner-bg'), shapes(),
               con('lb-banner-in lb-wrap',
                   p('<a href="%s">Home</a> &nbsp;/&nbsp; %s' % (U(), crumb), 'lb-crumb lb-rv'),
                   h(t, 'h1', 'lb-banner-title lb-rv'),
                   p(sub, 'lb-banner-sub lb-rv') if sub else None), tag='section')


def tagline(big, small):
    return con('lb-tagline lb-center lb-wrap', h(big, 'h2', 'lb-big lb-rv'), p(small, 'lb-small lb-rv'), tag='section')


def split(img_slot, eb, ttl, body_html, link=None, rev=False, panel_cls=''):
    panel = con('lb-split-panel lb-pattern lb-pattern-dark ' + panel_cls + (' lb-rv-l' if rev else ' lb-rv-r'),
                eyebrow(eb), title(ttl, rule=True), p(body_html, 'lb-body lb-rv'),
                btn(link[0], link[1]) if link else None)
    return con('lb-split' + (' lb-rev' if rev else ''), img(img_slot, 'lb-img lb-breathe'), panel, tag='section')


def words_band(words):
    return con('lb-words', con('lb-marquee', con('lb-track', *[con('lb-word', h(x, 'p')) for x in words])))


CLIENTS = ["Burj Al Arab", "Jumeirah Group", "Planet", "Waldorf Astoria", "Pullman", "Conrad Abu Dhabi", "Miramar Al Aqah",
           "Al-Futtaim", "Emirates", "Bvlgari", "Ce La Vi", "Etihad Airways", "Presidential Flight", "Gulf Wings",
           "Al Ain Rotana", "Damac", "dnata", "Sofitel The Palm", "25hours Hotels", "Al Habtoor Polo Resort", "Tryano",
           "bp", "JetLuxe", "Park Hyatt Abu Dhabi", "ADIB", "Emaar", "Genavco", "Tarco Air", "ExecuJet", "Anantara The Palm"]


def clients(eb='Our Valued Clients', ttl="Trusted by the Region's Leading Brands"):
    row = lambda idx: con('lb-marquee' + (' lb-rev' if idx else ''),
                          con('lb-track', *[con('lb-logo', img('client-%02d' % i, 'lb-logo-img')) for i in range(idx * 15, idx * 15 + 15)]))
    return con('lb-clients lb-center',
               con('lb-wrap', eyebrow(eb, 'lb-rv'), title(ttl)),
               row(0), row(1), tag='section')


STEPS = [  # (rail label, title, note, description, image slot)
    ('Enquiry', 'Enquiry &amp; Initial Meeting', '', 'Our sales team meets you to understand your brand, your people and every garment your teams need.', 'pdf-handshake'),
    ('Design', 'Designs Proposal', 'If required', 'Our designers propose uniform concepts inspired by the values and heritage of your company.', 'pdf-workshop-cutting'),
    ('Fabrics', 'Fabric Presentation', 'After approval', 'We present fabrics from the best mills in the world and advise on suitability, comfort and care.', 'fabric-swatches'),
    ('Samples', 'Uniform Sample Presentation', 'If required', 'A sample uniform is made so you can see, touch and approve the design before production begins.', 'showroom'),
    ('Order', 'Order Confirmation', 'After approval', 'Designs, fabrics and quantities are confirmed, and a clear production schedule is agreed.', 'hero-3'),
    ('Measure', 'Staff Measurements', '', 'Our master cutters take precise measurements of every staff member, on site at your premises.', 'pdf-measure'),
    ('Trials', 'Uniform Trials', 'Wearer trials', 'Your staff wear the uniforms at work, and their feedback refines the final fit and finish.', 'consult'),
    ('Production', 'Final Production &amp; Quality Testing', '', 'Hundreds of in-house tailors produce your order, and every garment is checked against our quality standards.', 'pdf-workshop-sewing'),
    ('Delivery', 'Deliverables', 'On time', 'Your uniforms arrive on time and ready to wear, with continued support for new staff and re-orders.', 'hero-1'),
]


def process_html():
    n = len(STEPS)
    rail = ''.join(
        '<button type="button" role="tab" class="lb-pr__dot%s" aria-selected="%s" aria-controls="lb-pr-p%d" id="lb-pr-t%d" data-i="%d">'
        '<span class="lb-pr__pin"><i></i></span><span class="lb-pr__lbl">%s</span></button>'
        % (' is-on' if k == 0 else '', 'true' if k == 0 else 'false', k, k, k, s[0]) for k, s in enumerate(STEPS))
    pics = ''.join('<img src="%s" alt="" loading="lazy" class="%s">' % (media(s[4])['url'], 'is-on' if k == 0 else '') for k, s in enumerate(STEPS))
    panels = ''.join(
        '<div class="lb-pr__panel%s" role="tabpanel" id="lb-pr-p%d" aria-labelledby="lb-pr-t%d">'
        '<p class="lb-pr__kicker">Step %d of %d%s</p><h3 class="lb-pr__title">%s</h3><p class="lb-pr__text">%s</p></div>'
        % (' is-on' if k == 0 else '', k, k, k + 1, n, (' &middot; ' + s[2]) if s[2] else '', s[1], s[3]) for k, s in enumerate(STEPS))
    arrow = ICON['arrow']
    return ('<div class="lb-pr" data-ms="6000">'
            '<div class="lb-pr__rail" role="tablist" aria-label="Our process"><span class="lb-pr__line" aria-hidden="true"><i></i></span>' + rail + '</div>'
            '<div class="lb-pr__stage"><div class="lb-pr__media">' + pics + '</div>'
            '<div class="lb-pr__body"><div class="lb-pr__panels">' + panels + '</div>'
            '<div class="lb-pr__nav"><button type="button" class="lb-pr__prev" aria-label="Previous step">' + arrow + '</button>'
            '<span class="lb-pr__bar" aria-hidden="true"><i></i></span>'
            '<button type="button" class="lb-pr__next" aria-label="Next step">' + arrow + '</button></div></div></div></div>')


def process(eb='How We Work', ttl='From First Meeting to Final Fitting'):
    return con('lb-process lb-sec lb-center',
               con('lb-wrap', eyebrow(eb, 'lb-rv'), title(ttl),
                   p('A proven process, refined over four decades, that takes every programme from the first conversation to the final delivery.', 'lb-lead lb-rv'),
                   html(process_html(), 'lb-rv lb-pr-w')), tag='section')


def cta(bg='showroom'):
    return con('lb-cta', img(bg, 'lb-cta-bg lb-parallax'),
               con('lb-cta-box lb-rv', h('We Work Hard at Getting It Right', 'h2'),
                   p('Wearer trials &middot; Quality testing &middot; On-time delivery', 'lb-small'),
                   btn('Get a Quote', U('contact-us') + '#enquiry', 'lb-btn lb-ghost')), tag='section')


def form_html(stack=False, alt=False):
    f = 'lb-form__f' + (' lb-alt' if alt else '')
    row1 = (f'<div class="{f}"><input id="n{{k}}" name="name" placeholder=" " required><label for="n{{k}}">Name</label></div>'
            f'<div class="{f}"><input id="e{{k}}" name="email" type="email" placeholder=" " required><label for="e{{k}}">Email</label></div>'
            f'<div class="{f}"><input id="p{{k}}" name="phone" type="tel" placeholder=" "><label for="p{{k}}">Phone number</label></div>')
    k = 's' if stack else 'r'
    row1 = row1.replace('{k}', k)
    return (f'<form class="lb-form{" lb-form--stack" if stack else ""}" data-to="{EMAIL}" novalidate>'
            f'<div class="lb-form__row">{row1}</div>'
            f'<div class="{f}"><textarea id="q{k}" name="query" placeholder=" " required></textarea><label for="q{k}">Query</label></div>'
            f'<div class="lb-form__submit"><button type="submit">Submit</button></div>'
            f'<p class="lb-form__ok">Thank you &mdash; your email app has opened with your message. Just press send and our team will get back to you shortly.</p>'
            f'</form>')


def form_section(eb='Contact Us', ttl='Ready to Work With Us?'):
    s = con('lb-form-sec', con('lb-wrap', eyebrow(eb, 'lb-rv'), title(ttl), html(form_html(), 'lb-rv')), tag='section')
    s['settings']['_element_id'] = 'enquiry'
    return s


def values():
    def item(name, svg, line):
        icon = ('<div class="lb-vi"><svg class="lb-vi__ring" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="48"/></svg>'
                '<svg class="lb-vi__ico" viewBox="0 0 48 48" aria-hidden="true">%s</svg></div>' % svg)
        return con('lb-value lb-rv', html(icon), h(name, 'h3', 'lb-value-t'), p(line, 'lb-value-d'))
    return con('lb-values-sec', con('lb-values lb-wrap', *[item(n, s, l) for n, (s, l) in VALUE_ICONS.items()]), tag='section')


def page(*sections):
    if THEME_ACTIVE:   # header, footer and site CSS/JS come from the child theme
        return [con('lb-site', *sections)]
    return [con('lb-site', styles_widget(), header_widget(), *sections, footer_widget())]


# ---------------------------------------------------------------- copy (from the Lobo Tailors company profile)
ABOUT_1 = 'In 1978, Lobo Tailors was established in the United Arab Emirates. Since then, it has grown to become the leading supplier of bespoke clothing around the country.'
ABOUT_2 = 'We fabricate garments with a twist on designs inspired by the values and heritage of each client we serve. Through innovative designs, improved tailoring methods and quality fabrics, we boldly produce garments that are sophisticated and elegant &mdash; and our passion for garment manufacturing lets us build long-term relationships with our clients.'
ABOUT_3 = 'Lobo Tailors practises corporate social responsibility by sharing its successes with charitable organisations, treating its employees with justice, sourcing its fabrics and machinery from the most ethical companies and, most importantly, conforming with the labour laws of the United Arab Emirates.'
WHY_1 = 'With over 40 years of experience in the tailoring industry, we have stayed true to our promise to provide the highest quality uniforms and bespoke suits &mdash; continuously innovating our process to keep up with the trends.'
WHY_2 = 'Our sales team meets every client and covers all garment requirements. Our designers then advise on fabric suitability and design practicalities, and samples are provided on request. Our master cutters make sure the best fit is achieved, conducting &ldquo;wearer trials&rdquo; and gathering feedback for the final refinement of every garment.'
WHY_3 = 'With hundreds of in-house professional tailors we craft garments and deliver them on time, using fabrics meticulously sourced from the best suppliers in the world.'
SERVICES_INTRO = 'Lobo Tailors is passionate about supplying exclusively-designed uniforms and bespoke suits around the United Arab Emirates. Along with these, we supply uniform accessories such as belts, buckles, badges, cuff links, caps, epaulets, scarves and tie pins.'

SERVICES = [  # (slot, title, category, text)
    ('svc-corporate', 'Corporate Uniforms', 'corporate', 'Sharp, comfortable office wear that carries your brand identity in every detail.'),
    ('svc-hotel', 'Hotels &amp; Restaurant Uniforms', 'hospitality', 'Front-of-house, kitchen and housekeeping uniforms made for long shifts and lasting impressions.'),
    ('svc-aviation', 'Aviation Uniforms', 'aviation', 'Cabin crew, pilot and ground-staff uniforms tailored to the standards of the region&rsquo;s airlines.'),
    ('svc-facility', 'Facility Management Uniforms', 'corporate', 'Hard-wearing, easy-care garments for maintenance, cleaning and facility teams.'),
    ('svc-retail', 'Retail Uniforms', 'corporate', 'Smart, practical staff wear that complements your store and your brand.'),
    ('svc-events', 'Events Management &amp; Catering Uniforms', 'hospitality', 'Elegant service wear for banqueting, catering and event teams.'),
    ('svc-industrial', 'Industrial &amp; Construction Uniforms', 'industrial', 'Durable coveralls and workwear built for safety and the demands of the site.'),
    ('svc-healthcare', 'Healthcare Uniforms', 'public', 'Scrubs, coats and clinical wear that are comfortable, hygienic and professional.'),
    ('svc-school', 'School Uniforms', 'public', 'Smart, durable school wear in your colours, made to fit every student.'),
    ('svc-security', 'Security Uniforms', 'industrial', 'Authoritative, functional uniforms for security and guarding teams.'),
    ('svc-sports', 'Sports Uniforms', 'public', 'Performance team kits and club wear, finished with your crest and colours.'),
    ('svc-spa', 'Saloon &amp; Spa Uniforms', 'hospitality', 'Calm, refined tunics and therapist wear for salons, spas and wellness centres.'),
]
FILTERS = [('all', 'All'), ('hospitality', 'Hospitality'), ('corporate', 'Corporate &amp; Retail'), ('aviation', 'Aviation'),
           ('industrial', 'Industrial &amp; Security'), ('public', 'Healthcare, Education &amp; Sports')]
ACCESSORIES = ['Belts', 'Buckles', 'Badges', 'Cuff links', 'Caps', 'Epaulets', 'Scarves', 'Tie pins']


def card(slot, t, text=None, cat=None, tag=None, link=None):
    return con('lb-card' + (' lb-cat-' + cat if cat else ''),
               con('lb-card-img-w', p(tag, 'lb-card-tag') if tag else None, img(slot, 'lb-img lb-card-img')) if tag else img(slot, 'lb-img lb-card-img'),
               h(t, 'h3', 'lb-card-title'), p(text, 'lb-card-text') if text else None, link=link)


# ================================================================ PAGES
def home():
    def slide(bg, eb, t, sub, b):
        return con('lb-slide', img(bg, 'lb-slide-bg'),
                   con('lb-slide-content', eyebrow(eb), h(t, 'h2', 'lb-slide-title'), p(sub, 'lb-slide-sub'), btn(b[0], b[1], 'lb-btn')))
    seal = html('<div class="lb-seal" aria-hidden="true"><svg viewBox="0 0 160 160"><defs><path id="lbc" d="M80 80m-62 0a62 62 0 1 1 124 0a62 62 0 1 1-124 0"/></defs>'
                '<circle cx="80" cy="80" r="76" fill="none" stroke="rgba(255,255,255,.35)"/><circle cx="80" cy="80" r="46" fill="rgba(97,53,60,.55)"/>'
                '<text fill="#fff" font-family="Cinzel" font-size="12.5" letter-spacing="4.2"><textPath href="#lbc">DRESSING PEOPLE &#183; SINCE 1978 &#183; LOBO TAILORS &#183;</textPath></text></svg><b>1978</b></div>', 'lb-seal-w')
    hero = con('lb-hero',
               con('lb-slides',
                   slide('hero-1', 'Lobo Tailors &middot; Dubai', 'Dressing People Since 1978', 'Bespoke suits &amp; exclusively-designed uniforms', ('Discover our story', U('about-us'))),
                   slide('hero-3', 'Corporate &amp; Industry Uniforms', 'Uniforms That Carry Your Brand', 'Hospitality &middot; Aviation &middot; Corporate &middot; Healthcare', ('Explore services', U('services'))),
                   slide('hero-2', 'Bespoke Tailoring', 'Crafted to Your Measure', 'Master cutters &middot; Finest fabrics &middot; Perfect fit', ('Visit the showroom', U('showroom')))),
               shapes(), seal, tag='section')
    cards = con('lb-cards',
                card('svc-corporate', 'Corporate Uniforms', 'Tailored office wear that carries your brand identity in every detail.', link=U('services')),
                card('svc-hotel', 'Hospitality Uniforms', 'Hotel, restaurant and catering uniforms made for long shifts and lasting impressions.', link=U('services')),
                card('svc-aviation', 'Aviation Uniforms', 'Cabin crew, pilot and ground-staff uniforms for the region&rsquo;s airlines.', link=U('services')),
                card('consult', 'Bespoke Suits', 'Hand-cut suits, made to your measure by our master cutters.', link=U('services')))
    stats = con('lb-stats',
                con('lb-mosaic', img('pdf-cutting-hands', 'lb-img lb-on-dark lb-breathe lb-tile-a'),
                    img('pdf-workshop-cutting', 'lb-img lb-on-dark lb-tile-b'), img('pdf-workshop-machine', 'lb-img lb-on-dark lb-tile-c')),
                con('lb-stats-panel lb-pattern lb-pattern-dark',
                    eyebrow('Lobo in Numbers', 'lb-rv'), title('Dressing the UAE&rsquo;s Finest', rule=True),
                    con('lb-stat-grid', *[con('lb-stat lb-rv', h(n, 'p', 'lb-num lb-count'), p(l, 'lb-lbl')) for n, l in
                                          [('1978', 'Established in the UAE'), ('40+', 'Years of experience'), ('100+', 'In-house tailors'),
                                           ('30+', 'Leading brands dressed'), ('12', 'Uniform sectors'), ('3', 'Showrooms in the UAE')]]),
                    btn('Read more', U('about-us'))), tag='section')
    return page(
        hero,
        tagline('Craftsmanship, Service &amp; Excellence', 'Dressing people across the United Arab Emirates since 1978'),
        split('pdf-scissors', 'Our Heritage', 'Over Four Decades of Craftsmanship',
              '<p>' + ABOUT_1 + '</p><p>We fabricate garments with a twist on designs inspired by the values and heritage of each client we serve &mdash; through innovative designs, improved tailoring methods and quality fabrics.</p>',
              ('Read more', U('about-us'))),
        con('lb-sec', con('lb-wrap', eyebrow('Services', 'lb-rv'), title('What We Do'), cards,
                          con('lb-center', btn('View all services', U('services')), tag=None)), tag='section'),
        split('pdf-measure', 'Why Lobo Tailors', 'Master Cutters, Perfect Fit',
              '<p>' + WHY_2 + '</p>', ('Talk to the expert', U('contact-us')), rev=True),
        words_band(['Bespoke Suits', 'Corporate Uniforms', 'Hospitality', 'Aviation', 'Healthcare', 'Since 1978']),
        clients(),
        stats,
        process(),
        split('accessories', 'One Stop Solution', 'Complete Uniform Programmes',
              '<p>From the first sketch to the final fitting, we deliver complete uniform programmes &mdash; including accessories such as belts, buckles, badges, cuff links, caps, epaulets, scarves and tie pins.</p><p>One partner, one standard of quality, every piece your team wears.</p>',
              ('Explore services', U('services'))),
        form_section(),
        cta(),
        values(),
    )


def about():
    leader = lambda portrait, eb, t, body, name, role, rev=False: con(
        'lb-sec' + (' lb-paper-bg' if rev else ''),
        con('lb-leader lb-wrap' + (' lb-rev' if rev else ''),
            con('lb-portrait-w lb-rv' + ('-r' if rev else '-l'), img(portrait, 'lb-img lb-portrait')),
            con('lb-leader-txt', eyebrow(eb, 'lb-rv'), title(t, rule=True), p(body, 'lb-quote lb-rv'),
                h(name, 'h3', 'lb-sign lb-rv'), p(role, 'lb-sign-role lb-rv'))), tag='section')
    band = con('lb-band lb-sec lb-pattern',
               con('lb-wrap', title('Four Decades of Tailoring Excellence'),
                   con('lb-band-grid', *[con('lb-stat lb-rv', h(n, 'p', 'lb-num lb-count'), p(l, 'lb-lbl')) for n, l in
                                         [('1978', 'Established'), ('40+', 'Years of experience'), ('100+', 'In-house tailors'),
                                          ('30+', 'Leading brands dressed'), ('12', 'Uniform sectors'), ('3', 'Showrooms across the UAE')]])), tag='section')
    mvv = con('lb-sec lb-pattern', con('lb-wrap lb-center', eyebrow('What Guides Us', 'lb-rv'), title('Mission, Vision &amp; Values'),
              con('lb-mvv',
                  con('lb-mvv-card lb-rv', p('01', 'lb-mvv-no'), h('Mission', 'h3'), p('Guided by the core values of craftsmanship, service and excellence, Lobo Tailors aims to provide the highest quality exclusively-designed uniforms and bespoke suits in the entire United Arab Emirates.')),
                  con('lb-mvv-card lb-rv', p('02', 'lb-mvv-no'), h('Vision', 'h3'), p('To carve confidence through outfits.')),
                  con('lb-mvv-card lb-rv', p('03', 'lb-mvv-no'), h('Values', 'h3'), p('<ul><li>Communication</li><li>Trust &amp; Integrity</li><li>Commitment</li><li>Responsibility</li></ul>'))))
              , tag='section')
    mvv['settings']['css_classes'] += ' lb-mvv-sec'
    film_imgs = ['pdf-workshop-cutting', 'craft-hands', 'pdf-workshop-sewing', 'pdf-cutting-hands', 'fabric-swatches', 'pdf-workshop-machine', 'pdf-measure', 'pdf-scissors']
    film = con('lb-film', con('lb-wrap lb-center', eyebrow('Inside Our Workshop', 'lb-rv'), title('Hundreds of Skilled Hands')),
               con('lb-marquee', con('lb-track', *[con('lb-frame', img(s, 'lb-frame-img', 'large')) for s in film_imgs[:4] + film_imgs[4:]])),
               con('lb-marquee lb-rev', con('lb-track', *[con('lb-frame', img(s, 'lb-frame-img', 'large')) for s in film_imgs[4:] + film_imgs[:4]])), tag='section')
    return page(
        banner('About Us', 'About Us', 'Dressing people since 1978', 'pdf-workshop-cutting'),
        tagline('Craftsmanship, Service &amp; Excellence', 'Passionate about tailoring since our conception in 1978'),
        split('craft-hands', 'About Lobo Tailors', 'Homegrown in the UAE Since 1978',
              '<p>' + ABOUT_1 + '</p><p>' + ABOUT_2 + '</p><p>' + ABOUT_3 + '</p>'),
        leader('pdf-ceo', 'A Message from the CEO', 'Serving According to Our Values',
               '<p>Since its establishment in 1978, Lobo Tailors has been committed to providing the highest quality services to all its clients. This commitment has earned high respect and a name in the tailoring industry across the entire region.</p>'
               '<p>Craftsmanship is part of our core values, and Lobo Tailors constantly carves innovative ways to develop its services so that it can meet the demands of the present generation.</p>'
               '<p>As Chief Executive Officer, I am dedicated to ensuring that we serve according to the values and promises of our company. Along with our management team, we will pursue improving our workforce&rsquo;s best practices, acquiring new technologies and creating partnerships that will help us achieve our company&rsquo;s vision.</p>'
               '<p>We look forward to excellently delivering the best tailoring services to all.</p>',
               'Khaled Al Remeithi', 'Chief Executive Officer'),
        leader('pdf-former-ceo', 'About Our Former CEO', 'The Man Who Started It All',
               '<p>Lobo Tailors would not be what it is today without Mr. Mushtaq Shaikh&rsquo;s hard work. Through his determination, perseverance and vision, the company remains widely known for quality tailoring services in the United Arab Emirates.</p>'
               '<p>His life and Lobo Tailors have been featured in media such as Khaleej Times and Emirates. Tycoons, celebrities and generations of local dignitaries stand as witnesses to all he achieved during his lifetime. His legacy will remain, and we will always be more than proud that there was a Mr. Mushtaq Shaikh who started it all.</p>',
               'Mushtaq Shaikh', 'Former CEO', rev=True),
        band,
        mvv,
        split('pdf-cutting-hands', 'Why Lobo Tailors?', 'True to Our Promise',
              '<p>' + WHY_1 + '</p><p>' + WHY_2 + '</p><p>' + WHY_3 + '</p>', ('Talk to the expert', U('contact-us')), rev=True),
        film,
        clients(),
        form_section(),
        cta('pdf-measure'),
        values(),
    )


def services():
    cats = dict(FILTERS)
    tabs = html('<div class="lb-tabs" role="tablist" aria-label="Filter services">' + ''.join(
        '<button type="button" role="tab" data-f="%s" class="%s">%s<sup>%02d</sup></button>' % (
            k, 'is-on' if k == 'all' else '', t, len(SERVICES) if k == 'all' else sum(1 for x in SERVICES if x[2] == k))
        for k, t in FILTERS) + '</div>', 'lb-rv')
    preview = con('lb-svx-preview lb-rv-l', *[img(s, 'lb-svx-pic' + (' is-on' if i == 0 else '')) for i, (s, t, c, d) in enumerate(SERVICES)],
                  html('<div class="lb-svx-cap"><p class="lb-svx-name">%s</p></div>' % SERVICES[0][1]))
    rows = []
    for i, (s, t, c, d) in enumerate(SERVICES):
        r = con('lb-svx-row lb-cat-' + c,
                img(s, 'lb-svx-thumb'),
                con('lb-svx-main', h(t, 'h3', 'lb-svx-title'), p(d, 'lb-svx-text')),
                p(cats[c], 'lb-svx-cat'),
                html('<span class="lb-svx-go" aria-hidden="true">%s</span>' % ICON['arrow']))
        r['settings']['_element_id'] = s
        rows.append(r)
    acc = con('lb-acc-list', *[con('lb-acc-item', p(a)) for a in ACCESSORIES])
    acc_panel = con('lb-split-panel lb-pattern lb-pattern-dark lb-rv-l', eyebrow('Uniform Accessories'), title('The Finishing Touches', rule=True),
                    p('<p>Every uniform programme can be completed with matching accessories, made and sourced to the same standard.</p>', 'lb-body lb-rv'), acc,
                    btn('Request a quote', U('contact-us') + '#enquiry'))
    return page(
        banner('Services', 'Services', 'Exclusively-designed uniforms and bespoke suits around the UAE.', 'hero-2'),
        con('lb-sec lb-svx-sec', con('lb-wrap',
            con('lb-svx-head', con('lb-svx-head-l', eyebrow('What We Do', 'lb-rv'), title('Uniforms for Twelve Industries')),
                p(SERVICES_INTRO, 'lb-svx-intro lb-rv')),
            tabs,
            con('lb-svx', preview, con('lb-svx-list', *rows))), tag='section'),
        split('consult', 'Bespoke Tailoring', 'Bespoke Suits',
              '<p>Alongside our uniform programmes, our master cutters create bespoke suits for individuals who expect the very best. Every suit begins with a consultation and precise measurements, is cut by hand from fabrics sourced from the finest mills, and is refined through fittings until it is perfect.</p>',
              ('Book a fitting', U('contact-us') + '#enquiry')),
        con('lb-split lb-rev', img('accessories', 'lb-img lb-breathe'), acc_panel, tag='section'),
        words_band(['Corporate', 'Hospitality', 'Aviation', 'Healthcare', 'Education', 'Security', 'Sports']),
        process(),
        form_section(),
        cta('fabric-swatches'),
        values(),
    )


LOCATIONS = [  # showrooms first; the factory last. Used by the Showroom locator, Contact page, header, footer and mobile menu.
    {'name': 'Al Barsha Showroom', 'short': 'Al Barsha', 'type': 'Showroom', 'emirate': 'Dubai', 'area': 'Al Barsha',
     'address': 'Street No. 3, Al Sabt Street, Al Barsha 1, Dubai', 'landmark': 'Al Barsha First',
     'phone': '+971 4 359 3670', 'email': EMAIL, 'map': 'Lobo Tailors, Al Sabt Street, Al Barsha 1, Dubai'},
    {'name': 'Bur Dubai Showroom', 'short': 'Bur Dubai', 'type': 'Showroom', 'emirate': 'Dubai', 'area': 'Bur Dubai',
     'address': 'Shop 12&ndash;14, Ground Floor, Mohammed Kunhi Building, Souk Al Kabeer, Bur Dubai', 'landmark': 'Behind York International Hotel',
     'phone': SHOWROOM_TEL, 'email': EMAIL, 'map': 'Lobo Tailors, Souk Al Kabeer, Bur Dubai, Dubai'},
    {'name': 'Abu Dhabi Showroom', 'short': 'Abu Dhabi', 'type': 'Showroom', 'emirate': 'Abu Dhabi', 'area': 'Al Danah',
     'address': 'Building 205, Sheikh Rashid Bin Saeed Street, Al Danah, Zone 1, Abu Dhabi', 'landmark': '',
     'phone': '+971 50 896 7047', 'email': EMAIL, 'map': 'Lobo Tailors, Sheikh Rashid Bin Saeed Street, Al Danah, Abu Dhabi'},
    {'name': 'Main Factory', 'short': 'Al Quoz', 'type': 'Factory', 'emirate': 'Dubai', 'area': 'Al Quoz',
     'address': 'Al Serkal Warehouse, Industrial Area 1, Al Quoz, Dubai', 'landmark': '',
     'phone': FACTORY_TEL, 'email': EMAIL2, 'note': 'Production, uniform programmes and corporate enquiries',
     'map': 'Al Serkal Warehouse, Al Quoz Industrial Area 1, Dubai'},
]
SHOWROOMS = [L for L in LOCATIONS if L['type'] == 'Showroom']
FACTORY = [L for L in LOCATIONS if L['type'] == 'Factory'][0]


def site_data():
    """Contact data for the theme's header/footer (also published live as JSON)."""
    import html as H
    loc = lambda L: {'name': L['name'], 'short': L['short'], 'address': H.unescape(L['address']), 'landmark': L.get('landmark', ''),
                     'tel': L['phone'], 'map': L['map']}
    return {'showrooms': [loc(L) for L in SHOWROOMS], 'showroom': loc([L for L in SHOWROOMS if L['phone'] == SHOWROOM_TEL][0]),
            'factory': loc(FACTORY), 'email': EMAIL, 'email2': EMAIL2, 'instagram': INSTAGRAM, 'facebook': FACEBOOK,
            'services': [{'title': H.unescape(t), 'anchor': s, 'image': media(s)['url']} for s, t, c, d in SERVICES]}


def locator_html():
    data = json.dumps(LOCATIONS, ensure_ascii=False)
    return r"""<div class="lb-loc" id="lb-locator">
<!-- EDIT LOCATIONS HERE: one object per showroom / factory -->
<script type="application/json" class="lb-loc-data">""" + data + r"""</script>
<div class="lb-loc__body"><div class="lb-loc__list"></div>
<div class="lb-loc__map"><iframe loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe></div></div>
</div>
<script>
(function(){
 var root=document.getElementById('lb-locator'); if(!root||root.dataset.ok) return; root.dataset.ok=1;
 var L=JSON.parse(root.querySelector('.lb-loc-data').textContent), list=root.querySelector('.lb-loc__list'), map=root.querySelector('iframe');
 var esc=function(s){return String(s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});};
 var q=function(s){return 'https://maps.google.com/maps?q='+encodeURIComponent(s)+'&z=15&output=embed';};
 var dir=function(s){return 'https://www.google.com/maps/dir/?api=1&destination='+encodeURIComponent(s);};
 var I={tel:'<svg viewBox="0 0 24 24"><path d="M5 3.5h3.2l1.6 4-2 1.3a11 11 0 0 0 5.4 5.4l1.3-2 4 1.6V17a2.5 2.5 0 0 1-2.7 2.5C9.6 19 5 14.4 4.5 6.2A2.5 2.5 0 0 1 5 3.5Z"/></svg>',
  mail:'<svg viewBox="0 0 24 24"><rect x="3" y="5.5" width="18" height="13" rx="1"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg>',
  pin:'<svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.6"/></svg>'};
 function focus(x,el){[].forEach.call(list.children,function(c){c.classList.toggle('is-on',c===el);c.setAttribute('aria-pressed',c===el?'true':'false');}); map.src=q(x.map||x.address);}
 L.forEach(function(x,i){var d=document.createElement('div'); d.className='lb-loc__item'; d.tabIndex=0; d.setAttribute('role','button');
  d.innerHTML='<span class="lb-loc__no">'+('0'+(i+1)).slice(-2)+'</span><div class="lb-loc__body2"><div class="lb-loc__type">'+esc(x.type)+' &middot; '+esc(x.emirate)+'</div><div class="lb-loc__name">'+esc(x.name)+'</div>'+
  '<div class="lb-loc__addr">'+x.address+(x.landmark?'<br><span class="lb-loc__lm">Landmark: '+esc(x.landmark)+'</span>':'')+(x.note?'<br><em>'+esc(x.note)+'</em>':'')+'</div>'+
  '<div class="lb-loc__meta"><a href="tel:'+x.phone.replace(/[^\d+]/g,'')+'">'+I.tel+esc(x.phone)+'</a>'+(x.email?'<a href="mailto:'+esc(x.email)+'">'+I.mail+'Email</a>':'')+
  '<a href="'+dir(x.map||x.address)+'" target="_blank" rel="noopener">'+I.pin+'Directions</a></div></div><span class="lb-loc__live">'+I.pin+'<b>On the map</b></span>';
  d.addEventListener('click',function(ev){if(ev.target.closest('a'))return; focus(x,d);});
  d.addEventListener('keydown',function(ev){if(ev.key==='Enter'||ev.key===' '){ev.preventDefault();focus(x,d);}});
  list.appendChild(d);});
 if(L.length) focus(L[0],list.firstChild);
})();
</script>"""


def showroom():
    return page(
        banner('Showroom', 'Showroom', 'Visit us in Al Barsha, Bur Dubai or Abu Dhabi.', 'showroom'),
        con('lb-sec', con('lb-wrap lb-center', eyebrow('Where to Find Us', 'lb-rv'), title('Find Lobo Tailors Near You'),
                          p('Select a location to see it on the map, call us or get directions.', 'lb-lead lb-rv'),
                          html(locator_html(), 'lb-rv')), tag='section'),
        split('consult', 'The Showroom Experience', 'Your Fitting, Your Way',
              '<p>Our showrooms in Al Barsha, Bur Dubai and Abu Dhabi are where every bespoke suit and uniform programme begins. Browse our fabric collections, meet our designers and master cutters, and have your measurements taken in a relaxed, private setting.</p>'
              '<p>Corporate clients are welcome to arrange staff measurements and uniform trials on site at their own premises.</p>',
              ('Book an appointment', U('contact-us') + '#enquiry')),
        clients('Trusted By', 'Dressing the Region&rsquo;s Leading Brands'),
        con('lb-sec lb-center', con('lb-wrap', eyebrow('Lobo Tailors', 'lb-rv'),
            h('The UAE&rsquo;s trusted name in bespoke suits and exclusively-designed uniforms since 1978.', 'h2', 'lb-title lb-rv lb-narrow'),
            p('Through innovative designs, improved tailoring methods and quality fabrics, we produce garments that are sophisticated and elegant &mdash; and deliver them on time.', 'lb-lead lb-rv')), tag='section'),
        cta('fabric-swatches'),
        values(),
    )


def contact():
    def row(icon, t, txt):
        return con('lb-info-row lb-rv', html('<div class="lb-info-ico">%s</div>' % ICON[icon]), h(t, 'h3'), p(txt, 'lb-info-txt'))
    first = SHOWROOMS[0]
    mapframe = html('<div class="lb-map-w"><iframe id="lb-cmap" loading="lazy" title="Lobo Tailors on the map" referrerpolicy="no-referrer-when-downgrade" '
                    'src="https://maps.google.com/maps?q=%s&amp;z=15&amp;output=embed"></iframe></div>' % first['map'].replace(' ', '+').replace(',', '%2C'), 'lb-rv-r lb-map-col')
    shops = ''.join(
        '<div class="lb-shop%s" data-map="%s"><strong>%s</strong>%s%s<br><a href="%s">%s</a>'
        '<button type="button" class="lb-shop__map">View on map</button></div>'
        % (' is-on' if k == 0 else '', L['map'], L['name'], L['address'],
           ('<br><span class="lb-shop__lm">Landmark: %s</span>' % L['landmark']) if L.get('landmark') else '', tel(L['phone']), L['phone'])
        for k, L in enumerate(SHOWROOMS))
    touch = con('lb-sec', con('lb-touch lb-wrap',
                              con('lb-touch-l', h('Get in Touch With Us', 'h2', 'lb-big lb-rv'), p('Looking forward to hearing from you', 'lb-small lb-rv'),
                                  row('store', 'Our showrooms', shops),
                                  row('factory', 'Main factory', '%s<br><a href="%s">%s</a>' % (FACTORY['address'], tel(FACTORY['phone']), FACTORY['phone'])),
                                  row('mail', 'Email us', '<a href="mailto:%s">%s</a><br><a href="mailto:%s">%s</a>' % (EMAIL, EMAIL, EMAIL2, EMAIL2))),
                              mapframe), tag='section')
    touch['elements'][0]['elements'][0]['settings']['css_classes'] += ' lb-tagline-l'
    query = con('lb-query lb-sec', con('lb-query-grid lb-wrap', img('consult', 'lb-img lb-breathe'),
                                       con('lb-query-form', h('Submit Your Queries', 'h2', 'lb-big lb-rv'),
                                           p('Tell us about your uniform programme or bespoke suit and our team will get back to you.', 'lb-rv'),
                                           html(form_html(stack=True, alt=True), 'lb-rv'))), tag='section')
    query['settings']['_element_id'] = 'enquiry'
    return page(
        banner('Contact Us', 'Contact Us', 'Let&rsquo;s talk about your next uniform programme or bespoke suit.', 'pdf-handshake'),
        touch, query, values())


BUILDERS = {'home': home, 'about': about, 'services': services, 'showroom': showroom, 'contact': contact}


# ---------------------------------------------------------------- push
def api(method, path, data=None):
    auth = 'Basic ' + base64.b64encode(('%s:%s' % (USER, PASS)).encode()).decode()
    req = urllib.request.Request(SITE + '/wp-json' + path, json.dumps(data).encode() if data is not None else None,
                                 {'Authorization': auth, 'Content-Type': 'application/json'}, method=method)
    return json.loads(urllib.request.urlopen(req, timeout=180).read())


def push(key, tree):
    name, slug = PAGES[key]
    ids = json.load(open(os.path.join(HERE, 'pages.json'))) if os.path.exists(os.path.join(HERE, 'pages.json')) else {}
    body = {'title': name if key != 'home' else 'Home', 'slug': slug or 'home', 'status': 'publish', 'template': 'elementor_header_footer' if THEME_ACTIVE else 'elementor_canvas',
            'meta': {'_elementor_edit_mode': 'builder', '_elementor_template_type': 'wp-page', '_elementor_version': '4.4.2',
                     '_elementor_data': json.dumps(tree)}}
    if key in ids:
        r = api('POST', '/wp/v2/pages/%d' % ids[key], body)
    else:
        r = api('POST', '/wp/v2/pages', body)
        ids[key] = r['id']
        json.dump(ids, open(os.path.join(HERE, 'pages.json'), 'w'), indent=1)
    print('%-9s -> %s (id %d)' % (key, r['link'], r['id']))
    return r


def publish_live_assets():
    """Publish lobo.css / lobo.js to the wp_block posts the child theme (>=1.0.1) reads."""
    found = api('GET', '/wp/v2/blocks?per_page=100&status=publish,draft&context=edit')
    have = {x['slug']: x['id'] for x in found}
    items = [('lobo-site-css', 'Lobo site CSS', open(os.path.join(HERE, 'assets', 'lobo.css')).read()),
             ('lobo-site-js', 'Lobo site JS', open(os.path.join(HERE, 'assets', 'lobo.js')).read()),
             ('lobo-site-data', 'Lobo site data', json.dumps(site_data(), ensure_ascii=False))]
    for slug, title, content in items:
        body = {'title': title, 'slug': slug, 'status': 'publish', 'content': content}
        r = api('POST', '/wp/v2/blocks/%d' % have[slug] if slug in have else '/wp/v2/blocks', body)
        print('live asset %-14s -> wp_block %d' % (slug, r['id']))


def clear_cache():
    """Elementor caches rendered widget HTML; clear it through the site's MCP endpoint after a push."""
    auth = 'Basic ' + base64.b64encode(('%s:%s' % (USER, PASS)).encode()).decode()
    url = SITE + '/wp-json/mcp/mcp-adapter-default-server'
    hd = {'Authorization': auth, 'Content-Type': 'application/json', 'Accept': 'application/json, text/event-stream'}
    rq = lambda m, prm, extra={}: urllib.request.urlopen(urllib.request.Request(url, json.dumps({'jsonrpc': '2.0', 'id': 1, 'method': m, 'params': prm}).encode(), dict(hd, **extra)), timeout=120)
    r = rq('initialize', {'protocolVersion': '2025-06-18', 'capabilities': {}, 'clientInfo': {'name': 'lobo-build', 'version': '1'}})
    sid = r.headers.get('mcp-session-id')
    rq('tools/call', {'name': 'elementor-clear-cache', 'arguments': {}}, {'Mcp-Session-Id': sid, 'MCP-Protocol-Version': '2025-06-18'})
    print('elementor cache cleared')


if __name__ == '__main__':
    args = [a for a in sys.argv[1:] if not a.startswith('--')]
    dry = '--dry' in sys.argv
    make_theme()
    if not dry and PASS:
        THEME_ACTIVE = any(t.get('stylesheet') == 'lobo-child' and t.get('status') == 'active' for t in api('GET', '/wp/v2/themes'))
    print('child theme active:', THEME_ACTIVE)
    os.makedirs(os.path.join(HERE, 'out'), exist_ok=True)
    for key in (args or BUILDERS):
        tree = BUILDERS[key]()
        json.dump(tree, open(os.path.join(HERE, 'out', key + '.json'), 'w'), indent=1)
        if not dry:
            push(key, tree)
    if not dry:
        if THEME_ACTIVE:
            publish_live_assets()
        clear_cache()
