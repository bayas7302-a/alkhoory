<?php
/**
 * First-run setup: logo, main menu, Elementor global colors/fonts and the
 * Elementor header/footer parts built from the Figma design.
 *
 * Runs once after the theme is activated (and Elementor is active). Nothing
 * that already exists is overwritten.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Seeder.
 */
final class AA_Seeder {

	const FLAG = 'aa_needs_setup';

	/**
	 * Instance.
	 *
	 * @var AA_Seeder|null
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
		add_action( 'after_switch_theme', array( $this, 'flag' ) );
		add_action( 'admin_init', array( $this, 'maybe_run' ), 20 );
		add_action( 'admin_notices', array( $this, 'notices' ) );
	}

	/**
	 * Mark setup as pending.
	 */
	public function flag() {
		update_option( self::FLAG, 1 );
	}

	/**
	 * Run the setup when it is pending and Elementor is available.
	 */
	public function maybe_run() {
		if ( ! get_option( self::FLAG ) || ! current_user_can( 'edit_theme_options' ) || ! aa_elementor_ready() ) {
			return;
		}
		if ( wp_doing_ajax() ) {
			return;
		}
		$this->run();
		delete_option( self::FLAG );
		update_option( 'aa_setup_done_notice', 1 );
	}

	/**
	 * Full setup.
	 */
	public function run() {
		$this->import_logo();
		$this->create_menu();
		$this->setup_kit();

		foreach ( array( 'header', 'footer' ) as $location ) {
			if ( ! AA_Site_Parts::get_active( $location ) ) {
				$id = $this->create_part( $location );
				if ( $id ) {
					AA_Site_Parts::set_active( $location, $id );
				}
			}
		}

		$this->clear_elementor_cache();
	}

