<?php
/**
 * Native form handling: Request a Quote, General Enquiry, Job Application.
 * Honeypot + timing check + optional reCAPTCHA v3, file uploads stored privately,
 * submission saved to "Form Submissions" and emailed.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

/** Form definitions: label => [required, type]. */
function mb_form_defs() {
	return array(
		'quote'       => array(
			'subject' => 'New quote request',
			'fields'  => array(
				'Full Name' => true, 'Company' => true, 'Job Title' => false, 'Email Address' => true, 'Phone Number' => true, 'Country' => true,
				'Project Name' => false, 'Project Location' => true, 'Industry' => false, 'Required Solution' => false, 'Required Services' => false,
				'Project Stage' => false, 'Proposed Programme' => false, 'Project Notes' => false, 'Consent' => true,
			),
			'files'   => array( 'Drawings & Specifications', array( 'pdf', 'dwg', 'dxf', 'zip', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx' ), 5 ),
			'to'      => 'email_quote',
		),
		'enquiry'     => array(
			'subject' => 'New website enquiry',
			'fields'  => array(
				'Full Name' => true, 'Company' => false, 'Email Address' => true, 'Phone Number' => false, 'Country' => false, 'Enquiry Subject' => true, 'Message' => true,
			),
			'files'   => null,
			'to'      => 'email_enquiry',
		),
		'application' => array(
			'subject' => 'New job application',
			'fields'  => array(
				'Full Name' => true, 'Email Address' => true, 'Phone Number' => true, 'Role Applied For' => true, 'Cover Note' => false,
			),
			'files'   => array( 'CV', array( 'pdf', 'doc', 'docx' ), 1 ),
			'to'      => 'email_careers',
		),
	);
}

add_action( 'wp_ajax_mb_form', 'mb_handle_form' );
add_action( 'wp_ajax_nopriv_mb_form', 'mb_handle_form' );

function mb_field_key( $label ) {
	return 'f_' . sanitize_key( str_replace( array( ' ', '&' ), array( '_', '' ), strtolower( $label ) ) );
}

function mb_handle_form() {
	if ( ! check_ajax_referer( 'mb_form', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => mb_t( 'Your session has expired. Please refresh the page and try again.' ) ), 400 );
	}
	$type = isset( $_POST['form'] ) ? sanitize_key( wp_unslash( $_POST['form'] ) ) : '';
	$defs = mb_form_defs();
	if ( ! isset( $defs[ $type ] ) ) {
		wp_send_json_error( array( 'message' => mb_t( 'Unknown form.' ) ), 400 );
	}
	$def = $defs[ $type ];

	// Honeypot + minimum fill time (3s).
	if ( ! empty( $_POST['mb_website'] ) ) {
		wp_send_json_success( array( 'message' => 'ok' ) );
	}
	$t = isset( $_POST['mb_t'] ) ? (int) $_POST['mb_t'] : 0;
	if ( $t && ( time() - (int) ( $t / 1000 ) ) < 3 ) {
		wp_send_json_error( array( 'message' => mb_t( 'Please take a moment to complete the form.' ) ), 400 );
	}

	// reCAPTCHA v3 (only if keys configured).
	$secret = mb_opt( 'recaptcha_secret' );
	if ( $secret ) {
		$token = isset( $_POST['recaptcha'] ) ? sanitize_text_field( wp_unslash( $_POST['recaptcha'] ) ) : '';
		$res   = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array( 'body' => array( 'secret' => $secret, 'response' => $token ), 'timeout' => 10 ) );
		$body  = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( empty( $body['success'] ) || ( isset( $body['score'] ) && $body['score'] < 0.5 ) ) {
			wp_send_json_error( array( 'message' => mb_t( 'We could not verify your submission. Please try again or email us directly.' ) ), 400 );
		}
	}

	$data   = array();
	$errors = array();
	foreach ( $def['fields'] as $label => $required ) {
		$key = mb_field_key( $label );
		$val = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore
		$val = is_array( $val ) ? array_map( 'sanitize_text_field', $val ) : sanitize_textarea_field( $val );
		if ( $required && ( '' === $val || array() === $val ) ) {
			$errors[ $key ] = 'Consent' === $label ? 'Please confirm to continue.' : 'This field is required.';
		}
		if ( 'Email Address' === $label && $val && ! is_email( $val ) ) {
			$errors[ $key ] = 'Please enter a valid email address.';
		}
		$data[ $label ] = $val;
	}
	if ( $errors ) {
		wp_send_json_error( array( 'message' => mb_t( 'Please check the highlighted fields.' ), 'errors' => $errors ), 422 );
	}

	// Files.
	$stored = array();
	if ( $def['files'] && ! empty( $_FILES['files'] ) ) {
		list( , $allowed, $max_count ) = $def['files'];
		$max_bytes = (int) mb_opt( 'upload_mb', 20 ) * MB_IN_BYTES;
		$files     = $_FILES['files']; // phpcs:ignore
		$count     = is_array( $files['name'] ) ? count( $files['name'] ) : 0;
		if ( $count > $max_count ) {
			wp_send_json_error( array( 'message' => sprintf( mb_t( 'Please attach up to %d file(s).' ), $max_count ) ), 422 );
		}
		$up  = wp_upload_dir();
		$dir = trailingslashit( $up['basedir'] ) . 'mabani-forms/' . gmdate( 'Y/m' );
		wp_mkdir_p( $dir );
		mb_protect_dir( trailingslashit( $up['basedir'] ) . 'mabani-forms' );
		$total = 0;
		for ( $i = 0; $i < $count; $i++ ) {
			if ( UPLOAD_ERR_NO_FILE === $files['error'][ $i ] ) {
				continue;
			}
			if ( UPLOAD_ERR_OK !== $files['error'][ $i ] ) {
				wp_send_json_error( array( 'message' => sprintf( mb_t( 'A file could not be uploaded. Please email it to %s instead.' ), mb_contact()['email'] ) ), 422 );
			}
			$name  = sanitize_file_name( $files['name'][ $i ] );
			$ext   = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
			$total += (int) $files['size'][ $i ];
			if ( ! in_array( $ext, $allowed, true ) ) {
				wp_send_json_error( array( 'message' => sprintf( mb_t( 'File type not supported: %1$s. Allowed: %2$s.' ), $name, strtoupper( implode( ', ', $allowed ) ) ) ), 422 );
			}
			if ( $total > $max_bytes ) {
				wp_send_json_error( array( 'message' => sprintf( mb_t( 'Files exceed the %1$s MB limit. Please email larger files to %2$s.' ), mb_opt( 'upload_mb', 20 ), mb_contact()['email'] ) ), 422 );
			}
			$dest = $dir . '/' . wp_generate_password( 10, false ) . '-' . $name;
			if ( move_uploaded_file( $files['tmp_name'][ $i ], $dest ) ) {
				$stored[] = $dest;
			}
		}
	}

	// Save submission.
	$title = $def['subject'] . ' — ' . ( $data['Full Name'] ?? '' ) . ( ! empty( $data['Company'] ) ? ' (' . $data['Company'] . ')' : '' );
	$pid   = wp_insert_post( array( 'post_type' => 'mb_submission', 'post_status' => 'private', 'post_title' => $title ) );
	if ( $pid ) {
		update_post_meta( $pid, '_mb_type', $type );
		update_post_meta( $pid, '_mb_data', $data );
		update_post_meta( $pid, '_mb_files', $stored );
	}

	// Email.
	$to   = mb_opt( $def['to'], 'email_careers' === $def['to'] ? get_option( 'admin_email' ) : mb_contact()['email'] );
	$body = $def['subject'] . "\n" . str_repeat( '-', 40 ) . "\n\n";
	foreach ( $data as $k => $v ) {
		$body .= $k . ":\n" . ( is_array( $v ) ? implode( ', ', $v ) : $v ) . "\n\n";
	}
	$body   .= 'Page: ' . esc_url_raw( wp_get_referer() ) . "\n";
	$headers = array();
	if ( ! empty( $data['Email Address'] ) && is_email( $data['Email Address'] ) ) {
		$headers[] = 'Reply-To: ' . $data['Full Name'] . ' <' . $data['Email Address'] . '>';
	}
	wp_mail( array_map( 'trim', explode( ',', $to ) ), '[Mabani Steel] ' . $title, $body, $headers, $stored );

	$msgs = array(
		'quote'       => 'Thank you for sharing your project with Mabani Steel. Our team will review the information provided and contact you to discuss the next steps.',
		'enquiry'     => 'Thank you for contacting Mabani Steel. Your enquiry has been submitted to our team.',
		'application' => 'Thank you for your application. It has been submitted to our recruitment team for review.',
	);
	wp_send_json_success( array( 'message' => mb_t( $msgs[ $type ] ) ) );
}

