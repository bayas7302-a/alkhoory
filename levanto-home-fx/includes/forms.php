<?php
/**
 * Contact Form 7 integration for the Levanto pages.
 *
 * - Creates the two Levanto forms in Contact Form 7 once (on the next admin page load
 *   after this plugin is installed/updated). After that they are normal CF7 forms:
 *   edit fields, recipients and messages under Contact > Contact Forms.
 * - Pages place a form with a paragraph containing the token [levanto_form contact]
 *   or [levanto_form careers]; it is swapped for the real form when the page renders.
 *   The same shortcode can be used anywhere else in WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const LEVANTO_FX_FORMS_OPTION = 'levanto_fx_cf7_forms';

/** Form definitions (markup + mail). */
function levanto_fx_form_definitions() {
	$field = function ( $label, $tag ) {
		return '<label class="lv-cf-field"><span class="lv-cf-label">' . $label . '</span>' . $tag . '</label>';
	};
	$actions = function ( $label ) {
		return '<div class="lv-cf-actions">[submit class:lv-cf-submit "' . $label . '"]<span class="lv-cf-note">By sending this form you agree to our Privacy Policy.</span></div>';
	};

	$host   = wp_parse_url( home_url(), PHP_URL_HOST );
	$host   = preg_replace( '/^www\./', '', (string) $host );
	$sender = '[_site_title] <wordpress@' . $host . '>';
	$to     = 'info@levantollc.ae';

	return array(
		'contact' => array(
			'title' => 'Levanto – Contact',
			'form'  => '<div class="lv-cf">'
				. '<div class="lv-cf-row">' . $field( 'Full name', '[text* your-name autocomplete:name placeholder "Your name"]' ) . $field( 'Company', '[text your-company autocomplete:organization placeholder "Company name"]' ) . '</div>'
				. '<div class="lv-cf-row">' . $field( 'Email', '[email* your-email autocomplete:email placeholder "name@company.com"]' ) . $field( 'Phone', '[tel your-phone autocomplete:tel placeholder "+971"]' ) . '</div>'
				. '<div class="lv-cf-field"><span class="lv-cf-label">I am interested in</span>[radio your-interest class:lv-cf-pills use_label_element default:1 "New kitchen project" "Equipment supply" "Service & maintenance" "Spare parts"]</div>'
				. $field( 'Message', '[textarea* your-message placeholder "Tell us about your project"]' )
				. $actions( 'Send Message' )
				. '</div>',
			'mail'  => array(
				'subject'            => 'New enquiry: [your-interest] – [your-name]',
				'sender'             => $sender,
				'recipient'          => $to,
				'body'               => "Name: [your-name]\nCompany: [your-company]\nEmail: [your-email]\nPhone: [your-phone]\nInterested in: [your-interest]\n\nMessage:\n[your-message]\n\n--\nSent from the contact form on [_site_url]",
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '',
				'use_html'           => 0,
				'exclude_blank'      => 0,
			),
		),
		'careers' => array(
			'title' => 'Levanto – Careers',
			'form'  => '<div class="lv-cf">'
				. '<div class="lv-cf-row">' . $field( 'Full name', '[text* your-name autocomplete:name placeholder "Your name"]' ) . $field( 'Email', '[email* your-email autocomplete:email placeholder "name@email.com"]' ) . '</div>'
				. '<div class="lv-cf-row">' . $field( 'Phone', '[tel* your-phone autocomplete:tel placeholder "+971"]' ) . $field( 'Position', '[text your-position placeholder "The role you are interested in"]' ) . '</div>'
				. $field( 'Your CV (PDF or DOCX, max 5 MB)', '[file* your-cv limit:5mb filetypes:pdf|doc|docx class:lv-cf-file]' )
				. $field( 'Message', '[textarea your-message placeholder "A short message about yourself"]' )
				. $actions( 'Send Application' )
				. '</div>',
			'mail'  => array(
				'subject'            => 'Job application: [your-position] – [your-name]',
				'sender'             => $sender,
				'recipient'          => $to,
				'body'               => "Name: [your-name]\nEmail: [your-email]\nPhone: [your-phone]\nPosition: [your-position]\n\nMessage:\n[your-message]\n\nCV attached.\n--\nSent from the careers form on [_site_url]",
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '[your-cv]',
				'use_html'           => 0,
				'exclude_blank'      => 0,
			),
		),
	);
}

