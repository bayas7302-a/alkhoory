<?php
/** Footer markup. */
defined( 'ABSPATH' ) || exit;
$d    = lobo_data();
$logo = lobo_logo_url();
$dir  = function ( $q ) {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $q );
};
$mark = str_repeat( '<span>Lobo Tailors</span><span>Since 1978</span>', 6 );
?>
<footer class="lb-ft">
	<div class="lb-ft__wrap lb-ft__top">
		<div>
			<p class="lb-ft__eyebrow">Let&rsquo;s tailor something together</p>
			<p class="lb-ft__big">Dressing people <em>since</em> 1978.</p>
		</div>
		<div class="lb-ft__actions">
			<a class="lb-ft__btn" href="<?php echo esc_attr( lobo_tel( $d['showroom']['tel'] ) ); ?>"><small>Call the showroom</small><b><?php echo esc_html( $d['showroom']['tel'] ); ?></b></a>
			<a class="lb-ft__btn lb-ft__btn--solid" href="<?php echo esc_url( home_url( '/contact-us/#enquiry' ) ); ?>"><small>Uniforms &amp; bespoke</small><b>Request a quote &rarr;</b></a>
		</div>
	</div>
	<div class="lb-ft__stitch" aria-hidden="true"></div>
	<div class="lb-ft__wrap lb-ft__cols">
		<div>
			<a class="lb-ft__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="772" height="920" loading="lazy"></a>
			<p class="lb-ft__about">Exclusively-designed uniforms and bespoke suits for the United Arab Emirates&rsquo; leading brands.</p>
			<div class="lb-ft__soc">
				<a href="<?php echo esc_url( $d['instagram'] ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo lobo_icon( 'ig' ); ?></a>
				<a href="<?php echo esc_url( $d['facebook'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo lobo_icon( 'fb' ); ?></a>
			</div>
		</div>
		<div>
			<p class="lb-ft__h">Explore</p>
			<nav class="lb-ft__nav" aria-label="Footer">
				<?php
				if ( has_nav_menu( 'lobo_footer' ) ) {
					wp_nav_menu( array( 'theme_location' => 'lobo_footer', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1 ) );
				} else {
					foreach ( lobo_all_links() as $l ) {
						printf( '<a href="%s">%s</a>', esc_url( $l[1] ), esc_html( $l[0] ) );
					}
				}
				?>
			</nav>
		</div>
		<div>
			<p class="lb-ft__h">Visit Us</p>
			<?php foreach ( array( 'showroom' => 'store', 'factory' => 'factory' ) as $key => $icon ) : $l = $d[ $key ]; ?>
				<div class="lb-ft__loc"><?php echo lobo_icon( $icon ); ?><div><strong><?php echo esc_html( $l['name'] ); ?></strong><?php echo esc_html( $l['address'] ); ?><br><a class="lb-ft__dir" href="<?php echo esc_url( $dir( $l['map'] ) ); ?>" target="_blank" rel="noopener">Get directions</a></div></div>
			<?php endforeach; ?>
		</div>
		<div>
			<p class="lb-ft__h">Get in Touch</p>
			<div class="lb-ft__line"><?php echo lobo_icon( 'phone' ); ?><div><a href="<?php echo esc_attr( lobo_tel( $d['showroom']['tel'] ) ); ?>"><?php echo esc_html( $d['showroom']['tel'] ); ?></a> <small>(Showroom)</small><br><a href="<?php echo esc_attr( lobo_tel( $d['factory']['tel'] ) ); ?>"><?php echo esc_html( $d['factory']['tel'] ); ?></a> <small>(Factory)</small></div></div>
			<div class="lb-ft__line"><?php echo lobo_icon( 'mail' ); ?><div><a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a><br><a href="mailto:<?php echo esc_attr( $d['email2'] ); ?>"><?php echo esc_html( $d['email2'] ); ?></a></div></div>
		</div>
	</div>
	<div class="lb-ft__mark" aria-hidden="true"><div><?php echo $mark; // phpcs:ignore -- static markup ?></div></div>
	<div class="lb-ft__bar"><div class="lb-ft__wrap"><span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. All rights reserved.</span><span>Bespoke Suits &middot; Corporate Uniforms &middot; Dubai</span></div></div>
</footer>
<button class="lb-top" type="button" aria-label="Back to top"><?php echo lobo_icon( 'up' ); ?></button>