/** Deny web access to stored form files. */
function mb_protect_dir( $dir ) {
	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore
	}
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php // Silence.\n" ); // phpcs:ignore
	}
}

/** Hidden security fields for a form. */
function mb_form_security( $type ) {
	return '<input type="hidden" name="form" value="' . esc_attr( $type ) . '">' .
		'<input type="hidden" name="mb_t" value="" data-t>' .
		'<div class="mb-hp" aria-hidden="true"><label>Website<input type="text" name="mb_website" tabindex="-1" autocomplete="off"></label></div>';
}

/**
 * Field renderer.
 *
 * @param string $label   Label.
 * @param string $type    text|email|tel|select|textarea|multiselect.
 * @param array  $o       placeholder, options, required, help, full, value.
 */
function mb_field( $label, $type = 'text', $o = array() ) {
	$o    = wp_parse_args( $o, array( 'placeholder' => '', 'options' => array(), 'required' => false, 'help' => '', 'full' => false, 'value' => '' ) );
	$key  = mb_field_key( $label );
	$id   = 'fld-' . $key . '-' . wp_rand( 100, 999 );
	$req  = $o['required'] ? ' required aria-required="true"' : '';
	$out  = '<div class="mb-field' . ( $o['full'] ? ' mb-field--full' : '' ) . '" data-field="' . esc_attr( $key ) . '">';
	$out .= '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . ( $o['required'] ? ' <span aria-hidden="true">*</span>' : '' ) . '</label>';
	if ( 'textarea' === $type ) {
		$out .= '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" rows="5" placeholder="' . esc_attr( $o['placeholder'] ) . '"' . $req . '></textarea>';
	} elseif ( 'select' === $type ) {
		$out .= '<div class="mb-select"><select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"' . $req . '><option value="">' . esc_html( $o['placeholder'] ) . '</option>';
		foreach ( $o['options'] as $opt ) {
			$out .= '<option' . selected( $o['value'], $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		$out .= '</select></div>';
	} elseif ( 'checks' === $type ) {
		$out .= '<div class="mb-checks" role="group" aria-label="' . esc_attr( $label ) . '">';
		foreach ( $o['options'] as $opt ) {
			$out .= '<label class="mb-chip"><input type="checkbox" name="' . esc_attr( $key ) . '[]" value="' . esc_attr( $opt ) . '"><span>' . esc_html( $opt ) . '</span></label>';
		}
		$out .= '</div>';
	} else {
		$out .= '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $key ) . '" placeholder="' . esc_attr( $o['placeholder'] ) . '" value="' . esc_attr( $o['value'] ) . '"' . $req . ( 'email' === $type ? ' autocomplete="email"' : '' ) . ( 'tel' === $type ? ' autocomplete="tel"' : '' ) . '>';
	}
	if ( $o['help'] ) {
		$out .= '<p class="mb-help">' . esc_html( $o['help'] ) . '</p>';
	}
	return $out . '<p class="mb-error" role="alert"></p></div>';
}

/** File upload field. */
function mb_file_field( $label, $help, $accept, $multiple = true ) {
	return '<div class="mb-field mb-field--full" data-field="files"><span class="mb-flabel">' . esc_html( $label ) . '</span>' .
		'<label class="mb-drop" data-drop><input type="file" name="files[]" accept="' . esc_attr( $accept ) . '"' . ( $multiple ? ' multiple' : '' ) . '>' .
		'<span class="mb-drop__icon" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 16V4m0 0-5 5m5-5 5 5M4 20h16" stroke="currentColor" stroke-width="1.6"/></svg></span>' .
		'<span class="mb-drop__text" data-drop-text>Drag &amp; drop or <u>browse</u></span></label>' .
		'<p class="mb-help">' . esc_html( $help ) . '</p><p class="mb-error" role="alert"></p></div>';
}

/** Privacy consent text. */
function mb_privacy_link() {
	$url = mb_opt( 'privacy_url', get_privacy_policy_url() );
	return $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">privacy information</a>' : '';
}
