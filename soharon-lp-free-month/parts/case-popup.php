<?php
/**
 * Case-study popup (Figma 120:209). Empty shell – filled by assets/js/src/07b-case-popup.js
 * from the case data (inline JSON for the first 6 per tab, REST for the rest).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="cpop" id="case-popup" hidden data-cpop>
	<div class="cpop__backdrop" data-cpop-close></div>
	<div class="cpop__modal" role="dialog" aria-modal="true" aria-labelledby="cpop-title" tabindex="-1">
		<button type="button" class="cpop__btn cpop__close" data-cpop-close aria-label="Close case study"><?php echo soharon_lp_icon( 'popup-close' ); // phpcs:ignore ?></button>
		<div class="cpop__media">
			<div class="cpop__slides" aria-hidden="true"></div>
			<span class="cpop__overlay" aria-hidden="true"></span>
			<span class="cpop__glow" aria-hidden="true"></span>
			<span class="cpop__cat" data-f="category"></span>
			<img class="cpop__logo" alt="" width="220" height="72" decoding="async" hidden>
		</div>
		<div class="cpop__main">
			<div class="cpop__top">
				<p class="cpop__type">
					<span class="cpop__type-ico" data-type-ico="google-ads"><?php echo soharon_lp_icon( 'popup-google-ads', array( 'current' => true ) ); // phpcs:ignore ?></span>
					<span class="cpop__type-ico" data-type-ico="seo"><?php echo soharon_lp_icon( 'cases-tab-seo', array( 'current' => true ) ); // phpcs:ignore ?></span>
					<span class="cpop__type-ico" data-type-ico="social"><?php echo soharon_lp_icon( 'cases-tab-social', array( 'current' => true ) ); // phpcs:ignore ?></span>
					<span data-f="chip"></span>
				</p>
			</div>
			<div class="cpop__scroll">
				<div class="cpop__content" data-cpop-content>
					<div class="cpop__head" data-cpop-in>
						<h2 class="cpop__title" id="cpop-title" data-f="title"></h2>
						<p class="cpop__sub" data-f="category"></p>
					</div>
					<div class="cpop__hl" data-cpop-in>
						<p class="cpop__hl-num"><span class="cpop__hl-val" data-f="hl"></span><span class="accent cpop__hl-sfx" data-f="hlsfx">+</span></p>
						<p class="cpop__hl-label"><span data-f="hllabel"></span></p>
					</div>
					<dl class="cpop__metrics" data-cpop-in></dl>
					<div class="cpop__about" data-cpop-in>
						<h3 class="cpop__about-title">About the project</h3>
						<div class="cpop__text" data-f="content"></div>
					</div>
				</div>
			</div>
			<div class="cpop__foot">
				<?php echo soharon_lp_knob_button( 'Get results like this', array( 'href' => '#get-quote', 'class' => 'cpop__cta lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'data-cpop-cta' => '', 'id' => 'lp-claim-case-popup', 'data-track' => 'claim', 'data-track-loc' => 'case-popup' ) ) ); // phpcs:ignore ?>
				<div class="cpop__nav">
					<button type="button" class="cpop__btn cpop__prev" data-cpop-prev aria-label="Previous case study"><?php echo soharon_lp_icon( 'popup-chevron' ); // phpcs:ignore ?></button>
					<p class="cpop__pager" aria-live="polite"><span data-f="pos">01</span> / <span data-f="total">01</span></p>
					<button type="button" class="cpop__btn cpop__next" data-cpop-next aria-label="Next case study"><?php echo soharon_lp_icon( 'popup-chevron' ); // phpcs:ignore ?></button>
				</div>
			</div>
		</div>
	</div>
</div>
