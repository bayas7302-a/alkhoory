<?php
/**
 * Global header and footer built in Elementor (works without Elementor Pro).
 *
 * The header and footer are posts of the private "aa_site_part" type. They are edited
 * in Elementor like any page, and the theme prints the selected ones on every page.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site parts manager.
 */
final class AA_Site_Parts {

	const POST_TYPE = 'aa_site_part';
	const OPTION    = 'aa_site_parts';

	/**
	 * Header/footer HTML rendered early (in <head>) so their widget CSS is printed in <head> too.
	 *
	 * @var array
	 */
	private static $rendered = array();

	/**
	 * Instance.
	 *
	 * @var AA_Site_Parts|null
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
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_post_aa_save_site_parts', array( $this, 'save_settings' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_part_assets' ), 30 );
		add_action( 'template_redirect', array( $this, 'protect_single_view' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
		add_filter( 'template_include', array( $this, 'canvas_for_parts' ), 999 );
		add_filter( 'body_class', array( $this, 'preview_body_class' ) );
	}

	/**
	 * Register the private post type that holds the header/footer documents.
	 */
	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'          => __( 'Header & Footer parts', 'al-aseel' ),
					'singular_name' => __( 'Site part', 'al-aseel' ),
					'add_new_item'  => __( 'Add site part', 'al-aseel' ),
					'edit_item'     => __( 'Edit site part', 'al-aseel' ),
					'menu_name'     => __( 'Site parts', 'al-aseel' ),
				),
				'public'              => false,
				'publicly_queryable'  => true, // Elementor needs a front-end preview URL.
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'rewrite'             => false,
				'query_var'           => true,
				'hierarchical'        => false,
				'capability_type'     => 'page',
				'map_meta_cap'        => true,
				'supports'            => array( 'title', 'editor', 'elementor', 'revisions' ),
			)
		);
		add_post_type_support( self::POST_TYPE, 'elementor' );
	}

	/**
	 * Only editors may open a site part on its own (Elementor preview).
	 */
	public function protect_single_view() {
		if ( is_singular( self::POST_TYPE ) && ! current_user_can( 'edit_pages' ) ) {
			wp_safe_redirect( home_url( '/' ), 302 );
			exit;
		}
	}

	/**
	 * Render a site part alone (no theme header/footer) when previewing or editing it.
	 *
	 * @param string $template Template path.
	 */
	public function canvas_for_parts( $template ) {
		if ( is_singular( self::POST_TYPE ) ) {
			return AA_THEME_DIR . '/template-parts/site-part-canvas.php';
		}
		return $template;
	}

	/**
	 * Body class used to give the header a dark backdrop inside the editor.
	 *
	 * @param string[] $classes Classes.
	 */
	public function preview_body_class( $classes ) {
		if ( is_singular( self::POST_TYPE ) ) {
			$classes[] = 'aa-part-preview';
			$classes[] = 'aa-part-preview--' . sanitize_html_class( (string) get_post_meta( get_the_ID(), '_aa_location', true ) );
		}
		return $classes;
	}

	/**
	 * Active part ID for a location.
	 *
	 * @param string $location header|footer.
	 * @return int
	 */
	public static function get_active( $location ) {
		$parts = get_option( self::OPTION, array() );
		$id    = isset( $parts[ $location ] ) ? (int) $parts[ $location ] : 0;
		if ( $id && 'publish' === get_post_status( $id ) && self::POST_TYPE === get_post_type( $id ) ) {
			return (int) apply_filters( 'aa_site_part_id', $id, $location );
		}
		return 0;
	}

	/**
	 * Set the active part for a location.
	 *
	 * @param string $location header|footer.
	 * @param int    $post_id  Part ID.
	 */
	public static function set_active( $location, $post_id ) {
		$parts              = get_option( self::OPTION, array() );
		$parts[ $location ] = (int) $post_id;
		update_option( self::OPTION, $parts );
	}

	/**
	 * Whether the given part has Elementor content.
	 *
	 * @param int $post_id Part ID.
	 */
	private static function is_built( $post_id ) {
		if ( ! $post_id || ! aa_elementor_ready() ) {
			return false;
		}
		$document = \Elementor\Plugin::instance()->documents->get( $post_id );
		return $document && $document->is_built_with_elementor();
	}

	/**
	 * Print a location. Falls back to the coded design version when no Elementor part is set.
	 *
	 * @param string $location header|footer.
	 */
	public static function render( $location ) {
		$post_id = self::get_active( $location );

		if ( isset( self::$rendered[ $location ] ) ) {
			echo self::$rendered[ $location ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		if ( self::is_built( $post_id ) ) {
			echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post_id, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		get_template_part( 'template-parts/fallback', $location );
	}

	/**
	 * Load Elementor CSS for the header/footer in <head>, so there is no flash of unstyled content.
	 */
	public function enqueue_part_assets() {
		if ( ! aa_elementor_ready() || is_singular( self::POST_TYPE ) ) {
			return;
		}

		$ids = array_filter( array( self::get_active( 'header' ), self::get_active( 'footer' ) ) );
		if ( ! $ids ) {
			return;
		}

		$elementor = \Elementor\Plugin::instance();
		$elementor->frontend->enqueue_styles();
		$elementor->frontend->enqueue_scripts();

		foreach ( $ids as $id ) {
			if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
				$css = \Elementor\Core\Files\CSS\Post::create( $id );
				$css->enqueue();
			}
		}

		// Render the parts now, while styles can still be enqueued: Elementor enqueues each
		// widget's CSS (icon list, image, heading…) when the widget renders. Rendered later in
		// <body>, that CSS would be printed in the footer and the header would flash unstyled.
		foreach ( array( 'header', 'footer' ) as $location ) {
			$id = self::get_active( $location );
			if ( self::is_built( $id ) ) {
				self::$rendered[ $location ] = $elementor->frontend->get_builder_content_for_display( $id, false );
			}
		}
	}

	/**
	 * Admin page: Appearance → Header & Footer.
	 */
	public function admin_menu() {
		add_theme_page(
			__( 'Header & Footer', 'al-aseel' ),
			__( 'Header & Footer', 'al-aseel' ),
			'edit_theme_options',
			'aa-header-footer',
			array( $this, 'render_admin_page' )
		);
	}

	/**
	 * Edit-with-Elementor URL.
	 *
	 * @param int $post_id Post ID.
	 */
	private static function elementor_edit_url( $post_id ) {
		return add_query_arg( array( 'post' => $post_id, 'action' => 'elementor' ), admin_url( 'post.php' ) );
	}

	/**
	 * Admin page markup.
	 */
	public function render_admin_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$parts = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		$locations = array(
			'header' => __( 'Header', 'al-aseel' ),
			'footer' => __( 'Footer', 'al-aseel' ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Header & Footer', 'al-aseel' ); ?></h1>
			<p><?php esc_html_e( 'The header and footer appear on every page. Edit them in Elementor; a change shows up site-wide as soon as you click Update.', 'al-aseel' ); ?></p>

			<?php if ( isset( $_GET['aa_notice'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['aa_notice'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?></p></div>
			<?php endif; ?>

			<?php if ( ! aa_elementor_ready() ) : ?>
				<div class="notice notice-warning"><p><?php esc_html_e( 'Activate Elementor to edit the header and footer visually. Until then the built-in design version is shown.', 'al-aseel' ); ?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="aa_save_site_parts">
				<?php wp_nonce_field( 'aa_save_site_parts' ); ?>

				<table class="form-table" role="presentation">
					<?php foreach ( $locations as $location => $label ) : ?>
						<?php $active = self::get_active( $location ); ?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<td>
								<select name="aa_parts[<?php echo esc_attr( $location ); ?>]">
									<option value="0"><?php esc_html_e( '— Built-in design version —', 'al-aseel' ); ?></option>
									<?php foreach ( $parts as $part ) : ?>
										<option value="<?php echo esc_attr( $part->ID ); ?>" <?php selected( $active, $part->ID ); ?>>
											<?php echo esc_html( $part->post_title . ( 'publish' !== $part->post_status ? ' (' . $part->post_status . ')' : '' ) ); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<?php if ( $active && aa_elementor_ready() ) : ?>
									<a class="button button-primary" href="<?php echo esc_url( self::elementor_edit_url( $active ) ); ?>"><?php esc_html_e( 'Edit with Elementor', 'al-aseel' ); ?></a>
								<?php endif; ?>
								<button type="submit" class="button" name="aa_restore" value="<?php echo esc_attr( $location ); ?>"
									onclick="return confirm('<?php echo esc_js( __( 'Create a new part from the original design? Your current part is kept and can be selected again.', 'al-aseel' ) ); ?>');">
									<?php esc_html_e( 'New from design', 'al-aseel' ); ?>
								</button>
							</td>
						</tr>
					<?php endforeach; ?>

					<tr>
						<th scope="row"><?php esc_html_e( 'Default header style', 'al-aseel' ); ?></th>
						<td>
							<select name="aa_opts[header_style]">
								<option value="overlay" <?php selected( aa_option( 'header_style', 'overlay' ), 'overlay' ); ?>><?php esc_html_e( 'Transparent over the page hero', 'al-aseel' ); ?></option>
								<option value="solid" <?php selected( aa_option( 'header_style', 'overlay' ), 'solid' ); ?>><?php esc_html_e( 'Solid dark bar', 'al-aseel' ); ?></option>
							</select>
							<p class="description"><?php esc_html_e( 'Each page can override this in its “Header style” box.', 'al-aseel' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Scrolling', 'al-aseel' ); ?></th>
						<td>
							<label><input type="checkbox" name="aa_opts[sticky_header]" value="1" <?php checked( aa_option( 'sticky_header', true ) ); ?>> <?php esc_html_e( 'Keep the header at the top while scrolling', 'al-aseel' ); ?></label><br>
							<label><input type="checkbox" name="aa_opts[hide_on_scroll]" value="1" <?php checked( aa_option( 'hide_on_scroll', false ) ); ?>> <?php esc_html_e( 'Hide it when scrolling down, show it when scrolling up', 'al-aseel' ); ?></label>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>

			<h2><?php esc_html_e( 'All parts', 'al-aseel' ); ?></h2>
			<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . self::POST_TYPE ) ); ?>"><?php esc_html_e( 'Manage header & footer parts', 'al-aseel' ); ?></a></p>
		</div>
		<?php
	}

	/**
	 * Save handler.
	 */
	public function save_settings() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'al-aseel' ) );
		}
		check_admin_referer( 'aa_save_site_parts' );

		$notice = __( 'Settings saved.', 'al-aseel' );

		$parts = isset( $_POST['aa_parts'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['aa_parts'] ) ) : array();
		foreach ( array( 'header', 'footer' ) as $location ) {
			if ( isset( $parts[ $location ] ) ) {
				self::set_active( $location, $parts[ $location ] );
			}
		}

		$raw  = isset( $_POST['aa_opts'] ) ? (array) wp_unslash( $_POST['aa_opts'] ) : array();
		$opts = get_option( 'aa_theme_options', array() );

		$opts['header_style']   = ( isset( $raw['header_style'] ) && 'solid' === $raw['header_style'] ) ? 'solid' : 'overlay';
		$opts['sticky_header']  = ! empty( $raw['sticky_header'] );
		$opts['hide_on_scroll'] = ! empty( $raw['hide_on_scroll'] );
		update_option( 'aa_theme_options', $opts );

		if ( isset( $_POST['aa_restore'] ) ) {
			$location = sanitize_key( $_POST['aa_restore'] );
			if ( in_array( $location, array( 'header', 'footer' ), true ) ) {
				$new_id = AA_Seeder::instance()->create_part( $location );
				if ( $new_id ) {
					self::set_active( $location, $new_id );
					$notice = __( 'A new part was created from the design and is now active.', 'al-aseel' );
				} else {
					$notice = __( 'Could not create the part. Is Elementor active?', 'al-aseel' );
				}
			}
		}

		wp_safe_redirect( add_query_arg( 'aa_notice', rawurlencode( $notice ), admin_url( 'themes.php?page=aa-header-footer' ) ) );
		exit;
	}

	/**
	 * List table columns.
	 *
	 * @param array $columns Columns.
	 */
	public function columns( $columns ) {
		$columns['aa_location'] = __( 'Used as', 'al-aseel' );
		return $columns;
	}

	/**
	 * List table column content.
	 *
	 * @param string $column  Column.
	 * @param int    $post_id Post.
	 */
	public function column_content( $column, $post_id ) {
		if ( 'aa_location' !== $column ) {
			return;
		}
		$used = array();
		foreach ( array( 'header', 'footer' ) as $location ) {
			if ( self::get_active( $location ) === (int) $post_id ) {
				$used[] = ucfirst( $location );
			}
		}
		echo $used ? '<strong>' . esc_html( implode( ', ', $used ) ) . '</strong>' : '—';
	}
}
