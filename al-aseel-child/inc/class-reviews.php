<?php
/**
 * Customer reviews (copied from the company's Google Business Profile).
 *
 * - "Reviews" in wp-admin: one entry per review (reviewer name as the title, review text as the
 *   content, star rating, date and source in the box below).
 * - Overall Google rating, review count and profile link in Appearance → Customize → Reviews.
 * - [aa_reviews] shows the section; it prints nothing until at least one review is published,
 *   so it can sit on pages before reviews are added.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reviews.
 */
final class AA_Reviews {

	const POST_TYPE = 'aa_review';

	/**
	 * Instance.
	 *
	 * @var AA_Reviews|null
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
		add_action( 'init', array( $this, 'register' ) );
		add_shortcode( 'aa_reviews', array( $this, 'shortcode' ) );
		add_filter( 'elementor/frontend/the_content', array( $this, 'expand_in_elementor' ) );
		add_action( 'customize_register', array( $this, 'customizer' ) );
		add_action( 'aa_before_footer', array( $this, 'footer_band' ) );
		if ( is_admin() ) {
			add_action( 'add_meta_boxes', array( $this, 'meta_box' ) );
			add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save' ), 10, 2 );
			add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
			add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'column' ), 10, 2 );
		}
	}

	/**
	 * Post type.
	 */
	public function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array(
					'name'          => __( 'Reviews', 'al-aseel' ),
					'singular_name' => __( 'Review', 'al-aseel' ),
					'add_new_item'  => __( 'Add review', 'al-aseel' ),
					'edit_item'     => __( 'Edit review', 'al-aseel' ),
					'title_placeholder' => __( 'Reviewer name', 'al-aseel' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_menu'  => true,
				'show_in_rest'  => true,
				'menu_position' => 27,
				'menu_icon'     => 'dashicons-star-filled',
				'supports'      => array( 'title', 'editor', 'page-attributes' ),
			)
		);
		foreach ( array( 'aa_rating' => 'integer', 'aa_review_date' => 'string', 'aa_review_source' => 'string' ) as $key => $type ) {
			register_post_meta(
				self::POST_TYPE,
				$key,
				array(
					'type'          => $type,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}

	/**
	 * Admin box.
	 */
	public function meta_box() {
		add_meta_box(
			'aa-review',
			__( 'Review details', 'al-aseel' ),
			function ( $post ) {
				wp_nonce_field( 'aa_review_save', 'aa_review_nonce' );
				$saved  = get_post_meta( $post->ID, 'aa_rating', true );
				$rating = '' === $saved ? 5 : (int) $saved;
				$date   = (string) get_post_meta( $post->ID, 'aa_review_date', true );
				$source = (string) get_post_meta( $post->ID, 'aa_review_source', true );
				?>
				<p><label><strong><?php esc_html_e( 'Star rating', 'al-aseel' ); ?></strong><br>
					<select name="aa_rating">
						<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
							<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $rating, $i ); ?>><?php echo esc_html( str_repeat( '★', $i ) . ' (' . $i . ')' ); ?></option>
						<?php endfor; ?>
						<option value="0" <?php selected( $rating, 0 ); ?>><?php esc_html_e( 'Don’t show stars', 'al-aseel' ); ?></option>
					</select></label></p>
				<p><label><strong><?php esc_html_e( 'When it was posted', 'al-aseel' ); ?></strong><br>
					<input type="text" name="aa_review_date" value="<?php echo esc_attr( $date ); ?>" placeholder="<?php esc_attr_e( 'e.g. March 2026 or 2 months ago', 'al-aseel' ); ?>" class="regular-text"></label></p>
				<p><label><strong><?php esc_html_e( 'Location or note (optional)', 'al-aseel' ); ?></strong><br>
					<input type="text" name="aa_review_source" value="<?php echo esc_attr( $source ); ?>" placeholder="<?php esc_attr_e( 'Optional, e.g. Dubai Marina or Villa owner', 'al-aseel' ); ?>" class="regular-text"></label></p>
				<p class="description"><?php esc_html_e( 'Use the customer’s own words. Put the review text in the main editor and the customer’s name as the title. Use "Order" (Page attributes) to choose which reviews show first.', 'al-aseel' ); ?></p>
				<?php
			},
			self::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Save the box.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post.
	 */
	public function save( $post_id, $post ) {
		if ( ! isset( $_POST['aa_review_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['aa_review_nonce'] ), 'aa_review_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$rating = isset( $_POST['aa_rating'] ) ? max( 0, min( 5, (int) $_POST['aa_rating'] ) ) : 5;
		update_post_meta( $post_id, 'aa_rating', $rating );
		update_post_meta( $post_id, 'aa_review_date', isset( $_POST['aa_review_date'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_review_date'] ) ) : '' );
		update_post_meta( $post_id, 'aa_review_source', isset( $_POST['aa_review_source'] ) ? sanitize_text_field( wp_unslash( $_POST['aa_review_source'] ) ) : '' );
	}

	/**
	 * Admin list columns.
	 *
	 * @param array $columns Columns.
	 */
	public function columns( $columns ) {
		$columns['aa_rating'] = __( 'Rating', 'al-aseel' );
		return $columns;
	}

	/**
	 * Admin list column value.
	 *
	 * @param string $column  Column.
	 * @param int    $post_id Post ID.
	 */
	public function column( $column, $post_id ) {
		if ( 'aa_rating' === $column ) {
			$stars = (int) get_post_meta( $post_id, 'aa_rating', true );
			echo esc_html( $stars ? str_repeat( '★', $stars ) : '—' );
		}
	}

	/**
	 * Customizer: overall Google rating and profile link.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer( $wp_customize ) {
		$wp_customize->add_section(
			'aa_reviews',
			array(
				'title'       => __( 'Reviews', 'al-aseel' ),
				'description' => __( 'Overall rating and review count shown above the reviews (leave empty to hide). The link is used for the "Read more reviews" button.', 'al-aseel' ),
				'priority'    => 161,
			)
		);
		$wp_customize->add_setting( 'aa_reviews_band', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$wp_customize->add_control( 'aa_reviews_band', array( 'label' => __( 'Show reviews above the footer on every page', 'al-aseel' ), 'section' => 'aa_reviews', 'type' => 'checkbox' ) );
		$fields = array(
			'aa_google_rating'  => array( __( 'Average rating (e.g. 4.9)', 'al-aseel' ), 'sanitize_text_field' ),
			'aa_google_count'   => array( __( 'Number of reviews', 'al-aseel' ), 'absint' ),
			'aa_google_profile' => array( __( 'Link for "Read more reviews" (optional)', 'al-aseel' ), 'esc_url_raw' ),
		);
		foreach ( $fields as $id => $field ) {
			$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => $field[1] ) );
			$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'aa_reviews', 'type' => 'aa_google_profile' === $id ? 'url' : 'text' ) );
		}
	}

	/**
	 * Reviews band above the footer on every page (hidden until reviews exist).
	 */
	public function footer_band() {
		if ( ! get_theme_mod( 'aa_reviews_band', true ) || is_404() || is_search() ) {
			return;
		}
		echo '<div class="aa-reviews-band">' . $this->shortcode( array( 'limit' => 9, 'layout' => 'slider' ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Expand [aa_reviews] in Elementor output (only our tag).
	 *
	 * @param string $content HTML.
	 */
	public function expand_in_elementor( $content ) {
		if ( false === strpos( $content, '[aa_reviews' ) ) {
			return $content;
		}
		return preg_replace_callback(
			'/\[aa_reviews([^\]]*)\]/',
			function ( $m ) {
				return $this->shortcode( shortcode_parse_atts( trim( $m[1] ) ) );
			},
			$content
		);
	}

	/**
	 * Stars markup.
	 *
	 * @param float $rating Rating.
	 */
	private static function stars( $rating ) {
		$full = (int) round( $rating );
		$html = '<span class="aa-stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( '%s out of 5 stars', 'al-aseel' ), $rating ) ) . '">';
		for ( $i = 1; $i <= 5; $i++ ) {
			$html .= '<span class="aa-star' . ( $i <= $full ? ' is-on' : '' ) . '" aria-hidden="true">★</span>';
		}
		return $html . '</span>';
	}

	/**
	 * [aa_reviews limit="6" title="..."]
	 *
	 * @param array|string $atts Attributes.
	 */
	public function shortcode( $atts ) {
		$atts    = shortcode_atts(
			array(
				'limit'  => 6,
				'title'  => __( 'What our customers say', 'al-aseel' ),
				'layout' => 'grid',
			),
			is_array( $atts ) ? $atts : array(),
			'aa_reviews'
		);
		$reviews = get_posts(
			array(
				'post_type'        => self::POST_TYPE,
				'post_status'      => 'publish',
				'numberposts'      => max( 1, (int) $atts['limit'] ),
				'orderby'          => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'suppress_filters' => true,
			)
		);
		if ( ! $reviews ) {
			return '';
		}
		$rating  = (string) get_theme_mod( 'aa_google_rating', '' );
		$count   = (int) get_theme_mod( 'aa_google_count', 0 );
		$profile = (string) get_theme_mod( 'aa_google_profile', '' );

		ob_start();
		?>
		<?php $slider = 'slider' === $atts['layout']; ?>
		<section class="aa-reviews<?php echo $slider ? ' aa-reviews--slider' : ''; ?>" aria-labelledby="aa-reviews-title" <?php echo $slider ? 'data-aa-reviews-slider' : ''; ?>>
			<div class="aa-reviews__head">
				<div>
					<p class="aa-reviews__eyebrow"><?php esc_html_e( 'Customer reviews', 'al-aseel' ); ?></p>
					<h2 class="aa-reviews__title" id="aa-reviews-title"><?php echo esc_html( $atts['title'] ); ?></h2>
				</div>
				<?php if ( '' !== $rating ) : ?>
					<div class="aa-reviews__summary">
						<span class="aa-reviews__score"><?php echo esc_html( $rating ); ?></span>
						<span class="aa-reviews__meta">
							<?php echo self::stars( (float) $rating ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>
							<?php
							echo esc_html(
								$count
									? sprintf( /* translators: %d: number of reviews */ _n( 'Based on %d review', 'Based on %d reviews', $count, 'al-aseel' ), $count )
									: __( 'Average customer rating', 'al-aseel' )
							);
							?>
							</span>
						</span>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $slider ) : ?>
				<div class="aa-reviews__nav">
					<button type="button" class="aa-reviews__arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous reviews', 'al-aseel' ); ?>">&#8249;</button>
					<button type="button" class="aa-reviews__arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next reviews', 'al-aseel' ); ?>">&#8250;</button>
				</div>
			<?php endif; ?>
			<div class="aa-reviews__grid" tabindex="<?php echo $slider ? '0' : '-1'; ?>">
				<?php foreach ( $reviews as $review ) : ?>
					<?php
					$stars  = (int) get_post_meta( $review->ID, 'aa_rating', true );
					$date   = (string) get_post_meta( $review->ID, 'aa_review_date', true );
					$source = (string) get_post_meta( $review->ID, 'aa_review_source', true );
					$name   = get_the_title( $review );
					?>
					<figure class="aa-review">
						<?php if ( $stars > 0 ) : ?>
							<?php echo self::stars( $stars ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span class="aa-review__quote" aria-hidden="true">&ldquo;</span>
						<?php endif; ?>
						<blockquote class="aa-review__text"><?php echo wp_kses_post( wpautop( $review->post_content ) ); ?></blockquote>
						<figcaption class="aa-review__by">
							<span class="aa-review__avatar" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) : strtoupper( substr( $name, 0, 1 ) ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $name ); ?></strong>
								<?php $meta = implode( ' · ', array_filter( array( $source, $date ) ) ); ?>
								<?php if ( $meta ) : ?><span class="aa-review__meta"><?php echo esc_html( $meta ); ?></span><?php endif; ?>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
			<?php if ( $profile ) : ?>
				<p class="aa-reviews__more"><a class="aa-btn aa-btn--outline" href="<?php echo esc_url( $profile ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read more reviews', 'al-aseel' ); ?> <span aria-hidden="true">→</span></a></p>
			<?php endif; ?>
		</section>
		<?php
		return (string) ob_get_clean();
	}
}
