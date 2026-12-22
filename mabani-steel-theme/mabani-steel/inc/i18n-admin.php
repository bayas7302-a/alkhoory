<?php
/**
 * Settings → Mabani Translations: edit the Arabic site with a spreadsheet.
 *
 * Export: one CSV (opens in Excel / Google Sheets) — column A "English (en)",
 * column B "Arabic (ar)". It lists every text of the site: the built-in
 * translations, changes imported before, and new English text found on
 * Arabic pages since (new projects, vacancies, edited pages).
 * Import: upload the edited CSV. Rows are matched by their English text;
 * empty Arabic cells are skipped and never delete a translation.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Mabani Translations', 'Mabani Translations', 'manage_options', 'mabani-translations', 'mb_i18n_admin_page' );
	}
);

/** All rows: English => Arabic ('' when not translated yet). */
function mb_i18n_rows() {
	$base    = file_exists( MB_DIR . '/inc/lang/ar.php' ) ? include MB_DIR . '/inc/lang/ar.php' : array();
	$own     = get_option( 'mb_i18n_ar', array() );
	$missing = get_option( 'mb_i18n_missing', array() );
	$rows    = array();
	foreach ( (array) $base as $en => $ar ) {
		$rows[ mb_i18n_key( $en ) ] = (string) $ar;
	}
	foreach ( (array) $own as $en => $ar ) {
		$rows[ mb_i18n_key( $en ) ] = (string) $ar;
	}
	foreach ( array_keys( (array) $missing ) as $en ) {
		if ( ! isset( $rows[ $en ] ) || '' === $rows[ $en ] ) {
			$rows[ $en ] = '';
		}
	}
	return $rows;
}

function mb_i18n_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$rows    = mb_i18n_rows();
	$todo    = count( array_filter( $rows, function ( $v ) { return '' === $v; } ) );
	$done    = count( $rows ) - $todo;
	$own     = (array) get_option( 'mb_i18n_ar', array() );
	$msg     = isset( $_GET['mb_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['mb_msg'] ) ) : ''; // phpcs:ignore
	$ar_home = mb_localize_url( home_url( '/' ), 'ar' );
	?>
	<div class="wrap">
		<h1>Mabani Translations</h1>
		<?php if ( $msg ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $msg ); ?></p></div>
		<?php endif; ?>
		<p>The Arabic site is at <a href="<?php echo esc_url( $ar_home ); ?>" target="_blank"><?php echo esc_html( $ar_home ); ?></a>. Each English text has one Arabic translation, used wherever that text appears.</p>
		<table class="widefat striped" style="max-width:640px;margin:16px 0 24px">
			<tbody>
				<tr><td>Texts with an Arabic translation</td><td><strong><?php echo (int) $done; ?></strong></td></tr>
				<tr><td>Texts still in English on Arabic pages</td><td><strong><?php echo (int) $todo; ?></strong></td></tr>
				<tr><td>Translations changed by import</td><td><strong><?php echo (int) count( $own ); ?></strong></td></tr>
			</tbody>
		</table>

		<h2>1. Export</h2>
		<p>Download a CSV with English in column A and Arabic in column B. It opens in Excel or Google Sheets.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mb_i18n_export">
			<?php wp_nonce_field( 'mb_i18n_export' ); ?>
			<label><input type="checkbox" name="only_todo" value="1"> Only texts not translated yet</label><br><br>
			<?php submit_button( 'Download CSV', 'primary', 'submit', false ); ?>
		</form>

		<h2 style="margin-top:32px">2. Translate</h2>
		<p>Fill or change column B. Keep tags such as <code>&lt;em&gt;</code> around the matching words, keep <code>%s</code> placeholders, and write <code> | </code> where a heading should break onto a new line. Leave a cell empty to keep the current text. Save as CSV (UTF-8).</p>

		<h2 style="margin-top:32px">3. Import</h2>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mb_i18n_import">
			<?php wp_nonce_field( 'mb_i18n_import' ); ?>
			<input type="file" name="csv" accept=".csv,text/csv" required>
			<?php submit_button( 'Import CSV', 'primary', 'submit', false ); ?>
		</form>

		<h2 style="margin-top:32px">Reset</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Remove all imported changes and use the theme\'s built-in Arabic translations again?');">
			<input type="hidden" name="action" value="mb_i18n_reset">
			<?php wp_nonce_field( 'mb_i18n_reset' ); ?>
			<?php submit_button( 'Remove imported changes', 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_mb_i18n_export',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mb_i18n_export' ) ) {
			wp_die( 'Not allowed.' );
		}
		$rows = mb_i18n_rows();
		if ( ! empty( $_POST['only_todo'] ) ) {
			$rows = array_filter( $rows, function ( $v ) { return '' === $v; } );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=mabani-translations-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM so Excel shows Arabic correctly.
		fputcsv( $out, array( 'English (en)', 'Arabic (ar)' ) );
		foreach ( $rows as $en => $ar ) {
			fputcsv( $out, array( $en, $ar ) );
		}
		fclose( $out );
		exit;
	}
);

