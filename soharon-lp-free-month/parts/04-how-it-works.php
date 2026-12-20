<?php
/**
 * 04 · How it works (Figma 54:120) – four steps.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_steps = array(
	array( '01', 'Free review', 'Fill in the form with your business, website and monthly ad budget.', '65%' ),
	array( '02', 'Right platform', 'We recommend Google Ads, Meta Ads or AI Ads based on what you sell.', '53%' ),
	array( '03', '30 days managed free', 'We set up tracking, launch and optimise your campaign. You only pay the ad budget, directly to Google or Meta.', '' ),
	array( '04', 'You decide', 'See the leads and the report. Continue only if you are happy.', '51%' ),
);
?>
<section class="lp-sec lp-sec--light s-how" aria-labelledby="how-title">
	<div class="s-how__head">
		<div class="s-how__title">
			<p class="s-how__label" data-reveal><?php echo soharon_lp_icon( 'label-star' ); // phpcs:ignore ?><span>How your free month works</span></p>
			<h2 class="s-how__h" id="how-title" data-mask><?php echo soharon_lp_mask_lines( array( 'Four steps. ' . soharon_lp_accent( 'Zero risk.', 0 ) ) ); // phpcs:ignore ?></h2>
		</div>
		<p class="s-how__lead" data-reveal>We do the work first. You only pay a management fee if you choose to continue after 30 days.</p>
	</div>

	<ol class="s-how__steps" data-how-steps>
		<?php foreach ( $soharon_lp_steps as $soharon_lp_s ) : ?>
		<?php $soharon_lp_dark = '' === $soharon_lp_s[3]; ?>
		<li class="hstep<?php echo $soharon_lp_dark ? ' hstep--dark' : ''; ?>">
			<?php if ( $soharon_lp_dark ) : ?>
			<div class="hstep__bg" aria-hidden="true"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 'hstep__img' ) ); // phpcs:ignore ?></div>
			<?php endif; ?>
			<p class="hstep__no">STEP <?php echo esc_html( $soharon_lp_s[0] ); ?></p>
			<h3 class="hstep__title"><?php echo esc_html( $soharon_lp_s[1] ); ?></h3>
			<p class="hstep__text"><?php echo esc_html( $soharon_lp_s[2] ); ?></p>
			<?php if ( ! $soharon_lp_dark ) : ?>
			<svg class="hstep__big" style="--nx:<?php echo esc_attr( $soharon_lp_s[3] ); ?>" viewBox="0 0 200 140" width="200" height="140" aria-hidden="true" focusable="false"><text x="0" y="110.5"><?php echo esc_html( $soharon_lp_s[0] ); ?></text></svg>
			<?php endif; ?>
		</li>
		<?php endforeach; ?>
	</ol>
</section>
