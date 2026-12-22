<?php
/**
 * Mabani Steel — Hello Elementor child theme.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

define( 'MB_VERSION', '1.3.1' );
define( 'MB_PROJECTS_SYNC', 1 ); // Raise to re-apply inc/projects-data.php to the project records.
define( 'MB_DIR', get_stylesheet_directory() );
define( 'MB_URI', get_stylesheet_directory_uri() );

require MB_DIR . '/inc/i18n.php';
require MB_DIR . '/inc/data.php';
require MB_DIR . '/inc/projects-data.php';
require MB_DIR . '/inc/helpers.php';
require MB_DIR . '/inc/setup.php';
require MB_DIR . '/inc/post-types.php';
require MB_DIR . '/inc/forms.php';
require MB_DIR . '/inc/admin.php';
require MB_DIR . '/inc/privacy-content.php';
require MB_DIR . '/inc/installer.php';
require MB_DIR . '/inc/redirects.php';
if ( is_admin() ) {
	require MB_DIR . '/inc/i18n-admin.php';
}
