<?php
/**
 * Desktop only (≥1200px): floating call + WhatsApp buttons, bottom right.
 * Phones and tablets use the bottom dock instead.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="fcontact" aria-label="Contact us">
	<a class="fcontact__btn fcontact__call lp-track-call"<?php echo soharon_lp_trk( 'call', 'float' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>" aria-label="Call <?php echo esc_attr( soharon_lp_phone_display() ); ?>">
		<?php echo soharon_lp_icon( 'footer-phone', array( 'current' => true ) ); // phpcs:ignore ?>
		<span class="fcontact__tip"><?php echo esc_html( soharon_lp_phone_display() ); ?></span>
	</a>
	<a class="fcontact__btn fcontact__wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'float' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
		<?php echo soharon_lp_icon( 'whatsapp-logo', array( 'current' => true ) ); // phpcs:ignore ?>
		<span class="fcontact__tip">Chat on WhatsApp</span>
	</a>
</div>
