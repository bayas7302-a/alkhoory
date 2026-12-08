<?php
/**
 * Lobo Tailors child theme.
 * - Global header (header.php) and footer (footer.php) on every page.
 * - Loads the site styles and motion once (assets/lobo.css, assets/lobo.js).
 * - Menus: Appearance > Menus > "Header: left of logo", "Header: right of logo", "Footer: Explore".
 * - Contact details, social links and the Services mega-menu list live in inc/data.php.
 */
defined( 'ABSPATH' ) || exit;

define( 'LOBO_VERSION', '1.0.2' );

require_once get_stylesheet_directory() . '/inc/data.php';

/** Site data (contact details, services) — edit inc/data.php. */
function lobo_data() {
	static $d = null;
	if ( null === $d ) {
		$d = lobo_site_data();
		/* live override published from build.py (pattern "Lobo site data", JSON) */
		$p = get_posts( array( 'post_type' => 'wp_block', 'name' => 'lobo-site-data', 'post_status' => 'publish', 'numberposts' => 1 ) );
		if ( $p ) {
			$live = json_decode( $p[0]->post_content, true );
			if ( is_array( $live ) ) {
				$d = array_merge( $d, $live );
			}
		}
	}
	return $d;
}

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'lobo_left'   => __( 'Header: left of logo', 'lobo-child' ),
		'lobo_right'  => __( 'Header: right of logo', 'lobo-child' ),
		'lobo_footer' => __( 'Footer: Explore', 'lobo-child' ),
	) );
} );


/* Tell the stylesheet that JavaScript is running (enables the reveal animations). */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('lb-js');</script>\n";
}, 1 );

/**
 * Site styles and motion.
 * Live copies can be published to the "Lobo site CSS" / "Lobo site JS" patterns (wp_block posts with
 * slugs lobo-site-css / lobo-site-js) so design updates ship without re-uploading the theme.
 * When those exist they are used; otherwise the files bundled in assets/ are loaded.
 */
function lobo_live_asset( $slug ) {
	$p = get_posts( array( 'post_type' => 'wp_block', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1 ) );
	return $p ? $p[0] : null;
}

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$css = lobo_live_asset( 'lobo-site-css' );
	$js  = lobo_live_asset( 'lobo-site-js' );
	if ( $css ) {
		wp_register_style( 'lobo-site', false, array(), strtotime( $css->post_modified_gmt ) );
		wp_enqueue_style( 'lobo-site' );
		wp_add_inline_style( 'lobo-site', $css->post_content );
	} else {
		wp_enqueue_style( 'lobo-site', $uri . '/assets/lobo.css', array(), LOBO_VERSION . '.' . filemtime( $dir . '/assets/lobo.css' ) );
	}
	if ( $js ) {
		wp_register_script( 'lobo-site', false, array(), strtotime( $js->post_modified_gmt ), true );
		wp_enqueue_script( 'lobo-site' );
		wp_add_inline_script( 'lobo-site', $js->post_content );
	} else {
		wp_enqueue_script( 'lobo-site', $uri . '/assets/lobo.js', array(), LOBO_VERSION . '.' . filemtime( $dir . '/assets/lobo.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 20 );

/** Logo used in header and footer. */
function lobo_logo_url() {
	return get_stylesheet_directory_uri() . '/assets/logo-white.png';
}

/** Phone number as a tel: link. */
function lobo_tel( $n ) {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $n );
}

/** Inline line icons. */
function lobo_icon( $name ) {
	$i = array(
		'pin'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.6"/></svg>',
		'phone'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3.5h3.2l1.6 4-2 1.3a11 11 0 0 0 5.4 5.4l1.3-2 4 1.6V17a2.5 2.5 0 0 1-2.7 2.5C9.6 19 5 14.4 4.5 6.2A2.5 2.5 0 0 1 5 3.5Z"/></svg>',
		'mail'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5.5" width="18" height="13" rx="1"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg>',
		'store'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 9.5 5 4.5h14l1.5 5M4.5 9.5V20h15V9.5M3.5 9.5a2.8 2.8 0 0 0 5.6 0 2.8 2.8 0 0 0 5.8 0 2.8 2.8 0 0 0 5.6 0M10 20v-5h4v5"/></svg>',
		'factory' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20V10l5 3V10l5 3V6h3l1 3h3v11Z M7 17h2M11 17h2M15 17h2"/></svg>',
		'arrow'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		'up'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>',
		'close'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>',
		'ig'      => '<svg viewBox="0 0 24 24" aria-hidden="true" class="lb-fill"><path d="M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4Zm0 7.8a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2Zm6-8a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0ZM21.4 8.3c-.1-1.5-.4-2.8-1.5-3.9S17.5 3 16 2.9C14.4 2.8 9.6 2.8 8 2.9 6.5 3 5.2 3.3 4.1 4.4S2.6 6.8 2.6 8.3c-.1 1.6-.1 6.4 0 8 .1 1.5.4 2.8 1.5 3.9s2.4 1.4 3.9 1.5c1.6.1 6.4.1 8 0 1.5-.1 2.8-.4 3.9-1.5s1.4-2.4 1.5-3.9c.1-1.6.1-6.4 0-8Zm-2 9.7a3.1 3.1 0 0 1-1.8 1.8c-1.2.5-4.1.4-5.6.4s-4.4.1-5.6-.4a3.1 3.1 0 0 1-1.7-1.8c-.5-1.2-.4-4.1-.4-5.6s-.1-4.4.4-5.6a3.1 3.1 0 0 1 1.8-1.7C7.6 4.6 10.5 4.7 12 4.7s4.4-.1 5.6.4a3.1 3.1 0 0 1 1.8 1.8c.5 1.2.4 4.1.4 5.6s.1 4.4-.4 5.5Z"/></svg>',
		'fb'      => '<svg viewBox="0 0 24 24" aria-hidden="true" class="lb-fill"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21Z"/></svg>',
	);
	return isset( $i[ $name ] ) ? $i[ $name ] : '';
}

/**
 * Print a menu location as a plain <ul>. Falls back to the default Lobo links
 * until a menu is assigned in Appearance > Menus.
 */
function lobo_menu( $location, $fallback, $class = 'lb-menu' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => 1,
			'fallback_cb'    => false,
		) );
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $fallback as $item ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( $item[1] ) ), esc_html( $item[0] ) );
	}
	echo '</ul>';
}

/** Default menu entries (used until real menus are assigned). */
function lobo_default_menu( $which ) {
	$all = array(
		'left'  => array( array( 'Home', '/' ), array( 'About Us', '/about-us/' ), array( 'Services', '/services/' ) ),
		'right' => array( array( 'Showroom', '/showroom/' ), array( 'Contact Us', '/contact-us/' ) ),
	);
	if ( 'all' === $which ) {
		return array_merge( $all['left'], $all['right'] );
	}
	return $all[ $which ];
}

/** Full menu (left + right) for the mobile overlay and the footer. */
function lobo_all_links() {
	$links = array();
	foreach ( array( 'lobo_left', 'lobo_right' ) as $loc ) {
		$locations = get_nav_menu_locations();
		if ( ! empty( $locations[ $loc ] ) ) {
			foreach ( (array) wp_get_nav_menu_items( $locations[ $loc ] ) as $it ) {
				$links[] = array( $it->title, $it->url );
			}
		}
	}
	if ( ! $links ) {
		foreach ( lobo_default_menu( 'all' ) as $it ) {
			$links[] = array( $it[0], home_url( $it[1] ) );
		}
	}
	return $links;
}
