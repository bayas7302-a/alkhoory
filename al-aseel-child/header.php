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