	/**
	 * Admin notices.
	 */
	public function notices() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		if ( get_option( self::FLAG ) && ! aa_elementor_ready() ) {
			printf(
				'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
				esc_html__( 'Al Aseel Child needs the Elementor plugin to build the editable header and footer.', 'al-aseel' ),
				esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) ),
				esc_html__( 'Install / activate Elementor', 'al-aseel' )
			);
		}

		if ( get_option( 'aa_setup_done_notice' ) ) {
			delete_option( 'aa_setup_done_notice' );
			printf(
				'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
				esc_html__( 'Al Aseel Child is set up: the global header and footer were built in Elementor.', 'al-aseel' ),
				esc_url( admin_url( 'themes.php?page=aa-header-footer' ) ),
				esc_html__( 'Edit header & footer', 'al-aseel' )
			);
		}
	}

	/**
	 * Copy the bundled logo into the Media Library once.
	 *
	 * @return int Attachment ID.
	 */
	public function import_logo() {
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_aa_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => 'logo.png', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			$id = (int) $existing[0];
		} else {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$tmp = wp_tempnam( 'al-aseel-logo.png' );
			if ( ! $tmp || ! copy( AA_THEME_DIR . '/assets/img/logo.png', $tmp ) ) {
				return 0;
			}
			$id = media_handle_sideload(
				array(
					'name'     => 'al-aseel-logo.png',
					'tmp_name' => $tmp,
				),
				0,
				'Al Aseel Building Cleaning Services logo'
			);
			if ( is_wp_error( $id ) ) {
				wp_delete_file( $tmp );
				return 0;
			}
			update_post_meta( $id, '_aa_asset', 'logo.png' );
			update_post_meta( $id, '_wp_attachment_image_alt', 'Al Aseel Building Cleaning Services' );
		}

		if ( ! get_theme_mod( 'custom_logo' ) ) {
			set_theme_mod( 'custom_logo', $id );
		}
		return (int) $id;
	}

	/**
	 * Create "Main Menu" with the design's navigation and assign it to the header location.
	 *
	 * @return int Menu ID.
	 */
	public function create_menu() {
		$locations = get_nav_menu_locations();
		if ( ! empty( $locations['aa-primary'] ) && wp_get_nav_menu_object( $locations['aa-primary'] ) ) {
			return (int) $locations['aa-primary'];
		}

		$menu = wp_get_nav_menu_object( 'Main Menu' );
		if ( $menu ) {
			$menu_id = (int) $menu->term_id;
		} else {
			$menu_id = wp_create_nav_menu( 'Main Menu' );
			if ( is_wp_error( $menu_id ) ) {
				return 0;
			}
			$add = static function ( $items, $parent = 0 ) use ( &$add, $menu_id ) {
				foreach ( $items as $item ) {
					$item_id = wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $item['title'],
							'menu-item-url'       => home_url( $item['url'] ),
							'menu-item-type'      => 'custom',
							'menu-item-status'    => 'publish',
							'menu-item-parent-id' => $parent,
						)
					);
					if ( ! is_wp_error( $item_id ) && ! empty( $item['children'] ) ) {
						$add( $item['children'], $item_id );
					}
				}
			};
			$add( aa_default_menu_items() );
		}

		$locations['aa-primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		return (int) $menu_id;
	}

	/**
	 * Elementor Site Settings: brand colors, fonts, container width, buttons.
	 * Values the user already customised are kept.
	 */
	public function setup_kit() {
		$kit_id = (int) get_option( 'elementor_active_kit' );
		if ( ! $kit_id || get_post_meta( $kit_id, '_aa_kit_seeded', true ) ) {
			return;
		}

		$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
		$settings = is_array( $settings ) ? $settings : array();

		$settings['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'Primary (Orange)', 'color' => '#FF5E13' ),
			array( '_id' => 'secondary', 'title' => 'Secondary (Navy)', 'color' => '#013148' ),
			array( '_id' => 'text', 'title' => 'Text (Ink)', 'color' => '#0B1B24' ),
			array( '_id' => 'accent', 'title' => 'Accent (Deep navy)', 'color' => '#00212F' ),
		);

		$custom = isset( $settings['custom_colors'] ) && is_array( $settings['custom_colors'] ) ? $settings['custom_colors'] : array();
		$have   = wp_list_pluck( $custom, '_id' );
		$extra  = array(
			array( '_id' => 'aa_whatsapp', 'title' => 'WhatsApp green', 'color' => '#25D366' ),
			array( '_id' => 'aa_orange_dark', 'title' => 'Orange (hover)', 'color' => '#E64F08' ),
			array( '_id' => 'aa_light', 'title' => 'Light background', 'color' => '#F4F7F9' ),
			array( '_id' => 'aa_white', 'title' => 'White', 'color' => '#FFFFFF' ),
		);
		foreach ( $extra as $color ) {
			if ( ! in_array( $color['_id'], $have, true ) ) {
				$custom[] = $color;
			}
		}
		$settings['custom_colors'] = $custom;

		$font = static function ( $id, $title, $family, $weight, $size = null ) {
			$t = array(
				'_id'                    => $id,
				'title'                  => $title,
				'typography_typography'  => 'custom',
				'typography_font_family' => $family,
				'typography_font_weight' => (string) $weight,
			);
			if ( $size ) {
				$t['typography_font_size'] = array( 'unit' => 'px', 'size' => $size, 'sizes' => array() );
			}
			return $t;
		};
		$settings['system_typography'] = array(
			$font( 'primary', 'Headings (Barlow Condensed)', 'Barlow Condensed', 600 ),
			$font( 'secondary', 'Subheadings (Barlow)', 'Barlow', 600 ),
			$font( 'text', 'Body (Barlow)', 'Barlow', 400 ),
			$font( 'accent', 'Buttons & labels (Barlow)', 'Barlow', 700 ),
		);

		$settings['body_color']                     = '#0B1B24';
		$settings['body_typography_typography']     = 'custom';
		$settings['body_typography_font_family']    = 'Barlow';
		$settings['body_typography_font_size']      = array( 'unit' => 'px', 'size' => 17, 'sizes' => array() );
		$settings['body_typography_line_height']    = array( 'unit' => 'em', 'size' => 1.6, 'sizes' => array() );
		$settings['link_normal_color']              = '#FF5E13';
		$settings['link_hover_color']               = '#E64F08';
		$settings['h1_typography_typography']       = 'custom';
		$settings['h1_typography_font_family']      = 'Barlow Condensed';
		$settings['h1_typography_font_weight']      = '600';
		$settings['h2_typography_typography']       = 'custom';
		$settings['h2_typography_font_family']      = 'Barlow Condensed';
		$settings['h2_typography_font_weight']      = '600';
		$settings['h3_typography_typography']       = 'custom';
		$settings['h3_typography_font_family']      = 'Barlow';
		$settings['h3_typography_font_weight']      = '700';
		$settings['button_typography_typography']   = 'custom';
		$settings['button_typography_font_family']  = 'Barlow';
		$settings['button_typography_font_weight']  = '700';
		$settings['button_text_color']              = '#FFFFFF';
		$settings['button_background_color']        = '#FF5E13';
		$settings['button_hover_background_color']  = '#E64F08';
		$settings['button_hover_text_color']        = '#FFFFFF';
		$settings['button_border_radius']           = array( 'unit' => 'px', 'top' => '6', 'right' => '6', 'bottom' => '6', 'left' => '6', 'isLinked' => true );
		$settings['button_padding']                 = array( 'unit' => 'px', 'top' => '18', 'right' => '30', 'bottom' => '18', 'left' => '30', 'isLinked' => false );
		$settings['container_width']                = array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() );
		$settings['default_page_template']          = 'elementor_header_footer';
		$settings['container_padding']              = array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '0', 'left' => '20', 'isLinked' => false );

		update_post_meta( $kit_id, '_elementor_page_settings', $settings );
		update_post_meta( $kit_id, '_aa_kit_seeded', 1 );

		// Let the kit's global colors and fonts win over the old Elementor "schemes".
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}

	/**
	 * Create a header or footer part from data/{location}.json.
	 *
	 * @param string $location header|footer.
	 * @return int Post ID, or 0.
	 */
	public function create_part( $location ) {
		if ( ! in_array( $location, array( 'header', 'footer' ), true ) || ! aa_elementor_ready() ) {
			return 0;
		}

		$file = AA_THEME_DIR . '/data/' . $location . '.json';
		if ( ! is_readable( $file ) ) {
			return 0;
		}

		$logo_id  = $this->import_logo();
		$logo_url = $logo_id ? wp_get_attachment_url( $logo_id ) : aa_asset( 'img/logo.png' );
		$menu_id  = $this->create_menu();

		$json = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$json = str_replace(
			array( '"{{LOGO_ID}}"', '{{LOGO_URL}}', '{{MENU_ID}}', '{{HOME}}' ),
			array( (string) (int) $logo_id, esc_url_raw( $logo_url ), (string) (int) $menu_id, untrailingslashit( home_url() ) ),
			$json
		);
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return 0;
		}

		$title = 'header' === $location ? __( 'Global Header', 'al-aseel' ) : __( 'Global Footer', 'al-aseel' );
		if ( AA_Site_Parts::get_active( $location ) ) {
			/* translators: 1: part name, 2: date. */
			$title = sprintf( __( '%1$s (design, %2$s)', 'al-aseel' ), $title, wp_date( 'Y-m-d H:i' ) );
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => AA_Site_Parts::POST_TYPE,
				'post_status' => 'publish',
				'post_title'  => $title,
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			return 0;
		}

		update_post_meta( $post_id, '_aa_location', $location );
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-post' );
		update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $post_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );

		return (int) $post_id;
	}

	/**
	 * Clear Elementor's generated CSS so new settings apply.
	 */
	private function clear_elementor_cache() {
		if ( aa_elementor_ready() && isset( \Elementor\Plugin::instance()->files_manager ) ) {
			\Elementor\Plugin::instance()->files_manager->clear_cache();
		}
	}
}
