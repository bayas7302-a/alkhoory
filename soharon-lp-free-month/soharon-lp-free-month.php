<?php
/**
 * Plugin Name: Soharon LP – Free Digital Marketing 30 Days
 * Description: Custom page template for the "Free Digital Marketing – 30 Days" landing page (Figma V3). Adds the "LP – Free Month (V3)" page template, the lead form endpoint and the case-studies REST endpoint.
 * Version:     1.0.17
 * Author:      Soharon Infotech
 * Requires PHP: 7.4
 * Text Domain: soharon-lp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOHARON_LP_VERSION', '1.0.17' );
define( 'SOHARON_LP_DIR', plugin_dir_path( __FILE__ ) );
define( 'SOHARON_LP_URL', plugin_dir_url( __FILE__ ) );
define( 'SOHARON_LP_TEMPLATE', 'soharon-lp-free-month.php' );


require_once SOHARON_LP_DIR . 'inc/helpers.php';
require_once SOHARON_LP_DIR . 'inc/case-studies.php';
require_once SOHARON_LP_DIR . 'inc/lead-form.php';
require_once SOHARON_LP_DIR . 'inc/variants.php';

/* ------------------------------------------------------------------
 * Page template registration (works with any theme).
 * ------------------------------------------------------------------ */
add_filter( 'theme_page_templates', function ( $templates ) {
	$templates[ SOHARON_LP_TEMPLATE ] = 'LP – Free Month (V3)';
	return $templates;
} );

add_filter( 'template_include', function ( $template ) {
	if ( soharon_lp_is_template() ) {
		return SOHARON_LP_DIR . 'templates/lp-free-month.php';
	}
	if ( soharon_lp_is_thanks_template() ) {
		return SOHARON_LP_DIR . 'templates/thank-you.php';
	}
	return $template;
}, 99 );

/** The thank-you page is rendered by the plugin (shorter text, responsive layout). */
function soharon_lp_is_thanks_template() {
	return function_exists( 'soharon_lp_is_thanks_page' ) && soharon_lp_is_thanks_page() && apply_filters( 'soharon_lp_thanks_template', true );
}

/** Any page whose markup this plugin prints itself. */
function soharon_lp_is_own_page() {
	return soharon_lp_is_template() || soharon_lp_is_thanks_template();
}

function soharon_lp_is_template() {
	if ( ! is_singular( 'page' ) ) {
		return false;
	}
	return get_page_template_slug( get_queried_object_id() ) === SOHARON_LP_TEMPLATE;
}

/* ------------------------------------------------------------------
 * Assets: only on this template.
 * ------------------------------------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
	if ( soharon_lp_is_thanks_template() ) {
		wp_enqueue_style( 'soharon-lp-thanks', SOHARON_LP_URL . 'assets/css/thanks.css', array(), SOHARON_LP_VERSION . '.' . (int) @filemtime( SOHARON_LP_DIR . 'assets/css/thanks.css' ) );
		return;
	}
	if ( ! soharon_lp_is_template() ) {
		return;
	}
	$v   = SOHARON_LP_VERSION . '.' . (int) @filemtime( SOHARON_LP_DIR . 'assets/css/lp.css' );
	$css = SOHARON_LP_URL . 'assets/css/lp.css';
	wp_enqueue_style( 'soharon-lp', $css, array(), $v );

	// One deferred file: GSAP + ScrollTrigger + the page script (bundled by tools/build.mjs).
	// GSAP Flip (tablet dock pill only) is loaded later by the page script, when needed.
	wp_enqueue_script( 'soharon-lp', SOHARON_LP_URL . 'assets/js/lp.js', array(), $v, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'soharon-lp', 'LP_CFG', soharon_lp_js_config() );
}, 20 );

/*
 * Speed: scripts other plugins/theme add on every page but this template
 * never uses (no Contact Form 7 form, no calculator, no theme menu).
 * Tracking scripts (GTM, Google tag / Site Kit, Meta pixel, Clarity,
 * consent) are never in this list.
 */
function soharon_lp_unused_scripts() {
	return apply_filters( 'soharon_lp_unused_scripts', array( 'nbcpf-intlTelInput-script', 'nbcpf-countryFlag-script', 'swcalc-public', 'hello-theme-frontend' ) );
}
add_action( 'wp_enqueue_scripts', function () {
	if ( ! soharon_lp_is_own_page() ) {
		return;
	}
	foreach ( soharon_lp_unused_scripts() as $h ) {
		wp_dequeue_script( $h );
	}
}, 999 );
add_action( 'wp_print_footer_scripts', function () {
	if ( soharon_lp_is_own_page() ) {
		foreach ( soharon_lp_unused_scripts() as $h ) {
			wp_dequeue_script( $h );
		}
	}
}, 1 );

/**
 * The template prints its own markup, so no theme / Elementor / other plugin
 * stylesheet is needed. Only this plugin's stylesheet is printed (checked at
 * print time, because the child theme re-adds its parents as dependencies).
 * Scripts are NOT touched, so GTM, Site Kit, Clarity and the Meta pixel keep working.
 */
