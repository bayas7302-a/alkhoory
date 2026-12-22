<?php
/**
 * English / Arabic.
 *
 * Works like a sheet translator, for the whole site (theme templates, projects,
 * vacancies, certificates, the privacy page and any Elementor page):
 *
 *  - Arabic pages live at /ar/... (English stays at the root).
 *  - Every page is rendered in English, then each text (heading, paragraph,
 *    button, label, alt text...) is swapped for its Arabic translation from a
 *    dictionary keyed by the English text. The same English text gets the same
 *    translation everywhere.
 *  - The dictionary ships with the theme (inc/lang/ar.php) and can be edited
 *    without code: Settings → Mabani Translations → export a CSV
 *    ("English (en)" | "Arabic (ar)"), fill or change column B, import it back.
 *  - Text seen on an Arabic page without a translation is listed for the next
 *    export, so new projects or vacancies show up there automatically.
 *  - A line break inside a heading is written as " | " in the sheet.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

const MB_LANGS = array(
	'en' => array( 'name' => 'English', 'native' => 'English', 'short' => 'EN', 'dir' => 'ltr', 'locale' => 'en-GB' ),
	'ar' => array( 'name' => 'Arabic', 'native' => 'العربية', 'short' => 'عربي', 'dir' => 'rtl', 'locale' => 'ar' ),
);

/** Translation settings (Translations → Settings). */
function mb_i18n_settings() {
	static $s = null;
	if ( null === $s ) {
		$s = wp_parse_args(
			(array) get_option( 'mb_i18n_settings', array() ),
			array(
				'enabled'  => 1,
				'switcher' => 1,
				'label_en' => 'EN',
				'label_ar' => 'عربي',
				'css'      => '',
			)
		);
	}
	return $s;
}

/** Current language code. */
function mb_lang() {
	return isset( $GLOBALS['mb_lang'] ) ? $GLOBALS['mb_lang'] : 'en';
}

function mb_is_ar() {
	return 'ar' === mb_lang();
}

/** Site path ("/mabani") from the stored option, never filtered. */
function mb_home_path() {
	static $p = null;
	if ( null === $p ) {
		$p = rtrim( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ), '/' );
	}
	return $p;
}

/*
 * Detect /ar/ before WordPress parses the request: functions.php runs before
 * parse_request, so stripping the prefix here lets WordPress resolve the page
 * as usual.
 */
( function () {
	if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) || empty( $_SERVER['REQUEST_URI'] ) ) {
		// Front-end AJAX (forms) passes the language explicitly.
		if ( wp_doing_ajax() && isset( $_REQUEST['mb_lang'] ) && 'ar' === $_REQUEST['mb_lang'] ) { // phpcs:ignore
			$GLOBALS['mb_lang'] = 'ar';
		}
		return;
	}
	$uri  = (string) wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore
	$base = mb_home_path();
	if ( 0 !== strpos( $uri, $base . '/' ) ) {
		return;
	}
	$rest = substr( $uri, strlen( $base ) ); // "/ar/..." or "/ar" or "/ar?x"
	if ( preg_match( '#^/ar(?=/|\?|$)#', $rest ) ) {
		if ( ! mb_i18n_settings()['enabled'] ) {
			$to = substr( $rest, 3 );
			wp_safe_redirect( $base . ( '' === $to || '?' === $to[0] ? '/' . $to : $to ), 302 );
			exit;
		}
		$GLOBALS['mb_lang']            = 'ar';
		$GLOBALS['mb_original_uri']    = $uri;
		$stripped                      = substr( $rest, 3 );
		$_SERVER['REQUEST_URI']        = $base . ( '' === $stripped || '?' === $stripped[0] ? '/' . $stripped : $stripped );
		// Some servers also pass the path in PATH_INFO / PHP_SELF, which WordPress prefers.
		foreach ( array( 'PATH_INFO', 'PHP_SELF', 'ORIG_PATH_INFO' ) as $k ) {
			if ( ! empty( $_SERVER[ $k ] ) ) {
				$_SERVER[ $k ] = preg_replace( '#(^|/index\.php|' . preg_quote( $base, '#' ) . ')/ar(?=/|$)#', '$1', $_SERVER[ $k ] ); // phpcs:ignore
			}
		}
	}
} )();

