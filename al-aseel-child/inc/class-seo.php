<?php
/**
 * SEO for the migration from the old alaseelservicesuae.com site.
 *
 * - Per-page SEO title, meta description and noindex, stored in the same post meta keys that
 *   Rank Math uses (rank_math_title, rank_math_description, rank_math_robots), so if Rank Math is
 *   installed later it picks the values up. While Rank Math or Yoast is active, this class only
 *   keeps the redirects and leaves all head output to the plugin.
 * - Canonical, robots, Open Graph / Twitter tags and schema.org JSON-LD (business, website, page,
 *   article, breadcrumbs), matching what the old site published.
 * - 301 redirects from old URLs that no longer exist (old pages, Rank Math sitemaps, old images).
 * - One-time migration: /%postname%/ permalinks (the old site's URL format) and the SEO
 *   titles/descriptions from data/seo-migration.json.
 * - Google Analytics / Tag Manager, printed only on the live domain.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * SEO.
 */
final class AA_SEO {

	const MIGRATION_VERSION = 2;
	const LIVE_HOST         = 'alaseelservicesuae.com';

	/**
	 * Instance.
	 *
	 * @var AA_SEO|null
	 */
	private static $instance = null;

	/**
	 * Cached migration data.
	 *
	 * @var array|null
	 */
	private static $data = null;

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
		add_action( 'init', array( $this, 'register_meta' ) );
		add_action( 'admin_init', array( $this, 'maybe_migrate' ) );
		add_action( 'after_switch_theme', array( $this, 'maybe_migrate' ) );
		add_action( 'template_redirect', array( $this, 'redirect_old_urls' ), 0 );
		add_action( 'customize_register', array( $this, 'customizer' ) );
		add_action( 'wp_head', array( $this, 'print_tracking_head' ), 1 );
		add_action( 'wp_body_open', array( $this, 'print_tracking_body' ), 0 );

		// Users sitemap is not useful and exposes the admin login name.
		add_filter(
			'wp_sitemaps_add_provider',
			static function ( $provider, $name ) {
				return 'users' === $name ? false : $provider;
			},
			10,
			2
		);
		add_filter( 'wp_sitemaps_posts_query_args', array( $this, 'sitemap_exclude_noindex' ) );

