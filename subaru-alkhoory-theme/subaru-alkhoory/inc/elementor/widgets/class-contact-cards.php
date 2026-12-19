<?php
/**
 * Subaru Contact Cards widget — the location cards and "General enquiries" strip on the Contact page,
 * edited with plain fields in the Elementor panel (no code).
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Contact cards.
 */
class Subaru_Contact_Cards_Widget extends Subaru_Widget_Base {

	/**
	 * Name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'subaru-contact-cards';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title(): string {
		return __( 'Subaru Contact Cards', 'subaru-alkhoory' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-info-box';
	}

	/**
	 * Keywords.
	 *
	 * @return array
	 */
	public function get_keywords(): array {
		return array( 'subaru', 'contact', 'showroom', 'hours', 'phone', 'location' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls(): void {
		$defs = subaru_contact_card_defaults();

		$this->start_controls_section( 'cards_section', array( 'label' => __( 'Location cards', 'subaru-alkhoory' ) ) );
		$rep = new Repeater();
		$rep->add_control(
			'icon',
			array(
				'label'   => __( 'Icon', 'subaru-alkhoory' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'building',
				'options' => array(
					'building' => __( 'Showroom', 'subaru-alkhoory' ),
					'tools'    => __( 'Service (spanner)', 'subaru-alkhoory' ),
					'box'      => __( 'Parts (box)', 'subaru-alkhoory' ),
					'pin'      => __( 'Location pin', 'subaru-alkhoory' ),
				),
			)
		);
		$rep->add_control( 'eyebrow', array( 'label' => __( 'Small label', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT ) );
		$rep->add_control( 'title', array( 'label' => __( 'Title', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$rep->add_control( 'hours_title', array( 'label' => __( 'Hours heading', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'default' => 'Opening hours', 'separator' => 'before' ) );
		$rep->add_control(
			'hours',
			array(
				'label'       => __( 'Opening hours', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'One row per line: Days | Time — e.g. Mon – Sat | 8:00 AM – 6:00 PM', 'subaru-alkhoory' ),
			)
		);
		foreach ( array( 'g1' => __( 'Contact 1', 'subaru-alkhoory' ), 'g2' => __( 'Contact 2', 'subaru-alkhoory' ) ) as $g => $label ) {
			$rep->add_control( $g . '_label', array( 'label' => $label . ' – ' . __( 'heading (optional)', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'separator' => 'before' ) );
			$rep->add_control( $g . '_phone', array( 'label' => $label . ' – ' . __( 'phone', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT ) );
			$rep->add_control( $g . '_email', array( 'label' => $label . ' – ' . __( 'email', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT ) );
		}
		$rep->add_control(
			'map',
			array(
				'label'       => __( 'Get Directions link', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'separator'   => 'before',
				'description' => __( 'A Google Maps link. Leave empty to hide the button.', 'subaru-alkhoory' ),
			)
		);
		$this->add_control(
			'cards',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => $defs['cards'],
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'band_section', array( 'label' => __( 'General enquiries strip', 'subaru-alkhoory' ) ) );
		$this->add_control( 'band_eyebrow', array( 'label' => __( 'Small label', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'default' => $defs['band']['eyebrow'] ) );
		$this->add_control( 'band_title', array( 'label' => __( 'Title', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'default' => $defs['band']['title'], 'description' => __( 'Clear the title to hide the strip.', 'subaru-alkhoory' ) ) );
		$this->add_control( 'band_text', array( 'label' => __( 'Text', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => $defs['band']['text'] ) );
		$this->add_control( 'band_email', array( 'label' => __( 'Email', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'default' => $defs['band']['email'] ) );
		$this->add_control( 'band_phones', array( 'label' => __( 'Phone numbers', 'subaru-alkhoory' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => $defs['band']['phones'], 'description' => __( 'Separate several numbers with commas.', 'subaru-alkhoory' ) ) );
		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render(): void {
		$s = $this->get_settings_for_display();
		echo subaru_contact_cards_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			isset( $s['cards'] ) && is_array( $s['cards'] ) ? $s['cards'] : array(),
			array(
				'eyebrow' => isset( $s['band_eyebrow'] ) ? $s['band_eyebrow'] : '',
				'title'   => isset( $s['band_title'] ) ? $s['band_title'] : '',
				'text'    => isset( $s['band_text'] ) ? $s['band_text'] : '',
				'email'   => isset( $s['band_email'] ) ? $s['band_email'] : '',
				'phones'  => isset( $s['band_phones'] ) ? $s['band_phones'] : '',
			)
		);
	}
}
