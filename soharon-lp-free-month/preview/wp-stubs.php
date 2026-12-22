<?php
/**
 * Minimal WordPress stubs so the template renders outside WordPress.
 * Dev only – not loaded by the plugin.
 */
define( 'ABSPATH', __DIR__ . '/' );
define( 'SOHARON_LP_PREVIEW', true );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'SOHARON_LP_VERSION', 'dev' );
define( 'SOHARON_LP_DIR', dirname( __DIR__ ) . '/' );
define( 'SOHARON_LP_URL', '/' );

function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url_raw( $s ) { return (string) $s; }
function esc_html__( $s ) { return esc_html( $s ); }
function __( $s ) { return $s; }
function wp_json_encode( $d, $o = 0 ) { return json_encode( $d, $o ); }
function wp_kses_post( $s ) { return $s; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function wp_trim_words( $s, $n = 55 ) { $w = preg_split( '/\s+/', trim( $s ) ); return implode( ' ', array_slice( $w, 0, $n ) ) . ( count( $w ) > $n ? '…' : '' ); }
function home_url( $p = '' ) { return '/' . ltrim( $p, '/' ); }
function rest_url( $p = '' ) { return '/wp-json/' . ltrim( $p, '/' ); }
function wp_create_nonce( $a = '' ) { return 'preview'; }
function language_attributes() { echo 'lang="en-US"'; }
function bloginfo( $k ) { echo 'charset' === $k ? 'UTF-8' : 'Soharon'; }
function body_class( $c = '' ) { echo 'class="' . esc_attr( $c ) . '"'; }
function wp_body_open() {}
function add_action() {}
function add_filter() {}
function get_transient() { return false; }
function set_transient() {}
function delete_transient() {}
function wp_date( $f ) { return gmdate( $f ); }
function apply_filters( $tag, $v ) { return $v; }

function soharon_lp_preview_files( $dir, $ext ) {
	$files = glob( SOHARON_LP_DIR . $dir . '/*.' . $ext );
	sort( $files );
	return $files;
}

function wp_head() {
	echo '<title>Free Digital Marketing For 30 Days | Soharon (preview)</title>' . "\n";
	if ( isset( $_GET['built'] ) ) { // ?built=1 → production bundles
		echo '<link rel="stylesheet" href="/assets/css/lp.css">' . "\n";
		return;
	}
	echo '<link rel="stylesheet" href="/assets/css/base.css">' . "\n";
	foreach ( soharon_lp_preview_files( 'assets/css/sections', 'css' ) as $f ) {
		echo '<link rel="stylesheet" href="/assets/css/sections/' . basename( $f ) . '">' . "\n";
	}
}

function wp_footer() {
	echo '<script>window.LP_CFG=' . json_encode( array( 'rest' => '/wp-json/soharon/v1/', 'nonce' => 'preview', 'whatsapp' => 'https://wa.me/971551514803', 'year' => (int) gmdate( 'Y' ), 'thanks' => '/message-sent-dm-free-month/', 'flip' => '/assets/vendor/Flip.min.js', 'preview' => true ) ) . ';</script>' . "\n";
	if ( isset( $_GET['built'] ) ) {
		echo '<script src="/assets/js/lp.js" defer></script>' . "\n";
		return;
	}
	foreach ( array( 'gsap', 'ScrollTrigger' ) as $v ) {
		echo '<script src="/assets/vendor/' . $v . '.min.js"></script>' . "\n";
	}
	foreach ( soharon_lp_preview_files( 'assets/js/src', 'js' ) as $f ) {
		echo '<script src="/assets/js/src/' . basename( $f ) . '"></script>' . "\n";
	}
}

/** Fixture data for the case studies (scraped from the live page). */
function soharon_lp_preview_cases( $tab ) {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( file_get_contents( __DIR__ . '/fixtures/case-studies.json' ), true );
	}
	return isset( $data[ $tab ] ) ? $data[ $tab ] : array();
}
if ( ! function_exists( 'sanitize_title' ) ) {
	function sanitize_title( $s ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $s ) ), '-' ); }
}
