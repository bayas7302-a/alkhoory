<?php
/**
 * Shared markup helpers. Every section part uses these so the knob button,
 * icons, images and accent text stay identical across the page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* The one phone / WhatsApp number used everywhere (digits only, with country code). */
if ( ! defined( 'SOHARON_LP_PHONE' ) ) {
	define( 'SOHARON_LP_PHONE', '971551514803' );
}
/* Address shown in the footer. */
if ( ! defined( 'SOHARON_LP_ADDRESS' ) ) {
	define( 'SOHARON_LP_ADDRESS', 'C102, Compass Building, RAK, UAE' );
}

/** +971 55 151 4803 */
function soharon_lp_phone_display() {
	$d = SOHARON_LP_PHONE;
	return '+' . substr( $d, 0, 3 ) . ' ' . substr( $d, 3, 2 ) . ' ' . substr( $d, 5, 3 ) . ' ' . substr( $d, 8 );
}
/** tel:+971551514803 */
function soharon_lp_tel() {
	return 'tel:+' . SOHARON_LP_PHONE;
}
/* Message pre-typed in WhatsApp for every WhatsApp button (LP + thank-you page). */
if ( ! defined( 'SOHARON_LP_WA_TEXT' ) ) {
	define( 'SOHARON_LP_WA_TEXT', "Hi, I saw your digital marketing 1 month free offer and I'd like to know more details." );
}

/** https://wa.me/971551514803?text=Hi%2C%20I%20saw%20… */
function soharon_lp_wa() {
	return 'https://wa.me/' . SOHARON_LP_PHONE . '?text=' . rawurlencode( SOHARON_LP_WA_TEXT );
}

/** Include a section part from /parts. */
function soharon_lp_part( $name, $args = array() ) {
	$file = SOHARON_LP_DIR . 'parts/' . $name . '.php';
	if ( file_exists( $file ) ) {
		// phpcs:ignore WordPress.PHP.DontExtract
		extract( $args, EXTR_SKIP );
		include $file;
	}
}

/**
 * URL of an image in assets/img. Prefers the .webp produced by build.sh.
 * $name is the file name without extension, e.g. "hero-ribbon".
 */
function soharon_lp_img_url( $name ) {
	foreach ( array( 'webp', 'png', 'jpg', 'jpeg', 'svg' ) as $ext ) {
		if ( file_exists( SOHARON_LP_DIR . "assets/img/$name.$ext" ) ) {
			return SOHARON_LP_URL . "assets/img/$name.$ext";
		}
	}
	return SOHARON_LP_URL . "assets/img/$name.webp";
}

/**
 * <img> for a local asset with explicit width/height (no layout shift).
 * $attrs: class, alt, loading (default lazy), fetchpriority, sizes, style.
 */
