<?php
/**
 * Google Map: the business's own Google Maps embed (exact pin and listing).
 *
 * Elementor's map element only embeds a search for an address. This swaps the source of every
 * Elementor map on the site for the embed copied from Google Maps (Share → Embed a map), which
 * shows the Al Aseel listing itself. Change it in Appearance → Customize → Map.
 * [aa_map height="450"] prints the same map anywhere else.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map.
 */
final class AA_Map {

	const DEFAULT_EMBED = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4440.743308835144!2d55.37254670000001!3d25.2374289!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f5d1b04676c5d%3A0x2ad460de5cf4726b!2sAl%20Aseel%20Building%20Cleaning%20Services!5e1!3m2!1sen!2sin!4v1796739019765!5m2!1sen!2sin';

	/**
	 * Instance.
	 *
	 * @var AA_Map|null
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
		add_filter( 'elementor/frontend/the_content', array( $this, 'swap_elementor_maps' ) );
		add_shortcode( 'aa_map', array( $this, 'shortcode' ) );
	}

	/**
	 * Embed URL in use (only Google Maps embed URLs are accepted).
	 */
	public static function embed_url() {
		$url = (string) get_theme_mod( 'aa_map_embed', self::DEFAULT_EMBED );
		return self::sanitize( $url ) ? $url : self::DEFAULT_EMBED;
	}

	/**
	 * Accept the full <iframe> code or just its src; keep only a Google Maps embed URL.
	 *
	 * @param string $value Value.
	 */
	public static function sanitize( $value ) {
		$value = trim( (string) $value );
		if ( preg_match( '/src=["\']([^"\']+)["\']/i', $value, $m ) ) {
			$value = html_entity_decode( $m[1], ENT_QUOTES );
		}
		return preg_match( '#^https://www\.google\.com/maps/embed\?pb=[^\s"\'<>]+$#', $value ) ? esc_url_raw( $value ) : '';
	}

	/**
	 * Customizer field.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer( $wp_customize ) {
		$wp_customize->add_section(
			'aa_map',
			array(
				'title'       => __( 'Map', 'al-aseel' ),
				'description' => __( 'In Google Maps open your business, click Share → Embed a map → Copy HTML, and paste it here. It replaces every map on the site.', 'al-aseel' ),
				'priority'    => 162,
			)
		);
		$wp_customize->add_setting( 'aa_map_embed', array( 'default' => self::DEFAULT_EMBED, 'sanitize_callback' => array( __CLASS__, 'sanitize' ) ) );
		$wp_customize->add_control( 'aa_map_embed', array( 'label' => __( 'Google Maps embed code or link', 'al-aseel' ), 'section' => 'aa_map', 'type' => 'textarea' ) );
	}

	/**
	 * Point Elementor map iframes at the business embed.
	 *
	 * @param string $content HTML.
	 */
	public function swap_elementor_maps( $content ) {
		if ( false === strpos( $content, 'e-google-maps' ) && false === strpos( $content, 'elementor-widget-google_maps' ) ) {
			return $content;
		}
		$src = esc_url( self::embed_url() );
		return preg_replace_callback(
			'/<iframe\b[^>]*>/i',
			static function ( $m ) use ( $src ) {
				$tag = $m[0];
				if ( false === strpos( $tag, 'maps.google.com/maps?' ) && false === strpos( $tag, 'google.com/maps?' ) ) {
					return $tag;
				}
				$tag = preg_replace( '/\ssrc=(["\'])[^"\']*\1/i', ' src="' . $src . '"', $tag );
				if ( false === stripos( $tag, 'referrerpolicy' ) ) {
					$tag = str_replace( '<iframe', '<iframe referrerpolicy="strict-origin-when-cross-origin"', $tag );
				}
				return $tag;
			},
			$content
		);
	}

	/**
	 * [aa_map height="450"].
	 *
	 * @param array|string $atts Attributes.
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'height' => 450 ), is_array( $atts ) ? $atts : array(), 'aa_map' );
		return sprintf(
			'<iframe class="aa-map" src="%s" width="100%%" height="%d" style="border:0;display:block;width:100%%" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="%s"></iframe>',
			esc_url( self::embed_url() ),
			max( 200, (int) $atts['height'] ),
			esc_attr__( 'Al Aseel Building Cleaning Services on Google Maps', 'al-aseel' )
		);
	}
}
