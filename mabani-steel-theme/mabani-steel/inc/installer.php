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

	// 4. Taxonomy terms.
	foreach ( mb_industries() as $t ) {
		if ( ! term_exists( $t, 'mb_industry' ) ) {
			wp_insert_term( $t, 'mb_industry' );
		}
	}
	foreach ( array_keys( mb_solutions() ) as $t ) {
		if ( ! term_exists( $t, 'mb_solution' ) ) {
			wp_insert_term( $t, 'mb_solution' );
		}
	}

	// 5. Projects.
	$order = 0;
	foreach ( mb_seed_projects() as $pr ) {
		list( $title, $city, $country, $industry, $solution, $client, $imgs ) = $pr;
		$order++;
		$found = get_posts( array( 'post_type' => 'mb_project', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $found ) {
			continue;
		}
		$pid = wp_insert_post(
			array(
				'post_type'   => 'mb_project',
				'post_status' => 'publish',
				'post_title'  => $title,
				'menu_order'  => $order,
			)
		);
		if ( ! $pid || is_wp_error( $pid ) ) {
			continue;
		}
		update_post_meta( $pid, '_mb_location', $city . ', ' . $country );
		update_post_meta( $pid, '_mb_client', $client );
		update_post_meta( $pid, '_mb_theme_img', $imgs[0] );
		wp_set_object_terms( $pid, $industry, 'mb_industry' );
		wp_set_object_terms( $pid, $solution, 'mb_solution' );
		wp_set_object_terms( $pid, $country, 'mb_country' );

		// Import images into the Media Library so editors can manage them.
		$gallery = array();
		foreach ( $imgs as $i => $img ) {
			$aid = mb_import_theme_image( $img, $title, $pid );
			if ( $aid ) {
				$gallery[] = $aid;
				if ( 0 === $i ) {
					set_post_thumbnail( $pid, $aid );
				}
			}
		}
		update_post_meta( $pid, '_mb_gallery', implode( ',', $gallery ) );
	}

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
