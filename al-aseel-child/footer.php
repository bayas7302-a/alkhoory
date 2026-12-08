<?php
/**
 * Site footer: prints the global Elementor footer (Appearance → Header & Footer).
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;
do_action( 'aa_before_footer' );
?>
<footer id="aa-site-footer" class="aa-site-footer" role="contentinfo">
	<?php AA_Site_Parts::render( 'footer' ); ?>
</footer>

<button type="button" class="aa-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'al-aseel' ); ?>">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
