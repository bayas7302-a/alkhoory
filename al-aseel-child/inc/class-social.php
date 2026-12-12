<?php
/**
 * Social media links (Facebook, Instagram): Customize → Social media.
 *
 * Shown in the footer (via [aa_social] in the footer's text), the mobile menu and anywhere
 * [aa_social] is used; also listed as the business's profiles in the schema.org data.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Social links.
 */
final class AA_Social {

	/**
	 * Networks: key => array( label, default URL, SVG path ).
	 */
	private static function networks() {
		return array(
			'facebook'  => array(
				'Facebook',
				'https://www.facebook.com/AlaseelService/',
				'<path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5H16.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3z" fill="currentColor"/>',
			),
			'instagram' => array(
				'Instagram',
				'https://www.instagram.com/alaseelservices/',
				'<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/>',
			),
		);
	}

	/**
	 * Instance.
	 *
	 * @var AA_Social|null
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
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'customize_register', array( $this, 'customizer' ) );
		add_shortcode( 'aa_social', array( $this, 'shortcode' ) );
		add_shortcode( 'aa_license', array( __CLASS__, 'license' ) );
		add_filter( 'elementor/frontend/the_content', array( $this, 'expand_in_elementor' ) );
		add_filter( 'aa_seo_same_as', array( $this, 'same_as' ) );
	}

	/**
	 * Configured links: key => array( label, url, svg ).
	 */
	public static function links() {
		$out = array();
		foreach ( self::networks() as $key => $net ) {
			$url = trim( (string) get_theme_mod( 'aa_social_' . $key, $net[1] ) );
			if ( '' !== $url ) {
				$out[ $key ] = array( $net[0], $url, $net[2] );
			}
		}
		return $out;
	}

	/**
	 * Customizer section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer( $wp_customize ) {
		$wp_customize->add_section(
			'aa_social',
			array(
				'title'       => __( 'Social media', 'al-aseel' ),
				'description' => __( 'Shown in the footer and the mobile menu. Leave a field empty to hide that icon.', 'al-aseel' ),
				'priority'    => 163,
			)
		);
		foreach ( self::networks() as $key => $net ) {
			$wp_customize->add_setting( 'aa_social_' . $key, array( 'default' => $net[1], 'sanitize_callback' => array( __CLASS__, 'clean_url' ) ) );
			$wp_customize->add_control( 'aa_social_' . $key, array( 'label' => $net[0], 'section' => 'aa_social', 'type' => 'url' ) );
		}
	}

	/**
	 * Keep the profile address, drop tracking parameters (utm_*, evlk, igsh…).
	 *
	 * @param string $url URL.
	 */
	public static function clean_url( $url ) {
		$url = esc_url_raw( trim( (string) $url ) );
		if ( '' === $url ) {
			return '';
		}
		$parts = wp_parse_url( $url );
		if ( empty( $parts['host'] ) ) {
			return '';
		}
		return 'https://' . $parts['host'] . ( isset( $parts['path'] ) ? $parts['path'] : '/' );
	}

	/**
	 * Icon row markup.
	 *
	 * @param string $variant "light" (on dark backgrounds) or "dark" (on light backgrounds).
	 */
	public static function markup( $variant = 'light' ) {
		$links = self::links();
		if ( ! $links ) {
			return '';
		}
		$html = '<ul class="aa-social aa-social--' . esc_attr( $variant ) . '">';
		foreach ( $links as $key => $link ) {
			$html .= sprintf(
				'<li><a class="aa-social__link aa-social__link--%1$s" href="%2$s" target="_blank" rel="noopener me" aria-label="%3$s"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">%4$s</svg></a></li>',
				esc_attr( $key ),
				esc_url( $link[1] ),
				/* translators: 1: company name, 2: network name */
				esc_attr( sprintf( __( '%1$s on %2$s', 'al-aseel' ), aa_contact( 'company' ), $link[0] ) ),
				$link[2]
			);
		}
		return $html . '</ul>';
	}

	/**
	 * [aa_license]: "Licensed by Dubai Municipality · License No. …" with a shield icon.
	 */
	public static function license() {
		return '<p class="aa-license"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3zm-1.2 14.2-3.5-3.5 1.4-1.4 2.1 2.1 4.9-4.9 1.4 1.4-6.3 6.3z" fill="currentColor"/></svg><span>' . esc_html( aa_contact( 'license' ) ) . '</span></p>';
	}

	/**
	 * [aa_social variant="light|dark"].
	 *
	 * @param array|string $atts Attributes.
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'variant' => 'light' ), is_array( $atts ) ? $atts : array(), 'aa_social' );
		return self::markup( 'dark' === $atts['variant'] ? 'dark' : 'light' );
	}

	/**
	 * Expand [aa_social] in Elementor output (only our tag).
	 *
	 * @param string $content HTML.
	 */
	public function expand_in_elementor( $content ) {
		if ( false !== strpos( $content, '[aa_license]' ) ) {
			$content = str_replace( '[aa_license]', self::license(), $content );
		}
		if ( false === strpos( $content, '[aa_social' ) ) {
			return $content;
		}
		return preg_replace_callback(
			'/\[aa_social([^\]]*)\]/',
			function ( $m ) {
				return $this->shortcode( shortcode_parse_atts( trim( $m[1] ) ) );
			},
			$content
		);
	}

	/**
	 * Profiles for the schema.org sameAs list (configured ones first).
	 *
	 * @param array $urls URLs.
	 */
	public function same_as( $urls ) {
		$mine = array();
		foreach ( self::links() as $link ) {
			$mine[] = $link[1];
		}
		return array_values( array_unique( array_merge( $mine, (array) $urls ) ) );
	}
}
