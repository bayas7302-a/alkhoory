<?php
/**
 * Plugin Name:       FIERRO Shipping & WhatsApp Orders
 * Description:       UAE delivery by emirate and GCC flat rates (all edited in WooCommerce → Settings → Shipping), a Remote areas list, Oman areas, and WhatsApp order requests for countries without a shipping rate, with an easy "add shipping fee" box on the order.
 * Version:           1.3.1
 * Author:            FIERRO
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * Text Domain:       fierro-shipping
 */

defined( 'ABSPATH' ) || exit;

add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

final class Fierro_Shipping_WhatsApp {

	const STATUS        = 'awaiting-quote';
	const STATUS_SENT   = 'quote-sent';
	const GATEWAY_ID    = 'fierro_whatsapp';
	const INTL_METHOD   = 'fierro_intl_quote';
	const REMOTE_STATE  = 'REM';
	const DEFAULT_PHONE = '971527794759';
	const FREE_MIN_OPT  = 'fierro_uae_free_shipping_min';
	const GCC_MIN_OPT   = 'fierro_gcc_free_shipping_min';

	public static function init() {
		// UAE emirates as the "State" list, with a Remote areas option.
		add_filter( 'woocommerce_states', array( __CLASS__, 'states' ) );
		add_filter( 'woocommerce_get_country_locale', array( __CLASS__, 'locale' ) );
		add_filter( 'woocommerce_billing_fields', array( __CLASS__, 'billing_fields' ) );
		add_filter( 'woocommerce_shipping_fields', array( __CLASS__, 'shipping_fields' ) );
		add_filter( 'woocommerce_order_formatted_billing_address', array( __CLASS__, 'formatted_billing' ), 10, 2 );
		add_filter( 'woocommerce_order_formatted_shipping_address', array( __CLASS__, 'formatted_shipping' ), 10, 2 );
		add_action( 'wp_footer', array( __CLASS__, 'checkout_script' ), 30 );
		add_filter( 'woocommerce_checkout_posted_data', array( __CLASS__, 'clean_posted_area' ) );

		// One "free UAE delivery from" amount for every UAE zone + shortcode.
		add_filter( 'woocommerce_shipping_settings', array( __CLASS__, 'shipping_settings' ) );
		add_filter( 'woocommerce_shipping_free_shipping_instance_option', array( __CLASS__, 'free_instance_option' ), 5, 3 );
		add_filter( 'woocommerce_shipping_free_shipping_is_available', array( __CLASS__, 'free_is_available' ), 20, 3 );
		add_action( 'update_option_' . self::FREE_MIN_OPT, array( __CLASS__, 'sync_free_methods' ) );
		add_action( 'add_option_' . self::FREE_MIN_OPT, array( __CLASS__, 'sync_free_methods' ) );
		add_action( 'update_option_' . self::GCC_MIN_OPT, array( __CLASS__, 'sync_free_methods' ) );
		add_action( 'add_option_' . self::GCC_MIN_OPT, array( __CLASS__, 'sync_free_methods' ) );
		add_shortcode( 'fierro_free_shipping_amount', array( __CLASS__, 'sc_free_amount' ) );
		add_action( 'wp_head', array( __CLASS__, 'head_data' ), 2 );

		// Header "FREE DELIVERY On Orders Above ... in UAE / in Kuwait ..." by the visitor's IP country.
		add_action( 'rest_api_init', array( __CLASS__, 'register_geo_route' ) );
		add_action( 'wp_footer', array( __CLASS__, 'region_script' ), 40 );
		// New visitors start with their IP country (cart rates + free-delivery message), instead of always the UAE.
		add_filter( 'woocommerce_customer_default_location_array', array( __CLASS__, 'default_location' ), 20 );

		// Shipping label: price with the delivery time (method title) as sub text.
		add_filter( 'woocommerce_cart_shipping_method_full_label', array( __CLASS__, 'shipping_label' ), 20, 2 );
		add_filter( 'woocommerce_no_shipping_available_html', array( __CLASS__, 'short_no_shipping' ) );
		add_filter( 'woocommerce_cart_no_shipping_available_html', array( __CLASS__, 'short_no_shipping' ) );
		add_filter( 'woocommerce_shipping_may_be_available_html', array( __CLASS__, 'short_no_shipping' ) );

		// International: shipping method + WhatsApp "gateway".
		add_action( 'woocommerce_shipping_init', array( __CLASS__, 'load_shipping_method' ) );
		add_filter( 'woocommerce_shipping_methods', array( __CLASS__, 'register_shipping_method' ) );
		add_filter( 'woocommerce_payment_gateways', array( __CLASS__, 'register_gateway' ) );
		add_filter( 'woocommerce_available_payment_gateways', array( __CLASS__, 'filter_gateways' ), 100 );
		add_action( 'woocommerce_after_checkout_validation', array( __CLASS__, 'validate_checkout' ), 20, 2 );

		// "Awaiting shipping fee" order status.
		add_action( 'init', array( __CLASS__, 'register_status' ) );
		add_filter( 'wc_order_statuses', array( __CLASS__, 'order_statuses' ) );
		add_filter( 'wc_order_is_editable', array( __CLASS__, 'order_editable' ), 10, 2 );
		add_filter( 'woocommerce_valid_order_statuses_for_payment', array( __CLASS__, 'payable_statuses' ) );

		// Admin: "International shipping fee" box on the order screen.
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_fee_box' ), 30 );
		add_action( 'woocommerce_process_shop_order_meta', array( __CLASS__, 'save_fee_box' ), 60 );
	}

