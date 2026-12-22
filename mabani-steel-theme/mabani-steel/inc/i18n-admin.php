<?php
/**
 * Translations (admin menu): edit the Arabic website page by page, or with spreadsheets.
 *
 * Screens: Content & Export · Import · Edit Translations · SEO · Images · Settings.
 * Every page, the header, the footer and the form messages are listed separately
 * with their own progress, export and editor. Texts are matched by their English
 * wording, so one translation is used wherever that text appears.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

require_once MB_DIR . '/inc/i18n-sheets.php';

const MB_TR_CAP = 'manage_options';

/* ------------------------------------------------------------------------
 * Data
 * --------------------------------------------------------------------- */

/** Built-in translations (inc/lang/ar.php), keyed. */
function mb_tr_base() {
	static $b = null;
	if ( null === $b ) {
		$b   = array();
		$raw = file_exists( MB_DIR . '/inc/lang/ar.php' ) ? include MB_DIR . '/inc/lang/ar.php' : array();
		foreach ( (array) $raw as $en => $ar ) {
			$b[ mb_i18n_key( $en ) ] = (string) $ar;
		}
	}
	return $b;
}

/** Translations added or changed on these screens / by import (English => Arabic, '' = show English). */
function mb_tr_own() {
	$o = get_option( 'mb_i18n_ar', array() );
	return is_array( $o ) ? $o : array();
}

/** The Arabic currently used for a text ('' when none). */
function mb_tr_get( $en ) {
	$own = mb_tr_own();
	if ( array_key_exists( $en, $own ) ) {
		return (string) $own[ $en ];
	}
	$base = mb_tr_base();
	return isset( $base[ $en ] ) ? $base[ $en ] : '';
}

/**
 * Store translations. Returns array( added, changed ).
 *
 * @param array $rows        English => Arabic.
 * @param bool  $empty_clear An empty value clears the translation (Edit screen); otherwise it is skipped (import).
 */
function mb_tr_save( array $rows, $empty_clear = false ) {
	$own     = mb_tr_own();
	$base    = mb_tr_base();
	$missing = (array) get_option( 'mb_i18n_missing', array() );
	$added   = 0;
	$changed = 0;
	$allowed = array( 'em' => array(), 'strong' => array(), 'b' => array(), 'i' => array(), 'u' => array() );
	foreach ( $rows as $en => $ar ) {
		$en = mb_i18n_key( $en );
		$ar = trim( wp_kses( (string) $ar, $allowed ) );
		if ( '' === $en ) {
			continue;
		}
		$before = mb_tr_get( $en );
		if ( '' === $ar ) {
			if ( ! $empty_clear || '' === $before ) {
				continue;
			}
			if ( isset( $base[ $en ] ) ) {
				$own[ $en ] = ''; // Hide the built-in translation.
			} else {
				unset( $own[ $en ] );
			}
			$changed++;
			continue;
		}
		unset( $missing[ $en ] );
		if ( $ar === $before ) {
			continue;
		}
		'' === $before ? $added++ : $changed++;
		if ( isset( $base[ $en ] ) && $base[ $en ] === $ar ) {
			unset( $own[ $en ] );
		} else {
			$own[ $en ] = $ar;
		}
	}
	update_option( 'mb_i18n_ar', $own, false );
	update_option( 'mb_i18n_missing', $missing, false );
	// Texts just translated are no longer "new".
	$index = (array) get_option( 'mb_i18n_index', array() );
	foreach ( $index as $k => $e ) {
		if ( ! empty( $e['new'] ) ) {
			$index[ $k ]['new'] = array_values(
				array_filter(
					$e['new'],
					function ( $t ) use ( $rows ) {
						return ! isset( $rows[ $t ] ) || '' === trim( (string) $rows[ $t ] );
					}
				)
			);
		}
	}
	update_option( 'mb_i18n_index', $index, false );
	if ( $added || $changed ) {
		mb_tr_purge_caches();
	}
	return array( $added, $changed );
}

/** Form and pop-up messages (written in code, not shown on a page until used). */
function mb_tr_form_strings() {
	$list = array();
	$code = (string) file_get_contents( MB_DIR . '/inc/forms.php' ); // phpcs:ignore
	if ( preg_match_all( "#mb_t\\(\\s*'((?:[^'\\\\]|\\\\.)*)'#", $code, $m ) ) {
		$list = array_merge( $list, $m[1] );
	}
	if ( preg_match( '#\\$msgs\\s*=\\s*array\\((.*?)\\);#s', $code, $block ) && preg_match_all( "#=>\\s*'((?:[^'\\\\]|\\\\.)*)'#", $block[1], $m ) ) {
		$list = array_merge( $list, $m[1] );
	}
	$js = (string) file_get_contents( MB_DIR . '/inc/i18n.php' ); // phpcs:ignore
	if ( preg_match( '#function mb_js_strings\\(\\).*?array\\((.*?)\\);#s', $js, $block ) && preg_match_all( "#'((?:[^'\\\\]|\\\\.)*)'#", $block[1], $m ) ) {
		$list = array_merge( $list, $m[1] );
	}
	$list[] = 'Last updated';
	$out    = array();
	foreach ( $list as $s ) {
		$out[ mb_i18n_key( stripslashes( $s ) ) ] = 1;
	}
	return array_keys( $out );
}

/**
 * Every translation source, in site order.
 *
 * @return array key => array( title, type, url, strings, images, new, head, time, scanned, post_id )
 */
