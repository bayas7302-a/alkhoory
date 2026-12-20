<?php
/**
 * 11 · Satisfaction rate (Figma 89:120) – copy + CTA, 96% dial card, promises with a red thread.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'soharon_lp_sat_dial' ) ) {
	/**
	 * The 72-tick dial (Figma 91:120). Lit ticks go red → coral; $lit of $n are lit.
	 * Geometry from Figma: 270px box, ticks from r=115 to r=131, 3px round strokes.
	 */
	function soharon_lp_sat_dial( $lit = 69, $n = 72 ) {
		$from = array( 0xEC, 0x34, 0x24 );
		$to   = array( 0xFF, 0xA8, 0x98 );
		$out  = '<svg class="s-sat__dial" viewBox="0 0 270 270" width="270" height="270" fill="none" aria-hidden="true" focusable="false">';
		for ( $i = 0; $i < $n; $i++ ) {
			$a   = deg2rad( $i * 360 / $n );
			$x1  = round( 135 + 115 * sin( $a ), 2 );
			$y1  = round( 135 - 115 * cos( $a ), 2 );
			$x2  = round( 135 + 131 * sin( $a ), 2 );
			$y2  = round( 135 - 131 * cos( $a ), 2 );
			$on  = $i < $lit;
			$t   = $lit > 1 ? $i / ( $lit - 1 ) : 0;
			$col = sprintf( '#%02X%02X%02X', $from[0] + ( $to[0] - $from[0] ) * $t, $from[1] + ( $to[1] - $from[1] ) * $t, $from[2] + ( $to[2] - $from[2] ) * $t );
			$out .= '<line class="s-sat__tick' . ( $on ? ' is-lit' : '' ) . '" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"' . ( $on ? ' style="--c:' . $col . '"' : '' ) . '/>';
		}
		return $out . '</svg>';
	}
}
// "9 out of 10" & "%" are accents; the counter is driven by 11-satisfaction.js together with the ticks.
$soharon_lp_count_html = str_replace( 'data-count=', 'data-count-manual data-count=', soharon_lp_count( 96, '%', array( 'accent_suffix' => true ) ) );
?>
<section class="lp-sec lp-sec--light s-sat" id="satisfaction" aria-labelledby="satisfaction-title">
	<div class="lp-in s-sat__in">
		<div class="s-sat__left">
			<div class="s-sat__copy">
				<p class="lp-eyebrow lp-eyebrow--sparkle" data-reveal><?php echo soharon_lp_icon( 'sparkle' ); // phpcs:ignore ?><span>Satisfaction rate</span></p>
				<h2 class="s-sat__title" id="satisfaction-title" data-reveal data-delay="0.1">At Soharon Infotech, <?php echo soharon_lp_accent( '9 out of 10', 0 ); // phpcs:ignore ?> customers continue working with us after the first month.</h2>
			</div>
			<div class="s-sat__action" data-reveal data-delay="0.2">
				<p class="s-sat__proof"><?php echo soharon_lp_icon( 'stars', array( 'label' => '5 stars', 'class' => 's-sat__stars' ) ); // phpcs:ignore ?><span>Trusted by 300+ clients around UAE</span></p>
				<?php echo soharon_lp_knob_button( 'Claim my free month', array( 'href' => '#get-quote', 'class' => 'lp-track-claim', 'attrs' => array( 'data-open-form' => '', 'id' => 'lp-claim-satisfaction', 'data-track' => 'claim', 'data-track-loc' => 'satisfaction' ) ) ); // phpcs:ignore ?>
			</div>
		</div>

		<div class="s-sat__card" data-sat-dial>
			<div class="s-sat__ribbon" aria-hidden="true"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-sat__ribbon-img' ) ); // phpcs:ignore ?></div>
			<span class="s-sat__veil" aria-hidden="true"></span>
			<p class="s-sat__ctitle">Satisfaction <b>Rate</b></p>
			<span class="s-sat__divider" aria-hidden="true"></span>
			<div class="s-sat__gauge">
				<span class="s-sat__glow" aria-hidden="true"></span>
				<?php echo soharon_lp_sat_dial(); // phpcs:ignore ?>
				<span class="s-sat__glass" aria-hidden="true"></span>
				<span class="s-sat__marker" aria-hidden="true"></span>
				<div class="s-sat__score">
					<p class="s-sat__label">The satisfaction score is</p>
					<p class="s-sat__value"><?php echo $soharon_lp_count_html; // phpcs:ignore ?></p>
					<?php echo soharon_lp_icon( 'satisfaction-smile', array( 'class' => 's-sat__smile' ) ); // phpcs:ignore ?>
				</div>
			</div>
			<p class="s-sat__foot">Because of our commitment to provide quality services.</p>
		</div>

		<div class="s-sat__promises" data-sat-thread>
			<span class="s-sat__aura" aria-hidden="true"></span>
			<span class="s-sat__thread" aria-hidden="true"><span class="s-sat__thread-fill"></span></span>
			<ul class="s-sat__list">
				<?php
				foreach ( array(
					'Proactive care'    => 'We don\'t just wait for clients to notice issues; we carefully test and execute each phase with careful planning, resolving potential problems before they become visible.',
					'Quality first'     => 'Our focus is on providing high-quality services and exceeding our clients\' expectations through regular training, rigorous quality control, and continuous improvement within our team.',
					'Transparent trust' => 'We build strong trust through transparent communication about project progress and prioritize customer satisfaction at every stage to resolve their issues quickly and effectively.',
				) as $soharon_lp_t => $soharon_lp_p ) :
					?>
					<li class="s-sat__item">
						<span class="s-sat__node" aria-hidden="true"><?php echo soharon_lp_icon( 'satisfaction-check' ); // phpcs:ignore ?></span>
						<div class="s-sat__text">
							<h3><?php echo esc_html( $soharon_lp_t ); ?></h3>
							<p><?php echo esc_html( $soharon_lp_p ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
