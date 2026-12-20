<?php
/**
 * Phone menu (≤767px): opened from the menu button in the top bar. A floating card that
 * "blooms" out of the button, with the section links and contact details – no scrolling.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_mm_items = array(
	'package'      => array( 'Package', '#package' ),
	'get-quote'    => array( 'Get Quote', '#get-quote' ),
	'case-studies' => array( 'Case Studies', '#case-studies' ),
	'faq'          => array( 'FAQ', '#faq' ),
);
?>
<button type="button" class="mfab" aria-label="Open menu" aria-controls="lp-mmenu" aria-expanded="false" tabindex="-1" data-mmenu-open data-mfab><?php echo soharon_lp_icon( 'ui-menu', array( 'current' => true ) ); // phpcs:ignore ?></button>
<div class="mmenu" id="lp-mmenu" hidden data-mmenu>
	<div class="mmenu__backdrop" data-mmenu-close></div>
	<div class="mmenu__box" role="dialog" aria-modal="true" aria-label="Menu" tabindex="-1">
		<div class="mmenu__top" data-mm-in>
			<span class="mmenu__label">Menu</span>
			<button type="button" class="mmenu__close" data-mmenu-close aria-label="Close menu"><?php echo soharon_lp_icon( 'popup-close' ); // phpcs:ignore ?></button>
		</div>
		<ul class="mmenu__links">
			<?php foreach ( $soharon_lp_mm_items as $soharon_lp_key => $soharon_lp_it ) : ?>
			<li data-mm-in>
				<a class="mmenu__link" href="<?php echo esc_attr( $soharon_lp_it[1] ); ?>" data-mm-link data-link="<?php echo esc_attr( $soharon_lp_key ); ?>">
					<?php echo esc_html( $soharon_lp_it[0] ); ?>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
		<div class="mmenu__contact" data-mm-in>
			<a class="mmenu__ci lp-track-call"<?php echo soharon_lp_trk( 'call', 'menu' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>"><?php echo esc_html( soharon_lp_phone_display() ); ?></a>
			<a class="mmenu__ci lp-track-email"<?php echo soharon_lp_trk( 'email', 'menu' ); // phpcs:ignore ?> href="mailto:info@soharon.com">info@soharon.com</a>
		</div>
		<div class="mmenu__cta" data-mm-in>
			<?php echo soharon_lp_knob_button( 'Claim offer', array( 'size' => 'sm', 'href' => '#get-quote', 'class' => 'mmenu__claim lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'data-mm-link' => '', 'id' => 'lp-claim-menu', 'data-track' => 'claim', 'data-track-loc' => 'menu' ) ) ); // phpcs:ignore ?>
			<a class="mmenu__wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'menu' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo soharon_lp_icon( 'whatsapp-logo', array( 'current' => true ) ); // phpcs:ignore ?></a>
		</div>
	</div>
</div>