/** Add or remove the /ar prefix on a URL of this site. */
function mb_localize_url( $url, $lang ) {
	$home = untrailingslashit( (string) get_option( 'home' ) );
	foreach ( array( $home, set_url_scheme( $home, 'http' ), set_url_scheme( $home, 'https' ) ) as $h ) {
		if ( 0 === strpos( $url, $h ) ) {
			$rest = substr( $url, strlen( $h ) );
			if ( '' !== $rest && ! in_array( $rest[0], array( '/', '?', '#' ), true ) ) {
				continue; // A different path that merely starts the same.
			}
			$rest = preg_replace( '#^/ar(?=/|\?|\#|$)#', '', $rest );
			if ( preg_match( '#^/(wp-admin|wp-content|wp-includes|wp-json|wp-login\.php|xmlrpc\.php|feed)\b#', $rest ) || preg_match( '#\.(xml|txt|php)(\?|$)#', $rest ) ) {
				return $h . $rest;
			}
			if ( 'ar' === $lang ) {
				$rest = '/ar' . ( '' === $rest ? '/' : $rest );
			}
			return $h . $rest;
		}
	}
	return $url;
}

/** This page in the other language. */
function mb_switch_url( $lang ) {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore
	$home = untrailingslashit( (string) get_option( 'home' ) );
	$host = (string) wp_parse_url( $home, PHP_URL_SCHEME ) . '://' . (string) wp_parse_url( $home, PHP_URL_HOST ) . ( wp_parse_url( $home, PHP_URL_PORT ) ? ':' . wp_parse_url( $home, PHP_URL_PORT ) : '' );
	return mb_localize_url( $host . $uri, $lang );
}

if ( mb_is_ar() && ! is_admin() ) {
	// Every link built with home_url() (menus, buttons, mb_url) stays in Arabic.
	// Only after WordPress has matched the request: it reads home_url() to do so.
	add_action(
		'parse_request',
		function () {
			add_filter(
				'home_url',
				function ( $url ) {
					return mb_localize_url( $url, 'ar' );
				},
				20
			);
		},
		99
	);
	// WordPress would "correct" /ar/x to /x; the prefix is intentional.
	add_filter( 'redirect_canonical', '__return_false' );
	add_filter(
		'language_attributes',
		function () {
			return 'lang="ar" dir="rtl"';
		},
		99
	);
	add_filter(
		'body_class',
		function ( $c ) {
			$c[] = 'rtl';
			$c[] = 'mb-lang-ar';
			return $c;
		}
	);
	add_action(
		'wp',
		function () {
			global $wp_locale;
			if ( $wp_locale ) {
				$wp_locale->text_direction = 'rtl';
			}
		}
	);
	add_action( 'template_redirect', 'mb_i18n_start', 0 );
	add_filter(
		'document_title_parts',
		function ( $parts ) {
			foreach ( $parts as $k => $v ) {
				$parts[ $k ] = mb_t( $v );
			}
			return $parts;
		},
		30
	);
}

/* Page scans from Translations → Content: no admin bar in the scanned page. */
if ( isset( $_GET['mb_scan'] ) ) { // phpcs:ignore
	add_filter( 'show_admin_bar', '__return_false' );
	add_action( 'send_headers', 'nocache_headers' );
}

/* hreflang alternates. */
add_action(
	'wp_head',
	function () {
		if ( is_404() || is_search() || ! mb_i18n_settings()['enabled'] ) {
			return;
		}
		printf( '<link rel="alternate" hreflang="en" href="%s" />' . "\n", esc_url( mb_switch_url( 'en' ) ) );
		printf( '<link rel="alternate" hreflang="ar" href="%s" />' . "\n", esc_url( mb_switch_url( 'ar' ) ) );
		printf( '<link rel="alternate" hreflang="x-default" href="%s" />' . "\n", esc_url( mb_switch_url( 'en' ) ) );
	},
	2
);

