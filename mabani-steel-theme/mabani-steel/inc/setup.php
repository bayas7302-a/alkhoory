<?php
/**
 * Theme setup, assets, SEO basics.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

/* Hello Elementor: turn off its own header/footer and styles — this theme provides them. */
add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
add_filter( 'hello_elementor_page_title', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_image_size( 'mb-card', 800, 600, true );
		add_image_size( 'mb-hero', 1920, 1080, true );
	},
	20
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mabani-fonts', MB_URI . '/assets/css/fonts.css', array(), MB_VERSION );
		wp_enqueue_style( 'mabani', MB_URI . '/assets/css/main.css', array( 'mabani-fonts' ), MB_VERSION . '.' . filemtime( MB_DIR . '/assets/css/main.css' ) );
		// Page-specific styles: assets/css/pages/{page-key}.css.
		$mb_key = mb_current_key();
		if ( $mb_key && file_exists( MB_DIR . '/assets/css/pages/' . $mb_key . '.css' ) ) {
			wp_enqueue_style( 'mabani-page', MB_URI . '/assets/css/pages/' . $mb_key . '.css', array( 'mabani' ), MB_VERSION . '.' . filemtime( MB_DIR . '/assets/css/pages/' . $mb_key . '.css' ) );
		}

		wp_enqueue_script( 'gsap', MB_URI . '/assets/vendor/gsap.min.js', array(), '3.15.1', true );
		wp_enqueue_script( 'gsap-st', MB_URI . '/assets/vendor/ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', true );
		wp_enqueue_script( 'lenis', MB_URI . '/assets/vendor/lenis.min.js', array(), '1.3.30', true );
		wp_enqueue_script( 'mabani', MB_URI . '/assets/js/main.js', array( 'gsap', 'gsap-st', 'lenis' ), MB_VERSION . '.' . filemtime( MB_DIR . '/assets/js/main.js' ), true );

		$site_key = mb_opt( 'recaptcha_site' );
		if ( $site_key && is_page() ) {
			wp_enqueue_script( 'recaptcha', 'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $site_key ), array(), null, true ); // phpcs:ignore
		}
		wp_localize_script(
			'mabani',
			'MABANI',
			array(
				'ajax'      => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'mb_form' ),
				'recaptcha' => $site_key,
				'maxMb'     => (int) mb_opt( 'upload_mb', 20 ),
				'lang'      => mb_lang(),
				'i18n'      => mb_js_strings(),
			)
		);
	},
	20
);

/* Defer theme scripts. */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		if ( in_array( $handle, array( 'gsap', 'gsap-st', 'lenis', 'mabani' ), true ) ) {
			return str_replace( ' src=', ' defer src=', $tag );
		}
		return $tag;
	},
	10,
	2
);

/* Preload hero font weights. */
add_action(
	'wp_head',
	function () {
		echo '<link rel="preload" href="' . esc_url( MB_URI . '/assets/fonts/ibm-plex-sans-700-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<link rel="preload" href="' . esc_url( MB_URI . '/assets/fonts/ibm-plex-sans-400-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<script>(function(d){d.classList.add("js");try{if(sessionStorage.getItem("mbTransit")&&!matchMedia("(prefers-reduced-motion: reduce)").matches){d.classList.add("mb-arrive");}}catch(e){}setTimeout(function(){d.classList.add("mb-ready");d.classList.remove("mb-arrive");},2500);})(document.documentElement);</script>' . "\n";
		echo '<meta name="theme-color" content="#C22126">' . "\n";
	},
	1
);

/** Current page key from the page map. */
function mb_current_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page() ) {
		$path = get_page_uri( get_queried_object_id() );
		foreach ( mb_pages() as $k => $p ) {
			if ( $p[0] === $path ) {
				return $k;
			}
		}
	}
	if ( is_singular( 'mb_project' ) ) {
		return 'projects';
	}
	if ( is_singular( 'mb_vacancy' ) ) {
		return 'careers';
	}
	return '';
}

/** SEO titles: "{Page name} | Mabani Steel". */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		$key = mb_current_key();
		if ( 'home' === $key ) {
			$parts = array( 'title' => 'Mabani Steel', 'tagline' => 'Framing Your Ambition with Steel' );
		} elseif ( $key && is_page() ) {
			$parts = array( 'title' => mb_pages()[ $key ][1], 'site' => 'Mabani Steel' );
		} else {
			$parts['site'] = 'Mabani Steel';
			unset( $parts['tagline'] );
		}
		return $parts;
	}
);
add_filter( 'document_title_separator', function () { return '|'; } );

