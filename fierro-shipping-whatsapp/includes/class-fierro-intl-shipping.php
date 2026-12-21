<?php
/**
 * Shipping option for customers outside the UAE: no charge at checkout, the fee is confirmed on WhatsApp.
 */

defined( 'ABSPATH' ) || exit;

class Fierro_Intl_Quote_Shipping extends WC_Shipping_Method {

	public function __construct( $instance_id = 0 ) {
		$this->id                 = Fierro_Shipping_WhatsApp::INTL_METHOD;
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = 'International – fee confirmed on WhatsApp';
		$this->method_description = 'For countries outside the UAE. No charge at checkout; the customer sends the order on WhatsApp and you add the shipping fee on the order.';
		$this->supports           = array( 'shipping-zones', 'instance-settings', 'instance-settings-modal' );

		$this->instance_form_fields = array(
			'title' => array(
				'title'   => 'Title',
				'type'    => 'text',
				'default' => 'Shipping fee confirmed on WhatsApp',
			),
		);
		$this->init_settings();
		$this->title = $this->get_option( 'title', 'Shipping fee confirmed on WhatsApp' );

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function is_available( $package ) {
		$country = isset( $package['destination']['country'] ) ? $package['destination']['country'] : '';
		$ok      = $country && 'AE' !== $country;
		return apply_filters( 'woocommerce_shipping_' . $this->id . '_is_available', $ok, $package, $this );
	}

	public function calculate_shipping( $package = array() ) {
		$this->add_rate( array(
			'id'      => $this->get_rate_id(),
			'label'   => $this->title,
			'cost'    => 0,
			'package' => $package,
		) );
	}
}