/* ------------------------------------------------------------------------
 * Dictionary
 * --------------------------------------------------------------------- */

/** Normalise a piece of text into its dictionary key. */
function mb_i18n_key( $text ) {
	$text = html_entity_decode( (string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = preg_replace( '#\s*<br\s*/?>\s*#i', ' | ', $text );
	$text = preg_replace( '#\s*\|\s*#u', ' | ', $text );
	$text = str_replace( "\xc2\xa0", ' ', $text );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/** English => Arabic: the theme's built-in translations, overridden by imported ones. */
function mb_i18n_dict() {
	static $d = null;
	if ( null === $d ) {
		$base = file_exists( MB_DIR . '/inc/lang/ar.php' ) ? include MB_DIR . '/inc/lang/ar.php' : array();
		$own  = get_option( 'mb_i18n_ar', array() );
		$d    = array();
		foreach ( $base as $en => $ar ) {
			if ( '' !== trim( (string) $ar ) ) {
				$d[ mb_i18n_key( $en ) ] = (string) $ar;
			}
		}
		foreach ( is_array( $own ) ? $own : array() as $en => $ar ) {
			if ( '' === trim( (string) $ar ) ) {
				unset( $d[ mb_i18n_key( $en ) ] ); // Cleared on the Edit screen: English is shown.
			} else {
				$d[ mb_i18n_key( $en ) ] = (string) $ar;
			}
		}
	}
	return $d;
}

/** Translate one string for the current language (or the given one). */
function mb_t( $text, $lang = null ) {
	if ( 'ar' !== ( $lang ? $lang : mb_lang() ) ) {
		return $text;
	}
	$dict = mb_i18n_dict();
	$k    = mb_i18n_key( $text );
	return isset( $dict[ $k ] ) ? str_replace( ' | ', ' ', $dict[ $k ] ) : $text;
}

/** Text worth translating: contains Latin letters and is not a URL, email or code. */
function mb_i18n_translatable( $k ) {
	$k = trim( wp_strip_all_tags( $k ) );
	return '' !== $k && preg_match( '/[A-Za-z]{2}/', $k ) && ! preg_match( '/\p{Arabic}/u', $k ) && ! preg_match( '#^(https?://|www\.|mailto:|tel:)|^[\w.+-]+@[\w-]+\.[\w.]+$|^[\w-]+\.(jpg|png|webp|svg|pdf)$#i', $k );
}

/* ------------------------------------------------------------------------
 * Output translation
 * --------------------------------------------------------------------- */

$GLOBALS['mb_i18n_missing'] = array();
$GLOBALS['mb_i18n_pieces']  = array();
$GLOBALS['mb_i18n_seen']    = array();
$GLOBALS['mb_i18n_images']  = array();
$GLOBALS['mb_i18n_region']  = 'page';

function mb_i18n_lookup( $raw ) {
	$k = mb_i18n_key( $raw );
	if ( ! mb_i18n_translatable( $k ) ) {
		return null;
	}
	if ( 'skip' !== $GLOBALS['mb_i18n_region'] ) {
		$GLOBALS['mb_i18n_seen'][ $GLOBALS['mb_i18n_region'] ][ $k ] = 1;
	}
	$dict = mb_i18n_dict();
	if ( isset( $dict[ $k ] ) ) {
		return $dict[ $k ];
	}
	$GLOBALS['mb_i18n_missing'][ $k ] = 1;
	return null;
}

function mb_i18n_start() {
	if ( is_feed() || is_robots() || is_trackback() ) {
		return;
	}
	$GLOBALS['mb_i18n_source'] = mb_i18n_current_source();
	ob_start( 'mb_i18n_end' );
}

/**
 * The page being shown, as a translation source: array( key, title, type, url ).
 */
function mb_i18n_current_source() {
	if ( is_404() ) {
		return array( 'e404', 'Page not found (404)', 'Error page', mb_localize_url( home_url( '/this-page-does-not-exist/' ), 'en' ) );
	}
	$id = get_queried_object_id();
	if ( $id && is_singular() ) {
		$pt    = get_post_type( $id );
		$types = array( 'page' => 'Page', 'mb_project' => 'Project', 'mb_vacancy' => 'Vacancy', 'post' => 'Post' );
		$url = mb_localize_url( get_permalink( $id ), 'en' );
		return array( 'p' . $id, html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), isset( $types[ $pt ] ) ? $types[ $pt ] : ucfirst( $pt ), $url );
	}
	return null;
}

function mb_i18n_end( $html ) {
	if ( ! is_string( $html ) || false === stripos( substr( $html, 0, 3000 ), '<html' ) ) {
		return $html;
	}
	$out = mb_i18n_process( $html );
	mb_i18n_remember_missing();
	mb_i18n_record_index();
	return $out;
}

/** Inline tags allowed inside a text block that is translated as one piece. */
const MB_I18N_INLINE = 'br|em|strong|b|i|span|small|sup|sub|u';

/**
 * Translate a full HTML document.
 */
function mb_i18n_process( $html ) {
	$pos = stripos( $html, '<body' );
	$GLOBALS['mb_i18n_region'] = 'page';
	if ( false !== $pos ) {
		$head = substr( $html, 0, $pos );
		$desc = '#<meta\b[^>]*name="description"[^>]*\scontent="([^"]*)"#i';
		$GLOBALS['mb_i18n_head'] = array( 'desc_en' => preg_match( $desc, $head, $d ) ? html_entity_decode( $d[1], ENT_QUOTES, 'UTF-8' ) : '' );
		$head = mb_i18n_meta( $head );
		$GLOBALS['mb_i18n_head']['title_ar'] = preg_match( '#<title>(.*?)</title>#is', $head, $t ) ? html_entity_decode( $t[1], ENT_QUOTES, 'UTF-8' ) : '';
		$GLOBALS['mb_i18n_head']['desc_ar']  = preg_match( $desc, $head, $d ) ? html_entity_decode( $d[1], ENT_QUOTES, 'UTF-8' ) : '';
		return $head . mb_i18n_process_part( substr( $html, $pos ) );
	}
	return mb_i18n_process_part( $html );
}

function mb_i18n_process_part( $html ) {
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>|<textarea\b[^>]*>.*?</textarea>|<svg\b[^>]*>.*?</svg>|<!--.*?-->)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $parts ) {
		return $html;
	}
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			if ( preg_match( '#^<!--mb:region:(\w+)-->$#', $part, $r ) ) {
				$GLOBALS['mb_i18n_region'] = $r[1];
			}
			continue;
		}
		if ( '' === $part ) {
			continue;
		}
		$part        = mb_i18n_images( $part );
		$part        = mb_i18n_blocks( $part );
		$part        = mb_i18n_text_nodes( $part );
		$part        = mb_i18n_attributes( $part );
		$part        = mb_i18n_links( $part );
		$parts[ $i ] = $part;
	}
	return implode( '', $parts );
}