/** Meta descriptions: supporting headline + first sentence (handoff §10). */
function mb_meta_descriptions() {
	return array(
		'home'           => 'Framing Your Ambition with Steel. Engineering, manufacturing and delivering steel building solutions — from your first requirements to installation on site.',
		'overview'       => 'Steel Expertise with Your Project in Mind. We design, manufacture, supply and erect steel building structures, connecting technical expertise with the practical requirements of construction.',
		'facilities'     => 'UAE Manufacturing. International Reach. A manufacturing footprint in Ras Al Khaimah and Dubai, supporting steel building projects across more than 70 countries.',
		'engineering'    => 'Turning Requirements into Buildable Steel Solutions. Structural design, modelling and detailing developed with manufacturing and installation in mind.',
		'peb'            => 'Engineered Around Your Building’s Purpose. A coordinated steel building system shaped around your required space, structural loads and operational needs.',
		'hrss'           => 'Structural Steel for Demanding Applications. Fabrication and project support for structures with complex geometry, equipment loads and operational requirements.',
		'accessories'    => 'The Details That Complete the Building. Accessories selected to suit access, ventilation, insulation and everyday building use.',
		'erection'       => 'From Prepared Components to an Installed Structure. Coordinating steel supply, site activities and erection — the on-site installation and assembly of the building structure.',
		'technology'     => 'Machinery and Modelling Behind the Detail. Specialised production equipment, CNC processing and digital engineering supporting the way Mabani prepares steel for construction.',
		'quality'        => 'Defined Requirements. Careful Execution. Quality, health, safety and environmental considerations across manufacturing and installation.',
		'privacy'        => 'How Mabani Steel collects, uses and protects personal information shared through this website, enquiry forms and job applications.',
		'certifications' => 'Documentation Behind the Capability. Explore the certification documents available to support your assessment of Mabani Steel.',
		'projects'       => 'Steel Solutions in Application. Explore projects across different industries and markets, from industrial and energy facilities to aviation and commercial buildings.',
		'sustainability' => 'Making Better Use of Materials and Processes. Our approach focuses on minimising wastage through considered design, controlled manufacturing and attention to how work is carried out.',
		'careers'        => 'Bring Your Expertise to the Team. Explore opportunities across engineering, manufacturing, project delivery and supporting functions.',
		'contact'        => 'Find the Right Team for Your Project. Contact our head office or select an office to discuss your project requirements.',
		'quote'          => 'Tell Us What You Need to Build. Share your project details and available drawings so our team can review the scope and requirements.',
	);
}

add_action(
	'wp_head',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
			return; // Let an SEO plugin own meta if installed.
		}
		$key  = mb_current_key();
		$desc = '';
		$map  = mb_meta_descriptions();
		if ( $key && isset( $map[ $key ] ) && ! is_singular( array( 'mb_project', 'mb_vacancy' ) ) ) {
			$desc = $map[ $key ];
		} elseif ( is_singular() ) {
			$desc = wp_strip_all_tags( get_the_excerpt() );
		}
		$img = MB_URI . '/assets/img/og-image.jpg';
		if ( is_singular( 'mb_project' ) && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'large' );
		}
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
			echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:site_name" content="Mabani Steel">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	5
);

/* Favicon fallback when no Site Icon is set. */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( MB_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( MB_URI . '/assets/img/apple-touch-icon.png' ) . '">' . "\n";
		}
	},
	2
);

/* Body class with page key. */
add_filter(
	'body_class',
	function ( $c ) {
		$k = mb_current_key();
		if ( $k ) {
			$c[] = 'mb-page-' . $k;
		}
		return $c;
	}
);

/* Group pages (About / Capabilities / Technology & Quality) redirect to their first child. */
add_action(
	'template_redirect',
	function () {
		$k   = mb_current_key();
		$map = array( 'about' => 'overview', 'capabilities' => 'engineering', 'tq' => 'technology' );
		if ( isset( $map[ $k ] ) ) {
			wp_safe_redirect( mb_url( $map[ $k ] ), 302 );
			exit;
		}
	}
);

/* Remove emoji scripts and block-library CSS on theme templates (performance). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_page_template() || is_front_page() || is_singular( array( 'mb_project', 'mb_vacancy' ) ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);

/* Robots: add sitemap hint (WP core sitemap at /wp-sitemap.xml). Exclude utility CPTs from core sitemap. */
add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		unset( $types['mb_certificate'], $types['mb_submission'] );
		return $types;
	}
);
