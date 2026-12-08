<?php
/**
 * Renders the child theme's header/footer template parts outside WordPress (minimal stubs),
 * so build.py can preview them / embed them on pages before the theme is activated.
 * Usage: php render.php <header|footer> <site_url> <logo_url>
 */
define( 'ABSPATH', __DIR__ );
$part = $argv[1];
$GLOBALS['lobo_site'] = rtrim( $argv[2], '/' );
$GLOBALS['lobo_logo'] = $argv[3];

function home_url( $p = '/' ) { return $GLOBALS['lobo_site'] . '/' . ltrim( $p, '/' ); }
function esc_url( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function __( $s ) { return $s; }
function get_bloginfo( $k = '' ) { return 'Lobo Tailors'; }
function has_nav_menu( $l ) { return false; }
function get_nav_menu_locations() { return array(); }
function wp_nav_menu( $a ) {}
function wp_get_nav_menu_items( $m ) { return array(); }
function get_stylesheet_directory() { return __DIR__ . '/lobo-child'; }
function get_stylesheet_directory_uri() { return ''; }
function add_action() {}
function add_filter() {}
function register_nav_menus() {}
function get_posts( $a = array() ) { return array(); }

require __DIR__ . '/lobo-child/inc/data.php';
// functions.php helpers without the WordPress hooks
$src = file_get_contents( __DIR__ . '/lobo-child/functions.php' );
$src = preg_replace( '/^<\?php/', '', $src );
$src = str_replace( "require_once get_stylesheet_directory() . '/inc/data.php';", '', $src );
$src = str_replace( "define( 'LOBO_VERSION'", "if(!defined('LOBO_VERSION')) define( 'LOBO_VERSION'", $src );
$src = preg_replace( '/function lobo_logo_url\(\) \{.*?\n\}/s', 'function lobo_logo_url() { return $GLOBALS["lobo_logo"]; }', $src );
eval( $src );

include __DIR__ . '/lobo-child/parts/' . ( 'header' === $part ? 'header-main.php' : 'footer-main.php' );
