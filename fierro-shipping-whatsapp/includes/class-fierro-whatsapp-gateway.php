<?php
/**
 * "Order via WhatsApp" for countries without a shipping rate (outside the UAE and GCC): saves the order as "Awaiting shipping fee"
 * and sends the customer to WhatsApp with the order details.
 */

defined( 'ABSPATH' ) || exit;

class Fierro_WhatsApp_Gateway extends WC_Payment_Gateway {

	public function __construct() {
		$this->id                 = Fierro_Shipping_WhatsApp::GATEWAY_ID;
		$this->method_title       = 'Order via WhatsApp (international)';
		$this->method_description = 'Shown only for countries without a shipping rate of their own (not UAE or the GCC zones). The order is saved as "Awaiting shipping fee" and the customer is sent to WhatsApp with the order details. Add the shipping fee on the order screen, then send the payment link.';
		$this->has_fields         = false;
		$this->supports           = array( 'products' );

		$this->init_form_fields();
		$this->init_settings();

		$this->title             = $this->get_option( 'title' );
		$this->description       = $this->get_option( 'description' );
		$this->order_button_text = $this->get_option( 'button_text' );

		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->form_fields = array(
			'enabled'     => array(
				'title'   => 'Enable',
				'type'    => 'checkbox',
				'label'   => 'Send international orders to WhatsApp',
				'default' => 'yes',
			),
			'title'       => array(
				'title'   => 'Title',
				'type'    => 'text',
				'default' => 'Order via WhatsApp',
			),
			'description' => array(
				'title'   => 'Description',
				'type'    => 'textarea',
				'default' => 'Shipping to your country depends on the destination and parcel weight. Send us your order on WhatsApp and we will confirm the shipping fee and send you a secure payment link.',
			),
			'button_text' => array(
				'title'   => 'Button text',
				'type'    => 'text',
				'default' => 'Send order on WhatsApp',
			),
			'phone'       => array(
				'title'       => 'WhatsApp number',
				'type'        => 'text',
				'description' => 'International format, digits only (e.g. 971527794759).',
				'default'     => Fierro_Shipping_WhatsApp::DEFAULT_PHONE,
			),
		);
	}

	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		$order->update_status( Fierro_Shipping_WhatsApp::STATUS, 'Order request sent on WhatsApp. Add the shipping fee, then send the payment link.' );

		// Let the shop know straight away (the usual "New order" email).
		$mails = WC()->mailer()->get_emails();
		if ( isset( $mails['WC_Email_New_Order'] ) ) {
			$mails['WC_Email_New_Order']->trigger( $order->get_id(), $order );
		}

		WC()->cart->empty_cart();

		return array(
			'result'   => 'success',
			'redirect' => Fierro_Shipping_WhatsApp::whatsapp_url( $order ),
		);
	}
}
