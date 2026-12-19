<?php
/**
 * Contact page location cards: rendered by the "Subaru Contact Cards" Elementor widget
 * (inc/elementor/widgets/class-contact-cards.php), so they are edited in Elementor like any other section.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default content (what the Contact page showed when the cards became an Elementor widget).
 * Hours: one row per line, "Days | Time".
 *
 * @return array{cards: array, band: array}
 */
function subaru_contact_card_defaults() {
	return array(
		'cards' => array(
			array(
				'icon'        => 'building',
				'eyebrow'     => 'Sales',
				'title'       => 'Dubai Showroom',
				'hours_title' => 'Opening hours',
				'hours'       => 'Every day | 9:30 AM – 8:00 PM',
				'g1_label'    => '',
				'g1_phone'    => '+971 4 314 6218',
				'g1_email'    => 'info@subaru-uae.com',
				'g2_label'    => '',
				'g2_phone'    => '',
				'g2_email'    => '',
				'map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Automobiles%20Subaru%20Showroom%20Dubai',
			),
			array(
				'icon'        => 'tools',
				'eyebrow'     => 'Service & Parts',
				'title'       => 'Service & Parts Centre – Dubai',
				'hours_title' => 'Opening hours',
				'hours'       => "Mon – Sat | 8:00 AM – 6:00 PM\nSunday | 9:00 AM – 6:00 PM",
				'g1_label'    => 'Service',
				'g1_phone'    => '+971 4 314 6228',
				'g1_email'    => 'servicedxb@alkhoory.com',
				'g2_label'    => 'Parts',
				'g2_phone'    => '+971 4 314 6235',
				'g2_email'    => 'parts@alkhoory.com',
				'map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Subaru%20Service%20Centre%20Al%20Quoz%20Dubai',
			),
			array(
				'icon'        => 'box',
				'eyebrow'     => 'Parts',
				'title'       => 'Parts Centre – Sharjah',
				'hours_title' => 'Opening hours · Mon – Sat',
				'hours'       => "Morning | 8:00 AM – 1:00 PM\nAfternoon | 2:00 PM – 6:00 PM",
				'g1_label'    => '',
				'g1_phone'    => '+971 6 539 1014',
				'g1_email'    => 'parts-shj@alkhoory.com',
				'g2_label'    => '',
				'g2_phone'    => '',
				'g2_email'    => '',
				'map'         => 'https://www.google.com/maps/search/?api=1&query=Al%20Khoory%20Automobiles%20Parts%20Centre%20Sharjah',
			),
		),
		'band'  => array(
			'eyebrow' => 'Get in touch',
			'title'   => 'General enquiries',
			'text'    => "Questions about a model, offers or ownership? We're happy to help.",
			'email'   => 'info@subaru-uae.com',
			'phones'  => '+971 4 314 6223, +971 4 314 6224',
		),
	);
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
		'pin'      => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
	);
	$path = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['pin'];
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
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
 * Phone and email links for one contact pair.
 *
 * @param string $phone Phone.
 * @param string $email Email.
 * @return string
 */
