<?php
/**
 * Site header: prints the global Elementor header (Appearance → Header & Footer).
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'al-aseel' ); ?></a>

<header id="aa-site-header" class="aa-site-header aa-site-header--<?php echo esc_attr( aa_header_style() ); ?>" role="banner">
	<?php AA_Site_Parts::render( 'header' ); ?>
</header>
<div class="aa-header-spacer" aria-hidden="true"></div>
<script id="aa-header-offset">
/* Runs before first paint: store the header height and, under a transparent header, pad the
   page's first section as soon as it is parsed, so the hero never sits under the header. */
(function () {
	var d = document, h = d.getElementById('aa-site-header'), r = d.documentElement;
	if (!h) { return; }
	r.style.setProperty('--aa-header-h', h.offsetHeight + 'px');
	if (h.className.indexOf('aa-site-header--overlay') === -1 || !window.MutationObserver) { return; }
	var pad = function (el) {
		var base = parseFloat(window.getComputedStyle(el).paddingTop) || 0;
		el.setAttribute('data-aa-base-pad', base);
		el.style.paddingTop = (base + h.offsetHeight) + 'px';
	};
	var find = function () { return d.querySelector('.aa-header-spacer ~ .elementor > *'); };
	var mo = new MutationObserver(function () {
		var el = find();
		if (el) { pad(el); mo.disconnect(); }
	});
	mo.observe(r, { childList: true, subtree: true });
	d.addEventListener('DOMContentLoaded', function () { mo.disconnect(); });
})();
</script>
