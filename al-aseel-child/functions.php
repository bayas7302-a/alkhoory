<?php
/**
 * Al Aseel Child theme bootstrap.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

define( 'AA_THEME_VERSION', '1.18.0' );
define( 'AA_THEME_DIR', get_stylesheet_directory() );
define( 'AA_THEME_URI', get_stylesheet_directory_uri() );

require_once AA_THEME_DIR . '/inc/helpers.php';
require_once AA_THEME_DIR . '/inc/setup.php';
require_once AA_THEME_DIR . '/inc/class-site-parts.php';
require_once AA_THEME_DIR . '/inc/class-seeder.php';
require_once AA_THEME_DIR . '/inc/class-effects.php';
require_once AA_THEME_DIR . '/inc/class-elementor.php';
require_once AA_THEME_DIR . '/inc/class-inspection-form.php';
require_once AA_THEME_DIR . '/inc/class-performance.php';
require_once AA_THEME_DIR . '/inc/class-seo.php';
require_once AA_THEME_DIR . '/inc/class-content-updates.php';
require_once AA_THEME_DIR . '/inc/class-reviews.php';
require_once AA_THEME_DIR . '/inc/class-map.php';
require_once AA_THEME_DIR . '/inc/class-social.php';

AA_Site_Parts::instance();
AA_Seeder::instance();
AA_Effects::instance();
AA_Elementor::instance();
AA_Inspection_Form::instance();
AA_Performance::instance();
AA_SEO::instance();
AA_Content_Updates::instance();
AA_Reviews::instance();
AA_Map::instance();
AA_Social::instance();