function mb_tr_sources() {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	$index = (array) get_option( 'mb_i18n_index', array() );
	$out   = array();
	$add   = function ( $key, $title, $type, $url, $post_id = 0 ) use ( &$out, $index ) {
		$e           = isset( $index[ $key ] ) ? $index[ $key ] : array();
		$out[ $key ] = array(
			'title'   => isset( $e['title'] ) && 0 !== strpos( $key, 'p' ) ? $e['title'] : $title,
			'type'    => $type,
			'url'     => $url ? $url : ( isset( $e['url'] ) ? $e['url'] : '' ),
			'strings' => isset( $e['strings'] ) ? $e['strings'] : array(),
			'images'  => isset( $e['images'] ) ? $e['images'] : array(),
			'new'     => isset( $e['new'] ) ? $e['new'] : array(),
			'head'    => isset( $e['head'] ) ? $e['head'] : array(),
			'time'    => isset( $e['time'] ) ? $e['time'] : 0,
			'scanned' => (bool) $e,
			'post_id' => $post_id,
		);
	};
	$home = home_url( '/' );
	$add( 'header', 'Header & menu', 'Site part', $home );
	$add( 'footer', 'Footer', 'Site part', $home );
	foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title', 'post_status' => 'publish' ) ) as $p ) {
		// Menu-group pages (no template, only children) redirect to their first sub-page.
		if ( ! isset( $index[ 'p' . $p->ID ] ) && ! get_page_template_slug( $p ) && get_children( array( 'post_parent' => $p->ID, 'post_type' => 'page', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		$depth = count( get_post_ancestors( $p ) );
		$add( 'p' . $p->ID, str_repeat( '— ', $depth ) . html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ), 'Page', get_permalink( $p ), $p->ID );
	}
	foreach ( array( 'mb_project' => 'Project', 'mb_vacancy' => 'Vacancy' ) as $pt => $label ) {
		$viewable = is_post_type_viewable( $pt );
		foreach ( get_posts( array( 'post_type' => $pt, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $p ) {
			if ( $viewable || isset( $index[ 'p' . $p->ID ] ) ) {
				$add( 'p' . $p->ID, html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ), $label, $viewable ? get_permalink( $p ) : '', $p->ID );
			}
		}
	}
	$add( 'e404', 'Page not found (404)', 'Error page', home_url( '/this-page-does-not-exist/' ) );
	foreach ( $index as $key => $e ) {
		if ( ! isset( $out[ $key ] ) && 0 !== strpos( $key, 'p' ) ) {
			$add( $key, $e['title'], $e['type'], $e['url'] );
		}
	}
	$out['forms'] = array(
		'title'   => 'Forms & messages',
		'type'    => 'Site part',
		'url'     => '',
		'strings' => mb_tr_form_strings(),
		'images'  => array(),
		'new'     => array(),
		'head'    => array(),
		'time'    => 0,
		'scanned' => true,
		'post_id' => 0,
	);
	return $out;
}

/** Addresses the scan opens (Arabic version of every page). */
function mb_tr_scan_urls() {
	$urls = array();
	foreach ( mb_tr_sources() as $key => $s ) {
		if ( $s['url'] && 'header' !== $key && 'footer' !== $key ) {
			$urls[] = add_query_arg( 'mb_scan', 1, mb_localize_url( $s['url'], 'ar' ) );
		}
	}
	return array_values( array_unique( $urls ) );
}

/** Progress for one source: array( done, total ). */
function mb_tr_progress( $strings ) {
	$done = 0;
	foreach ( $strings as $t ) {
		$done += '' !== mb_tr_get( $t ) ? 1 : 0;
	}
	return array( $done, count( $strings ) );
}

/* ------------------------------------------------------------------------
 * Menu, styles, shared bits
 * --------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Translations', 'Translations', MB_TR_CAP, 'mb-translations', 'mb_tr_page_content', 'dashicons-translation', 81 );
		add_submenu_page( 'mb-translations', 'Content & Export', 'Content & Export', MB_TR_CAP, 'mb-translations', 'mb_tr_page_content' );
		add_submenu_page( 'mb-translations', 'Import', 'Import', MB_TR_CAP, 'mb-tr-import', 'mb_tr_page_import' );
		add_submenu_page( 'mb-translations', 'Edit Translations', 'Edit Translations', MB_TR_CAP, 'mb-tr-edit', 'mb_tr_page_edit' );
		add_submenu_page( 'mb-translations', 'SEO', 'SEO', MB_TR_CAP, 'mb-tr-seo', 'mb_tr_page_seo' );
		add_submenu_page( 'mb-translations', 'Images', 'Images', MB_TR_CAP, 'mb-tr-images', 'mb_tr_page_images' );
		add_submenu_page( 'mb-translations', 'Languages & Settings', 'Languages & Settings', MB_TR_CAP, 'mb-tr-settings', 'mb_tr_page_settings' );
	}
);

/* Old address (Settings → Mabani Translations) → new screen. */
add_action(
	'admin_init',
	function () {
		if ( isset( $_GET['page'] ) && 'mabani-translations' === $_GET['page'] ) { // phpcs:ignore
			wp_safe_redirect( admin_url( 'admin.php?page=mb-translations' ) );
			exit;
		}
	}
);

add_action(
	'admin_head',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || ( false === strpos( $screen->id, 'mb-translations' ) && false === strpos( $screen->id, 'mb-tr-' ) ) ) {
			return;
		}
		?>
		<style>
			.mb-tr { max-width: 1240px; }
			.mb-tr > h1 { font-size: 22px; font-weight: 600; margin-bottom: 6px; display: flex; align-items: center; gap: 10px; }
			.mb-tr > h1::before { content: "\f326"; font-family: dashicons; font-size: 20px; color: #fff; background: #C8102E; width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-weight: 400; }
			.mb-tr .mb-card { background: #fff; border: 1px solid #e2e4e7; border-radius: 10px; padding: 20px 24px; margin: 18px 0; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
			.mb-tr .mb-card h2 { margin: 0 0 14px; font-size: 15px; font-weight: 600; padding-bottom: 12px; border-bottom: 1px solid #f0f0f1; }
			.mb-tr .mb-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 18px; }
			@media (max-width: 960px) { .mb-tr .mb-grid2 { grid-template-columns: 1fr; } }
			.mb-tr .mb-grid2 > .mb-card { margin: 0; }
			.mb-tr table.widefat { border: 1px solid #e2e4e7; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
			.mb-tr table.widefat thead th, .mb-tr table.widefat thead td { background: #f6f7f7; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: .03em; color: #50575e; border-bottom: 1px solid #e2e4e7; }
			.mb-tr table.widefat td, .mb-tr table.widefat th { vertical-align: middle; padding-top: 10px; padding-bottom: 10px; }
			.mb-tr .mb-progress { display: inline-block; width: 90px; height: 6px; background: #eef0f2; border-radius: 99px; vertical-align: middle; margin-inline-end: 8px; overflow: hidden; }
			.mb-tr .mb-progress span { display: block; height: 100%; background: #C8102E; border-radius: 99px; }
			.mb-tr .mb-progress.is-done span { background: #00a32a; }
			.mb-tr .mb-muted { color: #646970; }
			.mb-tr .mb-badge { display: inline-block; margin-top: 4px; padding: 1px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; background: #fcf0e3; color: #8a4b0b; }
			.mb-tr .mb-badge--grey { background: #f0f0f1; color: #50575e; }
			.mb-tr .mb-type { display: inline-block; padding: 2px 8px; border-radius: 4px; background: #f0f0f1; font-size: 12px; }
			.mb-tr .mb-actions .button { margin: 2px 4px 2px 0; }
			.mb-tr .mb-editor td { vertical-align: top; }
			.mb-tr .mb-editor textarea { width: 100%; min-height: 46px; border-radius: 6px; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; font-size: 14px; line-height: 1.6; }
			.mb-tr .mb-editor tr.is-todo textarea { border-color: #dba617; background: #fffbf0; }
			.mb-tr .mb-source { white-space: pre-wrap; word-break: break-word; font-size: 13px; color: #1d2327; }
			.mb-tr .mb-toolbar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin: 14px 0; }
			.mb-tr .mb-toolbar input[type=search] { min-width: 280px; }
			.mb-tr .mb-toolbar select { max-width: 460px; }
			.mb-tr .mb-sticky { position: sticky; bottom: 0; background: #f0f0f1; padding: 12px 0; border-top: 1px solid #dcdcde; z-index: 5; }
			.mb-tr .mb-thumb { width: 110px; height: 72px; object-fit: cover; border-radius: 6px; background: #f0f0f1; display: block; }
			.mb-tr .mb-thumb[hidden], .mb-tr [hidden] { display: none; }
			.mb-tr .mb-counter { display: block; font-size: 11px; margin: 2px 0 8px; }
			.mb-tr .mb-seo td { vertical-align: top; }
			.mb-tr .mb-seo input[type=text], .mb-tr .mb-seo textarea { width: 100%; }
			.mb-tr .mb-scan-bar { height: 8px; background: #eef0f2; border-radius: 99px; overflow: hidden; margin: 12px 0 4px; max-width: 520px; }
			.mb-tr .mb-scan-bar span { display: block; height: 100%; width: 0; background: #C8102E; transition: width .3s; }
			.mb-tr .mb-stats { display: flex; gap: 14px; flex-wrap: wrap; margin: 14px 0 4px; }
			.mb-tr .mb-stat { background: #fff; border: 1px solid #e2e4e7; border-radius: 10px; padding: 14px 18px; min-width: 170px; }
			.mb-tr .mb-stat strong { display: block; font-size: 24px; line-height: 1.2; }
			.mb-tr code.mb-big { font-size: 13px; padding: 4px 8px; border-radius: 4px; }
			.mb-tr [dir=rtl] { text-align: right; }
		</style>
		<?php
	}
);

function mb_tr_notice() {
	if ( ! empty( $_GET['mb_msg'] ) ) { // phpcs:ignore
		$err = ! empty( $_GET['mb_err'] ); // phpcs:ignore
		printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', $err ? 'error' : 'success', esc_html( sanitize_text_field( wp_unslash( $_GET['mb_msg'] ) ) ) ); // phpcs:ignore
	}
	if ( ! mb_i18n_settings()['enabled'] ) {
		printf( '<div class="notice notice-warning"><p>The Arabic website is switched off. Visitors to /ar/ see the English pages. <a href="%s">Turn it on in Languages &amp; Settings</a>.</p></div>', esc_url( admin_url( 'admin.php?page=mb-tr-settings' ) ) );
	}
}

function mb_tr_back( $page, $msg, $err = false, $extra = array() ) {
	$args = array_merge( array( 'page' => $page, 'mb_msg' => rawurlencode( $msg ) ), $extra );
	if ( $err ) {
		$args['mb_err'] = 1;
	}
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

function mb_tr_check( $action ) {
	if ( ! current_user_can( MB_TR_CAP ) || ! check_admin_referer( $action ) ) {
		wp_die( 'Not allowed.' );
	}
}

function mb_tr_view_links( $s ) {
	if ( ! $s['url'] ) {
		return '';
	}
	return sprintf(
		'<a href="%s" target="_blank">View English</a> · <a href="%s" target="_blank">View Arabic</a>',
		esc_url( $s['url'] ),
		esc_url( mb_localize_url( $s['url'], 'ar' ) )
	);
}

function mb_tr_label( $s ) {
	return trim( str_replace( '—', '', $s['title'] ) );
}

/* ------------------------------------------------------------------------
 * Content & Export
 * --------------------------------------------------------------------- */

function mb_tr_page_content() {
	$sources = mb_tr_sources();
	$zip     = MB_Sheets::can_zip();
	$index   = (array) get_option( 'mb_i18n_index', array() );
	$last    = 0;
	$all     = array();
	foreach ( $sources as $s ) {
		$last = max( $last, (int) $s['time'] );
		foreach ( $s['strings'] as $t ) {
			$all[ $t ] = 1;
		}
	}
	list( $done_all, $total_all ) = mb_tr_progress( array_keys( $all ) );
	$unscanned                    = count( array_filter( $sources, function ( $s ) { return ! $s['scanned']; } ) );
	?>
	<div class="wrap mb-tr">
		<h1>Content &amp; Export</h1>
		<?php mb_tr_notice(); ?>
		<p class="mb-muted" style="max-width:900px">Every page, project page, the header, the footer and the form messages are listed below with their own Arabic progress. Translate a page here in the browser (<strong>Translate</strong>), or export spreadsheets: column A holds the English text, column B the Arabic. Fill column B and upload the file on the <a href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-import' ) ); ?>">Import</a> screen.</p>

		<div class="mb-stats">
			<div class="mb-stat"><strong><?php echo (int) $total_all; ?></strong><span class="mb-muted">Texts on the site</span></div>
			<div class="mb-stat"><strong><?php echo (int) $done_all; ?></strong><span class="mb-muted">Translated into Arabic</span></div>
			<div class="mb-stat"><strong><?php echo (int) ( $total_all - $done_all ); ?></strong><span class="mb-muted">Still in English</span></div>
			<div class="mb-stat"><strong><?php echo $total_all ? (int) floor( 100 * $done_all / $total_all ) : 0; ?>%</strong><span class="mb-muted">Complete</span></div>
		</div>

		<div class="mb-grid2">
			<div class="mb-card">
				<h2>Scan pages</h2>
				<p>Opens the Arabic version of every page in the background to list its texts and images. Run it after adding pages, projects or vacancies, or after editing page content. A page's list is also updated whenever someone views it in Arabic.</p>
				<p class="mb-muted">Last change found: <?php echo $last ? esc_html( human_time_diff( $last ) . ' ago' ) : 'never'; ?><?php echo $unscanned ? ' · ' . (int) $unscanned . ' page(s) not scanned yet' : ''; ?></p>
				<button type="button" class="button button-primary" id="mb-scan">Scan all pages</button>
				<div class="mb-scan-bar" hidden><span></span></div>
				<p class="mb-muted" id="mb-scan-status"></p>
			</div>
			<form class="mb-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="mb-export">
				<h2>Export</h2>
				<?php wp_nonce_field( 'mb_tr_export' ); ?>
				<input type="hidden" name="action" value="mb_tr_export">
				<p><label><strong>Format</strong><br>
					<select name="format">
						<?php if ( $zip ) : ?>
							<option value="xlsx">Excel workbook (.xlsx): one sheet per page</option>
							<option value="zip">ZIP of CSV files: one CSV per page</option>
						<?php endif; ?>
						<option value="csv_single">Single CSV: all unique texts of the selected pages</option>
					</select></label></p>
				<p>
					<label><input type="checkbox" name="include_existing" value="1" checked> Pre-fill translations that already exist (untick to get empty Arabic cells)</label><br>
					<label><input type="checkbox" name="only_missing" value="1"> Only rows that still need a translation</label><br>
					<label><input type="checkbox" name="with_seo" value="1"> Include SEO meta titles and descriptions (separate "SEO" sheet)</label><br>
					<label><input type="checkbox" name="with_images" value="1"> Include image addresses (separate "Images" sheet)</label>
				</p>
				<p class="mb-muted">Tick pages in the table to export only those; with nothing ticked, everything is exported.</p>
				<?php submit_button( 'Download export', 'primary', 'submit', false ); ?>
			</form>
		</div>

		<table class="widefat striped" style="margin-top:18px">
			<thead>
				<tr>
					<td class="check-column"><input type="checkbox" onclick="var c=this.checked;document.querySelectorAll('.mb-src').forEach(function(x){x.checked=c})"></td>
					<th style="width:110px">Type</th>
					<th>Title</th>
					<th style="width:80px">Texts</th>
					<th style="width:200px">Arabic</th>
					<th style="width:320px">Actions</th>
				</tr>
			</thead>
			<tbody>
			<?php
			foreach ( $sources as $key => $s ) :
				list( $done, $total ) = mb_tr_progress( $s['strings'] );
				$pct                  = $total ? (int) floor( 100 * $done / $total ) : 0;
				$new                  = count( array_filter( $s['new'], function ( $t ) { return '' === mb_tr_get( $t ); } ) );
				$dl                   = wp_nonce_url( admin_url( 'admin-post.php?action=mb_tr_export&include_existing=1&sources[]=' . rawurlencode( $key ) ), 'mb_tr_export' );
				?>
				<tr>
					<th class="check-column"><input type="checkbox" class="mb-src" name="sources[]" value="<?php echo esc_attr( $key ); ?>" form="mb-export"></th>
					<td><span class="mb-type"><?php echo esc_html( $s['type'] ); ?></span></td>
					<td><strong><?php echo esc_html( $s['title'] ); ?></strong><br><span class="mb-muted"><?php echo mb_tr_view_links( $s ); // phpcs:ignore ?></span></td>
					<td><?php echo $s['scanned'] ? (int) $total : '<span class="mb-badge mb-badge--grey">Not scanned</span>'; ?></td>
					<td>
						<?php if ( $s['scanned'] && $total ) : ?>
							<span class="mb-progress<?php echo $done === $total ? ' is-done' : ''; ?>"><span style="width:<?php echo (int) $pct; ?>%"></span></span><?php echo (int) $done . '/' . (int) $total; ?>
							<?php if ( $new ) : ?><br><span class="mb-badge" title="Text added or changed on this page since the last scan, without an Arabic translation yet."><?php echo (int) $new; ?> new</span><?php endif; ?>
						<?php else : ?>
							<span class="mb-muted">—</span>
						<?php endif; ?>
					</td>
					<td class="mb-actions">
						<?php if ( $s['scanned'] && $total ) : ?>
							<a class="button button-small button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-edit&source=' . rawurlencode( $key ) ) ); ?>">Translate</a>
							<?php if ( $zip ) : ?><a class="button button-small" href="<?php echo esc_url( $dl . '&format=xlsx' ); ?>">XLSX</a><?php endif; ?>
							<a class="button button-small" href="<?php echo esc_url( $dl . '&format=csv_single' ); ?>">CSV</a>
						<?php endif; ?>
						<?php if ( $s['url'] && ( 0 === strpos( $key, 'p' ) || 'e404' === $key ) ) : ?>
							<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-seo#' . $key ) ); ?>">SEO</a>
						<?php endif; ?>
						<?php if ( $s['images'] ) : ?>
							<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-images&source=' . rawurlencode( $key ) ) ); ?>">Images</a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<script>
	( function () {
		var urls = <?php echo wp_json_encode( mb_tr_scan_urls() ); ?>;
		var btn = document.getElementById( 'mb-scan' ), bar = document.querySelector( '.mb-scan-bar' ), st = document.getElementById( 'mb-scan-status' );
		function run() {
			btn.disabled = true; bar.hidden = false;
			var i = 0, fail = 0;
			( function next() {
				if ( i >= urls.length ) {
					st.textContent = 'Scan complete. Updating the list…';
					location.href = location.pathname + '?page=mb-translations&mb_msg=' + encodeURIComponent( 'Scan complete: ' + ( urls.length - fail ) + ' page(s) checked' + ( fail ? ', ' + fail + ' could not be opened' : '' ) + '.' );
					return;
				}
				st.textContent = 'Scanning ' + ( i + 1 ) + ' of ' + urls.length + ': ' + decodeURI( urls[ i ].replace( /\?.*$/, '' ) );
				fetch( urls[ i ], { credentials: 'same-origin', cache: 'no-store' } ).then( function ( r ) { if ( ! r.ok && r.status !== 404 ) { fail++; } } ).catch( function () { fail++; } ).then( function () {
					i++; bar.firstElementChild.style.width = ( 100 * i / urls.length ) + '%'; next();
				} );
			} )();
		}
		btn.addEventListener( 'click', run );
		<?php if ( ! $index ) : ?>run();<?php endif; ?>
	} )();
	</script>
	<?php
}

/** Spreadsheet rows for the chosen sources. */
function mb_tr_build_sheets( array $keys, $include_existing, $only_missing, $with_seo, $with_images ) {
	$sources = mb_tr_sources();
	$keys    = $keys ? array_values( array_intersect( $keys, array_keys( $sources ) ) ) : array_keys( $sources );
	$head    = array( 'English (en)', 'Arabic (ar)', 'Note' );
	$sheets  = array();
	foreach ( $keys as $key ) {
		$s    = $sources[ $key ];
		$rows = array( $head );
		foreach ( $s['strings'] as $t ) {
			$ar = mb_tr_get( $t );
			if ( $only_missing && '' !== $ar ) {
				continue;
			}
			$note   = '' === $ar ? ( in_array( $t, $s['new'], true ) ? 'New on this page' : 'Not translated yet' ) : '';
			$rows[] = array( $t, $include_existing ? $ar : '', $note );
		}
		if ( count( $rows ) > 1 ) {
			$sheets[ mb_tr_label( $s ) ] = $rows;
		}
	}
	if ( $with_seo ) {
		$seo  = (array) get_option( 'mb_i18n_seo', array() );
		$rows = array( array( 'SEO page', 'Address', 'Field', 'English (en)', 'Arabic (ar)' ) );
		foreach ( $keys as $key ) {
			$s = $sources[ $key ];
			if ( ! $s['url'] || ( 0 !== strpos( $key, 'p' ) && 'e404' !== $key ) ) {
				continue;
			}
			$path   = mb_tr_path( $s['url'] );
			$cur    = isset( $seo[ $key ] ) ? (array) $seo[ $key ] : array();
			$rows[] = array( mb_tr_label( $s ), $path, 'Meta title', mb_tr_title_en( $s ), $include_existing ? ( isset( $cur['title'] ) ? $cur['title'] : '' ) : '' );
			$rows[] = array( mb_tr_label( $s ), $path, 'Meta description', isset( $s['head']['desc_en'] ) ? $s['head']['desc_en'] : '', $include_existing ? ( isset( $cur['desc'] ) ? $cur['desc'] : '' ) : '' );
		}
		$sheets['SEO'] = $rows;
	}
	if ( $with_images ) {
		$map  = (array) get_option( 'mb_i18n_images', array() );
		$rows = array( array( 'Image (en)', 'Image for Arabic pages (ar)', 'Used on' ) );
		$seen = array();
		foreach ( $keys as $key ) {
			foreach ( $sources[ $key ]['images'] as $img ) {
				if ( isset( $seen[ $img ] ) ) {
					continue;
				}
				$seen[ $img ] = 1;
				$rows[]       = array( $img, isset( $map[ $img ] ) ? (string) wp_get_attachment_url( (int) $map[ $img ] ) : '', mb_tr_label( $sources[ $key ] ) );
			}
		}
		$sheets['Images'] = $rows;
	}
	return $sheets;
}

function mb_tr_path( $url ) {
	$home = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$path = '' !== $home && 0 === strpos( $path, $home ) ? substr( $path, strlen( $home ) ) : $path;
	return '' === $path ? '/' : $path;
}

/** The English browser-tab title of a page (as the theme builds it). */
function mb_tr_title_en( $s ) {
	if ( $s['post_id'] && (int) get_option( 'page_on_front' ) === (int) $s['post_id'] ) {
		return 'Mabani Steel | Framing Your Ambition with Steel';
	}
	return mb_tr_label( $s ) . ' | Mabani Steel';
}

add_action(
	'admin_post_mb_tr_export',
	function () {
		mb_tr_check( 'mb_tr_export' );
		$req    = wp_unslash( $_REQUEST ); // phpcs:ignore
		$keys   = isset( $req['sources'] ) ? array_map( 'sanitize_text_field', (array) $req['sources'] ) : array();
		$format = isset( $req['format'] ) ? sanitize_key( $req['format'] ) : 'xlsx';
		$sheets = mb_tr_build_sheets( $keys, ! empty( $req['include_existing'] ), ! empty( $req['only_missing'] ), ! empty( $req['with_seo'] ), ! empty( $req['with_images'] ) );
		if ( ! $sheets ) {
			mb_tr_back( 'mb-translations', 'Nothing to export: every selected text is already translated.' );
		}
		$sources = mb_tr_sources();
		$name    = 'mabani-translations-' . ( 1 === count( $keys ) && isset( $sources[ $keys[0] ] ) ? sanitize_title( mb_tr_label( $sources[ $keys[0] ] ) ) . '-' : '' ) . gmdate( 'Y-m-d' );
		if ( ! MB_Sheets::can_zip() ) {
			$format = 'csv_single';
		}
		nocache_headers();
		if ( 'csv_single' === $format ) {
			$rows = array( array( 'English (en)', 'Arabic (ar)', 'Note' ) );
			$seen = array();
			foreach ( $sheets as $sheet => $data ) {
				if ( 'SEO' === $sheet || 'Images' === $sheet ) {
					continue;
				}
				foreach ( array_slice( $data, 1 ) as $r ) {
					if ( ! isset( $seen[ $r[0] ] ) ) {
						$seen[ $r[0] ] = 1;
						$rows[]        = $r;
					}
				}
			}
			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename=' . $name . '.csv' );
			echo MB_Sheets::csv_write( $rows ); // phpcs:ignore
			exit;
		}
		$tmp = wp_tempnam( 'mbx' );
		if ( 'zip' === $format ) {
			MB_Sheets::zip_csv_write( $sheets, $tmp );
			header( 'Content-Type: application/zip' );
			header( 'Content-Disposition: attachment; filename=' . $name . '.zip' );
		} else {
			MB_Sheets::xlsx_write( $sheets, $tmp );
			header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
			header( 'Content-Disposition: attachment; filename=' . $name . '.xlsx' );
		}
		header( 'Content-Length: ' . filesize( $tmp ) );
		readfile( $tmp ); // phpcs:ignore
		wp_delete_file( $tmp );
		exit;
	}
);

/* ------------------------------------------------------------------------
 * Import
 * --------------------------------------------------------------------- */

function mb_tr_page_import() {
	$tkey   = 'mb_tr_import_' . get_current_user_id();
	$result = get_transient( $tkey );
	?>
	<div class="wrap mb-tr">
		<h1>Import translations</h1>
		<?php mb_tr_notice(); ?>
		<?php if ( $result ) : ?>
			<?php delete_transient( $tkey ); ?>
			<div class="mb-card">
				<h2>Import result</h2>
				<div class="mb-stats">
					<div class="mb-stat"><strong><?php echo (int) $result['sheets']; ?></strong><span class="mb-muted">Sheets read</span></div>
					<div class="mb-stat"><strong><?php echo (int) $result['rows']; ?></strong><span class="mb-muted">Rows with Arabic</span></div>
					<div class="mb-stat"><strong><?php echo (int) $result['added']; ?></strong><span class="mb-muted">New translations</span></div>
					<div class="mb-stat"><strong><?php echo (int) $result['changed']; ?></strong><span class="mb-muted">Changed translations</span></div>
					<div class="mb-stat"><strong><?php echo (int) $result['seo']; ?></strong><span class="mb-muted">SEO fields</span></div>
					<div class="mb-stat"><strong><?php echo (int) $result['images']; ?></strong><span class="mb-muted">Images</span></div>
				</div>
				<?php if ( ! empty( $result['unknown'] ) ) : ?>
					<p><strong><?php echo (int) count( $result['unknown'] ); ?> row(s) are not on the site at the moment</strong> (the English text may have been edited since the export). They were saved and will be used if that text appears:</p>
					<ul style="list-style:disc;margin-left:20px;max-height:180px;overflow:auto"><?php foreach ( array_slice( $result['unknown'], 0, 50 ) as $u ) : ?><li><?php echo esc_html( $u ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
				<?php if ( ! empty( $result['errors'] ) ) : ?>
					<p style="color:#b32d2e"><?php echo esc_html( implode( ' ', $result['errors'] ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<form class="mb-card" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h2>Upload</h2>
			<?php wp_nonce_field( 'mb_tr_import' ); ?>
			<input type="hidden" name="action" value="mb_tr_import">
			<p>Upload the filled export: an Excel workbook (.xlsx), a ZIP of CSV files, or one or more CSV files. Each row is matched by its English text. Empty Arabic cells are skipped and never delete a translation.</p>
			<p><input type="file" name="files[]" accept=".xlsx,.zip,.csv,text/csv" multiple required></p>
			<p><label><input type="checkbox" name="overwrite" value="1" checked> Replace translations that already exist (untick to only fill texts that have none)</label></p>
			<?php submit_button( 'Import', 'primary', 'submit', false ); ?>
		</form>

		<div class="mb-card">
			<h2>How the file must look</h2>
			<table class="widefat" style="max-width:760px">
				<thead><tr><th>A</th><th>B</th><th>C</th></tr></thead>
				<tbody>
					<tr><td><code>English (en)</code></td><td><code>Arabic (ar)</code></td><td><code>Note</code> (ignored)</td></tr>
					<tr><td>Request a Quote</td><td dir="rtl">اطلب عرض سعر</td><td></td></tr>
					<tr><td>Framing Your | Ambition | &lt;em&gt;With Steel&lt;/em&gt;</td><td dir="rtl">نُشيّد | طموحك | &lt;em&gt;بالفولاذ&lt;/em&gt;</td><td></td></tr>
				</tbody>
			</table>
			<ul style="list-style:disc;margin-left:20px">
				<li><code> | </code> is a line break in a heading. Keep <code>&lt;em&gt;</code> / <code>&lt;strong&gt;</code> around the matching Arabic words.</li>
				<li>Keep placeholders such as <code>%s</code> and <code>%d</code>: they are replaced by an email address or a number.</li>
				<li>The "SEO" sheet fills the SEO screen (matched by Address). The "Images" sheet takes Media Library image addresses in column B.</li>
				<li>Save CSV files as "CSV UTF-8".</li>
			</ul>
		</div>
	</div>
	<?php
}

add_action(
	'admin_post_mb_tr_import',
	function () {
		mb_tr_check( 'mb_tr_import' );
		$files  = isset( $_FILES['files'] ) ? $_FILES['files'] : array(); // phpcs:ignore
		$sheets = array();
		$errors = array();
		if ( ! empty( $files['name'] ) ) {
			foreach ( (array) $files['name'] as $i => $name ) {
				$tmp = $files['tmp_name'][ $i ];
				if ( ! $tmp || ! is_uploaded_file( $tmp ) ) {
					continue;
				}
				$ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
				if ( 'xlsx' === $ext && MB_Sheets::can_zip() ) {
					$sheets += MB_Sheets::xlsx_read( $tmp );
				} elseif ( 'zip' === $ext && MB_Sheets::can_zip() ) {
					$sheets += MB_Sheets::zip_read( $tmp );
				} elseif ( 'csv' === $ext || 'txt' === $ext ) {
					$sheets[ pathinfo( $name, PATHINFO_FILENAME ) ] = MB_Sheets::csv_read( file_get_contents( $tmp ) ); // phpcs:ignore
				} else {
					$errors[] = sprintf( '%s: unsupported file type.', $name );
				}
			}
		}
		if ( ! $sheets ) {
			mb_tr_back( 'mb-tr-import', $errors ? implode( ' ', $errors ) : 'No file received.', true );
		}
		$overwrite = ! empty( $_POST['overwrite'] ); // phpcs:ignore
		$sources   = mb_tr_sources();
		$known     = array();
		$by_path   = array();
		foreach ( $sources as $key => $s ) {
			foreach ( $s['strings'] as $t ) {
				$known[ $t ] = 1;
			}
			if ( $s['url'] && ( 0 === strpos( $key, 'p' ) || 'e404' === $key ) ) {
				$by_path[ trailingslashit( mb_tr_path( $s['url'] ) ) ] = $key;
			}
		}
		$rows    = array();
		$unknown = array();
		$seo_n   = 0;
		$img_n   = 0;
		$seo     = (array) get_option( 'mb_i18n_seo', array() );
		$imgs    = (array) get_option( 'mb_i18n_images', array() );
		foreach ( $sheets as $sheet => $data ) {
			if ( ! $data ) {
				continue;
			}
			$head = array_map( 'strval', (array) $data[0] );
			$h0   = strtolower( trim( preg_replace( '/^\xEF\xBB\xBF/', '', $head[0] ) ) );
			// SEO sheet: SEO page | Address | Field | English | Arabic.
			if ( 0 === strpos( $h0, 'seo' ) || ( isset( $head[2] ) && 'field' === strtolower( trim( $head[2] ) ) ) ) {
				foreach ( array_slice( $data, 1 ) as $r ) {
					$path  = isset( $r[1] ) ? trailingslashit( '/' . trim( preg_replace( '#^/?ar(?=/|$)#', '', trim( (string) $r[1] ) ), '/' ) ) : '';
					$path  = '//' === $path ? '/' : $path;
					$field = isset( $r[2] ) && false !== stripos( $r[2], 'desc' ) ? 'desc' : 'title';
					$val   = isset( $r[4] ) ? trim( sanitize_text_field( $r[4] ) ) : '';
					$key   = isset( $by_path[ $path ] ) ? $by_path[ $path ] : '';
					if ( $key && '' !== $val && ( $overwrite || empty( $seo[ $key ][ $field ] ) ) ) {
						if ( ! isset( $seo[ $key ][ $field ] ) || $seo[ $key ][ $field ] !== $val ) {
							$seo_n++;
						}
						$seo[ $key ][ $field ] = $val;
					}
				}
				continue;
			}
			// Images sheet: original address | address for Arabic pages.
			if ( 0 === strpos( $h0, 'image' ) ) {
				foreach ( array_slice( $data, 1 ) as $r ) {
					$orig = isset( $r[0] ) ? mb_i18n_image_key( trim( $r[0] ) ) : '';
					$new  = isset( $r[1] ) ? trim( $r[1] ) : '';
					$id   = $new ? attachment_url_to_postid( mb_i18n_image_key( $new ) ) : 0;
					if ( $orig && $id && ( $overwrite || empty( $imgs[ $orig ] ) ) ) {
						if ( ! isset( $imgs[ $orig ] ) || (int) $imgs[ $orig ] !== $id ) {
							$img_n++;
						}
						$imgs[ $orig ] = $id;
					}
				}
				continue;
			}
			// Text sheet: the Arabic column is the one headed "(ar)" / "Arabic", otherwise column B.
			$col = 1;
			foreach ( $head as $i => $h ) {
				if ( $i && preg_match( '/\(ar\)|arab|عربي|^ar$/iu', trim( $h ) ) ) {
					$col = $i;
					break;
				}
			}
			$start = preg_match( '/english|\(en\)/i', $h0 ) ? 1 : 0;
			foreach ( array_slice( $data, $start ) as $r ) {
				$en = isset( $r[0] ) ? mb_i18n_key( $r[0] ) : '';
				$ar = isset( $r[ $col ] ) ? trim( (string) $r[ $col ] ) : '';
				if ( '' === $en || '' === $ar ) {
					continue;
				}
				if ( ! $overwrite && '' !== mb_tr_get( $en ) ) {
					continue;
				}
				$rows[ $en ] = $ar;
				if ( ! isset( $known[ $en ] ) ) {
					$unknown[] = $en;
				}
			}
		}
		list( $added, $changed ) = mb_tr_save( $rows );
		update_option( 'mb_i18n_seo', $seo, false );
		update_option( 'mb_i18n_images', $imgs, false );
		if ( $seo_n || $img_n ) {
			mb_tr_purge_caches();
		}
		set_transient(
			'mb_tr_import_' . get_current_user_id(),
			array(
				'sheets'  => count( $sheets ),
				'rows'    => count( $rows ),
				'added'   => $added,
				'changed' => $changed,
				'seo'     => $seo_n,
				'images'  => $img_n,
				'unknown' => array_values( array_unique( $unknown ) ),
				'errors'  => $errors,
			),
			HOUR_IN_SECONDS
		);
		mb_tr_back( 'mb-tr-import', 'Import complete.' );
	}
);

/* ------------------------------------------------------------------------
 * Edit Translations (one page at a time, in the browser)
 * --------------------------------------------------------------------- */

function mb_tr_page_edit() {
	$sources = mb_tr_sources();
	$key     = isset( $_GET['source'] ) ? sanitize_text_field( wp_unslash( $_GET['source'] ) ) : ''; // phpcs:ignore
	?>
	<div class="wrap mb-tr">
		<h1>Edit translations</h1>
		<?php mb_tr_notice(); ?>
		<form method="get" class="mb-card mb-toolbar">
			<input type="hidden" name="page" value="mb-tr-edit">
			<select name="source" onchange="this.form.submit()">
				<option value="">— Choose a page —</option>
				<?php
				foreach ( $sources as $k => $s ) :
					if ( ! $s['strings'] ) {
						continue;
					}
					list( $d, $t ) = mb_tr_progress( $s['strings'] );
					?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $key, $k ); ?>><?php echo esc_html( $s['type'] . ': ' . mb_tr_label( $s ) . '  (' . $d . '/' . $t . ')' ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php submit_button( 'Open', 'secondary', '', false ); ?>
			<span class="mb-muted">or</span>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-edit&source=_all' ) ); ?>">All texts</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=mb-tr-edit&source=_todo' ) ); ?>">Only untranslated</a>
		</form>
		<?php
		$strings = array();
		$title   = '';
		$s       = null;
		if ( '_all' === $key || '_todo' === $key ) {
			foreach ( $sources as $src ) {
				foreach ( $src['strings'] as $t ) {
					$strings[ $t ] = 1;
				}
			}
			$strings = array_keys( $strings );
			if ( '_todo' === $key ) {
				$strings = array_values( array_filter( $strings, function ( $t ) { return '' === mb_tr_get( $t ); } ) );
			}
			$title = '_all' === $key ? 'All texts of the site' : 'Texts without an Arabic translation';
		} elseif ( isset( $sources[ $key ] ) ) {
			$s       = $sources[ $key ];
			$strings = $s['strings'];
			$title   = $s['type'] . ': ' . mb_tr_label( $s );
		}
		if ( $title ) :
			list( $done, $total ) = mb_tr_progress( $strings );
			$base                 = mb_tr_base();
			?>
			<h2 style="margin-top:24px"><?php echo esc_html( $title ); ?></h2>
			<p class="mb-muted"><?php echo (int) $done; ?> of <?php echo (int) $total; ?> translated<?php echo $s && $s['url'] ? ' · ' . mb_tr_view_links( $s ) : ''; // phpcs:ignore ?></p>
			<?php if ( ! $strings ) : ?>
				<div class="mb-card"><p>Nothing to translate here.</p></div>
			<?php else : ?>
				<div class="mb-toolbar">
					<input type="search" id="mb-filter" placeholder="Search English or Arabic…">
					<label><input type="checkbox" id="mb-only-todo"> Show only untranslated</label>
				</div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'mb_tr_save' ); ?>
					<input type="hidden" name="action" value="mb_tr_save">
					<input type="hidden" name="source" value="<?php echo esc_attr( $key ); ?>">
					<table class="widefat striped mb-editor">
						<thead><tr><th style="width:46%">English (en)</th><th>Arabic (ar)</th></tr></thead>
						<tbody>
						<?php
						foreach ( $strings as $text ) :
							$ar  = mb_tr_get( $text );
							$new = $s && in_array( $text, $s['new'], true ) && '' === $ar;
							$h   = md5( $text );
							?>
							<tr class="<?php echo '' === $ar ? 'is-todo' : ''; ?>">
								<td>
									<div class="mb-source"><?php echo esc_html( $text ); ?></div>
									<?php if ( $new ) : ?><span class="mb-badge">New on this page</span><?php endif; ?>
								</td>
								<td>
									<input type="hidden" name="en[<?php echo esc_attr( $h ); ?>]" value="<?php echo esc_attr( $text ); ?>">
									<textarea name="ar[<?php echo esc_attr( $h ); ?>]" dir="rtl" lang="ar" rows="<?php echo (int) min( 8, max( 2, ceil( mb_strlen( $text ) / 60 ) ) ); ?>"><?php echo esc_textarea( $ar ); ?></textarea>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<p class="mb-muted">Leave a box empty to show the English text on the Arabic page. <code> | </code> = line break in a heading.</p>
					<div class="mb-sticky"><?php submit_button( 'Save translations', 'primary', 'submit', false ); ?></div>
				</form>
				<script>
				( function () {
					var q = document.getElementById( 'mb-filter' ), todo = document.getElementById( 'mb-only-todo' );
					function apply() {
						var v = q.value.trim().toLowerCase();
						document.querySelectorAll( '.mb-editor tbody tr' ).forEach( function ( tr ) {
							var ta = tr.querySelector( 'textarea' );
							var txt = ( tr.textContent + ' ' + ta.value ).toLowerCase();
							tr.style.display = ( ! v || txt.indexOf( v ) > -1 ) && ( ! todo.checked || ! ta.value.trim() ) ? '' : 'none';
						} );
					}
					q.addEventListener( 'input', apply ); todo.addEventListener( 'change', apply );
					document.querySelectorAll( '.mb-editor textarea' ).forEach( function ( t ) {
						t.addEventListener( 'input', function () { t.closest( 'tr' ).classList.toggle( 'is-todo', ! t.value.trim() ); } );
					} );
				} )();
				</script>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
}

add_action(
	'admin_post_mb_tr_save',
	function () {
		mb_tr_check( 'mb_tr_save' );
		$en   = isset( $_POST['en'] ) ? (array) wp_unslash( $_POST['en'] ) : array(); // phpcs:ignore
		$ar   = isset( $_POST['ar'] ) ? (array) wp_unslash( $_POST['ar'] ) : array(); // phpcs:ignore
		$rows = array();
		foreach ( $en as $h => $text ) {
			$rows[ mb_i18n_key( $text ) ] = isset( $ar[ $h ] ) ? (string) $ar[ $h ] : '';
		}
		list( $added, $changed ) = mb_tr_save( $rows, true );
		$src = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : ''; // phpcs:ignore
		mb_tr_back( 'mb-tr-edit', sprintf( 'Saved: %d new, %d changed.', $added, $changed ), false, array( 'source' => rawurlencode( $src ) ) );
	}
);

/* ------------------------------------------------------------------------
 * SEO
 * --------------------------------------------------------------------- */

function mb_tr_page_seo() {
	$seo = (array) get_option( 'mb_i18n_seo', array() );
	?>
	<div class="wrap mb-tr">
		<h1>SEO meta (Arabic)</h1>
		<?php mb_tr_notice(); ?>
		<p class="mb-muted" style="max-width:900px">The browser-tab title and the description Google shows, for each Arabic page. Leave a field empty to use the automatic translation (shown in grey). Recommended length: title up to 60 characters, description up to 160.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mb_tr_seo' ); ?>
			<input type="hidden" name="action" value="mb_tr_seo">
			<table class="widefat striped mb-seo">
				<thead><tr><th style="width:22%">Page</th><th style="width:32%">English</th><th>Arabic meta title and description</th></tr></thead>
				<tbody>
				<?php
				foreach ( mb_tr_sources() as $key => $s ) :
					if ( ! $s['url'] || ! $s['scanned'] || ( 0 !== strpos( $key, 'p' ) && 'e404' !== $key ) ) {
						continue;
					}
					$cur = isset( $seo[ $key ] ) ? (array) $seo[ $key ] : array();
					?>
					<tr id="<?php echo esc_attr( $key ); ?>">
						<td><strong><?php echo esc_html( mb_tr_label( $s ) ); ?></strong><br><span class="mb-type"><?php echo esc_html( $s['type'] ); ?></span><br><span class="mb-muted"><?php echo mb_tr_view_links( $s ); // phpcs:ignore ?></span></td>
						<td class="mb-muted"><strong><?php echo esc_html( mb_tr_title_en( $s ) ); ?></strong><br><?php echo esc_html( isset( $s['head']['desc_en'] ) ? $s['head']['desc_en'] : '' ); ?></td>
						<td>
							<input type="text" dir="rtl" name="seo[<?php echo esc_attr( $key ); ?>][title]" value="<?php echo esc_attr( isset( $cur['title'] ) ? $cur['title'] : '' ); ?>" placeholder="<?php echo esc_attr( isset( $s['head']['title_ar'] ) ? $s['head']['title_ar'] : '' ); ?>" class="mb-count" data-max="60">
							<span class="mb-counter mb-muted"></span>
							<textarea dir="rtl" rows="3" name="seo[<?php echo esc_attr( $key ); ?>][desc]" placeholder="<?php echo esc_attr( isset( $s['head']['desc_ar'] ) ? $s['head']['desc_ar'] : '' ); ?>" class="mb-count" data-max="160"><?php echo esc_textarea( isset( $cur['desc'] ) ? $cur['desc'] : '' ); ?></textarea>
							<span class="mb-counter mb-muted"></span>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<div class="mb-sticky"><?php submit_button( 'Save SEO', 'primary', 'submit', false ); ?></div>
		</form>
	</div>
	<script>
	document.querySelectorAll( '.mb-count' ).forEach( function ( el ) {
		var n = el.nextElementSibling, m = +el.dataset.max;
		var upd = function () { var l = ( el.value || el.placeholder ).length; n.textContent = l + ' / ' + m + ( el.value ? '' : ' (automatic)' ); n.style.color = l > m ? '#b32d2e' : ''; };
		el.addEventListener( 'input', upd ); upd();
	} );
	</script>
	<?php
}

add_action(
	'admin_post_mb_tr_seo',
	function () {
		mb_tr_check( 'mb_tr_seo' );
		$in  = isset( $_POST['seo'] ) ? (array) wp_unslash( $_POST['seo'] ) : array(); // phpcs:ignore
		$out = array();
		foreach ( $in as $key => $f ) {
			$t = isset( $f['title'] ) ? trim( sanitize_text_field( $f['title'] ) ) : '';
			$d = isset( $f['desc'] ) ? trim( sanitize_textarea_field( $f['desc'] ) ) : '';
			if ( '' !== $t || '' !== $d ) {
				$out[ sanitize_key( $key ) ] = array( 'title' => $t, 'desc' => $d );
			}
		}
		update_option( 'mb_i18n_seo', $out, false );
		mb_tr_purge_caches();
		mb_tr_back( 'mb-tr-seo', 'SEO saved.' );
	}
);

/* ------------------------------------------------------------------------
 * Images
 * --------------------------------------------------------------------- */

function mb_tr_page_images() {
	wp_enqueue_media();
	$sources = mb_tr_sources();
	$key     = isset( $_GET['source'] ) ? sanitize_text_field( wp_unslash( $_GET['source'] ) ) : ''; // phpcs:ignore
	$map     = (array) get_option( 'mb_i18n_images', array() );
	?>
	<div class="wrap mb-tr">
		<h1>Images</h1>
		<?php mb_tr_notice(); ?>
		<p class="mb-muted" style="max-width:900px">Choose a different image for the Arabic pages, for example a photo with Arabic signage or a graphic that contains English text. The image is swapped wherever it appears on Arabic pages. Leave it as it is to use the same image as the English site.</p>
		<form method="get" class="mb-card mb-toolbar">
			<input type="hidden" name="page" value="mb-tr-images">
			<select name="source" onchange="this.form.submit()">
				<option value="">— Choose a page —</option>
				<?php foreach ( $sources as $k => $s ) : ?>
					<?php if ( $s['images'] ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $key, $k ); ?>><?php echo esc_html( $s['type'] . ': ' . mb_tr_label( $s ) . ' (' . count( $s['images'] ) . ')' ); ?></option>
					<?php endif; ?>
				<?php endforeach; ?>
			</select>
			<?php submit_button( 'Open', 'secondary', '', false ); ?>
			<span class="mb-muted"><?php echo (int) count( array_filter( $map ) ); ?> image(s) replaced on Arabic pages.</span>
		</form>
		<?php if ( isset( $sources[ $key ] ) && $sources[ $key ]['images'] ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="mb-images">
				<?php wp_nonce_field( 'mb_tr_images' ); ?>
				<input type="hidden" name="action" value="mb_tr_images">
				<input type="hidden" name="source" value="<?php echo esc_attr( $key ); ?>">
				<table class="widefat striped">
					<thead><tr><th style="width:140px">English pages</th><th>File</th><th style="width:140px">Arabic pages</th><th style="width:240px"></th></tr></thead>
					<tbody>
					<?php
					foreach ( $sources[ $key ]['images'] as $img ) :
						$id  = isset( $map[ $img ] ) ? (int) $map[ $img ] : 0;
						$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
						?>
						<tr>
							<td><img class="mb-thumb" src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"></td>
							<td><code style="word-break:break-all;font-size:11px"><?php echo esc_html( wp_basename( $img ) ); ?></code></td>
							<td><img class="mb-thumb mb-new" src="<?php echo esc_url( $url ); ?>" alt="" <?php echo $url ? '' : 'hidden'; ?>><span class="mb-muted mb-same" <?php echo $url ? 'hidden' : ''; ?>>Same as English</span></td>
							<td>
								<input type="hidden" name="img[<?php echo esc_attr( md5( $img ) ); ?>]" value="<?php echo $id ? (int) $id : ''; ?>" class="mb-img-id">
								<input type="hidden" name="orig[<?php echo esc_attr( md5( $img ) ); ?>]" value="<?php echo esc_attr( $img ); ?>">
								<button type="button" class="button mb-pick">Choose image</button>
								<button type="button" class="button-link mb-clear" style="margin-left:8px">Use English image</button>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<div class="mb-sticky"><?php submit_button( 'Save images', 'primary', 'submit', false ); ?></div>
			</form>
			<script>
			jQuery( function ( $ ) {
				$( '.mb-images' ).on( 'click', '.mb-pick', function () {
					var row = $( this ).closest( 'tr' );
					var frame = wp.media( { title: 'Image for the Arabic pages', library: { type: 'image' }, multiple: false } );
					frame.on( 'select', function () {
						var a = frame.state().get( 'selection' ).first().toJSON();
						row.find( '.mb-img-id' ).val( a.id );
						row.find( '.mb-new' ).attr( 'src', a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url ).prop( 'hidden', false );
						row.find( '.mb-same' ).prop( 'hidden', true );
					} );
					frame.open();
				} ).on( 'click', '.mb-clear', function () {
					var row = $( this ).closest( 'tr' );
					row.find( '.mb-img-id' ).val( '' ); row.find( '.mb-new' ).prop( 'hidden', true ); row.find( '.mb-same' ).prop( 'hidden', false );
				} );
			} );
			</script>
		<?php endif; ?>
	</div>
	<?php
}

add_action(
	'admin_post_mb_tr_images',
	function () {
		mb_tr_check( 'mb_tr_images' );
		$ids  = isset( $_POST['img'] ) ? (array) wp_unslash( $_POST['img'] ) : array(); // phpcs:ignore
		$orig = isset( $_POST['orig'] ) ? (array) wp_unslash( $_POST['orig'] ) : array(); // phpcs:ignore
		$map  = (array) get_option( 'mb_i18n_images', array() );
		foreach ( $orig as $h => $url ) {
			$url = esc_url_raw( $url );
			$id  = isset( $ids[ $h ] ) ? absint( $ids[ $h ] ) : 0;
			if ( $id ) {
				$map[ $url ] = $id;
			} else {
				unset( $map[ $url ] );
			}
		}
		update_option( 'mb_i18n_images', $map, false );
		mb_tr_purge_caches();
		$src = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : ''; // phpcs:ignore
		mb_tr_back( 'mb-tr-images', 'Images saved.', false, array( 'source' => rawurlencode( $src ) ) );
	}
);

/* ------------------------------------------------------------------------
 * Languages & Settings
 * --------------------------------------------------------------------- */

function mb_tr_page_settings() {
	$set     = mb_i18n_settings();
	$own     = mb_tr_own();
	$missing = (array) get_option( 'mb_i18n_missing', array() );
	?>
	<div class="wrap mb-tr">
		<h1>Languages &amp; Settings</h1>
		<?php mb_tr_notice(); ?>
		<div class="mb-card">
			<h2>Languages</h2>
			<table class="widefat striped">
				<thead><tr><th>Code</th><th>Name</th><th>Native name</th><th>Direction</th><th>Address</th><th>Status</th></tr></thead>
				<tbody>
					<tr><td><code>en</code></td><td>English</td><td>English</td><td>Left to right</td><td><code><?php echo esc_html( home_url( '/' ) ); ?></code></td><td class="mb-muted">Source language</td></tr>
					<tr><td><code>ar</code></td><td>Arabic</td><td dir="rtl">العربية</td><td>Right to left</td><td><code><?php echo esc_html( mb_localize_url( home_url( '/' ), 'ar' ) ); ?></code></td><td><?php echo $set['enabled'] ? '<span class="mb-badge" style="background:#e6f4ea;color:#1e6b35">Live</span>' : '<span class="mb-badge mb-badge--grey">Off</span>'; ?></td></tr>
				</tbody>
			</table>
		</div>
		<form class="mb-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h2>Settings</h2>
			<?php wp_nonce_field( 'mb_tr_settings' ); ?>
			<input type="hidden" name="action" value="mb_tr_settings">
			<table class="form-table" role="presentation">
				<tr><th>Arabic website</th><td><label><input type="checkbox" name="enabled" value="1" <?php checked( $set['enabled'] ); ?>> Arabic pages are live at /ar/</label><p class="description">Untick to hide the Arabic site while it is being reviewed: /ar/ addresses then open the English page and the switcher is hidden.</p></td></tr>
				<tr><th>Language switcher</th><td><label><input type="checkbox" name="switcher" value="1" <?php checked( $set['switcher'] ); ?>> Show the switcher in the header</label></td></tr>
				<tr><th>Switcher labels</th><td>
					<label>English <input type="text" name="label_en" value="<?php echo esc_attr( $set['label_en'] ); ?>" style="width:110px"></label>
					&nbsp; <label>Arabic <input type="text" name="label_ar" value="<?php echo esc_attr( $set['label_ar'] ); ?>" dir="rtl" style="width:110px"></label>
					<p class="description">For example EN / AR, or English / العربية.</p></td></tr>
				<tr><th>Custom CSS for Arabic pages</th><td><textarea name="css" rows="8" class="large-text code" dir="ltr" placeholder=".mb-lang-ar .my-box { text-align: right; }"><?php echo esc_textarea( $set['css'] ); ?></textarea><p class="description">Loaded on Arabic pages only, after the theme's right-to-left styles.</p></td></tr>
			</table>
			<?php submit_button( 'Save settings' ); ?>
		</form>
		<div class="mb-card">
			<h2>Language switcher</h2>
			<p>The switcher is built into the theme header (desktop and mobile menu). To place another one in page content or a widget, use the shortcode <code class="mb-big">[mabani_language_switcher]</code>.</p>
		</div>
		<div class="mb-card">
			<h2>Maintenance</h2>
			<p><?php echo (int) count( $own ); ?> translation(s) added or changed on these screens or by import. <?php echo (int) count( $missing ); ?> English text(s) recorded on Arabic pages without a translation.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline" onsubmit="return confirm('Remove every translation added or changed here or by import, and use the theme\'s built-in Arabic again?');">
				<?php wp_nonce_field( 'mb_tr_reset' ); ?>
				<input type="hidden" name="action" value="mb_tr_reset">
				<?php submit_button( 'Remove my translation changes', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;margin-left:8px" onsubmit="return confirm('Forget the page list and scan every page again?');">
				<?php wp_nonce_field( 'mb_tr_rescan' ); ?>
				<input type="hidden" name="action" value="mb_tr_rescan">
				<?php submit_button( 'Clear page list and rescan', 'secondary', 'submit', false ); ?>
			</form>
		</div>
	</div>
	<?php
}

add_action(
	'admin_post_mb_tr_settings',
	function () {
		mb_tr_check( 'mb_tr_settings' );
		$p = wp_unslash( $_POST ); // phpcs:ignore
		update_option(
			'mb_i18n_settings',
			array(
				'enabled'  => empty( $p['enabled'] ) ? 0 : 1,
				'switcher' => empty( $p['switcher'] ) ? 0 : 1,
				'label_en' => sanitize_text_field( isset( $p['label_en'] ) ? $p['label_en'] : 'EN' ),
				'label_ar' => sanitize_text_field( isset( $p['label_ar'] ) ? $p['label_ar'] : 'عربي' ),
				'css'      => isset( $p['css'] ) ? wp_strip_all_tags( $p['css'] ) : '',
			)
		);
		mb_tr_purge_caches();
		mb_tr_back( 'mb-tr-settings', 'Settings saved.' );
	}
);

add_action(
	'admin_post_mb_tr_reset',
	function () {
		mb_tr_check( 'mb_tr_reset' );
		delete_option( 'mb_i18n_ar' );
		mb_tr_purge_caches();
		mb_tr_back( 'mb-tr-settings', 'Your translation changes were removed; the built-in Arabic is used again.' );
	}
);

add_action(
	'admin_post_mb_tr_rescan',
	function () {
		mb_tr_check( 'mb_tr_rescan' );
		delete_option( 'mb_i18n_index' );
		delete_option( 'mb_i18n_missing' );
		wp_safe_redirect( admin_url( 'admin.php?page=mb-translations' ) ); // The list starts a scan when it is empty.
		exit;
	}
);

/* "Translate (Arabic)" link on the Pages, Projects and Vacancies lists. */
function mb_tr_row_action( $actions, $post ) {
	if ( current_user_can( MB_TR_CAP ) && 'publish' === $post->post_status && in_array( $post->post_type, array( 'page', 'mb_project', 'mb_vacancy' ), true ) ) {
		$actions['mb_tr'] = sprintf( '<a href="%s">Translate (Arabic)</a>', esc_url( admin_url( 'admin.php?page=mb-tr-edit&source=p' . $post->ID ) ) );
	}
	return $actions;
}
add_filter( 'page_row_actions', 'mb_tr_row_action', 10, 2 );
add_filter( 'post_row_actions', 'mb_tr_row_action', 10, 2 );

/** Clear common page caches so the new text shows at once. */
function mb_tr_purge_caches() {
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	do_action( 'litespeed_purge_all' );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