	/* ------------------------------------------------------------------ */
	/* Emirates + remote areas                                            */
	/* ------------------------------------------------------------------ */

	public static function remote_areas() {
		return apply_filters( 'fierro_remote_areas', array(
			'Khor Fakkan' => 'Khor Fakkan',
			'Kalba'       => 'Kalba',
			'Dibba'       => 'Dibba',
			'Masfout'     => 'Masfout',
			'Masafi'      => 'Masafi',
			'Other'       => 'Other outlying location',
		) );
	}

	public static function states( $states ) {
		$states['AE'] = array(
			'DU'               => 'Dubai',
			'SH'               => 'Sharjah',
			'AJ'               => 'Ajman',
			'AZ'               => 'Abu Dhabi & Al Ain',
			'UQ'               => 'Umm Al Quwain',
			'RK'               => 'Ras Al Khaimah',
			'FU'               => 'Fujairah',
			self::REMOTE_STATE => 'Remote areas',
		);
		// Oman: Muscat & Salalah share one rate, other areas another (zones in WooCommerce → Settings → Shipping).
		$states['OM'] = apply_filters( 'fierro_oman_areas', array(
			'MCT' => 'Muscat',
			'SLL' => 'Salalah',
			'OTH' => 'Other areas (outside Muscat & Salalah)',
		) );
		return $states;
	}

	public static function locale( $locale ) {
		$locale['AE']['state'] = array(
			'label'    => 'Emirate',
			'required' => true,
			'hidden'   => false,
		);
		$locale['OM']['state'] = array(
			'label'    => 'Area',
			'required' => true,
			'hidden'   => false,
		);
		return $locale;
	}

	private static function area_field( $priority ) {
		return array(
			'type'     => 'select',
			'label'    => 'Remote area <abbr class="required" title="required">*</abbr>',
			'required' => false, // Required only when "Remote areas" is chosen; checked in validate_checkout().
			'class'    => array( 'form-row-wide', 'fierro-remote-area' ),
			'priority' => $priority,
			'options'  => array( '' => 'Select your area' ) + self::remote_areas(),
		);
	}

	public static function billing_fields( $fields ) {
		$p = isset( $fields['billing_state']['priority'] ) ? $fields['billing_state']['priority'] + 1 : 81;
		$fields['billing_remote_area'] = self::area_field( $p );
		return $fields;
	}

	public static function shipping_fields( $fields ) {
		$p = isset( $fields['shipping_state']['priority'] ) ? $fields['shipping_state']['priority'] + 1 : 81;
		$fields['shipping_remote_area'] = self::area_field( $p );
		return $fields;
	}

	/** Keep the remote area only when "Remote areas" is the chosen emirate. */
	public static function clean_posted_area( $data ) {
		foreach ( array( 'billing', 'shipping' ) as $p ) {
			if ( isset( $data[ $p . '_remote_area' ] ) && ! ( isset( $data[ $p . '_country' ], $data[ $p . '_state' ] ) && 'AE' === $data[ $p . '_country' ] && self::REMOTE_STATE === $data[ $p . '_state' ] ) ) {
				$data[ $p . '_remote_area' ] = '';
			}
		}
		return $data;
	}

	private static function add_area_to_address( $address, $area ) {
		if ( $area ) {
			$address['city'] = trim( ( isset( $address['city'] ) ? $address['city'] : '' ) . ', ' . $area, ', ' );
		}
		return $address;
	}

	public static function formatted_billing( $address, $order ) {
		return self::add_area_to_address( $address, $order->get_meta( '_billing_remote_area' ) );
	}

	public static function formatted_shipping( $address, $order ) {
		return self::add_area_to_address( $address, $order->get_meta( '_shipping_remote_area' ) );
	}

