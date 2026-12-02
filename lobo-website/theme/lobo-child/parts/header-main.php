<?php
/** Header markup (bar, mega menu, mobile overlay). */
defined( 'ABSPATH' ) || exit;
$d    = lobo_data();
$logo = lobo_logo_url();
?>
<a class="lb-skip" href="#content"><?php esc_html_e( 'Skip to content', 'lobo-child' ); ?></a>

<header class="lb-hd" id="top">
	<div class="lb-hd__top">
		<div class="lb-hd__in">
			<a class="lb-hd__loc" href="<?php echo esc_url( home_url( '/showroom/' ) ); ?>"><?php echo lobo_icon( 'pin' ); ?><span><span class="lb-hide-s">Visit our showroom: </span><?php echo esc_html( $d['showroom']['short'] ); ?></span></a>
			<p class="lb-hd__note" aria-hidden="true"><span>Bespoke suits &amp; corporate uniforms</span><i></i><span>Dressing people since 1978</span></p>
			<div class="lb-hd__util">
				<a class="lb-hide-m" href="<?php echo esc_attr( lobo_tel( $d['showroom']['tel'] ) ); ?>"><?php echo lobo_icon( 'phone' ); ?><?php echo esc_html( $d['showroom']['tel'] ); ?></a>
				<a class="lb-hide-m" href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo lobo_icon( 'mail' ); ?><?php echo esc_html( $d['email'] ); ?></a>
				<a href="<?php echo esc_url( $d['instagram'] ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo lobo_icon( 'ig' ); ?></a>
				<a href="<?php echo esc_url( $d['facebook'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo lobo_icon( 'fb' ); ?></a>
			</div>
		</div>
	</div>

	<div class="lb-hd__bar">
		<div class="lb-hd__in lb-hd__grid">
			<button class="lb-hd__burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="lb-ov"><span class="lb-hd__lines"><i></i><i></i><i></i></span><em>Menu</em></button>
			<nav class="lb-hd__nav lb-hd__nav--l" aria-label="Main"><?php lobo_menu( 'lobo_left', lobo_default_menu( 'left' ) ); ?></nav>
			<a class="lb-hd__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="772" height="920"></a>
			<div class="lb-hd__r">
				<nav class="lb-hd__nav lb-hd__nav--r" aria-label="Main (continued)"><?php lobo_menu( 'lobo_right', lobo_default_menu( 'right' ) ); ?></nav>
				<a class="lb-hd__book" href="<?php echo esc_url( home_url( '/contact-us/#enquiry' ) ); ?>"><span>Book a Fitting</span></a>
			</div>
			<a class="lb-hd__call" href="<?php echo esc_attr( lobo_tel( $d['showroom']['tel'] ) ); ?>" aria-label="Call the showroom"><?php echo lobo_icon( 'phone' ); ?></a>
		</div>

		<div class="lb-mega" id="lb-mega" aria-hidden="true">
			<div class="lb-hd__in lb-mega__in">
				<div class="lb-mega__media">
					<?php foreach ( $d['services'] as $k => $s ) : ?>
						<img src="<?php echo esc_url( $s['image'] ); ?>" alt="" loading="lazy" class="<?php echo 0 === $k ? 'is-on' : ''; ?>">
					<?php endforeach; ?>
					<span class="lb-mega__count"><b>01</b> / <?php echo sprintf( '%02d', count( $d['services'] ) ); ?></span>
				</div>
				<div class="lb-mega__intro">
					<p class="lb-mega__eyebrow">Our Services</p>
					<p class="lb-mega__title">Uniforms &amp; Bespoke Tailoring</p>
					<p class="lb-mega__text">Exclusively-designed uniforms for twelve industries, and hand-cut bespoke suits &mdash; made in Dubai since 1978.</p>
					<a class="lb-mega__all" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">View all services <?php echo lobo_icon( 'arrow' ); ?></a>
				</div>
				<ul class="lb-mega__list">
					<?php foreach ( $d['services'] as $k => $s ) : ?>
						<li><a href="<?php echo esc_url( home_url( '/services/#' . $s['anchor'] ) ); ?>" data-i="<?php echo (int) $k; ?>"><span><?php echo sprintf( '%02d', $k + 1 ); ?></span><?php echo esc_html( $s['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</header>

<div class="lb-ov" id="lb-ov" aria-hidden="true">
	<div class="lb-ov__in">
		<nav class="lb-ov__nav" aria-label="Menu">
			<?php foreach ( lobo_all_links() as $k => $l ) : ?>
				<a href="<?php echo esc_url( $l[1] ); ?>"><span><?php echo sprintf( '%02d', $k + 1 ); ?></span><?php echo esc_html( $l[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="lb-ov__side">
			<p class="lb-ov__label">Visit us</p>
			<p><strong><?php echo esc_html( $d['showroom']['name'] ); ?></strong><br><?php echo esc_html( $d['showroom']['address'] ); ?><br><a href="<?php echo esc_attr( lobo_tel( $d['showroom']['tel'] ) ); ?>"><?php echo esc_html( $d['showroom']['tel'] ); ?></a></p>
			<p><strong><?php echo esc_html( $d['factory']['name'] ); ?></strong><br><?php echo esc_html( $d['factory']['address'] ); ?><br><a href="<?php echo esc_attr( lobo_tel( $d['factory']['tel'] ) ); ?>"><?php echo esc_html( $d['factory']['tel'] ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a></p>
			<a class="lb-ov__book" href="<?php echo esc_url( home_url( '/contact-us/#enquiry' ) ); ?>">Book a Fitting</a>
		</div>
	</div>
</div>
