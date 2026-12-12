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
		if ( ! is_404() ) {
			return;
		}
		$req  = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
		$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$path = trim( substr( $req, strlen( rtrim( $base, '/' ) ) ), '/' );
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
		// Old project URLs: /projects/{id}-{slug} → /projects/{slug} if it exists, else portfolio.
		if ( preg_match( '#^projects/(\d+)-([a-z0-9-]+)$#i', $path, $m ) ) {
			$post = get_page_by_path( $m[2], OBJECT, 'mb_project' );
			wp_safe_redirect( $post ? get_permalink( $post ) : mb_url( 'projects' ), 301 );
			exit;
		}
	},
	1
);
