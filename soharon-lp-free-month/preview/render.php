<?php
/**
 * Render the landing page template outside WordPress.
 *   php preview/render.php > /tmp/lp.html
 * or use preview/router.php with the PHP dev server.
 */
require_once __DIR__ . '/wp-stubs.php';
require_once SOHARON_LP_DIR . 'inc/helpers.php';
require_once SOHARON_LP_DIR . 'inc/case-studies.php';
require_once SOHARON_LP_DIR . 'inc/variants.php';
function soharon_lp_is_template() { return true; }
require SOHARON_LP_DIR . 'templates/lp-free-month.php';