function subaru_cc_links( $phone, $email ) {
	$html  = '';
	$phone = trim( (string) $phone );
	$email = trim( (string) $email );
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
 * @param array|null $cards Cards (keys as in subaru_contact_card_defaults()); null = defaults.
 * @param array|null $band  Band; null = defaults.
 * @return string
 */
function subaru_contact_cards_html( $cards = null, $band = null ) {
	$defs  = subaru_contact_card_defaults();
	$cards = is_array( $cards ) ? $cards : $defs['cards'];
	$band  = is_array( $band ) ? $band : $defs['band'];
	$get   = static function ( $arr, $k ) {
		return isset( $arr[ $k ] ) ? trim( (string) $arr[ $k ] ) : '';
	};

	$out   = '';
	$count = 0;
	foreach ( $cards as $c ) {
		$title = $get( $c, 'title' );
		if ( '' === $title ) {
			continue;
		}
		$card  = '<article class="sa-cx__card"><div class="sa-cx__head"><span class="sa-cx__ico">' . subaru_cc_icon( $get( $c, 'icon' ) ) . '</span><div>';
		$eye   = $get( $c, 'eyebrow' );
		$card .= '' !== $eye ? '<span class="sa-cx__eyebrow">' . esc_html( $eye ) . '</span>' : '';
		$card .= '<h3 class="sa-cx__title">' . esc_html( $title ) . '</h3></div></div>';

		$rows = '';
		foreach ( preg_split( '/\r\n|\r|\n/', $get( $c, 'hours' ) ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$rows .= '<div class="sa-cx__row"><span>' . esc_html( $parts[0] ) . '</span><span>' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) . '</span></div>';
		}
		if ( $rows ) {
			$card .= '<div class="sa-cx__hours"><div class="sa-cx__hours-label">' . subaru_cc_icon( 'clock' ) . esc_html( $get( $c, 'hours_title' ) ) . '</div>' . $rows . '</div>';
		}
		foreach ( array( 'g1', 'g2' ) as $g ) {
			$links = subaru_cc_links( $get( $c, $g . '_phone' ), $get( $c, $g . '_email' ) );
			if ( '' === $links ) {
				continue;
			}
			$label = $get( $c, $g . '_label' );
			$card .= '' !== $label ? '<div class="sa-cx__group"><div class="sa-cx__glabel">' . esc_html( $label ) . '</div>' . $links . '</div>' : $links;
		}
		$map = $get( $c, 'map' );
		if ( '' !== $map ) {
			$card .= '<div class="sa-cx__dir"><a href="' . esc_url( $map ) . '" target="_blank" rel="noopener">' . esc_html__( 'Get Directions', 'subaru-alkhoory' ) . ' ' . subaru_cc_icon( 'arrow' ) . '</a></div>';
		}
		$out .= $card . '</article>';
		++$count;
	}

	$band_html = '';
	$btitle    = $get( $band, 'title' );
	if ( '' !== $btitle ) {
		$pills  = '';
		$bemail = $get( $band, 'email' );
		if ( '' !== $bemail ) {
			$pills .= '<a class="sa-cx__pill" href="' . esc_attr( 'mailto:' . $bemail ) . '">' . subaru_cc_icon( 'mail' ) . esc_html( $bemail ) . '</a>';
		}
		foreach ( array_filter( array_map( 'trim', explode( ',', $get( $band, 'phones' ) ) ) ) as $phone ) {
			$pills .= '<a class="sa-cx__pill" href="' . esc_attr( subaru_cc_tel( $phone ) ) . '">' . subaru_cc_icon( 'phone' ) . esc_html( $phone ) . '</a>';
		}
		$beye      = $get( $band, 'eyebrow' );
		$btext     = $get( $band, 'text' );
		$band_html = '<div class="sa-cx__band"><div>' . ( '' !== $beye ? '<span class="sa-cx__eyebrow">' . esc_html( $beye ) . '</span>' : '' ) . '<h3 class="sa-cx__title">' . esc_html( $btitle ) . '</h3>' . ( '' !== $btext ? '<p>' . esc_html( $btext ) . '</p>' : '' ) . '</div><div class="sa-cx__pills">' . $pills . '</div></div>';
	}

	return '<div class="sa-cx">' . ( $out ? '<div class="sa-cx__grid sa-cx__grid--' . $count . '">' . $out . '</div>' : '' ) . $band_html . '</div>';
}

/**
 * [subaru_contact_cards] — the default cards (the Contact page uses the Elementor widget instead).
 *
 * @return string
 */
function subaru_contact_cards_shortcode() {
	return subaru_contact_cards_html();
}
add_shortcode( 'subaru_contact_cards', 'subaru_contact_cards_shortcode' );

/**
 * The Contact Us page still holds the original hand-written HTML version of these cards in an
 * Elementor Shortcode widget until it is replaced by the "Subaru Contact Cards" widget. Until then,
 * render the same cards from the theme so the page never shows raw code.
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
