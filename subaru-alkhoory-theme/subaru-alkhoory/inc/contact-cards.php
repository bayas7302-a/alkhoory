<?php
/**
 * Contact page location cards, editable in Subaru Settings → "Contact page cards".
 *
 * Shortcode: [subaru_contact_cards]. The Contact Us page originally held the same design as
 * hand-written HTML in an Elementor Shortcode widget; that widget's output is swapped for the
 * editable version automatically (see subaru_contact_cards_swap_legacy), so no page edit is needed.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default card content (what the page showed when the cards were made editable).
 *
 * Hours: one line per row, "Days | Time".
 *
 * @return array
 */
function subaru_contact_card_defaults() {
	return array(
		'cc1_eyebrow'     => 'Sales',
		'cc1_title'       => 'Dubai Showroom',
		'cc1_hours_title' => 'Opening hours',
		'cc1_hours'       => 'Every day | 9:30 AM – 8:00 PM',
		'cc1_g1_label'    => '',
		'cc1_g1_phone'    => '+971 4 314 6218',
		'cc1_g1_email'    => 'info@subaru-uae.com',
		'cc1_g2_label'    => '',
		'cc1_g2_phone'    => '',
		'cc1_g2_email'    => '',
		'cc1_map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Automobiles%20Subaru%20Showroom%20Dubai',

		'cc2_eyebrow'     => 'Service & Parts',
		'cc2_title'       => 'Service & Parts Centre – Dubai',
		'cc2_hours_title' => 'Opening hours',
		'cc2_hours'       => "Mon – Sat | 8:00 AM – 6:00 PM\nSunday | 9:00 AM – 6:00 PM",
		'cc2_g1_label'    => 'Service',
		'cc2_g1_phone'    => '+971 4 314 6228',
		'cc2_g1_email'    => 'servicedxb@alkhoory.com',
		'cc2_g2_label'    => 'Parts',
		'cc2_g2_phone'    => '+971 4 314 6235',
		'cc2_g2_email'    => 'parts@alkhoory.com',
		'cc2_map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Subaru%20Service%20Centre%20Al%20Quoz%20Dubai',

		'cc3_eyebrow'     => 'Parts',
		'cc3_title'       => 'Parts Centre – Sharjah',
		'cc3_hours_title' => 'Opening hours · Mon – Sat',
		'cc3_hours'       => "Morning | 8:00 AM – 1:00 PM\nAfternoon | 2:00 PM – 6:00 PM",
		'cc3_g1_label'    => '',
		'cc3_g1_phone'    => '+971 6 539 1014',
		'cc3_g1_email'    => 'parts-shj@alkhoory.com',
		'cc3_g2_label'    => '',
		'cc3_g2_phone'    => '',
		'cc3_g2_email'    => '',
		'cc3_map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Automobiles%20Parts%20Centre%20Sharjah',

		'cc_band_eyebrow' => 'Get in touch',
		'cc_band_title'   => 'General enquiries',
		'cc_band_text'    => "Questions about a model, offers or ownership? We're happy to help.",
		'cc_band_email'   => 'info@subaru-uae.com',
		'cc_band_phones'  => '+971 4 314 6223, +971 4 314 6224',
	);
}

/**
 * Read one card field. Unlike subaru_setting(), a field saved empty stays empty
 * (so an unused contact group can be removed); never-saved fields use the defaults.
 *
 * @param string $key Field key.
 * @return string
 */
function subaru_cc( $key ) {
	static $opts = null;
	if ( null === $opts ) {
		$opts = (array) get_option( SUBARU_OPTION, array() );
	}
	if ( array_key_exists( $key, $opts ) ) {
		return (string) $opts[ $key ];
	}
	$defs = subaru_contact_card_defaults();
	return isset( $defs[ $key ] ) ? $defs[ $key ] : '';
}

/**
 * Sanitise the card fields (called from subaru_settings_sanitize()).
 *
 * @param array $input Raw input.
 * @return array
 */
