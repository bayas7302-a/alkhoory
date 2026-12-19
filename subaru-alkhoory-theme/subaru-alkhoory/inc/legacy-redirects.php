<?php
/**
 * 301 redirects from the old static Subaru UAE site.
 * Runs only when WordPress found nothing (404), so it can never override a real page.
 * Old .php URLs (e.g. /Contact.php) are answered by Nginx before WordPress and need a vhost rule instead.
 *
 * @package SubaruAlKhoory
 */

defined( 'ABSPATH' ) || exit;

/**
 * New path for an old URL path, or '' when there is no match.
 *
 * @param string $path Request path (without the site's base folder).
 * @return string
 */
function subaru_legacy_redirect_target( $path ) {
	$path = strtolower( trim( rawurldecode( $path ), '/' ) );

	$exact = array(
		'model_top.html'           => '/our-range/',
		'technology.html'          => '/subaru-technology/',
		'tec_boxer.html'           => '/subaru-technology/subaru-boxer-engine/',
		'tec_awd.html'             => '/subaru-technology/symmetrical-all-wheel-drive/',
		'tec_sidrive.html'         => '/subaru-technology/si-drive/',
		'tec_lineartronic.html'    => '/subaru-technology/lineartronic/',
		'tec_vdc.html'             => '/subaru-technology/vehicle-dynamics-control/',
		'tec_suspension.html'      => '/subaru-technology/subaru-suspension/',
		'tec_eyesight.html'        => '/subaru-safety/',
		'tec_body.html'            => '/subaru-safety/',
		'tec_dccd.html'            => '/subaru-technology/',
		'tec_hybrid.html'          => '/subaru-technology/',
		'safety_achievements.html' => '/awards/',
		'heritage2.html'           => '/subaru-safety/',
		'news.html'                => '/newsroom/',
		'sitemap.html'             => '/',
		'privacypolicy.html'       => '/privacy-policy/',
		'conditionsofuse.html'     => '/conditions-of-use/',
	);
	if ( isset( $exact[ $path ] ) ) {
		return $exact[ $path ];
	}

	$patterns = array(
		// Campaign and test-drive folders, including their thank-you pages.
		'#^(landing2?|test-drive(-1)?|suv-test-drive(-?2|-)?|ramadan-test-drive-?1?-?)(/.*)?$#' => '/book-a-test-drive/',
		'#^promotions(/.*|[^/]*\.html)?$#'                              => '/current-offers/',
		// Models still on sale.
		'#^forester_[^/]*\.html$#'                                      => '/our-range/forester/',
		'#^(crosstrek|xv)_[^/]*\.html$#'                                => '/our-range/crosstrek/',
		'#^wrx(sti)?_[^/]*\.html$#'                                     => '/our-range/wrx/',
		'#^(brz_[^/]*|18brz_lhd_interior)\.html$#'                      => '/our-range/brz/',
		// Models no longer on the site.
		'#^(outback|legacy|impreza4?)_[^/]*\.html$#'                    => '/our-range/',
		'#^safety(_[^/]*)?\.html$#'                                     => '/subaru-safety/',
		'#^(about_us[^/]*|heritage|history|ourstory|ourbrand|ourfuture|why_?subaru)\.html$#' => '/about-us/',
		'#^-?contactus[^/]*\.html$#'                                    => '/contact-us/',
		'#^contact-*\.php$#'                                            => '/contact-us/',
		'#^-?(index|home)[^/]*\.html$#'                                 => '/',
	);
	foreach ( $patterns as $regex => $target ) {
		if ( preg_match( $regex, $path ) ) {
			return $target;
		}
	}
	return '';
}

/**
 * On a 404, send old-site URLs to their new page with a 301, keeping the query string
 * (it carries gclid, fbclid and utm_* from ads).
 */
function subaru_legacy_redirect() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only parsed and matched against fixed patterns.
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ); // "/" live, "/subaru/" on the demo.
	if ( '/' !== $base && 0 === strpos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) );
	}
	$target = subaru_legacy_redirect_target( $path );
	if ( '' === $target ) {
		return;
	}
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( home_url( $target ) . ( '' !== $query ? '?' . $query : '' ), 301 );
	exit;
}
add_action( 'template_redirect', 'subaru_legacy_redirect', 1 );
