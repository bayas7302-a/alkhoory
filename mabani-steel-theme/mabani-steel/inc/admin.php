<?php
/**
 * Settings → Mabani Site.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;

function mb_settings_fields() {
	return array(
		'email_quote'      => array( 'Quote form recipients', 'sales@mabanisteel.com', 'Comma-separated. TODO: confirm with Mabani.' ),
		'email_enquiry'    => array( 'Enquiry form recipients', 'sales@mabanisteel.com', 'Comma-separated.' ),
		'email_careers'    => array( 'Job application recipients', '', 'Recruitment email. Falls back to the site admin email until Mabani confirms.' ),
		'upload_mb'        => array( 'Max total upload size (MB)', '20', 'Also limited by the server (upload_max_filesize / post_max_size).' ),
		'recaptcha_site'   => array( 'reCAPTCHA v3 site key', '', 'Leave empty to disable (honeypot + timing check still apply).' ),
		'recaptcha_secret' => array( 'reCAPTCHA v3 secret key', '', '' ),
		'privacy_url'      => array( 'Privacy information URL', '', 'Defaults to the WordPress Privacy Policy page when published.' ),
		'linkedin'         => array( 'LinkedIn URL', '', '' ),
		'youtube'          => array( 'YouTube URL', '', '' ),
		'instagram'        => array( 'Instagram URL', '', '' ),
		'hero_video'       => array( 'Home hero video URL (MP4, optional)', '', 'Leave empty to use the newest "Mabani-Corporate…" MP4 from the Media Library. Plays muted and looping; the still image shows while it loads and where video cannot play.' ),
	);
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Mabani Site', 'Mabani Site', 'manage_options', 'mabani-site', 'mb_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'mabani_settings',
			'mb_projects_clickable',
			array(
				'type'              => 'boolean',
				'sanitize_callback' => function ( $v ) { return $v ? 1 : 0; },
			)
		);
		register_setting(
			'mabani_settings',
			'mabani_settings',
			array(
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( mb_settings_fields() as $k => $f ) {
						$v         = isset( $in[ $k ] ) ? trim( (string) $in[ $k ] ) : '';
						$out[ $k ] = ( false !== strpos( $k, 'url' ) || in_array( $k, array( 'linkedin', 'youtube', 'instagram', 'hero_video' ), true ) ) ? esc_url_raw( $v ) : sanitize_text_field( $v );
					}
					return $out;
				},
			)
		);
	}
);

add_action( 'update_option_mb_projects_clickable', function () { update_option( 'mb_flush_rewrite', 1 ); } );
add_action( 'add_option_mb_projects_clickable', function () { update_option( 'mb_flush_rewrite', 1 ); } );
add_action(
	'init',
	function () {
		if ( get_option( 'mb_flush_rewrite' ) ) {
			delete_option( 'mb_flush_rewrite' );
			flush_rewrite_rules( false );
		}
	},
	99
);

function mb_settings_page() {
	$opts = get_option( 'mabani_settings', array() );
	?>
	<div class="wrap">
		<h1>Mabani Site</h1>
		<?php if ( isset( $_GET['mb_installed'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success"><p>Pages, projects and certificates are in place.</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'mabani_settings' ); ?>
			<table class="form-table">
				<tr>
					<th>Project detail pages</th>
					<td>
						<input type="hidden" name="mb_projects_clickable" value="0">
						<label><input type="checkbox" name="mb_projects_clickable" value="1" <?php checked( mb_projects_clickable() ); ?>> Make projects clickable</label>
						<p class="description">On: each project card links to its own page (photos, scope, location). Off: cards are not clickable and project URLs go to the Projects page.</p>
					</td>
				</tr>
				<?php foreach ( mb_settings_fields() as $k => $f ) : ?>
					<tr>
						<th><label for="mb-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="mb-<?php echo esc_attr( $k ); ?>" name="mabani_settings[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( isset( $opts[ $k ] ) ? $opts[ $k ] : '' ); ?>" placeholder="<?php echo esc_attr( $f[1] ); ?>">
							<?php if ( $f[2] ) : ?><p class="description"><?php echo esc_html( $f[2] ); ?></p><?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2>Site content installer</h2>
		<p>Creates any missing pages (with the correct templates and URL structure), sets the front page, and seeds the showcased projects and certificates. Existing content is never overwritten.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mb_install">
			<?php wp_nonce_field( 'mb_install' ); ?>
			<?php submit_button( 'Run installer', 'secondary' ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_mb_install',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mb_install' ) ) {
			wp_die( 'Not allowed.' );
		}
		mb_install();
		wp_safe_redirect( admin_url( 'options-general.php?page=mabani-site&mb_installed=1' ) );
		exit;
	}
);

/* Editor notice for theme-rendered pages. */
add_action(
	'edit_form_after_title',
	function ( $post ) {
		$tpl = get_page_template_slug( $post );
		if ( 'page' === $post->post_type && $tpl && 0 === strpos( $tpl, 'page-templates/' ) ) {
			echo '<div class="notice notice-info inline"><p><strong>This page is rendered by the Mabani Steel theme template.</strong> Its approved copy lives in the theme (page-templates/). Editor content here is not displayed.</p></div>';
		}
	}
);