	public static function checkout_script() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url( 'order-pay' ) || is_wc_endpoint_url( 'order-received' ) ) {
			return;
		}
		?>
		<style>
			.fierro-ship-note{display:block;font-size:12px;font-weight:300;color:#6d6e71;line-height:1.4;margin-top:2px}
			#billing_remote_area_field:not(.fierro-show),#shipping_remote_area_field:not(.fierro-show){display:none!important}.fierro-hide-intl{display:none!important}
		</style>
		<script>
		jQuery(function ($) {
			function shipsTo() {
				return $('#ship-to-different-address-checkbox').is(':checked') ? 'shipping' : 'billing';
			}
			function syncArea(prefix) {
				var show = $('#' + prefix + '_country').val() === 'AE' && $('#' + prefix + '_state').val() === '<?php echo esc_js( self::REMOTE_STATE ); ?>';
				$('#' + prefix + '_remote_area_field').toggleClass('fierro-show', show);
				if (!show) { $('#' + prefix + '_remote_area').val(''); }
			}
			function syncExpress() {
				// Apple Pay / Google Pay / Link are hidden when the order goes to WhatsApp (no shipping rate for that country).
				var m = $('#payment .wc_payment_method');
				var waOnly = m.length === 1 && m.hasClass('payment_method_<?php echo esc_js( self::GATEWAY_ID ); ?>');
				$('.fierro-express, #wc-stripe-express-checkout-element, #wc-stripe-express-checkout-button-separator').toggleClass('fierro-hide-intl', waOnly);
			}
			function enhance() {
				// Same dropdown style as Country and Emirate.
				if (!$.fn.selectWoo) { return; }
				$('#billing_remote_area, #shipping_remote_area').each(function () {
					if (!$(this).hasClass('select2-hidden-accessible')) {
						$(this).selectWoo({ minimumResultsForSearch: Infinity, width: '100%' });
					}
				});
			}
			function sync() { enhance(); syncArea('billing'); syncArea('shipping'); syncExpress(); }
			$(document.body).on('change', '#billing_country, #billing_state, #shipping_country, #shipping_state, #ship-to-different-address-checkbox', function () { setTimeout(sync, 0); });
			$(document.body).on('country_to_state_changed updated_checkout', function () { setTimeout(sync, 0); });
			// Refresh the shipping rate as soon as the Emirate / Area changes: WooCommerce skips it while another
			// required address field (e.g. Oman's Postcode) is still empty, which left the previous area's rate showing.
			$(document.body).on('change', '#billing_state, #shipping_state', function () {
				var ship = $('#ship-to-different-address-checkbox').is(':checked');
				if ((this.id === 'shipping_state') === ship) { setTimeout(function () { $(document.body).trigger('update_checkout'); }, 0); }
			});
			sync();
		});
		</script>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/* Free UAE delivery amount                                           */
	/* ------------------------------------------------------------------ */

	/** GCC countries that get the GCC free-delivery amount (each needs its own shipping zone with a rate). */
	public static function gcc_countries() {
		return apply_filters( 'fierro_gcc_countries', array( 'KW', 'BH', 'QA', 'OM' ) );
	}

	/** Free-delivery amount in the shop currency (AED) for 'uae' or 'gcc', or null when that region has no free delivery. */
	public static function free_min( $region = 'uae' ) {
		$v = 'gcc' === $region ? trim( (string) get_option( self::GCC_MIN_OPT, '400' ) ) : trim( (string) get_option( self::FREE_MIN_OPT, '150' ) );
		return '' === $v ? null : (float) wc_format_decimal( $v );
	}

	/** 'uae', 'gcc' or '' (no free delivery) for a country code. */
	public static function country_region( $country ) {
		if ( 'AE' === $country ) {
			return 'uae';
		}
		return in_array( $country, self::gcc_countries(), true ) ? 'gcc' : '';
	}

	public static function shipping_settings( $settings ) {
		$fields = array(
			array(
				'title'    => 'Free UAE delivery from',
				'desc'     => 'Order amount in AED for free delivery in every UAE zone. Leave empty to turn free UAE delivery off.',
				'id'       => self::FREE_MIN_OPT,
				'type'     => 'text',
				'default'  => '150',
				'css'      => 'width:100px;',
				'desc_tip' => false,
			),
			array(
				'title'    => 'Free GCC delivery from',
				'desc'     => 'Order amount in AED for free delivery in the GCC zones (Kuwait, Bahrain, Qatar, Oman). Leave empty to turn it off. Other countries never get free delivery. The header text <code>[fierro_free_shipping_amount]</code> shows the right amount for the visitor\'s country.',
				'id'       => self::GCC_MIN_OPT,
				'type'     => 'text',
				'default'  => '400',
				'css'      => 'width:100px;',
				'desc_tip' => false,
			),
		);
		$out  = array();
		$done = false;
		foreach ( $settings as $s ) {
			if ( ! $done && isset( $s['type'] ) && 'sectionend' === $s['type'] ) {
				$out  = array_merge( $out, $fields );
				$done = true;
			}
			$out[] = $s;
		}
		if ( ! $done ) {
			$out = array_merge( $out, $fields );
		}
		return $out;
	}

	/** 'uae', 'gcc' or '' for the zone a shipping method instance belongs to. */
	private static function instance_region( $instance_id ) {
		static $cache = array();
		$instance_id = (int) $instance_id;
		if ( ! $instance_id ) {
			return '';
		}
		if ( ! isset( $cache[ $instance_id ] ) ) {
			$cache[ $instance_id ] = '';
			$zone = WC_Shipping_Zones::get_zone_by( 'instance_id', $instance_id );
			if ( $zone ) {
				foreach ( $zone->get_zone_locations() as $loc ) {
					if ( 'country' !== $loc->type && 'state' !== $loc->type ) {
						continue;
					}
					$region = self::country_region( strtok( $loc->code, ':' ) );
					if ( $region ) {
						$cache[ $instance_id ] = $region;
						break;
					}
				}
			}
		}
		return $cache[ $instance_id ];
	}

	public static function free_instance_option( $value, $key, $method ) {
		if ( ! in_array( $key, array( 'min_amount', 'requires' ), true ) ) {
			return $value;
		}
		$region = self::instance_region( $method->instance_id );
		$min    = $region ? self::free_min( $region ) : null;
		if ( null === $min ) {
			return $value;
		}
		return 'min_amount' === $key ? $min : 'min_amount';
	}

	public static function free_is_available( $available, $package, $method ) {
		$region = self::instance_region( $method->instance_id );
		if ( ! $region ) {
			return false; // no free delivery outside the UAE and GCC zones
		}
		if ( null === self::free_min( $region ) ) {
			return false;
		}
		return $available;
	}

	/** Keep the number shown inside each zone's Free shipping method in step with the global fields. */
	public static function sync_free_methods() {
		foreach ( WC_Shipping_Zones::get_zones() as $z ) {
			$zone = new WC_Shipping_Zone( $z['id'] );
			foreach ( $zone->get_shipping_methods() as $m ) {
				if ( 'free_shipping' !== $m->id ) {
					continue;
				}
				$region = self::instance_region( $m->instance_id );
				$min    = $region ? self::free_min( $region ) : null;
				if ( null === $min ) {
					continue;
				}
				$key  = $m->get_instance_option_key();
				$opts = (array) get_option( $key, array() );
				$opts['min_amount'] = wc_format_decimal( $min );
				$opts['requires']   = 'min_amount';
				update_option( $key, $opts );
			}
		}
		WC_Cache_Helper::get_transient_version( 'shipping', true );
	}

	/** One amount through [fierro_convert] (visitor's currency), or wc_price(). */
	private static function convert_amount( $min, $atts ) {
		if ( shortcode_exists( 'fierro_convert' ) ) {
			$attr = 'amount="' . esc_attr( $min ) . '"';
			foreach ( $atts as $k => $v ) {
				if ( ! in_array( $k, array( 'amount', 'region' ), true ) && ! is_int( $k ) ) {
					$attr .= ' ' . sanitize_key( $k ) . '="' . esc_attr( $v ) . '"';
				}
			}
			return do_shortcode( '[fierro_convert ' . $attr . ']' );
		}
		return wc_price( $min );
	}

	/**
	 * [fierro_free_shipping_amount] -> the free delivery amount in the visitor's currency.
	 * Prints the UAE amount and (hidden) the GCC amount; the footer script shows the one for the visitor's country.
	 * region="uae" or region="gcc" prints just that one. Same options as [fierro_convert], e.g. color="white".
	 */
	public static function sc_free_amount( $atts ) {
		$atts = is_array( $atts ) ? $atts : array();
		if ( ! empty( $atts['region'] ) ) {
			$min = self::free_min( 'gcc' === $atts['region'] ? 'gcc' : 'uae' );
			return null === $min ? '' : self::convert_amount( $min, $atts );
		}
		$out = '';
		foreach ( array( 'uae', 'gcc' ) as $region ) {
			$min = self::free_min( $region );
			if ( null === $min ) {
				continue;
			}
			$out .= '<span class="fierro-fs-amount" data-fs-region="' . $region . '"' . ( 'uae' === $region ? '' : ' style="display:none"' ) . '>' . self::convert_amount( $min, $atts ) . '</span>';
		}
		return $out;
	}

	public static function head_data() {
		echo '<script>window.fierroFreeShip=' . wp_json_encode( array(
			'min'     => self::free_min( 'uae' ), // kept for older scripts
			'uae_min' => self::free_min( 'uae' ),
			'gcc_min' => self::free_min( 'gcc' ),
			'gcc'     => array_values( self::gcc_countries() ),
			'country' => self::customer_country(),
		) ) . ';</script>' . "\n";
	}

	/* ------------------------------------------------------------------ */
	/* Visitor country (IP) for the header text                           */
	/* ------------------------------------------------------------------ */

	public static function register_geo_route() {
		register_rest_route( 'fierro/v1', '/geo', array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => array( __CLASS__, 'geo' ),
		) );
	}

	/** Country of the visitor's IP (WooCommerce geolocation: MaxMind if set up, otherwise its free lookup services, cached per IP). */
	public static function ip_country() {
		static $country = null;
		if ( null === $country ) {
			$country = '';
			if ( class_exists( 'WC_Geolocation' ) ) {
				$geo     = WC_Geolocation::geolocate_ip( '', true, true );
				$country = isset( $geo['country'] ) ? strtoupper( (string) $geo['country'] ) : '';
			}
		}
		return $country;
	}

	/**
	 * With "Default customer location" = Shop country, a new visitor gets the IP country instead (when the shop ships there).
	 * Front end only; admin screens, cron and REST management calls keep the shop country.
	 */
	public static function default_location( $location ) {
		if ( 'base' !== get_option( 'woocommerce_default_customer_address', 'base' ) || is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return $location;
		}
		$country = self::ip_country();
		if ( $country && function_exists( 'WC' ) && WC()->countries && array_key_exists( $country, WC()->countries->get_shipping_countries() ) ) {
			if ( empty( $location['country'] ) || $country !== $location['country'] ) {
				return array( 'country' => $country, 'state' => '' );
			}
		}
		return $location;
	}

	public static function geo() {
		$res = new WP_REST_Response( array( 'country' => self::ip_country() ) );
		$res->header( 'Cache-Control', 'no-store, private' );
		return $res;
	}

	/**
	 * Header text by IP: UAE visitors (and everyone outside the GCC zones) see the UAE amount and "in UAE";
	 * GCC visitors see the GCC amount and "in Kuwait" / "in Oman" ... Any element with class
	 * "fierro-fs-where" gets " in <country>"; ".fierro-fs-amount" spans come from [fierro_free_shipping_amount].
	 * Runs in the browser, so cached pages still show the right text.
	 */
	public static function region_script() {
		if ( is_admin() ) {
			return;
		}
		$names = array();
		foreach ( self::gcc_countries() as $c ) {
			$names[ $c ] = isset( WC()->countries->countries[ $c ] ) ? WC()->countries->countries[ $c ] : $c;
		}
		$cfg = array(
			'url'   => esc_url_raw( rest_url( 'fierro/v1/geo' ) ),
			'gcc'   => self::free_min( 'gcc' ) === null ? array() : array_keys( $names ),
			'names' => $names,
		);
		?>
		<script>
		(function () {
			var cfg = <?php echo wp_json_encode( $cfg ); ?>;
			function apply(country) {
				var gcc = cfg.gcc.indexOf(country) !== -1;
				var region = gcc ? 'gcc' : 'uae';
				var amounts = document.querySelectorAll('.fierro-fs-amount');
				if (gcc && !document.querySelector('.fierro-fs-amount[data-fs-region="gcc"]')) { return; }
				for (var i = 0; i < amounts.length; i++) { amounts[i].style.display = amounts[i].getAttribute('data-fs-region') === region ? '' : 'none'; }
				var where = document.querySelectorAll('.fierro-fs-where');
				for (var j = 0; j < where.length; j++) { where[j].textContent = ' in ' + (gcc ? (cfg.names[country] || country) : 'UAE'); }
			}
			// Asked on every page load (the server caches each IP's lookup), so a new network / VPN shows straight away.
			// The last answer is shown first to avoid a flicker, then corrected if the country changed.
			var KEY = 'fierro_geo';
			function run() {
				try { var v = JSON.parse(localStorage.getItem(KEY) || 'null'); if (v && v.c) { apply(v.c); } } catch (e) {}
				if (!window.fetch) { return; }
				fetch(cfg.url, { credentials: 'omit', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (d) {
					var c = (d && d.country) || '';
					try { localStorage.setItem(KEY, JSON.stringify({ c: c, t: Date.now() })); } catch (e) {}
					apply(c);
				}).catch(function () {});
			}
			if (document.readyState !== 'loading') { run(); } else { document.addEventListener('DOMContentLoaded', run); }
		})();
		</script>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/* Shipping label                                                     */
	/* ------------------------------------------------------------------ */

	/** Title of the zone's flat rate (e.g. "Same Day Delivery"), used as the delivery-time sub text. */
	private static function zone_note( $instance_id ) {
		if ( ! $instance_id || ! class_exists( 'WC_Shipping_Zones' ) ) {
			return '';
		}
		$zone = WC_Shipping_Zones::get_zone_by( 'instance_id', $instance_id );
		if ( ! $zone ) {
			return '';
		}
		foreach ( $zone->get_shipping_methods( true ) as $m ) {
			if ( 'flat_rate' === $m->id ) {
				return $m->get_title();
			}
		}
		return '';
	}

	/**
	 * Short shipping message instead of WooCommerce's long "There are no shipping options available..." text.
	 */
	public static function short_no_shipping( $html ) {
		$customer = WC()->customer;
		$country  = $customer ? $customer->get_shipping_country() : '';
		$state    = $customer ? $customer->get_shipping_state() : '';
		$states   = $country ? WC()->countries->get_states( $country ) : array();
		if ( 'AE' === $country && ( '' === $state || ! isset( $states[ $state ] ) ) ) {
			$msg = __( 'Select your emirate', 'fierro-shipping-whatsapp' );
		} elseif ( $states && ( '' === $state || ! isset( $states[ $state ] ) ) ) {
			$msg = __( 'Select your area', 'fierro-shipping-whatsapp' );
		} elseif ( '' === $country ) {
			$msg = __( 'Enter your address', 'fierro-shipping-whatsapp' );
		} else {
			$msg = __( 'Not available for this address', 'fierro-shipping-whatsapp' );
		}
		return '<span class="fierro-ship-msg">' . esc_html( $msg ) . '</span>';
	}

	public static function shipping_label( $label, $method ) {
		$id = $method->get_method_id();
		if ( 'flat_rate' === $id ) {
			$price = wc_price( $method->get_cost() );
			return '<span class="fierro-ship-price">' . $price . '</span><small class="fierro-ship-note">' . esc_html( $method->get_label() ) . '</small>';
		}
		if ( 'free_shipping' === $id ) {
			$note = self::zone_note( $method->get_instance_id() );
			return '<span class="fierro-ship-price">' . esc_html( $method->get_label() ) . '</span>' . ( $note ? '<small class="fierro-ship-note">' . esc_html( $note ) . '</small>' : '' );
		}
		if ( self::INTL_METHOD === $id ) {
			return '<span class="fierro-ship-price">' . esc_html( $method->get_label() ) . '</span>';
		}
		return $label;
	}

	/* ------------------------------------------------------------------ */
	/* International                                                      */
	/* ------------------------------------------------------------------ */

	public static function load_shipping_method() {
		require_once __DIR__ . '/includes/class-fierro-intl-shipping.php';
	}

	public static function register_shipping_method( $methods ) {
		$methods[ self::INTL_METHOD ] = 'Fierro_Intl_Quote_Shipping';
		return $methods;
	}

	public static function register_gateway( $gateways ) {
		if ( class_exists( 'WC_Payment_Gateway' ) ) {
			require_once __DIR__ . '/includes/class-fierro-whatsapp-gateway.php';
			$gateways[] = 'Fierro_WhatsApp_Gateway';
		}
		return $gateways;
	}

	/** Country the order ships to, from the current customer session. */
	public static function customer_country() {
		if ( ! function_exists( 'WC' ) || ! WC()->customer ) {
			return '';
		}
		$c = WC()->customer->get_shipping_country();
		return $c ? $c : WC()->customer->get_billing_country();
	}

	/**
	 * True when the destination has no shipping rate of its own (only the "rest of the world" zone matches),
	 * so the order is sent on WhatsApp and the fee is added by the shop. UAE and countries with a zone (GCC) pay at checkout.
	 */
	public static function is_quote_destination( $country, $state = '', $postcode = '' ) {
		if ( ! $country || 'AE' === $country || ! class_exists( 'WC_Shipping_Zones' ) ) {
			return false;
		}
		$zone = WC_Shipping_Zones::get_zone_matching_package( array(
			'destination' => array( 'country' => $country, 'state' => $state, 'postcode' => $postcode ),
		) );
		if ( ! $zone || 0 === (int) $zone->get_id() ) {
			return true;
		}
		foreach ( $zone->get_shipping_methods( true ) as $m ) {
			if ( self::INTL_METHOD !== $m->id ) {
				return false;
			}
		}
		return true;
	}

	/** is_quote_destination() for the current customer session. */
	public static function customer_is_quote() {
		if ( ! function_exists( 'WC' ) || ! WC()->customer ) {
			return false;
		}
		$c = WC()->customer;
		if ( $c->get_shipping_country() ) {
			return self::is_quote_destination( $c->get_shipping_country(), $c->get_shipping_state(), $c->get_shipping_postcode() );
		}
		return self::is_quote_destination( $c->get_billing_country(), $c->get_billing_state(), $c->get_billing_postcode() );
	}

	public static function filter_gateways( $gateways ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return $gateways;
		}
		// Paying a quoted order from the payment link: normal gateways only.
		if ( is_wc_endpoint_url( 'order-pay' ) ) {
			unset( $gateways[ self::GATEWAY_ID ] );
			return $gateways;
		}
		if ( self::customer_is_quote() && isset( $gateways[ self::GATEWAY_ID ] ) ) {
			return array( self::GATEWAY_ID => $gateways[ self::GATEWAY_ID ] );
		}
		unset( $gateways[ self::GATEWAY_ID ] );
		return $gateways;
	}

	public static function validate_checkout( $data, $errors ) {
		$prefix  = ! empty( $data['ship_to_different_address'] ) ? 'shipping' : 'billing';
		$country = isset( $data[ $prefix . '_country' ] ) ? $data[ $prefix . '_country' ] : '';
		$method  = isset( $data['payment_method'] ) ? $data['payment_method'] : '';
		$state   = isset( $data[ $prefix . '_state' ] ) ? $data[ $prefix . '_state' ] : '';
		$pc      = isset( $data[ $prefix . '_postcode' ] ) ? $data[ $prefix . '_postcode' ] : '';
		$quote   = self::is_quote_destination( $country, $state, $pc );

		if ( ! $quote && self::GATEWAY_ID === $method ) {
			$errors->add( 'fierro_wa', 'Please choose a payment method.' );
		}
		if ( 'AE' === $country ) {
			foreach ( array( 'billing', 'shipping' ) as $p ) {
				if ( 'shipping' === $p && 'shipping' !== $prefix ) {
					continue;
				}
				if ( isset( $data[ $p . '_country' ], $data[ $p . '_state' ] ) && 'AE' === $data[ $p . '_country' ] && self::REMOTE_STATE === $data[ $p . '_state' ] && empty( $_POST[ $p . '_remote_area' ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
					$errors->add( 'fierro_area_' . $p, '<strong>Remote area</strong> is a required field.' );
				}
			}
		} elseif ( $quote && self::GATEWAY_ID !== $method ) {
			$errors->add( 'fierro_wa', 'For delivery to this country, please send your order on WhatsApp so we can confirm the shipping fee.' );
		}
	}

	/** WhatsApp link with the order details. */
	public static function whatsapp_url( WC_Order $order ) {
		$gw    = WC()->payment_gateways() ? ( WC()->payment_gateways()->payment_gateways()[ self::GATEWAY_ID ] ?? null ) : null;
		$phone = preg_replace( '/\D+/', '', $gw ? $gw->get_option( 'phone', self::DEFAULT_PHONE ) : self::DEFAULT_PHONE );
		$cur   = $order->get_currency();
		$money = function ( $v ) use ( $cur ) {
			return $cur . ' ' . number_format( (float) $v, wc_get_price_decimals() );
		};

		$lines   = array();
		$lines[] = 'Hello FIERRO, I would like to place an order.';
		$lines[] = '';
		$lines[] = 'Order #' . $order->get_order_number();
		foreach ( $order->get_items() as $item ) {
			$product = $item->get_product();
			$sku     = $product && $product->get_sku() ? ' (SKU ' . $product->get_sku() . ')' : '';
			$lines[] = '• ' . $item->get_name() . $sku . ' × ' . $item->get_quantity() . ' – ' . $money( $item->get_total() );
		}
		if ( (float) $order->get_discount_total() > 0 ) {
			$lines[] = 'Discount: -' . $money( $order->get_discount_total() ) . ( $order->get_coupon_codes() ? ' (' . implode( ', ', $order->get_coupon_codes() ) . ')' : '' );
		}
		$lines[] = 'Subtotal: ' . $money( (float) $order->get_subtotal() - (float) $order->get_discount_total() );
		$lines[] = 'Shipping: to be confirmed';
		$lines[] = '';
		$lines[] = 'Name: ' . $order->get_formatted_billing_full_name();
		$lines[] = 'Phone: ' . $order->get_billing_phone();
		$lines[] = 'Email: ' . $order->get_billing_email();

		$addr = $order->has_shipping_address() ? $order->get_address( 'shipping' ) : $order->get_address( 'billing' );
		$countries = WC()->countries->get_countries();
		$states    = WC()->countries->get_states( $addr['country'] );
		$parts     = array_filter( array(
			$addr['company'] ?? '',
			$addr['address_1'] ?? '',
			$addr['address_2'] ?? '',
			$addr['city'] ?? '',
			( $states && isset( $states[ $addr['state'] ] ) ) ? $states[ $addr['state'] ] : ( $addr['state'] ?? '' ),
			$addr['postcode'] ?? '',
			$countries[ $addr['country'] ] ?? $addr['country'],
		) );
		$lines[] = 'Delivery address: ' . implode( ', ', $parts );
		if ( $order->get_customer_note() ) {
			$lines[] = 'Notes: ' . $order->get_customer_note();
		}
		$lines[] = '';
		$lines[] = 'Please confirm the shipping fee. Thank you!';

		$text = apply_filters( 'fierro_whatsapp_order_message', implode( "\n", $lines ), $order );
		return 'https://wa.me/' . $phone . '?text=' . rawurlencode( $text );
	}

	/* ------------------------------------------------------------------ */
	/* Order status                                                       */
	/* ------------------------------------------------------------------ */

	/** Custom statuses. Not "Pending payment", which WooCommerce cancels automatically after the stock hold time. */
	public static function custom_statuses() {
		return array(
			'wc-' . self::STATUS      => 'Awaiting shipping fee',
			'wc-' . self::STATUS_SENT => 'Payment link sent',
		);
	}

	public static function register_status() {
		foreach ( self::custom_statuses() as $key => $label ) {
			register_post_status( $key, array(
				'label'                     => $label,
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: number of orders */
				'label_count'               => _n_noop( $label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>' ), // phpcs:ignore WordPress.WP.I18n
			) );
		}
	}

	public static function order_statuses( $statuses ) {
		$out = array();
		foreach ( $statuses as $k => $v ) {
			$out[ $k ] = $v;
			if ( 'wc-pending' === $k ) {
				$out += self::custom_statuses();
			}
		}
		return $out + self::custom_statuses();
	}

	public static function order_editable( $editable, $order ) {
		return $order->has_status( array( self::STATUS, self::STATUS_SENT ) ) ? true : $editable;
	}

	public static function payable_statuses( $statuses ) {
		$statuses[] = self::STATUS;
		$statuses[] = self::STATUS_SENT;
		return $statuses;
	}

	/* ------------------------------------------------------------------ */
	/* Admin: shipping fee box                                            */
	/* ------------------------------------------------------------------ */

	public static function add_fee_box() {
		$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		add_meta_box( 'fierro-intl-fee', 'International shipping fee', array( __CLASS__, 'render_fee_box' ), $screen, 'side', 'high' );
	}

	private static function order_from( $post_or_order ) {
		if ( $post_or_order instanceof WC_Order ) {
			return $post_or_order;
		}
		return wc_get_order( is_object( $post_or_order ) ? $post_or_order->ID : $post_or_order );
	}

	public static function render_fee_box( $post_or_order ) {
		$order = self::order_from( $post_or_order );
		if ( ! $order ) {
			return;
		}
		$fee = '';
		foreach ( $order->get_items( 'shipping' ) as $ship ) {
			$fee = wc_format_localized_price( $ship->get_total() );
		}
		wp_nonce_field( 'fierro_intl_fee', 'fierro_intl_fee_nonce' );
		?>
		<p style="margin-top:0">For WhatsApp / international orders. Enter the fee agreed with the customer and click <strong>Update</strong>; the order total is recalculated.</p>
		<p>
			<label for="fierro_intl_fee"><strong>Shipping fee (<?php echo esc_html( $order->get_currency() ); ?>)</strong></label><br>
			<input type="text" class="short wc_input_price" style="width:100%" id="fierro_intl_fee" name="fierro_intl_fee" value="<?php echo esc_attr( $fee ); ?>" placeholder="e.g. 60">
		</p>
		<p>
			<label><input type="checkbox" name="fierro_intl_send" value="1"> Email the payment link to the customer (status becomes <em>Payment link sent</em>)</label>
		</p>
		<?php if ( $order->needs_payment() ) : ?>
			<p>Payment link to send on WhatsApp:<br>
				<input type="text" readonly style="width:100%" onclick="this.select()" value="<?php echo esc_attr( $order->get_checkout_payment_url() ); ?>">
			</p>
		<?php endif; ?>
		<?php
	}

	public static function save_fee_box( $order_id ) {
		if ( empty( $_POST['fierro_intl_fee_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fierro_intl_fee_nonce'] ) ), 'fierro_intl_fee' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		$raw = isset( $_POST['fierro_intl_fee'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['fierro_intl_fee'] ) ) ) : '';
		if ( '' !== $raw ) {
			$fee     = (float) wc_format_decimal( $raw );
			$current = null;
			foreach ( $order->get_items( 'shipping' ) as $ship ) {
				$current = (float) $ship->get_total();
			}
			if ( null === $current || abs( $current - $fee ) > 0.001 || count( $order->get_items( 'shipping' ) ) > 1 ) {
				foreach ( $order->get_items( 'shipping' ) as $item_id => $ship ) {
					$order->remove_item( $item_id );
				}
				$ship = new WC_Order_Item_Shipping();
				$ship->set_method_title( 'International Shipping' );
				$ship->set_method_id( self::INTL_METHOD );
				$ship->set_total( $fee );
				$order->add_item( $ship );
				$order->calculate_totals( false );
				$order->add_order_note( sprintf( 'International shipping fee set to %s.', wp_strip_all_tags( wc_price( $fee, array( 'currency' => $order->get_currency() ) ) ) ) );
			}
		}
		if ( ! empty( $_POST['fierro_intl_send'] ) ) {
			if ( $order->has_status( self::STATUS ) ) {
				$order->set_status( self::STATUS_SENT );
			}
			$order->save();
			$mails = WC()->mailer()->get_emails();
			if ( isset( $mails['WC_Email_Customer_Invoice'] ) ) {
				$mails['WC_Email_Customer_Invoice']->trigger( $order->get_id(), $order );
				$order->add_order_note( 'Payment link emailed to the customer.' );
			}
		}
		$order->save();
	}
}

Fierro_Shipping_WhatsApp::init();
