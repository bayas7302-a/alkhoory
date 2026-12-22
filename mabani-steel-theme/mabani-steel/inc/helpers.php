<?php
/**
 * Template helpers / UI components.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

/** URL of a page in the map (or special keys mailto / tel). */
function mb_url( $key ) {
	if ( 'mailto' === $key ) {
		return 'mailto:' . mb_contact()['email'];
	}
	if ( 'tel' === $key ) {
		return 'tel:' . mb_contact()['tel'];
	}
	$pages = mb_pages();
	if ( ! isset( $pages[ $key ] ) ) {
		return home_url( '/' );
	}
	$path = $pages[ $key ][0];
	return $path ? home_url( '/' . $path . '/' ) : home_url( '/' );
}

/** Theme option with default. */
/**
 * Home hero video: the URL in Settings → Mabani Site, otherwise the newest MP4 in the
 * Media Library whose file name starts with "Mabani-Corporate".
 */
function mb_hero_video() {
	$url = mb_opt( 'hero_video' );
	if ( $url ) {
		return $url;
	}
	$ids = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'video/mp4', 'posts_per_page' => 10, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'DESC' ) );
	foreach ( $ids as $id ) {
		$file = (string) get_attached_file( $id );
		if ( 0 === stripos( wp_basename( $file ), 'mabani-corporate' ) ) {
			return wp_get_attachment_url( $id );
		}
	}
	return '';
}

/** Settings → Mabani Site → "Project detail pages": cards link to each project's own page. */
function mb_projects_clickable() {
	return (bool) get_option( 'mb_projects_clickable', false );
}

function mb_opt( $key, $default = '' ) {
	$opts = get_option( 'mabani_settings', array() );
	return ( isset( $opts[ $key ] ) && '' !== $opts[ $key ] ) ? $opts[ $key ] : $default;
}

/** Theme image URL. */
function mb_img_url( $name, $ext = 'jpg' ) {
	return MB_URI . '/assets/img/' . $name . '.' . $ext;
}

/**
 * Responsive <picture> with WebP + JPG fallback.
 *
 * @param string $name  Image basename in assets/img.
 * @param string $alt   Alt text.
 * @param array  $args  class, lazy (bool), attrs (string).
 */
function mb_img( $name, $alt = '', $args = array() ) {
	$args  = wp_parse_args( $args, array( 'class' => '', 'lazy' => true, 'attrs' => '', 'w' => 1200, 'h' => 900 ) );
	$lazy  = $args['lazy'] ? ' loading="lazy" decoding="async"' : ' fetchpriority="high" decoding="async"';
	$file  = MB_DIR . '/assets/img/' . $name . '.webp';
	$webp  = file_exists( $file ) ? '<source srcset="' . esc_url( mb_img_url( $name, 'webp' ) ) . '" type="image/webp">' : '';
	return sprintf(
		'<picture class="%1$s">%2$s<img src="%3$s" alt="%4$s" width="%5$d" height="%6$d"%7$s %8$s></picture>',
		esc_attr( $args['class'] ),
		$webp,
		esc_url( mb_img_url( $name ) ),
		esc_attr( $alt ),
		(int) $args['w'],
		(int) $args['h'],
		$lazy,
		$args['attrs']
	);
}

/** Attachment or theme image for a post. */
function mb_post_img( $post_id, $alt = '', $args = array() ) {
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		$args = wp_parse_args( $args, array( 'class' => '', 'size' => 'large' ) );
		return '<picture class="' . esc_attr( $args['class'] ) . '">' . wp_get_attachment_image( $thumb, $args['size'], false, array( 'alt' => $alt ? $alt : get_the_title( $post_id ), 'loading' => 'lazy' ) ) . '</picture>';
	}
	$fallback = get_post_meta( $post_id, '_mb_theme_img', true );
	return mb_img( $fallback ? $fallback : 'poster1', $alt, $args );
}

/** Arrow icon. */
function mb_arrow() {
	return '<svg class="mb-arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h11M10 4.5 14.5 9 10 13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/></svg>';
}

