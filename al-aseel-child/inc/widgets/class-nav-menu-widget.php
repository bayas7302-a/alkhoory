<?php
/**
 * "Al Aseel Nav Menu" Elementor widget: responsive WordPress menu with dropdowns,
 * an active-item indicator and an off-canvas mobile panel.
 * Elementor Free has no menu widget, so the theme provides one.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Widget_Base;

/**
 * Nav menu widget.
 */
class AA_Nav_Menu_Widget extends Widget_Base {

	/** @inheritDoc */
	public function get_name() {
		return 'aa-nav-menu';
	}

	/** @inheritDoc */
	public function get_title() {
		return __( 'Al Aseel Nav Menu', 'al-aseel' );
	}

	/** @inheritDoc */
	public function get_icon() {
		return 'eicon-nav-menu';
	}

	/** @inheritDoc */
	public function get_categories() {
		return array( 'al-aseel', 'general' );
	}

	/** @inheritDoc */
	public function get_keywords() {
		return array( 'menu', 'nav', 'navigation', 'header', 'al aseel' );
	}

	/** @inheritDoc */
	public function get_style_depends() {
		return array( 'aa-theme' );
	}

	/** @inheritDoc */
	public function get_script_depends() {
		return array( 'aa-theme' );
	}

	/**
	 * Menus for the select control.
	 */
	private function menu_options() {
		$options = array( '' => __( '— Primary menu location —', 'al-aseel' ) );
		foreach ( wp_get_nav_menus() as $menu ) {
			$options[ $menu->term_id ] = $menu->name;
		}
		return $options;
	}

