<?php
/**
 * 10 · Our approach (Figma 84:158) – dark, process line + four glass cards.
 * The step numbers 01–04 are labels (not counters).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_steps = array(
	array(
		'icon'  => 'approach-strategy',
		'light' => 'Strategy',
		'bold'  => 'Development',
		'text'  => 'We begin with digital marketing by creating a strategy by understanding the business goals, target audience and competition to come up with a plan that will work to ensure the maximum impact of the PPC campaign or SEO to meet the objective of our client.',
	),
	array(
		'icon'  => 'approach-execution',
		'light' => '',
		'bold'  => 'Execution',
		'text'  => 'With our clear strategy in place, we implement the SEO or PPC campaign on the right platform. From high-converting landing pages to effective ad copy for PPC, all be created and personalized for each business to execute in an efficient way.',
	),
	array(
		'icon'  => 'approach-monitor',
		'light' => 'Monitor and',
		'bold'  => 'Optimize',
		'text'  => 'Digital marketing is an ongoing process that needs continuous improvement and refinement over time. We monitor the performance of the campaign with the key metrics and with the help of insights we make adjustment to improve the performance.',
	),
	array(
		'icon'  => 'approach-reporting',
		'light' => 'Review and',
		'bold'  => 'Reporting',
		'text'  => 'Transparency and accurate reporting are critical in digital marketing to ensure our work aligns with client goals. We regularly review and improve our strategies to generate more traffic and leads.',
	),
);
?>
<section class="lp-sec lp-sec--dark s-approach" id="approach" aria-labelledby="approach-title">
	<div class="s-approach__bg" aria-hidden="true">
		<span class="s-approach__grid"></span>
		<span class="s-approach__ribbon"><?php echo soharon_lp_img( 'hero-ribbon', 1536, 1024, array( 'class' => 's-approach__ribbon-img' ) ); // phpcs:ignore ?></span>
		<span class="s-approach__veil"></span>
	</div>

	<div class="lp-in s-approach__in">
		<header class="s-approach__head">
			<h2 class="lp-h2 s-approach__title" id="approach-title" data-mask>
				<?php
				echo soharon_lp_mask_lines( // phpcs:ignore
					array(
						'Our ' . soharon_lp_accent( 'approach', 0 ) . ' to',
						'digital and PPC',
						'marketing',
					)
				);
				?>
			</h2>
			<p class="s-approach__lead" data-reveal data-delay="0.15">We believe in a data-driven, result-oriented approach to digital marketing to achieve optimal results. Our personalized strategy for our clients from various industries helped continuous improvement with transparent reporting have proven to be effective in generating leads.</p>
		</header>

		<div class="s-approach__flow" data-approach>
			<span class="s-approach__line" aria-hidden="true"><span class="s-approach__fill"></span></span>
			<ol class="s-approach__steps">
				<?php
				foreach ( $soharon_lp_steps as $soharon_lp_i => $soharon_lp_s ) :
					$soharon_lp_on = 0 === $soharon_lp_i;
					?>
					<li class="s-approach__step<?php echo $soharon_lp_on ? ' is-lit is-active' : ''; ?>">
						<span class="s-approach__dot" aria-hidden="true"></span>
						<article class="s-approach__card">
							<div class="s-approach__top">
								<span class="s-approach__chip"><?php echo soharon_lp_icon( $soharon_lp_s['icon'], array( 'current' => true ) ); // phpcs:ignore ?></span>
								<span class="s-approach__no" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $soharon_lp_i + 1 ) ); ?></span>
							</div>
							<h3 class="s-approach__ctitle"><?php echo $soharon_lp_s['light'] ? esc_html( $soharon_lp_s['light'] ) . ' ' : ''; ?><b><?php echo esc_html( $soharon_lp_s['bold'] ); ?></b></h3>
							<p class="s-approach__text"><?php echo esc_html( $soharon_lp_s['text'] ); ?></p>
						</article>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
