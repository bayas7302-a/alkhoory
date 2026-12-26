<?php
/**
 * Template: LP – Free Month (V3)
 * Own HTML shell (no theme header/footer, no Elementor). wp_head()/wp_footer()
 * stay in so GTM, GA/Site Kit, Clarity and the Meta pixel keep firing.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#050506">
<script id="lp-js-flag">document.documentElement.classList.add('lp-js');setTimeout(function(){if(!window.LP||!window.LP.booted||!window.gsap){document.documentElement.classList.remove('lp-js');}},4000);</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'lp-body' ); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) { wp_body_open(); } ?>
<a class="lp-skip" href="#lp-main">Skip to content</a>
<div class="lp-page" id="top">
	<?php soharon_lp_part( '01-hero' ); ?>
	<main id="lp-main" class="lp-main">
		<?php
		foreach ( array(
			'02-pricing',
			'03-who-qualifies',
			'04-how-it-works',
			'05-why-soharon',
			'06-what-we-manage',
			'07-case-studies',
			'08-benefits',
			'09-industries',
			'10-approach',
			'11-satisfaction',
			'12-faq',
			'13-reviews',
		) as $soharon_lp_section ) {
			soharon_lp_part( $soharon_lp_section );
		}
		?>
	</main>
	<?php soharon_lp_part( '14-footer' ); ?>
</div>
<?php
soharon_lp_part( 'dock' );
soharon_lp_part( 'float-contact' );
soharon_lp_part( 'mmenu' );
soharon_lp_part( 'case-popup' );
soharon_lp_sprite();
wp_footer();
?>
</body>
</html>
