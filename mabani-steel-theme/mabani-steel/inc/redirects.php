<?php
/**
 * 301 redirects from old mabanisteel.com URLs (handoff §10).
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'template_redirect',
	function () {
		$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
		$base = mb_home_path() . '/'; // Unfiltered: Arabic requests arrive with /ar already stripped.
		$path = trim( substr( $req, strlen( rtrim( $base, '/' ) ) ), '/' );
		// Individual project URLs (old and new) → portfolio; project detail pages are hidden for now.
		if ( ! mb_projects_clickable() && preg_match( '#^projects/.+#i', $path ) ) {
			wp_safe_redirect( mb_url( 'projects' ), 302 );
			exit;
		}
		if ( ! is_404() ) {
			return;
		}
		$map  = array(
			'about'                                          => 'overview',
			'erection_of_steel'                              => 'erection',
			'pre_engineered_steel_building_steel_structures' => 'peb',
			'hot_rolled_steel_structures'                    => 'hrss',
			'building_accessories'                           => 'accessories',
			'fireproof_painting'                             => 'technology',
			'career'                                         => 'careers',
			'downloads'                                      => 'certifications',
			'news'                                           => 'home',
		);
		if ( isset( $map[ $path ] ) ) {
			wp_safe_redirect( mb_url( $map[ $path ] ), 301 );
			exit;
		}
	},
	1
);
