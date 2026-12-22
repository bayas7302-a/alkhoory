<?php
/**
 * 12 · FAQ (Figma 93:120) – accordion (one open at a time) + FAQPage JSON-LD.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_faqs = array(
	array( 'Who pays the ad budget?', 'You do. The ad budget is paid directly by you to Google or Meta from your own ad account. The free month covers our management fee only.' ),
	array( 'What happens after the free month?', 'If you are happy with the results, you continue on the plan we agreed (from AED 999/month). If not, you can stop. There is no obligation to continue.' ),
	array( 'Is there a contract?', 'No long-term contract. After the free month, plans run month to month.' ),
	array( 'Which platform is right for my business?', 'It depends on what you sell. Services usually do best on Google Search, products on Google Shopping and Meta catalog ads. We recommend one platform after the free review.' ),
	array( 'What is the minimum ad budget?', 'We work with businesses that can invest AED 2,000 or more per month in ads. Below that, it is hard to get enough data to show real results in 30 days.' ),
	array( 'Why is the first month free?', 'We want you to see how we work and the leads we bring before you pay us. That is why we accept only 5 businesses each month and need a UAE trade licence and a website.' ),
);
$soharon_lp_faqs = array_merge( $soharon_lp_faqs, (array) soharon_lp_v( 'faqs' ) );
$soharon_lp_faq_ld = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
foreach ( $soharon_lp_faqs as $soharon_lp_f ) {
	$soharon_lp_faq_ld['mainEntity'][] = array(
		'@type'          => 'Question',
		'name'           => $soharon_lp_f[0],
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => $soharon_lp_f[1],
		),
	);
}
?>
<section class="lp-sec lp-sec--dark s-faq" id="faq" data-nav="faq" aria-labelledby="faq-title">
	<div class="s-faq__bg" aria-hidden="true">
		<span class="s-faq__grid"></span>
		<span class="s-faq__glow s-faq__glow--l"></span>
		<span class="s-faq__glow s-faq__glow--r"></span>
	</div>

	<div class="s-faq__in">
		<div class="s-faq__intro">
			<p class="lp-eyebrow lp-eyebrow--sparkle s-faq__label" data-reveal><?php echo soharon_lp_icon( 'ui-label-star' ); // phpcs:ignore ?><span>FAQ</span></p>
			<h2 class="s-faq__title" id="faq-title" data-mask>
				<?php
				echo soharon_lp_mask_lines( // phpcs:ignore
					array(
						'Frequently Asked',
						soharon_lp_accent( 'Questions', 0 ),
					)
				);
				?>
			</h2>
			<p class="s-faq__lead" data-reveal data-delay="0.15">Quick answers about the free month, the ad budget and how we work.</p>
		</div>

		<div class="s-faq__list" data-faq data-reveal-stagger="0.06">
			<?php foreach ( $soharon_lp_faqs as $soharon_lp_i => $soharon_lp_f ) : ?>
				<?php
				$soharon_lp_open = 0 === $soharon_lp_i;
				$soharon_lp_qid  = 'faq-q-' . ( $soharon_lp_i + 1 );
				$soharon_lp_aid  = 'faq-a-' . ( $soharon_lp_i + 1 );
				?>
			<div class="s-faq__item<?php echo $soharon_lp_open ? ' is-open' : ''; ?>" data-faq-item>
				<h3 class="s-faq__h">
					<button class="s-faq__q" type="button" id="<?php echo esc_attr( $soharon_lp_qid ); ?>" aria-expanded="<?php echo $soharon_lp_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $soharon_lp_aid ); ?>">
						<span class="s-faq__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $soharon_lp_i + 1 ) ); ?></span>
						<span class="s-faq__qt"><?php echo esc_html( $soharon_lp_f[0] ); ?></span>
						<span class="s-faq__tog" aria-hidden="true">
							<svg viewBox="0 0 18 18" width="18" height="18" fill="none" focusable="false"><path class="s-faq__tog-v" d="M9 5.25V12.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M5.25 9H12.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
						</span>
					</button>
				</h3>
				<div class="s-faq__a" id="<?php echo esc_attr( $soharon_lp_aid ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $soharon_lp_qid ); ?>"<?php echo $soharon_lp_open ? '' : ' inert'; ?>>
					<div class="s-faq__a-in">
						<p><?php echo esc_html( $soharon_lp_f[1] ); ?></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
	<script type="application/ld+json"><?php echo function_exists( 'wp_json_encode' ) ? wp_json_encode( $soharon_lp_faq_ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) : json_encode( $soharon_lp_faq_ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); // phpcs:ignore ?></script>
</section>