/**
 * Button.
 *
 * @param string $label   Text.
 * @param string $href    URL or page key.
 * @param string $variant primary|outline|outline-light|white|link|link-light.
 */
function mb_btn( $label, $href, $variant = 'primary', $extra = '' ) {
	$pages = mb_pages();
	if ( isset( $pages[ $href ] ) || in_array( $href, array( 'mailto', 'tel' ), true ) ) {
		$href = mb_url( $href );
	}
	$magnetic = in_array( $variant, array( 'link', 'link-light' ), true ) ? '' : ' data-magnetic';
	return sprintf(
		'<a class="mb-btn mb-btn--%1$s" href="%2$s"%3$s %4$s><span class="mb-btn__label">%5$s</span>%6$s</a>',
		esc_attr( $variant ),
		esc_url( $href ),
		$magnetic,
		$extra,
		esc_html( $label ),
		mb_arrow()
	);
}

/** Eyebrow label (crimson bar + uppercase). */
function mb_eyebrow( $text, $light = false ) {
	return '<p class="mb-eyebrow' . ( $light ? ' mb-eyebrow--light' : '' ) . '" data-anim="eyebrow"><span class="mb-eyebrow__bar" aria-hidden="true"></span>' . esc_html( $text ) . '</p>';
}

/** Escape text; "|" marks a designed line break (as in the Figma headings). */
function mb_br( $text ) {
	return implode( ' <br>', array_map( 'esc_html', array_map( 'trim', explode( '|', $text ) ) ) );
}

/** Heading with split-word reveal. */
function mb_h( $text, $tag = 'h2', $class = 'mb-h2' ) {
	return sprintf( '<%1$s class="%2$s" data-split>%3$s</%1$s>', tag_escape( $tag ), esc_attr( $class ), mb_br( $text ) );
}

/** Paragraph. */
function mb_p( $text, $class = 'mb-body' ) {
	return '<p class="' . esc_attr( $class ) . '" data-anim="fade">' . esc_html( $text ) . '</p>';
}

/**
 * Placeholder marker (outputs nothing on the front end).
 */
function mb_todo( $msg ) {
	return '';
}

/** Logo (inline SVG). */
function mb_logo( $variant = 'colour' ) {
	static $paths = null;
	if ( null === $paths ) {
		$paths = include MB_DIR . '/inc/logo-paths.php';
	}
	$word = 'white' === $variant ? '#FFFFFF' : '#1D1E1E';
	return '<svg class="mb-logo" viewBox="0 0 190 60" width="152" height="48" role="img" aria-label="Mabani Steel"><path class="mb-logo__mark" d="' . esc_attr( $paths['mark'] ) . '" fill="#C22126"/><path class="mb-logo__word" d="' . esc_attr( $paths['word'] ) . '" fill="' . $word . '"/></svg>';
}

/**
 * Inner-page hero.
 *
 * @param array $a label, title, text, img, buttons (html), meta (html), home (bool).
 */
