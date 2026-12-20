<?php
/**
 * Case-study data (Google Ads / SEO / Social Media portfolio post types).
 *
 * ACF fields (from the existing Elementor loop template 15510):
 *   company_logo (image)  industry (text)
 *   conversion, clicks, impression, cost, reach, ranked_keywords (text, e.g. "70K+")
 *
 * REST:  GET /wp-json/soharon/v1/case-studies?type=google-ads|seo|social&page=1&per_page=6
 *        → { items:[...], total, pages }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function soharon_lp_case_types() {
	return array(
		'google-ads' => 'google-ads-portfolio',
		'seo'        => 'seo-portfolio',
		'social'     => 'social-media-portfol',
	);
}

/** Tab config: label, headline metric, metrics row. */
function soharon_lp_case_tabs() {
	return array(
		'google-ads' => array(
			'label'    => 'Google Ads',
			'chip'     => 'Google Ads case study',
			'headline' => array( 'conversion', 'Conversion' ),
			'metrics'  => array(
				'clicks'     => 'Clicks',
				'impression' => 'Impression',
				'cost'       => 'Cost',
			),
		),
		'seo'        => array(
			'label'    => 'SEO',
			'chip'     => 'SEO case study',
			'headline' => array( 'ranked_keywords', 'Ranked Keywords' ),
			'metrics'  => array(
				'clicks'     => 'Clicks',
				'impression' => 'Impression',
			),
		),
		'social'     => array(
			'label'    => 'Social Media',
			'chip'     => 'Social Media case study',
			'headline' => array( 'conversion', 'Conversion' ),
			'metrics'  => array(
				'impression' => 'Impression',
				'reach'      => 'Reach',
				'cost'       => 'Cost',
			),
		),
	);
}

function soharon_lp_flush_case_cache() {
	foreach ( array_keys( soharon_lp_case_types() ) as $k ) {
		delete_transient( 'soharon_lp_cases_' . $k );
	}
}

function soharon_lp_acf( $key, $post_id ) {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $key, $post_id );
	}
	return get_post_meta( $post_id, $key, true );
}

function soharon_lp_acf_image_url( $val, $size = 'medium' ) {
	if ( is_array( $val ) ) {
		if ( ! empty( $val['sizes'][ $size ] ) ) {
			return $val['sizes'][ $size ];
		}
		return isset( $val['url'] ) ? $val['url'] : '';
	}
	if ( is_numeric( $val ) ) {
		$src = wp_get_attachment_image_src( (int) $val, $size );
		return $src ? $src[0] : '';
	}
	return is_string( $val ) ? $val : '';
}

/** One post → the item shape the front-end uses. */
function soharon_lp_case_item( $post, $tab_key ) {
	$tabs = soharon_lp_case_tabs();
	$tab  = $tabs[ $tab_key ];
	$id   = $post->ID;

	$metrics = array();
	foreach ( $tab['metrics'] as $key => $label ) {
		$val = trim( (string) soharon_lp_acf( $key, $id ) );
		if ( '' !== $val ) {
			$metrics[] = array(
				'key'   => $key,
				'label' => $label,
				'value' => $val,
			);
		}
	}
	$thumb_id = get_post_thumbnail_id( $id );

	// "About the project" = the ACF text blocks the single template shows.
	$content = '';
	foreach ( array(
		'company_overview' => 'Company overview',
		'requirement'      => 'Requirement',
		'result'           => 'Result',
		'target_location'  => 'Target location',
	) as $key => $label ) {
		$val = trim( (string) soharon_lp_acf( $key, $id ) );
		if ( '' !== $val ) {
			$content .= '<h4>' . esc_html( $label ) . '</h4>' . wpautop( wp_kses_post( $val ) );
		}
	}
	if ( '' === $content && '' !== trim( $post->post_content ) ) {
		$content = apply_filters( 'the_content', $post->post_content );
	}

	return array(
		'id'           => $id,
		'slug'         => $post->post_name,
		'title'        => get_the_title( $id ),
		'category'     => trim( (string) soharon_lp_acf( 'industry', $id ) ),
		'type'         => $tab_key,
		'type_label'   => $tab['label'],
		'chip'         => $tab['chip'],
		'image'        => $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '',
		'image_srcset' => $thumb_id ? wp_get_attachment_image_srcset( $thumb_id, 'large' ) : '',
		'logo'         => soharon_lp_acf_image_url( soharon_lp_acf( 'company_logo', $id ) ),
		'headline'     => array(
			'value' => trim( (string) soharon_lp_acf( $tab['headline'][0], $id ) ),
			'label' => $tab['headline'][1],
		),
		'metrics'      => $metrics,
		'excerpt'      => wp_trim_words( wp_strip_all_tags( $content ), 30 ),
		'content'      => wp_kses_post( $content ),
		'link'         => get_permalink( $id ),
	);
}

/** All items of a tab (cached 12h). */
function soharon_lp_case_all( $tab_key ) {
	if ( defined( 'SOHARON_LP_PREVIEW' ) ) {
		return soharon_lp_preview_cases( $tab_key );
	}
	$types = soharon_lp_case_types();
	if ( ! isset( $types[ $tab_key ] ) ) {
		return array();
	}
	$cached = get_transient( 'soharon_lp_cases_' . $tab_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$posts = get_posts(
		array(
			'post_type'        => $types[ $tab_key ],
			'post_status'      => 'publish',
			'numberposts'      => 200,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'suppress_filters' => false,
		)
	);
	$items = array();
	foreach ( $posts as $p ) {
		$items[] = soharon_lp_case_item( $p, $tab_key );
	}
	set_transient( 'soharon_lp_cases_' . $tab_key, $items, 12 * HOUR_IN_SECONDS );
	return $items;
}

function soharon_lp_get_case_studies( $tab_key, $page = 1, $per_page = 6 ) {
	$all      = soharon_lp_case_all( $tab_key );
	$total    = count( $all );
	$per_page = max( 1, min( 50, (int) $per_page ) );
	$page     = max( 1, (int) $page );
	return array(
		'items' => array_slice( $all, ( $page - 1 ) * $per_page, $per_page ),
		'total' => $total,
		'pages' => (int) ceil( $total / $per_page ),
	);
}

add_action( 'rest_api_init', function () {
	register_rest_route(
		'soharon/v1',
		'/case-studies',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'args'                => array(
				'type'     => array(
					'required' => true,
					'enum'     => array_keys( soharon_lp_case_types() ),
				),
				'page'     => array(
					'default'           => 1,
					'sanitize_callback' => 'absint',
				),
				'per_page' => array(
					'default'           => 6,
					'sanitize_callback' => 'absint',
				),
			),
			'callback'            => function ( WP_REST_Request $r ) {
				$res = rest_ensure_response( soharon_lp_get_case_studies( $r['type'], $r['page'], $r['per_page'] ) );
				$res->header( 'Cache-Control', 'public, max-age=600' );
				return $res;
			},
		)
	);
} );