/**
 * Elements whose content is text with at most line breaks / simple inline tags
 * are translated as a whole, so a heading with a designed line break stays one
 * sentence (Arabic word order differs from English).
 */
function mb_i18n_blocks( $html ) {
	$res = preg_replace_callback(
		'#<(h[1-6]|p|li|a|button|label|span|dt|dd|figcaption|td|th|option|strong|em|small|blockquote|cite|summary)\b([^>]*)>((?:(?!</?(?!(?:' . MB_I18N_INLINE . ')\b)[a-z]).)*?)</\1>#is',
		function ( $m ) {
			$inner = $m[3];
			if ( ! preg_match( '#<(?:' . MB_I18N_INLINE . ')\b#i', $inner ) ) {
				return $m[0]; // Plain text: handled by the text-node pass.
			}
			if ( preg_match( '#<(span|small|sup|sub)\b#i', $inner ) ) {
				return $m[0]; // Structural pieces (numbers, labels): each is its own row.
			}
			// Unbalanced (the lazy match stopped at a nested closing tag): leave to the text pass.
			foreach ( array( 'em', 'strong', 'b', 'i', 'span', 'small', 'sup', 'sub', 'u' ) as $t ) {
				if ( preg_match_all( '#<' . $t . '\b#i', $inner ) !== preg_match_all( '#</' . $t . '>#i', $inner ) ) {
					return $m[0];
				}
			}
			$tr = mb_i18n_lookup( mb_i18n_block_key( $inner ) );
			if ( null === $tr ) {
				// Its pieces are not separate sheet rows: the whole block is.
				foreach ( preg_split( '#<[^>]+>#', $inner ) as $piece ) {
					$GLOBALS['mb_i18n_pieces'][ mb_i18n_key( $piece ) ] = 1;
				}
				return $m[0];
			}
			return '<' . $m[1] . $m[2] . '>' . mb_i18n_block_html( $tr ) . '</' . $m[1] . '>';
		},
		$html
	);
	return null === $res ? $html : $res;
}