add_action(
	'admin_post_mb_i18n_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mb_i18n_import' ) ) {
			wp_die( 'Not allowed.' );
		}
		$back = admin_url( 'options-general.php?page=mabani-translations' );
		if ( empty( $_FILES['csv']['tmp_name'] ) || ! is_uploaded_file( $_FILES['csv']['tmp_name'] ) ) { // phpcs:ignore
			wp_safe_redirect( add_query_arg( 'mb_msg', rawurlencode( 'No file received.' ), $back ) );
			exit;
		}
		$fh      = fopen( $_FILES['csv']['tmp_name'], 'r' ); // phpcs:ignore
		$head    = fgetcsv( $fh );
		$col     = 1;
		if ( is_array( $head ) ) {
			$head[0] = preg_replace( '/^\xEF\xBB\xBF/', '', (string) $head[0] );
			foreach ( $head as $i => $h ) {
				if ( $i && preg_match( '/arab|\(ar\)|^ar$/i', (string) $h ) ) {
					$col = $i;
				}
			}
			// No header row: treat the first row as data.
			if ( ! preg_match( '/english|\(en\)/i', (string) $head[0] ) ) {
				rewind( $fh );
			}
		}
		$base    = file_exists( MB_DIR . '/inc/lang/ar.php' ) ? include MB_DIR . '/inc/lang/ar.php' : array();
		$basek   = array();
		foreach ( (array) $base as $en => $ar ) {
			$basek[ mb_i18n_key( $en ) ] = (string) $ar;
		}
		$own     = (array) get_option( 'mb_i18n_ar', array() );
		$missing = (array) get_option( 'mb_i18n_missing', array() );
		$changed = 0;
		while ( false !== ( $r = fgetcsv( $fh ) ) ) {
			$en = isset( $r[0] ) ? mb_i18n_key( preg_replace( '/^\xEF\xBB\xBF/', '', (string) $r[0] ) ) : '';
			$ar = isset( $r[ $col ] ) ? trim( (string) $r[ $col ] ) : '';
			if ( '' === $en || '' === $ar ) {
				continue;
			}
			$ar = wp_kses( $ar, array( 'em' => array(), 'strong' => array(), 'b' => array(), 'i' => array(), 'u' => array() ) );
			unset( $missing[ $en ] );
			if ( isset( $basek[ $en ] ) && $basek[ $en ] === $ar ) {
				unset( $own[ $en ] ); // Same as built in: nothing to store.
				continue;
			}
			if ( ! isset( $own[ $en ] ) || $own[ $en ] !== $ar ) {
				$own[ $en ] = $ar;
				$changed++;
			}
		}
		fclose( $fh );
		update_option( 'mb_i18n_ar', $own, false );
		update_option( 'mb_i18n_missing', $missing, false );
		mb_i18n_purge_caches();
		wp_safe_redirect( add_query_arg( 'mb_msg', rawurlencode( sprintf( 'Import complete: %d translation(s) added or changed.', $changed ) ), $back ) );
		exit;
	}
);

add_action(
	'admin_post_mb_i18n_reset',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mb_i18n_reset' ) ) {
			wp_die( 'Not allowed.' );
		}
		delete_option( 'mb_i18n_ar' );
		mb_i18n_purge_caches();
		wp_safe_redirect( add_query_arg( 'mb_msg', rawurlencode( 'Imported changes removed.' ), admin_url( 'options-general.php?page=mabani-translations' ) ) );
		exit;
	}
);

/** Clear common page caches so the new text shows at once. */
function mb_i18n_purge_caches() {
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
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
