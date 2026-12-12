<?php
/**
 * Small helpers shared by the theme.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Elementor is loaded.
 */
function aa_elementor_ready() {
	return did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' );
}

/**
 * Business contact details, used by the coded fallback header/footer.
 * The Elementor header/footer hold their own (editable) copies.
 *
 * @param string $key Detail key.
 * @return string
 */
function aa_contact( $key ) {
	$details = apply_filters(
		'aa_contact_details',
		array(
			'company'        => 'Al Aseel Building Cleaning Services',
			'license'        => __( 'Licensed by Dubai Municipality · License No. 668121', 'al-aseel' ),
			'license_no'     => '668121',
			'email'          => 'alaseelservicesuae@gmail.com',
			'mobile'         => '+971 52 777 3198',
			'mobile_raw'     => '+971527773198',
			'whatsapp_raw'   => '971527773198',
			'landline'       => '+971 4 273 7473',
			'landline_raw'   => '+97142737473',
			'address'        => 'Umm Ramool, Dubai, UAE',
			'po_box'         => 'P.O. Box 440575',
			'tagline'        => __( 'Bird control and pest control specialists serving homes and businesses in Dubai since 2012.', 'al-aseel' ),
			'inspection_url' => home_url( '/contact-us/#free-inspection' ),
		)
	);
	return isset( $details[ $key ] ) ? $details[ $key ] : '';
}

/**
 * URL of a bundled asset.
 *
 * @param string $path Path relative to /assets.
 */
