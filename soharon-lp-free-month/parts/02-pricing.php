<?php
/**
 * 02 · Pricing (Figma 43:120) – three plans + help callout.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_plans = array(
	array(
		'key'      => 'starter',
		'tab'      => 'STARTER',
		'name'     => 'Starter',
		'price'    => '999',
		'theme'    => 'light',
		'features' => array(
			'1 platform: Google Ads, Meta Ads or AI Ads',
			'Ad budget up to AED 5,000/month',
			'Campaign setup and conversion tracking',
			'Weekly optimisation',
			'Monthly performance report',
			'Ad budget paid directly to Google/Meta',
		),
	),
	array(
		'key'      => 'growth',
		'tab'      => 'GROWTH',
		'name'     => 'Growth',
		'price'    => '1,499',
		'theme'    => 'dark',
		'features' => array(
			'Up to 2 platforms',
			'Ad budget up to AED 10,000/month',
			'Everything in Starter Plan',
			'Landing page and lead tracking review',
			'Monthly report and review call',
			'Ad budget paid directly to Google/Meta',
		),
	),
	array(
		'key'      => 'pro',
		'tab'      => 'PRO',
		'name'     => 'Pro',
		'price'    => '1,999',
		'theme'    => 'light',
		'features' => array(
			'Up to 3 platforms',
			'Larger ad budgets',
			'Everything in Growth Plan',
			'Ad creatives (posters and short videos)',
			'Remarketing campaigns',
			'Ad budget paid directly to Google/Meta',
		),
	),
);
$soharon_lp_vplans = soharon_lp_v( 'plans' );
if ( $soharon_lp_vplans ) {
	foreach ( $soharon_lp_plans as $soharon_lp_k => $soharon_lp_pl ) {
		if ( isset( $soharon_lp_vplans[ $soharon_lp_pl['key'] ] ) ) {
			$soharon_lp_plans[ $soharon_lp_k ]['features'] = $soharon_lp_vplans[ $soharon_lp_pl['key'] ];
		}
	}
}
$soharon_lp_acc = 1;
?>
<section class="lp-sec lp-sec--light s-pricing" id="package" data-nav="package" aria-labelledby="pricing-title">
	<div class="s-pricing__glow" aria-hidden="true"></div>

	<div class="s-pricing__head">
		<h2 class="s-pricing__title" id="pricing-title" data-mask>
			<?php echo soharon_lp_mask_lines( array( 'Plans after your', soharon_lp_accent( 'free month', 0 ) ) ); // phpcs:ignore ?>
		</h2>
		<p class="s-pricing__lead" data-reveal>Your first month of management is free on any plan. From month two you pay the plan price. The ad budget is always separate and paid by you directly to Google or Meta.</p>
	</div>

	<ul class="s-pricing__cards" data-reveal-stagger="0.14" data-pricing-cards>
		<?php foreach ( $soharon_lp_plans as $soharon_lp_p ) : ?>
		<?php $soharon_lp_dark = 'dark' === $soharon_lp_p['theme']; ?>
		<li class="pcard pcard--<?php echo esc_attr( $soharon_lp_p['key'] ); ?><?php echo $soharon_lp_dark ? ' pcard--dark' : ''; ?>">
			<div class="pcard__panel">
				<div class="pcard__bg" aria-hidden="true">
					<?php if ( $soharon_lp_dark ) : ?>
					<div class="pcard__ribbon"><?php echo soharon_lp_img( 'pricing-growth-ribbon', 393, 304, array( 'class' => 'pcard__ribbon-img' ) ); // phpcs:ignore ?></div>
					<?php endif; ?>
					<span class="pcard__grid"></span>
					<span class="pcard__orb"></span>
				</div>
				<svg class="pcard__notch" viewBox="0 0 78 78" width="78" height="78" fill="none" aria-hidden="true" focusable="false"><path d="M78 0C78 4.243 76.314 8.313 73.314 11.314C70.313 14.314 66.243 16 62 16H54C43.922 16 34.256 20.004 27.13 27.13C20.004 34.256 16 43.922 16 54V62C16 66.243 14.314 70.313 11.314 73.314C8.313 76.314 4.243 78 0 78"/></svg>

				<div class="pcard__top">
					<span class="pcard__tab"><?php echo soharon_lp_icon( 'pricing-star' ); // phpcs:ignore ?><?php echo esc_html( $soharon_lp_p['tab'] ); ?></span>
					<?php if ( $soharon_lp_dark ) : ?>
					<span class="pcard__rec">Recommended</span>
					<?php endif; ?>
				</div>
				<h3 class="pcard__name">
					<?php if ( $soharon_lp_dark ) : ?>
						<?php echo esc_html( $soharon_lp_p['name'] ); ?> <span class="pcard__plan">Plan</span>
					<?php else : ?>
						<?php echo soharon_lp_accent( $soharon_lp_p['name'], $soharon_lp_acc++ ); // phpcs:ignore ?> Plan
					<?php endif; ?>
				</h3>
				<p class="pcard__from">Starting from</p>
				<p class="pcard__amount">
					<?php if ( $soharon_lp_dark ) : ?>
					<span class="pcard__price"><?php echo esc_html( $soharon_lp_p['price'] ); ?></span>
					<?php else : ?>
					<span class="pcard__price accent" style="--d:<?php echo esc_attr( ( $soharon_lp_acc++ ) * 0.15 ); ?>s"><?php echo esc_html( $soharon_lp_p['price'] ); ?></span>
					<?php endif; ?>
					<span class="pcard__cur">AED</span>
				</p>
				<p class="pcard__per">per month, excluding ads budget</p>

				<?php
				echo soharon_lp_knob_button( // phpcs:ignore
					'Claim ' . $soharon_lp_p['name'] . ' plan',
					array(
						'href'  => '#get-quote',
						'theme' => $soharon_lp_dark ? 'dark' : 'light',
						'class' => 'kbtn--icon pcard__knob lp-track-claim',
						'attrs' => array(
							'data-open-form' => '',
							'id'             => 'lp-claim-plan-' . sanitize_title( $soharon_lp_p['name'] ),
							'data-track'     => 'claim',
							'data-track-loc' => 'plan-' . sanitize_title( $soharon_lp_p['name'] ),
							'aria-label'     => 'Claim the ' . $soharon_lp_p['name'] . ' plan – first month free',
						),
					)
				);
				?>
			</div>

			<div class="pcard__body">
				<p class="pcard__free"><?php echo soharon_lp_icon( 'pricing-gift', array( 'current' => true ) ); // phpcs:ignore ?><span>1st month <?php echo soharon_lp_accent( 'FREE' ); // phpcs:ignore ?></span></p>
				<ul class="pcard__features">
					<?php foreach ( $soharon_lp_p['features'] as $soharon_lp_f ) : ?>
					<li><span class="pcard__check" aria-hidden="true"><?php echo soharon_lp_icon( 'pricing-check', array( 'current' => true, 'use' => true ) ); // phpcs:ignore ?></span><span><?php echo esc_html( $soharon_lp_f ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( soharon_lp_v( 'plan_note' ) ) : ?>
	<p class="s-pricing__free-note" data-reveal><?php echo esc_html( soharon_lp_v( 'plan_note' ) ); ?></p>
	<?php endif; ?>

	<div class="s-pricing__foot">
		<p class="s-pricing__note" data-reveal>SEO is available as a paid add-on and is <strong>not part of the free month</strong>. Not sure which plan fits? Get a free review and we will recommend the right platform and plan for your business and budget.</p>

		<a class="s-pricing__help lp-track-whatsapp"<?php echo soharon_lp_trk( 'whatsapp', 'pricing' ); // phpcs:ignore ?> href="<?php echo esc_url( soharon_lp_wa() ); ?>" target="_blank" rel="noopener" data-reveal data-pricing-help>
			<span class="s-pricing__help-text">
				<span class="s-pricing__help-title">We’re happy to answer all of your concerns about how we can generate leads for you.</span>
				<span class="s-pricing__help-sub">All plan prices exclude the ad budget, which you pay directly to Google or Meta.</span>
			</span>
			<span class="s-pricing__chat" aria-hidden="true">
				<span class="s-pricing__pulse"></span><span class="s-pricing__pulse s-pricing__pulse--2"></span><span class="s-pricing__pulse s-pricing__pulse--3"></span>
				<?php echo soharon_lp_knob( array( 'size' => 60, 'theme' => 'light', 'class' => 's-pricing__chat-knob', 'content' => '<span class="knob__icon s-pricing__chat-ico">' . soharon_lp_icon( 'pricing-chat' ) . '</span>' ) ); // phpcs:ignore ?>
				<span class="s-pricing__live"></span>
			</span>
			<span class="lp-sr">Chat with us on WhatsApp</span>
		</a>
	</div>
</section>
