<?php
/**
 * Elementor integration: widget category, custom widgets, editor styling.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor integration.
 */
final class AA_Elementor {

	/**
	 * Instance.
	 *
	 * @var AA_Elementor|null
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
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'editor_styles' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_handles' ), 5 );
	}

	/**
	 * Register script/style handles early so widgets can depend on them.
	 */
	public function register_handles() {
		wp_register_style( 'aa-theme', aa_asset( 'css/theme.css' ), array(), AA_THEME_VERSION );
		wp_register_script( 'aa-theme', aa_asset( 'js/theme.js' ), array(), AA_THEME_VERSION, true );
	}

	/**
	 * "Al Aseel" widget category.
	 *
	 * @param \Elementor\Elements_Manager $manager Manager.
	 */
	public function register_category( $manager ) {
		$manager->add_category(
			'al-aseel',
			array(
				'title' => __( 'Al Aseel', 'al-aseel' ),
				'icon'  => 'eicon-star',
			)
		);
	}

	/**
	 * Custom widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once AA_THEME_DIR . '/inc/widgets/class-nav-menu-widget.php';
		$widgets_manager->register( new AA_Nav_Menu_Widget() );
	}

	/**
	 * Small editor-panel tweaks (highlight the Al Aseel category).
	 */
	public function editor_styles() {
		wp_add_inline_style(
			'elementor-editor',
			'#elementor-panel-category-al-aseel .elementor-panel-category-title{color:#FF5E13}'
		);
	}
}