/** Sheet key for a block: text with its inline tags, line breaks as " | ", hidden helpers dropped. */
function mb_i18n_block_key( $inner ) {
	$inner = preg_replace( '#\s*<br\s*/?>\s*#i', ' | ', $inner );
	$inner = preg_replace( '#<span\b[^>]*aria-hidden="true"[^>]*>\s*</span>#i', '', $inner );
	$inner = preg_replace( '#<(em|strong|b|i|span|small|sup|sub|u)\b[^>]*>#i', '<$1>', $inner ); // Drop attributes.
	return $inner;
}

/** Turn a translated block back into safe HTML. */
function mb_i18n_block_html( $tr ) {
	$allowed = array();
	foreach ( array( 'em', 'strong', 'b', 'i', 'span', 'small', 'sup', 'sub', 'u' ) as $t ) {
		$allowed[ $t ] = array( 'class' => true );
	}
	$parts = array_map( 'trim', explode( '|', $tr ) );
	return implode( ' <br>', array_map( function ( $x ) use ( $allowed ) { return wp_kses( $x, $allowed ); }, $parts ) );
}

function mb_i18n_text_nodes( $html ) {
	$res = preg_replace_callback(
		'/>([^<>]+)</u',
		function ( $m ) {
			$raw = $m[1];
			if ( '' === trim( $raw ) ) {
				return $m[0];
			}
			$t = mb_i18n_lookup( $raw );
			if ( null === $t ) {
				return $m[0];
			}
			preg_match( '/^(\s*)/u', $raw, $lead );
			preg_match( '/(\s*)$/u', $raw, $trail );
			return '>' . $lead[1] . htmlspecialchars( $t, ENT_NOQUOTES, 'UTF-8', false ) . $trail[1] . '<';
		},
		$html
	);
	return null === $res ? $html : $res;
}

function mb_i18n_attributes( $html ) {
	$res = preg_replace_callback(
		'/(\s(?:placeholder|alt|title|aria-label|data-label|data-cursor))="([^"]*)"/u',
		function ( $m ) {
			$t = '' === trim( $m[2] ) ? null : mb_i18n_lookup( $m[2] );
			return null === $t ? $m[0] : $m[1] . '="' . esc_attr( str_replace( ' | ', ' ', $t ) ) . '"';
		},
		$html
	);
	return null === $res ? $html : $res;
}