function subaru_contact_cards_sanitize( $input ) {
	$out = array();
	foreach ( array_keys( subaru_contact_card_defaults() ) as $key ) {
		$raw = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
		if ( preg_match( '/_email$/', $key ) ) {
			$out[ $key ] = sanitize_email( $raw );
		} elseif ( preg_match( '/_map$/', $key ) ) {
			$out[ $key ] = esc_url_raw( trim( $raw ) );
		} elseif ( preg_match( '/_(hours|band_text)$/', $key ) ) {
			$out[ $key ] = sanitize_textarea_field( $raw );
		} else {
			$out[ $key ] = sanitize_text_field( $raw );
		}
	}
	return $out;
}

/**
 * Inline SVG icons used by the cards.
 *
 * @param string $name Icon name.
 * @return string
 */
function subaru_cc_icon( $name ) {
	$paths = array(
		'building' => '<path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6"/>',
		'tools'    => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3 17.8V21h3.2l6.3-6.3a4 4 0 0 0 5.2-5.4l-2.6 2.6-2.5-.6-.6-2.5z"/>',
		'box'      => '<path d="m21 8-9-5-9 5v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * tel: link target for a phone number as typed (keeps a leading + and the digits).
 *
 * @param string $phone Phone as displayed.
 * @return string
 */
function subaru_cc_tel( $phone ) {
	$digits = preg_replace( '/[^0-9]/', '', $phone );
	return 'tel:' . ( 0 === strpos( trim( $phone ), '+' ) ? '+' : '' ) . $digits;
}

/**
 * Phone and email links for one contact group.
 *
 * @param string $phone Phone.
 * @param string $email Email.
 * @return string
 */
function subaru_cc_links( $phone, $email ) {
	$html = '';
	if ( '' !== $phone ) {
		$html .= '<a class="sa-cx__link" href="' . esc_attr( subaru_cc_tel( $phone ) ) . '">' . subaru_cc_icon( 'phone' ) . esc_html( $phone ) . '</a>';
	}
	if ( '' !== $email ) {
		$html .= '<a class="sa-cx__link" href="' . esc_attr( 'mailto:' . $email ) . '">' . subaru_cc_icon( 'mail' ) . esc_html( $email ) . '</a>';
	}
	return $html;
}

/**
 * Render the cards and the "General enquiries" band.
 *
 * @return string
 */
function subaru_contact_cards_html() {
	$icons = array( 1 => 'building', 2 => 'tools', 3 => 'box' );
	$cards = '';
	$count = 0;
	foreach ( $icons as $n => $icon ) {
		$p     = 'cc' . $n . '_';
		$title = subaru_cc( $p . 'title' );
		if ( '' === $title ) {
			continue; // Clearing a card's title hides the card.
		}
		$card  = '<article class="sa-cx__card"><div class="sa-cx__head"><span class="sa-cx__ico">' . subaru_cc_icon( $icon ) . '</span><div>';
		$eye   = subaru_cc( $p . 'eyebrow' );
		$card .= '' !== $eye ? '<span class="sa-cx__eyebrow">' . esc_html( $eye ) . '</span>' : '';
		$card .= '<h3 class="sa-cx__title">' . esc_html( $title ) . '</h3></div></div>';

		$rows = '';
		foreach ( preg_split( '/\r\n|\r|\n/', subaru_cc( $p . 'hours' ) ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$rows .= '<div class="sa-cx__row"><span>' . esc_html( $parts[0] ) . '</span><span>' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) . '</span></div>';
		}
		if ( $rows ) {
			$card .= '<div class="sa-cx__hours"><div class="sa-cx__hours-label">' . subaru_cc_icon( 'clock' ) . esc_html( subaru_cc( $p . 'hours_title' ) ) . '</div>' . $rows . '</div>';
		}

		foreach ( array( 'g1', 'g2' ) as $g ) {
			$label = subaru_cc( $p . $g . '_label' );
			$links = subaru_cc_links( subaru_cc( $p . $g . '_phone' ), subaru_cc( $p . $g . '_email' ) );
			if ( '' === $links ) {
				continue;
			}
			$card .= '' !== $label ? '<div class="sa-cx__group"><div class="sa-cx__glabel">' . esc_html( $label ) . '</div>' . $links . '</div>' : $links;
		}

		$map = subaru_cc( $p . 'map' );
		if ( '' !== $map ) {
			$card .= '<div class="sa-cx__dir"><a href="' . esc_url( $map ) . '" target="_blank" rel="noopener">' . esc_html__( 'Get Directions', 'subaru-alkhoory' ) . ' ' . subaru_cc_icon( 'arrow' ) . '</a></div>';
		}
		$cards .= $card . '</article>';
		++$count;
	}

	$band   = '';
	$pills  = '';
	$bemail = subaru_cc( 'cc_band_email' );
	if ( '' !== $bemail ) {
		$pills .= '<a class="sa-cx__pill" href="' . esc_attr( 'mailto:' . $bemail ) . '">' . subaru_cc_icon( 'mail' ) . esc_html( $bemail ) . '</a>';
	}
	foreach ( array_filter( array_map( 'trim', explode( ',', subaru_cc( 'cc_band_phones' ) ) ) ) as $phone ) {
		$pills .= '<a class="sa-cx__pill" href="' . esc_attr( subaru_cc_tel( $phone ) ) . '">' . subaru_cc_icon( 'phone' ) . esc_html( $phone ) . '</a>';
	}
	$btitle = subaru_cc( 'cc_band_title' );
	if ( '' !== $btitle ) {
		$beye  = subaru_cc( 'cc_band_eyebrow' );
		$btext = subaru_cc( 'cc_band_text' );
		$band  = '<div class="sa-cx__band"><div>' . ( '' !== $beye ? '<span class="sa-cx__eyebrow">' . esc_html( $beye ) . '</span>' : '' ) . '<h3 class="sa-cx__title">' . esc_html( $btitle ) . '</h3>' . ( '' !== $btext ? '<p>' . esc_html( $btext ) . '</p>' : '' ) . '</div><div class="sa-cx__pills">' . $pills . '</div></div>';
	}

	return '<div class="sa-cx">' . ( $cards ? '<div class="sa-cx__grid sa-cx__grid--' . $count . '">' . $cards . '</div>' : '' ) . $band . '</div>';
}
add_shortcode( 'subaru_contact_cards', 'subaru_contact_cards_html' );

/**
 * The Contact Us page still holds the original hand-written HTML version of these cards in an
 * Elementor Shortcode widget. Replace that widget's output with the editable version, so the
 * settings take effect without editing the page. (Replacing the widget's content with
 * [subaru_contact_cards] in Elementor gives the same result and makes this swap unnecessary.)
 *
 * @param string                 $content Widget HTML.
 * @param \Elementor\Widget_Base $widget  Widget.
 * @return string
 */
function subaru_contact_cards_swap_legacy( $content, $widget ) {
	if ( is_object( $widget ) && method_exists( $widget, 'get_name' ) && 'shortcode' === $widget->get_name() && false !== strpos( $content, 'class="sa-cx"' ) && false !== strpos( $content, '<style>' ) ) {
		return subaru_contact_cards_html();
	}
	return $content;
}
add_filter( 'elementor/widget/render_content', 'subaru_contact_cards_swap_legacy', 10, 2 );

/**
 * Settings page section ("Contact page cards").
 */
function subaru_contact_cards_settings_section() {
	$help_hours = __( 'One row per line: <code>Days | Time</code>, e.g. <code>Mon – Sat | 8:00 AM – 6:00 PM</code>.', 'subaru-alkhoory' );
	$help_group = __( 'Optional small heading above this phone/email pair (e.g. Service). Leave the phone and email empty to remove the pair.', 'subaru-alkhoory' );
	echo '<h2>' . esc_html__( 'Contact page cards', 'subaru-alkhoory' ) . '</h2>';
	echo '<p>' . esc_html__( 'The three location cards and the "General enquiries" strip on the Contact Us page. Clear a card\'s title to hide that card.', 'subaru-alkhoory' ) . '</p>';
	for ( $n = 1; $n <= 3; $n++ ) {
		$p = 'cc' . $n . '_';
		/* translators: %d: card number */
		echo '<h3>' . esc_html( sprintf( __( 'Card %d', 'subaru-alkhoory' ), $n ) ) . '</h3><table class="form-table" role="presentation">';
		subaru_cc_field( $p . 'eyebrow', __( 'Small label', 'subaru-alkhoory' ) );
		subaru_cc_field( $p . 'title', __( 'Title', 'subaru-alkhoory' ) );
		subaru_cc_field( $p . 'hours_title', __( 'Hours heading', 'subaru-alkhoory' ) );
		subaru_cc_field( $p . 'hours', __( 'Opening hours', 'subaru-alkhoory' ), $help_hours, 'textarea' );
		subaru_cc_field( $p . 'g1_label', __( 'Contact 1 heading', 'subaru-alkhoory' ), $help_group );
		subaru_cc_field( $p . 'g1_phone', __( 'Contact 1 phone', 'subaru-alkhoory' ) );
		subaru_cc_field( $p . 'g1_email', __( 'Contact 1 email', 'subaru-alkhoory' ), '', 'email' );
		subaru_cc_field( $p . 'g2_label', __( 'Contact 2 heading', 'subaru-alkhoory' ), $help_group );
		subaru_cc_field( $p . 'g2_phone', __( 'Contact 2 phone', 'subaru-alkhoory' ) );
		subaru_cc_field( $p . 'g2_email', __( 'Contact 2 email', 'subaru-alkhoory' ), '', 'email' );
		subaru_cc_field( $p . 'map', __( 'Get Directions link', 'subaru-alkhoory' ), __( 'A Google Maps link. Leave empty to hide the button.', 'subaru-alkhoory' ), 'url' );
		echo '</table>';
	}
	echo '<h3>' . esc_html__( 'General enquiries strip', 'subaru-alkhoory' ) . '</h3><table class="form-table" role="presentation">';
	subaru_cc_field( 'cc_band_eyebrow', __( 'Small label', 'subaru-alkhoory' ) );
	subaru_cc_field( 'cc_band_title', __( 'Title', 'subaru-alkhoory' ), __( 'Clear the title to hide the strip.', 'subaru-alkhoory' ) );
	subaru_cc_field( 'cc_band_text', __( 'Text', 'subaru-alkhoory' ), '', 'textarea' );
	subaru_cc_field( 'cc_band_email', __( 'Email', 'subaru-alkhoory' ), '', 'email' );
	subaru_cc_field( 'cc_band_phones', __( 'Phone numbers', 'subaru-alkhoory' ), __( 'Separate several numbers with commas.', 'subaru-alkhoory' ) );
	echo '</table>';
}

/**
 * One settings row, showing the saved value (empty stays empty) or the default.
 *
 * @param string $key   Field key.
 * @param string $label Label.
 * @param string $help  Help HTML.
 * @param string $type  text|email|url|textarea.
 */
function subaru_cc_field( $key, $label, $help = '', $type = 'text' ) {
	$name = SUBARU_OPTION . '[' . $key . ']';
	$id   = 'sa-' . $key;
	$val  = subaru_cc( $key );
	echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="3" class="large-text">' . esc_textarea( $val ) . '</textarea>';
	} else {
		echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="regular-text">';
	}
	if ( $help ) {
		echo '<p class="description">' . wp_kses_post( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * After a theme update, clear Elementor's generated files and element cache once,
 * so changed theme output (like these cards) shows straight away.
 */
function subaru_flush_elementor_on_update() {
	if ( get_option( 'subaru_theme_version_seen' ) === SUBARU_VERSION ) {
		return;
	}
	update_option( 'subaru_theme_version_seen', SUBARU_VERSION, false );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
add_action( 'wp_loaded', 'subaru_flush_elementor_on_update' );
