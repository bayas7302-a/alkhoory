<?php
/**
 * Google Tag Manager (Subaru Settings → Tracking → Google Tag Manager ID).
 *
 * Empty ID = no output (keep it empty on the demo so test visits do not reach Subaru's reports).
 * GA4, Google Ads, Facebook and Clarity run inside the container: do not add their code separately.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valid container ID from the settings, or ''.
 *
 * @return string
 */
function subaru_gtm_id() {
	$id = strtoupper( trim( (string) subaru_setting( 'gtm_id', '' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * Should Tag Manager load for this request? Not for editors (logged-in users who can edit posts)
 * and not inside the Elementor editor / preview, so staff visits are not counted.
 *
 * @return bool
 */
function subaru_gtm_enabled() {
	if ( '' === subaru_gtm_id() || is_admin() || is_customize_preview() ) {
		return false;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return false;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return false;
	}
	return true;
}

/**
 * Head snippet, as early in <head> as possible.
 */
function subaru_gtm_head() {
	if ( ! subaru_gtm_enabled() ) {
		return;
	}
	$id = subaru_gtm_id();
	echo "<!-- Google Tag Manager -->\n<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\nnew Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\nj=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n})(window,document,'script','dataLayer','" . esc_js( $id ) . "');</script>\n<!-- End Google Tag Manager -->\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ID validated above.
}
add_action( 'wp_head', 'subaru_gtm_head', 0 );

/**
 * Noscript fallback, directly after <body>.
 */
function subaru_gtm_body() {
	if ( ! subaru_gtm_enabled() ) {
		return;
	}
	echo '<!-- Google Tag Manager (noscript) --><noscript><iframe src="' . esc_url( 'https://www.googletagmanager.com/ns.html?id=' . subaru_gtm_id() ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><!-- End Google Tag Manager (noscript) -->' . "\n";
}
add_action( 'wp_body_open', 'subaru_gtm_body', 0 );
