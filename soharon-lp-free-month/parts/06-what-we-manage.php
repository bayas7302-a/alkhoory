<?php
/**
 * 06 · What we manage (Figma 61:120) – bento of platforms + SEO add-on strip.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_small = array(
	array( 'ai', 'manage-ai-ads', 'manage-ai', 'AI Ads (ChatGPT & AI search)', 'Get your business in front of people using AI assistants and AI-powered search, a new channel most of your competitors are not using yet.' ),
	array( 'meta', 'manage-meta-ads', 'manage-heart', 'Meta Ads (Facebook & Instagram)', 'Lead form, WhatsApp and catalog campaigns on Facebook and Instagram, targeted at the customers most likely to buy from you.' ),
	array( 'remarketing', 'manage-remarketing', 'manage-repeat', 'Remarketing', 'Bring back the visitors who saw your website but did not enquire, with display, YouTube and social ads.' ),
	array( 'tracking', 'manage-tracking', 'manage-target', 'Tracking & landing pages', 'Forms, calls and WhatsApp clicks tracked in Google Analytics and the ad platforms, so you know exactly where every lead came from.' ),
);
$soharon_lp_first = soharon_lp_v( 'manage_first' );
$soharon_lp_mcard = function ( $soharon_lp_c, $soharon_lp_i ) {
	?>
		<li class="mcard mcard--<?php echo esc_attr( $soharon_lp_c[0] ); ?>">
			<div class="mcard__visual">
				<div class="mcard__float" style="--ph:-<?php echo esc_attr( 1.25 * ( $soharon_lp_i + 1 ) ); ?>s"><?php echo soharon_lp_img( $soharon_lp_c[1], 1536, 864, array( 'class' => 'mcard__img' ) ); // phpcs:ignore ?></div>
			</div>
			<div class="mcard__text">
				<h3 class="mcard__title"><span class="mcard__ico" aria-hidden="true"><?php echo soharon_lp_icon( $soharon_lp_c[2] ); // phpcs:ignore ?></span><span><?php echo esc_html( $soharon_lp_c[3] ); ?></span></h3>
				<p class="mcard__p"><?php echo esc_html( $soharon_lp_c[4] ); ?></p>
			</div>
		</li>
	<?php
};
?>
<section class="lp-sec lp-sec--light s-manage" aria-labelledby="manage-title">
	<div class="s-manage__head">
		<div class="s-manage__title">
			<p class="s-manage__label" data-reveal><?php echo soharon_lp_icon( 'label-star' ); // phpcs:ignore ?><span>What we manage for you</span></p>
			<h2 class="s-manage__h" id="manage-title" data-mask>
				<?php echo soharon_lp_mask_lines( array( 'One platform, ' . soharon_lp_accent( 'chosen for', 0 ), soharon_lp_accent( 'your business', 1 ) ) ); // phpcs:ignore ?>
			</h2>
		</div>
		<p class="s-manage__lead" data-reveal>We do not sell every service to every client. After the free review we pick the platform that fits what you sell: Google Ads for people searching for your service, Meta catalog and Google Shopping ads for products, and AI ads where your customers are asking AI assistants.</p>
	</div>

	<ul class="s-manage__bento<?php echo 'google' !== $soharon_lp_first ? ' s-manage__bento--alt' : ''; ?>" data-manage-bento>
		<?php
		foreach ( $soharon_lp_small as $soharon_lp_i => $soharon_lp_c ) {
			if ( $soharon_lp_first === $soharon_lp_c[0] ) {
				$soharon_lp_mcard( $soharon_lp_c, -1 );
			}
		}
		?>
		<li class="mcard mcard--google">
			<div class="mcard__copy">
				<span class="mcard__chip" aria-hidden="true"><?php echo soharon_lp_icon( 'manage-search' ); // phpcs:ignore ?></span>
				<div class="mcard__text">
					<h3 class="mcard__h">Google Ads</h3>
					<p class="mcard__p">Search, Performance Max, Shopping and YouTube campaigns that reach people already searching for what you sell, with conversion tracking set up from day one.</p>
				</div>
				<ul class="mcard__tags" aria-label="Campaign types">
					<li>Search</li><li>Performance Max</li><li>Shopping</li><li>YouTube</li>
				</ul>
			</div>
			<div class="mcard__visual">
				<div class="mcard__float" style="--ph:0s"><?php echo soharon_lp_img( 'manage-google-ads', 1024, 1024, array( 'class' => 'mcard__img' ) ); // phpcs:ignore ?></div>
			</div>
		</li>
		<?php foreach ( $soharon_lp_small as $soharon_lp_i => $soharon_lp_c ) : ?>
		<?php if ( $soharon_lp_first === $soharon_lp_c[0] ) { continue; } ?>
		<?php $soharon_lp_mcard( $soharon_lp_c, $soharon_lp_i ); ?>
		<?php endforeach; ?>
	</ul>

	<a class="s-manage__seo lp-track-claim"<?php echo soharon_lp_trk( 'claim', 'seo' ); // phpcs:ignore ?> href="#get-quote" data-open-form data-reveal>
		<span class="s-manage__seo-ico" aria-hidden="true"><?php echo soharon_lp_icon( 'manage-globe' ); // phpcs:ignore ?></span>
		<span class="s-manage__seo-text">
			<span class="s-manage__seo-h">SEO (paid add-on)</span>
			<span class="s-manage__seo-p">Long-term organic rankings on Google for your main services. Available as a separate monthly add-on, not part of the free month.</span>
		</span>
		<span class="s-manage__seo-arrow" aria-hidden="true"><?php echo soharon_lp_icon( 'manage-arrow' ); // phpcs:ignore ?></span>
	</a>
</section>
