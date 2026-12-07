<?php
/**
 * "Request a free inspection" form.
 *
 * Elementor Free has no form widget, so the theme provides one as a shortcode:
 *   [aa_inspection_form]
 * Put it in any Elementor text/paragraph element. Each request is emailed to the
 * site admin (or the address set under Settings → General → "Inspection requests")
 * and saved under Enquiries in the admin, so nothing is lost if email fails.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inspection form.
 */
final class AA_Inspection_Form {

	const POST_TYPE = 'aa_enquiry';
	const ACTION    = 'aa_inspection_request';

	/**
	 * Instance.
	 *
	 * @var AA_Inspection_Form|null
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
		add_shortcode( 'aa_inspection_form', array( $this, 'render' ) );
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'admin_post_' . self::ACTION, array( $this, 'handle' ) );
		add_action( 'admin_post_nopriv_' . self::ACTION, array( $this, 'handle' ) );
		add_action( 'admin_init', array( $this, 'register_setting' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );

		// Make sure the shortcode also runs inside Elementor's atomic (V4) text elements.
		add_filter( 'elementor/frontend/the_content', array( $this, 'expand_in_elementor' ) );
	}

	/**
	 * Services offered in the form, grouped.
	 */
	public static function service_groups() {
		return apply_filters(
			'aa_inspection_service_groups',
			array(
				'bird' => array(
					__( 'Bird net installation', 'al-aseel' ),
					__( 'Bird spikes installation', 'al-aseel' ),
					__( 'Bird wire system', 'al-aseel' ),
					__( 'Bird net cleaning / repair', 'al-aseel' ),
				),
				'pest' => array(
					__( 'General pest control', 'al-aseel' ),
					__( 'Cockroach control', 'al-aseel' ),
					__( 'Bed bug treatment', 'al-aseel' ),
					__( 'Ant control', 'al-aseel' ),
					__( 'Rodent control', 'al-aseel' ),
					__( 'Mosquito / fly control', 'al-aseel' ),
					__( 'Sanitization & disinfection', 'al-aseel' ),
					__( 'Anti-termite treatment', 'al-aseel' ),
				),
			)
		);
	}

	/**
	 * All services (flat list), kept for the aa_inspection_services filter.
	 */
	public static function services() {
		$groups = self::service_groups();
		return apply_filters( 'aa_inspection_services', array_merge( $groups['bird'], $groups['pest'], array( __( 'Other / not sure', 'al-aseel' ) ) ) );
	}

	/**
	 * Which service group the current page is about: "pest", "bird" or "" (all).
	 * Pest pages are Pest Control and its child pages (Cockroach, Anti-Termite…); bird pages
	 * are Bird Control and its children.
	 */
	public static function page_context() {
		$post = get_queried_object();
		if ( ! ( $post instanceof WP_Post ) || 'page' !== $post->post_type ) {
			return '';
		}
		$slugs = array( $post->post_name );
		foreach ( get_post_ancestors( $post ) as $ancestor ) {
			$slugs[] = get_post_field( 'post_name', $ancestor );
		}
		$pest = array( 'pest-control', 'cockroach-control', 'anti-termite-control-dubai', 'sanitization-and-disinfectant' );
		$bird = array( 'birds', 'pigeon-net-for-balcony-in-dubai-uae', 'bird-spikes-installation', 'bird-wire-system' );
		if ( array_intersect( $slugs, $pest ) ) {
			return 'pest';
		}
		if ( array_intersect( $slugs, $bird ) ) {
			return 'bird';
		}
		return '';
	}

	/**
	 * Service to pre-select for the current page.
	 */
	private static function preselect() {
		$post = get_queried_object();
		$map  = array(
			'pest-control'            => __( 'General pest control', 'al-aseel' ),
			'cockroach-control'       => __( 'Cockroach control', 'al-aseel' ),
			'anti-termite-control-dubai'          => __( 'Anti-termite treatment', 'al-aseel' ),
			'sanitization-and-disinfectant'       => __( 'Sanitization & disinfection', 'al-aseel' ),
			'pigeon-net-for-balcony-in-dubai-uae' => __( 'Bird net installation', 'al-aseel' ),
			'bird-spikes-installation'            => __( 'Bird spikes installation', 'al-aseel' ),
			'bird-wire-system'                    => __( 'Bird wire system', 'al-aseel' ),
		);
		return ( $post instanceof WP_Post && isset( $map[ $post->post_name ] ) ) ? $map[ $post->post_name ] : '';
	}

	/**
	 * Replace the shortcode in Elementor output (only our tag, nothing else).
	 *
	 * @param string $content HTML.
	 */
	public function expand_in_elementor( $content ) {
		if ( false !== strpos( $content, '[aa_inspection_form' ) ) {
			$content = preg_replace_callback(
				'/\[aa_inspection_form[^\]]*\]/',
				function () {
					return $this->render();
				},
				$content
			);
		}
		return $content;
	}

