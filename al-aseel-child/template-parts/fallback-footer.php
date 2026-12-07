<?php
/**
 * Coded footer (design version). Shown only when no Elementor footer part is active.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

$aa_columns = array(
	array(
		'title' => __( 'Quick links', 'al-aseel' ),
		'class' => 'aa-hide-mobile',
		'links' => array(
			__( 'Home', 'al-aseel' )       => '/',
			__( 'About Us', 'al-aseel' )   => '/about-us/',
			__( 'Products', 'al-aseel' )   => '/products/',
			__( 'Gallery', 'al-aseel' )    => '/gallery/',
			__( 'Blog', 'al-aseel' )       => '/blog/',
			__( 'Contact Us', 'al-aseel' ) => '/contact-us/',
		),
	),
	array(
		'title' => __( 'Our services', 'al-aseel' ),
		'class' => 'aa-inline-mobile',
		'links' => array(
			__( 'Pigeon Net for Balcony', 'al-aseel' )         => '/pigeon-net-for-balcony-in-dubai-uae/',
			__( 'Bird Spikes Installation', 'al-aseel' )       => '/bird-spikes-installation/',
			__( 'Bird Wire System', 'al-aseel' )               => '/bird-wire-system/',
			__( 'General Pest Control', 'al-aseel' )           => '/pest-control/',
			__( 'Anti Termite', 'al-aseel' )                   => '/anti-termite-control-dubai/',
			__( 'Sanitization & Disinfectant', 'al-aseel' )    => '/sanitization-and-disinfectant/',
		),
	),
	array(
		'title' => __( 'Best services', 'al-aseel' ),
		'class' => 'aa-hide-mobile',
		'links' => array(
			__( 'Birds', 'al-aseel' )       => '/birds/',
			__( 'Rodents', 'al-aseel' )     => '/pest-control/#rodents',
			__( 'Bed Bugs', 'al-aseel' )    => '/pest-control/#bed-bugs',
			__( 'Mosquitoes', 'al-aseel' )  => '/pest-control/#mosquitoes',
			__( 'Cockroaches', 'al-aseel' ) => '/cockroach-control/',
			__( 'Termites', 'al-aseel' )    => '/anti-termite-control-dubai/',
		),
	),
);
?>
<div class="aa-fallback-footer">
	<div class="aa-wrap">
		<div class="aa-footer-cols">
			<div class="aa-footer-brand">
				<img src="<?php echo esc_url( aa_asset( 'img/logo.png' ) ); ?>" alt="<?php echo esc_attr( aa_contact( 'company' ) ); ?>" width="123" height="70" loading="lazy">
				<p><?php echo esc_html( aa_contact( 'tagline' ) ); ?></p>
			</div>
			<?php foreach ( $aa_columns as $aa_col ) : ?>
				<div class="aa-footer-col <?php echo esc_attr( $aa_col['class'] ); ?>">
					<h2 class="aa-footer-title"><?php echo esc_html( $aa_col['title'] ); ?></h2>
					<ul>
						<?php foreach ( $aa_col['links'] as $aa_label => $aa_url ) : ?>
							<li><a href="<?php echo esc_url( home_url( $aa_url ) ); ?>"><?php echo esc_html( $aa_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<div class="aa-footer-col aa-inline-mobile">
				<h2 class="aa-footer-title"><?php esc_html_e( 'Contact', 'al-aseel' ); ?></h2>
				<ul>
					<li><a href="tel:<?php echo esc_attr( aa_contact( 'mobile_raw' ) ); ?>"><?php echo esc_html( aa_contact( 'mobile' ) ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( aa_contact( 'landline_raw' ) ); ?>"><?php echo esc_html( aa_contact( 'landline' ) ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( aa_contact( 'email' ) ); ?>"><?php echo esc_html( aa_contact( 'email' ) ); ?></a></li>
					<li><?php echo esc_html( aa_contact( 'address' ) ); ?></li>
					<li><?php echo esc_html( aa_contact( 'po_box' ) ); ?></li>
				</ul>
			</div>
		</div>
		<div class="aa-footer-bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . aa_contact( 'company' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'al-aseel' ); ?></p>
			<p><?php esc_html_e( 'Website by Soharon Infotech', 'al-aseel' ); ?></p>
		</div>
	</div>
</div>
<div class="aa-mobile-bar">
	<a class="aa-mobile-bar__btn aa-mobile-bar__btn--call" href="tel:<?php echo esc_attr( aa_contact( 'mobile_raw' ) ); ?>"><?php esc_html_e( 'Call now', 'al-aseel' ); ?></a>
	<a class="aa-mobile-bar__btn aa-mobile-bar__btn--wa" href="https://wa.me/<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>"><?php esc_html_e( 'WhatsApp', 'al-aseel' ); ?></a>
</div>
