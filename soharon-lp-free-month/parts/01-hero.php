<?php
/**
 * 01 · Hero (Figma 21:134) – nav, headline, offer, trust strip, lead form.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_choices = soharon_lp_lead_choices();
$soharon_lp_groups  = array(
	'licence' => array( 'Do you have a UAE trade licence?' ),
	'budget'  => array( 'Monthly ad budget' ),
	'start'   => array( 'When do you want to start?' ),
);
?>
<header class="lp-sec lp-sec--dark s-hero">
	<div class="s-hero__bg" aria-hidden="true">
		<div class="s-hero__ribbon"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'class' => 's-hero__ribbon-img' ) ); // phpcs:ignore ?></div>
		<div class="s-hero__veil"></div>
	</div>

	<div class="s-hero__navwrap">
		<nav class="hnav" aria-label="Main" data-hnav>
			<a class="hnav__logo" href="#top" aria-label="Soharon – back to top"><?php echo soharon_lp_icon( 'logo-soharon', array( 'class' => 'hnav__full' ) ); // phpcs:ignore ?><?php echo soharon_lp_icon( 'logo-s-mark', array( 'class' => 'hnav__mark' ) ); // phpcs:ignore ?></a>
			<ul class="hnav__links">
				<li><a href="#package" data-link="package">Package</a></li>
				<li><a href="#get-quote" data-link="get-quote">Get Quote</a></li>
				<li><a href="#case-studies" data-link="case-studies">Case Studies</a></li>
				<li><a href="#faq" data-link="faq">FAQ</a></li>
				<li class="hnav__ind" aria-hidden="true"></li>
			</ul>
			<div class="hnav__actions">
				<a class="hnav__phone lp-track-call"<?php echo soharon_lp_trk( 'call', 'nav' ); // phpcs:ignore ?> href="<?php echo esc_attr( soharon_lp_tel() ); ?>"><?php echo esc_html( soharon_lp_phone_display() ); ?></a>
				<?php echo soharon_lp_knob_button( 'Claim offer', array( 'size' => 'sm', 'href' => '#get-quote', 'class' => 'hnav__claim lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'id' => 'lp-claim-nav', 'data-track' => 'claim', 'data-track-loc' => 'nav' ) ) ); // phpcs:ignore ?>
				<button type="button" class="hnav__menu" aria-label="Open menu" aria-controls="lp-mmenu" aria-expanded="false" data-mmenu-open><?php echo soharon_lp_icon( 'ui-menu', array( 'current' => true ) ); // phpcs:ignore ?></button>
			</div>
		</nav>
	</div>

	<div class="s-hero__body">
		<div class="s-hero__copy">
			<?php $soharon_lp_h1 = soharon_lp_v( 'h1' ); ?>
			<div class="s-hero__head"<?php echo $soharon_lp_h1[3] ? ' style="--k:' . esc_attr( $soharon_lp_h1[3] ) . '"' : ''; ?>>
				<p class="s-hero__label" data-hero-in><?php echo soharon_lp_icon( 'sparkle' ); // phpcs:ignore ?><span><?php echo esc_html( soharon_lp_v( 'eyebrow' ) ); ?></span></p>
				<h1 class="s-hero__title<?php echo $soharon_lp_h1[3] ? ' s-hero__title--fit' : ''; ?>" data-hero-mask>
					<?php
					echo soharon_lp_mask_lines( // phpcs:ignore
						array(
							esc_html( $soharon_lp_h1[0] ),
							esc_html( $soharon_lp_h1[1] ) . soharon_lp_accent( esc_html( $soharon_lp_h1[2] ), 0 ),
						)
					);
					?>
				</h1>
				<p class="s-hero__platforms" data-hero-in>
					<?php echo implode( '<i aria-hidden="true">|</i>', array_map( function ( $s ) { return '<span>' . esc_html( $s ) . '</span>'; }, soharon_lp_v( 'services' ) ) ); // phpcs:ignore ?>
				</p>
				<p class="s-hero__short" data-hero-in><?php echo esc_html( soharon_lp_v( 'short' ) ); ?></p>
				<div class="s-hero__offer" data-hero-in>
					<?php echo soharon_lp_knob_button( 'Claim my free month', array( 'href' => '#get-quote', 'class' => 'lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'id' => 'lp-claim-hero', 'data-track' => 'claim', 'data-track-loc' => 'hero' ) ) ); // phpcs:ignore ?>
					<span class="s-hero__vr" aria-hidden="true"></span>
					<div class="s-hero__price">
						<p>Plans from <strong>AED 999/month</strong></p>
						<p class="s-hero__price-note">Excluding the ads budget</p>
					</div>
				</div>
				<p class="s-hero__scope" data-hero-in><?php echo esc_html( soharon_lp_v( 'scope' ) ); ?></p>
			</div>

			<div class="s-hero__trust" data-hero-in>
				<div class="s-hero__score">
					<?php echo soharon_lp_icon( 'stars', array( 'label' => '5 stars' ) ); // phpcs:ignore ?>
					<p>The satisfaction score is <span class="accent"><?php echo soharon_lp_count( 96, '%' ); // phpcs:ignore ?></span></p>
					<span class="s-hero__vr s-hero__vr--sm" aria-hidden="true"></span>
					<p class="s-hero__clients">Trusted by <?php echo soharon_lp_count( 300, '+' ); // phpcs:ignore ?> CLIENTS Around UAE</p>
				</div>
				<ul class="s-hero__logos" aria-label="Rated on">
					<li><?php echo soharon_lp_img( 'logo-clutch', 86, 26, array( 'alt' => 'Clutch' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-designrush', 107, 26, array( 'alt' => 'DesignRush' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-goodfirms', 132, 22, array( 'alt' => 'GoodFirms' ) ); // phpcs:ignore ?></li>
					<li><?php echo soharon_lp_img( 'logo-sortlist', 100, 28, array( 'alt' => 'Sortlist' ) ); // phpcs:ignore ?></li>
				</ul>
			</div>
		</div>

		<div class="s-hero__formcol" id="get-quote">
			<span id="package-form" class="lp-anchor" aria-hidden="true"></span>
			<div class="lead" data-lead>
				<form class="lead__form" data-lead-form novalidate>
					<div class="lead__header">
						<h2 class="lead__title">Get my free review</h2>
						<span class="lead__badge">1st month <span class="accent">FREE</span></span>
					</div>

					<div class="lead__field" data-field="name">
						<label class="lp-sr" for="lp-name">Name</label>
						<input class="lead__input" id="lp-name" name="name" type="text" placeholder="Name" autocomplete="name" required minlength="2" maxlength="80">
						<p class="lead__err" role="alert"></p>
					</div>
					<div class="lead__field" data-field="phone">
						<div class="lead__input lead__input--phone">
							<span class="lead__cc">+971</span><span class="lead__sep" aria-hidden="true"></span>
							<label class="lp-sr" for="lp-phone">Phone Number</label>
							<input id="lp-phone" name="phone" type="tel" inputmode="tel" placeholder="Phone Number" autocomplete="tel-national" required maxlength="14">
						</div>
						<p class="lead__err" role="alert"></p>
					</div>

					<?php foreach ( $soharon_lp_groups as $soharon_lp_key => $soharon_lp_g ) : ?>
					<fieldset class="lead__choice" data-field="<?php echo esc_attr( $soharon_lp_key ); ?>">
						<legend class="lead__legend"><?php echo esc_html( $soharon_lp_g[0] ); ?></legend>
						<div class="seg" data-seg>
							<span class="seg__pill" aria-hidden="true"></span>
							<?php foreach ( $soharon_lp_choices[ $soharon_lp_key ] as $soharon_lp_i => $soharon_lp_opt ) : ?>
							<label class="seg__opt">
								<input type="radio" name="<?php echo esc_attr( $soharon_lp_key ); ?>" value="<?php echo esc_attr( $soharon_lp_opt ); ?>" required>
								<span><?php echo esc_html( $soharon_lp_opt ); ?></span>
							</label>
							<?php endforeach; ?>
						</div>
						<p class="lead__err" role="alert"></p>
					</fieldset>
					<?php endforeach; ?>

					<div class="lead__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

					<div class="slide" data-slide>
						<div class="slide__fill" aria-hidden="true"></div>
						<div class="slide__handle" role="button" tabindex="0" aria-label="Slide or press Enter to get my free review" data-slide-handle>
							<?php
							echo soharon_lp_knob( // phpcs:ignore
								array(
									'size'    => 50,
									'content' => '<span class="knob__icon slide__icon"><svg class="slide__arrow" viewBox="0 0 21 21" width="21" height="21" fill="none" aria-hidden="true"><path d="M4.5 10.5h12M12 6l4.5 4.5L12 15" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg><svg class="slide__check" viewBox="0 0 21 21" width="21" height="21" fill="none" aria-hidden="true"><path d="M4.5 11l4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" pathLength="1"/></svg></span>',
								)
							);
							?>
						</div>
						<p class="slide__label"><span class="slide__text">Slide to get my free review</span><span class="slide__done" aria-live="polite"></span></p>
						<span class="slide__chev" aria-hidden="true">
							<?php for ( $soharon_lp_c = 0; $soharon_lp_c < 3; $soharon_lp_c++ ) : ?>
							<svg viewBox="0 0 18 18" width="18" height="18" fill="none"><path d="M6.75 4.5L11.25 9L6.75 13.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							<?php endfor; ?>
						</span>
						<button type="submit" class="lp-sr">Get my free review</button>
					</div>
					<p class="lead__formerr" role="alert"></p>

					<div class="lead__note">
						<span class="lead__spots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
						<p>Only 5 businesses accepted each month</p>
					</div>
				</form>

				<div class="lead__success" data-lead-success hidden>
					<div class="lead__check" aria-hidden="true">
						<svg viewBox="0 0 48 48" width="48" height="48" fill="none"><path d="M13 25l7 7 15-16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" pathLength="1"/></svg>
					</div>
					<h2 class="lead__stitle" tabindex="-1">Thank you, <span data-lead-name>there</span>.</h2>
					<p class="lead__stext">We'll call you within 24 hours.</p>
					<a class="lead__wa lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'form-thanks' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener">
						<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2Zm5.8 14.15c-.25.69-1.44 1.32-1.99 1.36-.51.05-.99.24-3.33-.69-2.82-1.11-4.6-4-4.74-4.18-.14-.19-1.13-1.5-1.13-2.87 0-1.37.72-2.04.97-2.32.25-.28.55-.35.74-.35l.53.01c.17.01.4-.06.62.48.25.6.84 2.07.91 2.22.07.15.12.32.02.51-.1.19-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.07 1.31 2.36 1.45.29.15.46.12.63-.07.17-.19.73-.85.93-1.14.19-.29.39-.24.65-.14.27.1 1.7.8 1.99.95.29.15.48.22.55.34.07.12.07.69-.18 1.38Z"/></svg>
						Chat on WhatsApp
					</a>
				</div>
			</div>
		</div>
	</div>
</header>