	/** @inheritDoc */
	protected function register_controls() {
		/* ---------- Content: Menu ---------- */
		$this->start_controls_section( 'section_menu', array( 'label' => __( 'Menu', 'al-aseel' ) ) );

		$this->add_control(
			'menu',
			array(
				'label'       => __( 'Menu', 'al-aseel' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $this->menu_options(),
				'default'     => '',
				'description' => sprintf(
					/* translators: %s: link to the Menus screen. */
					__( 'Edit menu items in <a href="%s" target="_blank">Appearance → Menus</a>.', 'al-aseel' ),
					admin_url( 'nav-menus.php' )
				),
			)
		);

		$this->add_control(
			'breakpoint',
			array(
				'label'   => __( 'Show the menu button from', 'al-aseel' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'tablet' => __( 'Tablet and below', 'al-aseel' ),
					'mobile' => __( 'Mobile only', 'al-aseel' ),
				),
				'default' => 'tablet',
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => __( 'Alignment', 'al-aseel' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => __( 'Start', 'al-aseel' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => __( 'Center', 'al-aseel' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => __( 'End', 'al-aseel' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array( '{{WRAPPER}} .aa-nav' => 'justify-content: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- Content: Mobile panel ---------- */
		$this->start_controls_section( 'section_panel', array( 'label' => __( 'Mobile panel', 'al-aseel' ) ) );

		$this->add_control(
			'panel_logo',
			array(
				'label'   => __( 'Logo', 'al-aseel' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => aa_asset( 'img/logo.png' ) ),
			)
		);
		$this->add_control(
			'cta_text',
			array(
				'label'   => __( 'Button text', 'al-aseel' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Book a Free Inspection', 'al-aseel' ),
			)
		);
		$this->add_control(
			'cta_link',
			array(
				'label'   => __( 'Button link', 'al-aseel' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => aa_contact( 'inspection_url' ) ),
			)
		);
		$this->add_control(
			'phone',
			array(
				'label'   => __( 'Phone text', 'al-aseel' ),
				'type'    => Controls_Manager::TEXT,
				'default' => aa_contact( 'mobile' ),
			)
		);
		$this->add_control(
			'phone_link',
			array(
				'label'   => __( 'Phone link', 'al-aseel' ),
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => 'tel:' . aa_contact( 'mobile_raw' ) ),
			)
		);

		$this->end_controls_section();

		/* ---------- Style: Menu items ---------- */
		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => __( 'Menu items', 'al-aseel' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_typography',
				'selector' => '{{WRAPPER}} .aa-menu > li > a',
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => __( 'Space between', 'al-aseel' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .aa-menu' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->start_controls_tabs( 'tabs_items' );

		$this->start_controls_tab( 'tab_item_normal', array( 'label' => __( 'Normal', 'al-aseel' ) ) );
		$this->add_control(
			'item_color',
			array(
				'label'     => __( 'Text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu > li > a' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_item_hover', array( 'label' => __( 'Hover', 'al-aseel' ) ) );
		$this->add_control(
			'item_color_hover',
			array(
				'label'     => __( 'Text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu > li > a:hover, {{WRAPPER}} .aa-menu > li:focus-within > a' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_item_active', array( 'label' => __( 'Active', 'al-aseel' ) ) );
		$this->add_control(
			'item_color_active',
			array(
				'label'     => __( 'Text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu > li.current-menu-item > a, {{WRAPPER}} .aa-menu > li.current-menu-ancestor > a' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'indicator_color',
			array(
				'label'     => __( 'Underline color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .aa-nav' => '--aa-nav-indicator: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- Style: Dropdown ---------- */
		$this->start_controls_section(
			'section_style_dropdown',
			array(
				'label' => __( 'Dropdown', 'al-aseel' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'dropdown_typography',
				'selector' => '{{WRAPPER}} .aa-menu .sub-menu a',
			)
		);
		$this->add_control(
			'dropdown_bg',
			array(
				'label'     => __( 'Background', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu .sub-menu' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'dropdown_color',
			array(
				'label'     => __( 'Text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu .sub-menu a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'dropdown_color_hover',
			array(
				'label'     => __( 'Hover text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu .sub-menu a:hover' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'dropdown_bg_hover',
			array(
				'label'     => __( 'Hover background', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-menu .sub-menu a:hover' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'dropdown_shadow',
				'selector' => '{{WRAPPER}} .aa-menu .sub-menu',
			)
		);

		$this->end_controls_section();

		/* ---------- Style: Menu button ---------- */
		$this->start_controls_section(
			'section_style_toggle',
			array(
				'label' => __( 'Menu button (mobile)', 'al-aseel' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'toggle_bg',
			array(
				'label'     => __( 'Background', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-nav__toggle' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'toggle_color',
			array(
				'label'     => __( 'Icon color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-nav__toggle' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'toggle_size',
			array(
				'label'      => __( 'Size', 'al-aseel' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 28, 'max' => 72 ) ),
				'selectors'  => array( '{{WRAPPER}} .aa-nav__toggle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'panel_bg',
			array(
				'label'     => __( 'Panel background', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .aa-offcanvas__panel' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'panel_color',
			array(
				'label'     => __( 'Panel text color', 'al-aseel' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .aa-offcanvas__panel' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	/** @inheritDoc */
	protected function render() {
		$s = $this->get_settings_for_display();

		echo aa_nav_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'menu'       => isset( $s['menu'] ) ? $s['menu'] : '',
				'breakpoint' => ( isset( $s['breakpoint'] ) && 'mobile' === $s['breakpoint'] ) ? 'mobile' : 'tablet',
				'logo'       => ! empty( $s['panel_logo']['url'] ) ? $s['panel_logo']['url'] : '',
				'cta_text'   => isset( $s['cta_text'] ) ? $s['cta_text'] : '',
				'cta_url'    => ! empty( $s['cta_link']['url'] ) ? $s['cta_link']['url'] : '#',
				'phone'      => isset( $s['phone'] ) ? $s['phone'] : '',
				'phone_url'  => ! empty( $s['phone_link']['url'] ) ? $s['phone_link']['url'] : '#',
			)
		);
	}
}
