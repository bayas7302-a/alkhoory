# Page build scripts

These scripts built the site pages (Home = page 55, About, services, Gallery, Contact, Products, Privacy, blog posts) through the WordPress MCP adapter
(Elementor's atomic editor: e-flexbox, e-heading, …). Keep them for reference or to rebuild a section on another site.
The Hero, Stats, About, Services and Netting-vs-Spikes sections were built directly through the MCP tools with the same approach.

```bash
export AA_WP_AUTH="Basic $(printf 'admin:APPLICATION PASSWORD' | base64)"
python3 s_faq.py   # appends the FAQ section to page 55
```

Each script appends a new section at the end of the page, so running one twice adds a duplicate.
Images are referenced by Media Library ID; `icon_ids.json` (created by the upload step) maps the pest icons.
