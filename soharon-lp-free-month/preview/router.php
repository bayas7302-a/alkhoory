<?php
/**
 * Dev server router:  php -S 127.0.0.1:8090 -t . preview/router.php   (run from the plugin root)
 *   /                         → renders the template
 *   /wp-json/soharon/v1/...   → fake endpoints (case studies from fixtures, lead always ok)
 *   anything else             → static file
 */
$uri = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );

if ( preg_match( '#^/wp-json/soharon/v1/(.+)$#', $uri, $m ) ) {
	require __DIR__ . '/wp-stubs.php';
	require SOHARON_LP_DIR . 'inc/helpers.php';
	header( 'Content-Type: application/json' );
	if ( 'case-studies' === $m[1] ) {
		$all  = soharon_lp_preview_cases( $_GET['type'] ?? 'google-ads' );
		$per  = (int) ( $_GET['per_page'] ?? 6 );
		$page = max( 1, (int) ( $_GET['page'] ?? 1 ) );
		usleep( 400000 );
		echo json_encode( array( 'items' => array_slice( $all, ( $page - 1 ) * $per, $per ), 'total' => count( $all ), 'pages' => (int) ceil( count( $all ) / $per ) ) );
	} elseif ( 'nonce' === $m[1] ) {
		echo json_encode( array( 'nonce' => 'preview' ) );
	} elseif ( 'lead' === $m[1] ) {
		$p = json_decode( file_get_contents( 'php://input' ), true );
		usleep( 500000 );
		echo json_encode( array( 'ok' => true, 'name' => $p['name'] ?? '' ) );
	}
	return true;
}

if ( preg_match( '#^/message-sent-dm-free-month/?$#', $uri ) ) {
	require __DIR__ . '/wp-stubs.php';
	require SOHARON_LP_DIR . 'inc/helpers.php';
	ob_start();
	include SOHARON_LP_DIR . 'templates/thank-you.php';
	$h = ob_get_clean();
	$h = preg_replace( '#<link[^>]+lp\.css[^>]*>#', '', $h );
	echo str_replace( '</head>', '<link rel="stylesheet" href="/assets/css/thanks.css">' . "\n</head>", $h );
	return true;
}

if ( '/' === $uri || '/index.html' === $uri ) {
	require __DIR__ . '/render.php';
	return true;
}
return false;
