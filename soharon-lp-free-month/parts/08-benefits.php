<?php
/**
 * 08 · Benefits (Figma 81:120) – four expanding photo panels.
 * Panel 1 copy from Figma; panels 2–4 body copy from the live page (closed in Figma).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$soharon_lp_benefits = array(
	array(
		'img'   => 'benefits-leads',
		'light' => 'Increase',
		'bold'  => 'More Leads',
		'text'  => 'Having more leads helps businesses grow exponentially. We create digital marketing campaigns with pay-per-clicks and SEO that focus on connecting the right audience with your ads, ensuring more leads for your product or service. Our campaigns have helped many clients generate a significant number of leads.',
	),
	array(
		'img'   => 'benefits-manager',
		'light' => 'Dedicated',
		'bold'  => 'Account Manager',
		'text'  => 'A dedicated manager ensures your PPC campaign and SEO receive the attention needed to optimize the ads effectively. Our company provides a dedicated account manager who manages your account, resolves issues, and provides ongoing support to achieve maximum impact.',
	),
	array(
		'img'   => 'benefits-reporting',
		'light' => 'Regular',
		'bold'  => 'Reporting',
		'text'  => 'We provide transparent and regular reports on the progress of your pay-per-click (PPC) campaigns and SEO efforts. This ensures our work aligns with your client’s objectives. Our team of professionals, including your dedicated account manager, is always available to address any queries.',
	),
	array(
		'img'   => 'benefits-results',
		'light' => 'Results-Focused',
		'bold'  => 'Campaigns',
		'text'  => 'Every campaign is built around your business goal, whether that is leads, calls or sales. We track every enquiry, optimise every week and show you the results clearly so you can decide with real numbers.',
	),
);
$soharon_lp_total = count( $soharon_lp_benefits );
?>
<section class="lp-sec lp-sec--light s-benefits" id="benefits" aria-labelledby="benefits-title">
	<div class="lp-in s-benefits__in">
		<header class="s-benefits__head">
			<p class="lp-eyebrow lp-eyebrow--sparkle s-benefits__eyebrow" data-reveal><?php echo soharon_lp_icon( 'sparkle' ); // phpcs:ignore ?><span>Why work with us</span></p>
			<h2 class="lp-h2 s-benefits__title" id="benefits-title" data-mask>
				<?php
				echo soharon_lp_mask_lines( // phpcs:ignore
					array(
						soharon_lp_accent( 'Benefits', 0 ) . ' of doing digital',
						'marketing with us',
					)
				);
				?>
			</h2>
		</header>

		<div class="s-benefits__panels" data-benefits>
			<?php
			foreach ( $soharon_lp_benefits as $soharon_lp_i => $soharon_lp_b ) :
				$soharon_lp_num  = sprintf( '%02d', $soharon_lp_i + 1 );
				$soharon_lp_open = 0 === $soharon_lp_i;
				$soharon_lp_id   = 'benefit-' . ( $soharon_lp_i + 1 );
				?>
				<article class="s-benefits__panel<?php echo $soharon_lp_open ? ' is-open' : ''; ?>" data-benefit="<?php echo (int) $soharon_lp_i; ?>">
					<div class="s-benefits__media" aria-hidden="true">
						<?php echo soharon_lp_img( $soharon_lp_b['img'], 500, 333, array( 'class' => 's-benefits__photo' ) ); // phpcs:ignore ?>
						<span class="s-benefits__veil s-benefits__veil--open"></span>
						<span class="s-benefits__veil s-benefits__veil--closed"></span>
						<span class="s-benefits__glow s-benefits__glow--open"></span>
						<span class="s-benefits__glow s-benefits__glow--closed"></span>
					</div>

					<span class="s-benefits__num" aria-hidden="true"><?php echo esc_html( $soharon_lp_num ); ?></span>
					<?php echo soharon_lp_knob( array( 'size' => 60, 'class' => 's-benefits__knob' ) ); // phpcs:ignore ?>

					<p class="s-benefits__vt" aria-hidden="true"><span><?php echo esc_html( $soharon_lp_b['light'] ); ?> </span><b><?php echo esc_html( $soharon_lp_b['bold'] ); ?></b></p>

					<button class="s-benefits__hit" type="button" id="<?php echo esc_attr( $soharon_lp_id ); ?>-btn" aria-expanded="<?php echo $soharon_lp_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $soharon_lp_id ); ?>">
						<span class="lp-sr"><?php echo esc_html( $soharon_lp_num . ' ' . $soharon_lp_b['light'] . ' ' . $soharon_lp_b['bold'] ); ?></span>
						<span class="s-benefits__plus" aria-hidden="true"><?php echo soharon_lp_icon( 'benefits-plus' ); // phpcs:ignore ?></span>
					</button>

					<div class="s-benefits__content" id="<?php echo esc_attr( $soharon_lp_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $soharon_lp_id ); ?>-btn">
						<h3 class="s-benefits__ptitle"><?php echo esc_html( $soharon_lp_b['light'] ); ?> <b><?php echo esc_html( $soharon_lp_b['bold'] ); ?></b></h3>
						<p class="s-benefits__text"><?php echo esc_html( $soharon_lp_b['text'] ); ?></p>
						<div class="s-benefits__progress" aria-hidden="true">
							<span class="s-benefits__track"><span class="s-benefits__fill"></span></span>
							<span class="s-benefits__count"><?php echo esc_html( $soharon_lp_num . ' / ' . sprintf( '%02d', $soharon_lp_total ) ); ?></span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
