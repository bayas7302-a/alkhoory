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
<div class="mmenu" id="lp-mmenu" hidden data-mmenu>
	<div class="mmenu__backdrop" data-mmenu-close></div>
	<div class="mmenu__box" role="dialog" aria-modal="true" aria-label="Menu" tabindex="-1">
		<div class="mmenu__top" data-mm-in>
			<a class="mmenu__home" href="#top" data-mm-link aria-label="Back to top"><?php echo soharon_lp_icon( 'logo-s-mark', array( 'class' => 'mmenu__smark' ) ); // phpcs:ignore ?></a>
			<button type="button" class="mmenu__close" data-mmenu-close aria-label="Close menu"><?php echo soharon_lp_icon( 'popup-close' ); // phpcs:ignore ?></button>
		</div>
		<ul class="mmenu__links">
			<?php foreach ( $soharon_lp_mm_items as $soharon_lp_key => $soharon_lp_it ) : ?>
			<li data-mm-in>
				<a class="mmenu__link" href="<?php echo esc_attr( $soharon_lp_it[1] ); ?>" data-mm-link data-link="<?php echo esc_attr( $soharon_lp_key ); ?>">
					<span class="mmenu__ico"><?php echo soharon_lp_icon( 'menu-' . $soharon_lp_key, array( 'current' => true ) ); // phpcs:ignore ?></span>
					<span><?php echo esc_html( $soharon_lp_it[0] ); ?></span>
					<span class="mmenu__arrow" aria-hidden="true"><?php echo soharon_lp_arrow_svg(); // phpcs:ignore ?></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
		<div class="mmenu__contact" data-mm-in>
			<a class="mmenu__ci" href="tel:+971551514803"><?php echo soharon_lp_icon( 'footer-phone' ); // phpcs:ignore ?><span>+971 55 151 4803</span></a>
			<a class="mmenu__ci" href="mailto:info@soharon.com"><?php echo soharon_lp_icon( 'footer-mail' ); // phpcs:ignore ?><span>info@soharon.com</span></a>
		</div>
		<div class="mmenu__cta" data-mm-in>
			<?php echo soharon_lp_knob_button( 'Claim offer', array( 'size' => 'sm', 'href' => '#get-quote', 'class' => 'mmenu__claim', 'attrs' => array( 'data-open-form' => '', 'data-mm-link' => '' ) ) ); // phpcs:ignore ?>
			<a class="mmenu__wa" href="https://wa.me/971551514803" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo soharon_lp_icon( 'whatsapp-logo', array( 'current' => true ) ); // phpcs:ignore ?></a>
		</div>
	</div>
</div>
