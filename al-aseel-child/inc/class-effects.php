<?php
/**
 * Animations and effects for every Elementor widget and container.
 *
 * - Adds "Al Aseel" entrance animations to Advanced → Motion Effects → Entrance Animation.
 * - Adds "Al Aseel" hover animations to buttons, images and icons.
 * - Adds an "Al Aseel Effects" panel to the Advanced tab: hover effect, stagger children,
 *   scroll parallax, floating loop and number count-up.
 *
 * Everything respects the visitor's "reduce motion" setting.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Element_Base;

/**
 * Effects.
 */
final class AA_Effects {

	/**
	 * Instance.
	 *
	 * @var AA_Effects|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_filter( 'elementor/controls/animations/additional_animations', array( $this, 'entrance_animations' ) );
		add_filter( 'elementor/controls/hover_animations/additional_animations', array( $this, 'hover_animations' ) );

		add_action( 'elementor/element/common/_section_responsive/after_section_end', array( $this, 'add_controls' ), 10, 2 );
		add_action( 'elementor/element/container/_section_responsive/after_section_end', array( $this, 'add_controls' ), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'add_controls' ), 10, 2 );

		add_action( 'elementor/frontend/widget/before_render', array( $this, 'before_render' ) );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'before_render' ) );
		add_action( 'elementor/frontend/section/before_render', array( $this, 'before_render' ) );
	}

	/**
	 * Entrance animations (keyframes are in assets/css/theme.css).
	 *
	 * @param array $animations Extra animations.
	 */
	public function entrance_animations( $animations ) {
		$animations['Al Aseel'] = array(
			'aaFadeUp'      => __( 'Soft Fade Up', 'al-aseel' ),
			'aaFadeDown'    => __( 'Soft Fade Down', 'al-aseel' ),
			'aaFadeLeft'    => __( 'Soft Fade From Left', 'al-aseel' ),
			'aaFadeRight'   => __( 'Soft Fade From Right', 'al-aseel' ),
			'aaZoomSoft'    => __( 'Soft Zoom In', 'al-aseel' ),
			'aaBlurIn'      => __( 'Blur In', 'al-aseel' ),
			'aaRevealUp'    => __( 'Mask Reveal Up', 'al-aseel' ),
			'aaRevealRight' => __( 'Mask Reveal From Left', 'al-aseel' ),
			'aaFlipUp'      => __( 'Flip Up', 'al-aseel' ),
		);
		return $animations;
	}

	/**
	 * Hover animations (applied as .elementor-animation-{key}).
	 *
	 * @param array $animations Extra animations.
	 */
	public function hover_animations( $animations ) {
		$animations['aa-lift']  = __( 'Al Aseel: Lift', 'al-aseel' );
		$animations['aa-glow']  = __( 'Al Aseel: Orange Glow', 'al-aseel' );
		$animations['aa-shine'] = __( 'Al Aseel: Shine', 'al-aseel' );
		$animations['aa-pulse'] = __( 'Al Aseel: Soft Pulse', 'al-aseel' );
		return $animations;
	}

	/**
	 * "Al Aseel Effects" panel in the Advanced tab.
	 *
	 * @param Element_Base $element Element.
	 */
	public function add_controls( $element ) {
		$is_container = in_array( $element->get_name(), array( 'container', 'section' ), true );

		$element->start_controls_section(
			'aa_effects_section',
			array(
				'label' => __( 'Al Aseel Effects', 'al-aseel' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);

		$element->add_control(
			'aa_hover',
			array(
				'label'        => __( 'Hover effect', 'al-aseel' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					''       => __( 'None', 'al-aseel' ),
					'lift'   => __( 'Lift with shadow (cards)', 'al-aseel' ),
					'zoom'   => __( 'Zoom image inside', 'al-aseel' ),
					'shine'  => __( 'Light sweep', 'al-aseel' ),
					'border' => __( 'Orange border', 'al-aseel' ),
					'tilt'   => __( '3D tilt (follows cursor)', 'al-aseel' ),
				),
				'default'      => '',
				'prefix_class' => 'aa-hover-',
			)
		);

		if ( $is_container ) {
			$element->add_control(
				'aa_stagger',
				array(
					'label'        => __( 'Reveal children one by one', 'al-aseel' ),
					'description'  => __( 'Items inside this container fade up in sequence when it scrolls into view.', 'al-aseel' ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'prefix_class' => 'aa-stagger-',
					'separator'    => 'before',
				)
			);
			$element->add_control(
				'aa_stagger_step',
				array(
					'label'     => __( 'Delay between items (ms)', 'al-aseel' ),
					'type'      => Controls_Manager::NUMBER,
					'min'       => 0,
					'max'       => 1000,
					'step'      => 10,
					'default'   => 90,
					'condition' => array( 'aa_stagger' => 'yes' ),
					'selectors' => array( '{{WRAPPER}}' => '--aa-stagger-step: {{VALUE}}ms;' ),
				)
			);
		}

		$element->add_control(
			'aa_parallax',
			array(
				'label'        => __( 'Scroll parallax', 'al-aseel' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
				'render_type'  => 'template',
			)
		);
		$element->add_control(
			'aa_parallax_speed',
			array(
				'label'       => __( 'Parallax speed', 'al-aseel' ),
				'description' => __( 'Negative values move against the scroll.', 'al-aseel' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => -50, 'max' => 50, 'step' => 1 ) ),
				'default'     => array( 'size' => 12 ),
				'condition'   => array( 'aa_parallax' => 'yes' ),
				'render_type' => 'template',
			)
		);

		$element->add_control(
			'aa_float',
			array(
				'label'        => __( 'Gentle floating loop', 'al-aseel' ),
				'description'  => __( 'Good for badges and small images.', 'al-aseel' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'prefix_class' => 'aa-float-',
				'separator'    => 'before',
			)
		);

		if ( ! $is_container ) {
			$element->add_control(
				'aa_count',
				array(
					'label'        => __( 'Count up numbers', 'al-aseel' ),
					'description'  => __( 'Numbers in this text (e.g. “14+”, “2,500”) count up from 0 when they scroll into view.', 'al-aseel' ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'prefix_class' => 'aa-count-',
					'separator'    => 'before',
				)
			);
		}

		$element->end_controls_section();
	}

	/**
	 * Data attributes for effects that need numbers.
	 *
	 * @param Element_Base $element Element.
	 */
	public function before_render( $element ) {
		$settings = $element->get_settings_for_display();

		if ( ! empty( $settings['aa_parallax'] ) && 'yes' === $settings['aa_parallax'] ) {
			$speed = isset( $settings['aa_parallax_speed']['size'] ) ? (float) $settings['aa_parallax_speed']['size'] : 12;
			$element->add_render_attribute( '_wrapper', 'data-aa-parallax', (string) $speed );
		}
	}
}