function aa_asset( $path ) {
	return AA_THEME_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * [aa_year] shortcode: the current year, for copyright lines.
 */
add_shortcode(
	'aa_year',
	static function () {
		return esc_html( wp_date( 'Y' ) );
	}
);

/**
 * Theme option getter (stored as one array).
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function aa_option( $key, $default = null ) {
	$opts = get_option( 'aa_theme_options', array() );
	return isset( $opts[ $key ] ) ? $opts[ $key ] : $default;
}

/**
 * Default menu structure (used to seed the menu and when no menu is assigned).
 */
function aa_default_menu_items() {
	return array(
		array( 'title' => __( 'Home', 'al-aseel' ), 'url' => '/' ),
		array( 'title' => __( 'About Us', 'al-aseel' ), 'url' => '/about-us/' ),
		array(
			'title'    => __( 'Bird Control', 'al-aseel' ),
			'url'      => '/birds/',
			'children' => array(
				array( 'title' => __( 'Bird Net Installation', 'al-aseel' ), 'url' => '/pigeon-net-for-balcony-in-dubai-uae/' ),
				array( 'title' => __( 'Bird Spikes Installation', 'al-aseel' ), 'url' => '/bird-spikes-installation/' ),
				array( 'title' => __( 'Bird Wire System', 'al-aseel' ), 'url' => '/bird-wire-system/' ),
			),
		),
		array(
			'title'    => __( 'Pest Control', 'al-aseel' ),
			'url'      => '/pest-control/',
			'children' => array(
				array( 'title' => __( 'General Pest Control', 'al-aseel' ), 'url' => '/pest-control/' ),
				array( 'title' => __( 'Anti Termite', 'al-aseel' ), 'url' => '/anti-termite-control-dubai/' ),
				array( 'title' => __( 'Cockroach Control', 'al-aseel' ), 'url' => '/cockroach-control/' ),
				array( 'title' => __( 'Sanitization & Disinfectant', 'al-aseel' ), 'url' => '/sanitization-and-disinfectant/' ),
			),
		),
		array( 'title' => __( 'Products', 'al-aseel' ), 'url' => '/products/' ),
		array( 'title' => __( 'Gallery', 'al-aseel' ), 'url' => '/gallery/' ),
		array( 'title' => __( 'Blog', 'al-aseel' ), 'url' => '/blog/' ),
		array( 'title' => __( 'Contact Us', 'al-aseel' ), 'url' => '/contact-us/' ),
	);
}

/**
 * Fallback for wp_nav_menu when no menu exists: prints the default structure.
 *
 * @param array $args wp_nav_menu args.
 */
function aa_menu_fallback( $args ) {
	$current = trailingslashit( strtok( home_url( add_query_arg( array() ) ), '?' ) );
	$walk    = static function ( $items, $is_sub = false ) use ( &$walk, $current ) {
		$out = $is_sub ? '<ul class="sub-menu">' : '';
		foreach ( $items as $item ) {
			$url     = home_url( $item['url'] );
			$classes = array( 'menu-item' );
			if ( ! empty( $item['children'] ) ) {
				$classes[] = 'menu-item-has-children';
			}
			if ( trailingslashit( $url ) === $current ) {
				$classes[] = 'current-menu-item';
			}
			$out .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '"><a href="' . esc_url( $url ) . '">' . esc_html( $item['title'] ) . '</a>';
			if ( ! empty( $item['children'] ) ) {
				$out .= $walk( $item['children'], true );
			}
			$out .= '</li>';
		}
		return $out . ( $is_sub ? '</ul>' : '' );
	};
	$html = '<ul class="' . esc_attr( $args['menu_class'] ) . '">' . $walk( aa_default_menu_items() ) . '</ul>';
	if ( ! empty( $args['echo'] ) ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return null;
	}
	return $html;
}

/**
 * Responsive navigation markup: desktop menu + toggle + off-canvas panel.
 * Shared by the "Al Aseel Nav Menu" Elementor widget and the coded fallback header.
 *
 * @param array $args {
 *     @type int|string $menu        Menu ID, or '' to use the "aa-primary" location.
 *     @type string     $breakpoint  'tablet' or 'mobile': width at which the toggle replaces the menu.
 *     @type string     $logo        Logo URL for the off-canvas panel ('' to hide).
 *     @type string     $cta_text    Off-canvas button text ('' to hide).
 *     @type string     $cta_url     Off-canvas button URL.
 *     @type string     $phone       Off-canvas phone text ('' to hide).
 *     @type string     $phone_url   Off-canvas phone link.
 *     @type string     $label       Accessible label for the navigation.
 * }
 */
function aa_nav_markup( $args = array() ) {
	static $count = 0;
	++$count;

	$args = wp_parse_args(
		$args,
		array(
			'menu'       => '',
			'breakpoint' => 'tablet',
			'logo'       => aa_asset( 'img/logo.png' ),
			'cta_text'   => __( 'Book a Free Inspection', 'al-aseel' ),
			'cta_url'    => aa_contact( 'inspection_url' ),
			'phone'      => aa_contact( 'mobile' ),
			'phone_url'  => 'tel:' . aa_contact( 'mobile_raw' ),
			'label'      => __( 'Main menu', 'al-aseel' ),
		)
	);

	$menu_args = array(
		'container'   => false,
		'depth'       => 2,
		'echo'        => false,
		'fallback_cb' => 'aa_menu_fallback',
	);
	if ( $args['menu'] ) {
		$menu_args['menu'] = $args['menu'];
	} else {
		$menu_args['theme_location'] = 'aa-primary';
	}

	$panel_id = 'aa-offcanvas-' . $count;
	$desktop  = wp_nav_menu( array_merge( $menu_args, array( 'menu_class' => 'aa-menu', 'menu_id' => 'aa-menu-' . $count ) ) );
	$mobile   = wp_nav_menu( array_merge( $menu_args, array( 'menu_class' => 'aa-mobile-menu', 'menu_id' => 'aa-mobile-menu-' . $count ) ) );

	ob_start();
	?>
	<div class="aa-nav aa-nav--bp-<?php echo esc_attr( $args['breakpoint'] ); ?>">
		<nav class="aa-nav__desktop" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
			<?php echo $desktop; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</nav>
		<button type="button" class="aa-nav__toggle" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-expanded="false">
			<span class="aa-burger" aria-hidden="true"><span></span><span></span><span></span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'al-aseel' ); ?></span>
		</button>
		<div class="aa-offcanvas" id="<?php echo esc_attr( $panel_id ); ?>" aria-hidden="true">
			<div class="aa-offcanvas__overlay" data-aa-close></div>
			<div class="aa-offcanvas__panel" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
				<div class="aa-offcanvas__head">
					<?php if ( $args['logo'] ) : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="aa-offcanvas__logo"><img src="<?php echo esc_url( $args['logo'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="70" height="40"></a>
					<?php endif; ?>
					<button type="button" class="aa-offcanvas__close" data-aa-close>
						<span aria-hidden="true">&times;</span><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'al-aseel' ); ?></span>
					</button>
				</div>
				<nav class="aa-offcanvas__nav" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
					<?php echo $mobile; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</nav>
				<?php if ( $args['cta_text'] || $args['phone'] ) : ?>
					<div class="aa-offcanvas__foot">
						<?php if ( $args['cta_text'] ) : ?>
							<a class="aa-btn aa-btn--primary" href="<?php echo esc_url( $args['cta_url'] ); ?>"><?php echo esc_html( $args['cta_text'] ); ?></a>
						<?php endif; ?>
						<?php if ( $args['phone'] ) : ?>
							<a class="aa-offcanvas__phone" href="<?php echo esc_url( $args['phone_url'] ); ?>"><?php echo esc_html( $args['phone'] ); ?></a>
						<?php endif; ?>
						<?php echo class_exists( 'AA_Social' ) ? AA_Social::markup( 'light' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Reading time, e.g. "5 min read".
 *
 * @param int|null $post_id Post.
 */
function aa_reading_time( $post_id = null ) {
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'al-aseel' ), $minutes );
}

/**
 * Articles: give each H2 an id and insert an "In this article" list before the first one.
 */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( preg_match_all( '/<h2([^>]*)>(.*?)<\/h2>/is', $content, $m, PREG_SET_ORDER ) < 2 ) {
			return $content;
		}
		$items = '';
		$used  = array();
		foreach ( $m as $i => $h ) {
			$text = wp_strip_all_tags( $h[2] );
			$id   = sanitize_title( $text );
			$id   = isset( $used[ $id ] ) ? $id . '-' . $i : $id;
			$used[ $id ] = true;
			if ( false === strpos( $h[1], 'id=' ) ) {
				$content = preg_replace( '/' . preg_quote( $h[0], '/' ) . '/', '<h2' . $h[1] . ' id="' . esc_attr( $id ) . '">' . $h[2] . '</h2>', $content, 1 );
			}
			$items .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( ( $i + 1 ) . '. ' . $text ) . '</a></li>';
		}
		$toc = '<nav class="aa-toc" aria-label="' . esc_attr__( 'In this article', 'al-aseel' ) . '"><p class="aa-toc__title">' . esc_html__( 'In this article', 'al-aseel' ) . '</p><ol>' . $items . '</ol></nav>';
		$pos = strpos( $content, '<h2' );
		return substr( $content, 0, $pos ) . $toc . substr( $content, $pos );
	},
	20
);
