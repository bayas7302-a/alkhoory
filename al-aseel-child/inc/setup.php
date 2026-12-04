<?php
/**
 * Theme setup: supports, menus, assets, per-page header style.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		load_child_theme_textdomain( 'al-aseel', AA_THEME_DIR . '/languages' ); // Add .mo files to /languages to translate.

		add_theme_support( 'custom-logo', array( 'height' => 210, 'width' => 369, 'flex-height' => true, 'flex-width' => true ) );

		register_nav_menus(
			array(
				'aa-primary' => __( 'Primary menu (header)', 'al-aseel' ),
				'aa-footer'  => __( 'Footer quick links', 'al-aseel' ),
			)
		);
	},
	20
);

/**
 * Front-end assets.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'aa-fonts',
			'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600;700&display=swap',
			array(),
			null
		);

		wp_enqueue_style( 'aa-theme', aa_asset( 'css/theme.css' ), array( 'aa-fonts' ), AA_THEME_VERSION );
		wp_enqueue_script( 'aa-theme', aa_asset( 'js/theme.js' ), array(), AA_THEME_VERSION, true );
		wp_localize_script(
			'aa-theme',
			'AA_THEME',
			array(
				'sticky'       => (bool) aa_option( 'sticky_header', true ),
				'hideOnScroll' => (bool) aa_option( 'hide_on_scroll', false ),
			)
		);
	},
	20
);

add_action(
	'wp_head',
	static function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	},
	1
);

/**
 * Header style for the current request: 'overlay' (transparent over the page hero) or 'solid'.
 * Overlay is used only on Elementor pages with the "Elementor Full Width" template, so plain content
 * never sits under a see-through header.
 */
function aa_header_style() {
	if ( ! is_singular() ) {
		return apply_filters( 'aa_header_style', 'solid' );
	}

	$post_id  = get_queried_object_id();
	$style    = aa_option( 'header_style', 'overlay' );
	$override = get_post_meta( $post_id, '_aa_header_style', true );
	if ( in_array( $override, array( 'overlay', 'solid' ), true ) ) {
		$style = $override;
	}

	// The see-through header needs a full-width Elementor page that starts with its own hero.
	if ( 'overlay' === $style ) {
		$built = false;
		if ( aa_elementor_ready() ) {
			$document = \Elementor\Plugin::instance()->documents->get( $post_id );
			$built    = $document && $document->is_built_with_elementor();
		}
		if ( ! $built || 'elementor_header_footer' !== get_page_template_slug( $post_id ) ) {
			$style = 'solid';
		}
	}

	return apply_filters( 'aa_header_style', $style );
}

add_filter(
	'body_class',
	static function ( $classes ) {
		$classes[] = 'aa-header-' . aa_header_style();
		return $classes;
	}
);

/**
 * "Header style" box on pages and posts.
 */
add_action(
	'add_meta_boxes',
	static function () {
		foreach ( array( 'page', 'post' ) as $type ) {
			add_meta_box( 'aa-header-style', __( 'Header style', 'al-aseel' ), 'aa_render_header_style_box', $type, 'side', 'default' );
		}
	}
);

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function aa_render_header_style_box( $post ) {
	wp_nonce_field( 'aa_header_style', 'aa_header_style_nonce' );
	$value   = get_post_meta( $post->ID, '_aa_header_style', true );
	$choices = array(
		''        => __( 'Site default', 'al-aseel' ),
		'overlay' => __( 'Transparent over the page hero', 'al-aseel' ),
		'solid'   => __( 'Solid dark bar', 'al-aseel' ),
	);
	echo '<select name="aa_header_style" style="width:100%">';
	foreach ( $choices as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $label ) );
	}
	echo '</select><p class="description">' . esc_html__( '“Transparent” needs the Elementor Full Width template and a page that starts with a dark hero section.', 'al-aseel' ) . '</p>';
}

add_action(
	'save_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['aa_header_style_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['aa_header_style_nonce'] ), 'aa_header_style' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$value = isset( $_POST['aa_header_style'] ) ? sanitize_key( $_POST['aa_header_style'] ) : '';
		if ( in_array( $value, array( 'overlay', 'solid' ), true ) ) {
			update_post_meta( $post_id, '_aa_header_style', $value );
		} else {
			delete_post_meta( $post_id, '_aa_header_style' );
		}
	}
);