		if ( is_admin() ) {
			add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
			add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 2 );
		}

		// Staging / any non-live domain: keep the whole site out of search engines.
		add_filter( 'wp_robots', array( $this, 'staging_robots' ), 999 );
		add_filter( 'rank_math/frontend/robots', array( $this, 'staging_rank_math_robots' ), 999 );
		add_action( 'send_headers', array( $this, 'staging_header' ) );

		// FAQPage schema from the FAQ cards on a page (printed whether or not an SEO plugin is active).
		add_action( 'wp_head', array( $this, 'print_faq_schema' ), 30 );

		// Head output: only while no SEO plugin is actually printing its own tags (checked per request).
		add_filter( 'pre_get_document_title', array( $this, 'document_title' ), 20 );
		add_filter( 'document_title_separator', array( $this, 'separator' ) );
		add_filter( 'wp_robots', array( $this, 'robots' ), 20 );
		add_action( 'wp_head', array( $this, 'print_head' ), 1 );

		// Hello Elementor prints its own description tag; ours (or the plugin's) replaces it.
		add_action(
			'wp',
			static function () {
				remove_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );
			}
		);
	}

	/* ---------------------------------------------------------------------
	 * Staging: never indexed
	 * ------------------------------------------------------------------- */

	/**
	 * Is this the live site? Any other host (the staging copy) is kept out of search engines.
	 */
	public static function is_live() {
		$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		return (bool) apply_filters( 'aa_is_live_site', in_array( $host, array( self::LIVE_HOST, 'www.' . self::LIVE_HOST ), true ) );
	}

	/**
	 * Core robots meta on staging.
	 *
	 * @param array $robots Robots.
	 */
	public function staging_robots( $robots ) {
		if ( self::is_live() ) {
			return $robots;
		}
		unset( $robots['index'], $robots['max-snippet'], $robots['max-video-preview'], $robots['max-image-preview'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		return $robots;
	}

	/**
	 * Rank Math robots meta on staging.
	 *
	 * @param array $robots Robots.
	 */
	public function staging_rank_math_robots( $robots ) {
		if ( self::is_live() ) {
			return $robots;
		}
		return array(
			'index'  => 'noindex',
			'follow' => 'nofollow',
		);
	}

	/**
	 * X-Robots-Tag header on staging (also covers images, PDFs and sitemaps).
	 */
	public function staging_header() {
		if ( ! self::is_live() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	}

	/* ---------------------------------------------------------------------
	 * FAQ schema
	 * ------------------------------------------------------------------- */

	/**
	 * Plain text from an Elementor setting value (plain string or a typed prop such as
	 * {"$$type":"string","value":"..."} / {"$$type":"html-v3","value":{"content":...}}).
	 *
	 * @param mixed $value Setting value.
	 */
	private static function setting_text( $value ) {
		if ( is_string( $value ) ) {
			return $value;
		}
		if ( ! is_array( $value ) ) {
			return '';
		}
		$out = array();
		foreach ( $value as $key => $item ) {
			if ( '$$type' === $key ) {
				continue;
			}
			$text = self::setting_text( $item );
			if ( '' !== $text ) {
				$out[] = $text;
			}
		}
		return implode( ' ', $out );
	}

	/**
	 * Question/answer pairs from FAQ cards named "FAQ n question" / "FAQ n answer" in the editor.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function faq_pairs( $post_id ) {
		if ( ! function_exists( 'aa_elementor_ready' ) || ! aa_elementor_ready() ) {
			return array();
		}
		$document = \Elementor\Plugin::instance()->documents->get( $post_id );
		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return array();
		}
		$found = array();
		$walk  = static function ( $elements ) use ( &$walk, &$found ) {
			foreach ( (array) $elements as $element ) {
				$name = '';
				foreach ( array( 'editor_settings', 'editorSettings' ) as $bag ) {
					foreach ( array( 'title', 'name' ) as $key ) {
						if ( '' === $name && ! empty( $element[ $bag ][ $key ] ) && is_string( $element[ $bag ][ $key ] ) ) {
							$name = $element[ $bag ][ $key ];
						}
					}
				}
				if ( $name && preg_match( '/^FAQ (\d+) (question|answer)$/i', trim( $name ), $m ) ) {
					$settings = isset( $element['settings'] ) ? (array) $element['settings'] : array();
					$raw      = isset( $settings['title'] ) ? $settings['title'] : ( isset( $settings['paragraph'] ) ? $settings['paragraph'] : '' );
					$text     = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( html_entity_decode( self::setting_text( $raw ), ENT_QUOTES, 'UTF-8' ) ) ) );
					if ( '' !== $text ) {
						$found[ (int) $m[1] ][ strtolower( $m[2] ) ] = $text;
					}
				}
				if ( ! empty( $element['elements'] ) ) {
					$walk( $element['elements'] );
				}
			}
		};
		$walk( $document->get_elements_data() );
		ksort( $found );
		$pairs = array();
		foreach ( $found as $pair ) {
			if ( ! empty( $pair['question'] ) && ! empty( $pair['answer'] ) ) {
				$pairs[] = $pair;
			}
		}
		return $pairs;
	}

	/**
	 * Print FAQPage JSON-LD.
	 */
	public function print_faq_schema() {
		if ( ! is_singular() ) {
			return;
		}
		$pairs = self::faq_pairs( get_queried_object_id() );
		if ( count( $pairs ) < 2 ) {
			return;
		}
		$items = array();
		foreach ( $pairs as $pair ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => $pair['question'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $pair['answer'],
				),
			);
		}
		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'@id'        => get_permalink() . '#faq',
			'mainEntity' => $items,
		);
		echo '<script type="application/ld+json" id="aa-faq-schema">' . str_replace( '</', '<\/', wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Is a dedicated SEO plugin active?
	 */
	public static function plugin_active() {
		return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
	}

	/**
	 * Is an SEO plugin printing the head tags on this request?
	 *
	 * Rank Math only prints once its setup is complete and its front end has loaded; until then
	 * (or if it is switched off) the theme keeps printing the tags, so there is never a gap.
	 */
	public static function plugin_handles_head() {
		static $handles = null;
		if ( null === $handles ) {
			if ( defined( 'RANK_MATH_VERSION' ) ) {
				$handles = (bool) has_action( 'rank_math/head' );
			} else {
				$handles = self::plugin_active();
			}
			$handles = (bool) apply_filters( 'aa_seo_plugin_handles_head', $handles );
		}
		return $handles;
	}

	/**
	 * Migration data from data/seo-migration.json.
	 */
	private static function data() {
		if ( null === self::$data ) {
			$file       = AA_THEME_DIR . '/data/seo-migration.json';
			$json       = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			self::$data = is_array( $json ) ? $json : array(
				'meta'      => array(),
				'redirects' => array(),
			);
		}
		return self::$data;
	}

	/* ---------------------------------------------------------------------
	 * Meta fields
	 * ------------------------------------------------------------------- */

	/**
	 * Register the SEO meta (Rank Math keys) for REST and the editor.
	 */
	public function register_meta() {
		$auth = static function ( $allowed, $meta_key, $post_id ) {
			return current_user_can( 'edit_post', $post_id );
		};
		foreach ( array( 'post', 'page' ) as $type ) {
			foreach ( array( 'rank_math_title', 'rank_math_description', 'rank_math_focus_keyword' ) as $key ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => 'sanitize_text_field',
						'auth_callback'     => $auth,
					)
				);
			}
			register_post_meta(
				$type,
				'rank_math_robots',
				array(
					'type'          => 'array',
					'single'        => true,
					'show_in_rest'  => array(
						'schema' => array(
							'type'  => 'array',
							'items' => array( 'type' => 'string' ),
						),
					),
					'auth_callback' => $auth,
				)
			);
		}
	}

	/**
	 * SEO box on posts and pages.
	 */
	public function add_meta_box() {
		foreach ( array( 'post', 'page' ) as $type ) {
			add_meta_box( 'aa-seo', __( 'SEO (Al Aseel)', 'al-aseel' ), array( $this, 'render_meta_box' ), $type, 'normal', 'low' );
		}
	}

	/**
	 * Meta box markup.
	 *
	 * @param WP_Post $post Post.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'aa_seo_save', 'aa_seo_nonce' );
		$title   = get_post_meta( $post->ID, 'rank_math_title', true );
		$desc    = get_post_meta( $post->ID, 'rank_math_description', true );
		$robots  = (array) get_post_meta( $post->ID, 'rank_math_robots', true );
		$noindex = in_array( 'noindex', $robots, true );
		if ( self::plugin_active() ) {
			echo '<p><em>' . esc_html__( 'An SEO plugin is active: it uses these same fields, so edit them in the plugin\'s panel.', 'al-aseel' ) . '</em></p>';
		}
		?>
		<p><label for="aa-seo-title"><strong><?php esc_html_e( 'SEO title', 'al-aseel' ); ?></strong></label><br>
		<input type="text" id="aa-seo-title" name="aa_seo_title" value="<?php echo esc_attr( $title ); ?>" class="widefat" placeholder="<?php echo esc_attr( get_the_title( $post ) . ' - ' . get_bloginfo( 'name' ) ); ?>">
		<span class="description"><?php esc_html_e( 'Shown in Google results and the browser tab. About 50–60 characters. Leave empty for "Page title - Site name".', 'al-aseel' ); ?></span></p>
		<p><label for="aa-seo-desc"><strong><?php esc_html_e( 'Meta description', 'al-aseel' ); ?></strong></label><br>
		<textarea id="aa-seo-desc" name="aa_seo_description" rows="3" class="widefat"><?php echo esc_textarea( $desc ); ?></textarea>
		<span class="description"><?php esc_html_e( 'About 120–160 characters. Leave empty to use the excerpt.', 'al-aseel' ); ?></span></p>
		<p><label><input type="checkbox" name="aa_seo_noindex" value="1" <?php checked( $noindex ); ?>> <?php esc_html_e( 'Hide from search engines (noindex)', 'al-aseel' ); ?></label></p>
		<?php
	}

	/**
	 * Save the meta box.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post.
	 */
	public function save_meta_box( $post_id, $post ) {
		if ( ! isset( $_POST['aa_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['aa_seo_nonce'] ), 'aa_seo_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$fields = array(
			'rank_math_title'       => isset( $_POST['aa_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_seo_title'] ) ) : '',
			'rank_math_description' => isset( $_POST['aa_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['aa_seo_description'] ) ) : '',
		);
		foreach ( $fields as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
		$robots = array_values( array_diff( (array) get_post_meta( $post_id, 'rank_math_robots', true ), array( 'noindex', 'index', '' ) ) );
		if ( ! empty( $_POST['aa_seo_noindex'] ) ) {
			$robots[] = 'noindex';
		}
		if ( $robots ) {
			update_post_meta( $post_id, 'rank_math_robots', $robots );
		} else {
			delete_post_meta( $post_id, 'rank_math_robots' );
		}
	}

	/* ---------------------------------------------------------------------
	 * One-time migration
	 * ------------------------------------------------------------------- */

	/**
	 * Apply permalinks and the old SEO titles/descriptions once per migration version.
	 */
	public function maybe_migrate() {
		if ( (int) get_option( 'aa_seo_migration', 0 ) >= self::MIGRATION_VERSION || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Old site used /post-name/ URLs; keep them so every indexed post URL still works.
		if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			flush_rewrite_rules( true );
		}

		foreach ( self::data()['meta'] as $key => $values ) {
			$post_id = self::resolve_key( $key );
			if ( ! $post_id ) {
				continue;
			}
			foreach ( array(
				'title'       => 'rank_math_title',
				'description' => 'rank_math_description',
			) as $field => $meta_key ) {
				// Never overwrite something already edited on the new site.
				if ( ! empty( $values[ $field ] ) && '' === (string) get_post_meta( $post_id, $meta_key, true ) ) {
					update_post_meta( $post_id, $meta_key, sanitize_text_field( $values[ $field ] ) );
				}
			}
		}
		update_option( 'aa_seo_migration', self::MIGRATION_VERSION );
	}

	/**
	 * "front", "page:slug" or "post:slug" to a post ID.
	 *
	 * @param string $key Key.
	 */
	private static function resolve_key( $key ) {
		if ( 'front' === $key ) {
			return (int) get_option( 'page_on_front' );
		}
		list( $type, $slug ) = array_pad( explode( ':', $key, 2 ), 2, '' );
		$found               = get_posts(
			array(
				'name'             => $slug,
				'post_type'        => $type,
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		return $found ? (int) $found[0] : 0;
	}

	/* ---------------------------------------------------------------------
	 * Redirects
	 * ------------------------------------------------------------------- */

	/**
	 * 301 old URLs that now 404 to their new home.
	 */
	public function redirect_old_urls() {
		if ( ! is_404() ) {
			return;
		}
		$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$path    = (string) wp_parse_url( $request, PHP_URL_PATH );
		$base    = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
		if ( $base && 0 === strpos( $path, $base ) ) {
			$path = substr( $path, strlen( $base ) );
		}
		$path = rawurldecode( $path );
		if ( '' === $path ) {
			return;
		}

		$map        = self::data()['redirects'];
		$candidates = array( $path, strtolower( $path ) );
		if ( ! preg_match( '/\.[a-z0-9]{2,4}$/i', $path ) ) {
			$candidates[] = trailingslashit( strtolower( $path ) );
		}
		foreach ( $candidates as $candidate ) {
			if ( isset( $map[ $candidate ] ) ) {
				wp_safe_redirect( home_url( $map[ $candidate ] ), 301, 'Al Aseel migration' );
				exit;
			}
		}
	}

	/* ---------------------------------------------------------------------
	 * Head output (only without an SEO plugin)
	 * ------------------------------------------------------------------- */

	/**
	 * Post whose SEO fields describe the current request, if any.
	 */
	private static function current_post_id() {
		if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
			return (int) get_option( 'page_on_front' );
		}
		if ( is_home() && get_option( 'page_for_posts' ) ) {
			return is_paged() ? 0 : (int) get_option( 'page_for_posts' );
		}
		if ( is_singular() ) {
			return (int) get_queried_object_id();
		}
		return 0;
	}

	/**
	 * Replace Rank Math style variables.
	 *
	 * @param string $text    Text.
	 * @param int    $post_id Post ID.
	 */
	private static function vars( $text, $post_id ) {
		return trim(
			strtr(
				$text,
				array(
					'%title%'    => $post_id ? get_the_title( $post_id ) : '',
					'%sitename%' => get_bloginfo( 'name' ),
					'%sitedesc%' => get_bloginfo( 'description' ),
					'%sep%'      => '-',
					'%page%'     => '',
				)
			)
		);
	}

	/**
	 * Separator.
	 */
	public function separator( $sep = '-' ) {
		return self::plugin_handles_head() ? $sep : '-';
	}

	/**
	 * Document title.
	 *
	 * @param string $title Title.
	 */
	public function document_title( $title ) {
		if ( self::plugin_handles_head() ) {
			return $title;
		}
		$post_id = self::current_post_id();
		if ( $post_id ) {
			$custom = (string) get_post_meta( $post_id, 'rank_math_title', true );
			if ( '' !== $custom ) {
				return wp_strip_all_tags( self::vars( $custom, $post_id ) );
			}
		}
		return $title;
	}

	/**
	 * Robots directives, as on the old site.
	 *
	 * @param array $robots Robots.
	 */
	public function robots( $robots ) {
		if ( self::plugin_handles_head() || ! get_option( 'blog_public' ) ) {
			return $robots; // WordPress already sends noindex.
		}
		$post_id = self::current_post_id();
		$noindex = $post_id && in_array( 'noindex', (array) get_post_meta( $post_id, 'rank_math_robots', true ), true );
		if ( $noindex || ! empty( $robots['noindex'] ) || is_search() || is_404() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			return $robots;
		}
		$robots['index']             = true;
		$robots['follow']            = true;
		$robots['max-snippet']       = '-1';
		$robots['max-video-preview'] = '-1';
		$robots['max-image-preview'] = 'large';
		return $robots;
	}

	/**
	 * Meta description for the current request.
	 */
	private static function description() {
		$post_id = self::current_post_id();
		$desc    = '';
		if ( $post_id ) {
			$desc = (string) get_post_meta( $post_id, 'rank_math_description', true );
			if ( '' === $desc && ! ( is_front_page() || is_home() ) ) {
				$post = get_post( $post_id );
				$desc = $post->post_excerpt ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '' );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$desc = term_description();
		}
		if ( '' === trim( wp_strip_all_tags( $desc ) ) && ( is_front_page() || is_home() ) ) {
			$desc = get_bloginfo( 'description' );
		}
		$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( self::vars( $desc, $post_id ) ) ) );
		return mb_strlen( $desc ) > 300 ? mb_substr( $desc, 0, 297 ) . '…' : $desc;
	}

	/**
	 * Canonical URL for non-singular views (WordPress prints singular canonicals itself).
	 */
	private static function canonical() {
		if ( is_singular() || is_404() || is_search() ) {
			return wp_get_canonical_url();
		}
		$url = '';
		if ( is_front_page() ) {
			$url = home_url( '/' );
		} elseif ( is_home() ) {
			$url = get_permalink( (int) get_option( 'page_for_posts' ) );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$url = get_term_link( get_queried_object() );
		} elseif ( is_author() ) {
			$url = get_author_posts_url( get_queried_object_id() );
		}
		if ( $url && ! is_wp_error( $url ) && is_paged() ) {
			$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . get_query_var( 'paged' ), 'paged' );
		}
		return is_wp_error( $url ) ? '' : $url;
	}

	/**
	 * Image for social cards.
	 */
	private static function social_image() {
		$post_id = self::current_post_id();
		if ( $post_id && has_post_thumbnail( $post_id ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'full' );
			if ( $img ) {
				return $img;
			}
		}
		$logo = get_theme_mod( 'custom_logo' );
		if ( $logo ) {
			$img = wp_get_attachment_image_src( $logo, 'full' );
			if ( $img ) {
				return $img;
			}
		}
		return array( aa_asset( 'img/logo.png' ), 0, 0 );
	}

	/**
	 * Description, canonical, Open Graph, Twitter and JSON-LD.
	 */
	public function print_head() {
		if ( self::plugin_handles_head() ) {
			return;
		}
		$desc    = self::description();
		$title   = wp_get_document_title();
		$is_post = is_singular( 'post' );
		$url     = self::canonical();
		$img     = self::social_image();

		echo "\n<!-- Al Aseel SEO -->\n";
		if ( $desc ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
		}
		if ( $url && ! is_singular() ) {
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
		}
		$og = array(
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'og:type'        => $is_post ? 'article' : 'website',
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url,
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:image'       => $img[0],
		);
		if ( ! empty( $img[1] ) ) {
			$og['og:image:width']  = $img[1];
			$og['og:image:height'] = $img[2];
		}
		if ( $is_post ) {
			$og['article:published_time'] = get_the_date( 'c' );
			$og['article:modified_time']  = get_the_modified_date( 'c' );
			$cats                         = get_the_category();
			if ( $cats ) {
				$og['article:section'] = $cats[0]->name;
			}
		}
		foreach ( $og as $property => $content ) {
			if ( '' !== (string) $content ) {
				printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
			}
		}
		printf( "<meta name=\"twitter:card\" content=\"summary_large_image\">\n<meta name=\"twitter:title\" content=\"%s\">\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( "<meta name=\"twitter:description\" content=\"%s\">\n", esc_attr( $desc ) );
		}
		printf( "<meta name=\"twitter:image\" content=\"%s\">\n", esc_url( $img[0] ) );

		$schema = wp_json_encode( self::schema( $title, $desc, $url, $img ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		echo '<script type="application/ld+json">' . str_replace( '</', '<\/', $schema ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo "<!-- /Al Aseel SEO -->\n";
	}

	/**
	 * schema.org graph.
	 *
	 * @param string $title Title.
	 * @param string $desc  Description.
	 * @param string $url   Canonical URL.
	 * @param array  $img   Image src array.
	 */
	private static function schema( $title, $desc, $url, $img ) {
		$home    = home_url( '/' );
		$org_id  = $home . '#organization';
		$site_id = $home . '#website';
		$address = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '25th St',
			'addressLocality' => 'Umm Ramool',
			'addressRegion'   => 'Dubai',
			'postalCode'      => '440575',
			'addressCountry'  => 'AE',
		);
		$graph   = array(
			array(
				'@type'     => array( 'LocalBusiness', 'Organization' ),
				'@id'       => $org_id,
				'name'      => get_bloginfo( 'name' ),
				'url'       => $home,
				'email'     => aa_contact( 'email' ),
				'telephone' => aa_contact( 'mobile_raw' ),
				'logo'      => aa_asset( 'img/logo.png' ),
				'image'     => aa_asset( 'img/logo.png' ),
				'address'   => $address,
				'geo'       => array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => '25.2374289',
					'longitude' => '55.3725467',
				),
				'hasMap'    => 'https://maps.app.goo.gl/TCTGeRnChYoW523Z8',
				'areaServed' => array( 'Dubai', 'Sharjah' ),
				'sameAs'    => apply_filters(
					'aa_seo_same_as',
					array(
						'https://www.facebook.com/AlaseelService/',
						'https://www.instagram.com/alaseelservices/',
						'https://www.linkedin.com/company/al-aseel-services/about/',
						'https://www.facebook.com/Al.AseelCBPC/',
					)
				),
				'hasCredential' => array(
					'@type'              => 'EducationalOccupationalCredential',
					'credentialCategory' => 'license',
					'name'               => 'Dubai Municipality trade licence',
					'identifier'         => aa_contact( 'license_no' ),
					'recognizedBy'       => array(
						'@type' => 'GovernmentOrganization',
						'name'  => 'Dubai Municipality',
					),
				),
				'contactPoint' => array(
					'@type'       => 'ContactPoint',
					'telephone'   => aa_contact( 'mobile_raw' ),
					'contactType' => 'customer support',
				),
			),
			array(
				'@type'           => 'WebSite',
				'@id'             => $site_id,
				'url'             => $home,
				'name'            => get_bloginfo( 'name' ),
				'alternateName'   => 'Al Aseel Services',
				'publisher'       => array( '@id' => $org_id ),
				'inLanguage'      => get_bloginfo( 'language' ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => $home . '?s={search_term_string}',
					'query-input' => 'required name=search_term_string',
				),
			),
		);

		if ( ! $url || is_404() || is_search() ) {
			return array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			);
		}

		$page = array(
			'@type'      => is_singular() || is_front_page() ? 'WebPage' : 'CollectionPage',
			'@id'        => $url . '#webpage',
			'url'        => $url,
			'name'       => $title,
			'isPartOf'   => array( '@id' => $site_id ),
			'about'      => array( '@id' => $org_id ),
			'inLanguage' => get_bloginfo( 'language' ),
		);
		if ( $desc ) {
			$page['description'] = $desc;
		}
		if ( is_singular() ) {
			$page['datePublished'] = get_the_date( 'c' );
			$page['dateModified']  = get_the_modified_date( 'c' );
		}

		// Breadcrumbs.
		if ( ! is_front_page() ) {
			$crumbs = array( array( get_bloginfo( 'name' ), $home ) );
			if ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
				$blog     = (int) get_option( 'page_for_posts' );
				$crumbs[] = array( get_the_title( $blog ), get_permalink( $blog ) );
			}
			if ( is_singular() ) {
				$crumbs[] = array( get_the_title(), $url );
			} else {
				$crumbs[] = array( wp_strip_all_tags( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : get_the_archive_title() ), $url );
			}
			$items = array();
			foreach ( $crumbs as $i => $crumb ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => $crumb[0],
					'item'     => $crumb[1],
				);
			}
			$graph[]              = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => $items,
			);
			$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
		}
		$graph[] = $page;

		if ( is_singular( 'post' ) ) {
			$post    = get_queried_object();
			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $post ),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Organization',
					'@id'   => $org_id,
					'name'  => get_bloginfo( 'name' ),
				),
				'publisher'        => array( '@id' => $org_id ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
				'isPartOf'         => array( '@id' => $url . '#webpage' ),
				'inLanguage'       => get_bloginfo( 'language' ),
			);
			if ( $desc ) {
				$article['description'] = $desc;
			}
			if ( has_post_thumbnail( $post ) ) {
				$article['image'] = array(
					'@type'  => 'ImageObject',
					'url'    => $img[0],
					'width'  => $img[1],
					'height' => $img[2],
				);
			}
			$cats = get_the_category( $post->ID );
			if ( $cats ) {
				$article['articleSection'] = $cats[0]->name;
			}
			$graph[] = $article;
		}

		return array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		);
	}

	/**
	 * Leave noindexed posts out of the XML sitemap.
	 *
	 * @param array $args Query args.
	 */
	public function sitemap_exclude_noindex( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'OR',
			array(
				'key'     => 'rank_math_robots',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => 'rank_math_robots',
				'value'   => '"noindex"',
				'compare' => 'NOT LIKE',
			),
		);
		return $args;
	}

	/* ---------------------------------------------------------------------
	 * Analytics / Tag Manager
	 * ------------------------------------------------------------------- */

	/**
	 * Customizer fields for the tracking IDs.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer( $wp_customize ) {
		$wp_customize->add_section(
			'aa_tracking',
			array(
				'title'       => __( 'Analytics & Tag Manager', 'al-aseel' ),
				'description' => sprintf(
					/* translators: %s: live domain. */
					__( 'Carried over from the old website. Tags are only printed on %s, so the staging site does not send visits to your reports.', 'al-aseel' ),
					self::LIVE_HOST
				),
				'priority'    => 160,
			)
		);
		$fields = array(
			'aa_ga_id'   => array( __( 'Google Analytics 4 measurement ID', 'al-aseel' ), 'G-6HWGN5X8WS' ),
			'aa_gtm_ids' => array( __( 'Google Tag Manager container IDs (comma separated)', 'al-aseel' ), 'GTM-MXKJ9M6, GTM-K8KDK2Z' ),
		);
		foreach ( $fields as $id => $field ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $field[1],
					'sanitize_callback' => array( __CLASS__, 'sanitize_ids' ),
				)
			);
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $field[0],
					'section' => 'aa_tracking',
					'type'    => 'text',
				)
			);
		}
	}

	/**
	 * Keep only tag ID characters.
	 *
	 * @param string $value Value.
	 */
	public static function sanitize_ids( $value ) {
		return preg_replace( '/[^A-Z0-9,\- ]/', '', strtoupper( (string) $value ) );
	}

	/**
	 * Print tracking only on the live domain, and never for logged-in editors.
	 */
	private static function tracking_enabled() {
		$host    = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$enabled = in_array( $host, array( self::LIVE_HOST, 'www.' . self::LIVE_HOST ), true ) && ! current_user_can( 'edit_posts' ) && ! is_customize_preview();
		return (bool) apply_filters( 'aa_tracking_enabled', $enabled );
	}

	/**
	 * GTM container IDs.
	 */
	private static function gtm_ids() {
		$ids = array_filter( array_map( 'trim', explode( ',', (string) get_theme_mod( 'aa_gtm_ids', 'GTM-MXKJ9M6, GTM-K8KDK2Z' ) ) ) );
		return array_values(
			array_filter(
				$ids,
				static function ( $id ) {
					return (bool) preg_match( '/^GTM-[A-Z0-9]+$/', $id );
				}
			)
		);
	}

	/**
	 * GA4 and GTM head snippets.
	 */
	public function print_tracking_head() {
		if ( ! self::tracking_enabled() ) {
			return;
		}
		$ga = (string) get_theme_mod( 'aa_ga_id', 'G-6HWGN5X8WS' );
		if ( preg_match( '/^G-[A-Z0-9]+$/', $ga ) ) {
			printf(
				"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%1\$s');</script>\n",
				esc_attr( $ga )
			);
		}
		foreach ( self::gtm_ids() as $id ) {
			printf(
				"<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n",
				esc_js( $id )
			);
		}
	}

	/**
	 * GTM noscript fallback.
	 */
	public function print_tracking_body() {
		if ( ! self::tracking_enabled() ) {
			return;
		}
		foreach ( self::gtm_ids() as $id ) {
			printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>', esc_attr( $id ) );
		}
	}
}
