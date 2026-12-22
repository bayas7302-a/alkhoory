<?php
/**
 * One-time content installer (runs on theme activation; re-runnable from Settings → Mabani Site).
 * Idempotent: never overwrites existing content.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'mb_install' );

// Uploading a new theme version does not re-trigger activation: run the (idempotent)
// installer once per version so new pages such as Privacy Policy appear.
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'manage_options' ) && version_compare( (string) get_option( 'mb_installed', '0' ), MB_VERSION, '<' ) ) {
			mb_install();
		}
	}
);

function mb_install() {
	mb_register_types();

	// 1. Pages (parents first; map order guarantees that).
	$ids = array();
	foreach ( mb_pages() as $key => $p ) {
		list( $path, $title, $tpl ) = $p;
		$slug_path = $path ? $path : 'home';
		$existing  = get_page_by_path( $slug_path );
		if ( $existing ) {
			$ids[ $key ] = $existing->ID;
		} else {
			$parts  = explode( '/', $slug_path );
			$slug   = array_pop( $parts );
			$parent = $parts ? get_page_by_path( implode( '/', $parts ) ) : null;
			$ids[ $key ] = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_parent' => $parent ? $parent->ID : 0,
					'menu_order'  => count( $ids ),
				)
			);
		}
		if ( $ids[ $key ] && ! is_wp_error( $ids[ $key ] ) && 'group' !== $tpl ) {
			update_post_meta( $ids[ $key ], '_wp_page_template', 'page-templates/' . $tpl . '.php' );
		}
	}

	// Privacy Policy: publish it (WordPress creates it as a draft), seed the policy text
	// if it still holds WordPress's sample text or nothing, and register it as the privacy page.
	if ( ! empty( $ids['privacy'] ) && ! is_wp_error( $ids['privacy'] ) ) {
		$pp     = get_post( $ids['privacy'] );
		$update = array( 'ID' => $pp->ID );
		if ( 'publish' !== $pp->post_status ) {
			$update['post_status'] = 'publish';
		}
		if ( '' === trim( $pp->post_content ) || false !== strpos( $pp->post_content, 'Suggested text:' ) ) {
			$update['post_content'] = mb_privacy_default_content();
			$update['post_title']   = 'Privacy Policy';
		}
		if ( count( $update ) > 1 ) {
			wp_update_post( $update );
		}
		update_option( 'wp_page_for_privacy_policy', $pp->ID );
	}

	// 2. Front page.
	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	// 3. Remove WP sample page if untouched.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && false !== strpos( $sample->post_content, 'This is an example page' ) ) {
		wp_trash_post( $sample->ID );
	}

	// 5. Projects: exactly as published on the old website.
	mb_sync_projects();

	// 6. Certificates (placeholders — TODO confirm with Mabani).
	$order = 0;
	foreach ( mb_seed_certificates() as $c ) {
		$order++;
		if ( get_posts( array( 'post_type' => 'mb_certificate', 'title' => $c[0], 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
			continue;
		}
		$cid = wp_insert_post( array( 'post_type' => 'mb_certificate', 'post_status' => 'publish', 'post_title' => $c[0], 'menu_order' => $order ) );
		if ( $cid && ! is_wp_error( $cid ) ) {
			update_post_meta( $cid, '_mb_badge', $c[1] );
			update_post_meta( $cid, '_mb_entity', 'Mabani Steel LLC' );
			update_post_meta( $cid, '_mb_scope', $c[2] );
		}
	}

	// 7. Pretty permalinks + flush.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'mb_installed', MB_VERSION );
}

/**
 * Create / update the project records from inc/projects-data.php (once per data version).
 * Earlier theme versions created 13 shortened projects; they are updated in place.
 */
function mb_sync_projects() {
	if ( (int) get_option( 'mb_projects_sync', 0 ) >= MB_PROJECTS_SYNC ) {
		return;
	}
	$old = array(
		'Jeddah Airport Aircraft Maintenance Hangars'       => 77,
		'Hamriyah Independent Power Project'                => 75,
		'Avenues Mall, Dubai Silicon Oasis'                 => 50,
		'Galvanizing Complex'                               => 72,
		'Dubai Noor Energy 1'                               => 66,
		'Cityland Mall'                                     => 56,
		'DEWA Solar Innovation Centre'                      => 63,
		'King Abdullah Petroleum Studies & Research Center' => 79,
		'Wide Body Aircraft Hangar at DWC'                  => 101,
		'Emirates SkyCargo'                                 => 67,
		'Borouge Permanent Warehouse'                       => 53,
		'Mageco Warehouses'                                 => 84,
		'IKEA'                                              => 76,
	);
	$order = 0;
	foreach ( mb_project_records() as $r ) {
		list( $ref, $title, $region, $client, $product, $thumb, $gallery ) = $r;
		$order++;
		$found = get_posts( array( 'post_type' => 'mb_project', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_mb_ref', 'meta_value' => $ref ) ); // phpcs:ignore
		if ( ! $found ) {
			$old_title = array_search( $ref, $old, true );
			$found     = $old_title ? get_posts( array( 'post_type' => 'mb_project', 'title' => $old_title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) : array();
		}
		$post = array(
			'post_type'   => 'mb_project',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => sanitize_title( $title ),
			'menu_order'  => $order,
		);
		if ( $found ) {
			$post['ID'] = $found[0];
			$pid        = wp_update_post( wp_slash( $post ) );
		} else {
			$pid = wp_insert_post( wp_slash( $post ) );
		}
		if ( ! $pid || is_wp_error( $pid ) ) {
			continue;
		}
		update_post_meta( $pid, '_mb_ref', $ref );
		update_post_meta( $pid, '_mb_region', $region );
		update_post_meta( $pid, '_mb_client', $client );
		update_post_meta( $pid, '_mb_product', $product );
		update_post_meta( $pid, '_mb_theme_img', 'projects/pj' . $ref . '-card' );
		update_post_meta( $pid, '_mb_theme_hero', $thumb );
		update_post_meta( $pid, '_mb_theme_gallery', implode( ',', $gallery ) );
		// Fields and images from earlier versions that were not published on the old website.
		foreach ( array( '_mb_location', '_mb_scope', '_mb_year', '_mb_caption', '_mb_gallery' ) as $k ) {
			delete_post_meta( $pid, $k );
		}
		delete_post_thumbnail( $pid );
	}
	update_option( 'mb_projects_sync', MB_PROJECTS_SYNC );
}

/** Copy a theme image into the Media Library. */
function mb_import_theme_image( $name, $title, $parent = 0 ) {
	$existing = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_mb_src', 'meta_value' => $name, 'numberposts' => 1, 'fields' => 'ids' ) ); // phpcs:ignore
	if ( $existing ) {
		return $existing[0];
	}
	$src = MB_DIR . '/assets/img/' . $name . '.jpg';
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $name . '.jpg' );
	copy( $src, $tmp );
	$aid = media_handle_sideload( array( 'name' => 'mabani-' . $name . '.jpg', 'tmp_name' => $tmp ), $parent, $title );
	if ( is_wp_error( $aid ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return 0;
	}
	update_post_meta( $aid, '_mb_src', $name );
	update_post_meta( $aid, '_wp_attachment_image_alt', $title );
	return $aid;
}
