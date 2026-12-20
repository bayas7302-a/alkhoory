<?php
/**
 * 05 · Why Soharon (Figma 60:120) – stats with counters.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_stats = array(
	array( 6, '', '+', 'Years in Digital Marketing' ),
	array( 60, '', '+', 'Digital Marketing Projects' ),
	array( 1, 'k', '+', 'Leads a Month for Clients' ),
	array( 30, '', 'DAYS', 'Free Management, No Contract' ),
);
?>
<section class="lp-sec lp-sec--dark s-why" aria-labelledby="why-title">
	<div class="s-why__bg" aria-hidden="true">
		<div class="s-why__grid"></div>
		<div class="s-why__ribbon"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-why__ribbon-img' ) ); // phpcs:ignore ?></div>
		<div class="s-why__veil"></div>
	</div>

	<div class="s-why__head">
		<h2 class="s-why__h" id="why-title" data-mask><?php echo soharon_lp_mask_lines( array( 'Why ' . soharon_lp_accent( 'Soharon Infotech?', 0 ) ) ); // phpcs:ignore ?></h2>
		<p class="s-why__lead" data-reveal>Our digital marketing strategies are focused on results rather than fancy presentations.</p>
	</div>

	<ul class="s-why__stats" data-why-stats>
		<?php foreach ( $soharon_lp_stats as $soharon_lp_i => $soharon_lp_s ) : ?>
		<li class="wstat">
			<p class="wstat__num">
				<span class="wstat__val"><span class="count"><span class="count__num" data-count="<?php echo (int) $soharon_lp_s[0]; ?>" data-count-manual><?php echo (int) $soharon_lp_s[0]; ?></span><?php echo esc_html( $soharon_lp_s[1] ); ?></span></span>
				<span class="wstat__sfx<?php echo 'DAYS' === $soharon_lp_s[2] ? ' wstat__sfx--word' : ''; ?> accent" style="--d:<?php echo esc_attr( 0.15 + $soharon_lp_i * 0.15 ); ?>s"><?php echo esc_html( $soharon_lp_s[2] ); ?></span>
			</p>
			<span class="wstat__dash" aria-hidden="true"></span>
			<p class="wstat__label"><?php echo esc_html( $soharon_lp_s[3] ); ?></p>
		</li>
		<?php endforeach; ?>
	</ul>
</section>
