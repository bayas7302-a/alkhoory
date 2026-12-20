<?php
/**
 * Bottom dock (tablet Figma 119:129 / mobile 119:168). Hidden on desktop (≥1200px),
 * where the hero top nav is used instead.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_dock_items = array(
	'package'      => array( 'Package', '#package', 'package' ),
	'get-quote'    => array( 'Get Quote', '#get-quote', 'get-quote' ),
	'case-studies' => array( 'Case Studies', '#case-studies', 'case-studies' ),
	'faq'          => array( 'FAQ', '#faq', 'faq' ),
);
?>
<nav class="dock" aria-label="Quick links" data-dock>
	<a class="dock__home" href="#top" aria-label="Back to top"><?php echo soharon_lp_icon( 'logo-s-mark', array( 'class' => 'dock__smark' ) ); // phpcs:ignore ?></a>
	<span class="dock__gap" aria-hidden="true"></span>
	<ul class="dock__items">
		<?php foreach ( $soharon_lp_dock_items as $soharon_lp_key => $soharon_lp_it ) : ?>
		<li>
			<a class="dock__item" href="<?php echo esc_attr( $soharon_lp_it[1] ); ?>" data-dock-item="<?php echo esc_attr( $soharon_lp_key ); ?>" data-dock-sec="<?php echo esc_attr( $soharon_lp_it[2] ); ?>">
				<?php echo soharon_lp_icon( 'menu-' . $soharon_lp_key, array( 'current' => true, 'class' => 'dock__ico' ) ); // phpcs:ignore ?>
				<span class="dock__label"><?php echo esc_html( $soharon_lp_it[0] ); ?></span>
				<span class="dock__dot" aria-hidden="true"></span>
			</a>
		</li>
		<?php endforeach; ?>
	</ul>
	<span class="dock__pill" aria-hidden="true" data-dock-pill></span>
	<span class="dock__sep" aria-hidden="true"></span>
	<a class="dock__call lp-track-call"<?php echo soharon_lp_trk( 'call', 'dock' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>" aria-label="Call <?php echo esc_attr( soharon_lp_phone_display() ); ?>"><?php echo soharon_lp_icon( 'footer-phone', array( 'current' => true ) ); // phpcs:ignore ?></a>
	<a class="dock__wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'dock' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo soharon_lp_icon( 'whatsapp-logo', array( 'current' => true ) ); // phpcs:ignore ?></a>
	<?php echo soharon_lp_knob_button( 'Claim offer', array( 'size' => 'sm', 'href' => '#get-quote', 'class' => 'dock__claim lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'id' => 'lp-claim-dock', 'data-track' => 'claim', 'data-track-loc' => 'dock' ) ) ); // phpcs:ignore ?>
	<a class="dock__gift lp-track-claim"<?php echo soharon_lp_trk( 'claim', 'dock-gift' ); // phpcs:ignore ?> href="#get-quote" data-open-form aria-label="Claim offer – get my free month"><?php echo soharon_lp_icon( 'ui-gift' ); // phpcs:ignore ?></a>
</nav>