	/**
	 * Private post type that stores every request.
	 */
	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'al-aseel' ),
					'singular_name' => __( 'Enquiry', 'al-aseel' ),
					'menu_name'     => __( 'Enquiries', 'al-aseel' ),
					'edit_item'     => __( 'Enquiry', 'al-aseel' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_position'   => 26,
				'menu_icon'       => 'dashicons-email-alt',
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'supports'        => array( 'title', 'editor' ),
			)
		);
	}

	/**
	 * Recipient setting under Settings → General.
	 */
	public function register_setting() {
		register_setting(
			'general',
			'aa_inspection_email',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_email',
				'default'           => '',
			)
		);
		add_settings_field(
			'aa_inspection_email',
			__( 'Inspection requests', 'al-aseel' ),
			static function () {
				printf(
					'<input type="email" class="regular-text" name="aa_inspection_email" value="%s" placeholder="%s"><p class="description">%s</p>',
					esc_attr( get_option( 'aa_inspection_email', '' ) ),
					esc_attr( get_option( 'admin_email' ) ),
					esc_html__( 'Where “Request a free inspection” emails go. Leave empty to use the admin email.', 'al-aseel' )
				);
			},
			'general'
		);
	}

	/**
	 * Form markup.
	 */
	public function render() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$status = isset( $_GET['aa_sent'] ) ? sanitize_key( wp_unslash( $_GET['aa_sent'] ) ) : '';

		ob_start();
		?>
		<div class="aa-form-wrap" id="free-inspection">
			<?php if ( '1' === $status ) : ?>
				<div class="aa-form-success" role="status">
					<strong><?php esc_html_e( 'Thank you — your request has been sent.', 'al-aseel' ); ?></strong>
					<span><?php esc_html_e( 'Our team will contact you shortly to arrange your free inspection.', 'al-aseel' ); ?></span>
				</div>
			<?php else : ?>
				<?php if ( 'error' === $status ) : ?>
					<div class="aa-form-error" role="alert"><?php esc_html_e( 'Please enter your name and phone number, then try again.', 'al-aseel' ); ?></div>
				<?php endif; ?>
				<form class="aa-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wa="<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>">
					<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
					<input type="hidden" name="aa_ts" value="<?php echo esc_attr( (string) time() ); ?>">
					<input type="hidden" name="aa_back" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
					<?php wp_nonce_field( self::ACTION, 'aa_nonce' ); ?>
					<p class="aa-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>

					<div class="aa-form__row">
						<p class="aa-field">
							<label for="aa-f-name"><?php esc_html_e( 'Full name', 'al-aseel' ); ?></label>
							<input id="aa-f-name" type="text" name="aa_name" placeholder="<?php esc_attr_e( 'Your name', 'al-aseel' ); ?>" autocomplete="name" required>
						</p>
						<p class="aa-field">
							<label for="aa-f-phone"><?php esc_html_e( 'Phone / WhatsApp', 'al-aseel' ); ?></label>
							<input id="aa-f-phone" type="tel" name="aa_phone" placeholder="+971" autocomplete="tel" required>
						</p>
					</div>
					<p class="aa-field">
						<label for="aa-f-service"><?php esc_html_e( 'Service', 'al-aseel' ); ?></label>
						<select id="aa-f-service" name="aa_service">
							<?php
							$aa_context  = self::page_context();
							$aa_groups   = self::service_groups();
							$aa_selected = self::preselect();
							$aa_options  = array();
							if ( 'pest' === $aa_context ) {
								$aa_placeholder = __( 'Pest control / anti-termite…', 'al-aseel' );
								$aa_options     = $aa_groups['pest'];
							} elseif ( 'bird' === $aa_context ) {
								$aa_placeholder = __( 'Bird netting / spikes / wire…', 'al-aseel' );
								$aa_options     = $aa_groups['bird'];
							} else {
								$aa_placeholder = __( 'Bird control / pest control / anti-termite…', 'al-aseel' );
								$aa_options     = array_merge( $aa_groups['bird'], $aa_groups['pest'] );
							}
							$aa_options[] = __( 'Other / not sure', 'al-aseel' );
							?>
							<option value=""><?php echo esc_html( $aa_placeholder ); ?></option>
							<?php foreach ( $aa_options as $service ) : ?>
								<option <?php selected( $service, $aa_selected ); ?>><?php echo esc_html( $service ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p class="aa-field">
						<label for="aa-f-location"><?php esc_html_e( 'Location', 'al-aseel' ); ?></label>
						<input id="aa-f-location" type="text" name="aa_location" placeholder="<?php esc_attr_e( 'Area or community, emirate', 'al-aseel' ); ?>">
					</p>
					<p class="aa-field">
						<label for="aa-f-message"><?php esc_html_e( 'Message', 'al-aseel' ); ?></label>
						<textarea id="aa-f-message" name="aa_message" rows="4" placeholder="<?php esc_attr_e( 'Briefly describe the problem', 'al-aseel' ); ?>"></textarea>
					</p>
					<button type="submit" class="aa-form__submit"><?php esc_html_e( 'Send Request', 'al-aseel' ); ?> <span aria-hidden="true">→</span></button>
					<button type="button" class="aa-form__wa" data-aa-wa-send><?php esc_html_e( 'or send it on WhatsApp', 'al-aseel' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Submission handler.
	 */
	public function handle() {
		$back = isset( $_POST['aa_back'] ) ? esc_url_raw( wp_unslash( $_POST['aa_back'] ) ) : home_url( '/' );
		$back = wp_validate_redirect( $back, home_url( '/' ) );

		$fail = static function () use ( $back ) {
			wp_safe_redirect( add_query_arg( 'aa_sent', 'error', $back ) . '#free-inspection' );
			exit;
		};

		if ( ! isset( $_POST['aa_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['aa_nonce'] ) ), self::ACTION ) ) {
			$fail();
		}

		// Spam checks: honeypot filled, or submitted faster than a person could type.
		$ts = isset( $_POST['aa_ts'] ) ? (int) $_POST['aa_ts'] : 0;
		if ( ! empty( $_POST['website'] ) || ( $ts && time() - $ts < 3 ) ) {
			wp_safe_redirect( add_query_arg( 'aa_sent', '1', $back ) . '#free-inspection' );
			exit;
		}

		$data = array(
			'name'     => isset( $_POST['aa_name'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_name'] ) ) : '',
			'phone'    => isset( $_POST['aa_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_phone'] ) ) : '',
			'service'  => isset( $_POST['aa_service'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_service'] ) ) : '',
			'location' => isset( $_POST['aa_location'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_location'] ) ) : '',
			'message'  => isset( $_POST['aa_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['aa_message'] ) ) : '',
		);

		if ( '' === $data['name'] || '' === $data['phone'] ) {
			$fail();
		}

		$lines = array(
			__( 'Name', 'al-aseel' ) . ': ' . $data['name'],
			__( 'Phone / WhatsApp', 'al-aseel' ) . ': ' . $data['phone'],
			__( 'Service', 'al-aseel' ) . ': ' . ( $data['service'] ? $data['service'] : '—' ),
			__( 'Location', 'al-aseel' ) . ': ' . ( $data['location'] ? $data['location'] : '—' ),
			'',
			$data['message'] ? $data['message'] : '—',
			'',
			__( 'Sent from', 'al-aseel' ) . ': ' . $back,
		);
		$body = implode( "\n", $lines );

		$post_id = wp_insert_post(
			array(
				'post_type'    => self::POST_TYPE,
				'post_status'  => 'private',
				'post_title'   => $data['name'] . ' – ' . ( $data['service'] ? $data['service'] : __( 'Inspection request', 'al-aseel' ) ),
				'post_content' => $body,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			foreach ( $data as $key => $value ) {
				update_post_meta( $post_id, '_aa_' . $key, $value );
			}
		}

		$to = get_option( 'aa_inspection_email' );
		$to = $to ? $to : get_option( 'admin_email' );
		/* translators: %s: customer name. */
		wp_mail( $to, sprintf( __( 'Free inspection request from %s', 'al-aseel' ), $data['name'] ), $body );

		wp_safe_redirect( add_query_arg( 'aa_sent', '1', $back ) . '#free-inspection' );
		exit;
	}

	/**
	 * Admin list columns.
	 *
	 * @param array $columns Columns.
	 */
	public function columns( $columns ) {
		$new = array(
			'cb'          => $columns['cb'],
			'title'       => __( 'Request', 'al-aseel' ),
			'aa_phone'    => __( 'Phone / WhatsApp', 'al-aseel' ),
			'aa_location' => __( 'Location', 'al-aseel' ),
			'date'        => $columns['date'],
		);
		return $new;
	}

	/**
	 * Admin list cells.
	 *
	 * @param string $column  Column.
	 * @param int    $post_id Post.
	 */
	public function column_content( $column, $post_id ) {
		if ( 'aa_phone' === $column ) {
			$phone = get_post_meta( $post_id, '_aa_phone', true );
			$digits = preg_replace( '/\D+/', '', (string) $phone );
			printf( '%s &nbsp;<a href="%s" target="_blank" rel="noopener">WhatsApp</a>', esc_html( $phone ), esc_url( 'https://wa.me/' . $digits ) );
		} elseif ( 'aa_location' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_aa_location', true ) );
		}
	}
}
