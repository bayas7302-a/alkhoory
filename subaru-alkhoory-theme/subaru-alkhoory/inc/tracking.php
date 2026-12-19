<?php
/**
 * Google Tag Manager (Subaru Settings → Tracking → Google Tag Manager ID).
 *
 * Empty ID = no output (keep it empty on the demo so test visits do not reach Subaru's reports).
 * GA4, Google Ads, Facebook and Clarity run inside the container: do not add their code separately.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valid container ID from the settings, or ''.
 *
 * @return string
 */
function subaru_gtm_id() {
	$id = strtoupper( trim( (string) subaru_setting( 'gtm_id', '' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * Should Tag Manager load for this request? Not for editors (logged-in users who can edit posts)
 * and not inside the Elementor editor / preview, so staff visits are not counted.
 *
 * @return bool
 */
function subaru_gtm_enabled() {
	if ( '' === subaru_gtm_id() || is_admin() || is_customize_preview() ) {
		return false;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return false;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return false;
	}
	return true;
}

/**
 * Consent first (GDPR-style): Google Consent Mode v2 defaults are set to "denied" before anything else,
 * and Tag Manager itself is only loaded after the visitor clicks Accept in the cookie bar. Consent Mode
 * alone does not stop the Facebook pixel or Microsoft Clarity, so nothing from the container may load
 * before Accept. The choice is stored in the browser (localStorage "saConsent": granted | denied).
 * window.saConsent.grant() / .deny() are called by the cookie bar (assets/js/theme.js).
 * No <noscript> iframe: it would load tags without consent.
 */
function subaru_gtm_head() {
	if ( ! subaru_gtm_enabled() ) {
		return;
	}
	$id = wp_json_encode( subaru_gtm_id() );
	?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', {
	ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
	analytics_storage: 'denied', functionality_storage: 'denied', personalization_storage: 'denied',
	security_storage: 'granted'
});
(function (w, d) {
	var KEY = 'saConsent', loaded = false;
	function store(v) { try { w.localStorage.setItem(KEY, v); } catch (e) {} }
	function load() {
		if (loaded) { return; }
		loaded = true;
		gtag('consent', 'update', { ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted', analytics_storage: 'granted', functionality_storage: 'granted', personalization_storage: 'granted' });
		w.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
		var f = d.getElementsByTagName('script')[0], j = d.createElement('script');
		j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + <?php echo $id; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-encoded, validated ID. ?>;
		f.parentNode.insertBefore(j, f);
	}
	w.saConsent = {
		grant: function () { store('granted'); load(); },
		deny: function () {
			store('denied');
			gtag('consent', 'update', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', functionality_storage: 'denied', personalization_storage: 'denied' });
			if (loaded) { w.location.reload(); } // Tags already running: reload so they stop.
		}
	};
	var saved = null;
	try { saved = w.localStorage.getItem(KEY); } catch (e) {}
	if (saved === 'granted') { load(); }
})(window, document);
</script>
	<?php
}
add_action( 'wp_head', 'subaru_gtm_head', 0 );

/**
 * One-time update (v1.5.5): the saved cookie-bar text said "By continuing to browse, you agree…",
 * which is wrong now that cookies wait for Accept. Replace that old default once; a custom text is kept.
 */
function subaru_update_cookie_text() {
	if ( get_option( 'subaru_cookie_text_v155' ) ) {
		return;
	}
	$opts = (array) get_option( SUBARU_OPTION, array() );
	$old  = 'We use cookies to improve your experience on our website. By continuing to browse, you agree to our use of cookies.';
	if ( ! isset( $opts['cookie_text'] ) || '' === trim( (string) $opts['cookie_text'] ) || $old === trim( (string) $opts['cookie_text'] ) ) {
		$opts['cookie_text'] = subaru_setting_defaults()['cookie_text'];
		$had                 = remove_filter( 'sanitize_option_' . SUBARU_OPTION, 'subaru_settings_sanitize' );
		update_option( SUBARU_OPTION, $opts );
		if ( $had ) {
			add_filter( 'sanitize_option_' . SUBARU_OPTION, 'subaru_settings_sanitize' );
		}
	}
	update_option( 'subaru_cookie_text_v155', 1, false );
}
add_action( 'init', 'subaru_update_cookie_text' );
