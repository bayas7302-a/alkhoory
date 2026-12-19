<?php
/**
 * Subaru Location Map widget — the map with one button per location, edited in the Elementor panel.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Location map.
 */
class Subaru_Location_Map_Widget extends Subaru_Widget_Base {

	/**
	 * Name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'subaru-location-map';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title(): string {
		return __( 'Subaru Location Map', 'subaru-alkhoory' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-google-maps';
	}

	/**
	 * Keywords.
	 *
	 * @return array
	 */
	public function get_keywords(): array {
		return array( 'subaru', 'map', 'location', 'directions', 'showroom' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'locations_section', array( 'label' => __( 'Locations', 'subaru-alkhoory' ) ) );
		$rep = new Repeater();
		$rep->add_control(
			'name',
			array(
				'label'       => __( 'Button name', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$rep->add_control(
			'query',
			array(
				'label'       => __( 'Map search', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => __( 'What to search on Google Maps to place the pin: the business name with the area, or the full address. Tip: search it on google.com/maps first and use the words that find the right place.', 'subaru-alkhoory' ),
			)
		);
		$rep->add_control(
			'dir',
			array(
				'label'       => __( 'Directions link (optional)', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => __( 'A Google Maps link for the "Get Directions" button (Share → Copy link). Leave empty to use the map search.', 'subaru-alkhoory' ),
			)
		);
		$defaults = array();
		foreach ( subaru_map_locations() as $l ) {
			$defaults[] = array(
				'name'  => $l['name'],
				'query' => $l['query'],
				'dir'   => '',
			);
		}
		$this->add_control(
			'locations',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => $defaults,
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render(): void {
		$s = $this->get_settings_for_display();
		echo subaru_location_map_html( isset( $s['locations'] ) && is_array( $s['locations'] ) ? $s['locations'] : array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	}
}