/** Create any Levanto form that does not exist yet (runs in wp-admin only). */
function levanto_fx_ensure_forms() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$ids     = (array) get_option( LEVANTO_FX_FORMS_OPTION, array() );
	$changed = false;
	foreach ( levanto_fx_form_definitions() as $key => $def ) {
		if ( ! empty( $ids[ $key ] ) && WPCF7_ContactForm::get_instance( (int) $ids[ $key ] ) ) {
			continue; // already created; never overwrite edits made in CF7
		}
		$form = WPCF7_ContactForm::get_template( array( 'title' => $def['title'] ) );
		$form->set_properties(
			array(
				'form' => $def['form'],
				'mail' => array_merge( $form->prop( 'mail' ), $def['mail'] ),
			)
		);
		$id = $form->save();
		if ( $id ) {
			$ids[ $key ] = (int) $id;
			$changed     = true;
		}
	}
	if ( $changed ) {
		update_option( LEVANTO_FX_FORMS_OPTION, $ids, false );
	}
}
add_action( 'admin_init', 'levanto_fx_ensure_forms' );

/** Render a Levanto form by key. */
function levanto_fx_render_form( $key ) {
	$key = sanitize_key( $key );
	if ( ! function_exists( 'wpcf7_contact_form' ) ) {
		return current_user_can( 'manage_options' ) ? '<p class="lv-cf-missing">Contact Form 7 is not active.</p>' : '';
	}
	$ids = (array) get_option( LEVANTO_FX_FORMS_OPTION, array() );
	if ( empty( $ids[ $key ] ) ) {
		return current_user_can( 'manage_options' ) ? '<p class="lv-cf-missing">Form “' . esc_html( $key ) . '” is not set up yet — open any wp-admin page once to create it.</p>' : '';
	}
	return '<div class="lv-form lv-form-' . esc_attr( $key ) . '">' . do_shortcode( '[contact-form-7 id="' . (int) $ids[ $key ] . '"]' ) . '</div>';
}

// [levanto_form contact] / [levanto_form name="careers"] anywhere in WordPress.
add_shortcode(
	'levanto_form',
	function ( $atts ) {
		$atts = (array) $atts;
		$key  = isset( $atts['name'] ) ? $atts['name'] : ( isset( $atts[0] ) ? $atts[0] : '' );
		return levanto_fx_render_form( $key );
	}
);

// Elementor pages: swap the whole token paragraph for the form (a form cannot live inside <p>).
add_filter(
	'elementor/frontend/the_content',
	function ( $html ) {
		if ( false === strpos( $html, '[levanto_form' ) ) {
			return $html;
		}
		return preg_replace_callback(
			'#<p\b[^>]*>\s*\[levanto_form\s+(?:name=(?:&quot;|&\#8221;|")?)?([a-z0-9_-]+)(?:&quot;|&\#8221;|")?\s*\]\s*</p>#i',
			function ( $m ) {
				return levanto_fx_render_form( $m[1] );
			},
			$html
		);
	}
);

// Our form markup is already structured; stop CF7 from adding <p>/<br> around it.
add_filter(
	'wpcf7_autop_or_not',
	function ( $autop ) {
		$form = class_exists( 'WPCF7_ContactForm' ) ? WPCF7_ContactForm::get_current() : null;
		if ( $form && in_array( (int) $form->id(), array_map( 'intval', (array) get_option( LEVANTO_FX_FORMS_OPTION, array() ) ), true ) ) {
			return false;
		}
		return $autop;
	}
);