function soharon_lp_img( $name, $w, $h, $attrs = array() ) {
	$attrs = array_merge(
		array(
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		),
		$attrs
	);
	$out = '<img src="' . esc_url( soharon_lp_img_url( $name ) ) . '" width="' . (int) $w . '" height="' . (int) $h . '"';
	foreach ( $attrs as $k => $v ) {
		if ( false === $v || null === $v ) {
			continue;
		}
		$out .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $out . '>';
}

/**
 * Inline SVG from assets/icons/{name}.svg.
 * $opts: class, current (true = recolour every stroke/fill colour to currentColor,
 *        except "none"), label (adds role=img + aria-label, else aria-hidden).
 */
function soharon_lp_icon( $name, $opts = array() ) {
	static $cache = array();
	$file = SOHARON_LP_DIR . 'assets/icons/' . $name . '.svg';
	if ( ! isset( $cache[ $name ] ) ) {
		$cache[ $name ] = file_exists( $file ) ? file_get_contents( $file ) : '';
	}
	$svg = $cache[ $name ];
	if ( '' === $svg ) {
		return '<!-- icon missing: ' . esc_html( $name ) . ' -->';
	}
	// Strip the XML prolog and Figma's inline display style.
	$svg = preg_replace( '/<\?xml.*?\?>/s', '', $svg );
	$svg = str_replace( ' style="display: block;"', '', $svg );
	if ( ! empty( $opts['current'] ) ) {
		$svg = preg_replace( '/(stroke|fill)="(?!none)(#[0-9A-Fa-f]{3,8}|white|black)"/', '$1="currentColor"', $svg );
	}
	// Unique ids so the same icon can appear many times on the page.
	static $n = 0;
	$n++;
	if ( preg_match_all( '/\bid="([^"]+)"/', $svg, $m ) ) {
		foreach ( array_unique( $m[1] ) as $id ) {
			$new = 'i' . $n . '-' . preg_replace( '/[^A-Za-z0-9_-]/', '', $id );
			$svg = str_replace( array( 'id="' . $id . '"', 'url(#' . $id . ')', 'href="#' . $id . '"' ), array( 'id="' . $new . '"', 'url(#' . $new . ')', 'href="#' . $new . '"' ), $svg );
		}
	}
	$class = 'lp-ico' . ( empty( $opts['class'] ) ? '' : ' ' . $opts['class'] );
	$a11y  = empty( $opts['label'] ) ? ' aria-hidden="true" focusable="false"' : ' role="img" aria-label="' . esc_attr( $opts['label'] ) . '"';
	if ( ! empty( $opts['use'] ) ) {
		return soharon_lp_sprite_use( $name . ( empty( $opts['current'] ) ? '' : '-c' ), $svg, $class, $a11y );
	}
	return preg_replace( '/<svg\b/', '<svg class="' . esc_attr( $class ) . '"' . $a11y, $svg, 1 );
}

/**
 * Repeated icons: the drawing is printed once in a hidden sprite (see
 * soharon_lp_sprite()) and each copy is a tiny <svg><use href="#…"></svg>.
 * Same look, a fraction of the HTML.
 */
function soharon_lp_sprite_use( $key, $svg = null, $class = 'lp-ico', $a11y = ' aria-hidden="true" focusable="false"' ) {
	$syms = &soharon_lp_sprite_store();
	$id   = 'lpi-' . preg_replace( '/[^A-Za-z0-9_-]/', '', $key );
	preg_match( '/<svg\b([^>]*)>/', $svg, $root );
	$attrs = isset( $root[1] ) ? $root[1] : '';
	$keep  = '';
	foreach ( array( 'viewBox', 'width', 'height', 'preserveAspectRatio', 'overflow' ) as $a ) {
		if ( preg_match( '/\b' . $a . '="([^"]*)"/', $attrs, $m ) ) {
			$keep .= ' ' . $a . '="' . $m[1] . '"';
		}
	}
	if ( ! isset( $syms[ $id ] ) ) {
		$paint = '';
		foreach ( array( 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin' ) as $a ) {
			if ( preg_match( '/\s' . $a . '="([^"]*)"/', $attrs, $m ) ) {
				$paint .= ' ' . $a . '="' . $m[1] . '"';
			}
		}
		$inner = preg_replace( array( '/^.*?<svg\b[^>]*>/s', '/<\/svg>\s*$/s' ), '', trim( $svg ) );
		$vb    = preg_match( '/\bviewBox="([^"]*)"/', $attrs, $m ) ? ' viewBox="' . $m[1] . '"' : '';
		$syms[ $id ] = '<symbol id="' . $id . '"' . $vb . ( preg_match( '/overflow="visible"/', $attrs ) ? ' overflow="visible"' : '' ) . '><g' . $paint . '>' . $inner . '</g></symbol>';
	}
	return '<svg' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . $a11y . $keep . '><use href="#' . $id . '"/></svg>';
}

function &soharon_lp_sprite_store() {
	static $syms = array();
	return $syms;
}

/** Print the sprite (once, at the end of the page). */
function soharon_lp_sprite() {
	$syms = soharon_lp_sprite_store();
	if ( $syms ) {
		echo '<svg class="lp-sprite" width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true" focusable="false">' . implode( '', $syms ) . '</svg>'; // phpcs:ignore
	}
}

/** Small inline arrow used inside knobs. $dir: up-right | right | down. */
function soharon_lp_arrow_svg( $dir = 'up-right' ) {
	$paths = array(
		'up-right' => 'M14.875 14.875V6.125H6.125M14.875 6.125L6.125 14.875',
		'right'    => 'M4.5 10.5h12M12 6l4.5 4.5L12 15',
		'down'     => 'M10.5 4.5v12M6 12l4.5 4.5L15 12',
	);
	$d = isset( $paths[ $dir ] ) ? $paths[ $dir ] : $paths['up-right'];
	$k = isset( $paths[ $dir ] ) ? $dir : 'up-right';
	return soharon_lp_sprite_use( 'arrow-' . $k, '<svg viewBox="0 0 21 21" width="21" height="21" fill="none"><path d="' . $d . '" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>', '' );
}

/**
 * The knob (round dark face + rotating red angular ring + glow).
 * Used on its own (slide-to-submit, "5 spots", load more) and inside buttons.
 * $args: size (px, default 50), theme (dark|light), icon (up-right|right|down|none|raw svg), class, content (raw html instead of icon)
 */
function soharon_lp_knob( $args = array() ) {
	$a = array_merge(
		array(
			'size'    => 50,
			'theme'   => 'dark',
			'icon'    => 'up-right',
			'class'   => '',
			'content' => '',
		),
		$args
	);
	$icon = $a['content'];
	if ( '' === $icon && 'none' !== $a['icon'] ) {
		$svg  = soharon_lp_arrow_svg( $a['icon'] );
		$icon = '<span class="knob__icon"><span class="knob__arrow">' . $svg . '</span><span class="knob__arrow knob__arrow--next">' . $svg . '</span></span>';
	}
	return '<span class="knob knob--' . esc_attr( $a['theme'] ) . ( $a['class'] ? ' ' . esc_attr( $a['class'] ) : '' ) . '" style="--ks:' . (int) $a['size'] . 'px" aria-hidden="true">'
		. '<span class="knob__spin"><span class="knob__glow"></span><span class="knob__ring"></span></span>'
		. '<span class="knob__face"></span>' . $icon . '</span>';
}

/**
 * Primary "knob" button (the pill with the knob on the left).
 * $args: href, tag (a|button), theme (dark|light), size (sm 40 | md 50), class, attrs (array), icon
 */
/**
 * Click-tracking attributes: id="lp-{type}-{place}" data-track="{type}" data-track-loc="{place}".
 * Types: whatsapp, call, email, claim. Pair with the class lp-track-{type}.
 */
function soharon_lp_trk( $type, $loc ) {
	return ' id="' . esc_attr( 'lp-' . $type . '-' . $loc ) . '" data-track="' . esc_attr( $type ) . '" data-track-loc="' . esc_attr( $loc ) . '"';
}

function soharon_lp_knob_button( $label, $args = array() ) {
	$a = array_merge(
		array(
			'href'  => '#get-quote',
			'tag'   => 'a',
			'theme' => 'dark',
			'size'  => 'md',
			'class' => '',
			'attrs' => array(),
			'icon'  => 'up-right',
		),
		$args
	);
	$px    = 'sm' === $a['size'] ? 40 : 50;
	$tag   = 'button' === $a['tag'] ? 'button' : 'a';
	$attrs = '';
	if ( 'a' === $tag ) {
		$attrs .= ' href="' . esc_url( $a['href'] ) . '"';
	} else {
		$attrs .= ' type="button"';
	}
	foreach ( $a['attrs'] as $k => $v ) {
		$attrs .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	$label_html = esc_html( $label );
	return '<' . $tag . ' class="kbtn kbtn--' . esc_attr( $a['theme'] ) . ' kbtn--' . esc_attr( $a['size'] ) . ( $a['class'] ? ' ' . esc_attr( $a['class'] ) : '' ) . '"' . $attrs . ' data-kbtn>'
		. '<span class="kbtn__fill" aria-hidden="true"></span><span class="kbtn__sweep" aria-hidden="true"></span>'
		. soharon_lp_knob( array( 'size' => $px, 'theme' => $a['theme'], 'icon' => $a['icon'] ) )
		. '<span class="kbtn__label"><span class="kbtn__text" data-split>' . $label_html . '</span><span class="kbtn__text kbtn__text--next" aria-hidden="true" data-split>' . $label_html . '</span></span>'
		. '</' . $tag . '>';
}

/**
 * Gradient accent word(s). Weight is always SemiBold (600).
 * $d = optional stagger index inside the section (0,1,2…) → animation delay.
 */
function soharon_lp_accent( $text, $d = 0, $tag = 'span' ) {
	return '<' . $tag . ' class="accent" style="--d:' . ( (float) $d * 0.15 ) . 's">' . esc_html( $text ) . '</' . $tag . '>';
}

/**
 * Number that counts up once when 40% visible. Server renders the final value.
 * soharon_lp_count( 300, '+' ) → <span data-count="300" data-suffix="+">300+</span>
 * The suffix "+" / "%" is rendered as accent where the design does that: pass $accent_suffix = true.
 */
function soharon_lp_count( $num, $suffix = '', $args = array() ) {
	$a = array_merge(
		array(
			'prefix'        => '',
			'decimals'      => 0,
			'class'         => '',
			'accent_suffix' => false,
		),
		$args
	);
	$formatted = number_format( (float) $num, (int) $a['decimals'] );
	$sfx       = $a['accent_suffix'] ? '<span class="accent count__sfx">' . esc_html( $suffix ) . '</span>' : esc_html( $suffix );
	return '<span class="count' . ( $a['class'] ? ' ' . esc_attr( $a['class'] ) : '' ) . '"><span class="count__num" data-count="' . esc_attr( $num ) . '" data-decimals="' . (int) $a['decimals'] . '" data-prefix="' . esc_attr( $a['prefix'] ) . '">' . esc_html( $a['prefix'] . $formatted ) . '</span>' . $sfx . '</span>';
}

/** Wrap each headline line for the mask reveal: lines = array of HTML strings. */
function soharon_lp_mask_lines( $lines ) {
	$out = '';
	foreach ( $lines as $line ) {
		$out .= '<span class="mline"><span class="mline__in">' . $line . '</span></span> ';
	}
	return trim( $out );
}

/** Lead form choice groups (shared by the hero markup and the REST handler). */
function soharon_lp_lead_choices() {
	return array(
		'licence' => array( 'Mainland', 'Free zone', 'Not yet' ),
		'budget'  => array( 'Below 2k', '2k – 5k', '5k – 10k', '10k+' ),
		'start'   => array( 'This week', 'This month', 'Just exploring' ),
	);
}
