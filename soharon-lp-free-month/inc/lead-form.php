<?php
/**
 * Hero lead form ("Slide to get my free review").
 *
 * POST /wp-json/soharon/v1/lead   (header X-LP-Nonce)
 * GET  /wp-json/soharon/v1/nonce  (fresh nonce; used when a cached page carries an expired one)
 *
 * Sends an HTML e-mail to info@soharon.com and jameer7302@gmail.com only,
 * and keeps a copy of every lead as a private "LP Leads" entry in wp-admin
 * so nothing is lost if mail delivery fails.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SOHARON_LP_LEAD_TO = array( 'info@soharon.com', 'jameer7302@gmail.com' );


add_action( 'init', function () {
	register_post_type(
		'soharon_lp_lead',
		array(
			'label'           => 'LP Leads',
			'labels'          => array(
				'name'          => 'LP Leads',
				'singular_name' => 'LP Lead',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
} );

add_action( 'rest_api_init', function () {
	register_rest_route(
		'soharon/v1',
		'/nonce',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => function () {
				$r = rest_ensure_response( array( 'nonce' => wp_create_nonce( 'soharon_lp_lead' ) ) );
				$r->header( 'Cache-Control', 'no-store' );
				return $r;
			},
		)
	);
	register_rest_route(
		'soharon/v1',
		'/lead',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'soharon_lp_handle_lead',
		)
	);
} );

function soharon_lp_handle_lead( WP_REST_Request $req ) {
	$nonce = $req->get_header( 'x_lp_nonce' );
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'soharon_lp_lead' ) ) {
		return new WP_Error( 'lp_bad_nonce', 'Session expired, please try again.', array( 'status' => 403 ) );
	}

	$p = $req->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $req->get_body_params();
	}

	// Honeypot.
	if ( ! empty( $p['website'] ) ) {
		return rest_ensure_response( array( 'ok' => true ) );
	}

	// Simple rate limit: 5 submissions / 10 minutes / IP.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'soharon_lp_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		return new WP_Error( 'lp_rate', 'Too many requests. Please WhatsApp us instead.', array( 'status' => 429 ) );
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$choices = soharon_lp_lead_choices();
	$name    = sanitize_text_field( isset( $p['name'] ) ? $p['name'] : '' );
	$phone   = preg_replace( '/[^0-9 ]/', '', isset( $p['phone'] ) ? (string) $p['phone'] : '' );
	$phone   = trim( preg_replace( '/\s+/', ' ', $phone ) );
	$fields  = array();
	$errors  = array();

	if ( mb_strlen( $name ) < 2 ) {
		$errors['name'] = 'Please enter your name.';
	}
	$digits = preg_replace( '/\D/', '', $phone );
	if ( strlen( $digits ) < 8 || strlen( $digits ) > 10 ) {
		$errors['phone'] = 'Please enter a valid UAE number.';
	}
	foreach ( $choices as $k => $allowed ) {
		$v = isset( $p[ $k ] ) ? sanitize_text_field( $p[ $k ] ) : '';
		if ( ! in_array( $v, $allowed, true ) ) {
			$errors[ $k ] = 'Please choose one option';
		}
		$fields[ $k ] = $v;
	}
	if ( $errors ) {
		return new WP_Error( 'lp_invalid', 'Please check the form.', array( 'status' => 422, 'fields' => $errors ) );
	}

	$rows = array(
		'Name'                  => $name,
		'Phone'                 => '+971 ' . $phone,
		'UAE trade licence'     => $fields['licence'],
		'Monthly ad budget'     => 'AED ' . $fields['budget'],
		'When to start'         => $fields['start'],
		'Website'               => 'Not asked on this form',
		'Page URL'              => esc_url_raw( isset( $p['page'] ) ? $p['page'] : '' ),
		'UTM / query string'    => ( isset( $p['utm'] ) && '' !== $p['utm'] ) ? sanitize_text_field( $p['utm'] ) : '(none)',
		'Date & time (Dubai)'   => wp_date( 'j M Y, g:i A', null, new DateTimeZone( 'Asia/Dubai' ) ),
		'IP'                    => $ip,
	);

	$table = '<table cellpadding="10" cellspacing="0" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px;min-width:420px">';
	foreach ( $rows as $label => $val ) {
		$table .= '<tr><th align="left" style="background:#f6f6f7;border:1px solid #e5e5e8;color:#54595F;font-weight:600;width:190px">' . esc_html( $label ) . '</th><td style="border:1px solid #e5e5e8;color:#121214">' . esc_html( $val ) . '</td></tr>';
	}
	$table .= '</table>';
	$html   = '<div style="font-family:Arial,sans-serif"><h2 style="color:#EC3424;font-size:18px;margin:0 0 14px">New Lead – Free Digital Marketing Month</h2>' . $table . '</div>';

	wp_insert_post(
		array(
			'post_type'    => 'soharon_lp_lead',
			'post_status'  => 'private',
			'post_title'   => $name . ' – +971 ' . $phone,
			'post_content' => $table,
		)
	);

	// Answer the visitor first, then send the e-mail (SMTP can take a few seconds).
	// The lead is already saved above, so nothing is lost if the e-mail fails.
	add_action(
		'shutdown',
		function () use ( $name, $html ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			} elseif ( function_exists( 'litespeed_finish_request' ) ) {
				litespeed_finish_request();
			}
			// To: only the two addresses in SOHARON_LP_LEAD_TO. No CC / BCC.
			wp_mail(
				SOHARON_LP_LEAD_TO,
				'New Lead – Free Digital Marketing Month – ' . $name,
				$html,
				array(
					'Content-Type: text/html; charset=UTF-8',
					'Reply-To: ' . get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
				)
			);
		},
		0
	);

	return rest_ensure_response(
		array(
			'ok'   => true,
			'name' => $name,
		)
	);
}