/*
 * Logged-in users see the WordPress toolbar: keep its own styles (and any
 * toolbar styles plugins add) so it is not printed as an unstyled list.
 */
function soharon_lp_keep_style( $handle ) {
	if ( ! is_admin_bar_showing() ) {
		return false;
	}
	if ( 'dashicons' === $handle || false !== strpos( $handle, 'admin-bar' ) || false !== strpos( $handle, 'adminbar' ) ) {
		return true;
	}
	return (bool) apply_filters( 'soharon_lp_keep_style', false, $handle );
}

function soharon_lp_only_own_styles() {
	if ( ! soharon_lp_is_own_page() ) {
		return;
	}
	global $wp_styles;
	if ( ! $wp_styles instanceof WP_Styles ) {
		return;
	}
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( 0 !== strpos( $handle, 'soharon-lp' ) && ! soharon_lp_keep_style( $handle ) ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_print_styles', 'soharon_lp_only_own_styles', 1 );
add_action( 'wp_print_footer_scripts', 'soharon_lp_only_own_styles', 1 );
add_action( 'wp_enqueue_scripts', function () {
	if ( soharon_lp_is_own_page() ) {
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'wp-block-library' );
	}
}, 999 );

/*
 * Site-wide Elementor Pro popups (menu, "Get in touch") are printed in every
 * page footer. They are not part of this design: render them empty here.
 */
add_filter( 'elementor/frontend/builder_content_data', function ( $data, $post_id ) {
	if ( soharon_lp_is_own_page() && 'popup' === get_post_meta( $post_id, '_elementor_template_type', true ) ) {
		return array();
	}
	return $data;
}, 99, 2 );

function soharon_lp_js_config() {
	return array(
		'rest'     => esc_url_raw( rest_url( 'soharon/v1/' ) ),
		'nonce'    => wp_create_nonce( 'soharon_lp_lead' ),
		'whatsapp' => soharon_lp_wa(),
		'flip'     => SOHARON_LP_URL . 'assets/vendor/Flip.min.js?ver=3.15.1',
		'thanks'   => esc_url_raw( apply_filters( 'soharon_lp_thanks_url', home_url( '/message-sent-dm-free-month/' ) ) ),
		'year'     => (int) gmdate( 'Y' ),
	);
}

/* Preload the hero image + main fonts for LCP. */
add_action( 'wp_head', function () {
	if ( ! soharon_lp_is_template() ) {
		return;
	}
	echo '<link rel="preload" as="image" href="' . esc_url( soharon_lp_img_url( 'hero-ribbon' ) ) . '" fetchpriority="high">' . "\n";
	foreach ( array( 'poppins-latin-300-normal', 'poppins-latin-500-normal' ) as $f ) {
		echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( SOHARON_LP_URL . 'assets/fonts/' . $f . '.woff2' ) . '">' . "\n";
	}
}, 2 );

/* WP Rocket: never delay / combine this page's own JS (it drives the hero). */
add_filter( 'rocket_delay_js_exclusions', function ( $list ) {
	$list[] = 'soharon-lp-free-month/assets/';
	$list[] = 'lp-js-flag';
	return $list;
} );
add_filter( 'rocket_exclude_js', function ( $list ) {
	$list[] = '/wp-content/plugins/soharon-lp-free-month/(.*).js';
	return $list;
} );
add_filter( 'rocket_exclude_css', function ( $list ) {
	$list[] = '/wp-content/plugins/soharon-lp-free-month/(.*).css';
	return $list;
} );

/*
 * WP Rocket served a stale minified copy of lp.js (from an older version) after
 * an update, which left sections blank. Our files are already minified, so tell
 * Rocket (and LiteSpeed) to leave them alone: data-no-minify / data-no-optimize.
 */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'soharon-lp' === $handle ) {
		$tag = str_replace( '<script ', '<script data-no-minify="1" data-no-optimize="1" data-no-defer="1" data-cfasync="false" ', $tag );
	}
	return $tag;
}, 10, 2 );
add_filter( 'style_loader_tag', function ( $tag, $handle ) {
	if ( 'soharon-lp' === $handle || 'soharon-lp-thanks' === $handle ) {
		$tag = str_replace( '<link ', '<link data-no-minify="1" data-no-optimize="1" ', $tag );
	}
	return $tag;
}, 10, 2 );

/* After each plugin update: clear WP Rocket + LiteSpeed caches once, so no page keeps old files. */
add_action( 'init', function () {
	if ( get_option( 'soharon_lp_cache_ver' ) === SOHARON_LP_VERSION ) {
		return;
	}
	update_option( 'soharon_lp_cache_ver', SOHARON_LP_VERSION, true );
	if ( function_exists( 'rocket_clean_minify' ) ) {
		rocket_clean_minify();
	}
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	do_action( 'litespeed_purge_all' );
}, 20 );

/*
 * Staging safety: every page using this template EXCEPT the live landing page
 * (/lp/ae/digital-marketing-free-month/, ID 25265) is noindex, nofollow.
 * Change the live ID with: add_filter( 'soharon_lp_live_page_id', fn() => 123 );
 */
