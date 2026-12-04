<?php
/**
 * Orange call-to-action band.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

$aa_title = isset( $args['title'] ) ? $args['title'] : __( 'Book your free inspection', 'al-aseel' );
?>
<section class="aa-cta-band">
	<div class="aa-wrap aa-cta-band__inner aa-reveal">
		<div>
			<h2 class="aa-cta-band__title"><?php echo esc_html( $aa_title ); ?></h2>
			<p class="aa-cta-band__text">
				<?php
				/* translators: %s: phone number. */
				printf( esc_html__( 'Call or WhatsApp %s — we usually reply the same day.', 'al-aseel' ), esc_html( aa_contact( 'mobile' ) ) );
				?>
			</p>
		</div>
		<div class="aa-cta-band__buttons">
			<a class="aa-btn aa-btn--navy" href="https://wa.me/<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp us', 'al-aseel' ); ?> <span aria-hidden="true">→</span></a>
			<a class="aa-btn aa-btn--ghost" href="tel:<?php echo esc_attr( aa_contact( 'mobile_raw' ) ); ?>"><?php esc_html_e( 'Call now', 'al-aseel' ); ?></a>
		</div>
	</div>
</section>
