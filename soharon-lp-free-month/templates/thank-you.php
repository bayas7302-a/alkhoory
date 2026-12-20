<?php
/**
 * Thank-you page (/message-sent-dm-free-month/) rendered by the plugin instead of Elementor.
 * Own HTML shell: wp_head()/wp_footer() stay in, so GTM / GA / Clarity / Meta pixel and
 * Rank Math (noindex) keep working. Turn off with: add_filter( 'soharon_lp_thanks_template', '__return_false' );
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
<?php wp_head(); ?>
</head>
<body <?php body_class( 'lp-ty-body' ); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) { wp_body_open(); } ?>
<main class="ty">
	<section class="ty__card" aria-labelledby="ty-title">
		<span class="ty__glow" aria-hidden="true"></span>
		<span class="ty__glow ty__glow--top" aria-hidden="true"></span>
		<div class="ty__inner">
			<h1 class="ty__title" id="ty-title">You're in! <span class="ty__emoji" aria-hidden="true">🎉</span></h1>
			<p class="ty__sub">Your free month starts with one quick call.</p>
			<p class="ty__line">Our team will call you within 24 hours (9&nbsp;AM&nbsp;–&nbsp;6&nbsp;PM, UAE&nbsp;time).</p>
			<div class="ty__btns">
				<a class="ty__btn ty__btn--wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'thank-you' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener">WhatsApp Us</a>
				<a class="ty__btn ty__btn--call lp-track-call"<?php echo soharon_lp_trk( 'call', 'thank-you' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>">Call Now</a>
			</div>
		</div>
	</section>
</main>
<?php wp_footer(); ?>
</body>
</html>
