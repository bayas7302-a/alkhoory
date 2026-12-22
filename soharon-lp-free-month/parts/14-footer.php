<?php
/**
 * 14 · Footer (Figma 98:120) – closing CTA, contact, accreditation, socials, outlined wordmark.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_socials = array(
	'facebook'  => array( 'Facebook', 'https://www.facebook.com/soharoninfotech' ),
	'instagram' => array( 'Instagram', 'https://www.instagram.com/soharoninfotech/' ),
	'linkedin'  => array( 'LinkedIn', 'https://www.linkedin.com/company/soharoninfotech/' ),
	'behance'   => array( 'Behance', 'https://www.behance.net/soharoninfotech' ),
);
?>
<footer class="lp-sec lp-sec--dark s-footer" id="contact" data-nav="contact" data-footer>
	<div class="s-footer__bg" aria-hidden="true">
		<span class="s-footer__grid"></span>
		<span class="s-footer__ribbon"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-footer__ribbon-img' ) ); // phpcs:ignore ?></span>
		<span class="s-footer__veil"></span>
		<span class="s-footer__glow"></span>
		<span class="s-footer__mark" data-footer-mark>
			<svg class="s-footer__word" viewBox="0 0 1256 200" preserveAspectRatio="xMidYMax meet" focusable="false"><text x="628" y="186" text-anchor="middle" textLength="1250" lengthAdjust="spacingAndGlyphs">SOHARON</text></svg>
			<svg class="s-footer__word s-footer__word--light" viewBox="0 0 1256 200" preserveAspectRatio="xMidYMax meet" focusable="false"><text x="628" y="186" text-anchor="middle" textLength="1250" lengthAdjust="spacingAndGlyphs">SOHARON</text></svg>
		</span>
	</div>

	<div class="s-footer__in">
		<div class="s-footer__cta">
			<div class="s-footer__copy">
				<p class="lp-eyebrow lp-eyebrow--sparkle s-footer__label" data-reveal><?php echo soharon_lp_icon( 'ui-label-star' ); // phpcs:ignore ?><span>Limited spots every month</span></p>
				<?php $soharon_lp_cta = soharon_lp_v( 'cta' ); ?>
				<h2 class="s-footer__title" data-mask>
					<?php
					echo soharon_lp_mask_lines( // phpcs:ignore
						array(
							esc_html( $soharon_lp_cta[0] ) . soharon_lp_accent( esc_html( $soharon_lp_cta[1] ), 0 ),
							esc_html( $soharon_lp_cta[2] ),
						)
					);
					?>
				</h2>
				<p class="s-footer__lead" data-reveal data-delay="0.2">Your first month of management is free. Only 5 businesses accepted each month.</p>
			</div>
			<div class="s-footer__actions" data-reveal data-delay="0.3">
				<?php echo soharon_lp_knob_button( 'Claim my free month', array( 'href' => '#get-quote', 'class' => 'lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'id' => 'lp-claim-footer', 'data-track' => 'claim', 'data-track-loc' => 'footer' ) ) ); // phpcs:ignore ?>
				<a class="s-footer__wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'footer' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener"><?php echo soharon_lp_icon( 'whatsapp-logo', array( 'current' => true ) ); // phpcs:ignore ?><span>Chat on WhatsApp</span></a>
			</div>
		</div>

		<span class="s-footer__divider" aria-hidden="true"></span>

		<div class="s-footer__info" data-reveal-stagger="0.08">
			<div class="s-footer__brand">
				<a class="s-footer__logo" href="#top" aria-label="Soharon – back to top"><?php echo soharon_lp_icon( 'logo-soharon' ); // phpcs:ignore ?></a>
				<p class="s-footer__about">A digital marketing agency in Dubai running Google Ads, Meta and AI ads for UAE businesses.</p>
			</div>
			<div class="s-footer__contact">
				<p class="s-footer__h">Contact</p>
				<ul class="s-footer__list">
					<li><a class="s-footer__ci lp-track-call"<?php echo soharon_lp_trk( 'call', 'footer' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>"><span class="s-footer__chip"><?php echo soharon_lp_icon( 'footer-phone' ); // phpcs:ignore ?></span><span><?php echo esc_html( soharon_lp_phone_display() ); ?></span></a></li>
					<li><a class="s-footer__ci lp-track-email"<?php echo soharon_lp_trk( 'email', 'footer' ); // phpcs:ignore ?> href="mailto:info@soharon.com"><span class="s-footer__chip"><?php echo soharon_lp_icon( 'footer-mail' ); // phpcs:ignore ?></span><span>info@soharon.com</span></a></li>
					<li><span class="s-footer__ci"><span class="s-footer__chip"><?php echo soharon_lp_icon( 'footer-pin' ); // phpcs:ignore ?></span><span><?php echo esc_html( SOHARON_LP_ADDRESS ); ?></span></span></li>
				</ul>
			</div>
			<div class="s-footer__acc">
				<p class="s-footer__h">Our accreditation</p>
				<p class="s-footer__about s-footer__about--acc">We are one of the leading digital and IT service companies, featured on numerous listing platforms and recognized for our excellent work.</p>
				<ul class="s-footer__logos" aria-label="Listed on">
					<li><?php echo soharon_lp_img( 'logo-clutch', 69, 21, array( 'alt' => 'Clutch' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-designrush', 86, 21, array( 'alt' => 'DesignRush' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-goodfirms', 106, 18, array( 'alt' => 'GoodFirms' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-sortlist', 80, 22, array( 'alt' => 'Sortlist' ) ); // phpcs:ignore ?></li>
				</ul>
			</div>
		</div>

		<div class="s-footer__bar">
			<p class="s-footer__copy-r">2019 - <?php echo esc_html( gmdate( 'Y' ) ); ?> © SOHARON INFOTECH | ALL RIGHTS RESERVED</p>
			<ul class="s-footer__social" aria-label="Soharon on social media">
				<?php foreach ( $soharon_lp_socials as $soharon_lp_key => $soharon_lp_s ) : ?>
				<li><a href="<?php echo esc_url( $soharon_lp_s[1] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $soharon_lp_s[0] ); ?>"><?php echo soharon_lp_icon( 'footer-' . $soharon_lp_key, array( 'current' => true ) ); // phpcs:ignore ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>
