<?php
/**
 * First-paint quality: no flashes or jumps while the page loads.
 *
 * - Barlow / Barlow Condensed are self-hosted and the main weights are preloaded, so text does
 *   not render in a fallback font first (Elementor's Google Fonts request is switched off).
 * - Adds "aa-js aa-preload" to <html> before anything paints.
 * - Elements that have an Elementor entrance interaction stay invisible until Elementor has put
 *   them in their start position, so they do not flash in place and then jump.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Performance / no-flash helpers.
 */
final class AA_Performance {

	/**
	 * Instance.
	 *
	 * @var AA_Performance|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Fonts we ship: family => weights.
	 */
	private static function fonts() {
		return array(
			'Barlow'           => array( 400, 500, 600, 700 ),
			'Barlow Condensed' => array( 600, 700 ),
		);
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'wp_head', array( $this, 'print_early_head' ), 0 );
		add_action( 'wp_head', array( $this, 'print_interaction_guard' ), 2 );

		// Fonts come from the theme; stop Elementor loading the same families from Google.
		add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
	}

	/**
	 * Very first thing in <head>: html classes, font preloads and @font-face.
	 */
	public function print_early_head() {
		// Class flags before first paint. aa-preload is removed by theme.js (with a timeout fallback).
		echo "<script id=\"aa-early\">document.documentElement.className+=' aa-js aa-preload';setTimeout(function(){document.documentElement.classList.remove('aa-preload')},4000);</script>\n";

		$base = aa_asset( 'fonts/' );
		foreach ( array( 'barlow-500-latin', 'barlow-600-latin', 'barlow-700-latin', 'barlow-condensed-600-latin' ) as $file ) {
			printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( $base . $file . '.woff2' ) );
		}

		$ranges = array(
			'latin'     => 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD',
			'latin-ext' => 'U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF',
		);
		$css = '';
		foreach ( self::fonts() as $family => $weights ) {
			$slug = sanitize_title( $family );
			foreach ( $weights as $weight ) {
				foreach ( $ranges as $subset => $range ) {
					$css .= sprintf(
						"@font-face{font-family:'%s';font-style:normal;font-weight:%d;font-display:swap;src:url(%s) format('woff2');unicode-range:%s}",
						$family,
						$weight,
						esc_url( $base . "{$slug}-{$weight}-{$subset}.woff2" ),
						$range
					);
				}
			}
		}
		echo '<style id="aa-fonts">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Keep elements with Elementor interactions hidden until Elementor initialises them.
	 * Elementor gives each animated element an inline style for its start state; until it does,
	 * the element would show in its final position and then jump.
	 */
	public function print_interaction_guard() {
		if ( ! is_singular() || ! aa_elementor_ready() ) {
			return;
		}
		$document = \Elementor\Plugin::instance()->documents->get( get_queried_object_id() );
		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return;
		}

		$ids  = array();
		$walk = static function ( $elements ) use ( &$walk, &$ids ) {
			foreach ( (array) $elements as $element ) {
				if ( ! empty( $element['interactions'] ) && ! empty( $element['id'] ) ) {
					$ids[] = preg_replace( '/[^a-z0-9]/i', '', (string) $element['id'] );
				}
				if ( ! empty( $element['elements'] ) ) {
					$walk( $element['elements'] );
				}
			}
		};
		$walk( $document->get_elements_data() );

		if ( ! $ids ) {
			return;
		}
		$selectors = array();
		foreach ( array_unique( $ids ) as $id ) {
			$selectors[] = '[data-interaction-id="' . $id . '"]';
		}
		echo '<style id="aa-interaction-guard">html.aa-preload :is(' . implode( ',', $selectors ) . "):not([style]){opacity:0}@media (prefers-reduced-motion:reduce){html.aa-preload [data-interaction-id]{opacity:1!important}}</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