/** Meta description and social titles/descriptions. */
function mb_i18n_meta( $html ) {
	$seo = mb_i18n_seo_current();
	if ( '' !== $seo['desc'] ) {
		$html = preg_replace( '#(<meta\b[^>]*(?:name|property)="(?:description|og:description|twitter:description)"[^>]*\scontent=")[^"]*(")#i', '${1}' . esc_attr( $seo['desc'] ) . '${2}', $html );
	}
	if ( '' !== $seo['title'] ) {
		$html = preg_replace( '#(<meta\b[^>]*(?:name|property)="(?:og:title|twitter:title)"[^>]*\scontent=")[^"]*(")#i', '${1}' . esc_attr( $seo['title'] ) . '${2}', $html );
	}
	$res = preg_replace_callback(
		'#(<meta\b[^>]*(?:name|property)="(?:description|og:title|og:description|twitter:title|twitter:description|og:site_name)"[^>]*\scontent=")([^"]*)(")#i',
		function ( $m ) {
			// Titles such as "Engineering | Mabani Steel": translate each part.
			$parts = array_map( 'trim', explode( '|', html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' ) ) );
			$done  = false;
			foreach ( $parts as $i => $part ) {
				$t = mb_i18n_lookup( $part );
				if ( null !== $t ) {
					$parts[ $i ] = str_replace( ' | ', ' ', $t );
					$done        = true;
				}
			}
			return $done ? $m[1] . esc_attr( implode( ' | ', $parts ) ) . $m[3] : $m[0];
		},
		$html
	);
	$html = null === $res ? $html : $res;
	$res  = preg_replace( '#(<meta\b[^>]*property="og:locale"[^>]*content=")[^"]*(")#i', '$1ar_AE$2', $html );
	return null === $res ? $html : $res;
}

/** Links typed into content (e.g. Elementor pages) keep the visitor in Arabic. */
function mb_i18n_links( $html ) {
	$res = preg_replace_callback(
		'#<(?:a|form|area)\b[^>]*>#i',
		function ( $tag ) {
			if ( false !== strpos( $tag[0], 'hreflang=' ) ) {
				return $tag[0]; // Language switcher / alternates point at a specific language.
			}
			$r = preg_replace_callback(
				'#(\s(?:href|action)=")([^"]+)(")#i',
				function ( $m ) {
					$url = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
					$new = mb_localize_url( $url, 'ar' );
					return $new === $url ? $m[0] : $m[1] . esc_url( $new ) . $m[3];
				},
				$tag[0]
			);
			return null === $r ? $tag[0] : $r;
		},
		$html
	);
	return null === $res ? $html : $res;
}

/** Keep a list of English text seen on Arabic pages without a translation. */
function mb_i18n_remember_missing() {
	$new = array_diff_key( $GLOBALS['mb_i18n_missing'], $GLOBALS['mb_i18n_pieces'] );
	if ( ! $new ) {
		return;
	}
	$list = get_option( 'mb_i18n_missing', array() );
	$list = is_array( $list ) ? $list : array();
	$add  = array_diff_key( $new, $list );
	if ( ! $add || count( $list ) > 5000 ) {
		return;
	}
	update_option( 'mb_i18n_missing', $list + $add, false );
}

/* ------------------------------------------------------------------------
 * Per-page index (what the Translations screens list), SEO and images
 * --------------------------------------------------------------------- */

/** Save the texts and images found on this Arabic page, when they changed. */
function mb_i18n_record_index() {
	$src = isset( $GLOBALS['mb_i18n_source'] ) ? $GLOBALS['mb_i18n_source'] : null;
	if ( http_response_code() >= 500 ) {
		return;
	}
	$seen   = $GLOBALS['mb_i18n_seen'];
	$pieces = $GLOBALS['mb_i18n_pieces'];
	$index  = get_option( 'mb_i18n_index', array() );
	$index  = is_array( $index ) ? $index : array();
	$dirty  = false;
	$parts  = array(
		'header' => array( 'header', 'Header & menu', 'Site part', mb_localize_url( home_url( '/' ), 'en' ) ),
		'footer' => array( 'footer', 'Footer', 'Site part', mb_localize_url( home_url( '/' ), 'en' ) ),
	);
	if ( $src ) {
		$parts['page'] = $src;
	}
	foreach ( $parts as $region => $info ) {
		if ( empty( $seen[ $region ] ) && 'page' !== $region ) {
			continue;
		}
		$strings = array_keys( array_diff_key( isset( $seen[ $region ] ) ? $seen[ $region ] : array(), $pieces ) );
		$images  = 'page' === $region ? array_keys( $GLOBALS['mb_i18n_images'] ) : array();
		$head    = 'page' === $region && isset( $GLOBALS['mb_i18n_head'] ) ? $GLOBALS['mb_i18n_head'] : array();
		$old     = isset( $index[ $info[0] ] ) ? $index[ $info[0] ] : array();
		$entry   = array(
			'title'   => $info[1],
			'type'    => $info[2],
			'url'     => $info[3],
			'strings' => $strings,
			'images'  => $images,
			'head'    => $head,
		);
		$same = $old && $old['strings'] === $strings && $old['images'] === $images && $old['title'] === $info[1] && $old['url'] === $info[3] && ( isset( $old['head'] ) ? $old['head'] : array() ) === $head;
		if ( ! $same ) {
			$prev               = $old && isset( $old['new'] ) ? $old['new'] : array();
			$entry['new']       = $old ? array_values( array_intersect( $strings, array_unique( array_merge( $prev, array_diff( $strings, $old['strings'] ) ) ) ) ) : array();
			$entry['time']      = time();
			$index[ $info[0] ] = $entry;
			$dirty             = true;
		}
	}
	if ( $dirty ) {
		update_option( 'mb_i18n_index', $index, false );
	}
}

/** Arabic meta title / description set for the page being shown. */
function mb_i18n_seo_current() {
	$src = isset( $GLOBALS['mb_i18n_source'] ) ? $GLOBALS['mb_i18n_source'] : null;
	$all = (array) get_option( 'mb_i18n_seo', array() );
	$row = $src && isset( $all[ $src[0] ] ) ? (array) $all[ $src[0] ] : array();
	return array(
		'title' => isset( $row['title'] ) ? (string) $row['title'] : '',
		'desc'  => isset( $row['desc'] ) ? (string) $row['desc'] : '',
	);
}

if ( mb_is_ar() ) {
	add_filter(
		'pre_get_document_title',
		function ( $title ) {
			$seo = mb_i18n_seo_current();
			return '' !== $seo['title'] ? $seo['title'] : $title;
		},
		99
	);
}

/** Note the images of the page and swap the ones given an Arabic version. */
function mb_i18n_images( $html ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( (array) get_option( 'mb_i18n_images', array() ) as $orig => $id ) {
			$url = wp_get_attachment_image_url( (int) $id, 'full' );
			if ( $url ) {
				$map[ $orig ] = $url;
			}
		}
	}
	$region = $GLOBALS['mb_i18n_region'];
	$res    = preg_replace_callback(
		'#<picture\b[^>]*>.*?</picture>|<img\b[^>]*>#is',
		function ( $m ) use ( $map, $region ) {
			if ( ! preg_match( '#<img\b[^>]*\ssrc="([^"]+)"#i', $m[0], $s ) ) {
				return $m[0];
			}
			$orig = mb_i18n_image_key( html_entity_decode( $s[1], ENT_QUOTES, 'UTF-8' ) );
			if ( 'page' === $region ) {
				$GLOBALS['mb_i18n_images'][ $orig ] = 1;
			}
			if ( ! isset( $map[ $orig ] ) ) {
				return $m[0];
			}
			$out = preg_replace( '#<source\b[^>]*>#i', '', $m[0] );
			$out = preg_replace( '#\s(?:srcset|sizes)="[^"]*"#i', '', $out );
			return preg_replace( '#(<img\b[^>]*\ssrc=")[^"]+(")#i', '${1}' . esc_url( $map[ $orig ] ) . '${2}', $out, 1 );
		},
		$html
	);
	return null === $res ? $html : $res;
}

/** An image address without its size suffix and query, e.g. .../photo.jpg. */
function mb_i18n_image_key( $url ) {
	$url = preg_replace( '#\?.*$#', '', $url );
	return preg_replace( '#-\d+x\d+(\.\w+)$#', '$1', $url );
}

/* ------------------------------------------------------------------------
 * Language switcher
 * --------------------------------------------------------------------- */

/**
 * "EN | عربي" switcher.
 *
 * @param string $class Extra class.
 */
function mb_lang_switcher( $class = '' ) {
	$set = mb_i18n_settings();
	if ( ! $set['enabled'] || ! $set['switcher'] ) {
		return '';
	}
	$cur = mb_lang();
	$out = '<nav class="mb-lang ' . esc_attr( $class ) . '" aria-label="Language">';
	$i   = 0;
	foreach ( MB_LANGS as $code => $l ) {
		if ( $i++ ) {
			$out .= '<span class="mb-lang__sep" aria-hidden="true"></span>';
		}
		$out .= sprintf(
			'<a class="mb-lang__link%1$s" href="%2$s" hreflang="%3$s" lang="%3$s"%4$s data-no-transition>%5$s</a>',
			$code === $cur ? ' is-current' : '',
			esc_url( mb_switch_url( $code ) ),
			esc_attr( $code ),
			$code === $cur ? ' aria-current="true"' : '',
			esc_html( '' !== trim( (string) $set[ 'label_' . $code ] ) ? $set[ 'label_' . $code ] : $l['short'] )
		);
	}
	return $out . '</nav>';
}

/* Arabic font + right-to-left adjustments. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! mb_is_ar() ) {
			return;
		}
		wp_enqueue_style( 'mabani-font-ar', MB_URI . '/assets/css/fonts-ar.css', array(), MB_VERSION );
		// Mirrored copies of the theme styles (generated with rtlcss: main-rtl.css, pages/*-rtl.css).
		add_filter(
			'style_loader_src',
			function ( $src, $handle ) {
				if ( in_array( $handle, array( 'mabani', 'mabani-page' ), true ) ) {
					$rtl = preg_replace( '#\.css(\?|$)#', '-rtl.css$1', $src, 1 );
					$rel = (string) wp_parse_url( $rtl, PHP_URL_PATH );
					$file = MB_DIR . substr( $rel, strlen( (string) wp_parse_url( MB_URI, PHP_URL_PATH ) ) );
					return file_exists( $file ) ? $rtl : $src;
				}
				return $src;
			},
			10,
			2
		);
		wp_enqueue_style( 'mabani-rtl', MB_URI . '/assets/css/rtl.css', array( 'mabani' ), MB_VERSION . '.' . filemtime( MB_DIR . '/assets/css/rtl.css' ) );
		$css = trim( (string) mb_i18n_settings()['css'] );
		if ( '' !== $css ) {
			wp_add_inline_style( 'mabani-rtl', wp_strip_all_tags( $css ) );
		}
	},
	30
);

/** Date such as "12 December 2026", with Arabic month names on Arabic pages. */
function mb_date( $ts ) {
	$ts = (int) $ts;
	if ( ! mb_is_ar() ) {
		return gmdate( 'j F Y', $ts );
	}
	$months = array( 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' );
	return gmdate( 'j', $ts ) . ' ' . $months[ (int) gmdate( 'n', $ts ) - 1 ] . ' ' . gmdate( 'Y', $ts );
}

/** Strings used by main.js (form messages). */
function mb_js_strings() {
	$s = array(
		'Please enter a valid email address.',
		'Please confirm to continue.',
		'This field is required.',
		'Please check the highlighted fields.',
		'Sending…',
		'Something went wrong. Please try again or email us directly.',
		'Connection problem. Please try again or email us directly.',
		'Files exceed the %s MB limit. Please email larger files instead.',
		'Close',
	);
	$out = array();
	foreach ( $s as $str ) {
		$t = mb_t( $str );
		if ( $t !== $str ) {
			$out[ $str ] = $t;
		}
	}
	return $out;
}

/* [mabani_language_switcher] — the EN | عربي switch anywhere in content. */
add_shortcode(
	'mabani_language_switcher',
	function () {
		return mb_lang_switcher( 'mb-lang--inline' );
	}
);
