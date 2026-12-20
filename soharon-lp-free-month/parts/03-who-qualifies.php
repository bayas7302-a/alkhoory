<?php
/**
 * 03 · Who qualifies (Figma 50:120) – dark eligibility strip.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="lp-sec lp-sec--dark s-qualify" aria-labelledby="qualify-title">
	<div class="s-qualify__bg" aria-hidden="true">
		<div class="s-qualify__ribbon"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-qualify__ribbon-img' ) ); // phpcs:ignore ?></div>
		<div class="s-qualify__veil"></div>
	</div>

	<div class="s-qualify__title" data-reveal>
		<p class="s-qualify__label"><?php echo soharon_lp_icon( 'label-star' ); // phpcs:ignore ?><span>Eligibility</span></p>
		<h2 class="s-qualify__h" id="qualify-title">Who <?php echo soharon_lp_accent( 'qualifies', 0 ); // phpcs:ignore ?></h2>
	</div>

	<span class="s-qualify__div" aria-hidden="true"></span>

	<ul class="s-qualify__chips" data-qualify-chips>
		<li class="s-qualify__chip"><?php echo soharon_lp_icon( 'qualify-licence' ); // phpcs:ignore ?><span>UAE trade licence</span></li>
		<li class="s-qualify__chip"><?php echo soharon_lp_icon( 'qualify-website' ); // phpcs:ignore ?><span>A live website</span></li>
		<li class="s-qualify__chip"><?php echo soharon_lp_icon( 'qualify-budget' ); // phpcs:ignore ?><span>Ad budget of AED 2,000+/month</span></li>
	</ul>

	<span class="s-qualify__div" aria-hidden="true"></span>

	<div class="s-qualify__spots" data-reveal data-delay="0.3">
		<?php echo soharon_lp_knob( array( 'size' => 52, 'class' => 's-qualify__knob', 'content' => '<span class="s-qualify__num">5</span>' ) ); // phpcs:ignore ?>
		<p class="s-qualify__spots-text"><span class="s-qualify__spots-main">Only 5 businesses</span><span class="s-qualify__spots-sub">a month</span></p>
	</div>
</section>