function soharon_lp_is_staging() {
	return soharon_lp_is_template() && (int) get_queried_object_id() !== (int) apply_filters( 'soharon_lp_live_page_id', 25265 );
}
/* Pages 2 + 3 (ad-group copies): noindex, follow. */
function soharon_lp_is_variant_noindex() {
	return soharon_lp_is_template() && soharon_lp_v( 'noindex' );
}
add_filter( 'wp_robots', function ( $robots ) {
	if ( soharon_lp_is_variant_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['index'], $robots['nofollow'] );
		return $robots;
	}
	if ( soharon_lp_is_staging() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['index'], $robots['follow'] );
	}
	return $robots;
}, 99 );
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
	if ( soharon_lp_is_variant_noindex() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
		return $robots;
	}
	if ( soharon_lp_is_staging() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'nofollow';
	}
	return $robots;
}, 99 );

/* Bust the case-study cache when one of the three post types changes. */
add_action( 'save_post', function ( $post_id, $post ) {
	if ( in_array( $post->post_type, array_values( soharon_lp_case_types() ), true ) ) {
		soharon_lp_flush_case_cache();
	}
}, 10, 2 );

/* ------------------------------------------------------------------
 * Thank-you page (/message-sent-dm-free-month/, built in Elementor):
 * - make every phone / WhatsApp link use the landing page number
 * - give its WhatsApp / call / e-mail links the same tracking attributes
 *   (id, lp-track-* class, data-track) and push the same dataLayer events.
 * ------------------------------------------------------------------ */
function soharon_lp_is_thanks_page() {
	return is_page( apply_filters( 'soharon_lp_thanks_page', 'message-sent-dm-free-month' ) );
}

/** Replace other UAE numbers in wa.me / tel: links and add tracking attributes to contact links. */
function soharon_lp_fix_contact_links( $html, $loc ) {
	$phone = SOHARON_LP_PHONE;
	$seen  = array();
	return preg_replace_callback(
		'/<a\s[^>]*href=("|\')([^"\']*)\1[^>]*>/i',
		function ( $m ) use ( $phone, $loc, &$seen ) {
			$tag  = $m[0];
			$href = $m[2];
			if ( preg_match( '#(wa\.me/|api\.whatsapp\.com/send\?phone=|whatsapp://send\?phone=)\+?(\d+)#i', $href ) ) {
				$type = 'whatsapp';
				$tag  = preg_replace( '#href=("|\')[^"\']*\1#i', 'href="' . esc_url( soharon_lp_wa() ) . '"', $tag, 1 );
			} elseif ( 0 === stripos( $href, 'tel:' ) ) {
				$type = 'call';
				$tag  = preg_replace( '#tel:[+\d\s-]+#i', 'tel:+' . $phone, $tag );
			} elseif ( 0 === stripos( $href, 'mailto:' ) ) {
				$type = 'email';
			} else {
				return $tag;
			}
			if ( false !== strpos( $tag, 'data-track=' ) ) {
				return $tag;
			}
			$n          = isset( $seen[ $type ] ) ? $seen[ $type ] + 1 : 1;
			$seen[ $type ] = $n;
			$id         = 'lp-' . $type . '-' . $loc . ( $n > 1 ? '-' . $n : '' );
			$extra      = ' data-track="' . $type . '" data-track-loc="' . esc_attr( $loc ) . '"';
			if ( ! preg_match( '/\sid=/i', $tag ) ) {
				$extra .= ' id="' . esc_attr( $id ) . '"';
			}
			if ( preg_match( '/\sclass=("|\')/i', $tag ) ) {
				$tag = preg_replace( '/\sclass=("|\')/i', ' class=$1lp-track-' . $type . ' ', $tag, 1 );
			} else {
				$extra .= ' class="lp-track-' . $type . '"';
			}
			return preg_replace( '/^<a\s/i', '<a' . $extra . ' ', $tag );
		},
		$html
	);
}

add_action( 'template_redirect', function () {
	if ( ! soharon_lp_is_thanks_page() ) {
		return;
	}
	ob_start(
		function ( $html ) {
			// visible text versions of the old number too
			$html = str_replace( array( '+971 55 613 8232', '+971556138232', '055 613 8232', '+971 55 151 4803', '+971551514803' ), soharon_lp_phone_display(), $html );
			return soharon_lp_fix_contact_links( $html, 'thank-you' );
		}
	);
} );

add_action( 'wp_footer', function () {
	if ( ! soharon_lp_is_thanks_page() ) {
		return;
	}
	?>
<script>
(function(){var E={whatsapp:'whatsapp_click',call:'call_click',email:'email_click',claim:'claim_offer_click'};
document.addEventListener('click',function(e){var el=e.target.closest&&e.target.closest('[data-track]');if(!el)return;
var t=el.getAttribute('data-track');window.dataLayer=window.dataLayer||[];
window.dataLayer.push({event:E[t]||t+'_click',click_location:el.getAttribute('data-track-loc')||'',click_id:el.id||''});},true);})();
</script>
	<?php
}, 99 );
