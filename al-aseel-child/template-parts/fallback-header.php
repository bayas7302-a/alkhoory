<?php
/**
 * Coded header (design version). Shown only when no Elementor header part is active.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

$aa_icon = static function ( $name ) {
	$icons = array(
		'mail'     => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="m22 6-10 7L2 6"/>',
		'whatsapp' => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 21l1.9-5.2A8.4 8.4 0 0 1 3.5 11.5 8.5 8.5 0 0 1 12 3a8.4 8.4 0 0 1 9 8.5z"/>',
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'pin'      => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
	);
	return '<svg class="aa-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
};
?>
<div class="aa-fallback-header">
	<div class="aa-utility">
		<div class="aa-wrap aa-utility__inner">
			<ul class="aa-utility__group">
				<li><a href="mailto:<?php echo esc_attr( aa_contact( 'email' ) ); ?>"><?php echo $aa_icon( 'mail' ); // phpcs:ignore ?><?php echo esc_html( aa_contact( 'email' ) ); ?></a></li>
				<li><a href="https://wa.me/<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>"><?php echo $aa_icon( 'whatsapp' ); // phpcs:ignore ?><?php echo esc_html( aa_contact( 'mobile' ) ); ?></a></li>
				<li><a href="tel:<?php echo esc_attr( aa_contact( 'landline_raw' ) ); ?>"><?php echo $aa_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( aa_contact( 'landline' ) ); ?></a></li>
			</ul>
			<p class="aa-utility__address"><?php echo $aa_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( aa_contact( 'address' ) . '  ·  ' . aa_contact( 'po_box' ) ); ?></p>
		</div>
	</div>
	<div class="aa-header-main">
		<div class="aa-wrap aa-header-main__inner">
			<a class="aa-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img src="<?php echo esc_url( aa_asset( 'img/logo.png' ) ); ?>" alt="<?php echo esc_attr( aa_contact( 'company' ) ); ?>" width="105" height="60">
			</a>
			<?php echo aa_nav_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="aa-header-actions">
				<a class="aa-header-phone" href="tel:<?php echo esc_attr( aa_contact( 'mobile_raw' ) ); ?>">
					<span class="aa-phone-label"><?php esc_html_e( 'Call / WhatsApp', 'al-aseel' ); ?></span>
					<span class="aa-phone-number"><?php echo esc_html( aa_contact( 'mobile' ) ); ?></span>
				</a>
				<a class="aa-btn aa-btn--primary aa-btn--shine aa-header-cta" href="<?php echo esc_url( aa_contact( 'inspection_url' ) ); ?>"><?php esc_html_e( 'Free Inspection', 'al-aseel' ); ?></a>
				<a class="aa-header-call" href="tel:<?php echo esc_attr( aa_contact( 'mobile_raw' ) ); ?>" aria-label="<?php esc_attr_e( 'Call us', 'al-aseel' ); ?>"><?php echo $aa_icon( 'phone' ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
</div>
