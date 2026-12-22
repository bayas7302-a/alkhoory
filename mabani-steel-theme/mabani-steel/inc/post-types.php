<?php
/**
 * Custom post types, taxonomies and meta boxes.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'mb_register_types' );
function mb_register_types() {
	register_post_type(
		'mb_project',
		array(
			'labels'        => array( 'name' => 'Projects', 'singular_name' => 'Project', 'add_new_item' => 'Add Project', 'edit_item' => 'Edit Project', 'all_items' => 'All Projects' ),
			'public'             => true,
			'publicly_queryable' => mb_projects_clickable(), // Settings → Mabani Site → Project detail pages.
			'exclude_from_search' => ! mb_projects_clickable(),
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-building',
			'menu_position' => 21,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'projects', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
	register_post_type(
		'mb_vacancy',
		array(
			'labels'        => array( 'name' => 'Vacancies', 'singular_name' => 'Vacancy', 'add_new_item' => 'Add Vacancy', 'edit_item' => 'Edit Vacancy' ),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-id',
			'menu_position' => 22,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'careers', 'with_front' => false ),
			'supports'      => array( 'title', 'excerpt' ),
		)
	);
	register_post_type(
		'mb_certificate',
		array(
			'labels'             => array( 'name' => 'Certificates', 'singular_name' => 'Certificate', 'add_new_item' => 'Add Certificate' ),
			'public'             => false,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-awards',
			'menu_position'      => 23,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
	register_post_type(
		'mb_submission',
		array(
			'labels'       => array( 'name' => 'Form Submissions', 'singular_name' => 'Submission' ),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position' => 24,
			'supports'     => array( 'title' ),
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);

	$tax = array(
		'mb_industry' => array( 'Industries', 'Industry' ),
		'mb_solution' => array( 'Solution Types', 'Solution Type' ),
		'mb_country'  => array( 'Countries', 'Country' ),
	);
	foreach ( $tax as $slug => $l ) {
		register_taxonomy(
			$slug,
			'mb_project',
			array(
				'labels'            => array( 'name' => $l[0], 'singular_name' => $l[1] ),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'hierarchical'      => true,
			)
		);
	}
	register_taxonomy(
		'mb_department',
		'mb_vacancy',
		array( 'labels' => array( 'name' => 'Departments', 'singular_name' => 'Department' ), 'public' => false, 'show_ui' => true, 'show_admin_column' => true, 'show_in_rest' => true, 'hierarchical' => true )
	);
}

/** Meta field definitions per post type. */
function mb_meta_fields() {
	return array(
		'mb_project'     => array(
			'_mb_location' => array( 'Location line (City, country)', 'text' ),
			'_mb_client'   => array( 'Client (internal reference)', 'text' ),
			'_mb_scope'    => array( 'Mabani Scope — one confirmed service per line (e.g. Engineering, Fabrication, Surface treatment, Supply, Erection). Leave empty until confirmed.', 'textarea' ),
			'_mb_year'     => array( 'Completion year (only if approved)', 'text' ),
			'_mb_gallery'  => array( 'Gallery — attachment IDs, comma separated', 'text' ),
			'_mb_caption'  => array( 'Gallery caption (factual; identify in-progress images)', 'text' ),
		),
		'mb_vacancy'     => array(
			'_mb_location'       => array( 'Location', 'text' ),
			'_mb_type'           => array( 'Employment type', 'text' ),
			'_mb_about'          => array( 'About the Role', 'textarea' ),
			'_mb_responsibilities' => array( 'Key Responsibilities (one per line)', 'textarea' ),
			'_mb_experience'     => array( 'Experience & Qualifications (one per line)', 'textarea' ),
			'_mb_apply'          => array( 'How to Apply', 'textarea' ),
		),
		'mb_certificate' => array(
			'_mb_issuer'   => array( 'Issuing body', 'text' ),
			'_mb_entity'   => array( 'Covered legal entity or facility', 'text' ),
			'_mb_scope'    => array( 'Scope', 'text' ),
			'_mb_validity' => array( 'Validity', 'text' ),
			'_mb_file'     => array( 'Certificate file URL (PDF)', 'url' ),
		),
	);
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( mb_meta_fields() as $type => $fields ) {
			add_meta_box( 'mb_details', 'Details', 'mb_meta_box', $type, 'normal', 'high' );
		}
		add_meta_box( 'mb_submission', 'Submission', 'mb_submission_box', 'mb_submission', 'normal', 'high' );
	}
);

function mb_meta_box( $post ) {
	wp_nonce_field( 'mb_meta', 'mb_meta_nonce' );
	$fields = mb_meta_fields()[ $post->post_type ];
	echo '<table class="form-table">';
	foreach ( $fields as $key => $f ) {
		$v = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'textarea' === $f[1] ) {
			echo '<textarea class="large-text" rows="4" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="regular-text" style="width:100%" type="' . esc_attr( 'url' === $f[1] ? 'url' : 'text' ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['mb_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mb_meta_nonce'] ) ), 'mb_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = mb_meta_fields();
		if ( empty( $fields[ $post->post_type ] ) ) {
			return;
		}
		foreach ( $fields[ $post->post_type ] as $key => $f ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore
			$val = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : ( 'url' === $f[1] ? esc_url_raw( $raw ) : sanitize_text_field( $raw ) );
			update_post_meta( $post_id, $key, $val );
		}
	},
	10,
	2
);

function mb_submission_box( $post ) {
	$data  = get_post_meta( $post->ID, '_mb_data', true );
	$files = get_post_meta( $post->ID, '_mb_files', true );
	echo '<table class="widefat striped">';
	foreach ( (array) $data as $k => $v ) {
		echo '<tr><th style="width:200px">' . esc_html( $k ) . '</th><td>' . nl2br( esc_html( is_array( $v ) ? implode( ', ', $v ) : $v ) ) . '</td></tr>';
	}
	foreach ( (array) $files as $f ) {
		echo '<tr><th>File</th><td>' . esc_html( basename( $f ) ) . ' <em>(stored privately in uploads/mabani-forms)</em></td></tr>';
	}
	echo '</table>';
}

/* Remove 'Add New' sort noise: admin columns for projects. */
add_filter(
	'manage_mb_project_posts_columns',
	function ( $c ) {
		$c['mb_location'] = 'Location';
		return $c;
	}
);
add_action(
	'manage_mb_project_posts_custom_column',
	function ( $col, $id ) {
		if ( 'mb_location' === $col ) {
			echo esc_html( get_post_meta( $id, '_mb_location', true ) );
		}
	},
	10,
	2
);
