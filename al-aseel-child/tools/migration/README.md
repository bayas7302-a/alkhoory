# Migration from alaseelservicesuae.com (Dec 2026)

Scripts used to move the old blog to the new site. Kept for reference / re-runs.

1. `extract.py <dir-with-old-posts.json>`: turns the old posts (Gutenberg or Elementor) into clean article HTML (`migrate.json`). Elementor headers, forms, quote buttons and footers are dropped.
2. `upload_images.py`: downloads every featured and inline image from the old site and uploads it to the new media library (`media_map.json`).
3. `posts.py`: deletes the demo posts, recreates the old categories/tags with the same slugs, and publishes each post with its original slug, date, categories, tags and images.
4. `wire.py`: points the video tiles on Home, Birds, Bird Net, Bird Spikes and Gallery at the uploaded clips.

SEO titles/descriptions and the 301 map live in `data/seo-migration.json`; the theme applies them once (see `inc/class-seo.php`).

Set `AA_WP_AUTH` to `Basic <base64 of user:application-password>` before running. Never commit credentials.