function mb_hero( $a ) {
	$a = wp_parse_args( $a, array( 'label' => '', 'title' => '', 'text' => '', 'img' => 'poster1', 'buttons' => '', 'after' => '', 'alt' => '' ) );
	ob_start();
	?>
	<section class="mb-hero" data-hero>
		<div class="mb-hero__media" data-parallax>
			<?php echo mb_img( $a['img'], $a['alt'], array( 'class' => 'mb-hero__img', 'lazy' => false, 'w' => 1920, 'h' => 1080 ) ); // phpcs:ignore ?>
		</div>
		<div class="mb-hero__shade" aria-hidden="true"></div>
		<div class="mb-container mb-hero__inner">
			<?php echo $a['label'] ? mb_eyebrow( $a['label'], true ) : ''; // phpcs:ignore ?>
			<h1 class="mb-h1" data-split="hero"><?php echo mb_br( $a['title'] ); // phpcs:ignore ?></h1>
			<?php if ( $a['text'] ) : ?>
				<p class="mb-lead mb-hero__text" data-anim="fade"><?php echo esc_html( $a['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( $a['buttons'] ) : ?>
				<div class="mb-btns" data-anim="fade"><?php echo $a['buttons']; // phpcs:ignore ?></div>
			<?php endif; ?>
			<?php echo $a['after']; // phpcs:ignore ?>
		</div>
		<span class="mb-hero__line" aria-hidden="true"></span>
	</section>
	<?php
	return ob_get_clean();
}

/** Dark image enquiry band ("Get in touch"). */
function mb_enquiry( $title, $text, $buttons, $img = 'poster1', $label = 'Get in Touch' ) {
	ob_start();
	?>
	<section class="mb-band" data-band>
		<div class="mb-band__media" data-parallax><?php echo mb_img( $img, '', array( 'class' => 'mb-band__img' ) ); // phpcs:ignore ?></div>
		<div class="mb-band__shade" aria-hidden="true"></div>
		<div class="mb-container mb-band__inner">
			<?php echo mb_eyebrow( $label, true ); // phpcs:ignore ?>
			<?php echo mb_h( $title, 'h2', 'mb-h2 mb-h2--xl' ); // phpcs:ignore ?>
			<p class="mb-lead" data-anim="fade"><?php echo esc_html( $text ); ?></p>
			<div class="mb-btns" data-anim="fade"><?php echo $buttons; // phpcs:ignore ?></div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/** Section heading block: eyebrow + H2 (+ optional side text). */
function mb_head( $label, $title, $side = '', $light = false, $class = '' ) {
	$out  = '<div class="mb-head ' . esc_attr( $class ) . ( $side ? ' mb-head--split' : '' ) . '"><div class="mb-head__main">';
	$out .= mb_eyebrow( $label, $light ) . mb_h( $title );
	$out .= '</div>';
	if ( $side ) {
		$out .= '<p class="mb-head__side" data-anim="fade">' . esc_html( $side ) . '</p>';
	}
	return $out . '</div>';
}

/** Numbered list (dark section list rows). Items: [title, text]. */
function mb_numbered( $items, $light = true ) {
	$out = '<ol class="mb-numlist' . ( $light ? ' mb-numlist--dark' : '' ) . '" data-stagger>';
	foreach ( $items as $i => $it ) {
		$out .= sprintf(
			'<li class="mb-numlist__row" data-item><span class="mb-numlist__n">%1$02d</span><h3 class="mb-numlist__title">%2$s</h3><p class="mb-numlist__text">%3$s</p></li>',
			$i + 1,
			esc_html( $it[0] ),
			esc_html( $it[1] )
		);
	}
	return $out . '</ol>';
}

/** Card (surface, optional image, crimson bar, uppercase title, body). */
function mb_card( $title, $text, $img = '', $href = '', $index = '' ) {
	$tag  = $href ? 'a' : 'article';
	$attr = $href ? ' href="' . esc_url( $href ) . '"' : '';
	$out  = '<' . $tag . ' class="mb-card' . ( $href ? ' mb-card--link' : '' ) . '"' . $attr . ' data-item>';
	if ( $img ) {
		$out .= '<div class="mb-card__media">' . ( $index ? '<span class="mb-card__index">' . esc_html( $index ) . '</span>' : '' ) . mb_img( $img, $title, array( 'class' => 'mb-card__img' ) ) . '</div>';
	}
	$out .= '<div class="mb-card__body"><span class="mb-card__bar" aria-hidden="true"></span><h3 class="mb-card__title">' . esc_html( $title ) . '</h3>';
	$out .= $text ? '<p class="mb-card__text">' . esc_html( $text ) . '</p>' : '';
	$out .= $href ? '<span class="mb-card__go">' . mb_arrow() . '</span>' : '';
	return $out . '</div></' . $tag . '>';
}

/** Image tile with gradient + title. */
function mb_tile( $title, $img, $index = '', $href = '' ) {
	$tag  = $href ? 'a' : 'div';
	$attr = $href ? ' href="' . esc_url( $href ) . '"' : '';
	return '<' . $tag . ' class="mb-tile"' . $attr . ' data-item data-cursor="' . ( $href ? 'View' : '' ) . '">' . mb_img( $img, $title, array( 'class' => 'mb-tile__img' ) ) .
		( $index ? '<span class="mb-tile__index">' . esc_html( $index ) . '</span>' : '' ) .
		'<h3 class="mb-tile__title">' . esc_html( $title ) . '</h3></' . $tag . '>';
}

/** Split text/image section. */
function mabani_split( $args ) {
	$a = wp_parse_args( $args, array( 'label' => '', 'title' => '', 'paras' => array(), 'img' => '', 'alt' => '', 'buttons' => '', 'reverse' => false, 'bg' => '', 'extra' => '', 'contain' => false, 'id' => '' ) );
	ob_start();
	?>
	<section class="mb-section <?php echo $a['bg'] ? 'mb-section--' . esc_attr( $a['bg'] ) : ''; ?>"<?php echo $a['id'] ? ' id="' . esc_attr( $a['id'] ) . '"' : ''; ?>>
		<div class="mb-container mb-split<?php echo $a['reverse'] ? ' mb-split--reverse' : ''; ?>">
			<div class="mb-split__text">
				<?php echo $a['label'] ? mb_eyebrow( $a['label'] ) : ''; // phpcs:ignore ?>
				<?php echo mb_h( $a['title'] ); // phpcs:ignore ?>
				<?php foreach ( (array) $a['paras'] as $p ) : ?>
					<p class="mb-body" data-anim="fade"><?php echo esc_html( $p ); ?></p>
				<?php endforeach; ?>
				<?php echo $a['extra']; // phpcs:ignore ?>
				<?php if ( $a['buttons'] ) : ?>
					<div class="mb-btns" data-anim="fade"><?php echo $a['buttons']; // phpcs:ignore ?></div>
				<?php endif; ?>
			</div>
			<?php if ( $a['img'] ) : ?>
				<div class="mb-split__media<?php echo $a['contain'] ? ' mb-split__media--contain' : ''; ?>" data-reveal="image">
					<?php echo mb_img( $a['img'], $a['alt'], array( 'class' => 'mb-split__img' ) ); // phpcs:ignore ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/** Stat block. */
function mb_stat( $num, $suffix, $label, $prefix = '' ) {
	return sprintf(
		'<div class="mb-stat" data-item><span class="mb-stat__bar" aria-hidden="true"></span><p class="mb-stat__num">%1$s<span data-count="%2$s">%3$s</span><span class="mb-stat__suffix">%4$s</span></p><p class="mb-stat__label">%5$s</p></div>',
		$prefix ? '<span class="mb-stat__pre">' . esc_html( trim( $prefix ) ) . '</span>' : '',
		esc_attr( $num ),
		esc_html( number_format( (float) $num ) ),
		esc_html( $suffix ),
		esc_html( $label )
	);
}

/** Project card markup. */
/** Project title exactly as entered (no typographic dash or quote changes). */
function mb_project_title( $post_id ) {
	return html_entity_decode( (string) get_post_field( 'post_title', $post_id ), ENT_QUOTES, 'UTF-8' );
}

/** Short product label: the abbreviation in brackets, e.g. "HRSS" or "PEBSS". */
function mb_product_abbr( $product ) {
	return preg_match( '/\(([^)]+)\)\s*$/', (string) $product, $m ) ? $m[1] : (string) $product;
}

/** Project card image: featured image if one is set, otherwise the photo from the old website. */
function mb_project_card_img( $post_id, $class = 'mb-pcard__img' ) {
	$name = mb_project_title( $post_id );
	if ( get_post_thumbnail_id( $post_id ) ) {
		return mb_post_img( $post_id, $name, array( 'class' => $class ) );
	}
	$img = get_post_meta( $post_id, '_mb_theme_img', true );
	return mb_img( $img ? $img : 'poster1', $name, array( 'class' => $class, 'w' => 800, 'h' => 600 ) );
}

/** Project gallery: list of array( full image URL, <img> HTML ). */
function mb_project_gallery( $post_id ) {
	$out = array();
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_mb_gallery', true ) ) ) );
	$alt = mb_project_title( $post_id );
	foreach ( $ids as $aid ) {
		$url = wp_get_attachment_image_url( $aid, 'full' );
		if ( $url ) {
			$out[] = array( $url, wp_get_attachment_image( $aid, 'large', false, array( 'loading' => 'lazy', 'alt' => $alt ) ) );
		}
	}
	if ( ! $out ) {
		foreach ( array_filter( explode( ',', (string) get_post_meta( $post_id, '_mb_theme_gallery', true ) ) ) as $name ) {
			$out[] = array( mb_img_url( $name ), mb_img( $name, $alt, array( 'w' => 1600, 'h' => 1200 ) ) );
		}
	}
	return $out;
}

/** Project card (portfolio grid). Shows only the information published for the project. */
function mb_project_card( $post_id ) {
	$name    = mb_project_title( $post_id );
	$region  = get_post_meta( $post_id, '_mb_region', true );
	$client  = get_post_meta( $post_id, '_mb_client', true );
	$product = get_post_meta( $post_id, '_mb_product', true );
	$link    = mb_projects_clickable();
	ob_start();
	?>
	<article class="mb-pcard<?php echo $link ? ' mb-pcard--link' : ' mb-pcard--static'; ?>" data-item
		data-region="<?php echo esc_attr( $region ); ?>"
		data-product="<?php echo esc_attr( $product ); ?>"
		data-search="<?php echo esc_attr( mb_strtolower( $name . ' ' . $client ) ); ?>">
		<div class="mb-pcard__media">
			<?php echo mb_project_card_img( $post_id ); // phpcs:ignore ?>
			<?php if ( $product ) : ?><span class="mb-pcard__tag" title="<?php echo esc_attr( $product ); ?>"><?php echo esc_html( mb_product_abbr( $product ) ); ?></span><?php endif; ?>
		</div>
		<div class="mb-pcard__body">
			<?php if ( $region ) : ?><p class="mb-pcard__ind"><?php echo esc_html( $region ); ?></p><?php endif; ?>
			<h3 class="mb-pcard__title"><?php echo mb_pcard_name( $post_id, $name ); // phpcs:ignore ?></h3>
			<?php if ( $client ) : ?><p class="mb-pcard__loc"><?php echo esc_html( $client ); ?></p><?php endif; ?>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/** Project card title: a link to the project page when project pages are switched on. */
function mb_pcard_name( $post_id, $name ) {
	$name = html_entity_decode( $name, ENT_QUOTES, 'UTF-8' );
	if ( ! mb_projects_clickable() ) {
		return esc_html( $name );
	}
	return '<a href="' . esc_url( get_permalink( $post_id ) ) . '" data-cursor="View">' . esc_html( $name ) . '</a>';
}

/** A project as published on the old website: array( title, location, client, product type, post ID or 0 ). */
function mb_project_info( $ref ) {
	foreach ( mb_project_records() as $r ) {
		if ( (int) $r[0] === (int) $ref ) {
			$ids = mb_projects( array( $ref ) );
			if ( $ids ) {
				$p = $ids[0];
				return array( mb_project_title( $p ), get_post_meta( $p, '_mb_region', true ), get_post_meta( $p, '_mb_client', true ), get_post_meta( $p, '_mb_product', true ), $p );
			}
			return array( $r[1], $r[2], $r[3], $r[4], 0 );
		}
	}
	return array( '', '', '', '', 0 );
}

/** Published projects by their reference on the old website (keeps the given order). */
function mb_projects( $refs = array() ) {
	$ids = array();
	foreach ( $refs as $ref ) {
		$found = get_posts( array( 'post_type' => 'mb_project', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_mb_ref', 'meta_value' => (int) $ref ) ); // phpcs:ignore
		if ( $found ) {
			$ids[] = $found[0];
		}
	}
	return $ids;
}

/** Simple country list for selects. */
function mb_countries() {
	return array( 'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Oman', 'Bahrain', 'Kuwait', 'Iraq', 'Egypt', 'Jordan', 'Nigeria', 'Ethiopia', 'Ghana', 'Kenya', 'India', 'Pakistan', 'Sri Lanka', 'Bangladesh', 'Indonesia', 'Malaysia', 'Singapore', 'United Kingdom', 'United States', 'Other' );
}
